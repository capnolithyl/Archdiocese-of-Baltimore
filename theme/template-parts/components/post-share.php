<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$url = get_permalink();
if ( ! $url ) { return; }
$title = wp_strip_all_tags( get_the_title() );
$icons = array(
	'x' => '<path fill="currentColor" d="M18.9 2H22l-6.8 7.8L23 22h-6.2l-4.9-7.4L5.4 22H2.2l7.4-8.5L2 2h6.4l4.4 6.7L18.9 2ZM17.8 20h1.7L7.4 4H5.6l12.2 16Z"/>',
	'facebook' => '<path fill="currentColor" d="M14 22v-9h3l.5-3.5H14V7.3c0-1 .3-1.8 1.8-1.8H18V2.4a25 25 0 0 0-2.7-.2C12.5 2.2 10.5 4 10.5 7v2.5H7V13h3.5v9Z"/>',
	'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="12" cy="12" r="4" fill="none" stroke="currentColor" stroke-width="2"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/>',
	'copy' => '<rect x="8" y="8" width="12" height="12" rx="2" fill="none" stroke="currentColor" stroke-width="2"/><path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2" fill="none" stroke="currentColor" stroke-width="2"/>',
);
$items = array(
	'x' => array( 'label' => 'X', 'url' => 'https://twitter.com/intent/tweet?url=' . rawurlencode( $url ) . '&text=' . rawurlencode( $title ) ),
	'facebook' => array( 'label' => 'Facebook', 'url' => 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( $url ) ),
	'instagram' => array( 'label' => 'Instagram', 'url' => '' ),
	'copy' => array( 'label' => __( 'Copy link', 'baltimore' ), 'url' => '' ),
);
$classes = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-control border border-primary/20 bg-white px-3 py-2 font-body text-sm font-semibold text-primary no-underline hover:bg-primary hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary';
?>
<section class="not-prose mb-8 flex flex-wrap items-center gap-3 border-b border-foreground/10 pb-5" aria-label="<?php esc_attr_e( 'Share this post', 'baltimore' ); ?>" data-balt-share data-url="<?php echo esc_attr( $url ); ?>" data-title="<?php echo esc_attr( $title ); ?>" data-copied="<?php esc_attr_e( 'Link copied!', 'baltimore' ); ?>" data-instagram="<?php esc_attr_e( 'Link copied. Paste it into Instagram.', 'baltimore' ); ?>" data-manual="<?php esc_attr_e( 'Copy this link manually:', 'baltimore' ); ?>">
	<span class="font-body text-sm font-bold uppercase tracking-wider text-muted"><?php esc_html_e( 'Share', 'baltimore' ); ?></span>
	<?php foreach ( $items as $key => $item ) : ?>
		<?php if ( $item['url'] ) : ?>
			<a class="<?php echo esc_attr( $classes ); ?>" href="<?php echo esc_url( $item['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( __( 'Share on %s (opens in a new tab)', 'baltimore' ), $item['label'] ) ); ?>">
		<?php else : ?>
			<button type="button" hidden data-share-action="<?php echo esc_attr( $key ); ?>" class="<?php echo esc_attr( $classes . ' hidden' ); ?>">
		<?php endif; ?>
			<svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><?php echo $icons[ $key ]; ?></svg>
			<span><?php echo esc_html( $item['label'] ); ?></span>
		<?php if ( $item['url'] ) : ?></a><?php else : ?></button><?php endif; ?>
	<?php endforeach; ?>
	<span class="w-full text-sm text-muted empty:hidden" role="status" data-share-status></span>
	<input hidden readonly class="w-full rounded-control border p-2" aria-label="<?php esc_attr_e( 'Link to copy', 'baltimore' ); ?>" data-share-manual value="<?php echo esc_attr( $url ); ?>">
</section>
