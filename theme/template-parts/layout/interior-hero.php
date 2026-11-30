<?php
/**
 * Figma 320:2180: centered eyebrow/title over an optional featured image.
 * WordPress's featured image remains the dynamic, responsive asset.
 *
 * @package Archdiocese_of_Baltimore
 *
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Explicit template data avoids reading unrelated post fields on taxonomy archives.
if ( isset( $args['hero_title'] ) ) {
	$hero_title = (string) $args['hero_title'];
	$eyebrow    = (string) ( $args['eyebrow'] ?? '' );
	$image_id   = (int) ( $args['image_id'] ?? 0 );
} else {
	$post_id      = get_the_ID();
	$eyebrow      = function_exists( 'get_field' ) ? trim( (string) get_field( 'balt_interior_eyebrow', $post_id ) ) : '';
	$custom_title = function_exists( 'get_field' ) ? trim( (string) get_field( 'balt_interior_title', $post_id ) ) : '';
	$hero_title   = '' !== $custom_title ? $custom_title : get_the_title( $post_id );
	$image_id     = (int) get_post_thumbnail_id( $post_id );
}
$heading_tag = 'h1' === ( $args['heading_tag'] ?? 'h1' ) ? 'h1' : 'p';
$variant  = $image_id > 0 ? 'image' : 'title';
?>
<header class="balt-interior-hero relative isolate flex items-center justify-center overflow-hidden bg-primary text-center text-white balt-interior-hero--<?php echo esc_attr( $variant ); ?> <?php echo $image_id ? 'min-h-[300px] md:min-h-[340px]' : 'min-h-[190px] md:min-h-[230px]'; ?>">
	<?php if ( $image_id ) : ?>
		<?php
		echo wp_get_attachment_image(
			$image_id,
			'full',
			false,
			array(
				'class'         => 'balt-interior-hero__image absolute inset-0 -z-[2] m-0! size-full max-w-none object-cover object-center',
				'alt'           => '',
				'sizes'         => '100vw',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		);
		?>
	<?php endif; ?>
	<div class="balt-interior-hero__shade pointer-events-none absolute inset-0 -z-[1] bg-[rgb(15_26_46_/_65%)]" aria-hidden="true"></div>
	<div class="balt-interior-hero__inner w-full max-w-[1504px] px-[clamp(20px,3vw,40px)] py-[42px]">
		<?php if ( '' !== $eyebrow ) : ?>
			<p class="balt-interior-hero__eyebrow m-0 mb-3 font-body text-sm font-bold leading-5 tracking-[3px] text-secondary uppercase"><?php echo esc_html( $eyebrow ); ?></p>
		<?php endif; ?>
		<<?php echo $heading_tag; ?> class="balt-interior-hero__title m-0 max-w-none font-heading text-[clamp(2.5rem,9vw,3.5rem)] font-extrabold leading-[1.25] text-white text-balance wrap-anywhere md:text-[clamp(2.75rem,6vw,4.5rem)]"><?php echo esc_html( $hero_title ); ?></<?php echo $heading_tag; ?>>
	</div>
</header>
