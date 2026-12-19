<?php 
/**
 * Template part for displaying social media links.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */
?>
<ul id="tar-scm-i" class="tar-scm pads-o mars-o cnbl flex-me flex-me justify-content-center justify-content-lg-end" itemscope itemtype="https://schema.org/Organization" itemid="<?php echo esc_url( home_url( '/' ) ); ?>">
	<meta itemprop="name" content="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
	<link itemprop="url" href="<?php echo esc_url( home_url( '/' ) ); ?>">

	<?php if ($fb = get_theme_mod('philsoc_social_facebook')) : ?>
	<li class="bw p-rel">
		<span class="iconography p-abs">
			<svg class="icon icon-brand-facebook" aria-hidden="true">
				<use xlink:href="#icon-brand-facebook"></use>
			</svg>
		</span>
		<a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url($fb); ?>" class="fa-on cneoa p-rel" itemprop="sameAs">
			<span class="screen-reader-text">Facebook</span>
		</a>
	</li>
	<?php endif; ?>

	<?php if ($li = get_theme_mod('philsoc_social_linkedin')) : ?>
	<li class="bw p-rel">
		<span class="iconography p-abs">
			<svg class="icon icon-brand-linkedin" aria-hidden="true">
				<use xlink:href="#icon-brand-linkedin"></use>
			</svg>
		</span>
		<a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url($li); ?>" class="fa-on cneoa p-rel" itemprop="sameAs">
			<span class="screen-reader-text">Linkedin</span>
		</a>
	</li>
	<?php endif; ?>

	<?php if ($yt = get_theme_mod('philsoc_social_youtube')) : ?>
	<li class="bw p-rel">
		<span class="iconography p-abs">
			<svg class="icon icon-brand-youtube" aria-hidden="true">
				<use xlink:href="#icon-brand-youtube"></use>
			</svg>
		</span>
		<a rel="noopener noreferrer" href="<?php echo esc_url($yt); ?>" class="fa-on cneoa p-rel" itemprop="sameAs">
			<span class="screen-reader-text">Youtube</span>
		</a>
	</li>
	<?php endif; ?>

	<?php if ($fb_groups = get_theme_mod('philsoc_social_facebook_groups')) : ?>
	<li class="bw p-rel">
		<span class="iconography p-abs">
			<svg class="icon icon-brand-facebook-groups" aria-hidden="true">
				<use xlink:href="#icon-brand-facebook-groups"></use>
			</svg>
		</span>
		<a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url($fb_groups); ?>" class="fa-on cneoa p-rel" itemprop="sameAs">
			<span class="screen-reader-text">Facebook Groups</span>
		</a>
	</li>
	<?php endif; ?>

	<?php if ($threads = get_theme_mod('philsoc_social_threads')) : ?>
	<li class="bw p-rel">
		<span class="iconography p-abs">
			<svg class="icon icon-brand-threads" aria-hidden="true">
				<use xlink:href="#icon-brand-threads"></use>
			</svg>
		</span>
		<a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url($threads); ?>" class="fa-on cneoa p-rel" itemprop="sameAs">
			<span class="screen-reader-text">Threads</span>
		</a>
	</li>
	<?php endif; ?>

	<?php if ($bluesky = get_theme_mod('philsoc_social_bluesky')) : ?>
	<li class="bw waves-effect">
		<span class="iconography p-abs">
			<svg class="icon icon-brand-bluesky" aria-hidden="true">
				<use xlink:href="#icon-brand-bluesky"></use>
			</svg>
		</span>
		<a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url($bluesky); ?>" class="fa-on cneoa p-rel" itemprop="sameAs">
			<span class="screen-reader-text">Bluesky</span>
		</a>
	</li>
	<?php endif; ?>

	<?php if ($google = get_theme_mod('philsoc_social_google')) : ?>
	<li class="bw waves-effect">
		<span class="iconography p-abs">
			<svg class="icon icon-brand-google" aria-hidden="true">
				<use xlink:href="#icon-brand-google"></use>
			</svg>
		</span>
		<a target="_blank" rel="noopener noreferrer" href="<?php echo esc_url($google); ?>" class="fa-on cneoa p-rel" itemprop="sameAs">
			<span class="screen-reader-text">Google</span>
		</a>
	</li>
	<?php endif; ?>
</ul>