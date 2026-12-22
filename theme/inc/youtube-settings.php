<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
function balt_youtube_sanitize_channel( $value ): string {
	return is_string( $value ) && preg_match( '/^UC[A-Za-z0-9_-]{22}$/D', trim( $value ) ) ? trim( $value ) : '';
}
function balt_youtube_channel(): string {
	return balt_youtube_sanitize_channel( get_theme_mod( 'balt_youtube_channel', 'UC9tMZ-dKjTnO15dpu7lga1Q' ) );
}
function balt_youtube_channel_url(): string {
	$id = balt_youtube_channel();
	return $id ? 'https://www.youtube.com/channel/' . $id : '';
}
add_action( 'customize_register', static function ( $customizer ) {
	$customizer->add_section( 'balt_video_settings', array( 'title' => __( 'Video Settings', 'baltimore' ) ) );
	$customizer->add_setting( 'balt_youtube_channel', array( 'default' => 'UC9tMZ-dKjTnO15dpu7lga1Q', 'sanitize_callback' => 'balt_youtube_sanitize_channel' ) );
	$customizer->add_control( 'balt_youtube_channel', array( 'section' => 'balt_video_settings', 'label' => __( 'YouTube Channel ID', 'baltimore' ), 'type' => 'text' ) );
} );
function balt_youtube_videos( int $limit ): array {
	$id = balt_youtube_channel();
	if ( ! $id ) { return array(); }
	$key = 'balt_yt_' . md5( $id );
	$cached = get_transient( $key );
	if ( is_array( $cached ) ) { return array_slice( $cached, 0, $limit ); }
	$response = wp_safe_remote_get( 'https://www.youtube.com/feeds/videos.xml?channel_id=' . $id, array( 'timeout' => 5, 'limit_response_size' => 524288 ) );
	$items = array();
	if ( ! is_wp_error( $response ) && 200 === wp_remote_retrieve_response_code( $response ) && function_exists( 'simplexml_load_string' ) ) {
		$xml = simplexml_load_string( wp_remote_retrieve_body( $response ), 'SimpleXMLElement', LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING );
		if ( $xml ) {
			foreach ( $xml->entry as $entry ) {
				$video = (string) $entry->children( 'http://www.youtube.com/xml/schemas/2015' )->videoId;
				if ( ! preg_match( '/^[A-Za-z0-9_-]{11}$/D', $video ) ) { continue; }
				$items[] = array( 'id' => $video, 'title' => (string) $entry->title, 'date' => strtotime( (string) $entry->published ) ?: 0 );
			}
		}
	}
	if ( $items ) {
		usort( $items, static function ( $a, $b ) { return $b['date'] <=> $a['date']; } );
		set_transient( $key, $items, HOUR_IN_SECONDS );
		set_transient( $key . '_stale', $items, 7 * DAY_IN_SECONDS );
	} else {
		$items = get_transient( $key . '_stale' );
		$items = is_array( $items ) ? $items : array();
		set_transient( $key, $items, 5 * MINUTE_IN_SECONDS );
	}
	return array_slice( $items, 0, $limit );
}
add_action( 'wp_enqueue_scripts', static function () {
	$asset = '/assets/js/youtube-modal.js';
	wp_enqueue_script( 'balt-youtube-modal', get_template_directory_uri() . $asset, array(), md5_file( get_template_directory() . $asset ), true );
} );
