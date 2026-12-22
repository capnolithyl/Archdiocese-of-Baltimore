<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function balt_register_media_center_block(): void {
	register_block_type( get_template_directory() . '/blocks/media-center' );
}
add_action( 'init', 'balt_register_media_center_block', 5 );

function balt_render_media_center_block( $block, $content = '', $is_preview = false, $post_id = 0, $wp_block = null, $context = null ): void {
	require get_template_directory() . '/blocks/media-center/render.php';
}
/**
 * Selectable Media Center sources: public posts/CPTs or their hierarchical categories.
 * Entries use a stable post type and taxonomy/term ID to avoid ambiguous term names.
 */
function balt_media_center_source_choices(): array {
	static $choices = null;
	if ( null !== $choices ) {
		return $choices;
	}

	$choices = array( 'type:balt_podcast' => __( 'Podcasts (Captivate)', 'baltimore' ), 'type:balt_video' => __( 'Videos (YouTube)', 'baltimore' ) );
	foreach ( get_post_types( array( 'public' => true ), 'objects' ) as $type => $object ) {
		if ( in_array( $type, array( 'attachment', 'page', 'balt_event', 'tribe_events' ), true ) ) {
			continue;
		}

		$plural = $object->labels->name;
		$choices[ 'type:' . $type ] = sprintf( __( '%s (all)', 'baltimore' ), $plural );

		foreach ( get_object_taxonomies( $type, 'objects' ) as $taxonomy => $taxonomy_object ) {
			if ( ! $taxonomy_object->public || ! $taxonomy_object->hierarchical ) {
				continue;
			}

			$terms = get_terms( array( 'taxonomy' => $taxonomy, 'hide_empty' => false ) );
			if ( is_wp_error( $terms ) ) {
				continue;
			}
			foreach ( $terms as $term ) {
				$choices[ 'term:' . $type . ':' . $taxonomy . ':' . $term->term_id ] = sprintf( '%s / %s', $plural, $term->name );
			}
		}
	}

	return $choices;
}

/** Populate the ACF repeater's searchable select from currently registered content. */
function balt_media_center_load_source_field( array $field ): array {
	$field['choices'] = balt_media_center_source_choices();
	return $field;
}
add_filter( 'acf/load_field/key=field_balt_media_center_tab_source', 'balt_media_center_load_source_field' );

/** Validate a saved tab source and resolve its label, query scope and archive link. */
function balt_media_center_resolve_source( string $source ): ?array {
	if ( 'type:balt_video' === $source ) {
		return array( 'post_type' => 'balt_video', 'type_label' => __( 'Video', 'baltimore' ), 'label' => __( 'Videos', 'baltimore' ), 'archive_url' => balt_youtube_channel_url(), 'taxonomy' => '', 'term_id' => 0 );
	}
	if ( 'type:balt_podcast' === $source ) {
		return array( 'post_type' => 'balt_podcast', 'type_label' => __( 'Podcast', 'baltimore' ), 'label' => __( 'Podcasts', 'baltimore' ), 'archive_url' => balt_media_center_filtered_url( 'balt_podcast' ), 'taxonomy' => '', 'term_id' => 0 );
	}
	$parts = explode( ':', $source );
	if ( ! in_array( $parts[0] ?? '', array( 'type', 'term' ), true ) ) {
		return null;
	}

	$is_term = 'term' === $parts[0];
	if ( count( $parts ) !== ( $is_term ? 4 : 2 ) ) {
		return null;
	}

	$type = $parts[1];
	$object = get_post_type_object( $type );
	if ( ! $object || ! $object->public || in_array( $type, array( 'attachment', 'page', 'balt_event', 'tribe_events' ), true ) ) {
		return null;
	}

	$details = array(
		'post_type'  => $type,
		'type_label' => $object->labels->singular_name,
		'label'      => $object->labels->name,
		'archive_url' => get_post_type_archive_link( $type ),
		'taxonomy'   => '',
		'term_id'    => 0,
	);
	if ( ! $is_term ) {
		return $details;
	}

	$taxonomy = $parts[2];
	$id       = $parts[3];
	if ( ! ctype_digit( $id ) || 0 === (int) $id || ! is_object_in_taxonomy( $type, $taxonomy ) ) {
		return null;
	}

	$tax_object = get_taxonomy( $taxonomy );
	if ( ! $tax_object || ! $tax_object->public || ! $tax_object->hierarchical ) {
		return null;
	}

	$term = get_term( (int) $id, $taxonomy );
	if ( ! $term instanceof WP_Term ) {
		return null;
	}

	$link = get_term_link( $term );
	$details['label']       = $term->name;
	$details['archive_url'] = is_wp_error( $link ) ? false : $link;
	$details['taxonomy']    = $taxonomy;
	$details['term_id']     = $term->term_id;
	return $details;
}


