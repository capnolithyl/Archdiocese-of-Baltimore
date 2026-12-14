<?php
/**
 * Template Name: Media Center
 * Template Post Type: page
 */
get_header();
while ( have_posts() ) :
	the_post();
	$selected = balt_media_center_selection( wp_unslash( $_GET['media'] ?? $_GET['type'] ?? array() ) );
	$asset = '/assets/js/media-center-page.js';
	wp_enqueue_script( 'balt-media-center-page', get_template_directory_uri() . $asset, array(), md5_file( get_template_directory() . $asset ) ?: BALT_VERSION, true );
	?>
	<main id="main" class="bg-white font-body text-foreground" data-media-hub data-media-updated="<?php esc_attr_e( 'Media results updated.', 'baltimore' ); ?>" data-media-endpoint="<?php echo esc_url( rest_url( 'balt/v1/media-center' ) ); ?>">
		<?php get_template_part( 'template-parts/layout/interior-hero', null, array(
			'hero_title' => ( function_exists( 'get_field' ) ? trim( (string) get_field( 'balt_interior_title' ) ) : '' ) ?: get_the_title(),
			'eyebrow' => ( function_exists( 'get_field' ) ? trim( (string) get_field( 'balt_interior_eyebrow' ) ) : '' ) ?: __( 'Media Center', 'baltimore' ),
			'image_id' => get_post_thumbnail_id(),
		) ); ?>
		<div class="grid min-h-[600px] grid-cols-1 desktop:grid-cols-[300px_minmax(0,1fr)]">
			<?php get_template_part( 'template-parts/components/media-filter-sidebar', null, array( 'selected' => $selected ) ); ?>
			<div class="min-w-0 px-[clamp(20px,3.275vw,56px)] pt-0 pb-10">
				<?php if ( trim( get_the_content() ) ) : ?>
					<div <?php balt_content_class( 'entry-content my-8' ); ?>><?php the_content(); ?></div>
				<?php endif; ?>
				<p class="sr-only" data-media-status role="status"></p>
				<div class="my-4 text-sm text-tertiary" data-media-error hidden><?php esc_html_e( 'Unable to update the media. Please try again or apply the filters using the button.', 'baltimore' ); ?></div>
				<div data-media-results>
					<?php balt_media_center_sections( $selected ); ?>
				</div>
			</div>
		</div>
	</main>
	<?php
endwhile;
get_footer();
