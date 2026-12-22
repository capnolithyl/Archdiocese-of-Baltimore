<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$active = is_category() ? get_queried_object_id() : 0;
$links = array( array( 'url' => balt_news_url(), 'label' => __( 'All News', 'baltimore' ), 'active' => ! $active ) );
foreach ( balt_news_categories() as $term ) {
	$url = get_term_link( $term );
	if ( ! is_wp_error( $url ) ) {
		$links[] = array( 'url' => $url, 'label' => $term->name, 'active' => $active === $term->term_id );
	}
}
?>
<aside class="min-w-0 border-b border-[#e5e7eb] bg-[#f4f4f4] desktop:border-r desktop:border-b-0">
	<nav class="py-6" aria-label="<?php esc_attr_e( 'News categories', 'baltimore' ); ?>">
		<p class="px-5 pb-4 text-xs font-semibold tracking-[1.5px] text-tertiary uppercase"><?php esc_html_e( 'News categories', 'baltimore' ); ?></p>
		<?php foreach ( $links as $link ) : ?>
			<a href="<?php echo esc_url( $link['url'] ); ?>" <?php if ( $link['active'] ) : ?>aria-current="page"<?php endif; ?> class="flex min-h-11 items-center px-5 py-3 text-sm font-bold no-underline desktop:px-7 <?php echo $link['active'] ? 'bg-primary text-white' : 'text-primary hover:bg-[#e5e7eb]'; ?>"><?php echo esc_html( $link['label'] ); ?></a>
		<?php endforeach; ?>
	</nav>
</aside>
