<?php
if (! function_exists('philsoc_setup')) :
	/**
	 * Sets up theme defaults and registers support for various WordPress features.
	 * Note that this function is hooked into the after_setup_theme hook, which
	 * runs before the init hook. The init hook is too late for some features, such
	 * as indicating support for post thumbnails.
	 */
	function philsoc_setup() {
		// translation function
		load_theme_textdomain('philsoc', get_template_directory() . '/languages');
		// Add default posts and comments RSS feed links to head.
		add_theme_support('automatic-feed-links');
		// add support for title tags
		add_theme_support('title-tag');
		// add support for responsive embeds
		add_theme_support('responsive-embeds');
		/* Enable support for Post Thumbnails on posts and pages.
		 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
		 */
		add_theme_support('post-thumbnails');
		// This theme uses wp_nav_menu() in one location.
		register_nav_menus([
			'primary' => esc_html__('Primary Menu', 'philsoc'),
			'social'  => esc_html__('Secondary Menu', 'philsoc'),
			'footer'  => esc_html__('Footer Menu', 'philsoc'),
		]);
		// Add custom image sizes
		add_image_size( 'mini-thumb', 20, 9999, false ); // width: 20px, height: unlimited, soft crop

		/*
		 * Switch default core markup for search form, comment form, and comments
		 * to output valid HTML5.
		 */
		add_theme_support('html5', [
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script'
		]);

		/*
		 * Enable support for Post Formats.
		 * See  https://developer.wordpress.org/themes/functionality/post-formats/
		 */
		add_theme_support('post-formats', [
			'image',
			//'gallery',
			'quote',
			'status',
			'link',
		]);
	}
endif; // philsoc_setup
add_action('after_setup_theme', 'philsoc_setup');
/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 * Priority 0 to make it available to lower priority callbacks.
 * @global int $content_width
 */

function philsoc_content_width() {
    global $content_width;
    $content_width = apply_filters('philsoc_content_width', 800);
}

add_action('after_setup_theme', 'philsoc_content_width', 0);
/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */

function philsoc_widgets_init() {
	//blog sidebar
	register_sidebar([
		'name'          => __('Blog Sidebar', 'philsoc'),
		'id'            => 'tar-blog-sidebar',
		'description'   => 'Displays on archive and index pages',
		'before_widget' => '<div id="%1$s" class="widget mb-3 p-rel tar-widget fa-on %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<div class="tar-widget-title__contain"><div class="widget-title tar-widget-title cwhite p-rel inline-block-me inline-radius-more font-1">',
		'after_title'   => '</div></div>',
	]);
	//pages sidebar
	register_sidebar([
		'name'          => __('Pages Sidebar', 'philsoc'),
		'id'            => 'tar-site-sidebar',
		'description'   => 'Displays on side of pages',
		'before_widget' => '<div id="%1$s" class="widget mb-3 p-rel tar-widget fa-on %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<div class="tar-widget-title__contain"><div class="widget-title tar-widget-title cwhite p-rel inline-block-me inline-radius-more font-1">',
		'after_title'   => '</div></div>',
	]);
	//footer sidebar
	// tarfw - footer widget | fwt- footer widget title | tfwt- tar footer widget title  |
	register_sidebar([
		'name'          => __('Footer Sidebar', 'philsoc'),
		'id'            => 'tar-footer-sidebar',
		'description'   => 'Displays on all types of pages. limit widgets to 3',
		'before_widget' => '<div id="%1$s" class="tarfw  p-rel tar-widget fa-on %2$s">',
		'after_widget'  => '</div>',
		'before_title'  => '<div class="fwt tar-widget-title font-1_5 inline-block-me full-me">',
		'after_title'   => '</div><hr class="vhr mars-o mb-2" >',
	]);
}

add_action('widgets_init', 'philsoc_widgets_init');
/**
 * Enqueue scripts
 */
