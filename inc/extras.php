<?php

/**
 * Custom functions that act independently of the theme templates.
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package psm
 */
/**
 * Echo body class when user is logged in
 */
function philsoc_body_class($class = '') {
	// Separates classes with a single space, collates classes for body element
	if (is_user_logged_in()) {
		echo '' . implode(' ', get_body_class($class)) . '';
	}
}
if (!function_exists('wp_body_open')) {
	function wp_body_open() {
		do_action('wp_body_open');
	}
}

/**
 * Add attributes on menu links based on theme location.
 * @link https://developer.wordpress.org/reference/hooks/nav_menu_link_attributes/
 */
add_filter('nav_menu_link_attributes', 'philsoc_menu_link_atts', 10, 3);
function philsoc_menu_link_atts($atts, $item, $args) {
	switch ($args->theme_location) {
		case 'social':
			$atts['class']    = 'fa-on cneoa p-rel';
			$atts['itemprop'] = 'sameAs';
			$atts['rel']      = 'noopener noreferrer';
			break;
		case 'footer':
			$atts['class'] = ' cnbl ';
			break;
		case 'primary':
			$atts['itemprop'] = 'url';
			$atts['class']    = 'cnbl bw ';
			break;
	}

	return $atts;
}

function philsoc_add_classes_on_li($classes, $item, $args) {
	if ($args->theme_location === 'primary') {
		$classes[] = 'is';
	}
	return $classes;
}
add_filter('nav_menu_css_class', 'philsoc_add_classes_on_li', 1, 999);

/**
 * Load editor style sheet
 * @link https://developer.wordpress.org/reference/functions/add_editor_style/
 */
add_action('after_setup_theme', 'philsoc_tar_editor_styles');
function philsoc_tar_editor_styles() {
	add_theme_support('editor-styles');
	add_editor_style('css/editor-style.css');
}

/**
 * Customize Excerpt
 * @link https://developer.wordpress.org/reference/functions/the_excerpt/
 */
add_filter('excerpt_length', 'philsoc_tar_custom_excerpt_length', 999);
function philsoc_tar_custom_excerpt_length($length) {
	return 20;
}

/**
 * Filter the "read more" excerpt string link to the post.
 *
 * @param string $more "Read more" excerpt string.
 *
 * @return string (Maybe) modified "read more" excerpt string.
 */
if (!is_admin()) {
	add_filter('excerpt_more', 'philsoc_excerpt_more');
}

function philsoc_excerpt_more($more) {
	return sprintf(
		'<a href="%1$s" class="read-more">%2$s</a>',
		esc_url(get_permalink(get_the_ID())),
		sprintf(__('Continue reading %s', 'philsoc'), '<span class="screen-reader-text">' . get_the_title(get_the_ID()) . '</span>')
	);
}


/**
 * Show Site Name on Header
 */
//function tar_nav_name(){
//    $site_title = get_bloginfo( 'name' );
//    echo "<a class=\"psuedo-nav-label skip-to\" href=\"#top\">".$site_title."</a>";
//}
function philsoc_copy_name() {
	$site_title    = get_bloginfo('description');
	$url           = home_url('/', 'https');
	$copy_sitedate = date('Y');
	echo "<a class='inline-me cnbl' href='" . esc_attr($url) . "' itemprop='url'> <span itemprop='name' class='no-gutters'>" . esc_html($site_title) . "</span></a> <span class='white-wash white-tash bold-me'>&copy;</span>" . esc_html("$copy_sitedate ");
}

/**
 * Add Post Type Support features (excerpts)
 */
add_action('init', 'philsoc_add_excerpts_to_postypes');
function philsoc_add_excerpts_to_postypes() {
	add_post_type_support('page', 'excerpt');
	add_post_type_support('post', 'excerpt');
}


function philsoc_lozad_images($content) {
	return preg_replace_callback(
		'/<img\b[^>]*>/i',
		function ($matches) {
			$img = $matches[0];
			$hasFetchHigh = (stripos($img, 'fetchpriority="high"') !== false) || (stripos($img, "fetchpriority='high'") !== false);

			if (stripos($img, 'itemprop=') === false) {
				$img = preg_replace('/<img\b/i', '<img itemprop="image"', $img, 1);
			}

			if (! $hasFetchHigh && stripos($img, 'loading=') === false) {
				$img = preg_replace('/<img\b/i', '<img loading="lazy"', $img, 1);
			}

			if (stripos($img, 'decoding=') === false) {
				$img = preg_replace('/<img\b/i', '<img decoding="async"', $img, 1);
			}

			return $img;
		},
		$content
	);
}

add_filter('the_content', 'philsoc_lozad_images', 10, 1);
add_filter('widget_text', 'philsoc_lozad_images', 10, 1);               // legacy/text widget
add_filter('widget_text_content', 'philsoc_lozad_images', 10, 1);       // newer text widget (WP ≥4.8)
add_filter('widget_custom_html_content', 'philsoc_lozad_images', 10, 1); // custom HTML widget
add_filter('widget_block_content', 'philsoc_lozad_images', 10, 1);       // block widget


