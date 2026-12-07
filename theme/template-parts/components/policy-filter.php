<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$id = wp_unique_id( 'balt-policy-filter-' );
?>
<div class="balt-card-directory__search focus-within:outline-2 focus-within:outline-offset-2 focus-within:outline-primary box-border flex min-h-[43px] w-full items-center gap-2.5 rounded-sm border border-[#e5e7eb] bg-white px-4 py-2.5 text-[#6b6b7b] sm:w-[min(100%,320px)] balt-policy-filter" data-policy-search hidden>
	<label class="sr-only" for="<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Filter policies by title', 'baltimore' ); ?></label>
	<span class="balt-card-directory__search-icon size-[14px] flex-[0_0_14px] bg-current" aria-hidden="true"></span>
	<input class="min-w-0 w-full flex-[1_1_0] border-0 bg-transparent p-0 [font-family:inherit] [font-weight:inherit] text-sm leading-[21px] text-foreground outline-none placeholder:text-[#6b6b7b] placeholder:opacity-100" type="search" id="<?php echo esc_attr( $id ); ?>" placeholder="<?php echo esc_attr( $args['placeholder'] ?? __( 'Search policies...', 'baltimore' ) ); ?>" autocomplete="off">
</div>
<p class="sr-only" role="status" data-policy-status data-count-template="<?php esc_attr_e( '%1$s of %2$s policies shown.', 'baltimore' ); ?>"></p>
