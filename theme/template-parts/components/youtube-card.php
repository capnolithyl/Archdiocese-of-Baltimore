<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$item = $args['item'];
$slider = ! empty( $args['slider'] );
?>
<article class="<?php echo $slider ? 'balt-media-slide min-w-0 shrink-0 snap-start' : 'min-w-0'; ?>">
	<a data-balt-youtube="<?php echo esc_attr( $item['id'] ); ?>" href="<?php echo esc_url( 'https://www.youtube.com/watch?v=' . $item['id'] ); ?>" class="group block text-inherit no-underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
		<div class="relative overflow-hidden rounded-control bg-surface <?php echo $slider ? 'aspect-[4/3]' : 'h-60 sm:h-[290px] lg:h-[340px]'; ?>">
			<img src="<?php echo esc_url( 'https://i.ytimg.com/vi/' . $item['id'] . '/hqdefault.jpg' ); ?>" alt="" loading="lazy" class="size-full object-cover transition-transform duration-300 group-hover:scale-105 motion-reduce:transition-none motion-reduce:group-hover:scale-100">
			<span aria-hidden="true" class="absolute inset-0 flex items-center justify-center"><span class="flex size-14 items-center justify-center rounded-full bg-primary text-white">▶</span></span>
		</div>
		<p class="mt-4 font-body text-xs font-medium text-[#99A1AF]"><?php echo esc_html( wp_date( 'n.j.y', $item['date'] ) ); ?> | <?php esc_html_e( 'VIDEO', 'baltimore' ); ?></p>
		<h3 class="mt-2 mb-3 font-body text-lg font-bold text-dark group-hover:text-primary"><?php echo esc_html( $item['title'] ); ?></h3>
		<span class="font-body text-sm font-semibold uppercase"><?php esc_html_e( 'Watch', 'baltimore' ); ?> →</span>
	</a>
</article>
