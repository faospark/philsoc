<?php

/**
 * Template Name: Prime Homepage
 * Displays New theme with a modular appaach
 *
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */

get_header();
get_template_part('template-parts/content', 'featured');
get_template_part('template-parts/element', 'countdown');
get_template_part('template-parts/content', 'primes'); ?>
<section id="primary" class=" order-1 tar-limits" itemprop="mainEntity" itemscope itemtype="https://schema.org/DataFeed" itemid="post-<?php the_ID(); ?>">
	<span class="hide-me screen-reader-text" itemprop="datePublished"><?php the_date(); ?></span>
	<span class="hide-me screen-reader-text" itemprop="dateModified"><?php the_modified_date(); ?></span>
	<header class="p-rel tar-ps-lh pads-1r panel-e-t ovfh mb-2">
		<div class="square mars-o center-g bnewblue cwhite o text-center inline-block-me lozad animated rotateIn hide-me">
			<svg class="icon icon-newspaper font-2">
				<use xlink:href="#icon-newspaper"></use>
			</svg>
		</div>
		<h2 class="inline-block-me p-rel pads-o mars-o z-2" style="transform: translateY(10px);">
			Latest Post
		</h2>
		<a class="bw square mars-o cshads tar-sitenews-link inline-me p-rel white-me text-center bporange o inline-block-me lozad animated slideInLeft" href="<?php echo esc_attr(get_permalink(get_option('page_for_posts'))); ?>" title="Site News">
			<span class="hide-me">Read more from archive list of news </span> <svg class="icon icon-chevron-right font-2 " aria-hidden="true">
				<use xlink:href="#icon-chevron-right"></use>
			</svg>
		</a>
	</header>
	<div id="tar-home-news" class="tar-home-news font-d8  tar-limits text-left fhome d-grid grid-12 g-3-columns gap-2 mb-2">
		<?php
		if (false === ($philsoc_latest_post_query = get_transient('latest_featured_home_posts'))) {
			$philsoc_latest_post_query = new WP_Query([
				'post_type'              => 'post',
				'post_status'            => 'publish',
				'posts_per_page'         => 6,
				'no_found_rows'          => true,
				'update_post_term_cache' => false,
				'update_post_meta_cache' => false,
				'showposts=6'
			]);
			set_transient('latest_featured_homero_posts', $philsoc_latest_post_query, 7 * DAY_IN_SECONDS);
		}
		while ($philsoc_latest_post_query->have_posts()) : $philsoc_latest_post_query->the_post();
		?>
		<div class="tal-item mb-2 cnbl dshads" itemprop="dataFeedElement" itemprop="hasPart" itemscope itemtype="https://schema.org/DataFeedItem">
			<?php if ('post' === get_post_type()) : ?>
			<div class="tal-item-h bg-alicehf">
				<?php philsoc_posted_on('archive'); // was philsoc_archive_posted_on() 	?>
			</div><!-- .entry-meta -->
			<?php endif; ?>
			<a class="center-g full-me ovfh p-rel" style="height: 180px;background-color: #0a3a54" href="<?php echo esc_url(get_permalink(), 'philsoc'); ?>">
				<?php if (has_post_thumbnail()) { ?>
				<figure class="p-abs">
					<?php the_post_thumbnail('medium', ['class' => 'lozad', 'loading' => 'lazy']);?>
				</figure>
				<span class="sr-only"><?php the_title(); ?></span>
				<?php } else { ?>
				<div class="feed-bg" style="width: 100%; height: 200px; background-color: #0a3a54"><span class="sr-only"><?php the_title(); ?></span></div>
				<?php } ?>
			</a>
			<h3 class="mars-o block-me p-rel tf tfa entry-archive font-w-400 font-1 ovfh bg-alicehf cnbl " itemprop="name">
				<a class="fa-on cnbl inline-block-me ovfh" itemprop="url" href="<?php the_permalink() ?>"><?php the_title(); ?>
					<div class="square p-abs bblue cwhite center-g o feed-icon-c">
						<span class="bw full-me o text-center">
							<?php
								switch (get_post_format()) {
									case 'status':
										echo do_shortcode('[ic icon="campaign" class="font-i feed-icon"][/ic]');
										break;
									case 'link':
										echo do_shortcode('[ic icon="link" class="font-i feed-icon"][/ic]');
										break;
									case 'quote':
										echo do_shortcode('[ic icon="bookmark" class="font-i feed-icon"][/ic]');
										break;
									case 'image':
										echo do_shortcode('[ic icon="image" class="font-i feed-icon"][/ic]');
										break;
									default:
										echo do_shortcode('[ic icon="push-pin" class="font-i feed-icon"][/ic]');
										break;
								}
								?>
						</span>
					</div>
				</a>
			</h3>
			<div class="entry-content hide-me screen-reader-text" itemprop="description">
				<?php the_excerpt(); ?>
			</div><!-- .entry-content -->
			<footer class="tal-item-f inline-block-me bg-alice cnbl">
				<?php philsoc_entry_footer('archive'); // was philsoc_archive_entry_footer() ?>
			</footer><!-- .entry-footer -->
			<!-- .entry-header -->
		</div><!-- #post-## -->
		<?php endwhile;
		wp_reset_postdata();
		?>
	</div>
