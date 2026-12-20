document.addEventListener('DOMContentLoaded', function () {
	const mainElement = document.querySelector('main');
	if (!mainElement) return;

	const images = Array.from(
		mainElement.querySelectorAll('.entry-content img[itemprop="image"]:not(.avatar):not(.icon)')
	);
	if (images.length === 0) return;

	let currentIndex = 0;

	const lightbox = document.createElement('div');
	lightbox.className = 'lightbox-gallery';
	lightbox.innerHTML = `
		<div class="lightbox-overlay"></div>
		<div class="lightbox-container">
			<button class="lightbox-close" aria-label="Close gallery">&times;</button>
			<button class="lightbox-prev" aria-label="Previous image">&lsaquo;</button>
			<img class="lightbox-image" src="" alt="">
			<button class="lightbox-next" aria-label="Next image">&rsaquo;</button>
			<div class="lightbox-counter"></div>
		</div>
	`;
	document.body.appendChild(lightbox);

	const overlay = lightbox.querySelector('.lightbox-overlay');
	const lightboxImg = lightbox.querySelector('.lightbox-image');
	const closeBtn = lightbox.querySelector('.lightbox-close');
	const prevBtn = lightbox.querySelector('.lightbox-prev');
	const nextBtn = lightbox.querySelector('.lightbox-next');
	const counter = lightbox.querySelector('.lightbox-counter');

	function openLightbox(index) {
		currentIndex = index;
		updateLightbox();
		lightbox.classList.add('active');
		document.body.style.overflow = 'hidden';
	}

	function closeLightbox() {
		lightbox.classList.remove('active');
		document.body.style.overflow = '';
	}

	const imageExtPattern = /\.(jpe?g|png|gif|webp|avif|svg)(\?.*)?$/i;

	function getLargestFromSrcset(srcset) {
		if (!srcset) return '';
		let bestUrl = '';
		let bestWidth = 0;
		for (const candidate of srcset.split(',')) {
			const parts = candidate.trim().split(/\s+/);
			const url = parts[0];
			const descriptor = parts[1] || '';
			const width = descriptor.endsWith('w') ? parseInt(descriptor, 10) : 0;
			if (url && width >= bestWidth) {
				bestWidth = width;
				bestUrl = url;
			}
		}
		return bestUrl;
	}

	function stripWpSizeSuffix(url) {
		if (!url) return '';
		const stripped = url.replace(/(?:-\d+x\d+|-scaled)(?=\.[a-z0-9]+(?:\?.*)?$)/i, '');
		try {
			const parsed = new URL(stripped, window.location.origin);
			if (parsed.pathname.includes('/uploads/')) {
				return parsed.pathname;
			}
		} catch (e) {}
		return stripped;
	}

	function getFullImageSrc(img) {
		if (img.dataset.fullSrc) {
			return stripWpSizeSuffix(img.dataset.fullSrc);
		}
		const parentAnchor = img.closest('a');
		if (parentAnchor && parentAnchor.href && imageExtPattern.test(parentAnchor.href)) {
			return stripWpSizeSuffix(parentAnchor.href);
		}
		const base = getLargestFromSrcset(img.srcset) || img.dataset.src || img.currentSrc || img.src;
		return stripWpSizeSuffix(base);
	}

	function updateLightbox() {
		const img = images[currentIndex];
		const fullSrc = getFullImageSrc(img);
		const fallbackSrc = img.currentSrc || img.dataset.src || img.src;
		lightboxImg.onerror = () => {
			if (fallbackSrc && lightboxImg.src !== fallbackSrc) {
				lightboxImg.onerror = null;
				lightboxImg.src = fallbackSrc;
			}
		};
		lightboxImg.src = fullSrc;
		lightboxImg.alt = img.alt || '';
		counter.textContent = `${currentIndex + 1} / ${images.length}`;
	}

	function showNext() {
		currentIndex = (currentIndex + 1) % images.length;
		updateLightbox();
	}

	function showPrev() {
		currentIndex = (currentIndex - 1 + images.length) % images.length;
		updateLightbox();
	}

	images.forEach((img, index) => {
		img.style.cursor = 'pointer';
		const clickHandler = (e) => {
			e.preventDefault();
			openLightbox(index);
		};
		img.addEventListener('click', clickHandler);

		const parentAnchor = img.closest('a');
		if (parentAnchor) {
			parentAnchor.addEventListener('click', clickHandler);
		}
	});

	closeBtn.addEventListener('click', closeLightbox);
	overlay.addEventListener('click', closeLightbox);
	prevBtn.addEventListener('click', showPrev);
	nextBtn.addEventListener('click', showNext);

	document.addEventListener('keydown', (e) => {
		if (!lightbox.classList.contains('active')) return;
		if (e.key === 'Escape') closeLightbox();
		if (e.key === 'ArrowRight') showNext();
		if (e.key === 'ArrowLeft') showPrev();
	});
});