function philsoc_scripts() {
	//wp_enqueue_style('tar-style', get_stylesheet_uri());

	if (is_page_template('page-templates/t-prime.php')) {
		wp_enqueue_style('tar-psstyle-prime', get_template_directory_uri() . '/css/tar-ps-prime.css');
	} elseif (is_page_template('page-templates/t-slider.php')) {
		wp_enqueue_style('tar-psstyle-slider', get_template_directory_uri() . '/css/tar-ps-withslider.css');
	} elseif (is_page_template('page-templates/t-blank-canvas.php')) {
		wp_enqueue_style('tar-psstyle-blankcanvas', get_template_directory_uri() . '/css/tar-ps-blankcanvas.css');
		remove_filter('the_content', 'wpautop');
	} elseif (is_archive() || is_home()) {
		wp_enqueue_style('tar-psstyle-archive', get_template_directory_uri() . '/css/tar-ps-archive.css');
	} else {
		wp_enqueue_style('tar-psstyle', get_template_directory_uri() . '/css/tar-ps.css');
	}


	
	$tar_js_path = get_template_directory() . '/js/tar-es.min.js';
	$tar_js_ver  = file_exists($tar_js_path) ? (string) filemtime($tar_js_path) : '20261219';
	wp_enqueue_script('tar-es-min', get_template_directory_uri() . '/js/tar-es.min.js', [], $tar_js_ver, true);

	if (is_singular()) {
		$lb_css = get_template_directory() . '/css/lightbox.css';
		$lb_js  = get_template_directory() . '/js/lightbox.js';
		if (file_exists($lb_css)) {
			wp_enqueue_style('philsoc-lightbox', get_template_directory_uri() . '/css/lightbox.css', [], (string) filemtime($lb_css));
		}
		if (file_exists($lb_js)) {
			wp_enqueue_script('philsoc-lightbox', get_template_directory_uri() . '/js/lightbox.js', [], (string) filemtime($lb_js), true);
		}
	}

	if (!is_admin()) {
		$cc_css = get_template_directory() . '/css/cookie-consent.css';
		$cc_js  = get_template_directory() . '/js/cookie-consent.js';
		if (file_exists($cc_css)) {
			wp_enqueue_style('philsoc-cookie-consent', get_template_directory_uri() . '/css/cookie-consent.css', [], (string) filemtime($cc_css));
		}
		if (file_exists($cc_js)) {
			wp_enqueue_script('philsoc-cookie-consent', get_template_directory_uri() . '/js/cookie-consent.js', [], (string) filemtime($cc_js), true);
		}
	}

	//comments support
	if (is_single() || is_user_logged_in() || comments_open()) {
		wp_enqueue_script('comment-reply');
	}
	if (! comments_open()) {
		wp_dequeue_script('comment-reply');
	}
	// remove this script
	wp_dequeue_script('page-links-to');

	//}
	if (! is_admin()) {
		wp_dequeue_script('jquery-migrate');
		if (! is_user_logged_in()) {
			wp_dequeue_script('jquery');
			wp_deregister_script('jquery');
		}
		//wp_enqueue_script( 'admin-bar', [ 'jquery-migrate' ], true );

	}

}
add_action('wp_enqueue_scripts', 'philsoc_scripts');

/**
 * Menus
 */
function philsoc_primary_menu() {
	if (has_nav_menu('primary')) {
		wp_nav_menu(
			[
				// tar-sc(social)-m(menu)-c(container)-i(items)
				'menu'           => 'forprimary',
				'items_wrap' => '<menu id="%1$s" class="%2$s">%3$s</menu>',
				'menu_class'     => 'menu prime fa-on flex-me justify-content-end p-rel nav-menu',
				'menu_id'        => 'primary-menu',
				'container_id'   => 'site-nav-c',
				'depth'          => 2,
				'walker' => new Philsco_Walker_Nav_Menu(),
				'theme_location' => 'primary'
			]
		);
	}
}

function philsoc_social_menu() {
	if (has_nav_menu('social')) {
		wp_nav_menu(
			[
				// tar-sc(social)-m(menu)-c(container)-i(items)
				'menu'            => 'forsocial',
				'container'       => 'div',
				'container_class' => 'tar-scmc align-self-end cwhite col-lg-6 col-g-fix',
				'container_id'    => 'tar-scmc',
				'menu_class'      => 'tar-scm pads-o mars-o cnbl flex-me flex-me justify-content-center justify-content-lg-end ',
				'menu_id'         => 'tar-scm-i',
				'link_before'     => '<span class="screen-reader-text">',
				'link_after'      => '</span>',
				'fallback_cb'     => '',
				'depth'           => 1,
				'walker' => new Philsco_Walker_Nav_Menu(),
				'theme_location'  => 'social'
			]
		);
	}
}

function philsoc_footer_menu() {
	if (has_nav_menu('footer')) {
		wp_nav_menu(
			[
				// tar-ft(footer)-m(menu)-c(container)-i(items)
				'menu'            => 'forfooter',
				'container'       => '',
				//'container_class' => 'tar-ftmc inline-block-me flex-me col-lg-5 col-xl-4 col-g-fix',
				//'container_id'    => 'tar-ftmc',
				'menu_class'      => 'tar-ftm flex-me col-lg-3 justify-content-center justify-content-lg-start pads-o mars-o ',
				'menu_id'         => 'tar-ftmi',
				'fallback_cb'     => '',
				'depth'           => 1,
				'theme_location'  => 'footer'
			]
		);
	}
}

add_action('init', function () {
	register_taxonomy_for_object_type('post_tag', 'page'); // allow tagging pages as featured
}, 30);

/**
 * Featured content: posts/pages carrying the featured tag (default "piled").
 * The tag word can be changed in Customizer > Site Settings > Featured Content.
 */
function philsoc_featured_tag() {
	// Fall back to the tag previously saved by the old Featured Content setting, then "piled".
	$old     = (array) get_option('featured-content');
	$default = !empty($old['tag-name']) ? $old['tag-name'] : 'piled';
	return trim(sanitize_text_field(get_theme_mod('philsoc_featured_tag', $default)));
}

