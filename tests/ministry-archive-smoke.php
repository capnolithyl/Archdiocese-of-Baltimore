<?php
declare(strict_types=1);
define( 'ABSPATH', __DIR__ );
class WP_Post {
	public function __construct( public int $ID, public string $post_title, public string $post_type = 'balt_ministry', public string $post_status = 'publish', public string $post_password = '' ) {}
}
class WP_Term {
	public function __construct( public int $term_id, public string $name, public int $parent = 0 ) {}
}
class WP_Query {
	public array $args = array();
	public function __construct( public bool $main = true, public bool $archive = true ) {}
	public function is_main_query() { return $this->main; }
	public function is_post_type_archive( $type ) { return $this->archive && 'balt_ministry' === $type; }
	public function set( $key, $value ) { $this->args[$key] = $value; }
}
function add_action( ...$args ) {}
function __( $s, $d ) { return $s; }
function esc_html( $s ) { return htmlspecialchars( $s, ENT_QUOTES ); }
function esc_url( $s ) { return esc_html( $s ); }
function esc_attr_e( $s, $d ) { echo esc_html( $s ); }
function esc_html_e( $s, $d ) { echo esc_html( $s ); }
function wp_strip_all_tags( $s ) { return strip_tags( $s ); }
function register_post_type( $name, $args ) { $GLOBALS['registered'][$name] = $args; }
function register_taxonomy( $name, $type, $args ) { $GLOBALS['registered'][$name] = $args; }
function is_admin() { return false; }
function get_the_title( $p ) { if ( is_int( $p ) ) { foreach ( $GLOBALS['posts'] ?? array() as $post ) { if ( $post->ID === $p ) { return $post->post_title; } } return ''; } return $p->post_title; }
function get_permalink( $p ) { return '/ministry/' . ( is_int( $p ) ? $p : $p->ID ) . '/'; }
function get_the_terms( $id, $tax ) { return $GLOBALS['membership'][$id] ?? false; }
function get_term( $id, $tax ) { return $GLOBALS['terms'][$id] ?? null; }
function balt_get_default_featured_image_id() { return 8; }
function check( $ok, $label ) { if ( ! $ok ) { throw new RuntimeException( $label ); } }
require dirname( __DIR__ ) . '/theme/inc/ministry-post-type.php';
balt_register_ministry_post_type();
check( $registered['balt_ministry']['has_archive'] === 'ministries' && $registered['balt_ministry']['show_in_rest'], 'Public Gutenberg CPT archive' );
check( ! $registered['balt_ministry_group']['publicly_queryable'] && ! $registered['balt_ministry_group']['rewrite'] && $registered['balt_ministry_group']['show_ui'], 'Groups are admin-only destinations' );
$q = new WP_Query(); balt_ministry_archive_query( $q );
check( $q->args['posts_per_page'] === -1 && $q->args['has_password'] === false && $q->args['post_status'] === 'publish', 'Archive query shows all public ministries' );
$q = new WP_Query( false ); balt_ministry_archive_query( $q ); check( ! $q->args, 'Secondary query unaffected' );
$q = new WP_Query( true, false ); balt_ministry_archive_query( $q ); check( ! $q->args, 'Other archive unaffected' );
$terms = array( 1 => new WP_Term( 1, 'Divine Worship' ), 2 => new WP_Term( 2, 'The Office of Black Catholic Ministries' ), 3 => new WP_Term( 3, 'Nested', 1 ) );
$membership = array( 3 => array( $terms[1], $terms[3] ), 4 => array( $terms[1] ), 5 => array( $terms[2] ) );
$posts = array( new WP_Post( 1, 'Prayer Ministry' ), new WP_Post( 2, 'Charismatic Renewal' ), new WP_Post( 3, 'Worship Resources' ), new WP_Post( 4, 'Liturgical Training' ), new WP_Post( 5, 'Parish Resources' ), new WP_Post( 6, 'Draft', 'balt_ministry', 'draft' ), new WP_Post( 7, 'Protected', 'balt_ministry', 'publish', 'pw' ), new WP_Post( 8, 'Other', 'post' ), new WP_Post( 3, 'Worship Resources' ) );
$entries = balt_ministry_directory_entries( $posts );
check( array_column( $entries, 'title' ) === array( 'Charismatic Renewal', 'Divine Worship', 'The Office of Black Catholic Ministries', 'Prayer Ministry' ), 'Alphabetical mixed directory, article ignored' );
check( array_column( $entries[1]['children'], 'title' ) === array( 'Liturgical Training', 'Worship Resources' ), 'Children sorted and nested membership deduplicated' );
check( $entries[1]['url'] === '' && $entries[0]['url'] === '/ministry/2/', 'Groups are not links' );
check( array_map( 'count', balt_ministry_directory_columns( range( 1, 20 ) ) ) === array( 7, 7, 6 ), 'Design column distribution' );
check( array_merge( ...balt_ministry_directory_columns( range( 1, 20 ) ) ) === range( 1, 20 ), 'Reading order remains alphabetical' );
check( balt_ministry_directory_columns( array() ) === array(), 'Empty archive' );
check( balt_ministry_archive_hero()['image_id'] === 8, 'Fallback image' );
$args = array( 'entries' => $entries );
ob_start(); require dirname( __DIR__ ) . '/theme/template-parts/components/ministry-directory.php'; $html = ob_get_clean();
check( substr_count( $html, '<details' ) === 2 && substr_count( $html, '<summary' ) === 2, 'Groups use native disclosures' );
check( strpos( $html, 'href="/ministry/2/"' ) !== false && strpos( $html, 'href="/ministry/3/"' ) !== false, 'Direct and nested ministry links' );
check( strpos( $html, 'group-1' ) === false, 'No group destination' );
echo "Ministries registration, public query, alphabetical groups, columns and accessible renderer passed\n";

