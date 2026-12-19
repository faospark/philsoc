<?php
/**
 * The sidebar containing the main widget area.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package psm
 */
if ( ! is_active_sidebar( 'tar-footer-sidebar' ) ) {
	return;
}
?>
<div id="footer-secondary" class="widget-area tar-footer-main tar-footer-sidebar p-rel full-me g g-3-col tar-limits">
	<?php dynamic_sidebar( 'tar-footer-sidebar' ); ?>	
</div><!-- #s-->