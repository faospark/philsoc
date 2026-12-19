<?php

/**
 * The template for displaying events pages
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
	<header class="entry-header full-me bc-newheader ccondteal p-rel">
		<?php the_title('<h1 class="entry-title tar-page-title" itemprop="headline">', '</h1>'); ?>
		<div class="entry-meta">
			<?php philsoc_posted_on(); ?><?php philsoc_entry_footer(); ?>
		</div><!-- .entry-meta -->
	</header><!-- .entry-header -->
	<div id="primary" class="content-area full-me">
		<main id="main" class="site-main">
			<section id="post-<?php the_ID(); ?>" <?php post_class('tar-entry'); ?> itemprop="mainEntity" itemscope itemtype="https://schema.org/WebPage" itemid="post-<?php the_ID(); ?>">
				<div class="row flex-me">
					<?php get_template_part('template-parts/element', 'breadcrumb'); ?>
					<?php get_template_part('template-parts/element', 'content-control'); ?>
				</div>
				<div class="entry-content tar-post-zoom" itemprop="text">
					<?php the_content(); ?>
				</div><!-- .entry-content -->
				<footer class="entry-footer clear"></footer><!-- .entry-footer -->
			</section><!-- #post-## -->
		</main><!-- #main -->
	</div><!-- #primary -->
<?php endwhile; // End of the loop. 
?>
<?php get_footer(); ?>