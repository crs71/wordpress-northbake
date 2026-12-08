# Northbake Bakery — concept WordPress site

A concept WordPress site for an invented bakery: a custom **block theme** (Full Site Editing, `theme.json`, patterns), a **custom post type** written in PHP, and a small **WooCommerce** shop in test mode.

> **Concept project by Cristian Costea — Northbake Bakery is not a real business.**

![Northbake Bakery on a laptop and a phone](docs/screenshot.jpg)

## Live demo

**[Open the live demo in WordPress Playground →](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/crs71/wordpress-northbake/v1.0/blueprint-web.json)**

WordPress runs inside your browser (PHP compiled to WebAssembly), so there is no server and nothing to install. The first start takes about half a minute: `blueprint-web.json` installs the theme and the plugin straight from this repo, adds WooCommerce and Yoast SEO from wordpress.org, then creates the demo content. You are logged in as admin, so you can open the dashboard, edit a workshop or place a demo order (nothing is charged). Every visit starts from a fresh copy.

The demo is pinned to the `v1.0` tag: both the blueprint and the theme, plugin and setup files it fetches come from that tag, so later commits to `main` do not change what visitors see. A new release means a new tag and a new link.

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
setup/seo.php                  Yoast SEO settings, site icon, Open Graph image
tools/og-image.html            source of the 1200×630 sharing image
blueprint.json                 how the site is assembled locally (mounts the folders above)
blueprint-web.json             the same site for the online demo (fetches the folders from GitHub)
```

## Status

- [x] Stage 1: local WordPress, base block theme, active theme
- [x] Stage 2: design in `theme.json` (palette, self-hosted DM Serif Display + DM Sans, spacing, buttons), six home page patterns, header/footer, page/single/journal/404 templates, demo pages and posts from `setup/content.php`
- [x] Stage 3: plugin `northbake-workshops` — `nb_workshop` custom post type (archive at `/workshops/`), six fields registered with `register_post_meta` and exposed in the REST API, an admin meta box with nonce + sanitising, sortable admin columns (date, seats left), the `[northbake_workshops limit="3"]` shortcode (upcoming dates only, seat badges) and a `northbake/workshop` Block Bindings source that fills the single workshop template
- [x] Stage 4: WooCommerce (installed by the blueprint) set up in code by `setup/shop.php` — EUR prices, pickup only (no shipping), 2 categories, 6 products with illustrations and one sale, `/menu/` as the shop page, mini-cart in the header, a branded checkout header, shop styles in `assets/css/shop.css`. **Demo checkout:** the only payment method is “Pay at pickup (demo)”, so orders can be placed end to end but nothing is charged; a store notice says so on every page
- [x] Stage 5: speed, SEO, live demo and demo video
  - [x] Yoast SEO (installed by the blueprint) configured in `setup/seo.php`: page titles and meta descriptions, excerpt-based descriptions for products and workshops, Open Graph image, noindex on cart/checkout/account
  - [x] site icon, WebP for every generated image size (`image_editor_output_format` in `functions.php`), self-hosted fonts
  - [x] accessibility fixes: AA contrast for the moss and eyebrow colours, heading order, the WooCommerce mini-cart drawer made `inert` while closed
  - [x] Lighthouse (mobile, local Playground): Accessibility 100, Best Practices 100, SEO 92 on home, menu, product and workshops. Performance is not measured: in Playground, PHP runs in WebAssembly and every page takes ~9 s to answer, which no real host does
  - [x] live demo in WordPress Playground (`blueprint-web.json`) and a 1-minute demo video
