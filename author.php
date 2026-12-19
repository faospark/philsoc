<?php

/**
 * The template for displaying author pages.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */

get_header(); ?>
<div id="primary" class="content-area m-scene full-me">
    <main id="main" class="site-main" itemprop="mainEntity" itemscope itemtype="https://schema.org/DataFeed">
        <?php if (have_posts()) : ?>
            <header class="bc-header bconlteal cwhite text-center p-rel">
                <?php
                the_archive_title('<h1 class="page-title entry-title" itemprop="about"><i class="fa fa-user"></i> ', '</h1>');
                the_archive_description('<div class="taxonomy-description">', '</div>');
                ?>
            </header><!-- .page-header -->
            <?php /* Start the Loop */ ?>
            <div class="tar-entry">
                <?php /* Start the Loop */ ?>
                <ul id="tar__archive-list" class="t-a-list flex-me full-me pads-o justify-content-around">
                    <?php while (have_posts()) : the_post(); ?>
                        <?php get_template_part('template-parts/content', 'archive'); ?>
                    <?php endwhile; ?>
                    <div class="clear">

                    </div>
                </ul>
            </div>
            <?php the_posts_navigation(); ?>
        <?php else : ?>
            <?php get_template_part('template-parts/content', 'none'); ?>
        <?php endif; ?>
    </main><!-- #main -->
</div><!-- #primary -->
<?php
get_footer();
