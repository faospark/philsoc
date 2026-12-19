<search class="widget_search">
	<form role="search" method="get" class="search-form dflex pads-o" action="<?php echo esc_html(home_url('/', 'https')); ?>">
		<label for="psm-search" class="sr-only"><?php echo _x('Search for:', 'label', 'philsoc') ?> </label>
		<div class="center-g bblusky cwhite square" style="width:3rem">
			<svg class="icon icon-search font-1_5 " aria-hidden="true">
				<use xlink:href="#icon-search"></use>
			</svg>
		</div>
		<input id="psm-search" class="search-field" name="s" placeholder="<?php echo esc_attr_x('Search powered by Google', 'placeholder', 'philsoc') ?>" title="<?php echo esc_attr_x('Search for:', 'label', 'philsoc') ?>" type="search" value="<?php echo get_search_query() ?>" />
		<input type="submit" class="search-submit sr-only" value="<?php echo esc_attr_x('Search', 'submit button', 'philsoc') ?>" />
	</form>
</search>