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

## 0.2.0-dev - Design v3, stage 2: Shop (unreleased)
- Changed: `archive-product` template now follows the Shop design: breadcrumb, eyebrow + title + intro, result count and sorting, filter sidebar (Collection, Product type, Lace, Availability, Clear all filters), 4:5 product cards with a "Ready to ship" / "Made to order" badge and a "Collection . Type" line, empty state.
- Filters use the WooCommerce Product Filters blocks (native layered navigation, no custom JS). Below the block's own breakpoint they collapse into a "Filter products" button and overlay.
- Added: storefront wording filter (stock statuses read "Ready to ship" and "Made to order" on the front end only); translatable badge labels passed to CSS as variables.
- Dev: `dev/tools/normalise.js` (runs sources in `dev/src` through the block editor into the theme); seed data now matches the design catalogue (Essentials / Premium collections, Product type and Lace attributes).

## 0.2.0-dev - Design v3, stage 3: Cart and Checkout (unreleased)
- Changed: cart (breadcrumb, "Your bag" title, sand order-summary panel, 4:5 line-item images, bordered quantity stepper, sand empty state), checkout (minimal header part with Back to bag / logo / Secure checkout, sand summary panel, sand selected shipping and payment options, 52 px fields, 56 px place-order button). Order confirmation uses the minimal header too.
- Added: free-shipping progress bar above the cart (`assets/js/free-shipping.js`, about 2 KB, reads the Blocks cart store and the minimum from the store's free-shipping method; adds nothing if no minimum is set).
- Added: template part `header-checkout`; cross-sell heading reads "Finish the look".

## 0.2.0-dev - Design v3, stage 4: Product page and bag drawer (unreleased)
- Changed: single product template: breadcrumb, gallery with side thumbnails (below at narrow widths), buy panel (category and type line, 56 px title, price and duties note, short description), native Add to Cart with Options block (variation chips as pills), add-on fields styled as pills, "Add to bag" button and availability line, store-wide shipping note, accordion (core Details blocks: About this piece uses the product description), promise strip, product details and reviews, "You may also like".
- Added: size guide dialog (native dialog element, opened from a link under the options); mobile buy bar; add to bag without page reload; bag drawer opens after adding (Mini-Cart "open drawer" behaviour) with the free-shipping bar inside.
- Added: `assets/js/product.js` (about 2 KB, product pages only); free-shipping bar now also works on pages without the cart data store.
- Changed: "Add to cart" reads "Add to bag" on the front end.
- Dev: `dev/tools/seed-variable.js` builds the 36-variation demo wig and its add-ons.

## 0.2.0-dev - Product page: shorter buy column (unreleased)
- Changed: tighter spacing in the product buy column (options, add-on pills, accordion rows) and "About this piece" closed by default; the gallery, not the buy column, is now sticky on wide screens. The admin-only "Save product config" helper of Flexible Product Fields is hidden on the storefront. Column height at 1440 px: about 1630 px down to about 1290 px with the demo wig.
- Fixed: bag drawer items: image no longer overlaps the name, duplicate hidden thumbnail no longer shows, quantity box sized to 112 x 40 px.
- Fixed: stray green dot above "Add to bag" (empty stock line) is hidden.
- Added: shop loading feedback: while filters, sorting or paging fetch results the grid dims and a thin progress bar shows at the top (`assets/js/shop.js`, about 1 KB, shop and product archives only; static bar with reduced motion).
- Added: Appearance > UYAI Help admin page for the site owner: live setup checklist, quick links and how-to answers (read-only, admin only, nothing stored).

## 0.2.1 - Release
- Version raised to 0.2.1: includes the product column, bag drawer, stock dot, shop loading feedback and UYAI Help changes listed above.

## 0.2.2 - Homepage v3
- Changed: homepage composition now follows the revised homepage design: hero copy and links, promise strip, collections (Essentials, Premium), bestsellers with All / Ready to ship links and stock badges, The Glamour Edit, hair care feature, our story with founder note, newsletter (Subscribe is a mailto link: replace it with your email plugin signup).
- Added: patterns Promise strip, Collections, Hair care feature, Newsletter; Bestsellers pattern replaces Trending. Existing pages keep the old content until the pattern is inserted again (patterns are copied into pages, not live).
- Deviations: no "From $x" price on collection cards (it would be hard-coded commerce data); All / Ready to ship open the shop instead of filtering in place.

## 0.2.3 - Updater
- Added: companion plugin UYAI Theme Updater (`plugin/uyai-updater`, 1.0.0) that offers theme updates from the public GitHub releases in Dashboard > Updates. Replaces Git Updater.
- Changed: removed the Git Updater header lines from `style.css`; the release workflow also attaches the plugin ZIP; `phpcs.xml.dist` covers the plugin.

## 0.2.4 - Pattern validity
- Fixed: patterns showed "Block contains unexpected or invalid content / Attempt recovery" in the editor (hero slider covers, collections headings, FAQ details, brand story). Every pattern is now rebuilt from its block attributes and verified to parse back with no invalid block (dev/tools/normalise.js does this check). Founder monogram is now a CSS-drawn group.

## 0.2.5 - Button fix
- Fixed: link-style buttons rendered as solid dark rectangles and light buttons showed a permanent tan fill. The button variation rules in theme.css used the `background` shorthand, which reset the hover-sweep settings (repeat, size, position) from motion.css. They now set only `background-color`. Found on the live site by reading computed styles; verified by an audit of every button (no gradient with wrong size or repeat).

## 0.2.6 - Collection images
- Fixed: homepage collection images stayed at their 400px file width because the image link was inline. They now fill the card at 4:5 with object-position center 25%, as in the design.

## 0.2.7 - Product image focus
- Added: product photos (grids, gallery, thumbnails, cart, checkout) use object-position center 20% via the --uyai-image-focus custom property, so hair is less likely to be cropped at the top.

## 0.2.8 - Top-aligned product photos
- Changed: --uyai-image-focus is now `center top` (was `center 20%`). Tall full-length photos were losing the top of the hair at a 20% anchor.

## 0.2.9 - The Evening Edit
- Changed: the editorial trio pattern now reads "The Evening Edit" with occasion-led copy and the button "Shop the Evening Edit". Affects newly inserted patterns only.

## 0.2.10 - Section gap
- Fixed: the gap between Collections and Bestsellers was two section paddings (280px on desktop); the Bestsellers top padding is now removed after #ranges, matching the design.

## 0.2.11 - Footer
- Fixed: an empty trailing paragraph on a page left a thin strip above the footer; it is now hidden.
- Added: "Website by Coble Studios" link in the footer legal line.

## 0.2.12 - Clickable collection cards
- Changed: the whole homepage collection card (image and text) links to its category through the card's one link, so saved pages work without editing.

## 0.2.13 - Hero overlay
- Changed: the "Hero shade" gradient is darker at the bottom (70%), starts higher (30%) and adds a left-side shade, improving hero text contrast. Existing slides pick it up automatically.

## 0.2.14 - Tagline
- Added: "The Art of Beautiful Hair™" as the first hero slide eyebrow (new pages only) and above the footer description (footer template part).

## 0.2.15 - Updater check link
- Added: UYAI Theme Updater 1.1.0 adds a "Check for updates now" link on the Plugins screen. It clears the update caches, checks GitHub immediately and shows whether the theme is up to date, an update is available, or GitHub could not be read. Install the 1.1.0 ZIP over the old plugin to get it.

## 0.2.16 - Newsletter card
- Changed: newsletter pattern is now a light card (UyaiByKoko, Become a Uyai Gem., invitation copy, tagline) with a [mailpoet_form id="1"] slot and matching form styles. Requires the free MailPoet plugin and a form with ID 1; applies to newly inserted patterns only.

## 0.2.17 - Footer credit removed, encoding fix
- Removed: "Website by Coble Studios" from the footer template part.
- Fixed: 0.2.16 shipped functions.php and style.css with a byte-order mark and a corrupted ellipsis (breaking the "Finish the look" wording). Both restored.
