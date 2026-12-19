<?php

/**
 * Template part for displaying archive pages.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */
?>
<li class="tal-item dshads mb-2 " itemprop="dataFeedElement" itemscope itemtype="https://schema.org/DataFeedItem">
	<div <?php post_class(); ?>>
		<?php if ('post' === get_post_type()) : ?>
			<div class="tal-item-h bg-alicehf">
				<?php philsoc_posted_on('archive'); // was philsoc_archive_posted_on() 
				?>
			</div><!-- .entry-meta -->
		<?php endif; ?>
		<a class="center-g full-me ovfh p-rel" style="height: 180px;background-color: #0a3a54" href="<?php echo esc_url(get_permalink(), 'philsoc'); ?>" aria-label="<?php the_title(); ?>">
			<?php if (has_post_thumbnail()) { ?>
				<figure class=" p-abs">
					<?php 
					global $wp_query;
					$is_first_post = ($wp_query->current_post === 0);
					$attributes = ['class' => 'lozad'];

					if ($is_first_post) {
						$attributes['fetchpriority'] = 'high';
						$attributes['loading'] = 'eager';
					} else {
						$attributes['loading'] = 'lazy';
					}

					the_post_thumbnail('medium', $attributes);
					?>
				</figure>
			<?php } else { ?>
				<div class="feed-bg text-center center-b" style="width: 100%; height: 200px; background-color: #0a3a54">
					<span class="h1 black-me">PSM</span><span class="sr-only"><?php the_title(); ?></span></div>
			<?php } ?>
		</a>
		<h3 class="mars-o block-me p-rel tf tfa entry-archive font-w-400 font-1 ovfh bg-alicehf cnbl" itemprop="name"><a class="fa-on cnbl inline-block-me ovfh" itemprop="url" href="<?php the_permalink() ?>"><?php the_title(); ?>
				<div class="square p-abs bblue cwhite center-g o feed-icon-c">
					<span class="bw full-me o text-center">
						<?php
						// Map post formats to their corresponding icons
						$post_format_icons = [
							'status' => 'campaign',
							'link' => 'link',
							'quote' => 'bookmark',
							'image' => 'image',
						];

						// Get the current post format
						$post_format = get_post_format();

						// Determine the icon based on the post format, or use a default icon
						$icon = $post_format_icons[$post_format] ?? 'push-pin';

						// Output the corresponding shortcode
						echo do_shortcode("[ic icon=\"$icon\" class=\"font-i feed-icon\"]");
						?>
					</span>
				</div>
			</a></h3>
		<div class="entry-content hide-me screen-reader-text" itemprop="description">
			<?php the_excerpt(); ?>
		</div><!-- .entry-content -->
		<footer class="tal-item-f inline-block-me bg-alicehf">
			<?php philsoc_entry_footer('archive'); // was philsoc_archive_entry_footer() 
			?>
		</footer><!-- .entry-footer -->
	</div><!-- .entry-header -->
</li><!-- #post-## -->