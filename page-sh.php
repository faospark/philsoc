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
		<header class="bc-header bblue cwhite text-center p-rel">
			<h1 class="page-title"><i class="fa fa-search"></i> Search Page</h1>
		</header><!-- .page-header -->
		<?php /* Start the Loop */ ?>
		<div class="search-page content-wide tar-entry min-400 p-rel">
			<?php get_search_form(); ?>
			<script>
				(function () {
					var cx = '015871143109674344239:jrwqouowe7g';
					var gcse = document.createElement('script');
					gcse.type = 'text/javascript';
					gcse.async = true;
					gcse.src = (document.location.protocol === 'https:' ? 'https:' : 'http:') +
						'//www.google.com/cse/cse.js?cx=' + cx;
					var s = document.getElementsByTagName('script')[0];
					s.parentNode.insertBefore(gcse, s);
				})();
			</script>
			<div class="block-me center-me p-rel text-center">
				<div class="gcse-searchresults-only"><i class="fa fa-sync fa-5x fa-spin cblue"></i></div>
			</div>
		</div>
	</main><!-- #main -->
<?php get_footer();