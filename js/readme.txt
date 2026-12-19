how to combine javascript

uglifyjs --compress --mangle --output {filename}.min.js -- {filename}.js
analyze-css --url https://www.philsocmicro.org/x-container/themes/tardigrade/css/tar-ps-prime.css --ignore-ssl-errors -p
uglifyjs --mangle --output tarmaster.js -- slick.js wow.js loadCSS.js superfish.js jquery.sonar-min.js
uglifyjs --mangle --compress --beautify --output tarmaster.js -- loadCSS.js slick.js wow.js pace.js superfish.js waves.js lozad.js tardigrade-site.js
uglifyjs --mangle --compress --beautify --output tar-es.js -- loadCSS.js pace.js umbrella.js lozad.js waves.js wow.js smooth-scroll.js yep.js v-tar.js samesitefix.js
uglifyjs --mangle --compress --beautify --output tar-es.js -- pace.js lozad.js waves.js wow.js smooth-scroll.js yep.js v-tar.js samesitefix.js


<script>
    function loadFont(fontName,woffUrl,woff2Url,onlyLoadFontOnSecondPageload){var nua=navigator.userAgent;var noSupport=!window.addEventListener||(nua.match(/(Android (2|3|4.0|4.1|4.2|4.3))|(Opera (Mini|Mobi))/)&&!nua.match(/Chrome/));if(noSupport){return}
        var loSto={};try{loSto=localStorage||{}}catch(ex){}
        var localStoragePrefix='x-font-'+fontName;var localStorageUrlKey=localStoragePrefix+'url';var localStorageCssKey=localStoragePrefix+'css';var storedFontUrl=loSto[localStorageUrlKey];var storedFontCss=loSto[localStorageCssKey];var styleElement=document.createElement('style');styleElement.rel='stylesheet';document.head.appendChild(styleElement);if(storedFontCss&&(storedFontUrl===woffUrl||storedFontUrl===woff2Url)){styleElement.textContent=storedFontCss}else{var url=(woff2Url&&supportsWoff2())?woff2Url:woffUrl;var request=new XMLHttpRequest();request.open('GET',url);request.onload=function(){if(request.status>=200&&request.status<400){loSto[localStorageUrlKey]=url;loSto[localStorageCssKey]=request.responseText;if(!onlyLoadFontOnSecondPageload){styleElement.textContent=request.responseText}}};request.send()}
        function supportsWoff2(){if(!window.FontFace){return!1}
            var f=new FontFace('t','url("data:application/font-woff2,") format("woff2")',{});var p=f.load();try{p.then(null,function(){})}catch(e){}
            return f.status==='loading'}}
</script>
https://download.jetbrains.com/webide/PhpStorm-2019.2.4-jbr8.exe
https://download.jetbrains.com/webide/PhpStorm-2019.2.5-jbr8.exe

<script>loadFont('faldnew2', '<?php echo get_template_directory_uri(); ?>/fonts/fonts-woff.css', '<?php echo get_template_directory_uri(); ?>/fonts/fonts-woff2.css')</script>
// function VhasClass(el, className)
// {
// 	if (el.classList)
// 		return el.classList.contains(className);
// 	return !!el.className.match(new RegExp('(\\s|^)' + className + '(\\s|$)'));
// }

function VaddClass(el, className)
{
	if (el.classList)
		el.classList.add(className)
	else if (!hasClass(el, className))
		el.className += " " + className;
}

function VremoveClass(el, className)
{
	if (el.classList)
		el.classList.remove(className)
	else if (hasClass(el, className))
	{
		var reg = new RegExp('(\\s|^)' + className + '(\\s|$)');
		el.className = el.className.replace(reg, ' ');
	}
}
var el = document.querySelector('.sub-menu'),
	al = document.getElementById('#site-navigation');

if (window.matchMedia("(min-width: 972px)").matches) {
	VaddClass(el, 'animated');
	VaddClass(el, 'navslideInUp');
	VremoveClass(el, 'slideInLeft');
}
if (window.matchMedia("(max-width: 971px)").matches) {
	VaddClass(el, 'animated');
	VaddClass(el, 'slideInLeft');
	VaddClass(al, 'animated');
}
window.onresize(function () {
	if (window.matchMedia("(min-width: 972px)").matches) {
		/* The viewport is less than, or equal to, 700 pixels wide */
		VremoveClass(al, 'animated');
		VremoveClass(al, 'on-nav-con');
		VremoveClass(al, 'slideInRight');
		VremoveClass(el, 'slideInLeft');
		VaddClass(el, 'navslideInUp');

	}
	if (window.matchMedia("(max-width: 971px)").matches) {
		/* The viewport is less than, or equal to, 700 pixels wide */
		VremoveClass(al, 'animated');
		VremoveClass(el, 'navslideInUp');
		VaddClass(el, 'slideInLeft');
	}
});
