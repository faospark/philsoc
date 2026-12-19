<?php
/**
 * The sidebar containing the main widget area.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package psmgrade
 */
if ( ! is_active_sidebar( 'tar-blog-sidebar' ) ) {
	return;
}
?>
<aside id="secondary" class="widget-area t-sbar font-d8" role="complementary" aria-label="Page sidebar" itemprop="secondaryContent" itemscope itemtype="https://schema.org/WPSideBar">
    <h6 class="screen-reader-text">Site Sidebar</h6>
<!--    <div id="jp-relatedposts-container" class="widget p-rel tar-widget dflex">-->
<!--		--><?php //if ( class_exists( 'Jetpack_RelatedPosts' ) ) { ?>
<!--            <div class="tar-widget-title__contain">-->
<!--                <div class="widget-title tar-widget-title cwhite p-rel inline-block-me inline-radius-more font-1">Related Post</div>-->
<!--            </div>-->
<!--			--><?php //echo do_shortcode( '[jetpack-related-posts]' );
//		} ?>
<!--    </div>-->
	<?php dynamic_sidebar( 'tar-blog-sidebar' ); ?>
</aside><!-- #secondary -->
