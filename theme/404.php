<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#404-not-found
 *
 * @package Archdiocese_of_Baltimore
 */

get_header();
?>

<section id="primary" class="template-page bg-background template-404">
	<main id="main" class="template-404__main min-h-[70vh] px-6 py-16 lg:px-10 lg:py-24">
		<div class="template-404__inner max-w-editorial mx-auto text-center">
			<p class="template-404__code font-heading text-secondary/45 m-0 font-semibold leading-none text-[clamp(7rem,20vw,14rem)]" aria-hidden="true">404</p>
			<p class="template-404__eyebrow -mt-5 mb-4 eyebrow"><?php esc_html_e( 'Page Not Found', 'baltimore' ); ?></p>
			<h1><?php esc_html_e( 'We could not find that page.', 'baltimore' ); ?></h1>
			<p class="template-404__intro text-body mx-auto mt-5 max-w-small text-lg leading-relaxed"><?php esc_html_e( 'The page may have moved, the address may have changed, or the link may be out of date. Try searching the site or return to the homepage.', 'baltimore' ); ?></p>

			<div class="template-404__actions mt-8 flex justify-center">
				<a class="template-button inline-flex min-h-12 items-center justify-center rounded-sm border px-6 py-3 text-sm font-bold tracking-[0.08em] no-underline uppercase transition-colors template-button--primary border-primary bg-primary text-white hover:border-foreground hover:bg-foreground hover:text-white" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Go to Homepage', 'baltimore' ); ?></a>
			</div>

			<div class="template-404__search mx-auto mt-10 max-w-small">
				<?php get_search_form(); ?>
			</div>
		</div>
	</main><!-- #main -->
</section><!-- #primary -->

<?php
get_footer();
