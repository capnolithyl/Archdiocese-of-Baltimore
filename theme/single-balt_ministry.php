<?php
/**
 * Single ministry, Figma 458:908 and 458:1641.
 * Reuses the policy sidebar and its optional-search drill-down controller.
 *
 * @package Archdiocese_of_Baltimore
 */
get_header();
while ( have_posts() ) :
	the_post();
	$id = get_the_ID();
	$entries = balt_ministry_navigation();
	wp_enqueue_script( 'balt-policy-filter', get_template_directory_uri() . '/assets/js/policy-filter.js', array(), md5_file( get_template_directory() . '/assets/js/policy-filter.js' ) ?: BALT_VERSION, true );
	?>
	<main id="main" class="balt-policy-page balt-ministry-page bg-white font-body text-foreground">
		<?php get_template_part( 'template-parts/layout/interior-hero', null, balt_ministry_single_hero( $id ) ); ?>
		<?php if ( ! post_password_required() ) { get_template_part( 'template-parts/layout/section-navigation', null, array( 'post_id' => $id ) ); } ?>
		<div class="balt-policy-detail grid min-h-[600px] grid-cols-1 desktop:grid-cols-[300px_minmax(0,1fr)]">
			<?php get_template_part( 'template-parts/components/policy-sidebar', null, array(
				'variant' => 'ministries',
				'entries' => $entries,
				'current_id' => $id,
				'archive_url' => get_post_type_archive_link( 'balt_ministry' ),
				'link_label' => 'balt_ministry_sidebar_label',
			) ); ?>
			<div class="balt-policy-detail__main min-w-0 p-[clamp(24px,3vw,40px)]">
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'balt-ministry-document min-w-0 wrap-anywhere' ); ?>>
					<?php the_title( '<h1 class="m-0 border-b border-[#e5e7eb] pb-4 font-heading text-[clamp(1.75rem,2.5vw,2.2rem)] font-extrabold leading-[1.5]">', '</h1>' ); ?>
					<div <?php balt_content_class( 'entry-content balt-interior-page__content balt-ministry-document__body mt-8 max-w-[820px] desktop:ps-10' ); ?>>
						<?php the_content(); wp_link_pages(); ?>
					</div>
				</article>
			</div>
		</div>
	</main>
	<?php
endwhile;
get_footer();
