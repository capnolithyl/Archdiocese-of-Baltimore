<?php
/**
 * Gutenberg-only preview of the Media Center page template.
 * The editor retains its native title and blocks; generated media are never saved.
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
