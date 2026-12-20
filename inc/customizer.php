<?php

/**
 * psm Theme Customizer.
 *
 * @package psm
 */
/**
 * Add postMessage support for site title and description for the Theme Customizer.
 *
 * @param WP_Customize_Manager $wp_customize Theme Customizer object.
 */
function philsoc_customize_register($wp_customize) {
	$wp_customize->get_section('title_tagline')->title = __('Organization Identity','philsoc');
	// Site short hand name
	$wp_customize->get_setting('blogname')->transport   = 'postMessage';
	$wp_customize->get_control('blogname')->label       = __('Site Shortname','philsoc');
	$wp_customize->get_control('blogname')->description = __('Please provide a short concise name preferably an acronym','philsoc');
	// Site Full Name
	$wp_customize->get_setting('blogdescription')->transport   = 'postMessage';
	$wp_customize->get_control('blogdescription')->label       = __('Site Full Name','philsoc');
	$wp_customize->get_control('blogdescription')->description = __('The Full Name of the given shortname','philsoc');
	$wp_customize->get_section('static_front_page')->title     = __('Homepage Preferences','philsoc');
	$wp_customize->get_section('static_front_page')->priority  = 20;
	$wp_customize->get_section('static_front_page')->panel     = 'philsoc_design_settings';
	$wp_customize->get_section('custom_css')->panel            = 'philsoc_color_settings';
	$wp_customize->get_section('title_tagline')->panel         = 'philsoc_design_settings';
	$wp_customize->get_control('show_on_front')->label         = __('Choose Type of Homepage','philsoc');
	$wp_customize->get_control('show_on_front')->description   = __('This Site Prefers Static','philsoc');
	$wp_customize->get_control('page_on_front')->label         = __('Select Homepage','philsoc');
	$wp_customize->get_control('page_for_posts')->label        = __('News Page','philsoc');
	$wp_customize->get_control('page_for_posts')->description  = __('This will display recent posts','philsoc');


	// Remove core sections this theme does not use
	$wp_customize->remove_section('colors');
	$wp_customize->remove_section('background_image');
	$wp_customize->remove_section('header_image');

	// Custom Section

	// Live preview for title/description is handled in js/customizer.js (postMessage).



	//beggin setting and control for countdown by timer
	$wp_customize->add_setting(
		'countdown_display',
		[
			'default'   => 'hide-me',
			'transport' => 'refresh',
			'type'      => 'theme_mod', //Is this an 'option' or a 'theme_mod'?
			'sanitize_callback' => 'philsoc_sanitize_countdown_display'
		]
	);

	$wp_customize->add_control(new WP_Customize_Control(
		$wp_customize, //Pass the $wp_customize object (required)
		'countdown_display_con', //Set a unique ID for the control
		[
			'settings'    => 'countdown_display',
			'label'       => __('Countdown Visibility','philsoc'),
			'description' => __('Show or hide the event countdown on the homepage.','philsoc'),
			'section'     => 'philsoc_datetime_section',
			'priority'    => 5, // Optional. Order priority to load the control. Default: 10
			'type'        => 'select',
			'placeholder' => 'Please Select',
			'choices'     => [ // Optional.
				'hide-me'  => __('Hide Countdown','philsoc'),
				'block-me' => __('Show Countdown','philsoc'),
			]
		]
	));

	$wp_customize->add_setting(
		'countdown_date',
		[
			'default'           => '',
			'transport'         => 'refresh',
			'type'              => 'theme_mod', // theme_mod or option
			'sanitize_callback' => 'philsoc_sanitize_date'
		]
	);
	$wp_customize->add_control(
		'philsoc_date_control', // Set a unique ID for the control
		[
			'label'    => __('Countdown Date','philsoc'),
			'settings' => 'countdown_date',
			'priority' => 10,
			'type'     => 'date',
			'section'  => 'philsoc_datetime_section',
			'active_callback' => 'philsoc_countdown_is_visible',
		]
	);
	$wp_customize->add_setting(
		'countdown_time',
		[
			//  'default' => '#1565C0',
			'default' => '16:30:00',
			'transport'         => 'refresh',
			'type'              => 'theme_mod', // theme_mod or option
			'sanitize_callback' => 'philsoc_sanitize_time'

		]
	);
	$wp_customize->add_control(
		'philsoc_time_control', // Set a unique ID for the control
		[
			'label'    => __('Countdown Time','philsoc'),
			'settings' => 'countdown_time',
			'priority' => 20,
			'type'     => 'time',
			'section'  => 'philsoc_datetime_section',
			'active_callback' => 'philsoc_countdown_is_visible',
		]
	);
	$wp_customize->add_setting(
		'countdown_timer_text',
		[
			'default' => 'Countdown to Cluster Symposium',
			'transport'         => 'refresh',
			'type'              => 'theme_mod', // theme_mod or option
			'sanitize_callback' => 'philsoc_sanitize_text'

		]
	);
	$wp_customize->add_control('countdown_timer_text_box', [
		'label'       => __('Event Name to Display','philsoc'),
		'description' => __('The event name shown next to the countdown.','philsoc'),
		'settings' => 'countdown_timer_text',
		'priority' => 30,
		'active_callback' => 'philsoc_countdown_is_visible',
		'type'        => 'textarea',
		'section'     => 'philsoc_datetime_section',
	]);
	$wp_customize->add_setting(
		'countdown_timer_posttext',
		[
			'default' => 'Countdown to Cluster Symposium',
			'transport'         => 'refresh',
			'type'              => 'theme_mod', // theme_mod or option
			'sanitize_callback' => 'philsoc_sanitize_text'

		]
	);
	$wp_customize->add_control('countdown_timer_posttext_box', [
		'label'       => __('Post Event Text','philsoc'),
		'description' => __('Text to display once the event is over.','philsoc'),
		'settings' => 'countdown_timer_posttext',
		'priority' => 40,
		'active_callback' => 'philsoc_countdown_is_visible',
		'type'        => 'textarea',
		'section'     => 'philsoc_datetime_section',
	]);
	//end countdown timer

	//Create Custom Sections
	$wp_customize->add_section(
		'philsoc_datetime_section',
		[
			'title'       => __('Count Down Timer','philsoc'),
			'priority'    => 160,
			'description' => __('This to Activate Countdown timer','philsoc'),
			'panel' => 'philsoc_design_settings'
		]
	);
	// Register the main Site Settings panel for all theme options
	$wp_customize->add_panel('philsoc_design_settings', [
		'priority'       => 20,
		'theme_supports' => '',
		'title'          => __('Site Settings','philsoc'),
		'description'    => __('Controls the basic design settings for the theme.','philsoc'),
	]);
	// Section: Additional CSS (for custom user styles)
	$wp_customize->add_section('philsoc_custom_css', [
		'title'       => __('Additional CSS','philsoc'),
		'description' => __('Customizations are best handled with CSS code. Add your custom CSS here.','philsoc'),
		'panel'       => 'philsoc_design_settings',
		'priority'    => 210,
	]);
	// Setting: Store custom CSS entered by the user
	$wp_customize->add_setting('philsoc_custom_theme_css', [
		'type'              => 'theme_mod',
		'transport'         => 'postMessage',
		'sanitize_callback' => 'philsoc_sanitize_css'
	]);
	$wp_customize->add_control('philsoc_custom_theme_css', [
		'label'       => __('Additional CSS','philsoc'),
		'description' => __('Add custom CSS for your site.','philsoc'),
		'type'        => 'textarea',
		'section'     => 'philsoc_custom_css',
	]);

	// Section: Footer Social Links (for social icon URLs)
	$wp_customize->add_section('philsoc_social_links_section', [
		'title'       => __('Footer Social Links','philsoc'),
		'description' => __('Set the URLs for your footer social icons.','philsoc'),
		'panel'       => 'philsoc_design_settings', // Or another panel if you prefer
		'priority'    => 50,
	]);

	$social_networks = [
		'facebook'        => esc_html__('Facebook', 'philsoc'),
		'facebook_group'  => esc_html__('Facebook Group', 'philsoc'),
		'threads'         => esc_html__('Threads', 'philsoc'),
		'bluesky'         => esc_html__('Bluesky', 'philsoc'),
		'linkedin'        => esc_html__('LinkedIn', 'philsoc'),
		'youtube'         => esc_html__('YouTube', 'philsoc'),
		'google'          => esc_html__('Google', 'philsoc'),
	];

	foreach ( $social_networks as $key => $label ) {
		$setting_id = "philsoc_social_{$key}";

		$wp_customize->add_setting( $setting_id, [
			'default'           => '',
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'sanitize_callback' => 'esc_url_raw',
		] );

		$wp_customize->add_control( $setting_id, [
			'label'   => sprintf( esc_html__( '%s URL', 'philsoc' ), $label ),
			'section' => 'philsoc_social_links_section',
			'type'    => 'url',
		] );
	}

	// Section: Featured Content (which tag marks a post/page as featured on the homepage)
	$wp_customize->add_section('featured_content', [
		'title'       => __('Featured Content','philsoc'),
		'description' => __('Posts and pages with this tag appear in the homepage slider (up to 6, featured image required). The tag is hidden from the public site.','philsoc'),
		'panel'       => 'philsoc_design_settings',
		'priority'    => 130,
	]);
	$wp_customize->add_setting('philsoc_featured_tag', [
		'default'           => philsoc_featured_tag(),
		'type'              => 'theme_mod',
		'capability'        => 'edit_theme_options',
		'transport'         => 'refresh',
		'sanitize_callback' => 'philsoc_sanitize_text',
	]);
	$wp_customize->add_control('philsoc_featured_tag', [
		'label'       => __('Tag name','philsoc'),
		'description' => __('Tag a post or page with this word to feature it.','philsoc'),
		'section'     => 'featured_content',
		'type'        => 'text',
	]);

	// Section: Additional Options (for plugin overrides)
	$wp_customize->add_section('philsoc_additional_options_section', [
		'title'       => __('Additional Options','philsoc'),
		'description' => __('Settings for plugin overrides and other options.','philsoc'),
		'panel'       => 'philsoc_design_settings',
		'priority'    => 60,
	]);

	
	// Setting: Option to enable snow effect
	$wp_customize->add_setting('philsoc_enable_snow', [
		'default'           => false,
		'type'              => 'theme_mod',
		'capability'        => 'edit_theme_options',
		'sanitize_callback' => 'wp_validate_boolean',
	]);

	// Control: Checkbox for enabling snow effect
	$wp_customize->add_control('philsoc_enable_snow', [
		'label'       => __('Enable Snow Effect','philsoc'),
		'description' => __('Display animated snow effect on the website.','philsoc'),
		'section'     => 'philsoc_additional_options_section',
		'type'        => 'checkbox',
	]);
}

