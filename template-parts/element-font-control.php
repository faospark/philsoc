<?php
/**
 * Template part for displaying font size control buttons.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */
?>
<div id="font-control" class="font-control inline-me bshads" itemscope itemtype="https://schema.org/WebPageElement" itemid="#font-control">
	<meta itemprop="name" content="Font Size Control">
	<meta itemprop="description" content="Accessibility tool to increase or decrease text size">
	<button onclick="increaseFontSize()" id="incfont" class="fc-toggle incfont inline-block-me cwhite bneot4 mars-o bw text-right" title="Increase Text Size" rel="nofollow" itemprop="increaseFontSizeAction"><?php echo do_shortcode('[ic icon="text-increase" class="font-1"][/ic]'); ?></button><button onclick="decreaseFontSize()" id="decfont" class="fc-toggle decfont inline-block-me cwhite bneot4 mars-o bw text-left" title="Decrease Text Size" rel="nofollow" itemprop="decreaseFontSizeAction"><?php echo do_shortcode('[ic icon="text-decrease" class="font-1"][/ic]'); ?></button>
</div>
<script>
	var min = 16,
		max = 52; // font-size limits in px
	var lineRatio = 1.45; // desired line-height as a unitless multiplier (proportional)

	function applyFontAndLineHeight(el, px) {
		el.style.fontSize = px + 'px';
		// unitless line-height scales automatically with font-size, keeping proper proportion
		el.style.lineHeight = lineRatio;
	}

	function increaseFontSize() {
		var elems = document.querySelectorAll('.tar-post-zoom');
		elems.forEach(function(el) {
			// get computed font-size (handles not-only-inline styles)
			var current = parseFloat(window.getComputedStyle(el).fontSize) || 16;
			var next = Math.min(max, Math.round(current) + 1);
			applyFontAndLineHeight(el, next);
		});
	}

	function decreaseFontSize() {
		var elems = document.querySelectorAll('.tar-post-zoom');
		elems.forEach(function(el) {
			var current = parseFloat(window.getComputedStyle(el).fontSize) || 16;
			var next = Math.max(min, Math.round(current) - 1);
			applyFontAndLineHeight(el, next);
		});
	}

	// Optional: keyboard support for the buttons
	document.getElementById('incfont').addEventListener('keydown', function(e) {
		if (e.key === 'Enter' || e.key === ' ') {
			e.preventDefault();
			increaseFontSize();
		}
	});
	document.getElementById('decfont').addEventListener('keydown', function(e) {
		if (e.key === 'Enter' || e.key === ' ') {
			e.preventDefault();
			decreaseFontSize();
		}
	});
</script>