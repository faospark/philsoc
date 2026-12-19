<li class="tal-item mb-2 col-md-6 col-lg-4" itemprop="dataFeedElement" itemscope itemtype="https://schema.org/DataFeedItem">
	<div <?php post_class(); ?>>
		<?php if ('post' === get_post_type()) : ?>
			<div class="tal-item-h bg-alicehf">
				<?php philsoc_posted_on('archive'); // was philsoc_archive_posted_on() 
				?>
			</div><!-- .entry-meta -->
		<?php endif; ?>
		<a class="center-g full-me ovfh p-rel" style="height: 180px;background-color: #0a3a54" href="<?php echo esc_url(get_permalink(), 'philsoc'); ?>">
			<?php if (has_post_thumbnail()) { ?>
				<figure class=" p-abs">
					<?php the_post_thumbnail('full', ['class' => 'lozad', 'loading' => 'lazy']); ?>
				</figure>
			<?php } else { ?>
				<div class="feed-bg" style="width: 100%; height: 200px; background-color: #0a3a54"><span class="sr-only"><?php the_title(); ?></span></div>
			<?php } ?>
		</a>
		<h4 class="mars-o block-me p-rel tf tfa entry-archive font-w-400 font-1 ovfh bg-alicehf cnbl" itemprop="name"><a class="fa-on cnbl inline-block-me ovfh" itemprop="url" href="<?php the_permalink() ?>">hfjsdfsdfs<?php the_title(); ?>
				<div class="square p-abs bblue cwhite center-g o feed-icon-c">
					<span class="bw full-me o text-center">
						<?php
						$icon = 'push-pin'; // default icon
						if (has_post_format('status')) {
							$icon = 'campaign';
						} elseif (has_post_format('link')) {
							$icon = 'link';
						} elseif (has_post_format('quote')) {
							$icon = 'bookmark';
						} elseif (has_post_format('image')) {
							$icon = 'image';
						}
						echo do_shortcode('[ic icon="' . esc_attr($icon) . '" class="font-i feed-icon"][/ic]');
						?>
					</span>
				</div>
			</a></h4>
		<div class="entry-content hide-me screen-reader-text" itemprop="description">
			<?php the_excerpt(); ?>
		</div><!-- .entry-content -->
		<footer class="tal-item-f inline-block-me bg-alicehf">
			<?php philsoc_entry_footer('archive'); // was philsoc_archive_entry_footer() 
			?>
		</footer><!-- .entry-footer -->
	</div><!-- .entry-header -->
</li>