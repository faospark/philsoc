<?php
/**
 * Template Name: Blank Canvas
 * Displays Content on a blank canvas
 *
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */

get_header(); ?>
<main id="main" class="site-main full-me full-canvas p-rel">
	<?php while ( have_posts() ) : the_post(); ?>

	<?php if ( current_user_can( 'edit_post', get_the_ID() ) && ( $edit_url = get_edit_post_link( get_the_ID() ) ) ) : ?>
		<a
			href="<?php echo esc_url( $edit_url ); ?>"
			class="p-abs bdeepblue cwhite bords-pill cshads pads-b fs-sm fw-600 z-3"
			style="top:1rem;right:1rem;text-decoration:none;"
		>
			Edit Page
		</a>
	<?php endif; ?>
	<?php get_template_part( 'template-parts/content', 'pagenoheader' ); ?>
	<?php endwhile; // End of the loop. ?>
</main><!-- #primary -->
<?php get_footer(); ?>