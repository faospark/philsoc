<?php

/**
 * The header for this Theme (psm)
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 * @package psm
 */
?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="dns-prefetch" href="https://www.googletagmanager.com">
	<?php wp_head(); ?>
	<?php get_template_part('template-parts/element', 'fontfast'); ?>
</head>

<body id="top" class="top psm-core-shell mars-o p-rel area <?php philsoc_body_class(); ?>">
	<?php wp_body_open(); ?>
	<div id="organization" class="hfeed site center-me ovfh full-me" itemscope itemtype="https://schema.org/WebSite" itemid="#psm">
		<header id="masthead" class="site-header p-rel fixed full-me tar-header-main bfgray darkmode-ignore">
			<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e('Skip to content', 'philsoc'); ?></a>
			<div class="tar-site-branding flex-me justify-content-between site-header tar-limits p-rel d-f">
				<!--<canvas class="tar-big-logo p-abs"></canvas>-->
				<div class="brand-container">
					<svg class="philsoc-logo p-abs o" aria-hidden="true">
						<use xlink:href="#psm-logo"></use>
					</svg>
					<a href="<?php echo esc_url(home_url('/')); ?>" class="bw t-s-title inline-block-me font-1_5 center-b cwhite black-me p-rel" itemprop="url" rel="home" style="height: 100%">
						<?php bloginfo('name'); ?>
					</a>
					<span class="t-s-desc mars-o  screen-reader-text " itemprop="name"><?php bloginfo('description'); ?></span>
					<div class="psm-navicon-c p-abs cwhite ">
						<button id="nav-toggle" class="psm-navicon bords-o cwhite bw hbutton box-ui mars-o font-3" aria-label="Site Navigation Toggle" tabindex="0">
							<svg class="icon icon-menu font-1_5 " aria-hidden="true">
								<use xlink:href="#icon-menu"></use>
							</svg>
						</button>
					</div>
				</div>
				<div class="nav-features-container flex-me justify-content-end">
					<nav id="site-navigation" class="tar-main-navigation animated inline-block-me cnbl" title="Site Navigation" itemprop="hasPart" itemscope itemtype="https://schema.org/SiteNavigationElement">
						<h6 class="screen-reader-text hide-me">Site Navigation</h6>
						<?php philsoc_primary_menu(); ?>
					</nav><!-- Main Site Nav -->
					<nav id="site-features" class=" site-features inline-block-me p-rel">
						<?php get_template_part('template-parts/element', 'navfeatures'); ?>
					</nav> <!-- additional features -->
				</div>
				<div id="search-tog" class="search-tog full-me p-abs bfgray pads-1r z-2">
					<?php get_template_part('template-parts/fragment', 'searchform'); ?>
				</div>
			</div><!-- .site-branding -->
		</header><!-- #masthead -->
		<div id="content" class="site-content full-me p-rel">