// add_filter('get_image_tag', function ($html, $id, $alt, $title, $align) {
// 	// Add background-image style if thumbnail exists
// 	$thumb_url = '';
// 	if ($id && ($thumb = wp_get_attachment_image_src($id, 'mini-thumb'))) {
// 		$thumb_url = esc_url($thumb[0]);
// 	}
// 	if ($thumb_url) {
// 		// Add style attribute for background-image and object-fit:cover
// 		if (preg_match('/style="([^"]*)"/', $html, $matches)) {
// 			$style = $matches[1] . ';background-image:url(' . $thumb_url . ');object-fit:cover;';
// 			$html = preg_replace('/style="[^"]*"/', 'style="' . $style . '"', $html);
// 		} else {
// 			$html = preg_replace('/<img /', '<img style="background-image:url(' . $thumb_url . ');object-fit:cover;" ', $html, 1);
// 		}
// 	}
// 	return $html;
// }, 10, 5);


// Lazy load images in post content using lozad.js
// Adds itemprop="image", replaces src with data-src (unless fetchpriority="high"),
// and adds fade-in + lozad class to <img> tags in post content


// add_filter( 'wp_get_attachment_image_attributes', 'wpse_235266_image_attributes', 10, 3 );
// function wpse_235266_image_attributes( $attr, $attachment, $size ) {
// 	$attr['itemprop'] = 'image';
// 	return $attr;
// }

// add_filter( 'get_image_tag', 'wpse_235266_image_html' );
// function wpse_235266_image_html( $html ) {
// 	return str_replace( '<img ', '<img itemprop="image" ', $html );
// }

//
//add_filter( 'get_image_tag', 'wpse_datasource' );
//function wpse_datasource( $html ) {
//	return str_replace( 'src', 'data-src', $html );
//}
// add_filter('get_image_tag_class', 'philsoc_add_image_class');
// function philsoc_add_image_class($class): string {
// 	$class .= ' lozad animated fadeIn';
// 	return $class;
// }

// if (!philsoc_has_featured_posts()) {
// 	add_filter('post_thumbnail_html', 'modify_post_thumbnail_html');
// }

// function modify_post_thumbnail_html($html) {
// 	return str_replace('src', 'data-src', $html);
// }



add_filter('the_content', 'philsoc_add_olist_class');
function philsoc_add_olist_class($html) {
	return str_replace('<ol class="', '<ol class="list ', $html);
}


add_filter('the_content', 'philsoc_add_ulist_class');
function philsoc_add_ulist_class($html) {
	return str_replace('<ul class="', '<ul class="list ', $html);
}

add_filter('wp_list_categories', 'philsoc_widget_ulist_class');
function philsoc_widget_ulist_class($html) {
	return str_replace('<ul>', '<ul class="list">', $html);
}

////remove image source
add_action('wp_enqueue_scripts', 'philsoc_gut');
function philsoc_gut() {
	wp_dequeue_style('wp-blocks');
	wp_dequeue_style('wp-block-library');
	wp_dequeue_style('mediaelement');
	wp_dequeue_style('wp-mediaelement');
	wp_dequeue_style('global-style');
	wp_dequeue_style('classic-theme-styles');
}

// force to not minify autoptimize
//add_filter( 'autoptimize_filter_css_minify_excluded', 'philsoc_css_unminify', 10, 2 );
function philsoc_css_unminify($yesno, $url): bool {
	if (strpos($url, 'fonts-woff2.css') !== false) {
		return false;
	}

	return $yesno;
}

/**
 * This removes img-id class
 */
function philsoc_image_tag_class($class, $id, $align, $size): string {
	return 'align' . $align . ' size-' . $size;
}
add_filter('get_image_tag_class', 'philsoc_image_tag_class', 0, 4);

//cutomize querymonitor
// if ( class_exists('QM_Dispatcher_Html')){
// 	return;

// }


// Load snow on the end of the year (client-side date check so static exports stay accurate)
function philsoc_snow() {
	$snow_url = esc_url(get_template_directory_uri() . '/js/snow.min.js');
	?>
<script>
(function(){
	var d = new Date(), m = d.getMonth(), day = d.getDate();
	if (m >= 9 || (m === 0 && day === 1)) {
		var s = document.createElement('script');
		s.src = '<?php echo $snow_url; ?>';
		s.defer = true;
		document.body.appendChild(s);
	}
})();
</script>
<?php
}


// Remove author URL from bio
add_filter('wpex_post_author_bio_data', function ($data) {
	unset($data['posts_url']);
	return $data;
});

// Remove author URL from WordPress the_author_posts_link function
add_filter('the_author_posts_link', function ($link) {
	if (! is_admin()) {
		return get_the_author();
	}
	return $link;
});

/**
 * Disable author, tag and post-format archives.
 */
function philsoc_disable_unwanted_archives() {
	if (is_author() || is_tag() || is_tax('post_format')) {
		// Option A: Send a 404 and load your 404 template
		global $wp_query;
		$wp_query->set_404();
		status_header(404);
		nocache_headers();
		include get_query_template('404');
		exit;

		// —or—
		// Option B: Redirect back home (301)
		// wp_safe_redirect( home_url(), 301 );
		// exit;
	}
}
add_action('template_redirect', 'philsoc_disable_unwanted_archives', 1);


// Exclude post_format taxonomy from Yoast SEO sitemap
add_filter('wpseo_sitemap_exclude_taxonomy', function ($exclude, $taxonomy) {
	if ($taxonomy === 'post_format') {
		return true; // Exclude post_format taxonomy from sitemap
	}
	return $exclude;
}, 10, 2);

add_filter( 'wpseo_json_ld_output', '__return_false' );

