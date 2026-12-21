<?php

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * SVG icon sprite shortcode [ic icon="chevron-down" class="font-1_2"].
 * Coexists with psm-core's [ic] shortcode when both are active.
 *
 * @package psm
 */
if ( ! function_exists( 'philsoc_icon_shortcode' ) ) {
	function philsoc_icon_shortcode( $atts, $content = '' ) {
		$atts = shortcode_atts(
			[
				'type'  => '',
				'icon'  => '',
				'class' => '',
				'fw'    => '',
			],
			$atts,
			'ic'
		);

		$icon  = sanitize_html_class( $atts['icon'] );
		$class = trim( 'icon icon-' . $icon . ' ' . $atts['class'] . ' ' . $content );

		return '<svg class="' . esc_attr( $class ) . '" aria-hidden="true"><use xlink:href="#icon-' . esc_attr( $icon ) . '"></use></svg>';
	}
}

add_action(
	'init',
	function () {
		if ( ! shortcode_exists( 'ic' ) ) {
			add_shortcode( 'ic', 'philsoc_icon_shortcode' );
		}
	},
	20
);
