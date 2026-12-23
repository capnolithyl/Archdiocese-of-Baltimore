<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$entries = $args['entries'] ?? array();
$current = (int) ( $args['current_id'] ?? 0 );
$term_url = $args['term_url'] ?? '';
$name = $args['name'] ?? __( 'Policies', 'baltimore' );
$ministry = 'ministries' === ( $args['variant'] ?? '' );
$archive_url = $args['archive_url'] ?? '';
$label = $args['link_label'] ?? static function ( $post, $term ) { return get_the_title( $post->ID ); };
$instance = wp_unique_id( 'balt-policy-nav-' );
$active = '';
foreach ( $entries as $entry ) {
	if ( $entry['term'] && in_array( $current, array_map( static function ( $post ) { return (int) $post->ID; }, $entry['posts'] ), true ) ) {
		$active = (string) $entry['term']->term_id;
		break;
	}
}
$link = static function ( $post, $term = null ) use ( $current, $label, $ministry ) {
	?>
	<li data-policy-item><a class="relative block text-primary no-underline wrap-anywhere <?php echo $ministry ? 'min-h-11 border-b border-[#e5e7eb] px-7 py-3 text-[13px] font-bold leading-[17.875px]' : 'px-5 py-2.5 text-sm font-semibold leading-snug'; ?>" href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>"<?php if ( (int) $post->ID === $current ) : ?> aria-current="page"<?php endif; ?>><?php echo esc_html( $label( $post, $term ) ); ?></a></li>
	<?php
};
$dropdown_id = wp_unique_id( 'balt-sidebar-' );
?>
<nav data-sidebar-dropdown class="relative balt-policy-sidebar min-w-0 border-b border-[#e5e7eb] bg-[#f4f4f4] desktop:border-b-0 desktop:border-e" aria-label="<?php echo esc_attr( $ministry ? __( 'Ministries navigation', 'baltimore' ) : __( 'Policies in this category', 'baltimore' ) ); ?>" data-policy-filter data-policy-nav data-policy-active="<?php echo esc_attr( $active ); ?>">
	<?php if ( ! $ministry && $term_url ) : ?>
		<div class="px-5 pt-1 desktop:hidden">
			<a class="balt-policy-back flex min-h-11 items-center leading-[18px] text-tertiary text-xs font-semibold leading-tight tracking-[1.5px] uppercase no-underline" href="<?php echo esc_url( $term_url ); ?>"><?php echo esc_html( sprintf( __( '← All %s', 'baltimore' ), $name ) ); ?></a>
		</div>
	<?php endif; ?>
	<?php get_template_part( 'template-parts/components/sidebar-toggle', null, array( 'label' => $current ? get_the_title( $current ) : $name, 'id' => $dropdown_id, 'compact' => ! $ministry ) ); ?>
	<div id="<?php echo esc_attr( $dropdown_id ); ?>" data-sidebar-panel class="balt-sidebar-panel">
	<?php if ( ! $ministry ) : ?>
	<div class="balt-policy-sidebar__header grid gap-3 px-5 pt-5 pb-4">
		<?php if ( $term_url ) : ?>
			<a class="balt-policy-back hidden desktop:block text-tertiary text-xs font-semibold leading-tight tracking-[1.5px] uppercase no-underline" href="<?php echo esc_url( $term_url ); ?>"><?php echo esc_html( sprintf( __( '← All %s', 'baltimore' ), $name ) ); ?></a>
		<?php endif; ?>
		<?php get_template_part( 'template-parts/components/policy-filter' ); ?>
	</div>
	<?php endif; ?>
	<div class="balt-policy-sidebar__list pb-4">
		<ul data-policy-nav-root class="m-0 list-none p-0">
			<?php if ( $ministry ) : ?>
				<li class="border-b border-[#e5e7eb] px-7 pt-6 pb-3"><h2 class="m-0 font-heading text-[22px] font-extrabold leading-[33px] text-foreground"><?php if ( $archive_url ) : ?><a class="no-underline" href="<?php echo esc_url( $archive_url ); ?>"><?php esc_html_e( 'Ministries', 'baltimore' ); ?></a><?php else : ?><?php esc_html_e( 'Ministries', 'baltimore' ); ?><?php endif; ?></h2></li>
			<?php endif; ?>
			<?php foreach ( $entries as $entry ) : ?>
				<?php if ( $entry['term'] ) : $key = (string) $entry['term']->term_id; ?>
					<li data-policy-folder-trigger hidden><button type="button" class="flex w-full cursor-pointer items-center justify-between gap-3 border-0 bg-transparent text-start font-bold text-primary hover:bg-[#e5e7eb] <?php echo $ministry ? 'min-h-11 border-b border-[#e5e7eb] px-7 py-3 text-[13px] leading-[17.875px]' : 'px-5 py-2.5 text-sm leading-snug'; ?>"<?php if ( $ministry && $key === $active ) : ?> data-current-group<?php endif; ?> data-policy-open="<?php echo esc_attr( $key ); ?>" aria-controls="<?php echo esc_attr( $instance . '-' . $key ); ?>" aria-expanded="false"><span><?php echo esc_html( $entry['term']->name ); ?></span><svg aria-hidden="true" viewBox="0 0 16 16" class="size-4 shrink-0 <?php echo $ministry ? 'text-secondary' : ''; ?>" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m6 3 5 5-5 5"/></svg></button></li>
				<?php else : $link( $entry['posts'][0] ); endif; ?>
			<?php endforeach; ?>
		</ul>
		<?php foreach ( $entries as $entry ) : if ( ! $entry['term'] ) { continue; } $key = (string) $entry['term']->term_id; ?>
			<section id="<?php echo esc_attr( $instance . '-' . $key ); ?>" data-policy-nav-panel="<?php echo esc_attr( $key ); ?>" aria-labelledby="<?php echo esc_attr( $instance . '-heading-' . $key ); ?>">
				<?php if ( $ministry ) : ?>
					<div class="px-7 pt-6 pb-2"><button type="button" data-policy-back hidden class="flex min-h-11 cursor-pointer items-center border-0 bg-transparent text-start text-xs font-semibold leading-[18px] tracking-[1.5px] text-tertiary uppercase hover:underline"><?php esc_html_e( '← All Ministries', 'baltimore' ); ?></button>
					<?php if ( $archive_url ) : ?><noscript><a class="text-xs font-semibold tracking-[1.5px] text-tertiary uppercase" href="<?php echo esc_url( $archive_url ); ?>"><?php esc_html_e( '← All Ministries', 'baltimore' ); ?></a></noscript><?php endif; ?></div>
				<?php else : ?>
					<button type="button" data-policy-back hidden class="flex w-full cursor-pointer items-center gap-2 border-0 bg-transparent px-5 py-2.5 text-start text-xs font-bold text-primary hover:bg-[#e5e7eb]"><svg aria-hidden="true" viewBox="0 0 16 16" class="size-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m10 3-5 5 5 5"/></svg><?php esc_html_e( 'All policy groups', 'baltimore' ); ?></button>
				<?php endif; ?>
				<h2 id="<?php echo esc_attr( $instance . '-heading-' . $key ); ?>" data-policy-folder-label class="m-0 border-[#e5e7eb] <?php echo $ministry ? 'border-b px-7 pb-3 font-heading text-[22px] font-extrabold leading-[33px] text-foreground' : 'border-y px-5 py-2.5 font-body text-sm font-bold leading-snug text-primary'; ?>"><?php echo esc_html( $entry['term']->name ); ?></h2>
				<ul class="m-0 list-none p-0"><?php foreach ( $entry['posts'] as $policy_post ) { $link( $policy_post, $entry['term'] ); } ?></ul>
			</section>
		<?php endforeach; ?>
	</div>
	<p class="balt-policy-empty px-5 py-4 text-sm text-[#6b6b7b]" data-policy-empty<?php if ( $entries ) : ?> hidden<?php endif; ?>><?php echo esc_html( $ministry ? __( 'No ministries are available yet.', 'baltimore' ) : __( 'No matching policies found.', 'baltimore' ) ); ?></p>
	</div>
</nav>
