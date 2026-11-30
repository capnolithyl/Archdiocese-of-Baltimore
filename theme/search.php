<?php
/**
 * The template for displaying search results pages.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package Archdiocese_of_Baltimore
 */

global $wp_query;

$query = get_search_query();
$policy_only = 'balt_policy' === get_query_var( 'post_type' );
$count = isset( $wp_query->found_posts ) ? absint( $wp_query->found_posts ) : 0;

get_header();
?>

<section id="primary" class="template-page bg-background template-search">
	<main id="main">
		<?php
		get_template_part(
			'template-parts/layout/archive-header',
			null,
			array(
				'eyebrow' => $policy_only ? __( 'Policy Search', 'baltimore' ) : __( 'Search', 'baltimore' ),
				'title'   => $query
					? sprintf(
						/* translators: %s: search query. */
						esc_html__( 'Search results for “%s”', 'baltimore' ),
						esc_html( $query )
					)
					: __( 'Search the Archdiocese', 'baltimore' ),
				'count'   => $count,
			)
		);
		?>

		<div class="template-search__form-wrap max-w-content relative z-10 mx-auto -mt-6 px-6 lg:px-10">
			<?php get_search_form(); ?>
		</div>

		<div class="template-listing max-w-wide mx-auto px-6 py-12 lg:px-10 lg:py-20">
			<?php if ( have_posts() ) : ?>
				<div class="template-card-grid grid gap-6 md:grid-cols-2 xl:grid-cols-3">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content/content', 'excerpt' );
					endwhile;
					?>
				</div>

				<?php balt_the_posts_navigation(); ?>
			<?php else : ?>
				<?php get_template_part( 'template-parts/content/content', 'none' ); ?>
			<?php endif; ?>
		</div>
	</main><!-- #main -->
</section><!-- #primary -->

<?php
get_footer();
