<?php

/**
 * Local (client-side) search: builds a static JSON index and loads Lunr in the browser.
 *
 * - Customizer: choose which post types are searchable (Search section).
 * - The index is rewritten whenever content changes; search itself runs in the browser.
 *
 * @package psm
 */

/**
 * Post types the visitor can search (from Customizer, default post + page).
 */
function philsoc_search_post_types() {
	$saved = (string) get_theme_mod('philsoc_search_post_types', 'post,page');
	$types = array_filter(array_map('trim', explode(',', $saved)));
	$types = array_values(array_intersect($types, array_keys(philsoc_search_available_types())));
	return $types ? $types : ['post', 'page'];
}

/**
 * Public post types that can be offered in the Customizer.
 */
function philsoc_search_available_types() {
	$out = [];
	foreach (get_post_types(['public' => true], 'objects') as $slug => $obj) {
		if ($slug === 'attachment') {
			continue;
		}
		$out[$slug] = $obj->labels->name;
	}
	return $out;
}

/**
 * Restrict native WordPress frontend search queries to configured post types
 * and exclude posts/pages redirected by the Page Links To plugin (_links_to meta).
 */
add_action('pre_get_posts', 'philsoc_restrict_search_to_posts_and_pages');
function philsoc_restrict_search_to_posts_and_pages($query) {
	if (!is_admin() && $query->is_main_query() && $query->is_search()) {
		$query->set('post_type', philsoc_search_post_types());

		$meta_query = (array) $query->get('meta_query');
		$meta_query[] = [
			'relation' => 'OR',
			[
				'key'     => '_links_to',
				'compare' => 'NOT EXISTS',
			],
			[
				'key'     => '_links_to',
				'value'   => '',
				'compare' => '=',
			],
		];
		$query->set('meta_query', $meta_query);
	}
}

function philsoc_sanitize_search_types($value) {
	if (is_array($value)) {
		$value = implode(',', $value);
	}
	$types = array_filter(array_map('sanitize_key', explode(',', (string) $value)));
	$types = array_intersect($types, array_keys(philsoc_search_available_types()));
	return implode(',', $types);
}

/* ---------------------------------------------------------------- Customizer */

add_action('customize_register', 'philsoc_search_customize_register');
function philsoc_search_customize_register($wp_customize) {

	/** Checkbox list that stores a comma separated value. */
	class Philsoc_Search_Types_Control extends WP_Customize_Control {
		public $type = 'philsoc_search_types';

		public function render_content() {
			$current = array_filter(explode(',', (string) $this->value()));
			if ($this->label) {
				echo '<span class="customize-control-title">' . esc_html($this->label) . '</span>';
			}
			if ($this->description) {
				echo '<span class="description customize-control-description">' . esc_html($this->description) . '</span>';
			}
			foreach (philsoc_search_available_types() as $slug => $label) {
				printf(
					'<label style="display:block;margin:4px 0"><input type="checkbox" value="%1$s" %2$s> %3$s</label>',
					esc_attr($slug),
					checked(in_array($slug, $current, true), true, false),
					esc_html($label)
				);
			}
			echo '<input type="hidden" ' . $this->get_link() . ' value="' . esc_attr($this->value()) . '">';
			?>
			<script>
				(function($) {
					var wrap = $('#customize-control-<?php echo esc_js($this->id); ?>');
					wrap.on('change', 'input[type=checkbox]', function() {
						var vals = wrap.find('input[type=checkbox]:checked').map(function() { return this.value; }).get();
						wrap.find('input[type=hidden]').val(vals.join(',')).trigger('change');
					});
				})(jQuery);
			</script>
			<?php
		}
	}

	$wp_customize->add_section('philsoc_search_section', [
		'title'    => __('Site Search', 'philsoc'),
		'priority' => 60,
		'panel'    => 'philsoc_design_settings',
	]);

	$wp_customize->add_setting('philsoc_search_post_types', [
		'default'           => 'post,page',
		'type'              => 'theme_mod',
		'capability'        => 'edit_theme_options',
		'sanitize_callback' => 'philsoc_sanitize_search_types',
	]);

	$wp_customize->add_control(new Philsoc_Search_Types_Control($wp_customize, 'philsoc_search_post_types', [
		'label'       => __('Searchable content', 'philsoc'),
		'description' => __('Choose which content types appear in search results. The index updates automatically.', 'philsoc'),
		'section'     => 'philsoc_search_section',
	]));
}

/* --------------------------------------------------------------- Index build */

