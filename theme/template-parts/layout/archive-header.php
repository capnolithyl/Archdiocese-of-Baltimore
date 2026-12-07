<?php
/**
 * Shared hero/header for archive-style WordPress templates.
 *
 * @package Archdiocese_of_Baltimore
 *
 * @var array $args Template arguments.
 */

$eyebrow     = isset( $args['eyebrow'] ) ? trim( (string) $args['eyebrow'] ) : '';
$title       = isset( $args['title'] ) ? trim( (string) $args['title'] ) : '';
$description = isset( $args['description'] ) ? trim( (string) $args['description'] ) : '';
$count       = isset( $args['count'] ) ? absint( $args['count'] ) : null;
?>

<header class="template-hero border-secondary bg-primary border-t-4 text-white">
	<div class="template-hero__inner max-w-wide mx-auto px-6 py-16 lg:px-10 lg:py-24">
		<?php if ( $eyebrow ) : ?>
			<p class="template-hero__eyebrow text-secondary mb-4 eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<?php endif; ?>

		<?php if ( $title ) : ?>
			<h1 class="template-hero__title max-w-content m-0 text-white"><?php echo wp_kses_post( $title ); ?></h1>
		<?php endif; ?>

		<?php if ( $description ) : ?>
			<div class="template-hero__description max-w-editorial mt-6 text-lg leading-relaxed text-white/80"><?php echo wp_kses_post( $description ); ?></div>
		<?php endif; ?>

		<?php if ( null !== $count ) : ?>
			<p class="template-hero__count mt-5 text-sm font-bold tracking-[0.12em] text-white/70 uppercase">
				<?php
				printf(
					/* translators: %s: number of results. */
					esc_html( _n( '%s result', '%s results', $count, 'baltimore' ) ),
					number_format_i18n( $count )
				);
				?>
			</p>
		<?php endif; ?>
	</div>
</header>
