<?php

/**
 * The template for displaying 404 pages (not found).
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package psm
 */

get_header(); ?>
<style>
.psm-404-hero {
	display: flex;
	align-items: center;
	justify-content: center;
	gap: clamp(1.5rem, 4vw, 3.5rem);
	flex-wrap: wrap;
	width: 100%;
	margin: 1rem 0 2rem;
}

.psm-404-code {
	font-size: clamp(4.5rem, 15vw, 13rem);
	font-weight: 700;
	line-height: 0.95;
	letter-spacing: -0.04em;
}

.psm-petri-wrap {
	position: relative;
	width: clamp(170px, 24vw, 240px);
	aspect-ratio: 1 / 1;
	border-radius: 50%;
	box-shadow:
		0 14px 34px rgba(15, 35, 65, 0.18),
		inset 0 0 26px rgba(255, 255, 255, 0.45);
	background: radial-gradient(circle at 35% 30%, #f4fbff 0%, #dceef8 60%, #c1ddec 100%);
	overflow: hidden;
}

.psm-petri-canvas {
	display: block;
	width: 100%;
	height: 100%;
}

.psm-404-recent {
	width: 100%;
	margin-top: 1.5rem;
}

.psm-404-recent .widget_recent_entries .widget-title,
.psm-404-recent .widget-title {
	text-align: center;
	margin-bottom: 1rem;
}

.psm-404-recent ul {
	display: grid;
	grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
	gap: 1rem;
	list-style: none;
	margin: 0;
	padding: 0;
}

.psm-404-recent ul li {
	margin: 0;
	padding: 0;
}

.psm-404-recent ul li::before {
	display: none;
}

.search-submit {
	display: none;
}

.search-form label {
	margin-bottom: 0;
}

@media (prefers-reduced-motion: reduce) {
	.psm-404-recent ul li {
		transition: none;
	}
}
</style>
<main id="main" class="site-main flex-me full-me" role="main">
	<header class="page-header bblue cwhite text-center p-rel col-12 full-me">
		<h1 class="page-title"><?php esc_html_e('Oops! That page can&rsquo;t be found.', 'philsoc'); ?></h1>
	</header><!-- .page-header -->
	<section id="primary" class="error-404 tar-limits not-found page-content tar-entry flex-me full-me">
		<div class="psm-404-hero">
			<div class="psm-404-code cnbl">404</div>
			<div class="psm-petri-wrap" aria-hidden="true">
				<canvas id="psm-petri-canvas" class="psm-petri-canvas" width="240" height="240"></canvas>
			</div>
		</div>
		<div class="full-me tar-limits text-center mb-1"><?php esc_html_e('It looks like nothing was found at this location. Maybe try one of the links below or a search?', 'philsoc'); ?></div>
		<div class="col-12" style="margin-bottom: 1rem"> <?php get_search_form(); ?></div>
		<div class="col-12 psm-404-recent fa-on"><?php the_widget('My_Recent_Posts_Widget'); ?></div>
	</section><!-- .error-404 -->
</main><!-- #main -->
<script>
(function () {
	var canvas = document.getElementById('psm-petri-canvas');
	if (!canvas || !canvas.getContext) {
		return;
	}
	var ctx = canvas.getContext('2d');
	var size = 240;
	var dpr = Math.min(window.devicePixelRatio || 1, 2);
	canvas.width = size * dpr;
	canvas.height = size * dpr;
	ctx.scale(dpr, dpr);

	var cx = size / 2;
	var cy = size / 2;
	var dishRadius = 104;
	var palette = ['#0f5e9c', '#1e88e5', '#0d9488', '#38bdf8', '#f59e0b', '#e11d48'];
	var microbes = [];
	var count = 18;
	var pointer = { x: cx, y: cy, active: false };

	for (var i = 0; i < count; i++) {
		var angle = Math.random() * Math.PI * 2;
		var dist = Math.random() * (dishRadius - 22);
		var speed = 0.25 + Math.random() * 0.5;
		var dir = Math.random() * Math.PI * 2;
		var types = ['coccus', 'bacillus', 'spirillum'];
		microbes.push({
			type: types[i % types.length],
			x: cx + Math.cos(angle) * dist,
			y: cy + Math.sin(angle) * dist,
			vx: Math.cos(dir) * speed,
			vy: Math.sin(dir) * speed,
			r: 4 + Math.random() * 5,
			rot: Math.random() * Math.PI * 2,
			vrot: (Math.random() - 0.5) * 0.025,
			phase: Math.random() * Math.PI * 2,
			color: palette[i % palette.length]
		});
	}

	canvas.addEventListener('pointermove', function (e) {
		var rect = canvas.getBoundingClientRect();
		pointer.x = ((e.clientX - rect.left) / rect.width) * size;
		pointer.y = ((e.clientY - rect.top) / rect.height) * size;
		pointer.active = true;
	});
	canvas.addEventListener('pointerleave', function () {
		pointer.active = false;
	});

	function drawDish() {
		ctx.clearRect(0, 0, size, size);

		// Outer glass rim shadow
		ctx.beginPath();
		ctx.arc(cx, cy, dishRadius + 8, 0, Math.PI * 2);
		ctx.fillStyle = 'rgba(255, 255, 255, 0.55)';
		ctx.fill();

		// Agar surface
		var agar = ctx.createRadialGradient(cx - 28, cy - 30, 12, cx, cy, dishRadius);
		agar.addColorStop(0, 'rgba(235, 249, 255, 0.95)');
		agar.addColorStop(0.65, 'rgba(186, 224, 242, 0.72)');
		agar.addColorStop(1, 'rgba(125, 180, 210, 0.58)');
		ctx.beginPath();
		ctx.arc(cx, cy, dishRadius, 0, Math.PI * 2);
		ctx.fillStyle = agar;
		ctx.fill();

		// Subtle grid lines like a hemocytometer/colony counter
		ctx.save();
		ctx.beginPath();
		ctx.arc(cx, cy, dishRadius, 0, Math.PI * 2);
		ctx.clip();
		ctx.strokeStyle = 'rgba(15, 94, 156, 0.08)';
		ctx.lineWidth = 1;
		for (var g = 24; g < size; g += 24) {
			ctx.beginPath();
			ctx.moveTo(g, 0);
			ctx.lineTo(g, size);
			ctx.stroke();
			ctx.beginPath();
			ctx.moveTo(0, g);
			ctx.lineTo(size, g);
			ctx.stroke();
		}
		ctx.restore();
	}

	function drawMicrobe(m, t) {
		ctx.save();
		ctx.translate(m.x, m.y);
		ctx.rotate(m.rot);
		ctx.fillStyle = m.color;
		ctx.strokeStyle = m.color;

		if (m.type === 'coccus') {
			ctx.globalAlpha = 0.78;
			ctx.beginPath();
			ctx.arc(0, 0, m.r, 0, Math.PI * 2);
			ctx.fill();
			// Diplococcus pair dot for a few microbes
			ctx.beginPath();
			ctx.arc(m.r * 0.9, m.r * 0.35, m.r * 0.6, 0, Math.PI * 2);
			ctx.fill();
		} else if (m.type === 'bacillus') {
			ctx.globalAlpha = 0.72;
			var len = m.r * 2.3;
			var h = m.r * 0.95;
			ctx.beginPath();
			ctx.roundRect(-len / 2, -h / 2, len, h, h / 2);
			ctx.fill();
		} else {
			ctx.globalAlpha = 0.75;
			ctx.lineWidth = 2.4;
			ctx.lineCap = 'round';
			ctx.beginPath();
			for (var s = -10; s <= 10; s += 2) {
				var yOff = Math.sin(s * 0.45 + t * 0.004 + m.phase) * 3.2;
				if (s === -10) {
					ctx.moveTo(s, yOff);
				} else {
					ctx.lineTo(s, yOff);
				}
			}
			ctx.stroke();
		}
		ctx.restore();
	}

	function drawGloss() {
		ctx.save();
		ctx.beginPath();
		ctx.ellipse(cx - 34, cy - 42, 42, 16, -0.65, 0, Math.PI * 2);
		ctx.fillStyle = 'rgba(255, 255, 255, 0.45)';
		ctx.fill();
		ctx.restore();
	}

	function step(t) {
		drawDish();
		for (var i = 0; i < microbes.length; i++) {
			var m = microbes[i];
			if (pointer.active) {
				var pdx = m.x - pointer.x;
				var pdy = m.y - pointer.y;
				var pdist = Math.sqrt(pdx * pdx + pdy * pdy);
				if (pdist < 46 && pdist > 0.1) {
					m.vx += (pdx / pdist) * 0.06;
					m.vy += (pdy / pdist) * 0.06;
				}
			}
			m.x += m.vx;
			m.y += m.vy;
			m.rot += m.vrot;

			// Gently damp speed back to normal drift
			var spd = Math.sqrt(m.vx * m.vx + m.vy * m.vy);
			if (spd > 1.2) {
				m.vx *= 0.96;
				m.vy *= 0.96;
			}

			var dx = m.x - cx;
			var dy = m.y - cy;
			var dist = Math.sqrt(dx * dx + dy * dy);
			var maxR = dishRadius - 14;
			if (dist > maxR) {
				var nx = dx / dist;
				var ny = dy / dist;
				m.x = cx + nx * maxR;
				m.y = cy + ny * maxR;
				var dot = m.vx * nx + m.vy * ny;
				m.vx -= 2 * dot * nx;
				m.vy -= 2 * dot * ny;
			}
			drawMicrobe(m, t);
		}
		drawGloss();
	}

	var reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	if (reduced) {
		step(0);
		return;
	}

	function loop(t) {
		step(t);
		requestAnimationFrame(loop);
	}
	requestAnimationFrame(loop);
})();
</script>
<?php get_footer(); ?>