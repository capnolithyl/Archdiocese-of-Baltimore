<?php
/**
 * Ministries & Offices: canonical ministry records and non-linkable groups.
 *
 * @package Archdiocese_of_Baltimore
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function balt_register_ministry_post_type(): void {
	register_post_type( 'balt_ministry', array(
		'labels' => array(
			'name'          => __( 'Ministries', 'baltimore' ),
			'singular_name' => __( 'Ministry', 'baltimore' ),
			'add_new_item'  => __( 'Add Ministry', 'baltimore' ),
			'edit_item'     => __( 'Edit Ministry', 'baltimore' ),
			'all_items'     => __( 'All Ministries', 'baltimore' ),
			'search_items'  => __( 'Search Ministries', 'baltimore' ),
		),
		'public'       => true,
		'has_archive'  => 'ministries',
		'rewrite'      => array( 'slug' => 'ministry', 'with_front' => false ),
		'show_in_rest' => true,
		'menu_icon'    => 'dashicons-networking',
		'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions' ),
	) );

	// Groups organize the directory; they are not public destinations.
	register_taxonomy( 'balt_ministry_group', 'balt_ministry', array(
		'labels' => array(
			'name'          => __( 'Ministry Groups', 'baltimore' ),
			'singular_name' => __( 'Ministry Group', 'baltimore' ),
			'add_new_item'  => __( 'Add Ministry Group', 'baltimore' ),
		),
		'public'             => false,
		'publicly_queryable' => false,
		'show_ui'            => true,
		'show_in_rest'       => true,
		'show_admin_column'  => true,
		'show_in_nav_menus'  => false,
		'hierarchical'       => true,
		'rewrite'            => false,
		'query_var'          => false,
	) );
}
add_action( 'init', 'balt_register_ministry_post_type', 0 );

/** The archive is a complete alphabetical directory, not a paged feed. */
function balt_ministry_archive_query( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() || ! $query->is_post_type_archive( 'balt_ministry' ) ) {
		return;
	}
	$query->set( 'posts_per_page', -1 );
	$query->set( 'nopaging', true );
	$query->set( 'post_status', 'publish' );
	$query->set( 'has_password', false );
	$query->set( 'orderby', array( 'title' => 'ASC', 'ID' => 'ASC' ) );
}
add_action( 'pre_get_posts', 'balt_ministry_archive_query', 20 );

/** Match the Figma ordering: “The Office…” sorts under O, not T. */
function balt_ministry_sort_key( string $title ): string {
	return (string) preg_replace( '/^the\s+/i', '', trim( html_entity_decode( wp_strip_all_tags( $title ), ENT_QUOTES, 'UTF-8' ) ) );
}

function balt_ministry_compare( array $a, array $b ): int {
	return strnatcasecmp( balt_ministry_sort_key( $a['title'] ), balt_ministry_sort_key( $b['title'] ) )
		?: strnatcasecmp( $a['title'], $b['title'] )
		?: strcmp( $a['key'], $b['key'] );
}

/** Resolve nested administrative terms to their top-level directory group. */
function balt_ministry_root_group( WP_Term $term ): WP_Term {
	$visited = array();
	while ( $term->parent && ! isset( $visited[ $term->term_id ] ) ) {
		$visited[ $term->term_id ] = true;
		$parent = get_term( $term->parent, 'balt_ministry_group' );
		if ( ! $parent instanceof WP_Term || isset( $visited[ $parent->term_id ] ) ) {
			break;
		}
		$term = $parent;
	}
	return $term;
}

/**
 * A ministry with no groups is a direct link. A grouped ministry appears under
 * every distinct assigned top-level group; empty groups are not rendered.
 */
function balt_ministry_directory_entries( array $posts ): array {
	$entries = array();
	$seen = array();
	foreach ( $posts as $post ) {
		if ( ! $post instanceof WP_Post || 'balt_ministry' !== $post->post_type || 'publish' !== $post->post_status || '' !== $post->post_password || isset( $seen[ $post->ID ] ) ) {
			continue;
		}
		$seen[ $post->ID ] = true;
		$title = trim( (string) get_the_title( $post ) );
		$url = get_permalink( $post );
		if ( '' === $title || ! $url ) {
			continue;
		}
		$item = array( 'key' => 'post-' . $post->ID, 'title' => $title, 'url' => $url, 'children' => array() );
		$terms = get_the_terms( $post->ID, 'balt_ministry_group' );
		$groups = array();
		foreach ( is_array( $terms ) ? $terms : array() as $term ) {
			if ( $term instanceof WP_Term ) {
				$root = balt_ministry_root_group( $term );
				$groups[ $root->term_id ] = $root;
			}
		}
		if ( ! $groups ) {
			$entries[ $item['key'] ] = $item;
			continue;
		}
		foreach ( $groups as $group ) {
			$key = 'group-' . $group->term_id;
			if ( ! isset( $entries[ $key ] ) ) {
				$entries[ $key ] = array( 'key' => $key, 'title' => $group->name, 'url' => '', 'children' => array() );
			}
			$entries[ $key ]['children'][] = $item;
		}
	}
	foreach ( $entries as &$entry ) {
		usort( $entry['children'], 'balt_ministry_compare' );
	}
	unset( $entry );
	$entries = array_values( $entries );
	usort( $entries, 'balt_ministry_compare' );
	return $entries;
}

