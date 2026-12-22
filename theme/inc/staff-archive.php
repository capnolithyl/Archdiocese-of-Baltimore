<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
function balt_staff_departments(): array {
	$terms = get_terms( array( 'taxonomy' => 'balt_staff_department', 'hide_empty' => true, 'orderby' => 'name' ) );
	return is_wp_error( $terms ) ? array() : $terms;
}
add_action( 'wp_enqueue_scripts', static function () {
	if ( is_post_type_archive( 'balt_staff' ) || is_tax( 'balt_staff_department' ) ) {
		$asset = '/assets/js/media-center-page.js';
		wp_enqueue_script( 'balt-media-center-page', get_template_directory_uri() . $asset, array(), md5_file( get_template_directory() . $asset ) ?: BALT_VERSION, true );
	}
} );
add_action( 'pre_get_posts', static function ( $query ) {
	if ( ! is_admin() && $query->is_main_query() && ( $query->is_post_type_archive( 'balt_staff' ) || $query->is_tax( 'balt_staff_department' ) ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'title' => 'ASC', 'ID' => 'ASC' ) );
		$query->set( 'has_password', false );
	}
} );
