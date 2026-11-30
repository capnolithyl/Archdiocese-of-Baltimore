<?php
/**
 * Optional template-level gold section navigation, Figma 320:2184.
 *
 * @package Archdiocese_of_Baltimore
 *
 * @var array $args Template arguments.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$post_id = isset( $args['post_id'] ) ? (int) $args['post_id'] : get_the_ID();
$links   = balt_interior_section_links( $post_id );

if ( ! $links ) {
	return;
}
?>
<nav class="balt-section-nav relative w-full max-w-none bg-secondary text-primary" aria-label="<?php esc_attr_e( 'Section navigation', 'baltimore' ); ?>">
	<div class="balt-section-nav__scroll mx-auto max-w-[1504px] overflow-x-auto overscroll-x-contain px-[clamp(12px,3vw,40px)] [scrollbar-width:thin]">
		<ul class="balt-section-nav__items mx-auto my-0 flex min-h-[49px] w-max list-none items-center justify-center p-0">
			<?php foreach ( $links as $link ) : ?>
				<li class="balt-section-nav__item flex flex-none items-center">
					<a class="balt-section-nav__link inline-flex min-h-[49px] items-center px-[14px] py-3 font-body text-[11px] font-bold leading-[16.5px] tracking-[2px] text-primary uppercase no-underline whitespace-nowrap transition-colors duration-[180ms] ease-[ease] md:px-5 motion-reduce:transition-none" href="<?php echo esc_url( $link['url'] ); ?>"<?php if ( '_blank' === $link['target'] ) : ?> target="_blank" rel="noopener noreferrer"<?php endif; ?>><?php echo esc_html( $link['label'] ); ?></a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</nav>