/** Keep alphabetical order down each independent column (20 => 7/7/6). */
function balt_ministry_directory_columns( array $entries, int $count = 3 ): array {
	$count = max( 1, min( $count, count( $entries ) ) );
	$columns = array();
	for ( $i = 0; $i < $count && $entries; $i++ ) {
		$size = (int) ceil( count( $entries ) / ( $count - $i ) );
		$columns[] = array_splice( $entries, 0, $size );
	}
	return $columns;
}

/** Editable archive hero, with the shared theme fallback image. */
function balt_ministry_archive_hero(): array {
	$title = function_exists( 'get_field' ) ? trim( (string) get_field( 'balt_ministries_hero_title', 'option' ) ) : '';
	$eyebrow = function_exists( 'get_field' ) ? trim( (string) get_field( 'balt_ministries_hero_eyebrow', 'option' ) ) : '';
	$image = function_exists( 'get_field' ) ? (int) get_field( 'balt_ministries_hero_image', 'option' ) : 0;
	return array(
		'hero_title' => $title ?: __( 'Ministries & Offices', 'baltimore' ),
		'eyebrow'    => $eyebrow ?: __( 'Archdiocese of Baltimore', 'baltimore' ),
		'image_id'   => $image ?: (int) balt_get_default_featured_image_id(),
	);
}

/** Adapt the existing alphabetical ministry catalog to the shared policy navigation. */
function balt_ministry_sidebar_entries( array $posts ): array {
	$by_key = array();
	foreach ( $posts as $post ) {
		if ( $post instanceof WP_Post ) { $by_key[ 'post-' . $post->ID ] = $post; }
	}
	$entries = array();
	foreach ( balt_ministry_directory_entries( $posts ) as $entry ) {
		if ( $entry['children'] ) {
			$term = get_term( (int) substr( $entry['key'], 6 ), 'balt_ministry_group' );
			if ( ! $term instanceof WP_Term ) { continue; }
			$entries[] = array( 'term' => $term, 'posts' => array_map( static fn( $child ) => $by_key[ $child['key'] ], $entry['children'] ) );
		} else {
			$entries[] = array( 'term' => null, 'posts' => array( $by_key[ $entry['key'] ] ) );
		}
	}
	return $entries;
}

function balt_ministry_navigation(): array {
	return balt_ministry_sidebar_entries( get_posts( array(
		'post_type' => 'balt_ministry',
		'post_status' => 'publish',
		'has_password' => false,
		'posts_per_page' => -1,
		'orderby' => array( 'title' => 'ASC', 'ID' => 'ASC' ),
		'suppress_filters' => false,
	) ) );
}

/** The group already supplies context: shorten explicit group-prefixed titles. */
function balt_ministry_sidebar_label( WP_Post $post, ?WP_Term $term = null ): string {
	$title = (string) get_the_title( $post->ID );
	if ( $term ) {
		if ( 0 === strcasecmp( trim( $title ), trim( $term->name ) ) ) {
			return __( 'About', 'baltimore' );
		}
		$prefix = $term->name . ':';
		if ( 0 === strncasecmp( $title, $prefix, strlen( $prefix ) ) ) {
			return trim( substr( $title, strlen( $prefix ) ) ) ?: $title;
		}
	}
	return $title;
}

/** Respect the existing editor-managed hero, then inherit the archive image. */
function balt_ministry_single_hero( int $id ): array {
	$archive = balt_ministry_archive_hero();
	$title = function_exists( 'get_field' ) ? trim( (string) get_field( 'balt_interior_title', $id ) ) : '';
	$eyebrow = function_exists( 'get_field' ) ? trim( (string) get_field( 'balt_interior_eyebrow', $id ) ) : '';
	return array(
		'hero_title' => $title ?: get_the_title( $id ),
		'eyebrow'    => $eyebrow ?: __( 'Ministries & Offices', 'baltimore' ),
		'image_id'   => (int) get_post_thumbnail_id( $id ) ?: $archive['image_id'],
		'heading_tag' => 'p',
	);
}
