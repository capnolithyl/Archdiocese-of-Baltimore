<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$eyebrow    = trim( (string) get_field( 'eyebrow' ) );
$heading    = trim( (string) get_field( 'heading' ) );
$subheading = trim( (string) get_field( 'subheading' ) );
$tabs = get_field( 'enable_tabs' ) ? array_slice( array_values( array_filter( (array) get_field( 'tabs' ), static fn( $row ) => is_array( $row ) && ! empty( $row['tab_label'] ) ) ), 0, 4 ) : array();
$feeds      = get_field( 'feeds' ) ?: array();
$feed_urls  = array();

foreach ( array_slice( (array) $feeds, 0, 6 ) as $row ) {
	if ( is_array( $row ) && ! empty( $row['url'] ) ) {
		$feed_urls[] = (string) $row['url'];
	}
}
if ( ! $feed_urls ) {
	$feed_urls = array( 'https://catholicreview.org/category/local-news/feed/' );
}

$news       = $tabs ? array( 'articles' => array(), 'home_url' => '' ) : balt_rss_news_articles( $feed_urls );
$articles   = $news['articles'];
$view_all   = get_field( 'view_all_link' );
$button_url = is_array( $view_all ) && ! empty( $view_all['url'] ) ? $view_all['url'] : $news['home_url'];
$button_text = is_array( $view_all ) && ! empty( $view_all['title'] ) ? $view_all['title'] : __( 'View All Archdiocese News', 'baltimore' );
$left_heading = 'left' === get_field( 'heading_alignment' );
$header_link = ! $tabs && $left_heading && '' !== esc_url( $button_url );
$heading_id = wp_unique_id( 'balt-rss-news-' );
?>
<section<?php if ( $tabs ) : ?> data-balt-news-tabs<?php endif; ?> <?php echo get_block_wrapper_attributes( array( 'class' => 'not-prose balt-full-bleed relative mt-0! w-full max-w-none bg-white py-section text-foreground' ) ); ?><?php if ( $heading ) : ?> aria-labelledby="<?php echo esc_attr( $heading_id ); ?>"<?php endif; ?>>
	<div class="mx-auto w-full max-w-wide px-gutter">
		<header class="<?php echo $left_heading ? 'flex flex-wrap items-end justify-between gap-4 text-left' : 'text-center'; ?>">
			<div class="min-w-0">
			<?php if ( $eyebrow ) : ?>
				<p class="font-body text-lg font-bold leading-[27px] tracking-[0.19em] text-tertiary uppercase"><?php echo esc_html( $eyebrow ); ?></p>
			<?php endif; ?>
			<?php if ( $heading ) : ?>
				<h2 id="<?php echo esc_attr( $heading_id ); ?>" class="mt-4 font-heading text-[clamp(2.75rem,5vw,4.8rem)] font-black leading-tight text-foreground text-balance"><?php echo esc_html( $heading ); ?></h2>
			<?php endif; ?>
			<?php if ( $subheading ) : ?>
				<p class="<?php echo $left_heading ? '' : 'mx-auto '; ?>mt-3 max-w-[520px] font-body text-base leading-[26px] text-[#6B6B7B]"><?php echo esc_html( $subheading ); ?></p>
			<?php endif; ?>
			</div>
			<?php if ( $header_link ) : ?>
				<?php get_template_part( 'template-parts/components/section-heading-link', null, array( 'link' => array( 'url' => $button_url, 'title' => $button_text, 'target' => '_blank' ), 'preview' => ! empty( $is_preview ) ) ); ?>
			<?php endif; ?>
		</header>

		<?php if ( $tabs ) : ?>
			<div data-balt-news-tablist hidden class="mt-8 flex-wrap justify-center gap-1 border-b border-[#E5E7EB]" role="tablist" aria-label="<?php esc_attr_e( 'News topics', 'baltimore' ); ?>">
				<?php foreach ( $tabs as $index => $tab ) : ?>
					<button type="button" role="tab" data-balt-news-tab id="<?php echo esc_attr( $heading_id . '-tab-' . $index ); ?>" aria-controls="<?php echo esc_attr( $heading_id . '-panel-' . $index ); ?>" aria-selected="<?php echo 0 === $index ? 'true' : 'false'; ?>" tabindex="<?php echo 0 === $index ? '0' : '-1'; ?>" class="cursor-pointer rounded-t-control border-0 bg-transparent px-6 py-3 font-body font-semibold text-primary hover:bg-surface aria-selected:bg-primary aria-selected:text-white focus-visible:outline-2 focus-visible:outline-primary"><?php echo esc_html( $tab['tab_label'] ); ?></button>
				<?php endforeach; ?>
			</div>
			<?php foreach ( $tabs as $index => $tab ) :
				$data = balt_rss_news_tab_data( $tab );
				$link = $tab['tab_link'] ?? array();
				$url = $link['url'] ?? $data['home_url'];
				$label = $link['title'] ?? sprintf( __( 'View All %s', 'baltimore' ), $tab['tab_label'] );
				?>
				<div data-balt-news-panel id="<?php echo esc_attr( $heading_id . '-panel-' . $index ); ?>" role="tabpanel" aria-labelledby="<?php echo esc_attr( $heading_id . '-tab-' . $index ); ?>" tabindex="0">
					<h3 data-balt-news-fallback class="mt-8 font-heading text-2xl"><?php echo esc_html( $tab['tab_label'] ); ?></h3>
					<?php if ( $data['articles'] ) : ?>
						<?php get_template_part( 'template-parts/components/content-card-grid', null, array( 'cards' => $data['articles'], 'external' => $data['external'], 'compact_spacing' => true, 'preview' => ! empty( $is_preview ) ) ); ?>
					<?php else : ?>
						<p class="mt-10 text-center text-body"><?php echo esc_html( ! empty( $is_preview ) && 'events' === ( $tab['tab_source'] ?? '' ) && ! function_exists( 'tribe_get_events' ) ? __( 'Activate The Events Calendar to display upcoming events.', 'baltimore' ) : __( 'No items available at this time.', 'baltimore' ) ); ?></p>
					<?php endif; ?>
					<?php if ( $url ) : ?>
						<div class="mt-12 text-center"><a class="btn btn-primary" href="<?php echo esc_url( $url ); ?>"<?php if ( '_blank' === ( $link['target'] ?? ( $data['external'] ? '_blank' : '' ) ) ) : ?> target="_blank" rel="noopener noreferrer"<?php endif; ?>><?php echo esc_html( $label ); ?></a></div>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		<?php elseif ( $articles ) : ?>
			<?php get_template_part( 'template-parts/components/content-card-grid', null, array( 'cards' => $articles, 'external' => true, 'compact_spacing' => $left_heading ) ); ?>
		<?php elseif ( ! empty( $is_preview ) ) : ?>
			<p class="mt-10 text-center text-body"><?php esc_html_e( 'No RSS articles are available. Check the feed URLs.', 'baltimore' ); ?></p>
		<?php endif; ?>

		<?php if ( ! $tabs && $button_url && ! $header_link ) : ?>
			<div class="mt-12 text-center">
				<a href="<?php echo esc_url( $button_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
					<?php echo esc_html( $button_text ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>
