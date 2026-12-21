<?php

/**
 * Template Name: FAQ Page
 * Displays FAQ accordion content with live client-side search filtering.
 *
 * @package psm
 */
get_header(); ?>
<?php while ( have_posts() ) : the_post(); ?>
	<main id="main" class="site-main content-area full-me full-width" role="main" aria-labelledby="page-title" itemprop="mainEntity" itemscope itemtype="https://schema.org/FAQPage" itemid="#page-<?php the_ID(); ?>">
		<header class="full-me bc-newheader ccondteal p-rel">
			<div class="entry-header tar-limits padding">
				<?php the_title( '<h1 id="page-title" class="entry-title tar-page-title" itemprop="name headline">', '</h1>' ); ?>
				<div class="entry-meta" role="complementary" aria-label="<?php esc_attr_e( 'Page metadata', 'philsoc' ); ?>">
					<?php philsoc_posted_on(); ?><?php philsoc_entry_footer(); ?>
				</div><!-- .entry-meta -->
			</div>
		</header><!-- .entry-header -->

		<section id="primary" <?php post_class( 'tar-entry tar-limits font-d9' ); ?>>
			<div class="row flex-me mb-3">
				<?php get_template_part( 'template-parts/element', 'breadcrumb' ); ?>
				<?php get_template_part( 'template-parts/element', 'content-control' ); ?>
			</div>

			<div class="max-980 center-me">
			<div class="mb-3">
				<label for="psm-faq-filter" class="screen-reader-text"><?php esc_html_e( 'Search frequently asked questions', 'philsoc' ); ?></label>
				<input type="search" id="psm-faq-filter" class="full-me pads-1r" placeholder="<?php esc_attr_e( 'Search questions…', 'philsoc' ); ?>" autocomplete="off" />
				<p id="psm-faq-empty" class="pads-1r" hidden aria-live="polite"><?php esc_html_e( 'No matching questions found.', 'philsoc' ); ?></p>
			</div>

			<div class="entry-content tar-post-zoom" itemprop="text" role="article" tabindex="0" aria-label="<?php esc_attr_e( 'Main page content', 'philsoc' ); ?>">
				<?php
				// Temporarily hidden while previewing static FAQ partial.
				// the_content();
				get_template_part( 'template-parts/element', 'faq' );
				?>
			</div><!-- .entry-content -->
			</div>

			<footer class="entry-footer clear" role="contentinfo" aria-label="<?php esc_attr_e( 'Page footer information', 'philsoc' ); ?>"></footer><!-- .entry-footer -->
		</section><!-- #primary -->
	</main><!-- #main -->

	<script>
	(function () {
		var input = document.getElementById('psm-faq-filter');
		var empty = document.getElementById('psm-faq-empty');
		if (!input) return;

		var items = Array.prototype.slice.call(document.querySelectorAll('.psm-faq details'));
		if (!items.length) {
			input.parentNode.hidden = true;
			return;
		}

		input.addEventListener('input', function () {
			var q = input.value.trim().toLowerCase();
			var visible = 0;

			for (var i = 0; i < items.length; i++) {
				var text = (items[i].textContent || '').toLowerCase();
				var match = !q || text.indexOf(q) !== -1;
				items[i].style.display = match ? '' : 'none';
				if (match) visible++;
			}

			var groups = Array.prototype.slice.call(document.querySelectorAll('.psm-faq > section, .psm-faq > div'));
			for (var g = 0; g < groups.length; g++) {
				var anyVisible = groups[g].querySelector('details:not([style*="display: none"])');
				groups[g].style.display = anyVisible ? '' : 'none';
			}

			if (empty) {
				empty.hidden = visible > 0;
			}
		});
	})();
	</script>
<?php endwhile; ?>
<?php get_footer(); ?>
