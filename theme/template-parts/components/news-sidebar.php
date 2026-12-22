<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
$active = is_category() ? get_queried_object_id() : 0;
$links = array( array( 'url' => balt_news_url(), 'label' => __( 'All News', 'baltimore' ), 'active' => ! $active ) );
foreach ( balt_news_categories() as $term ) {
	$url = get_term_link( $term );
	if ( ! is_wp_error( $url ) ) {
		$links[] = array( 'url' => $url, 'label' => $term->name, 'active' => $active === $term->term_id );
	}
}
get_template_part( 'template-parts/components/archive-sidebar', null, array( 'label' => __( 'News categories', 'baltimore' ), 'links' => $links ) );
