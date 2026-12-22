<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$category = is_tax( 'balt_staff_department' );
$active = $category ? get_queried_object_id() : 0;
$title = $category ? single_term_title( '', false ) : __( 'Staff', 'baltimore' );
$terms = balt_staff_departments();
$links = array( array( 'url' => get_post_type_archive_link( 'balt_staff' ), 'label' => __( 'All Staff', 'baltimore' ), 'active' => ! $active ) );
foreach ( $terms as $term ) {
	$url = get_term_link( $term );
	if ( ! is_wp_error( $url ) ) { $links[] = array( 'url' => $url, 'label' => $term->name, 'active' => $active === $term->term_id ); }
}
$data = array( 'singular' => __( 'Staff Member', 'baltimore' ), 'plural' => __( 'Staff', 'baltimore' ), 'slug' => 'staff' );
?>
<main id="main" class="bg-white font-body text-foreground" data-staff-hub>
	<?php get_template_part( 'template-parts/layout/interior-hero', null, array( 'hero_title' => $title, 'eyebrow' => $category ? __( 'Staff', 'baltimore' ) : '', 'image_id' => 0 ) ); ?>
	<div class="grid min-h-[600px] grid-cols-1 desktop:grid-cols-[300px_minmax(0,1fr)]">
		<?php get_template_part( 'template-parts/components/archive-sidebar', null, array( 'label' => __( 'Departments', 'baltimore' ), 'links' => $links ) ); ?>
		<div class="min-w-0 px-[clamp(20px,3.275vw,56px)] pb-10" data-media-results>
			<?php if ( $category ) : ?>
				<?php if ( term_description() ) : ?><div class="entry-content my-8"><?php echo wp_kses_post( term_description() ); ?></div><?php endif; ?>
				<?php if ( have_posts() ) : ?>
					<div class="grid gap-6 py-10 md:grid-cols-2 xl:grid-cols-3">
						<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/components/media-hub-card', null, array( 'item' => get_post(), 'type' => 'balt_staff', 'data' => $data, 'grid' => true ) ); endwhile; ?>
					</div>
					<?php balt_the_posts_navigation(); ?>
				<?php else : get_template_part( 'template-parts/content/content', 'none' ); endif; ?>
			<?php else : ?>
				<?php
				$found = false;
				$query = array( 'post_type' => 'balt_staff', 'post_status' => 'publish', 'has_password' => false, 'numberposts' => -1, 'orderby' => array( 'menu_order' => 'ASC', 'title' => 'ASC', 'ID' => 'ASC' ), 'suppress_filters' => false );
				foreach ( $terms as $term ) {
					$url = get_term_link( $term );
					if ( is_wp_error( $url ) ) { continue; }
					$items = get_posts( array_merge( $query, array( 'tax_query' => array( array( 'taxonomy' => 'balt_staff_department', 'field' => 'term_id', 'terms' => $term->term_id, 'include_children' => false ) ) ) ) );
					if ( ! $items ) { continue; }
					$found = true;
					get_template_part( 'template-parts/components/media-category-section', null, array( 'type' => 'balt_staff', 'data' => array_merge( $data, array( 'slug' => 'staff-' . $term->term_id, 'plural' => $term->name ) ), 'posts' => $items, 'archive_url' => $url ) );
				}
				$items = get_posts( array_merge( $query, array( 'tax_query' => array( array( 'taxonomy' => 'balt_staff_department', 'operator' => 'NOT EXISTS' ) ) ) ) );
				if ( $items ) {
					$found = true;
					get_template_part( 'template-parts/components/media-category-section', null, array( 'type' => 'balt_staff', 'data' => array_merge( $data, array( 'slug' => 'staff-other', 'plural' => $terms ? __( 'Other Staff', 'baltimore' ) : __( 'Staff', 'baltimore' ) ) ), 'posts' => $items, 'archive_url' => false ) );
				}
				if ( ! $found ) : ?><p class="py-10"><?php esc_html_e( 'No staff members published yet.', 'baltimore' ); ?></p><?php endif; ?>
			<?php endif; ?>
		</div>
	</div>
</main>
