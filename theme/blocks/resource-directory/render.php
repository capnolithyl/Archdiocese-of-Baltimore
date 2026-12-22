<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$preview = ! empty( $is_preview );
$page_id = is_numeric( $post_id ?? null ) && (int) $post_id > 0 ? (int) $post_id : (int) get_the_ID();
$mode = 'category' === get_field( 'mode' ) ? 'category' : 'landing';
$categories = balt_resource_directory_categories( $page_id, $mode );
$dropdown_id = wp_unique_id( 'balt-sidebar-' );
$dropdown_label = __( 'Resource categories', 'baltimore' );
foreach ( $categories as $category ) {
	if ( $category['current'] ) { $dropdown_label = $category['label']; break; }
}
$sections = 'category' === $mode ? balt_resource_directory_sections( (array) get_field( 'sections' ) ) : array();
$columns = array( 'left' => array(), 'right' => array() );
$prefix = wp_unique_id( 'balt-resource-' );
foreach ( $sections as $index => $section ) {
	$section['id'] = $prefix . '-' . ( $index + 1 ) . '-' . sanitize_title( $section['heading'] );
	$columns[ $section['column'] ][] = $section;
}
$intro = trim( (string) get_field( 'intro' ) );
if ( ! $intro ) {
	$intro = __( 'Use the navigation to select a resource category. Once selected, you will see its sections and their respective files.', 'baltimore' );
}
if ( $sections && ! $preview ) {
	wp_enqueue_script( 'balt-resource-directory grid w-full max-w-none grid-cols-1 my-0 min-h-0 bg-white font-body desktop:min-h-[600px] desktop:grid-cols-[240px_minmax(0,1fr)]', get_template_directory_uri() . '/assets/js/resource-directory.js', array(), BALT_VERSION, true );
}
?>
<div <?php echo get_block_wrapper_attributes( array( 'class' => 'not-prose balt-full-bleed balt-resource-directory grid w-full max-w-none grid-cols-1 my-0 min-h-0 bg-white font-body desktop:min-h-[600px] desktop:grid-cols-[240px_minmax(0,1fr)]' ) ); ?>>
	<nav <?php if ( ! $preview && $categories ) : ?>data-sidebar-dropdown<?php endif; ?> class="relative balt-resource-directory__sidebar min-w-0 border-b border-[#e5e7eb] bg-[#f4f4f4] <?php echo ! $preview && $categories ? '' : 'py-3'; ?> desktop:border-b-0 desktop:border-e desktop:py-6" aria-label="<?php esc_attr_e( 'Resource categories', 'baltimore' ); ?>">
		<?php if ( ! $preview && $categories ) : ?>
			<?php get_template_part( 'template-parts/components/sidebar-toggle', null, array( 'label' => $dropdown_label, 'id' => $dropdown_id ) ); ?>
			<div id="<?php echo esc_attr( $dropdown_id ); ?>" data-sidebar-panel class="balt-sidebar-panel">
		<?php endif; ?>
		<?php if ( $categories ) : ?>
			<ul class="m-0 list-none p-0 <?php echo $preview ? 'max-desktop:grid max-desktop:grid-cols-2' : ''; ?>">
				<?php foreach ( $categories as $category ) : ?>
					<li>
						<?php if ( $preview ) : ?>
							<span class="balt-resource-directory__category relative flex min-h-[46px] items-center px-4 py-3 text-[13px] font-bold leading-[1.375] text-primary no-underline wrap-anywhere hover:bg-[#e5e7eb] desktop:px-7<?php echo $category['current'] ? ' is-current' : ''; ?>"><?php echo esc_html( $category['label'] ); ?></span>
						<?php else : ?>
							<a class="balt-resource-directory__category relative flex min-h-[46px] items-center px-4 py-3 text-[13px] font-bold leading-[1.375] text-primary no-underline wrap-anywhere hover:bg-[#e5e7eb] desktop:px-7<?php echo $category['current'] ? ' is-current' : ''; ?>" href="<?php echo esc_url( $category['url'] ); ?>"<?php if ( $category['current'] ) : ?> aria-current="page"<?php endif; ?>><?php echo esc_html( $category['label'] ); ?></a>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		<?php elseif ( $preview ) : ?>
			<p class="balt-resource-directory__empty m-0 text-sm leading-[1.5] text-[#6b6b7b] px-7"><?php esc_html_e( 'Publish the directory landing page and its child category pages to populate this navigation.', 'baltimore' ); ?></p>
		<?php endif; ?>
		<?php if ( ! $preview && $categories ) : ?></div><?php endif; ?>
	</nav>
	<div class="balt-resource-directory__content min-w-0 px-6 pt-8 pb-12 desktop:px-[clamp(24px,3.275vw,56px)] desktop:py-10">
		<?php if ( 'landing' === $mode ) : ?>
			<div class="balt-resource-directory__intro flex max-w-[700px] items-start gap-3 pt-2 text-[15px] leading-[1.625] text-[#6b6b7b]">
				<span class="balt-resource-directory__intro-arrow hidden flex-[0_0_20px] text-xl leading-[22px] text-[#99a1af] desktop:block" aria-hidden="true">&larr;</span>
				<p class="m-0"><?php echo esc_html( $intro ); ?></p>
			</div>
		<?php elseif ( $sections ) : ?>
			<details class="balt-resource-directory__jump relative border-b border-[#d1d5dc] text-sm leading-[21px] text-[#6b6b7b]">
				<summary class="flex min-h-[46px] cursor-pointer list-none items-center justify-between gap-3 py-3 pe-1"><?php esc_html_e( 'Jump to Section...', 'baltimore' ); ?><span aria-hidden="true" class="balt-resource-directory__chevron size-2 [transform:translateY(-2px)_rotate(45deg)] border-r border-b border-current me-[5px]"></span></summary>
				<ul class="absolute inset-x-0 top-full z-[5] m-0 max-h-[320px] list-none overflow-y-auto border border-[#d1d5dc] bg-white p-0 shadow-[0_6px_18px_rgb(15_26_46_/_10%)]">
					<?php foreach ( array_merge( $columns['left'], $columns['right'] ) as $section ) : ?>
						<li><a class="block px-3 py-2.5 text-primary no-underline hover:bg-[#f4f4f4]" href="#<?php echo esc_attr( $section['id'] ); ?>"><?php echo esc_html( $section['heading'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</details>
			<div class="balt-resource-directory__columns mt-10 grid grid-cols-1 gap-10 desktop:grid-cols-[minmax(0,44fr)_minmax(0,56fr)] desktop:gap-8">
				<?php foreach ( $columns as $column => $groups ) : ?>
					<div class="balt-resource-directory__column flex min-w-0 flex-col gap-10 max-desktop:empty:hidden">
						<?php foreach ( $groups as $section ) : ?>
							<section class="balt-resource-directory__section scroll-mt-[calc(var(--header-height,100px)+var(--wp-admin-bar-height,0px)+20px)]" id="<?php echo esc_attr( $section['id'] ); ?>" tabindex="-1">
								<h2 class="m-0 mb-3 font-body text-[15px] font-bold leading-[1.5] text-primary"><?php echo esc_html( $section['heading'] ); ?></h2>
								<ul class="m-0 list-outside list-disc ps-[17px] text-[13px] leading-[1.375] text-[#4a5565] [&>li+li]:mt-2">
									<?php foreach ( $section['links'] as $link ) : ?>
										<li class="ps-0">
											<?php if ( $preview ) : ?>
												<span class="text-primary no-underline wrap-anywhere"><?php echo esc_html( $link['label'] ); ?></span>
											<?php else : ?>
												<a class="text-primary no-underline wrap-anywhere hover:underline" href="<?php echo esc_url( $link['url'] ); ?>"<?php if ( '_blank' === $link['target'] ) : ?> target="_blank" rel="noopener noreferrer"<?php endif; ?>><?php echo esc_html( $link['label'] ); ?></a>
											<?php endif; ?>
										</li>
									<?php endforeach; ?>
								</ul>
							</section>
						<?php endforeach; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<p class="balt-resource-directory__empty m-0 text-sm leading-[1.5] text-[#6b6b7b]"><?php esc_html_e( 'No resources are available in this category yet.', 'baltimore' ); ?></p>
		<?php endif; ?>
	</div>
</div>
