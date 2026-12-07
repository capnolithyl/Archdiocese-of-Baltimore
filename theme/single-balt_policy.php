<?php
/** Single policy document (Figma 357:5230). */
get_header();
while ( have_posts() ) :
	the_post();
	$id = get_the_ID();
	$assigned_term = balt_policy_term( $id );
	$term = $assigned_term ? balt_policy_root_term( $assigned_term ) : null;
	$name = $term ? $term->name : __( 'Policies', 'baltimore' );
	$term_url = $term ? get_term_link( $term ) : balt_policy_directory_url();
	if ( is_wp_error( $term_url ) ) { $term_url = balt_policy_directory_url( $term ); }
	$entries = $term ? balt_policy_navigation( $term, balt_policy_category_posts( $term->term_id ) ) : array();
	$resources = post_password_required() ? array() : balt_policy_resources( $id );
	wp_enqueue_script( 'balt-policy-filter', get_template_directory_uri() . '/assets/js/policy-filter.js', array(), md5_file( get_template_directory() . '/assets/js/policy-filter.js' ) ?: BALT_VERSION, true );
	?>
	<main id="main" class="balt-policy-page bg-white font-body text-foreground">
		<?php get_template_part( 'template-parts/layout/interior-hero', null, array( 'hero_title' => $name, 'eyebrow' => $term ? __( 'Archdiocese Policies', 'baltimore' ) . ' · ' . $name : __( 'Archdiocese Policies', 'baltimore' ), 'image_id' => balt_policy_term_image( $term ), 'heading_tag' => 'p' ) ); ?>
		<div class="balt-policy-detail <?php echo $resources ? 'balt-policy-detail--resources ' : ''; ?>grid min-h-[600px] grid-cols-1 desktop:grid-cols-[300px_minmax(0,1fr)]">
			<?php get_template_part( 'template-parts/components/policy-sidebar', null, array( 'entries' => $entries, 'current_id' => $id, 'term_url' => $term_url, 'name' => $name ) ); ?>
			<div class="balt-policy-detail__main <?php echo $resources ? 'policy-resources:grid-cols-[minmax(0,1fr)_300px]' : ''; ?> grid min-w-0 grid-cols-1 content-start p-[clamp(24px,2.34vw,40px)] <?php echo $resources ? 'gap-8 policy-resources:gap-12' : 'gap-12'; ?>">
				<article class="balt-policy-document min-w-0 wrap-anywhere">
					<?php the_title( '<h1 class="balt-policy-document__title m-0 mb-6 border-b border-[#e5e7eb] pb-4 font-heading text-[clamp(1.75rem,2.5vw,2.2rem)] font-extrabold leading-[1.5]">', '</h1>' ); ?>
					<div class="balt-policy-document__body text-[15px] leading-[25.5px]">
						<?php the_content(); wp_link_pages(); ?>
					</div>
				</article>
				<?php if ( $resources ) : ?>
					<aside class="balt-policy-resources min-w-0 wrap-anywhere border-t border-[#e5e7eb] pt-6 policy-resources:border-t-0 policy-resources:border-s policy-resources:ps-8 policy-resources:pt-0" aria-label="<?php esc_attr_e( 'Additional Resources', 'baltimore' ); ?>">
						<h2 class="m-0 mb-4 font-body text-[18px] font-bold leading-[27px]"><?php esc_html_e( 'Additional Resources', 'baltimore' ); ?></h2>
						<ul class="m-0 list-disc ps-4 text-sm leading-[19.25px] text-[#4a5565] [&>li+li]:mt-2">
							<?php foreach ( $resources as $link ) : ?>
								<li><a class="text-primary no-underline" href="<?php echo $link['url']; ?>"<?php if ( '_blank' === $link['target'] ) : ?> target="_blank" rel="noopener noreferrer"<?php endif; ?>><?php echo esc_html( $link['title'] ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</aside>
				<?php endif; ?>
			</div>
		</div>
	</main>
	<?php
endwhile;
get_footer();
