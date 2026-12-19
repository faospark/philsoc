<?php

/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */
get_header(); ?>
<div id="primary" class="content-area">
	<main id="main" class="site-main" itemprop="mainEntity" itemscope itemtype="https://schema.org/DataFeed">
		<?php if (have_posts()) : ?>
		<?php if (is_home() && ! is_front_page()) : ?>
		<header class="bc-header bneo white-me full-me">
			<div class="tar-limits">
				<h1 class="page-title entry-title" itemprop="about"><i class="fa fa-newspaper"></i> <?php single_post_title(); ?></h1>
			</div>
		</header>
		<?php endif; ?>
		<div class="flex-me flex-justify-c flex-align-center bporange">
			<div class="text-center" style="min-width: 75px">
				<div class="psm-circle-s cwhite text-center"><i class="fa fa-filter fa-fw" aria-hidden="true"></i></div>
			</div>
			<div class="col bneo pads-1r" h style="margin-right: -1px">
				<div class="flex-me flex-justify-sb tal-ac">
					<?php the_widget(
							'WP_Widget_Categories',
							'dropdown=1',
							[
								'before_title'  => "<span class='screen-reader-text hide-me'>",
								'after_title'   => '</span>',
								'before_widget' => '<div class="mars-o d-block col-12"> ',
								'after_widget'  => '</div>',
							]
						); ?>
				</div>
			</div>
		</div>
		<section class="tar-entry font-d9">
			<?php /* Start the Loop */ ?>
			<ul id="tar__archive-list" class="t-a-list flex-me full-me pads-o justify-content-around pads-1r">
				<?php while (have_posts()) : the_post(); ?>
				<?php get_template_part('template-parts/content', 'archive'); ?>
				<?php endwhile; ?>
			</ul>
			<?php else :
			get_template_part('template-parts/content', 'none');
		endif;
		get_template_part('template-parts/content', 'archive-pagination');
			?>

		</section>
	</main><!-- #main -->
</div><!-- #primary -->
<?php
//get_sidebar( 'sitepage' );
get_footer();