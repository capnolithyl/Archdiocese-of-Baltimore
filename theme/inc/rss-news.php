<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Register the reusable RSS News ACF block. */
function balt_register_rss_news_block(): void {
	register_block_type( get_template_directory() . '/blocks/rss-news' );
}
add_action( 'init', 'balt_register_rss_news_block', 5 );

function balt_render_rss_news_block( $block, $content = '', $is_preview = false, $post_id = 0, $wp_block = null, $context = null ): void {
	require get_template_directory() . '/blocks/rss-news/render.php';
}

/** WordPress/SimplePie caches fetched feed data for 30 minutes. */
function balt_rss_news_cache_lifetime( $lifetime ): int {
	return 30 * MINUTE_IN_SECONDS;
}

/** Pick the first safe image URL from the RSS item, including WP featured-image HTML. */
function balt_rss_news_image( $item ): string {
	$enclosure = $item->get_enclosure();
	if ( $enclosure && str_starts_with( (string) $enclosure->get_type(), 'image/' ) ) {
		$url = wp_http_validate_url( (string) $enclosure->get_link() );
		if ( $url ) {
			return esc_url_raw( $url );
		}
	}

	foreach ( array( $item->get_description(), $item->get_content() ) as $html ) {
		if ( ! is_string( $html ) || '' === $html ) {
			continue;
		}

		$processor = new WP_HTML_Tag_Processor( $html );
		while ( $processor->next_tag( 'img' ) ) {
			$url = $processor->get_attribute( 'src' );
			if ( is_string( $url ) && $url ) {
				$safe_url = wp_http_validate_url( $url );
				if ( $safe_url ) {
					return esc_url_raw( $safe_url );
				}
			}
		}
	}

	return '';
}

/**
 * Fetch feeds separately so one invalid/unavailable source doesn't hide the others.
 * Each source uses WordPress's feed cache; only six items per source are needed.
 */
function balt_rss_news_articles( array $urls ): array {
	if ( ! function_exists( 'fetch_feed' ) ) {
		require_once ABSPATH . WPINC . '/feed.php';
	}

	$articles = array();
	$seen     = array();
	$home_url = '';

	add_filter( 'wp_feed_cache_transient_lifetime', 'balt_rss_news_cache_lifetime' );

	foreach ( array_slice( array_unique( $urls ), 0, 6 ) as $url ) {
		$url = is_string( $url ) ? wp_http_validate_url( trim( $url ) ) : false;
		if ( ! $url ) {
			continue;
		}

		$feed = fetch_feed( $url );
		if ( is_wp_error( $feed ) ) {
			continue;
		}

		if ( ! $home_url ) {
			$home_url = esc_url_raw( (string) $feed->get_link() );
		}

		foreach ( $feed->get_items( 0, 6 ) as $item ) {
			$link = esc_url_raw( (string) $item->get_permalink() );
			$key  = strtolower( untrailingslashit( $link ) );
			if ( ! $link || isset( $seen[ $key ] ) ) {
				continue;
			}

			$seen[ $key ] = true;
			$articles[] = array(
				'title'   => wp_strip_all_tags( (string) $item->get_title() ),
				'link'    => $link,
				'date'    => (int) $item->get_date( 'U' ),
				'excerpt' => wp_trim_words( wp_strip_all_tags( (string) $item->get_description() ), 24, '…' ),
				'image'   => balt_rss_news_image( $item ),
			);
		}
	}

	remove_filter( 'wp_feed_cache_transient_lifetime', 'balt_rss_news_cache_lifetime' );

	usort( $articles, static fn( $a, $b ) => $b['date'] <=> $a['date'] );

	return array(
		'articles' => array_slice( $articles, 0, 6 ),
		'home_url' => $home_url,
	);
}

