# PhilSoc Theme Instructions

## WordPress Coding Standards
- **Escape on output:** Always use `esc_html()`, `esc_attr()`, `esc_url()`, `esc_js()`, or `wp_kses_post()` when outputting dynamic data.
- **Sanitize on input:** Always sanitize settings, form inputs, and query vars (`sanitize_text_field()`, `sanitize_key()`, `absint()`, `esc_url_raw()`, etc.) and verify nonces/capabilities (`current_user_can()`).
- **Hooks & queries:** Guard `pre_get_posts`, `save_post`, and deletion hooks by post type, revision, and autosave checks. Never run heavy `WP_Query` or index builds on unrelated front-end page loads.
- **Search stays in the theme:** Local Lunr search (`inc/search-index.php`, `js/psm-search.js`, `css/psm-search.css`) belongs in the `philsoc` theme so its UI and logic ship together.
- **No dead code or legacy assets:** Remove unused inline CSS, dead transient flushers, and superseded template parts when replacing features.
- **Verify edits:** Run `php -l` on modified PHP files and `node --check` on modified JS files.
- **Compile SCSS:** After editing any file under `css/sassy/` or `css/*.scss`, recompile all 5 theme stylesheets using the global `sass` CLI: `sass css/tar-ps.scss:css/tar-ps.css css/tar-ps-archive.scss:css/tar-ps-archive.css css/tar-ps-blankcanvas.scss:css/tar-ps-blankcanvas.css css/tar-ps-prime.scss:css/tar-ps-prime.css css/tar-ps-withslider.scss:css/tar-ps-withslider.css --style=compressed`.

## Modern Web Guidance
- For any HTML, CSS, or client-side JS changes in this theme, run the `modern-web-guidance` skill (`npx -y modern-web-guidance@latest search "<query>"`) before writing code, and prefer Baseline web platform features (native `<dialog>`, `commandfor`/`command`, `scrollbar-width`, `aria-live`, `prefers-reduced-motion`).
- **Inspect plugin CSS before overriding:** When overriding styles for a third-party plugin (including Shadow DOM stylesheets), always read the plugin's actual CSS/JS first to verify selectors, specificity, and containing blocks before writing any override. Never guess CSS rules or modify third-party plugin files directly.
- **No `border` properties:** Avoid using CSS `border` properties in the `philsoc` theme — prefer spacing, background contrast, and subtle `box-shadow` elevation instead. If you introduce or leave a `border` where it isn't wanted, apologize directly and remove it immediately.
- **Reuse existing CSS and components — don't reinvent:** Before adding any new CSS class, inline `style="..."` block, or per-page stylesheet in `philsoc` or `psm-core`, inspect the shared stylesheets (`css/psm-dash.css`, `psm-core-dark.css`, theme SCSS) and reuse existing classes (`wrap`, `container-fluid col-g-fix`, `pcore-side-card`, `Pcore-table`, `pcore-pill`, `pcore-badge`, `pcore-empty`, etc.). When a layout pattern is needed on multiple pages (e.g., page card header, toolbar, table), define it once in the shared stylesheet instead of duplicating styles per file.
- **Audit with `modern-web-guidance` and `ponytail-audit`:** Follow Baseline web platform patterns and regularly audit for duplicated styles, dead CSS, and over-engineered wrappers.
