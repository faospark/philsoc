<?php
/**
 * Custom inline styles that are themplate specific  overrides
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package psm
 */

function philsoc_styles(){
	echo '<style>html{scroll-behavior:smooth}@media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}}</style>' . "\n";
	if ( is_page_template( 'page-templates/t-prime.php' )){
		?>
<style>
.glider-contain {
	background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' overflow='hidden' viewBox='0 0 355 119'%3e%3cdefs%3e%3cclipPath id='a'%3e%3cpath d='M87 423h355v119H87z'/%3e%3c/clipPath%3e%3c/defs%3e%3cg clip-path='url(%23a)' transform='translate(-87 -423)'%3e%3cpath fill='white' d='M88 424h354v117H88z'/%3e%3cpath fill='%23deebf7' fill-rule='evenodd' d='M88 424h354v108.818c-184.422 8.316-282.636-59.228-354.08.766 0-24.89.08-84.693.08-109.584z'/%3e%3cpath fill='%23bdd7ee' fill-rule='evenodd' d='M88 424h354l-.092 98.83c-137.13 23.358-286.047-64.811-353.948 1.316 0-17.946.04-82.2.04-100.146Z'/%3e%3cpath fill='%23bdd7ee' fill-rule='evenodd' d='M88.165 414.404h354l-.092 98.83c-137.13 23.358-286.047-64.811-353.949 1.316 0-17.946.04-82.2.04-100.146z' style='fill:%23d4f0fc'/%3e%3cpath fill='%23bdd7ee' fill-rule='evenodd' d='M90.42 406.028h354l-.092 98.83c-137.13 23.358-286.047-64.81-353.949 1.316 0-17.946.04-82.2.04-100.146z' style='fill:%23e4f4fc'/%3e%3c/g%3e%3c/svg%3e");
	background-size: cover;
    background-position: bottom;
	background-color: white;
}
</style>
		<?php
	}


/**
 * Template : search.php
 * this is for search template
 *
 */
	if ( is_search() || is_404() ) {
		echo '
<style>
.gsc-control-cse { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif !important; }
.gsc-control-cse .gsc-table-result { border: 0 !important; }
.gs-snippet { padding-left: 10px; }
.gsc-above-wrapper-area-container, .cse .gsc-resultsHeader, .gsc-resultsHeader { display: none }
.gsc-table-cell-snippet-close, .gsc-table-cell-snippet-open { border: 0 }
.gsc-control-cse .gs-spelling, .gsc-control-cse .gs-result .gs-title, .gsc-control-cse .gs-result .gs-title * { line-height: 16px; text-decoration: none }
.gsc-results .gsc-cursor-box .gsc-cursor-page { border-color: #CCCCCC !important; background-color: #03A9F4 !important; padding: 10px 14px !important; color: white !important; border-radius: 50% !important; }
.gs-no-results-result .gs-snippet, .gs-error-result .gs-snippet { padding: 5px !important; margin: 5px !important;; border: 1px solid #FFF8E1 !important;; background-color: #FFECB3 !important;; }
.search-field { border: 1px solid #90caf9; }
/*// search page customs*/ 
.search-page.content-wide { max-width: 960px; margin: auto; padding-top: 3em; position: relative; }
.search-page.content-wide .search-submit { display: none }
.search-page.content-wide .search-form { margin: 0 auto; position: relative }
.gsc-result .gs-title { text-align: left }
.gsc-control-cse { padding: 0 }
</style>
	';
	}

	/**
 * Customized Bump
 * @link https://developer.wordpress.org/reference/functions/_admin_bar_bump_cb/
 */
	if ( is_user_logged_in() && is_admin_bar_showing() ) {
		echo '
<style>
#wpadminbar{background-color: #032b4a}
body,#site-navigation-container.fixed {top:32px !important} 
.logged-in .on-nav-con { top: 6rem; !important; }
@media screen and (max-width: 780px) { 
#site-navigation {top:6.8rem !important;}
#wpadminbar{ position: fixed !important; top: 0; left: 0} 
body,#site-navigation-container.fixed {top:46px !important}
}
@media screen and (min-width: 780px) { 
#wp-admin-bar-site-name .ab-item,
#wp-admin-bar-my-sites .ab-item,
#wp-admin-bar-edit .ab-item,
#wp-admin-bar-customize .ab-item { width: 1.1rem; overflow: hidden}
#wp-admin-bar-new-content .ab-label,
#wp-admin-bar-autoptimize .ab-label,
#wp-admin-bar-w3tc .ab-label{ display: none}

}

</style>';
	}



}
add_action( 'wp_head', 'philsoc_styles' );