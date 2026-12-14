<?php
define( 'ABSPATH', __DIR__ );
function get_field( $key ) { return $GLOBALS['fields'][$key] ?? null; }
function __( $s, $domain ) { return $s; }
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function esc_attr( $s ) { return esc_html( $s ); }
function esc_attr_e( $s, $domain ) { echo esc_attr( $s ); }
function esc_html_e( $s, $domain ) { echo esc_html( $s ); }
function esc_url( $s ) { return preg_match( '#^(https?://|/)#', (string) $s ) ? esc_attr( $s ) : ''; }
function wp_unique_id( $prefix ) { return $prefix . '1'; }
function get_block_wrapper_attributes( $attrs = [] ) { return 'class="' . esc_attr( $attrs['class'] ?? '' ) . '"'; }
function balt_media_center_types() { return [ 'balt_campaign' => [] ]; }
function balt_media_center_resolve_source( $source ) {
	return [ 'label' => 'Campaigns', 'post_type' => 'balt_campaign', 'taxonomy' => '', 'archive_url' => '/campaigns/' ];
}
function balt_media_center_page_url() { return $GLOBALS['hub_url']; }
function balt_media_center_filtered_url( $type ) { return '/media-center/?media=campaigns'; }
function get_posts( $args ) { return []; }
function check( $ok, $message ) { if ( ! $ok ) throw new RuntimeException( $message ); }
function render_center( $fields = [], $is_preview = false, $hub = '/media-center/' ) {
	$GLOBALS['fields'] = array_merge( [ 'heading' => 'Media Center', 'eyebrow' => 'Latest from Media' ], $fields );
	$GLOBALS['hub_url'] = $hub;
	ob_start();
	require dirname( __DIR__ ) . '/theme/blocks/media-center/render.php';
	return ob_get_clean();
}
$default = render_center();
check( preg_match( '#<header[^>]*>.*?<a[^>]*href="/media-center/"[^>]*>View All Media</a>.*?</header>#s', $default ), 'Default header CTA is missing' );
check( substr_count( $default, 'href="/media-center/"' ) === 1, 'Duplicate hub CTA' );
check( str_contains( $default, 'href="/media-center/?media=campaigns"' ) && str_contains( $default, 'View All Campaigns' ), 'Category CTA changed' );
check( str_contains( $default, 'items-center justify-between' ) && str_contains( $default, 'border-2 border-primary' ), 'Desktop header or outline styling missing' );
$custom = [ 'view_all_link' => [ 'url' => '/custom-media/', 'title' => 'All News & Media', 'target' => '_blank' ] ];
$html = render_center( $custom );
check( str_contains( $html, 'href="/custom-media/" target="_blank" rel="noopener noreferrer">All News &amp; Media</a>' ), 'Custom title, URL or target missing' );
check( ! str_contains( $html, 'href="/media-center/"' ), 'Custom link should replace fallback' );
check( preg_match( '#<header[^>]*>.*?<span class="btn[^"]*"[^>]*>All News &amp; Media</span>.*?</header>#s', render_center( $custom, true ) ), 'Preview CTA must be non-navigable' );
check( str_contains( render_center( [ 'heading_alignment' => 'center' ] ), 'flex flex-col items-center gap-4 text-center' ), 'Center alignment not preserved' );
check( ! str_contains( render_center( [], false, '' ), 'View All Media' ), 'Missing hub should not create broken link' );
check( str_contains( render_center( [ 'view_all_link' => [ 'url' => 'javascript:bad', 'title' => 'Bad' ] ] ), 'href="/media-center/"' ), 'Invalid override must fall back safely' );
check( str_contains( render_center( [ 'view_all_link' => [ 'url' => '/custom-media/', 'title' => '' ] ] ), 'href="/custom-media/">View All Media</a>' ), 'Missing custom label should use default' );
echo "Media Center header link rendering passed\n";
