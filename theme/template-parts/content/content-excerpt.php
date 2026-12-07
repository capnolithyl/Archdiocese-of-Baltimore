<?php
/**
 * Template part for displaying post archives and search results.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Archdiocese_of_Baltimore
 */

$image_id   = balt_get_featured_image_id();
$post_type  = get_post_type();
$type_label = balt_get_content_type_label();
$categories = 'post' === $post_type ? get_the_category() : array();
$eyebrow    = ! empty( $categories ) ? $categories[0]->name : $type_label;
$excerpt    = has_excerpt()
	? get_the_excerpt()
	: wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_the_content() ) ), 28, '&hellip;' );
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'template-card border-foreground/10 flex min-w-0 flex-col overflow-hidden rounded-xl border bg-white shadow-sm group transition-[transform,box-shadow] duration-[180ms] ease-[ease] hover:shadow-lg hover:[transform:translateY(-0.2rem)] motion-reduce:transition-none motion-reduce:hover:[transform:none]' ); ?>>
	<?php if ( $image_id ) : ?>
		<a class="template-card__media block overflow-hidden no-underline aspect-[16/10]" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
			<?php
			echo wp_get_attachment_image(
				$image_id,
				'large',
				false,
				array(
					'class'   => 'template-card__image h-full w-full object-cover transition-transform duration-[250ms] ease-[ease] group-hover:[transform:scale(1.025)] motion-reduce:transition-none motion-reduce:group-hover:[transform:none]',
					'loading' => 'lazy',
				)
			);
			?>
		</a>
	<?php endif; ?>

	<div class="template-card__body flex flex-1 flex-col p-6">
		<div class="template-card__meta text-muted mb-3 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-bold tracking-[0.1em] uppercase">
			<?php if ( $eyebrow ) : ?>
				<span class="template-card__eyebrow text-tertiary"><?php echo esc_html( $eyebrow ); ?></span>
			<?php endif; ?>

			<?php if ( 'post' === $post_type ) : ?>
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
			<?php endif; ?>
		</div>

		<header class="template-card__header m-0">
			<?php the_title( sprintf( '<h2 class="template-card__title font-body text-foreground m-0 text-xl font-bold leading-snug"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ), '</a></h2>' ); ?>
		</header>

		<?php if ( $excerpt ) : ?>
			<div class="template-card__excerpt text-body mt-4 leading-relaxed">
				<p><?php echo wp_kses_post( $excerpt ); ?></p>
			</div>
		<?php endif; ?>

		<a class="template-card__link text-primary mt-auto inline-flex items-center gap-2 pt-6 text-sm font-bold tracking-[0.1em] no-underline uppercase hover:text-foreground" href="<?php the_permalink(); ?>">
			<?php esc_html_e( 'Read More', 'baltimore' ); ?>
			<span aria-hidden="true">&rarr;</span>
		</a>
	</div>
</article>
