<?php

/**
 * The template for displaying archive pages.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */

get_header(); ?>
<main id="primary" class="site-main content-area full-me flex-me" itemprop="mainEntity" itemscope itemtype="https://schema.org/DataFeed">
	<header class="bc-newheader ccondteal text-center full-me p-rel">
		<div class="tar-limits padding">
			<?php
            the_archive_title('<h1 class="page-title entry-title" itemprop="about"><i class="fa fa-list"></i> ', '</h1>');
            the_archive_description('<div class="taxonomy-description mars-o cnbl">', '</div>');
            ?>
		</div>
	</header><!-- .page-header -->
	<section id="main-feed" class="tar-entry font-d9 tar-limits">
		<?php if (have_posts()) : ?>
		<ul id="tar__archive-list" class="t-a-list d-grid grid-12 g-3-columns gap-2 mars-o g  full-me pads-o">
			<?php
                while (have_posts()) : the_post();
                    get_template_part('template-parts/content', 'archive');
                endwhile;
                ?>
		</ul>
		<?php 
		else : get_template_part('template-parts/content', 'none');
        endif;
    	get_template_part('template-parts/content', 'archive-pagination');
        ?>
	</section>
</main><!-- #primary -->
<?php
//get_sidebar( 'sitepage' );
get_footer();