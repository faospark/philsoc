<?php

/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package psm
 */
?>
</div><!-- #content -->
<footer id="colophon" class="t-sfooter bdalice cnbl p-rel bords-o font-d9 lozad animated fadeIn" itemprop="publisher" itemscope itemtype="https://schema.org/Organization" itemid="colophon">
    <div class="tar-footer-sub bfgray">
        <div class="tar-nav flex-me flex-me-wrap tar-limits tar-site-info justify-content-between align-content-around">
            <?php philsoc_footer_menu(); ?>
            <?php //philsoc_social_menu(); 
            get_template_part('template-parts/element', 'socials');
            ?>
        </div><!-- footer top  nav -->
    </div><!-- .site-info -->
    <?php get_sidebar('footer'); ?>
    <div class="tar-footer-sub bfgray">
        <div class="tar-site-info pads-1r tar-limits flex-me justify-content-end">
            <div class="text-right font-w-400"><?php philsoc_copy_name() ?></div>
        </div>
    </div>
</footer><!-- #colophon -->
</div><!-- #page -->
<a data-scroll id="toplink" class="toplink cshads bw move skip-to o bcyan cwhite fixed text-center animated rotateIn" href="#top" title="Back to top">
    <span class="cwhite p-rel"><svg class="icon icon-chevron-up font-2" aria-hidden="true">
            <use xlink:href="#icon-chevron-up"></use>
        </svg><span class="sr-only">back to top</span></span>
</a>

<?php wp_footer()?>

<?php if (wp_get_environment_type() === 'production' && !is_customize_preview() && !is_user_logged_in()): ?>
<!-- Google Analytics (Consent-Gated) -->
<script>
window.psmLoadAnalytics = (function () {
  var loaded = false;
  return function () {
    if (loaded) return;
    loaded = true;
    var gaScript = document.createElement('script');
    gaScript.async = true;
    gaScript.src = 'https://www.googletagmanager.com/gtag/js?id=G-ZBQJ73EGD4';
    document.head.appendChild(gaScript);
    window.dataLayer = window.dataLayer || [];
    function gtag(){ dataLayer.push(arguments); }
    window.gtag = gtag;
    gtag('js', new Date());
    gtag('config', 'G-ZBQJ73EGD4', { anonymize_ip: true });
  };
})();
</script>
<?php endif; ?>

</body>

</html>