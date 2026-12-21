<?php

/**
 * Clean up WP classes things
 *
 * @link https://github.com/roots/soil
 *
 * @package psm
 */


/**
 * Better Line Breaks
 * In wordpress, the wpautop function automatically adds paragraph (<p>) and line break (<br>) tags to content based on double and single line breaks in the text. However, this can sometimes lead to unwanted formatting, especially when HTML tags are involved. The following function provides a more intelligent way to handle line breaks by only adding <br> tags where appropriate.
 * 
 * @link https://developer.wordpress.org/reference/functions/wpautop/
 *
 * @package psm
 */

function philsoc_smart_linebreaks($content) {
	// Normalize line endings
	$content = str_replace(["\r\n", "\r"], "\n", $content);

	// Split content into lines
	$lines = explode("\n", $content);
	$output = '';
	$in_raw_block = false;

	foreach ($lines as $line) {
		$trimmed = trim($line);

		// Skip line break insertion inside <style>, <script>, <pre>, and <code> blocks
		if (preg_match('/<(style|script|pre|code)\b/i', $trimmed)) {
			$in_raw_block = true;
		}
		if (preg_match('/<\/(style|script|pre|code)>/i', $trimmed)) {
			$in_raw_block = false;
			$output .= $line . "\n";
			continue;
		}

		if ($in_raw_block) {
			$output .= $line . "\n";
			continue;
		}

		// Skip adding <br> if line is empty, ends with a tag, ends with { or ;, or ends with ]
		if (
			$trimmed === '' ||
			preg_match('/<\/?[a-z][^>]*>$/i', $trimmed) ||
			preg_match('/[{\;]\s*$/', $trimmed) ||
			preg_match('/\]\s*$/', $trimmed)
		) {
			$output .= $line . "\n";
		} else {
			$output .= $line . "<br>\n";
		}
	}

	return $output;
}

// Disable wpautop
remove_filter('the_content', 'wpautop');
remove_filter('the_excerpt', 'wpautop');

// Apply smart line break filter
add_filter('the_content', 'philsoc_smart_linebreaks');
add_filter('the_excerpt', 'philsoc_smart_linebreaks');


add_filter('nav_menu_css_class', 'philsoc_remove_nav_classes', 10, 4);
add_filter('nav_menu_item_id', '__return_null');

/**
 * Blacklist WordPress menu class name
 * @link https://github.com/roots/soil
 * @package psm
 */
function philsoc_remove_nav_classes(array $classes, WP_Post $item): array {
	$disallowed_classes = [
		"menu-item-object-{$item->object}",
		"menu-item-object-{$item->type}",
		'menu-item-object-custom',
		"menu-item-type-{$item->type}",
		"menu-item-{$item->ID}",
		'menu-item',
		"current-{$item->object}-item",
		"current-{$item->type}-item",
		"current-{$item->object}-parent",
		"current-{$item->type}-parent",
		"current-{$item->object}-ancestor",
		"current-{$item->type}-ancestor",
		'page_item',
		'page_item_has_children',
		"page-item-{$item->object_id}",
		'current_page_item',
		'current_page_parent',
		'current_page_ancestor',
		'current-menu-item',
		'current-menu-parent',
		'current-menu-ancestor',
	];

	return array_values(array_diff($classes, $disallowed_classes));
}

add_filter('wp_nav_menu_objects', 'add_faitems');
function add_faitems($items) {
	$parents = wp_list_pluck($items, 'menu_item_parent');
	foreach ($items as $item) {
		in_array($item->ID, $parents, true) && $item->classes[] = 'mi-c fa-on';
	}

	return $items;
}

/**
 * This removes classes on posts
 */
add_filter('post_class', 'remove_post_classes', 10, 3);
function remove_post_classes($classes, $class, $post_id): array {
	if (is_archive() || is_home() || is_front_page()) {
		$classes = array_diff($classes, [
			//'hentry',
			'post-' . $post_id,
			'type-' . get_post_type($post_id),
			'status-' . get_post_status($post_id),
			'status-publish',
			'category',
			'category-cluster-symposia',
			'category-cluster-one',
			'category-cluster-two',
			'category-announcement',
			'type-post',
			'post',
			'has-post-thumbnail',
			'post_format-post-format-quote',
			'post_format-post-format-status',
			'post_format-post-format-link',
			'post_format-post-format-gallery',
			'post_format-post-format-aside',
			'post_format-post-format-audio',
			'post_format-post-format-chat',
			'post_format-post-format-video',
			'post_format-post-format-image',
		]);
	}
	return $classes;
}

/**
 * Fallback removal of the 32px WordPress admin bar bump when psm-core is not active.
 */
if ( ! function_exists( 'Pcore_remove_admin_login_header' ) ) {
	function philsoc_remove_admin_bar_bump(): void {
		remove_action( 'wp_head', '_admin_bar_bump_cb' );
	}
	add_action( 'get_header', 'philsoc_remove_admin_bar_bump' );
}

/**
 * Dequeue unused WordPress block editor stylesheets on the front end.
 */
add_action( 'wp_enqueue_scripts', 'philsoc_dequeue_block_assets', 100 );
function philsoc_dequeue_block_assets(): void {
	if ( is_admin() ) {
		return;
	}
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}