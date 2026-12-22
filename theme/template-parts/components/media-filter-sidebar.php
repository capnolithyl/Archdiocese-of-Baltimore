<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$selected = $args['selected'] ?? array();
$page_id = (int) ( $args['page_id'] ?? get_the_ID() );
$dropdown_id = wp_unique_id( 'balt-sidebar-' );
?>
<aside data-sidebar-dropdown class="relative min-w-0 border-b border-[#e5e7eb] bg-[#f4f4f4] desktop:border-r desktop:border-b-0">
	<?php get_template_part( 'template-parts/components/sidebar-toggle', null, array( 'label' => __( 'Filter by category', 'baltimore' ), 'id' => $dropdown_id ) ); ?>
	<div id="<?php echo esc_attr( $dropdown_id ); ?>" data-sidebar-panel class="balt-sidebar-panel">
	<form method="get" action="<?php echo esc_url( get_permalink( $page_id ) ); ?>" data-media-form class="py-6">
		<?php if ( ! get_option( 'permalink_structure' ) ) : ?><input type="hidden" name="page_id" value="<?php echo esc_attr( $page_id ); ?>"><?php endif; ?>
		<fieldset class="m-0 min-w-0 border-0 p-0">
			<legend class="px-5 pb-4 text-xs font-semibold leading-[18px] tracking-[1.5px] text-tertiary uppercase"><?php esc_html_e( 'Filter by category', 'baltimore' ); ?></legend>
			<div class="grid grid-cols-2 pb-3 sm:grid-cols-3 desktop:grid-cols-1">
				<?php foreach ( balt_media_center_types() as $data ) : ?>
					<label class="flex min-h-11 cursor-pointer items-center gap-3 px-5 py-3 text-[13px] font-bold leading-[1.375] text-primary hover:bg-[#e5e7eb] desktop:px-7">
						<input class="m-0 size-5 shrink-0 cursor-pointer rounded-[3px] border-2 border-primary bg-white accent-primary focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" type="checkbox" name="media[]" value="<?php echo esc_attr( $data['slug'] ); ?>" <?php checked( in_array( $data['slug'], $selected, true ) ); ?>>
						<span><?php echo esc_html( $data['plural'] ); ?></span>
					</label>
				<?php endforeach; ?>
			</div>
		</fieldset>
		<a data-media-clear class="ms-6 inline-flex min-h-11 items-center text-xs font-semibold tracking-[1.5px] text-tertiary uppercase no-underline hover:underline aria-disabled:opacity-40" href="<?php echo esc_url( get_permalink( $page_id ) ); ?>" aria-disabled="<?php echo $selected ? 'false' : 'true'; ?>"><?php esc_html_e( 'Clear all', 'baltimore' ); ?></a>
		<button data-media-apply type="submit" class="btn btn-primary ms-6 my-2"><?php esc_html_e( 'Apply filters', 'baltimore' ); ?></button>
	</form>
	</div>
</aside>
