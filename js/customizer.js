/**
 * customizer.js
 *
 * Live preview (postMessage) handlers for the Theme Customizer.
 */

(function ($) {
    // Site title and description.
    wp.customize('blogname', function (value) {
        value.bind(function (to) {
            $('.t-s-title').text(to);
        });
    });
    wp.customize('blogdescription', function (value) {
        value.bind(function (to) {
            $('.t-s-desc').text(to);
        });
    });

    // Additional CSS.
    wp.customize('philsoc_custom_theme_css', function (value) {
        value.bind(function (to) {
            var $style = $('#tard-custom-style');
            if (!$style.length) {
                $style = $('<style id="tard-custom-style"></style>').appendTo('head');
            }
            $style.text(to);
        });
    });
})( jQuery );
