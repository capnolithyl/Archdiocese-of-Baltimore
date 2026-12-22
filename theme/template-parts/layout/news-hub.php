<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$category = is_category();
$page_id = is_home() ? (int) get_option( 'page_for_posts' ) : ( $category ? 0 : get_queried_object_id() );
$title = $category ? single_cat_title( '', false ) : ( $page_id ? get_the_title( $page_id ) : __( 'News', 'baltimore' ) );
?>
<main id="main" class="bg-white font-body text-foreground" data-news-hub>
	<?php get_template_part( 'template-parts/layout/interior-hero', null, array( 'hero_title' => $title, 'eyebrow' => $category ? __( 'News', 'baltimore' ) : '', 'image_id' => $page_id ? get_post_thumbnail_id( $page_id ) : 0 ) ); ?>
	<div class="grid min-h-[600px] grid-cols-1 desktop:grid-cols-[300px_minmax(0,1fr)]">
		<?php get_template_part( 'template-parts/components/news-sidebar' ); ?>
		<div class="min-w-0 px-[clamp(20px,3.275vw,56px)] pb-10" data-media-results>
			<?php if ( $category ) : ?>
				<?php if ( category_description() ) : ?><div class="entry-content my-8"><?php echo wp_kses_post( category_description() ); ?></div><?php endif; ?>
				<?php if ( have_posts() ) : ?>
					<div class="template-card-grid grid gap-6 py-10 md:grid-cols-2 xl:grid-cols-3">
						<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content/content', 'excerpt' ); endwhile; ?>
					</div>
					<?php balt_the_posts_navigation(); ?>
				<?php else : get_template_part( 'template-parts/content/content', 'none' ); endif; ?>
			<?php else : ?>
				<?php if ( $page_id && ! is_home() && have_posts() ) : the_post(); ?>
					<?php if ( post_password_required() ) : the_content(); echo '</div></div></main>'; return; endif; ?>
					<?php if ( trim( get_the_content() ) ) : ?><div <?php balt_content_class( 'entry-content my-8' ); ?>><?php the_content(); ?></div><?php endif; ?>
				<?php endif; ?>
				<?php
				$found = false;
				foreach ( balt_news_categories() as $term ) {
					$url = get_term_link( $term );
					if ( is_wp_error( $url ) ) { continue; }
					$items = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'has_password' => false, 'category' => $term->term_id, 'numberposts' => 7, 'orderby' => array( 'date' => 'DESC', 'ID' => 'DESC' ), 'suppress_filters' => false ) );
					if ( ! $items ) { continue; }
					$found = true;
					get_template_part( 'template-parts/components/media-category-section', null, array( 'type' => 'post', 'data' => array( 'slug' => 'news-' . $term->term_id, 'plural' => $term->name, 'singular' => __( 'News', 'baltimore' ) ), 'posts' => $items, 'archive_url' => $url ) );
				}
				if ( ! $found ) : ?><p class="py-10"><?php esc_html_e( 'No news published yet.', 'baltimore' ); ?></p><?php endif; ?>
			<?php endif; ?>
		</div>
	</div>
</main>
