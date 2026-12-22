<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function balt_news_url(): string {
	$id = (int) get_option( 'page_for_posts' );
	$page = $id ? get_post( $id ) : get_page_by_path( 'news' );
	return $page && 'publish' === $page->post_status ? get_permalink( $page ) : get_post_type_archive_link( 'post' );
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
