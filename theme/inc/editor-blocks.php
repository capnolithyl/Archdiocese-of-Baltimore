<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hide WordPress's basic RSS block and the unused DPI Pillars and Community Slider blocks from the inserter.
 * Keep plugin-owned legacy content renderable if the plugin is active; leave balt/rss-news available.
 */
function balt_hide_core_rss_block( $allowed_blocks ) {
	if ( false === $allowed_blocks ) {
		return false;
	}

	if ( true === $allowed_blocks ) {
		$allowed_blocks = array_keys( WP_Block_Type_Registry::get_instance()->get_all_registered() );
	}

	return array_values( array_diff( $allowed_blocks, array( 'core/rss', 'dpi/five-pillars', 'dpi/community-slider' ) ) );
}
add_filter( 'allowed_block_types_all', 'balt_hide_core_rss_block', PHP_INT_MAX );
