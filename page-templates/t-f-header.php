<?php

/**
 * Template Name: Full Header
 * Displays Content for HomePage with slider
 *
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */

get_header(); ?>
<?php while (have_posts()) : the_post(); ?>
	<main id="main" class="site-main flex-me" role="main" aria-labelledby="page-title" itemprop="mainEntity" itemscope itemtype="https://schema.org/WebPage" itemid="post-<?php the_ID(); ?>">
		<header class=" full-me bc-newheader ccondteal p-rel" role="banner" aria-label="Page header">
			<div class="entry-header tar-limits padding">
				<?php the_title('<h1 id="page-title" class="entry-title tar-page-title" itemprop="name headline">', '</h1>'); ?>
				<div class="entry-meta" role="complementary" aria-label="Page metadata">
					<?php philsoc_posted_on(); ?><?php philsoc_entry_footer(); ?>
				</div><!-- .entry-meta -->
			</div>
		</header><!-- .entry-header -->
		<div class="tar-limits flex-me">
			<section id="primary" <?php post_class('tar-entry content-area font-d9'); ?>>
				<div class="row flex-me">
					<?php get_template_part('template-parts/element', 'breadcrumb'); ?>
					<?php get_template_part('template-parts/element', 'content-control'); ?>
				</div>
				<div class="entry-content tar-post-zoom" itemprop="text mainContentOfPage" role="article" tabindex="0" aria-label="Main page content">
					<?php the_content(); ?>
				</div><!-- .entry-content -->
				<footer class="entry-footer clear" role="contentinfo" aria-label="Page footer information"></footer><!-- .entry-footer -->
			</section><!-- #primary -->
			<?php get_sidebar('sitepage'); ?>
		</div>
	</main><!-- #main -->
<?php endwhile; // End of the loop. 
?>
<?php get_footer(); ?>