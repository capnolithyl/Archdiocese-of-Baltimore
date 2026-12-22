<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$data = $args['data'];
$type = $args['type'];
$posts = $args['posts'];
$archive = $args['archive_url'] ?? get_post_type_archive_link( $type );
$heading_id = 'media-section-' . $data['slug'];
$track_id = $heading_id . '-slider';
?>
<section class="min-w-0 border-t border-[#e5e7eb] py-10 first:border-t-0" aria-labelledby="<?php echo esc_attr( $heading_id ); ?>" data-media-section>
	<header class="flex flex-wrap items-center justify-between gap-3">
		<h2 id="<?php echo esc_attr( $heading_id ); ?>" class="m-0 font-heading text-[clamp(1.875rem,3vw,2.5rem)] font-black leading-[1.25] text-foreground"><?php echo esc_html( $data['plural'] ); ?></h2>
		<?php if ( $archive ) : ?>
			<a href="<?php echo esc_url( $archive ); ?>"<?php if ( 'balt_video' === $type ) : ?> target="_blank" rel="noopener noreferrer"<?php endif; ?> class="inline-flex items-center gap-1.5 text-xs font-semibold leading-[18px] tracking-[1.5px] text-primary uppercase no-underline hover:underline" aria-label="<?php echo esc_attr( sprintf( __( 'See all %s', 'baltimore' ), $data['plural'] ) ); ?>"><?php esc_html_e( 'See all', 'baltimore' ); ?><svg aria-hidden="true" viewBox="0 0 13 13" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.08333" stroke-linecap="round" stroke-linejoin="round"><path d="M2.7083 6.5h7.5834M6.5 2.7083l3.7917 3.7917-3.7917 3.7917"/></svg></a>
		<?php endif; ?>
	</header>
	<?php if ( $posts ) : ?>
		<div class="balt-media-slider relative mt-6" data-media-slider>
			<div id="<?php echo esc_attr( $track_id ); ?>" class="balt-media-track flex snap-x snap-mandatory gap-6 overflow-x-auto pb-1" data-media-track tabindex="0" role="region" aria-label="<?php echo esc_attr( sprintf( __( '%s slider', 'baltimore' ), $data['plural'] ) ); ?>">
				<?php foreach ( $posts as $item ) : ?>
					<?php if ( 'balt_video' === $type ) { get_template_part( 'template-parts/components/youtube-card', null, array( 'item' => $item, 'slider' => true ) ); } else { get_template_part( 'template-parts/components/media-hub-card', null, array( 'item' => $item, 'type' => $type, 'data' => $data ) ); } ?>
				<?php endforeach; ?>
			</div>
			<?php foreach ( array( 'prev' => __( 'Previous', 'baltimore' ), 'next' => __( 'Next', 'baltimore' ) ) as $direction => $label ) : ?>
				<button hidden type="button" data-media-step="<?php echo esc_attr( $direction ); ?>" aria-controls="<?php echo esc_attr( $track_id ); ?>" aria-label="<?php echo esc_attr( $label . ' ' . $data['plural'] ); ?>" class="absolute top-[100px] z-10 flex size-11 cursor-pointer items-center justify-center rounded-full border border-[#e5e7eb] bg-white text-primary shadow-[0_4px_7px_#00000026] <?php echo 'prev' === $direction ? 'start-2' : 'end-2'; ?> sm:top-[100px] desktop:top-[100px]">
					<svg aria-hidden="true" viewBox="0 0 20 20" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"<?php if ( 'prev' === $direction ) : ?> class="rotate-180"<?php endif; ?>><path d="m7.5 5 5 5-5 5"/></svg>
				</button>
			<?php endforeach; ?>
		</div>
	<?php else : ?>
		<p class="mt-6 text-body"><?php echo esc_html( sprintf( __( 'No %s published yet.', 'baltimore' ), $data['plural'] ) ); ?></p>
	<?php endif; ?>
</section>
