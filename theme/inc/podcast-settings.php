<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }

function balt_captivate_url( $value ): string {
	if ( ! is_string( $value ) ) { return ''; }
	$url = esc_url_raw( trim( $value ), array( 'https' ) );
	$parts = wp_parse_url( $url );
	return is_array( $parts ) && 'https' === ( $parts['scheme'] ?? '' ) && 'player.captivate.fm' === ( $parts['host'] ?? '' ) && ! isset( $parts['user'], $parts['pass'] ) && ! isset( $parts['port'] ) ? $url : '';
}
add_action( 'customize_register', static function ( $customizer ) {
	$customizer->add_section( 'balt_podcast_settings', array( 'title' => __( 'Podcast Settings', 'baltimore' ) ) );
	foreach ( array( 'balt_captivate_show' => __( 'Captivate Show Player URL', 'baltimore' ), 'balt_captivate_latest' => __( 'Captivate Latest Episode Player URL', 'baltimore' ) ) as $key => $label ) {
		$customizer->add_setting( $key, array( 'default' => '', 'sanitize_callback' => 'balt_captivate_url' ) );
		$customizer->add_control( $key, array( 'section' => 'balt_podcast_settings', 'label' => $label, 'type' => 'url' ) );
	}
} );
function balt_captivate_player( bool $compact ): void {
	$show = balt_captivate_url( get_theme_mod( 'balt_captivate_show', '' ) );
	$latest = $compact ? balt_captivate_url( get_theme_mod( 'balt_captivate_latest', '' ) ) : '';
	$url = $latest ?: $show;
	if ( ! $url ) {
		echo '<p>' . esc_html__( 'Podcast player is not configured yet.', 'baltimore' ) . '</p>';
		return;
	}
	$height = $latest ? 200 : 600;
	printf( '<div class="w-full overflow-hidden rounded-control"><iframe src="%s" title="%s" width="100%%" height="%d" style="display:block;width:100%%;border:0" loading="lazy" allow="autoplay" ></iframe></div>', esc_url( $url ), esc_attr__( 'Captivate podcast player', 'baltimore' ), $height );
}
