<?php
/** Generic editorial single template. */
$post_type = get_post_type();
$image_id = post_password_required() ? 0 : balt_get_featured_image_id( get_the_ID(), false );
$object = get_post_type_object( $post_type );
$archive = get_post_type_archive_link( $post_type );
$label = $object ? $object->labels->name : '';
if ( 'post' === $post_type ) {
	$label = __( 'News', 'baltimore' );
	$archive = balt_news_url();
	$categories = get_the_category();
	if ( $categories ) {
		$term = $categories[0];
		$link = get_term_link( $term );
		if ( ! is_wp_error( $link ) ) {
			$archive = $link;
			$label = $term->name;
		}
	}
}
if ( 'tribe_events' === $post_type && function_exists( 'tribe_get_events_link' ) ) {
	$archive = tribe_get_events_link();
}
$archive = apply_filters( 'balt_single_archive_url', $archive, $post_type );
$label = apply_filters( 'balt_single_archive_label', $label, $post_type );
$show_date = apply_filters( 'balt_single_show_date', 'post' === $post_type, $post_type );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'template-single mx-auto w-full max-w-[1000px] px-gutter pt-14 pb-10' ); ?>>
	<header class="template-single__header mb-8">
		<?php if ( $archive && $label ) : ?>
			<a class="mb-6 inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.125em] text-tertiary no-underline hover:underline" href="<?php echo esc_url( $archive ); ?>">
				<span aria-hidden="true">←</span>
				<?php printf( esc_html__( 'All %s', 'baltimore' ), esc_html( $label ) ); ?>
			</a>
		<?php endif; ?>
		<?php the_title( '<h1 class="template-single__title m-0 text-primary text-[clamp(2.25rem,4vw,3.5rem)] leading-tight">', '</h1>' ); ?>
		<?php if ( $show_date || balt_post_share_enabled() ) : ?>
			<div class="mt-4 flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
				<?php if ( $show_date ) : ?>
					<time class="text-lg font-semibold text-foreground" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<?php endif; ?>
				<?php if ( balt_post_share_enabled() ) : ?>
					<div class="min-w-0 sm:ml-auto"><?php balt_render_post_share(); ?></div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</header>
	<?php if ( $image_id ) : ?>
		<figure class="template-single__featured-image mb-8 overflow-hidden rounded-control">
			<?php echo wp_get_attachment_image( $image_id, 'large', false, array( 'class' => 'template-single__featured-image-element block h-auto max-h-[360px] w-auto max-w-full rounded-control object-contain' ) ); ?>
		</figure>
	<?php endif; ?>
	<div class="template-single__content-wrap">
		<div <?php balt_content_class( 'entry-content template-single__content max-w-none' ); ?>>
			<?php
			the_content(
				sprintf(
					wp_kses(
						/* translators: %s: Name of current post. Only visible to screen readers. */
						__( 'Continue reading<span class="sr-only"> "%s"</span>', 'baltimore' ),
						array(
							'span' => array( 'class' => array() ),
						)
					),
					get_the_title()
				)
			);

			wp_link_pages(
				array(
					'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Page', 'baltimore' ) . '">' . esc_html__( 'Pages:', 'baltimore' ),
					'after'  => '</nav>',
				)
			);
			?>
		</div>

	</div>
</article>
