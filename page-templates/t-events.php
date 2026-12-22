<?php
/**
 * Template Name: PSM Events
 * Full events layout with Convention-first 3-column row, dark-backed convention archive, and Regional Chapters.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */

get_header();

$theme_uri = get_template_directory_uri();

$conventions = array(
	array('num' => '55', 'url' => home_url('/psm-55/')),
	array('num' => '54', 'url' => home_url('/psm-54/')),
	array('num' => '53', 'url' => home_url('/psm-53/')),
	array('num' => '52', 'url' => home_url('/psm-52/')),
	array('num' => '51', 'url' => home_url('/psm-51/')),
	array('num' => '50', 'url' => home_url('/psm-50/')),
	array('num' => '49', 'url' => home_url('/psm-49/')),
	array('num' => '48', 'url' => home_url('/psm-48/')),
	array('num' => '47', 'url' => home_url('/psm-47/')),
	array('num' => '46', 'url' => home_url('/psm-46/')),
	array('num' => '45', 'url' => home_url('/psm-45/')),
	array('num' => '44', 'url' => home_url('/psm-44/')),
	array('num' => '43', 'url' => home_url('/psm-43/')),
	array('num' => '42', 'url' => home_url('/psm-42/')),
	array('num' => '41', 'url' => home_url('/psm-41/')),
	array('num' => '40', 'url' => home_url('/psm-40/')),
	array('num' => '37', 'url' => home_url('/psm-37/')),
);

