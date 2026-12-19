<nav class="p-rel center-g">
	<span class="screen-reader-text">
		Archive Navigation
	</span>
	<div class="nav-post-container cwhite center-f" style="width: 300px">
		<div>
			<?php if (get_next_posts_link()) {
				next_posts_link('<span class="pads-b"><svg class="icon icon-chevron-left font-1" aria-hidden="true"><use xlink:href="#icon-chevron-left"></use></svg>Older</span>');
			} else {
				echo '<span class="pads-b disabled v-off"><i class="sr-only">No Older</i>< Posts</span>';
			} ?>
		</div>
		<div class="square inline-block-me bdeepblue center-g text-center cwhite o ">
			<?php echo do_shortcode('[ic icon="apps" class="font-i"][/ic]'); ?>
		</div>
		<div>
			<?php if (get_previous_posts_link()) {
				previous_posts_link('<span class="pads-b">Newer<svg class="icon icon-chevron-right font-1" aria-hidden="true"><use xlink:href="#icon-chevron-right"></use></svg></span>');
			} else {
				echo '<span class="pads-b disabled v-off"><i class="sr-only">No Newer</i>Posts ></span>';
			} ?>
		</div>

	</div>
</nav>