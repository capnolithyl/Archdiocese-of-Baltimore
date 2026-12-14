<?php
declare(strict_types=1);

define( 'ABSPATH', __DIR__ . '/' );
function add_filter( ...$args ): void {}

class WP_Block_Type_Registry {
	public static function get_instance(): self { return new self(); }
	public function get_all_registered(): array {
		return array_fill_keys( array( 'core/rss', 'dpi/five-pillars', 'dpi/community-slider', 'core/paragraph', 'core/image', 'balt/rss-news' ), true );
	}
}

require_once dirname( __DIR__ ) . '/theme/inc/editor-blocks.php';

function check( $actual, $expected, string $case ): void {
	if ( $actual !== $expected ) {
		throw new RuntimeException( $case . ' failed: ' . var_export( $actual, true ) );
	}
}

check( balt_hide_core_rss_block( true ), array( 'core/paragraph', 'core/image', 'balt/rss-news' ), 'Default allowed set' );
check( balt_hide_core_rss_block( array( 'core/rss', 'dpi/five-pillars', 'dpi/community-slider', 'core/image', 'balt/rss-news' ) ), array( 'core/image', 'balt/rss-news' ), 'Existing restrictions' );
check( balt_hide_core_rss_block( false ), false, 'All blocks forbidden' );
echo "Built-in RSS and unused DPI blocks hidden; custom RSS News retained\n";

check( balt_hide_core_rss_block( array( 'dpi/five-pillars' ) ), array(), 'Pillars cannot be inserted even if plugin registered it' );
$theme = dirname( __DIR__ ) . '/theme';
if ( is_dir( $theme . '/dpi-blocks/blocks/five-pillars' ) || is_file( $theme . '/acf-json/group_dpi_five_pillars.json' ) ) {
	throw new RuntimeException( 'Retired Pillars block files remain' );
}
if ( str_contains( file_get_contents( $theme . '/inc/ported-dpi-blocks.php' ), 'five-pillars' ) ) {
	throw new RuntimeException( 'Retired Pillars block still appears in theme registration' );
}

check( balt_hide_core_rss_block( array( 'dpi/community-slider' ) ), array(), 'Community Slider cannot be inserted even if plugin registered it' );
if ( is_dir( $theme . '/dpi-blocks/blocks/community-slider' ) || is_file( $theme . '/acf-json/group_dpi_community_slider.json' ) ) {
	throw new RuntimeException( 'Retired Community Slider files remain' );
}
if ( str_contains( file_get_contents( $theme . '/inc/ported-dpi-blocks.php' ), 'community-slider' ) || str_contains( file_get_contents( $theme . '/assets/ported-dpi/js/blocks.js' ), 'community-slider' ) ) {
	throw new RuntimeException( 'Retired Community Slider references remain' );
}
