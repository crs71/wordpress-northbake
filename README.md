# Northbake Bakery — concept WordPress site

A concept WordPress site for an invented bakery: a custom **block theme** (Full Site Editing, `theme.json`, patterns), a **custom post type** written in PHP, and a small **WooCommerce** shop in test mode.

> **Concept project by Cristian Costea — Northbake Bakery is not a real business.**

## Run locally

The site runs on [WordPress Playground](https://wordpress.github.io/wordpress-playground/) (PHP + WordPress inside Node, with SQLite). There is no separate install; it only needs Node 20+ and an internet connection at start (the blueprint downloads WooCommerce from wordpress.org).

```bash
npm run wp          # http://127.0.0.1:9400 — logged in as admin
```

`blueprint.json` builds the site at every start: site options, the active theme, the Workshops plugin, WooCommerce and the demo content. The repo holds only our own code:

```
theme/northbake/               the block theme (mounted into wp-content/themes/northbake)
plugin/northbake-workshops/    the Workshops plugin: custom post type, meta box, shortcode, block bindings
setup/content.php              demo pages, posts and workshops, created at every start
setup/shop.php                 WooCommerce settings, categories and products
blueprint.json                 how the site is assembled
```

## Status

- [x] Stage 1: local WordPress, base block theme, active theme
- [x] Stage 2: design in `theme.json` (palette, self-hosted DM Serif Display + DM Sans, spacing, buttons), six home page patterns, header/footer, page/single/journal/404 templates, demo pages and posts from `setup/content.php`
- [x] Stage 3: plugin `northbake-workshops` — `nb_workshop` custom post type (archive at `/workshops/`), six fields registered with `register_post_meta` and exposed in the REST API, an admin meta box with nonce + sanitising, sortable admin columns (date, seats left), the `[northbake_workshops limit="3"]` shortcode (upcoming dates only, seat badges) and a `northbake/workshop` Block Bindings source that fills the single workshop template
- [x] Stage 4: WooCommerce (installed by the blueprint) set up in code by `setup/shop.php` — EUR prices, pickup only (no shipping), 2 categories, 6 products with illustrations and one sale, `/menu/` as the shop page, mini-cart in the header, a branded checkout header, shop styles in `assets/css/shop.css`. **Demo checkout:** the only payment method is “Pay at pickup (demo)”, so orders can be placed end to end but nothing is charged; a store notice says so on every page
- [ ] Stage 5: speed, SEO, demo video or live demo, case study
