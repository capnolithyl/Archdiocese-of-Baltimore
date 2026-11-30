<?php
/** Single policy document (Figma 357:5230). */
get_header();
while ( have_posts() ) :
	the_post();
	$id = get_the_ID();
	$term = balt_policy_term( $id );
	$name = $term ? $term->name : __( 'Policies', 'baltimore' );
	$term_url = $term ? get_term_link( $term ) : balt_policy_directory_url();
	if ( is_wp_error( $term_url ) ) { $term_url = balt_policy_directory_url( $term ); }
	$groups = $term ? balt_policy_groups( balt_policy_category_posts( $term->term_id ) ) : array();
	$resources = post_password_required() ? array() : balt_policy_resources( $id );
	wp_enqueue_script( 'balt-policy-filter', get_template_directory_uri() . '/assets/js/policy-filter.js', array(), BALT_VERSION, true );
	?>
	<main id="main" class="balt-policy-page bg-white font-body text-foreground">
		<?php get_template_part( 'template-parts/layout/interior-hero', null, array( 'hero_title' => $name, 'eyebrow' => $term ? __( 'Archdiocese Policies', 'baltimore' ) . ' · ' . $name : __( 'Archdiocese Policies', 'baltimore' ), 'image_id' => balt_policy_term_image( $term ), 'heading_tag' => 'p' ) ); ?>
		<div class="balt-policy-detail <?php echo $resources ? 'balt-policy-detail--resources ' : ''; ?>grid min-h-[600px] grid-cols-1 desktop:grid-cols-[300px_minmax(0,1fr)]">
			<nav class="balt-policy-sidebar min-w-0 border-b border-[#e5e7eb] bg-[#f4f4f4] desktop:border-b-0 desktop:border-e" aria-label="<?php esc_attr_e( 'Policies in this category', 'baltimore' ); ?>" data-policy-filter>
				<div class="balt-policy-sidebar__header grid gap-4 px-5 pt-6 pb-5">
					<?php if ( $term_url ) : ?>
						<a class="balt-policy-back text-tertiary text-xs font-semibold leading-[18px] tracking-[1.5px] uppercase no-underline" href="<?php echo esc_url( $term_url ); ?>"><?php echo esc_html( $term ? sprintf( __( '← All %s Policies', 'baltimore' ), $name ) : __( '← Policy Directory', 'baltimore' ) ); ?></a>
					<?php endif; ?>
					<?php get_template_part( 'template-parts/components/policy-filter' ); ?>
				</div>
				<ul class="balt-policy-sidebar__list m-0 list-none p-0 pb-4 max-desktop:max-h-[280px] max-desktop:overflow-y-auto">
					<?php foreach ( $groups as $group ) : ?>
						<?php foreach ( array_merge( array( $group['parent'] ), $group['children'] ) as $item ) : ?>
							<li data-policy-item><a class="relative block px-7 py-3 text-[13px] font-bold leading-[17.875px] text-primary no-underline wrap-anywhere" href="<?php echo esc_url( get_permalink( $item ) ); ?>"<?php if ( (int) $item->ID === $id ) : ?> aria-current="page"<?php endif; ?>><?php echo esc_html( get_the_title( $item ) ); ?></a></li>
						<?php endforeach; ?>
					<?php endforeach; ?>
				</ul>
				<p class="balt-policy-empty px-5 py-4 text-sm text-[#6b6b7b]" data-policy-empty<?php if ( $groups ) : ?> hidden<?php endif; ?>><?php esc_html_e( 'No matching policies found.', 'baltimore' ); ?></p>
			</nav>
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
