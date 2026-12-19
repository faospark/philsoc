/**
 * PSM Theme Front-End Script (native vanilla JS).
 * Replaces bundled Pace.js, Smooth Scroll polyfill, Lozad.js, WOW.js, Waves.js,
 * and Chrome 80 SameSite cookie hack.
 */
(function (window, document) {
	'use strict';

	/* Lazy YouTube embeds (.yep-youtube) */
	function yepThumb(id) {
		var thumb = document.body.clientWidth > 640 ? 'maxresdefault.jpg' : 'hqdefault.jpg';
		return (
			'<img loading="lazy" decoding="async" src="https://i.ytimg.com/vi/' +
			encodeURIComponent(id) +
			'/' +
			thumb +
			'" alt="">' +
			'<p class="yepPlayButton"><svg height="100%" viewBox="0 0 68 48" width="100%" aria-hidden="true">' +
			'<path class="ytp-large-play-button-bg" d="M66.52,7.74c-0.78-2.93-2.49-5.41-5.42-6.19C55.79,.13,34,0,34,0S12.21,.13,6.9,1.55C3.97,2.33,2.27,4.81,1.48,7.74C0.06,13.05,0,24,0,24s0.06,10.95,1.48,16.26c0.78,2.93,2.49,5.41,5.42,6.19C12.21,47.87,34,48,34,48s21.79-0.13,27.1-1.55c2.93-0.78,4.64-3.26,5.42-6.19C67.94,34.95,68,24,68,24S67.94,13.05,66.52,7.74z" fill="#212121" fill-opacity="0.8"></path>' +
			'<path d="M 45,24 27,14 27,34" fill="#fff"></path></svg></p>'
		);
	}

	function yepIframe() {
		var iframe = document.createElement('iframe');
		var host = this.dataset.nocookie === '1' ? 'youtube-nocookie' : 'youtube';
		var controls = this.dataset.controls === '0' ? '&controls=0' : '';
		var start = parseInt(this.dataset.start, 10) > 0 ? '&start=' + parseInt(this.dataset.start, 10) : '';
		iframe.setAttribute('src', 'https://www.' + host + '.com/embed/' + encodeURIComponent(this.dataset.id) + '?autoplay=1' + controls + start);
		iframe.setAttribute('loading', 'lazy');
		iframe.setAttribute('frameborder', '0');
		iframe.setAttribute('allowfullscreen', '1');
		iframe.setAttribute('allow', 'accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture');
		this.parentNode.replaceChild(iframe, this);
	}

	function initYoutubeEmbeds() {
		var nodes = document.getElementsByClassName('yep-youtube');
		for (var i = 0; i < nodes.length; i++) {
			var src = nodes[i];
			var div = document.createElement('div');
			if (src.dataset.nocookie === '1') div.setAttribute('data-nocookie', '1');
			if (src.dataset.controls === '0') div.setAttribute('data-controls', '0');
			if (parseInt(src.dataset.start, 10) > 0) div.setAttribute('data-start', src.dataset.start);
			div.setAttribute('data-id', src.dataset.id);
			div.innerHTML = yepThumb(src.dataset.id);
			div.addEventListener('click', yepIframe);
			src.appendChild(div);
		}
	}

	/* Search toggle (exposed for onclick="myToggleSearch()" in element-navfeatures.php) */
	window.myToggleSearch = function () {
		var searchTog = document.getElementById('search-tog');
		var searchBtn = document.getElementById('nav-search');
		if (!searchTog) return;
		var isOpen = searchTog.classList.toggle('v-on');
		if (searchBtn) searchBtn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
		if (isOpen) {
			var input = searchTog.querySelector('input[type="search"], input[name="s"]');
			if (input) input.focus();
		}
	};

	function initNavigation() {
		var nav = document.getElementById('site-navigation');
		var navIcons = document.querySelectorAll('.psm-navicon');
		var toplink = document.getElementById('toplink');
		var mq = window.matchMedia('(min-width: 972px)');

		function setNavOpen(open) {
			if (!nav) return;
			nav.classList.toggle('on-nav-con', open);
			navIcons.forEach(function (el) {
				el.setAttribute('aria-expanded', open ? 'true' : 'false');
			});
		}

		function updateMenuState() {
			if (!nav) return;
			var subMenus = document.querySelectorAll('.sub-menu');
			if (mq.matches) {
				nav.classList.remove('animated', 'on-nav-con', 'slideInRight');
				navIcons.forEach(function (el) {
					el.setAttribute('aria-expanded', 'false');
				});
				subMenus.forEach(function (el) {
					el.classList.remove('slideInLeft');
				});
			} else {
				nav.classList.add('animated');
				subMenus.forEach(function (el) {
					el.classList.add('animated', 'slideInLeft');
					el.classList.remove('navslideInUp');
				});
			}
		}

		function updateTopLink() {
			if (!toplink) return;
			var scrolled = (window.scrollY || document.documentElement.scrollTop) > 20;
			toplink.classList.toggle('active', scrolled);
		}

		if (nav) {
			navIcons.forEach(function (el) {
				el.setAttribute('aria-expanded', 'false');
				el.addEventListener('click', function () {
					setNavOpen(!nav.classList.contains('on-nav-con'));
				});
			});
		}

		document.addEventListener('keydown', function (e) {
			if (e.key !== 'Escape') return;
			var searchTog = document.getElementById('search-tog');
			if (searchTog && searchTog.classList.contains('v-on')) {
				searchTog.classList.remove('v-on');
				var searchBtn = document.getElementById('nav-search');
				if (searchBtn) searchBtn.setAttribute('aria-expanded', 'false');
			}
			if (nav && nav.classList.contains('on-nav-con')) {
				setNavOpen(false);
			}
		});

		updateMenuState();
		updateTopLink();
		window.addEventListener('resize', updateMenuState, { passive: true });
		window.addEventListener('scroll', updateTopLink, { passive: true });

		/* Keyboard focus & touch support for submenus */
		var container = document.getElementById('site-nav-c');
		if (!container) return;
		var menu = container.querySelector('ul, menu');
		if (!menu) return;

		menu.setAttribute('aria-expanded', 'false');
		menu.classList.add('nav-menu');

		function toggleFocus() {
			var self = this;
			while (self && self.classList && !self.classList.contains('nav-menu')) {
				if (self.tagName && self.tagName.toLowerCase() === 'li') {
					self.classList.toggle('focus');
				}
				self = self.parentElement;
			}
		}

		var links = menu.getElementsByTagName('a');
		for (var i = 0; i < links.length; i++) {
			links[i].addEventListener('focus', toggleFocus, true);
			links[i].addEventListener('blur', toggleFocus, true);
		}

		if ('ontouchstart' in window) {
			var parents = container.querySelectorAll('.menu-item-has-children > a, .page_item_has_children > a');
			parents.forEach(function (link) {
				link.addEventListener('touchstart', function (e) {
					var li = this.parentNode;
					if (li.classList.contains('focus')) {
						li.classList.remove('focus');
					} else {
						e.preventDefault();
						Array.prototype.forEach.call(li.parentNode.children, function (sibling) {
							if (sibling !== li) sibling.classList.remove('focus');
						});
						li.classList.add('focus');
					}
				}, { passive: false });
			});
		}
	}

	/* Lightweight top loading bar (reuses existing .pace .pace-progress CSS, no XHR/history monkey-patching) */
	function initLoadBar() {
		if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
		var wrap = document.createElement('div');
		wrap.className = 'pace pace-active';
		wrap.setAttribute('aria-hidden', 'true');
		var bar = document.createElement('div');
		bar.className = 'pace-progress';
		bar.style.transition = 'transform 250ms ease-out, opacity 200ms ease-out';
		bar.style.transform = 'translate3d(15%, 0, 0)';
		wrap.appendChild(bar);
		document.body.insertBefore(wrap, document.body.firstChild);

		function finish() {
			bar.style.transform = 'translate3d(100%, 0, 0)';
			setTimeout(function () {
				bar.style.opacity = '0';
				setTimeout(function () {
					wrap.className = 'pace pace-inactive';
				}, 220);
			}, 180);
		}

		requestAnimationFrame(function () {
			bar.style.transform = 'translate3d(70%, 0, 0)';
		});

		if (document.readyState === 'complete') {
			finish();
		} else {
			window.addEventListener('load', finish, { once: true });
		}

		document.addEventListener('click', function (e) {
			if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
			var a = e.target.closest && e.target.closest('a[href]');
			if (!a || a.target === '_blank' || a.hasAttribute('download')) return;
			if (a.hostname !== window.location.hostname) return;
			if (a.pathname === window.location.pathname && a.hash) return;
			wrap.className = 'pace pace-active';
			bar.style.opacity = '1';
			bar.style.transform = 'translate3d(0%, 0, 0)';
			requestAnimationFrame(function () {
				bar.style.transform = 'translate3d(65%, 0, 0)';
			});
		});
	}

	function boot() {
		initLoadBar();
		initYoutubeEmbeds();
		initNavigation();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})(window, document);
