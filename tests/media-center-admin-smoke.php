<?php
define( 'ABSPATH', __DIR__ );
class WP_Post {
	public function __construct( public int $ID, public string $post_type = 'page', public string $post_status = 'publish' ) {}
}
$posts = array( 1 => new WP_Post( 1 ), 2 => new WP_Post( 2 ), 3 => new WP_Post( 3, 'post' ), 4 => new WP_Post( 4, 'page', 'draft' ) );
$templates = array( 1 => 'page-templates/media-center.php', 2 => 'default', 3 => 'page-templates/media-center.php', 4 => 'page-templates/media-center.php' );
$allowed = true;
$removed = array();
$boxes = array();
function add_action( ...$args ) {}
function add_filter( ...$args ) {}
function get_page_template_slug( $id ) { return $GLOBALS['templates'][$id] ?? ''; }
function get_post( $id ) { return $GLOBALS['posts'][$id] ?? null; }
function absint( $id ) { return abs( (int) $id ); }
function current_user_can( ...$args ) { return $GLOBALS['allowed']; }
function remove_post_type_support( ...$args ) { $GLOBALS['removed'][] = $args; }
function add_meta_box( ...$args ) { $GLOBALS['boxes'][] = $args; }
function __( $s, $domain ) { return $s; }
function esc_html_e( $s, $domain ) { echo htmlspecialchars( $s ); }
function esc_attr_e( $s, $domain ) { echo htmlspecialchars( $s ); }
function esc_url( $s ) { return htmlspecialchars( $s ); }
function get_permalink( $p ) { return 'https://example.test/media-center/'; }
function get_preview_post_link( $p ) { return 'https://example.test/?page_id=' . $p->ID . '&preview=true'; }
function check( $condition, $message ) { if ( ! $condition ) { throw new RuntimeException( $message ); } }
require dirname( __DIR__ ) . '/theme/inc/media-center-editor.php';
check( ! balt_media_center_use_block_editor( true, $posts[1] ), 'Media Center uses classic screen' );
check( balt_media_center_use_block_editor( true, $posts[2] ), 'Regular page keeps Gutenberg' );
check( balt_media_center_use_block_editor( true, $posts[3] ), 'Posts are unaffected' );
check( ! balt_media_center_use_block_editor( false, $posts[2] ), 'Existing false setting is respected' );
$_SERVER['REQUEST_METHOD'] = 'GET';
foreach ( array( 2, 3, 999, array( 1 ) ) as $id ) { $_GET['post'] = $id; balt_media_center_remove_content_editor(); }
check( ! $removed, 'Other requests do not alter page editor support' );
$_GET['post'] = 1;
$allowed = false;
balt_media_center_remove_content_editor();
check( ! $removed, 'Unauthorized edit cannot affect editor support' );
$allowed = true;
$_SERVER['REQUEST_METHOD'] = 'POST';
balt_media_center_remove_content_editor();
check( ! $removed, 'Save request keeps editor support' );
$_SERVER['REQUEST_METHOD'] = 'GET';
balt_media_center_remove_content_editor();
check( $removed === array( array( 'page', 'editor' ) ), 'Remove only the content editor on target screen' );
balt_media_center_add_preview_box( $posts[2] );
balt_media_center_add_preview_box( $posts[1] );
check( count( $boxes ) === 1 && $boxes[0][0] === 'balt-media-center-preview', 'Preview only on target template' );
ob_start(); balt_media_center_preview_box( $posts[1] ); $html = ob_get_clean();
check( str_contains( $html, '<iframe' ) && str_contains( $html, 'https://example.test/media-center/' ), 'Published frontend preview' );
ob_start(); balt_media_center_preview_box( $posts[4] ); $html = ob_get_clean();
check( str_contains( $html, 'preview=true' ), 'Draft preview URL' );
echo "Media Center template-scoped admin screen passed\n";
