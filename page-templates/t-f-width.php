<?php

/**
 * Template Name: Full Width Page
 * Displays Content on Full width
 *
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */
get_header(); ?>
<?php while (have_posts()) : the_post(); ?>
	<main id="main" class="site-main content-area full-me full-width" role="main" aria-labelledby="page-title" itemprop="mainEntity" itemscope itemtype="https://schema.org/WebPage" itemid="#page-<?php the_ID(); ?>">
		<header class="full-me bc-newheader ccondteal p-rel">
			<div class="entry-header tar-limits padding">
				<?php the_title('<h1 class="entry-title tar-page-title" itemprop="name headline">', '</h1>'); ?>
				<div class="entry-meta" role="complementary" aria-label="Page metadata">
					<?php philsoc_posted_on(); ?><?php philsoc_entry_footer(); ?>
				</div><!-- .entry-meta -->
			</div>
		</header><!-- .entry-header -->
		<section id="primary" <?php post_class('tar-entry tar-limits font-d9'); ?>>
			<div class="row flex-me">
				<?php get_template_part('template-parts/element', 'breadcrumb'); ?>
				<?php get_template_part('template-parts/element', 'content-control'); ?>
			</div>
			<div class="entry-content tar-post-zoom" iitemprop="text mainContentOfPage" role="article" tabindex="0" aria-label="Main page content">
				<?php the_content(); ?>
			</div><!-- .entry-content -->
			<footer class="entry-footer clear" role="contentinfo" aria-label="Page footer information"></footer><!-- .entry-footer -->
		</section><!-- #post-## -->
	</main><!-- #main -->
<?php endwhile; // End of the loop. 
?>
<?php get_footer(); ?>