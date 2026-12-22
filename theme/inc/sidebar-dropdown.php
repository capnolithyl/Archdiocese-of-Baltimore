<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
add_action( 'wp_enqueue_scripts', static function () {
	$asset = '/assets/js/sidebar-dropdown.js';
	wp_enqueue_script( 'balt-sidebar-dropdown', get_template_directory_uri() . $asset, array(), md5_file( get_template_directory() . $asset ) ?: BALT_VERSION, true );
} );
