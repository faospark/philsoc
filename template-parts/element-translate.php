<?php
/**
 * Template part for displaying translate control buttons.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package psm
 */
?>
<button id="translate-control" title="translate This" class="tar-icon bw bshads translate-anchor tar-translate-inline pads-5 ctrol-marg o text-center inline-block-me bmerc cwhite">
	<span id="gtranslate" tabindex="0"><?php echo do_shortcode('[ic icon="g-translate" class="font-1_2"][/ic]'); ?></span>
	<span class="screen-reader-text">Translate Block</span>
</button>
<div class="tar-options tar-translate btranslate animated slideInUp fadeIn">
	<div id="dis-translate" onclick="dismissTranslate()" class="cwhite p-abs fw bcondteal text-center" style="right: 0; top:0; width: 1.2rem;cursor:pointer">x</div>
	<div class="tar-translate-container p-rel ">
		<div id="google_translate_element">
			<span class="block-me bwhite cteal pads-r" onclick="loadGoogleTranslate(); this.remove();">Load Translations</span>
		</div>
	</div>
</div>
<script>
var TransBox = document.querySelector(".tar-translate"),
	TransButton = document.getElementById('translate-control');

TransButton.addEventListener('mouseup', function() {
	TransBox.classList.toggle('block-me');
});

function dismissTranslate() {
	document.getElementById('dis-translate').parentNode.classList.remove('block-me');
}

function loadGoogleTranslate() {
	var googleTranslateScript = document.createElement('script');
	googleTranslateScript.type = 'text/javascript';
	googleTranslateScript.async = true;
	googleTranslateScript.src = 'https://translate.google.com/translate_a/element.js?cb=googleTranslateElementInit';
	(document.getElementsByTagName('head')[0] || document.getElementsByTagName('body')[0]).appendChild(googleTranslateScript);
}

function googleTranslateElementInit() {
	new google.translate.TranslateElement({
		pageLanguage: 'en',
		includedLanguages: 'ceb,es,ja,ko,id,mg,ms,tl,zh-CN',
		layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
		autoDisplay: true,
	}, 'google_translate_element');

}
</script>