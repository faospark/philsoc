<?php
/**
 * The sidebar containing the main widget area for pages.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package psm
 */
if ( ! is_active_sidebar( 'tar-site-sidebar' ) ) {
	return;
}
?>
<aside id="site-secondary" class="widget-area t-sbar tar-site-sidebar font-d8 order-2" role="complementary" aria-label="Page sidebar" itemprop="secondaryContent" itemscope itemtype="https://schema.org/WPSideBar">
	<h6 class="screen-reader-text">Site Sidebar</h6>
	<?php
	if ( is_page_template( 'page-templates/t-prime.php' )) {
		?>
<!--		<div class="widget_search">-->
<!--		<form role="search" method="get" class="search-form dflex " action="--><?php //echo esc_html(home_url( '/', 'https' )); ?><!--">-->
<!--			<label for="psm-search" class="sr-only">--><?php //echo _x( 'Search for:', 'label', 'philsoc' ) ?><!--    </label>-->
<!--			<i class="fa fa-search cwhite" aria-hidden="true"></i>-->
<!--			<input id="psm-search" class="search-field" name="s"-->
<!--			       placeholder="--><?php //echo esc_attr_x( 'Search for', 'placeholder', 'philsoc' ) ?><!--"-->
<!--			       title="--><?php //echo esc_attr_x( 'Search for:', 'label', 'philsoc' ) ?><!--" type="search"-->
<!--			       value="--><?php //echo get_search_query() ?><!--"-->
<!---->
<!--			/>-->
<!--			<input type="submit" class="search-submit sr-only"-->
<!--			       value="--><?php //echo esc_attr_x( 'Search', 'submit button', 'philsoc' ) ?><!--"/>-->
<!--		</form>-->
<!--		</div>-->
<!--		-->
		<div class="pads-2r"></div>
		<?php
	}
	?>
	<?php dynamic_sidebar( 'tar-site-sidebar' ); ?>
</aside><!-- #secondary -->