<?php
/**
 * Figma 458:223: Ministries & Offices directory.
 *
 * @package Archdiocese_of_Baltimore
 */
get_header();
global $wp_query;
?>
<section id="primary" class="bg-white">
	<main id="main">
		<?php get_template_part( 'template-parts/layout/interior-hero', null, balt_ministry_archive_hero() ); ?>
		<?php get_template_part( 'template-parts/components/ministry-directory', null, array(
			'entries' => balt_ministry_directory_entries( $wp_query->posts ),
		) ); ?>
	</main>
</section>
<?php get_footer(); ?>
