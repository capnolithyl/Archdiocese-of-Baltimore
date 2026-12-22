<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function balt_news_url(): string {
	$page = get_page_by_path( 'news' );
	if ( $page && 'publish' === $page->post_status && (int) $page->ID !== (int) get_option( 'page_on_front' ) ) {
		return get_permalink( $page );
	}
	$id = (int) get_option( 'page_for_posts' );
	if ( $id && $id !== (int) get_option( 'page_on_front' ) && 'publish' === get_post_status( $id ) ) {
		return get_permalink( $id );
	}
	$pages = get_posts( array(
		'post_type' => 'page',
		'post_status' => 'publish',
		'numberposts' => 1,
		'post__not_in' => array( (int) get_option( 'page_on_front' ) ),
		'meta_key' => '_wp_page_template',
		'meta_value' => 'page-templates/news.php',
	) );
	return $pages ? get_permalink( $pages[0] ) : home_url( '/news/' );
}

function balt_news_categories(): array {
	$terms = get_categories( array( 'hide_empty' => true, 'orderby' => 'name' ) );
	return is_wp_error( $terms ) ? array() : $terms;
}

add_action( 'wp_enqueue_scripts', static function () {
	if ( is_home() || is_page( 'news' ) || is_page_template( 'page-templates/news.php' ) ) {
		$asset = '/assets/js/media-center-page.js';
		wp_enqueue_script( 'balt-media-center-page', get_template_directory_uri() . $asset, array(), md5_file( get_template_directory() . $asset ) ?: BALT_VERSION, true );
	}
} );