$chapters = array(
	array('name' => 'Visayas',        'color' => '#4b5582', 'url' => 'https://www.facebook.com/PSMVisayasRegionalChapter'),
	array('name' => 'Mindanao',       'color' => '#1e6e9c', 'url' => 'https://www.facebook.com/psmmindanao'),
	array('name' => 'Northern Luzon', 'color' => '#2b1654', 'url' => 'https://www.facebook.com/PSMNorthLuzon'),
	array('name' => 'Bicol',          'color' => '#66401e', 'url' => 'https://www.facebook.com/PSMBicol'),
);
?>
<main id="main" class="site-main full-me full-canvas p-rel">
	<?php while (have_posts()) : the_post(); ?>
		<?php if (current_user_can('edit_post', get_the_ID()) && ($edit_url = get_edit_post_link(get_the_ID()))) : ?>
			<a
				href="<?php echo esc_url($edit_url); ?>"
				class="p-abs bdeepblue cwhite bords-pill cshads pads-b fs-sm fw-600 z-3"
				style="top:1rem;right:1rem;text-decoration:none;"
			>
				Edit Page
			</a>
		<?php endif; ?>

		<!-- Hero Header -->
		<header class="entry-header full-me bc-newheader ccondteal p-rel z-2">
			<div class="padding text-center max-680 center-me">
				<h1 class="font-2_5 fw-700 mb-2"><?php the_title(); ?></h1>
				<p class="op-90 lh-relaxed mars-o">Explore PSM Cluster Symposia, Annual Scientific Conventions, and Regional Chapters across the Philippines.</p>
			</div>
		</header>

		<div class="tar-limits">
			<!-- Convention-first 3-Column Row -->
			<section class="tar-event-map dflex full-me">
				<div class="f-1 p-rel pads-2r text-center ovfh bfade-blue panel-effect">
					<div class="c-h-normal o c3 center-me">
						<img height="118" width="128" loading="eager" decoding="async" src="<?php echo esc_url(home_url('/x-container/uploads/2026/04/psm55logo-transparency-ne.png')); ?>" alt="PSM National Convention">
					</div>
					<h2 class="font-1_2 fw-400 mt-1 mb-2">National Convention</h2>
					<a href="<?php echo esc_url(home_url('/convention/')); ?>" class="inline-block-me inline-radius-more bw cshads psm51blue cwhite pads-b font-d8" style="text-decoration:none;">Convention</a>
				</div>
				<div class="f-1 p-rel pads-2r text-center ovfh bsubtle panel-effect">
					<div class="c-h-normal o c1 center-me">
						<img height="128" width="128" loading="lazy" decoding="async" src="<?php echo esc_url($theme_uri . '/images/2017-cluster-1-icon.png'); ?>" alt="Cluster 1 Symposium">
					</div>
					<h2 class="font-1_2 fw-400 mt-1 mb-2">Cluster 1 Symposium</h2>
					<a href="<?php echo esc_url(home_url('/cluster-symposia/cluster-one/')); ?>" class="inline-block-me inline-radius-more bw cshads psm51blue cwhite pads-b font-d8" style="text-decoration:none;">Cluster 1 Posts</a>
				</div>
				<div class="f-1 p-rel pads-2r text-center ovfh balice panel-effect">
					<div class="c-h-normal o c2 center-me">
						<img height="128" width="128" loading="lazy" decoding="async" src="<?php echo esc_url($theme_uri . '/images/2017-cluster-2-icon.png'); ?>" alt="Cluster 2 Symposium">
					</div>
					<h2 class="font-1_2 fw-400 mt-1 mb-2">Cluster 2 Symposium</h2>
					<a href="<?php echo esc_url(home_url('/cluster-symposia/cluster-two/')); ?>" class="inline-block-me inline-radius-more bw cshads psm51blue cwhite pads-b font-d8" style="text-decoration:none;">Cluster 2 Posts</a>
				</div>
			</section>

			<!-- Previously Hosted Convention Pages (Exact News/Archive Card Markup) -->
			<section class="full-me pads-2r bsubtle" aria-labelledby="heading-conventions">
				<h2 id="heading-conventions" class="font-1_5 fw-400 ccondteal mb-3 mars-o">Previously Hosted Convention Pages</h2>
				<ul class="tar-home-news d-grid grid-12 g-3-columns gap-2 list-o mars-o pads-o">
					<?php foreach ($conventions as $conv) : ?>
						<?php
						$conv_slug  = 'psm-' . $conv['num'];
						$conv_page  = get_page_by_path('psm-events/' . $conv_slug);
						if (!$conv_page) {
							$conv_page = get_page_by_path($conv_slug);
						}
						if (!$conv_page) {
							$matches = get_posts(array(
								'name'           => $conv_slug,
								'post_type'      => array('page', 'post'),
								'post_status'    => 'publish',
								'posts_per_page' => 1,
							));
							$conv_page = $matches ? $matches[0] : null;
						}
						$conv_url   = $conv_page ? get_permalink($conv_page->ID) : $conv['url'];
						$conv_title = $conv_page ? get_the_title($conv_page->ID) : 'PSM ' . $conv['num'] . ' Annual Convention';
						$conv_thumb = ($conv_page && has_post_thumbnail($conv_page->ID)) ? get_the_post_thumbnail_url($conv_page->ID, 'medium') : '';
						?>
						<li class="tal-item dshads mb-2">
							<div>
								<div class="tal-item-h bg-alicehf">
									Annual Convention
								</div>
								<a class="center-g full-me ovfh p-rel" style="height:180px;background-color:#0a3a54;" href="<?php echo esc_url($conv_url); ?>" aria-label="<?php echo esc_attr($conv_title); ?>">
									<?php if ($conv_thumb) : ?>
										<figure class="p-abs">
											<img class="lozad" src="<?php echo esc_url($conv_thumb); ?>" alt="<?php echo esc_attr($conv_title); ?>" loading="lazy" decoding="async">
										</figure>
									<?php else : ?>
										<div class="feed-bg text-center center-b" style="width:100%;height:200px;background-color:#0a3a54;">
											<span class="h1 black-me cwhite">PSM <?php echo esc_html($conv['num']); ?></span>
											<span class="sr-only"><?php echo esc_html($conv_title); ?></span>
										</div>
									<?php endif; ?>
								</a>
								<h3 class="mars-o block-me p-rel tf tfa entry-archive font-w-400 font-1 ovfh bg-alicehf cnbl">
									<a class="fa-on cnbl inline-block-me ovfh" href="<?php echo esc_url($conv_url); ?>">
										<?php echo esc_html($conv_title); ?>
										<div class="square p-abs bblue cwhite center-g o feed-icon-c">
											<span class="bw full-me o text-center fw-700" style="line-height:2.5rem;">
												<?php echo esc_html($conv['num']); ?>
											</span>
										</div>
									</a>
								</h3>
								<footer class="tal-item-f inline-block-me bg-alicehf">
									<a href="<?php echo esc_url($conv_url); ?>">View Page &rarr;</a>
								</footer>
							</div>
						</li>
					<?php endforeach; ?>
				</ul>
			</section>

			<!-- Regional Chapters -->
			<section class="full-me" aria-labelledby="heading-chapters">
				<div class="bwhite pads-1r">
					<h2 id="heading-chapters" class="font-1_5 fw-400 ccondteal mars-o">Regional Chapters&rsquo; Annual Meeting Dates</h2>
				</div>
				<div class="bsubtle pads-2r">
					<div class="dflex fgap-2">
						<?php foreach ($chapters as $chapter) : ?>
							<a
								href="<?php echo esc_url($chapter['url']); ?>"
								target="_blank"
								rel="noopener noreferrer"
								class="f-1 feed-bg cwhite center-g text-center font-1_2 fw-400 bords-5 cshads"
								style="background-color:<?php echo esc_attr($chapter['color']); ?>;border:10px solid white;min-height:140px;padding:2rem 1rem;text-decoration:none;min-width:180px;"
							>
								<?php echo esc_html($chapter['name']); ?>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		</div>

	<?php endwhile; ?>
</main><!-- #main -->
<?php get_footer(); ?>
