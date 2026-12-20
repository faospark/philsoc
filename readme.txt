=== Philsoc ===
Contributors: faospark
Requires at least: 6.8
Tested up to: 6.8
Requires PHP: 8.1
Stable tag: 2026.12.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
Tags: accessibility-ready, custom-background, custom-colors, custom-logo, custom-menu, dark-mode, microdata, responsive-design, rtl-language-support, theme-options, threaded-comments, translation-ready

A modern, accessible WordPress theme with dark mode, microdata support, and advanced customization options. Built on the foundation of the original Tardigrade theme and completely modernized for contemporary web standards.

== Description ==

Philsoc is a comprehensive WordPress theme built for modern web standards and accessibility. Originally based on the Tardigrade theme, it has evolved into a powerful, feature-rich solution for content-focused websites.

**Key Features:**
* **Dark Mode Support** - Smooth transitions between light and dark themes with user preference detection
* **Accessibility Ready** - Full ARIA compliance, screen reader optimization, and keyboard navigation
* **Microdata Integration** - Schema.org structured data for better SEO and rich snippets
* **Responsive Design** - Mobile-first approach with fluid layouts and touch-friendly interfaces
* **Modern JavaScript** - Pure vanilla JS implementation for optimal performance
* **Customizer Integration** - Extensive theme options including colors, fonts, and layout controls
* **Performance Optimized** - Lightweight codebase with efficient loading strategies

The theme was initially developed for the Philsocmicro project. Like the tardigrade micro-animals that inspired its foundation, this theme has survived multiple transformations and continues to evolve with modern web technologies.

== Installation ==

1. Download the theme .zip file from the repository
2. In your WordPress admin panel, navigate to Appearance > Themes
3. Click "Add New" then "Upload Theme"
4. Select the theme's .zip file and click "Install Now"
5. After installation completes, click "Activate"
6. Visit Appearance > Customize to configure theme options
7. Set up your site identity, colors, and layout preferences

**Post-Installation Setup:**
* Configure dark mode preferences in the Customizer
* Set up social media links and contact information
* Adjust font sizes and color schemes
* Enable microdata features for better SEO

== Frequently Asked Questions ==

= Does this theme support any plugins? =
Philsoc includes built-in support for Jetpack's featured content module and is compatible with most popular WordPress plugins.

= Is this theme accessibility compliant? =
Yes, Philsoc follows WCAG 2.1 AA guidelines with proper ARIA labels, keyboard navigation, and screen reader support.

= Does the theme include Schema.org microdata? =
Yes, the theme includes comprehensive microdata markup for articles, events, organizations, and other content types to improve SEO.

= Can I customize the colors and fonts? =
Absolutely! The theme includes extensive customization options in the WordPress Customizer for colors, typography, and layout settings.

= Is the theme mobile-responsive? =
Yes, Philsoc uses a mobile-first responsive design approach that works seamlessly across all device sizes.

== Changelog ==


= 2026.12.3 (December 2026) =
* Added `GitHub Theme URI: faospark/philsoc` header to `style.css` so PSM GitHub Updater tracks the theme across updates


= 2026.12.2 (December 2026) =
* Redesigned 404 page with a canvas-powered petri dish featuring animated microbes (respects `prefers-reduced-motion`)
* Removed the "Most Used Categories" widget from the 404 page
* Made the Recent Posts widget on the 404 page horizontal using a responsive grid


= 2026.12 (December 2026) =
* Excluded posts and pages redirected by the Page Links To plugin (`_links_to` post meta) from both native WordPress search and the local Lunr search index
* Fixed syntax error in `inc/search-index.php`
* Refined dark mode, forms, media queries, prime template, and search styles and recompiled theme stylesheets


= 2025.3 (Unreleased) =
* Added filter to restore lozad support on all images for compatibility reasons
* improved fall image loading strategy on pages
* Removed unnecessary panels on customizer
* moves snow.js support to an earlier month 


