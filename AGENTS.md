# PhilSoc Theme Instructions

## WordPress Coding Standards
- **Escape on output:** Always use `esc_html()`, `esc_attr()`, `esc_url()`, `esc_js()`, or `wp_kses_post()` when outputting dynamic data.
- **Sanitize on input:** Always sanitize settings, form inputs, and query vars (`sanitize_text_field()`, `sanitize_key()`, `absint()`, `esc_url_raw()`, etc.) and verify nonces/capabilities (`current_user_can()`).
- **Hooks & queries:** Guard `pre_get_posts`, `save_post`, and deletion hooks by post type, revision, and autosave checks. Never run heavy `WP_Query` or index builds on unrelated front-end page loads.
- **Search stays in the theme:** Local Lunr search (`inc/search-index.php`, `js/psm-search.js`, `css/psm-search.css`) belongs in the `philsoc` theme so its UI and logic ship together.
- **No dead code or legacy assets:** Remove unused inline CSS, dead transient flushers, and superseded template parts when replacing features.
- **Verify edits:** Run `php -l` on modified PHP files and `node --check` on modified JS files.

## Modern Web Guidance
- For any HTML, CSS, or client-side JS changes in this theme, run the `modern-web-guidance` skill (`npx -y modern-web-guidance@latest search "<query>"`) before writing code, and prefer Baseline web platform features (native `<dialog>`, `commandfor`/`command`, `scrollbar-width`, `aria-live`, `prefers-reduced-motion`).