function philsoc_get_featured_posts($posts = []) {
	$tag  = philsoc_featured_tag();
	$term = $tag !== '' ? get_term_by('name', $tag, 'post_tag') : false;
	if (!$term) {
		return [];
	}
	$query = new WP_Query([
		'post_type'           => ['post', 'page'],
		'post_status'         => 'publish',
		'posts_per_page'      => 6,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'meta_key'            => '_thumbnail_id', // only posts that have a featured image
		'tax_query'           => [[
			'taxonomy' => 'post_tag',
			'field'    => 'term_id',
			'terms'    => [(int) $term->term_id],
		]],
	]);
	return $query->posts;
}
add_filter('philsoc_get_featured_posts', 'philsoc_get_featured_posts');

// Hide the featured tag from the public site (tag lists, post details, tag clouds).
function philsoc_hide_featured_tag($terms) {
	if (is_admin() || !is_array($terms)) {
		return $terms;
	}
	$tag = philsoc_featured_tag();
	foreach ($terms as $key => $term) {
		if (is_object($term) && isset($term->taxonomy, $term->name) && $term->taxonomy === 'post_tag' && $term->name === $tag) {
			unset($terms[$key]);
		}
	}
	return array_values($terms);
}
add_filter('get_terms', 'philsoc_hide_featured_tag');
add_filter('get_the_terms', 'philsoc_hide_featured_tag');

/**
 * Apply Filters for Jetpack Slider
 */
function philsoc_has_featured_posts() {
	return apply_filters('philsoc_get_featured_posts', []);
}

/**
 * Display a warning message for posts older than one year.
 *
 * Calculates the age of the current post by comparing the current Unix timestamp
 * with the post publish time returned by get_the_time('U'), converting the
 * difference to years. If the computed age is greater than 1 year, an HTML
 * notice is echoed to inform readers that the post may contain outdated
 * information and is maintained for archival purposes.
 *
 * Implementation notes:
 * - Outputs HTML directly using echo; intended to be used in theme templates.
 * - Relies on get_the_time('U'), so it should be called inside the Loop or
 *   when the global post context is set.
 * - The year calculation divides by (60 * 60 * 24 * 365) and does not account
 *   for leap years or more precise calendaring.
 *
 * Example:
 *   display_old_post_warning();
 *
 * @return void Outputs warning HTML when the post is older than one year.
 */
// Function to display warning message 
function display_old_post_warning() {
	$post_age = (time() - get_the_time('U')) / (60 * 60 * 24 * 365);
	if ($post_age > 1) {
		echo '<div class="bpink3 pads-b cwhite mb-1" style="font-size:small;"> <strong>Note:</strong> This post is over a year old and may contain information that is no longer relevant. Please check the news links for more up to date information as this post is kept for archival purposes only. </div>';
	}
}

// Enqueue slider script when there are featured posts and on slider/prime templates.
function philsoc_maybe_enqueue_slider() {
	if (!is_page_template('page-templates/t-prime.php') && !is_page_template('page-templates/t-slider.php')) {
		return;
	}
	$slider = philsoc_has_featured_posts();
	if (empty($slider)) {
		return;
	}
	wp_enqueue_script('tar-g-slide', get_template_directory_uri() . '/js/glider.min.js', array(), '20191016', true);
	wp_add_inline_script('tar-g-slide', 'new Glider(document.querySelector(\'.glider\'), { slidesToShow: 1, draggable: false, arrows: { prev: \'.glider-prev\', next: \'.glider-next\' } });');
}
add_action('wp_enqueue_scripts', 'philsoc_maybe_enqueue_slider');

/**
 * Expose the original uploaded image URL on featured and content images
 * so the lightbox can load the unresized file without -WxH or -scaled suffixes.
 */
function philsoc_get_original_url($attachment_id) {
	$attachment_id = absint($attachment_id);
	if (!$attachment_id) {
		return '';
	}
	$url = function_exists('wp_get_original_image_url') ? wp_get_original_image_url($attachment_id) : '';
	if (!$url) {
		$url = wp_get_attachment_image_url($attachment_id, 'full');
	}
	if (!$url) {
		return '';
	}
	return function_exists('wp_make_link_relative') ? wp_make_link_relative($url) : $url;
}

function philsoc_add_full_src_attr($attr, $attachment) {
	if (is_admin() || !empty($attr['data-full-src']) || !is_object($attachment) || empty($attachment->ID)) {
		return $attr;
	}
	$url = philsoc_get_original_url($attachment->ID);
	if ($url) {
		$attr['data-full-src'] = esc_url($url);
	}
	return $attr;
}
add_filter('wp_get_attachment_image_attributes', 'philsoc_add_full_src_attr', 10, 2);

function philsoc_add_full_src_to_content_img($filtered_image, $context, $attachment_id) {
	if (is_admin() || strpos($filtered_image, 'data-full-src=') !== false) {
		return $filtered_image;
	}
	$url = philsoc_get_original_url($attachment_id);
	if (!$url) {
		return $filtered_image;
	}
	return preg_replace('/<img\b/i', '<img data-full-src="' . esc_url($url) . '"', $filtered_image, 1);
}
add_filter('wp_content_img_tag', 'philsoc_add_full_src_to_content_img', 10, 3);

