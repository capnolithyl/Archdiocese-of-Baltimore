<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow    = trim( (string) get_field( 'eyebrow' ) );
$heading    = trim( (string) get_field( 'heading' ) );
$configured_tabs = get_field( 'tabs' );

/* Default to the six media types; saved event sources are ignored. */
if ( ! is_array( $configured_tabs ) || ! $configured_tabs ) {
	$configured_tabs = array();
	foreach ( array_keys( balt_media_center_types() ) as $type ) {
		$configured_tabs[] = array( 'source' => 'type:' . $type );
	}
}

$tabs = array();
foreach ( array_slice( $configured_tabs, 0, 7 ) as $row ) {
	if ( ! is_array( $row ) || empty( $row['source'] ) || ! is_string( $row['source'] ) ) {
		continue;
	}
	$tab = balt_media_center_resolve_source( $row['source'] );
	if ( ! $tab ) {
		continue;
	}
	$custom_label = trim( (string) ( $row['label'] ?? '' ) );
	if ( '' !== $custom_label ) {
		$tab['label'] = $custom_label;
	}
	$tabs[] = $tab;
}

if ( ! $tabs ) {
	if ( ! empty( $is_preview ) ) {
		echo '<p ' . get_block_wrapper_attributes() . '>' . esc_html__( 'Choose at least one valid Media Center tab source.', 'baltimore' ) . '</p>';
	}
	return;
}
$instance   = wp_unique_id( 'balt-media-center-' );
$heading_id = $instance . '-heading';
$view_all   = get_field( 'view_all_link' );
$alignment  = get_field( 'heading_alignment' );