function philsoc_search_paths() {
	$u = wp_upload_dir();
	return [
		'dir'  => trailingslashit($u['basedir']) . 'psm-search',
		'file' => trailingslashit($u['basedir']) . 'psm-search/index.json',
		'url'  => trailingslashit($u['baseurl']) . 'psm-search/index.json',
	];
}

function philsoc_search_build_index() {
	$paths = philsoc_search_paths();
	if (!wp_mkdir_p($paths['dir'])) {
		return false;
	}

	$types = philsoc_search_post_types();
	$docs  = [];
	$page  = 1;
	do {
		$ids = get_posts([
			'post_type'              => $types,
			'post_status'            => 'publish',
			'has_password'           => false,
			'posts_per_page'         => 200,
			'paged'                  => $page,
			'fields'                 => 'ids',
			'orderby'                => 'ID',
			'order'                  => 'ASC',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
			'suppress_filters'       => true,
		]);
		$home_host = wp_parse_url(home_url(), PHP_URL_HOST);
		foreach ($ids as $id) {
			if (trim((string) get_post_meta($id, '_links_to', true)) !== '') {
				continue;
			}
			$post = get_post($id);
			$url  = get_permalink($id);
			if (empty($url)) {
				continue;
			}
			$url_host = wp_parse_url($url, PHP_URL_HOST);
			if ($url_host && $home_host && strcasecmp($url_host, $home_host) === 0) {
				$url = wp_make_link_relative($url);
			}
			$text = wp_strip_all_tags(strip_shortcodes($post->post_content), true);
			$text = trim(preg_replace('/\s+/', ' ', html_entity_decode($text, ENT_QUOTES, 'UTF-8')));
			$docs[] = [
				'id'    => (string) $id,
				'title' => html_entity_decode(get_the_title($id), ENT_QUOTES, 'UTF-8'),
				'url'   => $url,
				'type'  => $post->post_type,
				'date'  => get_the_date('M j, Y', $id),
				'body'  => mb_substr($text, 0, 1500),
			];
		}
		$page++;
	} while (count($ids) === 200);

	$tmp = $paths['file'] . '.tmp';
	if (false === file_put_contents($tmp, wp_json_encode($docs), LOCK_EX)) {
		return false;
	}
	if (!rename($tmp, $paths['file'])) {
		@unlink($tmp);
		return false;
	}
	update_option('philsoc_search_version', (string) time(), false);
	return true;
}

/** Queue one rebuild per request, whatever number of hooks fire. */
function philsoc_search_queue_rebuild() {
	static $queued = false;
	if ($queued) {
		return;
	}
	$queued = true;
	add_action('shutdown', 'philsoc_search_build_index');
}

function philsoc_search_maybe_rebuild_post($post_id, $post = null) {
	if (wp_is_post_revision($post_id) || wp_is_post_autosave($post_id)) {
		return;
	}
	$type = $post ? $post->post_type : get_post_type($post_id);
	if ($type && in_array($type, philsoc_search_post_types(), true)) {
		philsoc_search_queue_rebuild();
	}
}
add_action('save_post', 'philsoc_search_maybe_rebuild_post', 10, 2);
add_action('deleted_post', 'philsoc_search_maybe_rebuild_post', 10, 1);
add_action('trashed_post', 'philsoc_search_maybe_rebuild_post', 10, 1);
add_action('untrashed_post', 'philsoc_search_maybe_rebuild_post', 10, 1);
add_action('customize_save_after', 'philsoc_search_queue_rebuild');
add_action('after_switch_theme', 'philsoc_search_queue_rebuild');

/* ------------------------------------------------------------------ Front end */

add_action('wp_enqueue_scripts', 'philsoc_search_enqueue');
function philsoc_search_enqueue() {
	$paths = philsoc_search_paths();
	if (!file_exists($paths['file'])) {
		if (is_admin()) {
			philsoc_search_build_index();
		} else {
			return;
		}
	}
	$dir = get_template_directory();
	$uri = get_template_directory_uri();
	wp_enqueue_style('philsoc-search', $uri . '/css/psm-search.css', [], (string) filemtime($dir . '/css/psm-search.css'));
	wp_enqueue_script('lunr', $uri . '/js/lunr.min.js', [], '2.3.9', true);
	wp_enqueue_script('philsoc-search', $uri . '/js/psm-search.js', ['lunr'], (string) filemtime($dir . '/js/psm-search.js'), true);
	wp_localize_script('philsoc-search', 'psmSearch', [
		'indexUrl' => wp_make_link_relative($paths['url']),
		'version'  => (string) get_option('philsoc_search_version', '1'),
		'query'    => is_search() ? get_search_query(false) : '',
	]);
}
