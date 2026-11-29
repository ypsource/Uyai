# Changelog

## 0.1.0-dev — Stage B (unreleased)
- Added: block theme scaffold `theme/uyai` (theme.json v3 design tokens from approved v2 design, fluid type/spacing, self-hosted Newsreader + Hanken Grotesk).
- Added: header, announcement bar, footer template parts; templates for pages, posts, archive, search, 404, "Page without title".
- Added: patterns — hero slider, product showcase (Trending), product showcase (Curated), editorial trio, brand story, homepage composition.
- Added: hero slider as progressive enhancement over core Cover blocks (pause control, reduced motion, inert hidden slides).
- Added: block styles (eyebrow, light/outline/link buttons, editorial trio).
- Changed (approved deviations): muted text and hover colours darkened for WCAG AA; product price reveal limited to fine pointers.
- Dev tooling (not shipped): `dev/` Playground blueprint, block-markup normaliser, demo seeder.

## 0.1.1-dev — Stages C/D (unreleased)
- Added: WooCommerce templates (shop/archive, search results, single product, cart, checkout, order confirmation) using the theme header/footer; conditional `woocommerce.css` for buttons, forms, notices, cart/checkout, mini-cart, account, order received.
- Added: patterns — promo banner, testimonials, FAQ, call to action, journal, contact details. Semantic error/success colours.
- Fixed: section spacing presets were overridden by WordPress defaults (`defaultSpacingSizes: false`); header child margins; announcement font size; cart product-name style.

## 0.1.1-dev — Stage E fixes (unreleased)
- Fixed: content width now 1368px (design content box) so header, grids, hero and footer align on wide screens.
- Fixed: footer layout, My Account grid layout, announcement landmark, unique search landmarks, password-toggle target size.
- Added: first hero image `fetchpriority=high` and lazy later slides; preload of above-the-fold fonts.

## 0.1.1 — release candidate
- Added: `readme.txt`, `screenshot.png`, packaging script, starter products CSV, deployment/developer/licence/starter-content/acceptance docs. Theme declares "Tested up to 7.1".
- ZIP installed and verified on a clean WordPress + WooCommerce lab site. See `docs/ACCEPTANCE-REPORT.md` for outstanding blockers.

## 0.1.1 — lint pass
- Changed: theme files use LF endings; `functions.php` block-style registration refactored; pattern headers include `@package`; translators comment for slide label; removed an unused block style registration (`uyai-sticky-header`).
- Added: copyright notice in `style.css`, `phpcs.xml.dist`, `.gitattributes`.

## 0.1.1 — visual comparison fixes
- Fixed (matched to the approved design): announcement and header heights, root and section gaps, product card spacing, editorial trio grid and portraits, brand-story heading size/min-height/padding/natural-height image, footer spacing and logo, hero text rhythm, mobile hero controls, ultra-wide story cap.
- Added: `heading-2-md` font size preset; dev comparison tools (`dev/tools/measure.js`, `diff.js`).

## 0.2.0-dev - Design v3, stage 1 (unreleased)
- Source: updated design copied read-only to `design-reference/source-v3/` (homepage v2 revision, Shop, Product, Cart, Checkout, WooCommerce handoff). Original `design-reference/source/` untouched.
- Changed: header navigation (Essentials, Premium, Ready to Ship, Our Story), Contact and Account text links, "Bag (n)" presentation, mobile menu adds Hair Care, Contact and Account. Search link removed from the header per v3.
- Added: announcement bar currency switcher slot (WooPayments Multi-Currency block; hidden when the plugin is inactive).
- Added: `assets/css/motion.css` (scroll reveals, wipes, parallax, header shrink, button fill sweep, link underline redraw, card zoom), reduced-motion safe.
- Added: filter that stops WooCommerce injecting a second account block beside the mini-cart.
