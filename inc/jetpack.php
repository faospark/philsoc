<?php

/**
 * Jetpack Compatibility File.
 *
 * @link https://jetpack.me/
 *
 * @package psm
 */

require 'featured-content.php';

/**
 * Add theme support for Infinite Scroll.
 * See: https://jetpack.me/support/infinite-scroll/
 */

function philsoc_jetpack_setup() {
//	add_theme_support( 'infinite-scroll', array(
//		'type'      => 'scroll',
//		'container' => 'tar__archive-list',
//		'render'    => 'philsoc_infinite_scroll_render',
//		'footer'    => 'content',
//	) );
	add_theme_support( 'featured-content', [
		'filter'     => 'philsoc_get_featured_posts',
		'max_posts'  => 6,
		'post_types' => [ 'post', 'page' ],
	] );
} // end function philsoc_jetpack_setup

add_action( 'after_setup_theme', 'philsoc_jetpack_setup' );


/**
 * Custom render function for Infinite Scroll.
 */
//function philsoc_infinite_scroll_render() {
//	while ( have_posts() ) {
//		the_post();
//		get_template_part( 'template-parts/content', 'archive' );
//	}
//} // end function philsoc_infinite_scroll_render
/**
 * Remove Related Post on footer
 */
//add_filter( 'jetpack_sharing_counts', '__return_false', 99 );
// add_filter( 'wp', 'jetpackme_remove_rp', 20 );
// function jetpackme_remove_rp() {
// 	if ( class_exists( 'Jetpack_RelatedPosts' ) ) {
// 		$jprp     = Jetpack_RelatedPosts::init();
// 		$callback = array( $jprp, 'filter_add_target_to_dom' );
// 		remove_filter( 'the_content', $callback, 40 );
// 	}
// }

//add_filter( 'jetpack_relatedposts_filter_post_css_classes', 'add_css_classes_on_related_posts', 10, 2 );
function add_css_classes_on_related_posts( $classes, $post_id ) {
	$categories = get_the_category( $post_id );
	foreach ( $categories as $category ) {
		$classes[] = 'category-' . $category->slug . ' lozad wow fadeIn';
	}

	return $classes;
}



/**
 * remove devicepx jetpack
 * @link https://wordpress.org/support/topic/plugin-jetpack-by-wordpresscom-unnecessary-java-script-call
 */
add_action( 'wp_enqueue_scripts', 'dequeue_devicepx', 99 );
function dequeue_devicepx() {
	wp_dequeue_script( 'devicepx' );
	wp_dequeue_script( 'Jetpack_Google_Translate_Widget->enqueue_scripts' );
	wp_dequeue_style( 'simple-payments' );
	wp_dequeue_style( 'jetpack-email-subscribe' );
	wp_dequeue_style( 'jetpack-widget-social-icons-styles' );
	wp_dequeue_style( 'jetpack_css' );
	wp_dequeue_script( 'milestone' );
	wp_dequeue_script( 'page-links-to' );
	if ( ! is_single() ) {
		//wp_deregister_script('tiled-gallery');
		wp_dequeue_script( 'tiled-gallery' );
		wp_dequeue_style( 'tiled-gallery' );
		//wp_deregister_script('tiled-gallery');
		wp_dequeue_script( 'jetpack-carousel' );
		wp_dequeue_style( 'jetpack-carousel' );
		wp_dequeue_style( 'jetpack-carousel-ie8fix' );
	}
}





