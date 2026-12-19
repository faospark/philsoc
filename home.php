<?php

/**
 * The mGome template file.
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
<main id="primary" class="site-main content-area full-me flex-me" itemprop="mainEntity" itemscope itemtype="https://schema.org/DataFeed">
	<header class="full-me bc-newheader ccondteal p-rel" style="box-shadow:none">
		<div class="tar-limits padding">
			<h1 class="page-title entry-title" itemprop="about">
				<svg class="icon icon-folder font-i ccyan feed-icon " style="font-size: 4rem ;">
					<use xlink:href="#icon-newspaper"></use>
				</svg>
				<?php single_post_title(); ?>
			</h1>
		</div>
	</header>
	<nav class="full-me home-select" style="background-color: #d9e9fd;">
		<div class=" full-me tar-limits">
			<?php echo '<div class="pads-1r inline-block-me mr-1">'. do_shortcode('[ic icon="folder" class="font-i ccyan feed-icon"][/ic]' . '</div>');
			the_widget(
				'WP_Widget_Categories',
				'dropdown=1',
				[
					'before_title'  => "<span class='screen-reader-text hide-me'>",
					'after_title'   => '</span>',
					'before_widget' => '<span class="inline-me the-cat">',
					'after_widget'  => '</span>',
				]
			); ?>
			<style>
			.the-cat form {
				display: inline;
			}
			</style>
		</div>
	</nav>
	<section id="main-feed" class=" tar-entry font-d9 tar-limits">
		<h2 class="sr-only" itemprop="name">Site News</h2>
		<div class="sr-only" itemprop="description">Collection of recent published Articles on Philsocmicro domains. this involves news , cluster symposia and etc </div>
		<span class="sr-only" itemprop="license"><?php echo esc_html(home_url()) ?></span>
		<?php if (have_posts()) : /* Start the Loop */ ?>
		<ul id="tar__archive-list" class="t-a-list d-grid grid-12 g-3-columns gap-2 mars-o g  full-me pads-o">
			<?php while (have_posts()) : the_post(); ?>
			<?php get_template_part('template-parts/content', 'archive'); ?>
			<?php endwhile; ?>
		</ul>
		<?php
		else : get_template_part('template-parts/content', 'none');
		endif;
		get_template_part('template-parts/content', 'archive-pagination');
		?>
	</section><!-- #main -->
	<?php //get_sidebar( 'sitepage' ); 
	?>
</main>
<?php
get_footer();