/**
 * customizer.js
 *
 * Theme Customizer enhancements for a better user experience.
 *
 * Contains handlers to make Theme Customizer preview reload keyups asynchronously.
 */

(function ($) {
    // Site title and description.
    // wp.customize('blogname', function (value) {
    //     value.on(`keyup` , function (to) {
    //         $('.t-s-title a').text(to);
    //     });
    // });
    // wp.customize('blogdescription', function (value) {
    //     value.on('keyup',function (to) {
    //         $('.t-s-desc').text(to);
    //     });
    // });
    // wp.customize('header_color', function (value) {
    //     value.on(`keyup` , function (to) {
    //         $('.tar-header-main,.tar-main-navigation .sub-menu').css('background-color', to);
    //     });
    // });
    // wp.customize('footer_color', function (value) {
    //     value.on(`keyup` , function (to) {
    //         $('.t-sfooter ').css('background-color', to);
    //     });
    // });
    // wp.customize('header_border_color', function (value) {
    //     value.on(`keyup` , function (to) {
    //         $('.tar-header-main, .tar-main-navigation .sub-menu, .t-sfooter').css('border-color', to);
    //         $('.t-s-title a, .tar-main-navigation a').css('color', to);
    //     });
    // });
    // wp.customize('footer_info_color', function (value) {
    //     value.on(`keyup` , function (to) {
    //         $('.tar-footer-sub').css('background-color', to);
    //     });
    // });
    // wp.customize( 'header_border_color', function( value ) {
    //     value.bind( function( to ) {
    //         $( '.tar-footer-sub' ).css( 'background',to );
    //     } );
    // } );
    // wp.customize('tar_custom_theme_css', function (value) {
    //     value.on(`keyup` , function (to) {
    //         $('#tard-custom-style').html(to);
    //     });
    // });
    // Header text color.
    // wp.customize('header_textcolor', function (value) {
    //     value.on(`keyup` , function (to) {
    //         if ('blank' === to) {
    //             $('.site-title a, .site-description').css({
    //                 'clip': 'rect(1px, 1px, 1px, 1px)',
    //                 'position': 'absolute'
    //             });
    //         } else {
    //             $('.site-title a, .site-description').css({
    //                 'clip': 'auto',
    //                 'color': to,
    //                 'position': 'relative'
    //             });
    //         }
    //     });
    // });
})( jQuery );
