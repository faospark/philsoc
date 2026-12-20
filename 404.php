<?php

/**
 * The template for displaying 404 pages (not found).
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package psm
 */

get_header(); ?>
<style>
.widget_recent_entries ul li,
.widget_archive ul li,
.widget_categories ul li {
	padding-left: 2rem;
	position: relative;
	list-style: none;
	margin-left: 0;
}

.search-submit {
	display: none;
}

.search-form label {
	margin-bottom: 0;
}
</style>
<main id="main" class="site-main flex-me full-me" role="main">
	<header class="page-header bblue cwhite text-center p-rel col-12 full-me">
		<h1 class="page-title"><?php esc_html_e('Oops! That page can&rsquo;t be found.', 'philsoc'); ?></h1>
	</header><!-- .page-header -->
	<section id="primary" class="error-404 tar-limits not-found page-content tar-entry flex-me full-me">
		<div class="col-12 cnbl center-g mb-3" style="font-size: clamp(3rem, 18vw, 25rem); line-height:1; max-width:100%;">404</div>
		<div class="full-me tar-limits text-center mb-1"><?php esc_html_e('It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'philsoc'); ?></div>
		<div class="col-12" style="margin-bottom: 1rem"> <?php get_search_form(); ?></div>
		<div class="col-md-6 fa-on"><?php the_widget('My_Recent_Posts_Widget'); ?></div>
		<div class="col-md-6">
			<?php if (philsoc_categorized_blog()) : // Only show the widget if site has multiple categories. 
			?>
			<div class="widget widget_categories">
				<h2 class="widget-title"><?php esc_html_e('Most Used Categories', 'philsoc'); ?></h2>
				<ul class="fa-on list">
					<?php
						wp_list_categories([
							'orderby'    => 'count',
							'order'      => 'DESC',
							'show_count' => 1,
							'title_li'   => '',
							'number'     => 10,
						]);
						?>
				</ul>
			</div><!-- .widget -->
			<?php endif; ?>
		</div>
	</section><!-- .error-404 -->
</main><!-- #main -->
<?php get_footer(); ?>