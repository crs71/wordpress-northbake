# Northbake Bakery — concept WordPress site

A concept WordPress site for an invented bakery: a custom **block theme** (Full Site Editing, `theme.json`, patterns), a **custom post type** written in PHP, and a small **WooCommerce** shop in test mode.

> **Concept project by Cristian Costea — Northbake Bakery is not a real business.**

## Run locally

The site runs on [WordPress Playground](https://wordpress.github.io/wordpress-playground/) (PHP + WordPress inside Node, with SQLite). There is no separate install; it only needs Node 20+.

```bash
npm run wp          # http://127.0.0.1:9400 — logged in as admin
```

`blueprint.json` builds the site at every start: site options, the active theme and, later, pages, WooCommerce and demo content. The repo holds only our own code:

```
theme/northbake/    the block theme (mounted into wp-content/themes/northbake)
blueprint.json      how the site is assembled
```

## Status

- [x] Stage 1: local WordPress, base block theme, active theme
- [x] Stage 2: design in `theme.json` (palette, self-hosted DM Serif Display + DM Sans, spacing, buttons), six home page patterns, header/footer, page/single/journal/404 templates, demo pages and posts from `setup/content.php`
- [ ] Stage 3: “Workshops” custom post type + a shortcode or block
- [ ] Stage 4: WooCommerce with 6 products and a test checkout
- [ ] Stage 5: speed, SEO, demo video or live demo, case study
