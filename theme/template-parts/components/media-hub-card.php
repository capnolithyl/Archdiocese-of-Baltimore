<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$item = $args['item'];
$type = $args['type'];
$data = $args['data'];
$id = $item->ID;
$title = get_the_title( $id );
$label = $data['singular'];
// Preserve editorial category labels (e.g. Statement or Pastoral Letter).
$terms = get_the_terms( $id, 'balt_staff' === $type ? 'balt_staff_department' : ( 'post' === $type ? 'category' : $type . '_category' ) );
if ( is_array( $terms ) && $terms ) { $label = $terms[0]->name; }
?>
<article class="<?php echo empty( $args['grid'] ) ? 'balt-media-slide min-w-0 shrink-0 snap-start' : 'min-w-0'; ?>">
	<a class="group block text-dark no-underline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" href="<?php echo esc_url( get_permalink( $id ) ); ?>">
		<div class="relative overflow-hidden rounded-control bg-surface <?php echo 'balt_podcast' === $type ? 'aspect-square' : 'aspect-[4/3]'; ?>">
			<?php if ( has_post_thumbnail( $id ) ) : ?>
				<?php echo get_the_post_thumbnail( $id, 'large', array( 'alt' => '', 'loading' => 'lazy', 'class' => 'size-full object-cover transition-transform duration-300 group-hover:scale-105 motion-reduce:transition-none motion-reduce:group-hover:scale-100' ) ); ?>
			<?php endif; ?>
		</div>
		<p class="mt-4 flex flex-wrap items-center gap-2 text-xs font-medium leading-4 tracking-[0.3px] text-[#99a1af]">
			<?php if ( 'balt_staff' !== $type ) : ?><time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $id ) ); ?>"><?php echo esc_html( get_the_date( 'n.j.y', $id ) ); ?></time><span aria-hidden="true">|</span><?php endif; ?><span class="uppercase"><?php echo esc_html( $label ); ?></span>
		</p>
		<h3 class="mt-2 mb-3 font-body text-lg font-bold leading-[1.375] text-dark wrap-anywhere group-hover:text-primary"><?php echo esc_html( $title ); ?></h3>
		<?php if ( 'balt_staff' === $type && ( $role = get_post_meta( $id, 'balt_staff_role', true ) ) ) : ?><p class="mb-3 text-body"><?php echo esc_html( $role ); ?></p><?php endif; ?>
		<span class="inline-flex items-center gap-1.5 text-sm font-semibold leading-5 tracking-[0.35px] text-dark uppercase"><?php esc_html_e( 'View', 'baltimore' ); ?><svg aria-hidden="true" viewBox="0 0 13 13" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.08333" stroke-linecap="round" stroke-linejoin="round"><path d="M2.7083 6.5h7.5834M6.5 2.7083l3.7917 3.7917-3.7917 3.7917"/></svg></span>
	</a>
</article>
