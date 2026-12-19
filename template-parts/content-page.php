<?php

/**
 * Template part for displaying page content in page.php.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */
?>
<article id="post-<?php the_ID(); ?>" class="tar-entry font-d9 content-area" itemprop="mainEntity" itemscope itemtype="https://schema.org/WebPage" itemid="post-<?php the_ID(); ?>">
    <div class="row flex-me">
        <?php get_template_part('template-parts/element', 'breadcrumb'); ?>
        <?php get_template_part('template-parts/element', 'content-control'); ?>
    </div>
    <header class="entry-header">
        <?php the_title('<h1 class="entry-title tar-page-title" itemprop="headline">', '</h1>'); ?>
        <div class="entry-meta">
            <?php philsoc_posted_on(); ?><?php philsoc_entry_footer(); ?>
        </div><!-- .entry-meta -->
    </header><!-- .entry-header -->
    <div class="entry-content tar-post-zoom" itemprop="text">
        <?php the_content(); ?>
        <?php
        wp_link_pages([
            'before' => '<div class="page-links">' . esc_html__('Pages:', 'philsoc'),
            'after'  => '</div>',
        ]);
        ?>
    </div><!-- .entry-content -->
    <footer class="entry-footer clear"></footer><!-- .entry-footer -->
</article><!-- #post-## -->