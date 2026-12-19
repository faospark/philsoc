<?php

/**
 * Template Name: Frontpage with Slider
 * Displays Content for HomePage with slider
 *
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */
get_header(); ?>
<style>
	.featured-text-title {
		font-size: 1rem !important;
	}

	#tar-home-news {
		padding-top: 1rem !important;
	}
</style>

<main id="primary" class="site-main full-me" itemprop="mainEntity" itemscope itemtype="https://schema.org/DataFeed">
	<section title="latest featured content full-me">
		<h2 class="screen-reader-text hide-me" itemprop="headline">Latest Featured Content</h2>
		<span class="hide-me screen-reader-text" itemprop="datePublished"><?php the_date(); ?></span>
		<span class="hide-me screen-reader-text" itemprop="dateModified"><?php the_modified_date(); ?></span>
		<?php get_template_part('template-parts/content', 'featured'); ?>
	</section>
	<div class="flex-me" itemid="#<?php the_ID(); ?>">
		<section id="tar-page-slider-late" class="mars-o p-rel content-area">
			<header class="p-rel tar-ps-lh flex-me flex-justify-sb">
				<h2 class="mars-o inline-me tar-ps-name p-rel bwhite"><i class="fa fa-newspaper"></i> Latest Post
				</h2>
				<a class="tar-sitenews-link inline-me p-rel white-me text-center bcyan o" href="<?php echo esc_attr(get_permalink(get_option('page_for_posts'))); ?>" title="Site News">
					<i class="fa fa-chevron-right"></i>
				</a>
			</header>
			<div id="tar-home-news" class="tar-entry tar-home-news font-d8 ovfh">
				<?php
				if (false === ($philsoc_latest_post_query = get_transient('latest_featured_home_posts'))) {
					$philsoc_latest_post_query = new WP_Query([
						'post_type'              => 'post',
						'post_status'            => 'publish',
						'posts_per_page'         => 5,
						'no_found_rows'          => true,
						'update_post_term_cache' => false,
						'update_post_meta_cache' => false,
						'showposts=5'
					]);
					set_transient('latest_featured_home_posts', $philsoc_latest_post_query, 7 * DAY_IN_SECONDS);
				}
				while ($philsoc_latest_post_query->have_posts()) : $philsoc_latest_post_query->the_post(); ?>
					<article <?php post_class('p-rel mb-2'); ?>>
						<h2 class="tf tfh post-title ovfh"><a class="cconlteal fa-on d-block" style="text-overflow: ellipsis" href="<?php the_permalink() ?>"><?php the_title(); ?></a></h2>
						<div class="t-snip"><?php the_excerpt(); ?></div>
					</article>
				<?php endwhile;
				wp_reset_postdata(); ?>
			</div>
		</section>
		<?php get_sidebar('sitepage'); ?>
	</div>
	<!-- #primary -->
</main>
<?php get_footer(); ?>