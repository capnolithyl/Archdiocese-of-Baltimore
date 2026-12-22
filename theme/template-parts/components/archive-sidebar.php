<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<aside class="min-w-0 border-b border-[#e5e7eb] bg-[#f4f4f4] desktop:border-r desktop:border-b-0">
	<nav class="py-6" aria-label="<?php echo esc_attr( $args['label'] ); ?>">
		<p class="px-5 pb-4 text-xs font-semibold tracking-[1.5px] text-tertiary uppercase"><?php echo esc_html( $args['label'] ); ?></p>
		<?php foreach ( $args['links'] as $link ) : ?>
			<a href="<?php echo esc_url( $link['url'] ); ?>" <?php if ( $link['active'] ) : ?>aria-current="page"<?php endif; ?> class="flex min-h-11 items-center px-5 py-3 text-sm font-bold no-underline desktop:px-7 <?php echo $link['active'] ? 'bg-primary text-white' : 'text-primary hover:bg-[#e5e7eb]'; ?>"><?php echo esc_html( $link['label'] ); ?></a>
		<?php endforeach; ?>
	</nav>
</aside>
