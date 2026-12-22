<?php
/**
 * The template for displaying all single posts.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package Archdiocese_of_Baltimore
 */

get_header();
?>

<section id="primary" class="template-page bg-background template-single-page">
	<main id="main">
		<?php
		while ( have_posts() ) :
			the_post();
			get_template_part( 'template-parts/content/content', 'single' );

			if ( is_post_type_viewable( get_post_type() ) ) {
				the_post_navigation(
					array(
						'next_text' => '<span class="post-navigation__label text-tertiary text-xs font-bold tracking-[0.12em] uppercase">' . esc_html__( 'Next', 'baltimore' ) . '</span><span class="post-navigation__title font-heading text-foreground text-xl font-semibold leading-snug">%title</span>',
						'prev_text' => '<span class="post-navigation__label text-tertiary text-xs font-bold tracking-[0.12em] uppercase">' . esc_html__( 'Previous', 'baltimore' ) . '</span><span class="post-navigation__title font-heading text-foreground text-xl font-semibold leading-snug">%title</span>',
					)
				);
			}
		endwhile;
		?>
	</main><!-- #main -->
</section><!-- #primary -->

<?php
get_footer();
