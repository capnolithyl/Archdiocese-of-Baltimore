<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function balt_post_share_enabled( $post = null ): bool {
	$post = get_post( $post );
	return $post && 'publish' === $post->post_status && ! $post->post_password
		&& is_post_type_viewable( $post->post_type )
		&& in_array( $post->post_type, (array) apply_filters( 'balt_share_post_types', array( 'post', 'balt_campaign', 'tribe_events', 'balt_event' ) ), true );
}

function balt_render_post_share(): void {
	if ( ! is_singular() || ! balt_post_share_enabled() ) { return; }
	get_template_part( 'template-parts/components/post-share' );
}

add_action( 'wp_enqueue_scripts', static function () {
	if ( is_singular() && balt_post_share_enabled( get_queried_object_id() ) ) {
		wp_enqueue_script( 'balt-post-share', get_template_directory_uri() . '/template-parts/components/post-share.js', array(), BALT_VERSION, true );
	}
} );

// TEC classic single-event template, independently of the theme's generic single template.
add_action( 'tribe_events_single_event_before_the_content', 'balt_render_post_share' );