/** Optional tab sources reuse the Media Center's validated public content choices. */
add_filter( 'acf/load_field/key=field_balt_rss_news_tab_content', static function ( $field ) {
	$field['choices'] = balt_media_center_source_choices();
	return $field;
} );
add_filter( 'acf/load_field/key=field_balt_rss_news_event_category', static function ( $field ) {
	$field['choices'] = array( '0' => __( 'All events', 'baltimore' ) );
	if ( taxonomy_exists( 'tribe_events_cat' ) ) {
		$terms = get_terms( array( 'taxonomy' => 'tribe_events_cat', 'hide_empty' => false ) );
		if ( ! is_wp_error( $terms ) ) {
			foreach ( $terms as $term ) {
				$field['choices'][ $term->term_id ] = $term->name;
			}
		}
	}
	return $field;
} );

function balt_rss_news_tab_data( array $row ): array {
	$source = $row['tab_source'] ?? 'rss';
	$limit = max( 1, min( 6, (int) ( $row['item_count'] ?? 6 ) ) );
	$result = array( 'articles' => array(), 'home_url' => '', 'external' => 'rss' === $source );
	if ( 'rss' === $source ) {
		$urls = array_column( array_filter( (array) ( $row['feeds'] ?? array() ), 'is_array' ), 'url' );
		$result = array_merge( $result, balt_rss_news_articles( $urls ) );
		$result['articles'] = array_slice( $result['articles'], 0, $limit );
		return $result;
	}
	$query = array( 'post_status' => 'publish', 'has_password' => false, 'posts_per_page' => $limit, 'ignore_sticky_posts' => true );
	if ( 'events' === $source ) {
		if ( ! function_exists( 'tribe_get_events' ) || ! function_exists( 'tribe_get_start_date' ) || ! post_type_exists( 'tribe_events' ) ) {
			return $result;
		}
		$query['eventDisplay'] = 'list';
		$query['start_date'] = current_time( 'mysql' );
		$query['orderby'] = 'event_date';
		$query['order'] = 'ASC';
		$category = absint( $row['event_category'] ?? 0 );
		if ( $category ) {
			$query['tax_query'] = array( array( 'taxonomy' => 'tribe_events_cat', 'field' => 'term_id', 'terms' => $category ) );
		}
		$posts = tribe_get_events( $query );
		$result['home_url'] = function_exists( 'tribe_get_events_link' ) ? tribe_get_events_link() : get_post_type_archive_link( 'tribe_events' );
	} elseif ( 'local' === $source ) {
		$scope = balt_media_center_resolve_source( (string) ( $row['tab_content'] ?? '' ) );
		if ( ! $scope ) { return $result; }
		$query['post_type'] = $scope['post_type'];
		$query['orderby'] = 'date';
		$query['order'] = 'DESC';
		if ( $scope['taxonomy'] ) {
			$query['tax_query'] = array( array( 'taxonomy' => $scope['taxonomy'], 'field' => 'term_id', 'terms' => $scope['term_id'] ) );
		}
		$posts = get_posts( $query );
		$result['home_url'] = $scope['archive_url'] ?: ( 'post' === $scope['post_type'] ? get_permalink( (int) get_option( 'page_for_posts' ) ) : '' );
	} else {
		return $result;
	}
	foreach ( $posts as $item ) {
		if ( 'publish' !== $item->post_status || '' !== $item->post_password ) { continue; }
		$date = get_post_timestamp( $item );
		if ( 'events' === $source ) {
			$start = tribe_get_start_date( $item->ID, true, 'Y-m-d H:i:s' );
			$parsed = date_create_immutable( $start, wp_timezone() );
			$date = $parsed ? $parsed->getTimestamp() : 0;
		}
		$result['articles'][] = array(
			'title' => get_the_title( $item ), 'link' => get_permalink( $item ),
			'date' => $date, 'image_id' => get_post_thumbnail_id( $item ),
			'excerpt' => wp_trim_words( wp_strip_all_tags( get_the_excerpt( $item ) ), 24, '…' ),
		);
	}
	return $result;
}
