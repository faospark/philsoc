<?php

/**
 * The template for displaying search results pages.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#search-result
 *
 * @package psm
 */
get_header(); ?>

<main id="primary" class="site-main content-area full-me">
	<header class="bc-header bneob cwhite text-center p-rel">
		<h1 class="page-title"><i class="fa fa-search"></i> Search Page</h1>
	</header><!-- .page-header -->
	<?php /* Start the Loop */ ?>
	<div class="search-page content-wide tar-entry min-400 p-rel">
		<?php get_search_form(); ?>
		<div id="psm-results" class="block-me center-me p-rel"><i class="fa fa-sync fa-5x fa-spin cblue"></i></div>
		<noscript><p>Please enable JavaScript to search this site.</p></noscript>
	</div>
</main><!-- #main -->
<?php get_footer();
