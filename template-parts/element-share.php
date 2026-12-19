<?php
/**
 * Template part for displaying share buttons.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */
?>

<button id="share-control" title="Share this" class="tar-icon bw share-anchor bshads tar-share-inline pads-5 ctrol-marg o text-center inline-block-me bnew cwhite" itemprop="potentialAction" itemscope itemtype="https://schema.org/ShareAction" aria-haspopup="dialog" aria-controls="share-dialog">
	<span id="gshare" class="" tabindex="0"><?php echo do_shortcode('[ic icon="share" class="font-1_2"][/ic]'); ?></span>
	<span class="screen-reader-text">Share Block</span>
</button>

<dialog id="share-dialog" class="tar-options bcyan animated pads-1r inline-radius-more slideInUp fadeIn" role="dialog" aria-modal="true">
	<!-- Describe the CreativeWork being shared for the ShareAction microdata -->
	<div itemscope itemtype="https://schema.org/CreativeWork" itemprop="object" style="display:none;" class="sr-only">
		<meta itemprop="url" content="<?php echo esc_url( get_permalink() ); ?>" />
		<meta itemprop="name" content="<?php echo esc_attr( get_the_title() ); ?>" />
	</div>

	<div id="dis-share" onclick="document.getElementById('share-dialog').close();" class="cwhite p-abs fw text-center square-me" style="right: 4px; top:0; width: 1.2rem; cursor: pointer">
		<?php echo do_shortcode('[ic icon="close" class="font-1_2 pads"][/ic]'); 			?>
	</div>
	<div class="tar-translate-container p-rel pads-1r share-neo bwhite inline-radius-more">
		<div class="share-title h5 text-center">Share in a Post</div>
		<hr class="vhr mb-2" style="margin-bottom: .2rem;">
		<div class="flex-me justify-content-between">
			<a href="https://www.facebook.com/sharer/sharer.php?u=&t=" title="Share on Facebook" target="_blank" onclick="window.open('https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(document.URL) + '&t=' + encodeURIComponent(document.URL)); return false;" class="sh-block bw block-me o square-me cwhite sh-block-fb mr-1 mb-1" rel="noopener noreferrer nofollow" >
				<?php echo do_shortcode('[ic icon="brand-facebook" class="font-1_5"][/ic]'); ?>
			</a>
			<a href="https://www.threads.net/intent/post" title="Share on Threads" target="_blank" onclick="window.open('https://www.threads.net/intent/post?url=' + encodeURIComponent(document.URL) + '&text=' + encodeURIComponent(document.title)); return false;" class="sh-block bw block-me o square-me cwhite sh-block-threads bblack mr-1 mb-1" rel="noopener noreferrer nofollow" >
				<?php echo do_shortcode('[ic icon="brand-threads" class="font-1_5"][/ic]'); ?>
			</a>
			<a href="https://bsky.app/intent/compose?text=" title="Share on Bluesky" target="_blank" onclick="window.open('https://bsky.app/intent/compose?text=' + encodeURIComponent(document.title + ' ' + document.URL)); return false;" class="sh-block bw block-me o square-me cwhite sh-block-bluesky bblue mr-1 mb-1" rel="noopener noreferrer nofollow" >
				<?php echo do_shortcode('[ic icon="brand-bluesky" class="font-1_5"][/ic]'); ?>
			</a>
			<a href="https://www.linkedin.com/sharing/share-offsite/?url=" title="Share on LinkedIn" target="_blank" onclick="window.open('https://www.linkedin.com/sharing/share-offsite/?url=' + encodeURIComponent(document.URL)); return false;" class="sh-block bw block-me o square-me cwhite sh-block-linkedin bdeepblue mr-1 mb-1" rel="noopener noreferrer nofollow" >
				<?php echo do_shortcode('[ic icon="brand-linkedin" class="font-1_5"][/ic]'); ?>
			</a>
			<a href="mailto:?subject=&body=:%20" target="_blank" title="Send email" onclick="window.open('mailto:?subject=' + encodeURIComponent(document.title) + '&body=' +  encodeURIComponent(document.URL)); return false;" class="sh-block bw block-me o square-me cwhite sh-block-ml mb-1" rel="noopener" >
				<?php echo do_shortcode('[ic icon="email" class="font-1_5"][/ic]'); ?>
			</a>
		</div>
	</div>
</dialog>
<script>
document.addEventListener('DOMContentLoaded', function() {
	var shareBtn = document.getElementById('share-control');
	var shareDialog = document.getElementById('share-dialog');
	if (shareBtn && shareDialog && typeof shareDialog.showModal === 'function') {
		shareBtn.addEventListener('click', function() {
			shareDialog.showModal();
		});
		shareBtn.addEventListener('keydown', function(e) {
			if (e.key === 'Enter' || e.key === ' ') {
				e.preventDefault();
				shareDialog.showModal();
			}
		});
	}
});
</script>