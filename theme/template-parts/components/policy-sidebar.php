<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$entries = $args['entries'] ?? array();
$current = (int) ( $args['current_id'] ?? 0 );
$term_url = $args['term_url'] ?? '';
$name = $args['name'] ?? __( 'Policies', 'baltimore' );
$instance = wp_unique_id( 'balt-policy-nav-' );
$active = '';
foreach ( $entries as $entry ) {
	if ( $entry['term'] && in_array( $current, array_map( static function ( $post ) { return (int) $post->ID; }, $entry['posts'] ), true ) ) {
		$active = (string) $entry['term']->term_id;
		break;
	}
}
$link = static function ( $post ) use ( $current ) {
	?>
	<li data-policy-item><a class="relative block px-5 py-2.5 text-sm font-semibold leading-snug text-primary no-underline wrap-anywhere" href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>"<?php if ( (int) $post->ID === $current ) : ?> aria-current="page"<?php endif; ?>><?php echo esc_html( get_the_title( $post->ID ) ); ?></a></li>
	<?php
};
?>
<nav class="balt-policy-sidebar min-w-0 border-b border-[#e5e7eb] bg-[#f4f4f4] desktop:border-b-0 desktop:border-e" aria-label="<?php esc_attr_e( 'Policies in this category', 'baltimore' ); ?>" data-policy-filter data-policy-nav data-policy-active="<?php echo esc_attr( $active ); ?>">
	<div class="balt-policy-sidebar__header grid gap-3 px-5 pt-5 pb-4">
		<?php if ( $term_url ) : ?>
			<a class="balt-policy-back text-tertiary text-xs font-semibold leading-tight tracking-[1.5px] uppercase no-underline" href="<?php echo esc_url( $term_url ); ?>"><?php echo esc_html( sprintf( __( '← All %s', 'baltimore' ), $name ) ); ?></a>
		<?php endif; ?>
		<?php get_template_part( 'template-parts/components/policy-filter' ); ?>
	</div>
	<div class="balt-policy-sidebar__list pb-4 max-desktop:max-h-[280px] max-desktop:overflow-y-auto">
		<ul data-policy-nav-root class="m-0 list-none p-0">
			<?php foreach ( $entries as $entry ) : ?>
				<?php if ( $entry['term'] ) : $key = (string) $entry['term']->term_id; ?>
					<li data-policy-folder-trigger hidden><button type="button" class="flex w-full cursor-pointer items-center justify-between gap-3 border-0 bg-transparent px-5 py-2.5 text-start text-sm font-bold leading-snug text-primary hover:bg-[#e5e7eb]" data-policy-open="<?php echo esc_attr( $key ); ?>" aria-controls="<?php echo esc_attr( $instance . '-' . $key ); ?>" aria-expanded="false"><span><?php echo esc_html( $entry['term']->name ); ?></span><svg aria-hidden="true" viewBox="0 0 16 16" class="size-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m6 3 5 5-5 5"/></svg></button></li>
				<?php else : $link( $entry['posts'][0] ); endif; ?>
			<?php endforeach; ?>
		</ul>
		<?php foreach ( $entries as $entry ) : if ( ! $entry['term'] ) { continue; } $key = (string) $entry['term']->term_id; ?>
			<section id="<?php echo esc_attr( $instance . '-' . $key ); ?>" data-policy-nav-panel="<?php echo esc_attr( $key ); ?>" aria-labelledby="<?php echo esc_attr( $instance . '-heading-' . $key ); ?>">
				<button type="button" data-policy-back hidden class="flex w-full cursor-pointer items-center gap-2 border-0 bg-transparent px-5 py-2.5 text-start text-xs font-bold text-primary hover:bg-[#e5e7eb]"><svg aria-hidden="true" viewBox="0 0 16 16" class="size-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m10 3-5 5 5 5"/></svg><?php esc_html_e( 'All policy groups', 'baltimore' ); ?></button>
				<h2 id="<?php echo esc_attr( $instance . '-heading-' . $key ); ?>" data-policy-folder-label class="m-0 border-y border-[#e5e7eb] px-5 py-2.5 font-body text-sm font-bold leading-snug text-primary"><?php echo esc_html( $entry['term']->name ); ?></h2>
				<ul class="m-0 list-none p-0"><?php foreach ( $entry['posts'] as $policy_post ) { $link( $policy_post ); } ?></ul>
			</section>
		<?php endforeach; ?>
	</div>
	<p class="balt-policy-empty px-5 py-4 text-sm text-[#6b6b7b]" data-policy-empty<?php if ( $entries ) : ?> hidden<?php endif; ?>><?php esc_html_e( 'No matching policies found.', 'baltimore' ); ?></p>
</nav>