= 2025.2 (October 2025) =
* Added Dark Mode support with smooth transitions and user preference detection
* Updated to WordPress 6.8 compatibility
* Enhanced PHP 8.1+ compatibility with improved error handling
* Added comprehensive Schema.org microdata support, including structured data for events, articles, and organizations
* Full ARIA accessibility compliance and improved keyboard navigation
* Removed Umbrella.js and other unused scripts in favor of vanilla JavaScript
* Removed Unused Customizer Options
* Optimized CSS and responsive design patterns; added support for modern CSS properties where needed
* Implemented sharing modal dialogs and added BlueSky to share options
* Improved HTML5 form validation and date formatting
* Revamped main script for improved navigation menu handling

= 2025.1 (September 2025) =
* Changelog notes are now date-based
* Improved base fall back header on main page in no featured content is declared
* Added smarter line break feature for classic editor
* Fixed extra tag in breadcrumb function and added page support for breadcrumbs
* Removed Lozad for normal tags; modern CSS features now handle lazy loading while legacy images remain supported
* Implemented new CSS properties (align-content, aspect-ratio) for block and shape elements
* Switched to a component-based approach for font size controller, Google Translate, and share widgets
* Share now uses modal/dialog elements

= 2023.0 (February 18, 2023) =
* Added tag theme and full support for tagged pages
* Additional code refinements

= 2023.0 (February 12, 2023) =
* Added Century Gothic to font stack
* Enhanced dark font styles on the homepage
* Additional code refinements

= 9.0 (November 17, 2021) =
* Removed Yoast and Jetpack dependencies
* Overhauled icon usage
* Introduced post thumbnails

= 8.2 (October 27, 2021) =
* Lighter color palette
* Requires classic widgets
* Removed hardcoded cache menus

= 8.2 (December 22, 2020) =
* Revised Jetpack integration
* Changed customizer to refresh page instead of using postMessage
* Renamed to Philsoc
* Optimized image assets
* Moved widget conditions to PCore

= 8.1 (August 13, 2020) =
* Removed all postMessage support from the customizer
* Fixed editor stylesheet
* Removed fluid video embeds
* Improved sidebar spacing and search widget
* Added Modernizr

= 8.0 (August 6, 2020) =
* Full rename to PSM theme
* Improved widget visibility and function naming
* Added support for query monitor and dark mode preparation

= 6.0 (July 19, 2020) =
* Overhauled primary colors
* Added countdown in customizer
* Repacked JS dependencies

= 5.7 (November 8, 2019) =
* New customizer experience with t-prime

= 5.6 (November 3, 2019) =
* Added PSM 49 support
* Improved search markup and accessibility
* Switched to dot filenames for JS

= 5.5 (May 27, 2019) =
* Moved login page functions to PSM Dark

= 5.4 (May 19, 2019) =
* Refactored footer and sidebar layouts

= 5.3 (May 15, 2019) =
* Major layout refactor
* Moved plugin territory features to core
* Removed jQuery from the front end
* Introduced tar-es.js and v-tar.js for scripts

= 5.2 (May 2, 2019) =
* Removed Slick Slider dependency
* Adopted Glider.js for carousels
* Improved JS loading strategy

= 5.1 (April 25, 2019) =
* Refined HTML wrappers and inline CSS
* Added support for home.php

= 5.0 (March 15, 2019) =
* Major backend revamp

= 5.0 (October 25, 2016) =
* Improved HTML markup, CSS3, and schema.org compliance

= 1.0 (February 12, 2016) =
* Initial release

== Credits ==

* Based on Underscores (http://underscores.me/), (C) 2012-2015 Automattic, Inc., [GPLv2 or later](https://www.gnu.org/licenses/gpl-2.0.html)
* normalize.css (http://necolas.github.io/normalize.css/), (C) 2012-2015 Nicolas Gallagher and Jonathan Neal, [MIT](http://opensource.org/licenses/MIT)
* Icons adapted from various open source icon libraries
* Schema.org microdata implementation following official guidelines
* Accessibility patterns based on WCAG 2.1 AA standards