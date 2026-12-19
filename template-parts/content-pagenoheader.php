<?php

/**
 * Template part for displaying page with no content title for the slider page
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */
?>

<section id="post-<?php the_ID(); ?>" <?php post_class('tar-entry font-d9'); ?>>
    <header class="entry-header screen-reader-text">
        <?php the_title('<h1 class="entry-title tar-page-title ">', '</h1>'); ?>
    </header><!-- .entry-header -->
    <div class="entry-content tar-post-zoom">
        <?php the_content(); ?>
    </div><!-- .entry-content -->
    <footer class="entry-footer clear"></footer><!-- .entry-footer -->
</section>