add_action('customize_register', 'philsoc_customize_register');

// Output custom CSS in the site <head> if set
add_action('wp_head', 'philsoc_customize_css');
function philsoc_customize_css() {
	$custom_css = get_theme_mod('philsoc_custom_theme_css', '');
	echo '<meta name="theme-color" content="#04293d">' . "\n";
	if ($custom_css !== '') {
		echo '<style id="tard-custom-style">' . wp_strip_all_tags($custom_css) . '</style>' . "\n";
	}
}
// Only allow the two known countdown visibility values
function philsoc_sanitize_countdown_display($value) {
	return in_array($value, ['hide-me', 'block-me'], true) ? $value : 'hide-me';
}

// Show countdown detail controls only when the countdown is enabled
function philsoc_countdown_is_visible($control) {
	return $control->manager->get_setting('countdown_display')->value() !== 'hide-me';
}

// Sanitize custom CSS input (strip all tags)
function philsoc_sanitize_css($css) {
	return wp_strip_all_tags($css);
}

// Sanitize date input (ensure yyyy-MM-dd format)
function philsoc_sanitize_date($date) {
	// Check if the date is in the correct format (yyyy-MM-dd)
	if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
		return $date;
	}
	// Try to convert other date formats to yyyy-MM-dd
	$timestamp = strtotime($date);
	if ($timestamp !== false) {
		return date('Y-m-d', $timestamp);
	}
	// Return current date if invalid
	return date('Y-m-d');
}

// Sanitize time input (ensure HH:mm:ss format)
function philsoc_sanitize_time($time) {
	// Check if the time is in the correct format (HH:mm:ss or HH:mm)
	if (preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $time)) {
		// Add seconds if not present
		if (strlen($time) === 5) {
			return $time . ':00';
		}
		return $time;
	}
	// Return default time if invalid
	return '00:00:00';
}

// Sanitize text input (strip tags and sanitize)
function philsoc_sanitize_text($text) {
	return sanitize_text_field($text);
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
add_action('customize_preview_init', 'philsoc_customize_preview_js');
function philsoc_customize_preview_js() {
	wp_enqueue_script('philsoc_customizer', get_template_directory_uri() . '/js/customizer.js', ['customize-preview'], '20180508', true);
}



// Conditionally add snow effect to footer if enabled in customizer
function philsoc_conditional_snow() {
    if (get_theme_mod('philsoc_enable_snow', false)) {
        philsoc_snow();
    }
}
// Hook the conditional snow function to wp_footer
add_action('wp_footer', 'philsoc_conditional_snow', 99);