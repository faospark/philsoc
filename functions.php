<?php

/**
 * PSM functions and definitions.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package psm
 */

/**
 * PSM theme set up
 */
require get_template_directory() . '/inc/philsoc-setup.php';

/**
 * PSM inline style set up
 */
require get_template_directory() . '/inc/template-styles.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Custom functions that act independently of the theme templates.
 */
require get_template_directory() . '/inc/extras.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
require get_template_directory() . '/inc/jetpack.php';

/**
 * Load Clean Up functions
 */
require get_template_directory() . '/inc/clean-upwp.php';

/**
 * Load Recent Posts Widget
 */
require get_template_directory() . '/inc/recentpost.php';

/**
 * Load Walker functions
 */
require get_template_directory() . '/inc/walker.php';

/**
 * Load Walker functions
 */
require get_template_directory() . '/inc/breadcrumb.php';

/**
 * Local client-side search (Lunr)
 */
require get_template_directory() . '/inc/search-index.php';

/**
 * Manual Recommended Box (meta box + [psm_recommended] shortcode)
 */
require get_template_directory() . '/inc/recommended-box.php';

/**
 * SVG icon shortcode ([ic]) — coexists with psm-core
 */
require get_template_directory() . '/inc/icon-shortcode.php';
