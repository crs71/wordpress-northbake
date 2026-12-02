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
theme/northbake/               the block theme (mounted into wp-content/themes/northbake)
plugin/northbake-workshops/    the Workshops plugin: custom post type, meta box, shortcode, block bindings
setup/content.php              demo pages, posts and workshops, created at every start
blueprint.json                 how the site is assembled
```

## Status

- [x] Stage 1: local WordPress, base block theme, active theme
- [x] Stage 2: design in `theme.json` (palette, self-hosted DM Serif Display + DM Sans, spacing, buttons), six home page patterns, header/footer, page/single/journal/404 templates, demo pages and posts from `setup/content.php`
- [x] Stage 3: plugin `northbake-workshops` — `nb_workshop` custom post type (archive at `/workshops/`), six fields registered with `register_post_meta` and exposed in the REST API, an admin meta box with nonce + sanitising, sortable admin columns (date, seats left), the `[northbake_workshops limit="3"]` shortcode (upcoming dates only, seat badges) and a `northbake/workshop` Block Bindings source that fills the single workshop template
- [ ] Stage 4: WooCommerce with 6 products and a test checkout
- [ ] Stage 5: speed, SEO, demo video or live demo, case study
