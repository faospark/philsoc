<?php
/**
 * The template for displaying all single posts.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package psm
 */
get_header(); ?>
	<main id="primary" class="site-main flex-me full-me">
		<div class="tar-limits flex-me">
		<?php
		while ( have_posts() ) : the_post();
			get_template_part( 'template-parts/content', 'single' );
			//if ( comments_open() || get_comments_number() ) :
			//	comments_template();
			//endif;
		endwhile; // End of the loop.
		get_sidebar();
		?>
		</div>
	</main><!-- #primary -->
<?php
get_footer();