</section>
<main id="main" class="site-main tar-limits flex-me full-me">
	<section id="psmevents" class="flex-me full-me">
		<div class="pads-1r col-12 psm51blue panel-e-t ovfh " style="border-radius: 1rem 1rem 0 0 ; ">
			<div class="square bnewblue cwhite o p-rel mr-1" style="display: inline-grid; place-items:center">
				<?php echo do_shortcode('[ic icon=today class="font-i"]'); ?>
			</div>
			<h4 class="inline-block-me cwhite mars-o"><?php bloginfo('name'); ?> Events </h4>
		</div>
		<div class="row mars-o g grid full-me">
			<div class="col-lg-4 p-rel g-m-col3 pads-2r text-center ovfh bsubtle panel-effect">
				<div class="c-h-normal o c1 center-me wow animated fadeIn" data-wow-delay="100ms">
					<img height="128" width="128" loading="lazy" decoding="async" class="animated fadeIn" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/2017-cluster-1-icon.png" alt="cluster1">
				</div>
				<h5>Cluster 1 Symposium</h5>
				<a href="/cluster-symposia/cluster-one/" class="inline-block-me inline-radius-more bw cshads psm51blue cwhite pads-b font-d8">Cluster 1 Posts
				</a>
			</div>
			<div class="col-lg-4 p-rel g-m-col3 pads-2r text-center ovfh balice panel-effect">
				<div class="c-h-normal o c2 center-me wow animated fadeIn" data-wow-delay="200ms">
					<img height="128" width="128" loading="lazy" decoding="async" class="animated fadeIn" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/2017-cluster-2-icon.png" alt="cluster2">
				</div>
				<h5>Cluster 2 Symposium</h5>
				<a href="/cluster-symposia/cluster-two/" class="inline-block-me inline-radius-more bw cshads psm51blue cwhite pads-b font-d8">Cluster 2 Posts
				</a>
			</div>
			<div class="col-lg-4 p-rel g-m-col3 pads-2r text-center ovfh bfade-blue panel-effect">
				<div class="c-h-normal o c3 center-me wow animated fadeIn" data-wow-delay="200ms">
					<img height="118" width="128" loading="lazy" decoding="async" class="animated fadeIn" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/psm55.png" alt="national convention">
				</div>
				<h5>National Convention</h5>
				<a href="https://www.psm.org.ph/convention/" class="inline-block-me inline-radius-more bw cshads psm51blue cwhite pads-b font-d8">Convention
				</a>
			</div>
		</div>
	</section>
</main><!-- #main -->
<?php get_footer(); ?>