<?php
/**
 * Search form template.
 *
 * @package Archdiocese_of_Baltimore
 */

$search_id = wp_unique_id( 'site-search-' );
$policy_only = is_search() && 'balt_policy' === get_query_var( 'post_type' );
?>

<form role="search" method="get" class="site-search-form flex w-full flex-col gap-3 sm:flex-row" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<?php if ( $policy_only ) : ?><input type="hidden" name="post_type" value="balt_policy"><?php endif; ?>
	<label class="site-search-form__label min-w-0 flex-1" for="<?php echo esc_attr( $search_id ); ?>">
		<span class="sr-only"><?php esc_html_e( 'Search for:', 'baltimore' ); ?></span>
		<input
			id="<?php echo esc_attr( $search_id ); ?>"
			class="site-search-form__field border-foreground/20 text-foreground placeholder:text-muted min-h-12 w-full rounded-sm border bg-white px-4 py-3 outline-none focus:border-primary focus:ring-4 focus:ring-primary/20"
			type="search"
			name="s"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			placeholder="<?php echo esc_attr( $policy_only ? __( 'Search policies...', 'baltimore' ) : __( 'What are you looking for?', 'baltimore' ) ); ?>"
		>
	</label>
	<button class="site-search-form__submit border-secondary bg-secondary text-primary min-h-12 cursor-pointer rounded-sm border px-7 py-3 text-sm font-bold tracking-[0.08em] uppercase transition-colors hover:bg-white" type="submit"><?php esc_html_e( 'Search', 'baltimore' ); ?></button>
</form>
