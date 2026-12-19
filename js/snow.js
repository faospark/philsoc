/**
 * Lightweight layered HTML5 Canvas snow effect.
 * Single GPU-friendly canvas, depth parallax, gentle sinusoidal wind,
 * automatic tab-visibility pause, and prefers-reduced-motion support.
 */
(function (window, document) {
	'use strict';

	if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		return;
	}

	var canvas = null;
	var ctx = null;
	var flakes = [];
	var rafId = null;
	var width = 0;
	var height = 0;
	var running = false;
	var time = 0;

	var isMobile = window.innerWidth < 768;
	var MAX_FLAKES = isMobile ? 45 : 95;

	function createFlake(randomY) {
		var depth = Math.random(); // 0 = far/small/slow, 1 = near/large/fast
		return {
			x: Math.random() * width,
			y: randomY ? Math.random() * height : -10 - Math.random() * 40,
			r: 0.9 + depth * 2.8,
			speedY: 0.35 + depth * 1.15,
			driftAmp: 0.25 + depth * 0.65,
			driftFreq: 0.008 + Math.random() * 0.012,
			phase: Math.random() * Math.PI * 2,
			alpha: 0.28 + depth * 0.58
		};
	}

	function resize() {
		if (!canvas) return;
		var dpr = Math.min(window.devicePixelRatio || 1, 2);
		width = window.innerWidth;
		height = window.innerHeight;
		canvas.width = Math.floor(width * dpr);
		canvas.height = Math.floor(height * dpr);
		ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
	}

	function ensureCanvas() {
		if (canvas) return;
		canvas = document.createElement('canvas');
		canvas.id = 'psm-snow-canvas';
		canvas.setAttribute('aria-hidden', 'true');
		canvas.style.cssText = 'position:fixed;inset:0;width:100%;height:100%;pointer-events:none;z-index:9997;';
		document.body.appendChild(canvas);
		ctx = canvas.getContext('2d');
		resize();
		flakes = [];
		for (var i = 0; i < MAX_FLAKES; i++) {
			flakes.push(createFlake(true));
		}
		window.addEventListener('resize', resize, { passive: true });
		document.addEventListener('visibilitychange', onVisibilityChange);
	}

	function onVisibilityChange() {
		if (document.hidden) {
			if (rafId !== null) {
				cancelAnimationFrame(rafId);
				rafId = null;
			}
		} else if (running && rafId === null) {
			rafId = requestAnimationFrame(tick);
		}
	}

	function tick() {
		if (!running) return;
		time += 1;
		ctx.clearRect(0, 0, width, height);

		var wind = Math.sin(time * 0.004) * 0.35;

		for (var i = 0; i < flakes.length; i++) {
			var f = flakes[i];
			f.y += f.speedY;
			f.x += wind + Math.sin(time * f.driftFreq + f.phase) * f.driftAmp;

			if (f.y > height + 10) {
				f.y = -10;
				f.x = Math.random() * width;
			} else if (f.x > width + 10) {
				f.x = -10;
			} else if (f.x < -10) {
				f.x = width + 10;
			}

			ctx.beginPath();
			ctx.arc(f.x, f.y, f.r, 0, Math.PI * 2);
			ctx.fillStyle = 'rgba(255,255,255,' + f.alpha.toFixed(2) + ')';
			ctx.fill();
		}

		rafId = requestAnimationFrame(tick);
	}

	var api = {
		start: function () {
			if (running) return;
			ensureCanvas();
			running = true;
			if (!document.hidden && rafId === null) {
				rafId = requestAnimationFrame(tick);
			}
		},
		stop: function () {
			running = false;
			if (rafId !== null) {
				cancelAnimationFrame(rafId);
				rafId = null;
			}
			if (ctx) ctx.clearRect(0, 0, width, height);
		},
		toggle: function () {
			if (running) api.stop();
			else api.start();
		}
	};

	window.psmSnow = api;

	if (document.body) {
		api.start();
	} else {
		document.addEventListener('DOMContentLoaded', api.start);
	}
})(window, document);
