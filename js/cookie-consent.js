(function () {
	'use strict';
	var KEY = 'psm_cookie_consent';

	function readChoice() {
		try {
			return window.localStorage.getItem(KEY);
		} catch (e) {
			return null;
		}
	}

	function saveChoice(value) {
		try {
			window.localStorage.setItem(KEY, value);
		} catch (e) {}
	}

	function enableAnalytics() {
		if (typeof window.psmLoadAnalytics === 'function') {
			window.psmLoadAnalytics();
		}
	}

	function buildBanner() {
		var el = document.createElement('div');
		el.id = 'psm-cookie-banner';
		el.className = 'psm-cookie-banner';
		el.setAttribute('role', 'dialog');
		el.setAttribute('aria-label', 'Cookie preferences');
		el.innerHTML =
			'<p class="psm-cookie-text">We use optional analytics cookies to understand site traffic. You can accept or decline them at any time.</p>' +
			'<div class="psm-cookie-actions">' +
			'<button type="button" class="psm-cookie-btn" data-consent="declined">Decline</button>' +
			'<button type="button" class="psm-cookie-btn" data-consent="accepted">Accept</button>' +
			'</div>';

		el.addEventListener('click', function (e) {
			var btn = e.target.closest('button[data-consent]');
			if (!btn) return;
			var choice = btn.getAttribute('data-consent');
			saveChoice(choice);
			el.hidden = true;
			if (choice === 'accepted') enableAnalytics();
			document.dispatchEvent(new CustomEvent('psm:consent', { detail: choice }));
		});

		document.body.appendChild(el);
		return el;
	}

	function init() {
		var choice = readChoice();
		if (choice === 'accepted') {
			enableAnalytics();
			return;
		}
		if (choice === 'declined') {
			return;
		}
		buildBanner();
	}

	window.psmOpenCookieSettings = function () {
		var existing = document.getElementById('psm-cookie-banner');
		if (existing) {
			existing.hidden = false;
			return;
		}
		buildBanner();
	};

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
