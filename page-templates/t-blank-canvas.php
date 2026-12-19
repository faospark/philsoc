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
<main id="main" class="site-main full-me full-canvas">
	<?php while ( have_posts() ) : the_post(); ?>

	<?php if ( is_user_logged_in() ) { ?>
	<div class="entry-meta" role="complementary" aria-label="Page metadata">
		<?php philsoc_posted_on(); ?><?php philsoc_entry_footer(); ?>
	</div>
	<?php } else { ?>
	<?php } ?>
	<?php get_template_part( 'template-parts/content', 'pagenoheader' ); ?>
	<?php endwhile; // End of the loop. ?>
</main><!-- #primary -->
<?php get_footer(); ?>