/* Local site search: Lunr runs in the browser against uploads/psm-search/index.json */
(function () {
	'use strict';
	if (!window.lunr || !window.psmSearch) { return; }

	var cfg = window.psmSearch, docs = null, idx = null, loading = null, byId = {};

	function load() {
		if (loading) { return loading; }
		loading = fetch(cfg.indexUrl + '?v=' + encodeURIComponent(cfg.version))
			.then(function (r) { return r.json(); })
			.then(function (data) {
				docs = data;
				docs.forEach(function (d) { byId[d.id] = d; });
				idx = lunr(function () {
					this.ref('id');
					this.field('title', { boost: 10 });
					this.field('body');
					data.forEach(function (d) { this.add(d); }, this);
				});
			});
		return loading;
	}

	function esc(s) {
		return String(s).replace(/[&<>"']/g, function (c) {
			return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
		});
	}

	function search(q) {
		q = q.trim();
		if (!q) { return []; }
		var terms = q.replace(/[^\w\s\u00C0-\uFFFF-]/g, ' ').split(/\s+/).filter(Boolean);
		if (!terms.length) { return []; }
		var hits;
		try {
			hits = idx.query(function (query) {
				terms.forEach(function (t) {
					query.term(t, { boost: 10 });
					query.term(t, { wildcard: lunr.Query.wildcard.TRAILING, boost: 5 });
					if (t.length > 3) { query.term(t, { editDistance: 1 }); }
				});
			});
		} catch (e) { hits = []; }
		return hits.map(function (h) { return byId[h.ref]; });
	}

	function snippet(d, q) {
		var body = d.body || '', i = body.toLowerCase().indexOf(q.toLowerCase().split(/\s+/)[0]);
		var start = Math.max(0, i - 60);
		return (start ? '…' : '') + body.substr(start, 160) + (body.length > start + 160 ? '…' : '');
	}

	/* Dropdown on every search form */
	function bindForm(input) {
		var box = document.createElement('div');
		box.className = 'psm-search-dd';
		box.hidden = true;
		box.setAttribute('role', 'listbox');
		input.parentNode.style.position = input.parentNode.style.position || 'relative';
		input.parentNode.appendChild(box);
		var t;
		function run() {
			var q = input.value;
			load().then(function () {
				var res = search(q).slice(0, 6);
				if (!q.trim()) { box.hidden = true; return; }
				box.innerHTML = res.length ? res.map(function (d) {
					return '<a href="' + esc(d.url) + '" role="option"><strong>' + esc(d.title) + '</strong><small>' + esc(d.type) + '</small></a>';
				}).join('') : '<span>No results</span>';
				box.hidden = false;
			});
		}
		input.addEventListener('focus', load);
		input.addEventListener('input', function () { clearTimeout(t); t = setTimeout(run, 120); });
		document.addEventListener('click', function (e) { if (!box.contains(e.target) && e.target !== input) { box.hidden = true; } });
		input.addEventListener('keydown', function (e) { if (e.key === 'Escape') { box.hidden = true; } });
	}

	/* Full results on search.php (paginated, ?pg=N) */
	var PER_PAGE = 10;

	function getPage() {
		var n = parseInt(new URLSearchParams(location.search).get('pg'), 10);
		return n > 0 ? n : 1;
	}

	function pageList(cur, total) {
		var pages = [], i;
		for (i = 1; i <= total; i++) {
			if (i === 1 || i === total || Math.abs(i - cur) <= 1) { pages.push(i); }
			else if (pages[pages.length - 1] !== '…') { pages.push('…'); }
		}
		return pages;
	}

	function pager(cur, total) {
		if (total < 2) { return ''; }
		function pageUrl(p) {
			var u = new URL(location.href);
			u.searchParams.set('pg', p);
			return esc(u.pathname + u.search);
		}
		var h = '<nav class="psm-pager" aria-label="Search results pages">';
		h += cur > 1 ? '<a href="' + pageUrl(cur - 1) + '" data-pg="' + (cur - 1) + '" rel="prev">← Prev</a>' : '<span class="is-off">← Prev</span>';
		pageList(cur, total).forEach(function (p) {
			h += p === '…' ? '<span class="gap" aria-hidden="true">…</span>' :
				(p === cur ? '<span class="is-cur" aria-current="page">' + p + '</span>' : '<a href="' + pageUrl(p) + '" data-pg="' + p + '">' + p + '</a>');
		});
		h += cur < total ? '<a href="' + pageUrl(cur + 1) + '" data-pg="' + (cur + 1) + '" rel="next">Next →</a>' : '<span class="is-off">Next →</span>';
		return h + '</nav>';
	}

	function renderResults() {
		var out = document.getElementById('psm-results');
		if (!out || !cfg.query) { return; }
		load().then(function () {
			var res = search(cfg.query);
			var terms = cfg.query.trim().split(/\s+/).filter(Boolean).map(function (t) { return t.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'); });
			var re = terms.length ? new RegExp('(' + terms.join('|') + ')', 'gi') : null;
			function hl(s) {
				s = String(s);
				if (!re) { return esc(s); }
				return s.split(re).map(function (part, idx) {
					return idx % 2 === 1 ? '<mark>' + esc(part) + '</mark>' : esc(part);
				}).join('');
			}
			if (!res.length) {
				out.innerHTML = '<p class="psm-none">No results found for <strong>“' + esc(cfg.query) + '”</strong>. Try different or fewer keywords.</p>';
				return;
			}
			var total = Math.ceil(res.length / PER_PAGE);

			function show(cur, scroll) {
				cur = Math.min(Math.max(cur, 1), total);
				var from = (cur - 1) * PER_PAGE;
				out.setAttribute('aria-live', 'polite');
				out.innerHTML = '<p class="psm-count" tabindex="-1">' + res.length + (res.length === 1 ? ' result' : ' results') + ' for <strong>“' + esc(cfg.query) + '”</strong>' +
					(total > 1 ? ' · page ' + cur + ' of ' + total : '') + '</p>' +
					res.slice(from, from + PER_PAGE).map(function (d) {
						return '<article class="psm-result"><div class="psm-meta"><span class="psm-badge">' + esc(d.type) + '</span><time>' + esc(d.date) + '</time></div>' +
							'<h2><a href="' + esc(d.url) + '">' + hl(d.title) + '</a></h2><p>' + hl(snippet(d, cfg.query)) + '</p>' +
							'<a class="psm-more" href="' + esc(d.url) + '">Read more →</a></article>';
					}).join('') + pager(cur, total);
				if (scroll) {
					var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
					out.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
					var count = out.querySelector('.psm-count');
					if (count) { count.focus({ preventScroll: true }); }
				}
			}

			out.addEventListener('click', function (e) {
				var a = e.target.closest && e.target.closest('[data-pg]');
				if (!a) { return; }
				e.preventDefault();
				var p = parseInt(a.getAttribute('data-pg'), 10), u = new URL(location.href);
				u.searchParams.set('pg', p);
				history.pushState({ pg: p }, '', u);
				show(p, true);
			});
			window.addEventListener('popstate', function () { show(getPage(), false); });
			show(getPage(), false);
		}).catch(function () {
			out.innerHTML = '<p>Search is unavailable right now.</p>';
		});
	}
	function init() {
		Array.prototype.forEach.call(document.querySelectorAll('.search-form input[name="s"]'), function (i) {
			if (!document.getElementById('psm-results')) { bindForm(i); }
		});
		renderResults();
	}
	if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init); } else { init(); }
})();
