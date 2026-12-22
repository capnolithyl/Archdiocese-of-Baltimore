<?php
/**
 * Template part for displaying single posts and generic single content types.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Archdiocese_of_Baltimore
 */

$post_type  = get_post_type();
$image_id   = balt_get_featured_image_id();
$categories = 'post' === $post_type ? get_the_category() : array();
$eyebrow    = ! empty( $categories ) ? $categories[0]->name : balt_get_content_type_label();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'template-single' ); ?>>
	<header class="template-single__hero border-secondary bg-primary border-t-4 text-white">
		<div class="template-single__hero-inner max-w-content mx-auto px-6 py-16 lg:px-10 lg:py-24">
			<?php if ( $eyebrow ) : ?>
				<p class="template-single__eyebrow text-secondary mb-4 eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>

			<?php the_title( '<h1 class="template-single__title m-0 text-white">', '</h1>' ); ?>

			<?php if ( 'post' === $post_type ) : ?>
				<div class="template-single__meta mt-6 flex flex-wrap items-center gap-3 text-sm font-bold tracking-[0.04em] text-white/70">
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
					<span aria-hidden="true">•</span>
					<span><?php echo esc_html( get_the_author() ); ?></span>
				</div>
			<?php endif; ?>
		</div>
	</header>

	<?php if ( $image_id ) : ?>
		<figure class="template-single__featured-image max-w-content relative z-10 mx-auto -mt-8 overflow-hidden rounded-xl px-6 lg:px-0">
			<?php
			echo wp_get_attachment_image(
				$image_id,
				'full',
				false,
				array( 'class' => 'template-single__featured-image-element h-auto w-full object-cover aspect-video' )
			);
			?>
		</figure>
	<?php endif; ?>

	<div class="template-single__content-wrap max-w-editorial mx-auto px-6 py-12 lg:px-0 lg:py-16">
		<?php balt_render_post_share(); ?>
		<div <?php balt_content_class( 'entry-content template-single__content max-w-none' ); ?>>
			<?php
			the_content(
				sprintf(
					wp_kses(
						/* translators: %s: Name of current post. Only visible to screen readers. */
						__( 'Continue reading<span class="sr-only"> "%s"</span>', 'baltimore' ),
						array(
							'span' => array( 'class' => array() ),
						)
					),
					get_the_title()
				)
			);

			wp_link_pages(
				array(
					'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'baltimore' ) . '">' . esc_html__( 'Pages:', 'baltimore' ),
					'after'  => '</nav>',
				)
			);
			?>
		</div>

		<?php if ( 'post' === $post_type || get_edit_post_link() ) : ?>
			<footer class="entry-footer template-single__footer border-foreground/10 text-muted mx-0 mt-10 mb-0 flex max-w-none flex-wrap gap-x-5 gap-y-2 border-t pt-6 text-sm">
				<?php balt_entry_footer(); ?>
			</footer>
		<?php endif; ?>
	</div>
</article>
