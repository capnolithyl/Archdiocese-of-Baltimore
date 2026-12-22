<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<button type="button" data-sidebar-toggle aria-expanded="false" aria-controls="<?php echo esc_attr( $args['id'] ); ?>" class="hidden w-full cursor-pointer items-center justify-between gap-4 px-5 py-4 text-start font-body text-sm font-bold text-primary focus-visible:outline-2 focus-visible:outline-primary" >
	<span data-sidebar-label><?php echo esc_html( $args['label'] ); ?></span>
	<svg data-sidebar-chevron aria-hidden="true" viewBox="0 0 16 16" class="size-4 shrink-0 transition-transform motion-reduce:transition-none" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m3 6 5 5 5-5"/></svg>
</button>
