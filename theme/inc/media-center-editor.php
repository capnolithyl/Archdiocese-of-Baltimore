<?php
/**
 * Editor handling for the Media Center page template.
 * Saved Media Center pages use a dedicated, content-editor-free admin screen.
 * The Gutenberg preview remains available while initially selecting the template.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function balt_enqueue_media_center_editor(): void {
	$screen = get_current_screen();
	if ( ! $screen || ! $screen->is_block_editor() || 'page' !== $screen->post_type ) { return; }

	global $post;
	$id = $post instanceof WP_Post ? (int) $post->ID : 0;
	if ( ! $id || ! current_user_can( 'edit_post', $id ) ) { return; }

	$root = get_template_directory();
	$uri = get_template_directory_uri();
	$shared = '/assets/js/media-center-page.js';
	$editor = '/assets/js/media-center-editor.js';
	wp_enqueue_script( 'balt-media-center-page', $uri . $shared, array(), md5_file( $root . $shared ) ?: BALT_VERSION, true );
	wp_enqueue_script( 'balt-media-center-editor', $uri . $editor, array( 'balt-media-center-page', 'wp-data', 'wp-core-data', 'wp-dom-ready', 'wp-i18n', 'wp-editor' ), md5_file( $root . $editor ) ?: BALT_VERSION, true );

	$eyebrow = function_exists( 'get_field' ) ? trim( (string) get_field( 'balt_interior_eyebrow', $id ) ) : '';
	$title = function_exists( 'get_field' ) ? trim( (string) get_field( 'balt_interior_title', $id ) ) : '';
	ob_start();
	get_template_part( 'template-parts/layout/interior-hero', null, array(
		'hero_title' => $title ?: get_the_title( $id ),
		'eyebrow' => $eyebrow ?: __( 'Media Center', 'baltimore' ),
		'image_id' => 0,
		'heading_tag' => 'p',
	) );
	$hero = ob_get_clean();
	ob_start();
	?>
	<div class="balt-media-editor-grid min-h-[600px] bg-white font-body text-foreground">
		<?php get_template_part( 'template-parts/components/media-filter-sidebar', null, array( 'selected' => array(), 'page_id' => $id ) ); ?>
		<div class="min-w-0 px-[clamp(20px,3.275vw,56px)] pb-10">
			<p class="sr-only" data-media-status role="status"></p>
			<p class="my-4 text-sm text-tertiary" data-media-error hidden><?php esc_html_e( 'Unable to load media. Apply the filters to retry.', 'baltimore' ); ?></p>
			<div data-media-results><p class="py-10 text-body"><?php esc_html_e( 'Loading media…', 'baltimore' ); ?></p></div>
		</div>
	</div>
	<?php
	$body = ob_get_clean();
	$config = array(
		'template' => 'page-templates/media-center.php',
		'savedTemplate' => get_page_template_slug( $id ) ?: 'default',
		'hero' => $hero,
		'body' => $body,
		'endpoint' => rest_url( 'balt/v1/media-center' ),
		'eyebrow' => $eyebrow,
		'title' => $title,
		'defaultEyebrow' => __( 'Media Center', 'baltimore' ),
		'updated' => __( 'Media results updated.', 'baltimore' ),
	);
	wp_add_inline_script( 'balt-media-center-editor', 'window.baltMediaEditor = ' . wp_json_encode( $config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT ) . ';', 'before' );
}
add_action( 'enqueue_block_editor_assets', 'balt_enqueue_media_center_editor' );


/** Only pages assigned to this exact template opt out of the block editor. */
function balt_is_media_center_template( $post ): bool {
	return $post instanceof WP_Post
		&& 'page' === $post->post_type
		&& 'page-templates/media-center.php' === get_page_template_slug( $post->ID );
}

function balt_media_center_use_block_editor( $use_block_editor, $post ) {
	return balt_is_media_center_template( $post ) ? false : $use_block_editor;
}
add_filter( 'use_block_editor_for_post', 'balt_media_center_use_block_editor', PHP_INT_MAX, 2 );

/**
 * Suppress the classic content editor as well, on this edit-screen request only.
 * No post content is cleared or rewritten. Other pages retain editor support.
 */
function balt_media_center_remove_content_editor(): void {
	if ( 'GET' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! isset( $_GET['post'] ) || ! is_scalar( $_GET['post'] ) ) { return; }
	$id = absint( $_GET['post'] );
	$post = get_post( $id );
	if ( balt_is_media_center_template( $post ) && current_user_can( 'edit_post', $id ) ) {
		remove_post_type_support( 'page', 'editor' );
	}
}
add_action( 'load-post.php', 'balt_media_center_remove_content_editor' );

/** Show the actual saved frontend in an isolated frame, not a nested edit form. */
function balt_media_center_preview_box( WP_Post $post ): void {
	$url = 'publish' === $post->post_status ? get_permalink( $post ) : get_preview_post_link( $post );
	if ( ! $url ) { return; }
	?>
	<p><?php esc_html_e( 'Media sections are generated automatically from published media posts. Save the page to update its title, featured image and hero settings in the preview. To edit existing page content, temporarily switch to the default page template.', 'baltimore' ); ?></p>
	<p><a href="<?php echo esc_url( $url ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Open preview in a new tab', 'baltimore' ); ?></a></p>
	<iframe src="<?php echo esc_url( $url ); ?>" title="<?php esc_attr_e( 'Media Center frontend preview', 'baltimore' ); ?>" style="display:block;box-sizing:border-box;width:100%;height:900px;border:1px solid #dcdcde;" loading="lazy"></iframe>
	<?php
}

function balt_media_center_add_preview_box( WP_Post $post ): void {
	if ( ! balt_is_media_center_template( $post ) || ! current_user_can( 'edit_post', $post->ID ) ) { return; }
	add_meta_box( 'balt-media-center-preview', __( 'Media Center Preview', 'baltimore' ), 'balt_media_center_preview_box', 'page', 'normal', 'high' );
}
add_action( 'add_meta_boxes_page', 'balt_media_center_add_preview_box' );