function wp_unique_id( $prefix ) { return $prefix . '1'; }
function esc_attr( $s ) { return esc_html( (string) $s ); }
function get_posts( $args ) { $GLOBALS['sidebar_query'] = $args; return $GLOBALS['posts']; }
function get_post_thumbnail_id( $id ) { return 0; }
$nav = balt_ministry_navigation();
check( $sidebar_query['has_password'] === false && $sidebar_query['post_status'] === 'publish', 'Sidebar only queries public records' );
check( count( $nav ) === 4 && $nav[1]['term']->name === 'Divine Worship' && $nav[1]['posts'][0]->ID === 4, 'Shared sidebar data preserves sorted groups and links' );
check( balt_ministry_single_hero( 3 )['image_id'] === 8 && balt_ministry_single_hero( 3 )['hero_title'] === 'Worship Resources', 'Single hero inherits archive image and post title' );
$posts[] = new WP_Post( 9, 'Divine Worship: About' );
check( balt_ministry_sidebar_label( $posts[count($posts)-1], $terms[1] ) === 'About', 'Grouped sidebar removes duplicate group prefix' );
$args = array( 'variant' => 'ministries', 'entries' => $nav, 'current_id' => 3, 'archive_url' => '/ministries/', 'link_label' => 'balt_ministry_sidebar_label' );
ob_start(); require dirname( __DIR__ ) . '/theme/template-parts/components/policy-sidebar.php'; $markup = ob_get_clean();
check( str_contains( $markup, 'data-policy-active="1"' ) && str_contains( $markup, 'data-current-group' ), 'Current group opens automatically' );
check( str_contains( $markup, 'href="/ministries/"' ) && str_contains( $markup, 'aria-current="page"' ), 'Archive link and current ministry' );
check( ! str_contains( $markup, 'data-policy-search' ) && str_contains( $markup, 'All Ministries' ), 'Ministries have no search and use correct back label' );
echo "Ministry single hero and shared sidebar rendering passed\n";