// Existing blocks default to the published Media Center page, independent of its slug.
$view_url = is_array( $view_all ) ? esc_url( (string) ( $view_all['url'] ?? '' ) ) : '';
if ( '' === $view_url ) {
	$view_all = array( 'url' => balt_media_center_page_url(), 'title' => __( 'View All Media', 'baltimore' ), 'target' => '' );
	$view_url = esc_url( $view_all['url'] );
}
$view_label = trim( (string) ( $view_all['title'] ?? '' ) ) ?: __( 'View All Media', 'baltimore' );
$view_tag   = empty( $is_preview ) ? 'a' : 'span';
?>
<section data-balt-media-center <?php echo get_block_wrapper_attributes( array( 'class' => 'not-prose balt-full-bleed relative mt-0! w-full max-w-none bg-white py-section' ) ); ?><?php if ( $heading ) : ?> aria-labelledby="<?php echo esc_attr( $heading_id ); ?>"<?php endif; ?>>
	<div class="mx-auto w-full max-w-wide px-gutter">
		<header class="<?php echo 'center' === $alignment ? 'flex flex-col items-center gap-4 text-center' : 'flex flex-wrap items-center justify-between gap-4 text-left'; ?>">
			<div class="min-w-0">
				<?php if ( $eyebrow ) : ?>
					<p class="font-body text-lg font-semibold leading-[27px] tracking-[0.16em] text-tertiary uppercase"><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>
				<?php if ( $heading ) : ?>
					<h2 id="<?php echo esc_attr( $heading_id ); ?>" class="mt-3 font-heading text-[clamp(2.5rem,5vw,4.8rem)] font-black leading-tight text-foreground"><?php echo esc_html( $heading ); ?></h2>
				<?php endif; ?>
			</div>
			<?php if ( $view_url ) : ?>
				<<?php echo $view_tag; ?> class="btn max-w-full border-2 border-primary bg-transparent px-7! py-3! text-center text-primary hover:bg-primary hover:text-white focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary motion-reduce:transition-none"<?php if ( 'a' === $view_tag ) : ?> href="<?php echo $view_url; ?>"<?php if ( '_blank' === ( $view_all['target'] ?? '' ) ) : ?> target="_blank" rel="noopener noreferrer"<?php endif; ?><?php endif; ?>><?php echo esc_html( $view_label ); ?></<?php echo $view_tag; ?>>
			<?php endif; ?>
		</header>

		<div class="mt-8 flex overflow-x-auto border-b border-[#E5E7EB]" role="tablist" aria-label="<?php esc_attr_e( 'Media categories', 'baltimore' ); ?>">
			<?php foreach ( $tabs as $index => $tab ) : ?>
				<?php $selected = 0 === $index; ?>
				<button
					type="button"
					id="<?php echo esc_attr( $instance . '-tab-' . $index ); ?>"
					role="tab"
					data-balt-media-tab
					aria-controls="<?php echo esc_attr( $instance . '-panel-' . $index ); ?>"
					aria-selected="<?php echo $selected ? 'true' : 'false'; ?>"
					tabindex="<?php echo $selected ? '0' : '-1'; ?>"
					class="shrink-0 cursor-pointer border-x-0 border-t-0 border-b-2 border-transparent bg-transparent px-5 py-3 font-body text-sm font-semibold tracking-[0.105em] text-[#99A1AF] uppercase transition-colors hover:text-dark aria-selected:border-primary aria-selected:text-dark focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-primary"
				>
					<?php echo esc_html( $tab['label'] ); ?>
				</button>
			<?php endforeach; ?>
		</div>

		<?php foreach ( $tabs as $index => $tab ) : ?>
			<?php
			$selected  = 0 === $index;
			$query     = array(
				'post_type'        => $tab['post_type'],
				'post_status'      => 'publish',
				'has_password'     => false,
				'numberposts'     => 3,
				'orderby'         => 'date',
				'order'           => 'DESC',
				'suppress_filters' => false,
			);
			if ( $tab['taxonomy'] ) {
				$query['tax_query'] = array(
					array(
						'taxonomy'         => $tab['taxonomy'],
						'field'            => 'term_id',
						'terms'            => $tab['term_id'],
						'include_children' => true,
					),
				);
			}
			$posts       = 'balt_podcast' === $tab['post_type'] ? array() : ( 'balt_video' === $tab['post_type'] ? balt_youtube_videos( 3 ) : get_posts( $query ) );
			$archive_url = ( ! $tab['taxonomy'] ? balt_media_center_filtered_url( $tab['post_type'] ) : '' ) ?: $tab['archive_url'];
			?>
			<div
				id="<?php echo esc_attr( $instance . '-panel-' . $index ); ?>"
				role="tabpanel"
				data-balt-media-panel
				aria-labelledby="<?php echo esc_attr( $instance . '-tab-' . $index ); ?>"
				tabindex="0"
				class="mt-10<?php echo $selected ? '' : ' hidden'; ?>"
				<?php if ( ! $selected ) : ?>hidden<?php endif; ?>
			>
				<?php if ( 'balt_podcast' === $tab['post_type'] ) : ?>
					<?php balt_captivate_player( true ); ?>
				<?php elseif ( $posts ) : ?>
					<div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-3">
						<?php foreach ( $posts as $item ) : ?>
							<?php if ( 'balt_video' === $tab['post_type'] ) { get_template_part( 'template-parts/components/youtube-card', null, array( 'item' => $item, 'slider' => false ) ); continue; } ?>
							<article>
								<a href="<?php echo esc_url( get_permalink( $item->ID ) ); ?>" class="group block text-inherit no-underline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary">
									<div class="h-60 overflow-hidden rounded-control bg-surface sm:h-[290px] lg:h-[340px]">
										<?php if ( has_post_thumbnail( $item->ID ) ) : ?>
											<?php echo get_the_post_thumbnail( $item->ID, 'large', array( 'alt' => '', 'class' => 'size-full object-cover transition-transform duration-300 group-hover:scale-105 motion-reduce:transition-none' ) ); ?>
										<?php endif; ?>
									</div>
									<p class="mt-4 flex items-center gap-2 font-body text-xs font-medium leading-4 tracking-[0.025em] text-[#99A1AF]">
										<time datetime="<?php echo esc_attr( get_the_date( 'Y-m-d', $item->ID ) ); ?>"><?php echo esc_html( get_the_date( 'n.j.y', $item->ID ) ); ?></time>
										<span aria-hidden="true">|</span>
										<span class="uppercase"><?php echo esc_html( $tab['type_label'] ); ?></span>
									</p>
									<h3 class="mt-2 mb-3 font-body text-lg font-bold leading-[1.375] text-dark group-hover:text-primary"><?php echo esc_html( get_the_title( $item->ID ) ); ?></h3>
									<span class="inline-flex items-center gap-1.5 font-body text-sm font-semibold leading-5 tracking-[0.025em] text-dark uppercase">
										<?php esc_html_e( 'View', 'baltimore' ); ?>
										<svg aria-hidden="true" viewBox="0 0 13 13" width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.08333" stroke-linecap="round" stroke-linejoin="round">
											<path d="M2.7083 6.5h7.5834M6.5 2.7083l3.7917 3.7917-3.7917 3.7917"/>
										</svg>
									</span>
								</a>
							</article>
						<?php endforeach; ?>
					</div>
				<?php else : ?>
					<p class="text-body"><?php echo esc_html( sprintf( __( 'No %s published yet.', 'baltimore' ), strtolower( $tab['label'] ) ) ); ?></p>
				<?php endif; ?>

				<?php if ( $archive_url ) : ?>
					<div class="mt-12">
						<a href="<?php echo esc_url( $archive_url ); ?>" class="btn btn-primary py-3!">
							<?php echo esc_html( sprintf( __( 'View All %s', 'baltimore' ), $tab['label'] ) ); ?>
						</a>
					</div>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>
