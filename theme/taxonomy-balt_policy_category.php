<?php
/** Policy category index (Figma 357:8327). */
get_header();
$term = get_queried_object();
$directory_url = balt_policy_directory_url( $term );
global $wp_query;
$entries = balt_policy_navigation( $term, $wp_query->posts );
wp_enqueue_script( 'balt-policy-filter', get_template_directory_uri() . '/assets/js/policy-filter.js', array(), md5_file( get_template_directory() . '/assets/js/policy-filter.js' ) ?: BALT_VERSION, true );
?>
<main id="main" class="balt-policy-page bg-white font-body text-foreground">
	<?php get_template_part( 'template-parts/layout/interior-hero', null, array( 'hero_title' => $term->name, 'eyebrow' => __( 'Archdiocese Policies', 'baltimore' ), 'image_id' => balt_policy_term_image( $term ) ) ); ?>
	<div class="balt-policy-index box-border mx-auto max-w-[1504px] px-[clamp(24px,3.275vw,56px)] py-10" data-policy-filter>
		<div class="balt-policy-index__header flex flex-wrap items-center justify-between gap-4">
			<?php if ( $directory_url ) : ?>
				<a class="balt-policy-back text-tertiary text-sm font-semibold leading-[21px] tracking-[1px] uppercase no-underline" href="<?php echo esc_url( $directory_url ); ?>"><?php esc_html_e( '← Policy Directory', 'baltimore' ); ?></a>
			<?php endif; ?>
			<?php get_template_part( 'template-parts/components/policy-filter', null, array( 'placeholder' => sprintf( __( 'Search %s...', 'baltimore' ), $term->name ) ) ); ?>
		</div>
		<div class="balt-policy-groups mt-5 grid grid-cols-1 gap-x-8 sm:mt-8 sm:grid-cols-2 desktop:grid-cols-3 desktop:gap-x-12">
			<?php foreach ( $entries as $entry ) : ?>
				<section class="balt-policy-group min-w-0 border-t border-[#e5e7eb] py-6" data-policy-group>
					<?php if ( $entry['term'] ) : ?>
						<h2 data-policy-folder-label class="m-0 flex items-start gap-3 font-body text-[15px] font-bold leading-snug text-primary"><span class="balt-policy-star text-secondary" aria-hidden="true">★</span><span class="min-w-0 wrap-anywhere"><?php echo esc_html( $entry['term']->name ); ?></span></h2>
						<ul class="m-0 list-none p-0">
							<?php foreach ( $entry['posts'] as $post ) : ?>
								<li class="mt-3 text-[15px] font-medium leading-snug" data-policy-item><a class="flex items-start gap-3 text-primary no-underline wrap-anywhere" href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>"><?php echo esc_html( get_the_title( $post->ID ) ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					<?php else : $post = $entry['posts'][0]; ?>
						<h2 class="m-0 font-body text-[15px] font-bold leading-snug"><a class="flex items-start gap-3 text-primary no-underline wrap-anywhere" data-policy-item href="<?php echo esc_url( get_permalink( $post->ID ) ); ?>"><span class="balt-policy-star text-secondary" aria-hidden="true">★</span><span><?php echo esc_html( get_the_title( $post->ID ) ); ?></span></a></h2>
					<?php endif; ?>
				</section>
			<?php endforeach; ?>
		</div>
		<p class="balt-policy-empty py-4 text-sm text-[#6b6b7b]" data-policy-empty<?php if ( $entries ) : ?> hidden<?php endif; ?>><?php esc_html_e( 'No matching policies found.', 'baltimore' ); ?></p>
	</div>
</main>
<?php get_footer(); ?>
