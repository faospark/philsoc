<?php
/**
 * The template for modifying the search form of WordPress
 *
 * @link https://developer.wordpress.org/reference/functions/get_search_form/
 *
 * @package psm
 */

get_header(); ?>
<form role="search" method="get" class="search-form dflex " action="<?php echo esc_html(home_url( '/', 'https' )); ?>">
	<label for="psm-search" class="sr-only"><?php echo esc_html_x( 'Search for:', 'label', 'philsoc' ) ?>    </label>
	<i class="fa fa-search cwhite" aria-hidden="true"></i>
	<input id="psm-search" class="search-field" name="s"
	       placeholder="<?php echo esc_attr_x( 'Search for', 'placeholder', 'philsoc' ) ?>"
	       title="<?php echo esc_attr_x( 'Search for:', 'label', 'philsoc' ) ?>" type="search"
	       value="<?php echo get_search_query() ?>"

	/>
	<input type="submit" class="search-submit sr-only"
	       value="<?php echo esc_attr_x( 'Search', 'submit button', 'philsoc' ) ?>"/>
</form>