/** Media hub excludes events without deleting any previously created records. */
function balt_media_center_types(): array {
	$types = array_diff_key( balt_media_types(), array( 'balt_event' => true ) );
	return array_slice( $types, 0, 1, true ) + array( 'balt_podcast' => array( 'singular' => __( 'Podcast', 'baltimore' ), 'plural' => __( 'Podcasts', 'baltimore' ), 'slug' => 'podcasts', 'icon' => 'dashicons-microphone' ), 'balt_video' => array( 'singular' => __( 'Video', 'baltimore' ), 'plural' => __( 'Videos', 'baltimore' ), 'slug' => 'videos', 'icon' => 'dashicons-video-alt3' ) ) + $types;
}

/** Accept only the six public media slugs, in design order. Empty means all. */
function balt_media_center_selection( $value ): array {
	$values = is_string( $value ) ? explode( ',', $value ) : ( is_array( $value ) ? $value : array() );
	$values = array_filter( $values, 'is_string' );
	return array_values( array_filter( array_column( balt_media_center_types(), 'slug' ), static function ( $slug ) use ( $values ) {
		return in_array( $slug, $values, true );
	} ) );
}

/** Find the published page assigned to the template, independent of its slug. */
function balt_media_center_page_url(): string {
	static $url = null;
	if ( null !== $url ) { return $url; }
	$pages = get_posts( array(
		'post_type' => 'page', 'post_status' => 'publish', 'has_password' => false,
		'numberposts' => 1, 'orderby' => 'ID', 'order' => 'ASC',
		'meta_key' => '_wp_page_template', 'meta_value' => 'page-templates/media-center.php',
	) );
	$url = $pages ? (string) get_permalink( $pages[0]->ID ) : '';
	return $url;
}

function balt_media_center_filtered_url( string $post_type ): string {
	$type = balt_media_center_types()[ $post_type ] ?? null;
	$url = balt_media_center_page_url();
	return $type && $url ? add_query_arg( 'media', $type['slug'], $url ) : '';
}

/** Latest seven cards per selected type, queried only from public records. */
function balt_media_center_sections( array $selected ): void {
	foreach ( balt_media_center_types() as $type => $data ) {
		if ( $selected && ! in_array( $data['slug'], $selected, true ) ) { continue; }
		if ( 'balt_podcast' === $type ) {
			echo '<section class="py-8"><h2 class="mb-6 font-heading text-3xl font-bold">' . esc_html( $data['plural'] ) . '</h2>';
			balt_captivate_player( false );
			echo '</section>';
			continue;
		}
		$posts = 'balt_video' === $type ? balt_youtube_videos( 7 ) : get_posts( array(
			'post_type' => $type, 'post_status' => 'publish', 'has_password' => false,
			'numberposts' => 7, 'orderby' => array( 'date' => 'DESC', 'ID' => 'DESC' ),
			'suppress_filters' => false,
		) );
		get_template_part( 'template-parts/components/media-category-section', null, array(
			'type' => $type, 'data' => $data, 'posts' => $posts,
			'archive_url' => 'balt_video' === $type ? balt_youtube_channel_url() : null,
		) );
	}
}

/** Read-only REST endpoint uses the same server-rendered sections as the page. */
function balt_media_center_rest( WP_REST_Request $request ): WP_REST_Response {
	$selected = balt_media_center_selection( $request->get_param( 'media' ) );
	ob_start();
	balt_media_center_sections( $selected );
	$html = (string) ob_get_clean();
	return new WP_REST_Response( array( 'html' => $html, 'selected' => $selected ) );
}
function balt_media_center_register_rest(): void {
	register_rest_route( 'balt/v1', '/media-center', array(
		'methods' => WP_REST_Server::READABLE,
		'callback' => 'balt_media_center_rest',
		'permission_callback' => '__return_true',
	) );
}
add_action( 'rest_api_init', 'balt_media_center_register_rest' );
