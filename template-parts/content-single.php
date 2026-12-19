<?php

/**
 * Template part for displaying single posts.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class('tar-entry font-d9 content-area'); ?> itemprop="mainEntity" itemscope itemtype="https://schema.org/Article" itemid="post-<?php the_ID(); ?>">
	<div class="row flex-me justify-content-end">
		<?php get_template_part('template-parts/element', 'content-control'); ?>
	</div>
	<header class="entry-header post-header">
		<?php the_title('<h1 class="entry-title" itemprop="headline">', '</h1>'); ?>
		<div class="entry-meta">
			<?php philsoc_posted_on(); ?><?php philsoc_entry_footer(); ?><?php philsoc_publisher_name(); ?>
		</div><!-- .entry-meta -->
		<hr class="vhr mb-0 ">
	</header><!-- .entry-header -->
	<div class="entry-content tar-post-zoom" itemprop="articleBody">
		<?php
		display_old_post_warning();
		the_content(); ?>
		<?php
		wp_link_pages([
			'before' => '<div class="page-links">' . esc_html__('Posts:', 'philsoc'),
			'after'  => '</div>',
		]);
		?>
	</div><!-- .entry-content -->
</article><!-- #post-## -->