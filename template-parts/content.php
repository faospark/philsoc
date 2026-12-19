<?php

/**
 * Template part for displaying posts.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */
?>

<div id="post-<?php the_ID(); ?>" <?php post_class('tar-entry font-d9'); ?>>
    <header class="entry-header">
        <?php the_title(sprintf('<h4 class="entry-title"><a href="%s" rel="bookmark">', esc_url(get_permalink())), '</a></h4>'); ?>
        <?php if ('post' === get_post_type()) : ?>
            <div class="entry-meta">
                <?php philsoc_posted_on(); ?><?php philsoc_entry_footer(); ?>
            </div><!-- .entry-meta -->
        <?php endif; ?>
    </header><!-- .entry-header -->
    <div class="entry-content">
        <?php the_excerpt(); ?>
    </div><!-- .entry-content -->
</div><!-- #post-## -->