<?php

/**
 * The template for displaying all pages.
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages
 * and that other 'pages' on your WordPress site may use a
 * different template.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */
get_header(); ?>

<?php while (have_posts()) : the_post(); ?>
	<main id="main" class="site-main content-area full-me" itemprop="mainEntity" itemscope itemtype="https://schema.org/WebPage" itemid="#page-<?php the_ID(); ?>">
		<header class="entry-header full-meccondteal p-rel sr-only" style="padding: 0 !important;">
			<?php the_title('<h1 class="entry-title tar-page-title" itemprop="name">', '</h1>'); ?>
			<div class="entry-meta">
				<?php philsoc_posted_on(); ?><?php philsoc_entry_footer(); ?>
			</div><!-- .entry-meta -->
		</header><!-- .entry-header -->
		<section id="primary" <?php post_class('tar-entry font-d9'); ?>>
			<div class="row flex-me">
				<?php get_template_part('template-parts/element', 'breadcrumb'); ?>
				<?php get_template_part('template-parts/element', 'content-control'); ?>
			</div>
			<div class="entry-content tar-post-zoom" itemprop="description">
				<?php the_content(); ?>
			</div><!-- .entry-content -->
			<footer class="entry-footer clear"></footer><!-- .entry-footer -->
		</section><!-- #post-## -->
	</main><!-- #main -->

<?php endwhile; // End of the loop. 
?>

<?php
get_footer();
