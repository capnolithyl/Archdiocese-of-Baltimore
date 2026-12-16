<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$columns = balt_ministry_directory_columns( $args['entries'] ?? array() );
?>
<nav class="balt-ministry-directory not-prose mx-auto w-full max-w-[1504px] px-[clamp(20px,3vw,40px)] py-12 desktop:py-20" aria-label="<?php esc_attr_e( 'Ministries and offices directory', 'baltimore' ); ?>">
	<?php if ( ! $columns ) : ?>
		<p class="m-0 font-body text-base text-body"><?php esc_html_e( 'No ministries are available yet.', 'baltimore' ); ?></p>
	<?php else : ?>
		<div class="grid grid-cols-1 gap-x-12 desktop:grid-cols-3">
			<?php foreach ( $columns as $column ) : ?>
				<ul class="m-0 min-w-0 list-none self-start p-0">
					<?php foreach ( $column as $entry ) : ?>
						<li class="border-b border-[#d1d5db]">
							<?php if ( $entry['children'] ) : ?>
								<details class="balt-ministry-group">
									<summary class="balt-ministry-row flex min-h-[72px] cursor-pointer list-none items-center justify-between gap-4 bg-white p-4 font-heading text-lg font-normal leading-[26px] text-primary focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-primary">
										<span class="min-w-0 wrap-anywhere"><?php echo esc_html( $entry['title'] ); ?></span>
										<span class="balt-ministry-toggle relative size-5 shrink-0 text-secondary" aria-hidden="true"></span>
									</summary>
									<ul class="m-0 list-none px-4 pb-4 ps-8">
										<?php foreach ( $entry['children'] as $child ) : ?>
											<li><a class="block py-2 font-heading text-lg font-normal leading-[26px] text-primary underline hover:text-tertiary focus-visible:outline-2 focus-visible:outline-primary wrap-anywhere" href="<?php echo esc_url( $child['url'] ); ?>"><?php echo esc_html( $child['title'] ); ?></a></li>
										<?php endforeach; ?>
									</ul>
								</details>
							<?php else : ?>
								<a class="balt-ministry-row flex min-h-[72px] items-center p-4 font-heading text-lg font-normal leading-[26px] text-primary underline hover:text-tertiary focus-visible:outline-2 focus-visible:outline-offset-[-2px] focus-visible:outline-primary wrap-anywhere" href="<?php echo esc_url( $entry['url'] ); ?>"><?php echo esc_html( $entry['title'] ); ?></a>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</nav>
