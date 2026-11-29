# Architecture & Decision Log

Status: **proposed — awaiting approval** · Date: 2026-11-25
Platform versions to be verified against current official docs at Stage B start and recorded in `TEST-RECORD.md`. Statements below about WooCommerce/Gutenberg behaviour are from working knowledge and **must be re-checked** against developer.woocommerce.com and developer.wordpress.org before implementation.

## Options evaluated

| | A. Block theme (FSE) | B. Modern classic + theme.json | C. Hybrid (block theme + classic WC templates where needed) |
| --- | --- | --- | --- |
| No-code editing of header/footer/templates | Excellent (Site Editor) | Limited (Customizer/widgets) | Excellent except classic-template pages |
| Homepage/section editing | Native blocks + patterns | Blocks in page content only | Native |
| WC Cart/Checkout blocks | Native, default | Supported | Native |
| Classic-hook plugins (single product, archive) | Partly via Classic Template block / compat layer; some plugins need adaptation | Full | Full where classic templates retained |
| Update resilience / lock-in | Good (standard core features) | Good | Moderate (template overrides to maintain) |
| Complexity / bloat | Lowest | Low | Higher |

## Recommendation: **A — native block theme, with targeted classic fallbacks**

A block theme meets the brief's top priorities (no-code control of every section, global styles, reusable patterns, no builder lock-in). Compatibility with the WooCommerce ecosystem is protected by: using WooCommerce's own blocks/templates (no custom commerce), keeping Cart/Checkout as **blocks** (Store API extension points; WC default) while not removing the classic shortcode pages' support, and preserving the Classic Product Template fallback for single product/archives so hook-based extensions still have an injection path. Whether the single-product template ships blockified or classic-wrapped by default is a decision to be validated in Stage D against tested free extensions (ADR-006).

## ADR log

| ID | Decision | Rationale | Status |
| --- | --- | --- | --- |
| ADR-001 | Block theme, `theme.json` v3, no build step required in production | Native editing, Global Styles; "no Node on hosting" requirement | Proposed |
| ADR-002 | **No page builders, no frameworks, no jQuery of our own**; vanilla JS only where needed (~1 file, hero slider) | Anti-bloat requirements §4/§11 | Proposed |
| ADR-003 | Design tokens in `theme.json` (palette, fluid font sizes, spacing scale, layout 1480px, element styles, block styles); CSS custom properties only for what theme.json can't express | Global changes propagate; editor/front parity | Proposed |
| ADR-004 | Hero slider = **Group of core Cover blocks** (one per slide) + registered `uyai/hero-slider` *block style* + ~1–2 KB view script and CSS. No custom block. Without JS: slides stack gracefully / first slide shown. Pause control, reduced-motion, keyboard accessible | Core has no carousel; custom block is last resort; keeps content in native blocks | Proposed — **needs approval** |
| ADR-005 | Product grids = WooCommerce **Product Collection** block with theme-provided patterns (Trending: Best-sellers/Featured; Curated: hand-picked). Card styled via block styles/theme.json, not template copies | Data comes from WC; extensible; no hard-coded IDs | Proposed |
| ADR-006 | Single product, shop, archive, cart, checkout, account use **WooCommerce block templates** registered in theme `templates/`; keep Classic Product Template block available as documented fallback if tested extensions require hooks | Interop without custom templates | Proposed — validate in Stage D |
| ADR-007 | Header/footer as **template parts**; announcement bar is its own part (so only the header sticks); mobile menu = core Navigation overlay with CSS to match design and 1000px breakpoint | Native; editable | Proposed |
| ADR-008 | Fonts self-hosted (Newsreader variable, Hanken Grotesk) via theme.json `fontFace`, latin subset, `font-display: swap`, preload the display face used in LCP | Privacy + CWV | Proposed |
| ADR-009 | Images: import to Media Library, WP generates srcset; theme registers needed sizes only; hero in WebP/AVIF | CWV, Media Library control | Proposed |
| ADR-010 | **Theme = presentation only.** No CPTs/business data. A companion plugin is **not planned**; revisit only if a requirement must outlive theme switches (e.g. starter importer) | Separation requirement | Proposed |
| ADR-011 | Starter content: optional block patterns + a WXR/JSON export and CSV products, imported **explicitly** by an admin, idempotent | Safe activation requirement | Proposed |
| ADR-012 | Forms: Contact via a compatible free plugin or core-only mailto fallback; newsletter via the user's ESP plugin; theme provides styles only | Don't build parallel functionality | Proposed — Q3 |
| ADR-013 | SEO: no theme SEO; keep Woo structured data; test with Yoast and Rank Math | Requirements §15 | Proposed |
| ADR-014 | Contrast-token adjustments (F4) accepted as minimal accessibility deviation | WCAG 2.2 AA | **Needs approval** |
| ADR-015 | Hover-reveal price retained on fine pointers only (F3) | Accessibility without redesign | **Needs approval** |
| ADR-016 | **Design v3 (2026-11-28): keep the block theme.** The v3 handoff recommends a classic PHP theme; the owner decided to keep the block theme. Shop, cart, checkout and product pages are built as block templates (WooCommerce blocks) plus targeted custom pieces. Supersedes the handoff's theme-type advice only | Native editing, Site Editor, no rebuild | **Approved** |
| ADR-017 | Currency selector = **WooPayments Multi-Currency** (free to install; per-transaction fees; limited to supported countries and requires WooPayments as the gateway). The theme only places the plugin's switcher block in the announcement bar and hides the label when the plugin is inactive. No rates stored in the theme | No custom currency code | **Approved** |
| ADR-018 | Cap size and colour = **product add-ons** (free plugin, see ADR-025; paid official plugin only with separate approval); Length, Lace and Density stay variation attributes | Avoids 324 variations per wig | **Approved**, plugin TBD |
| ADR-019 | Header wording follows v3: Essentials, Premium, Ready to Ship, Our Story; Contact and Account as text links; "Bag (n)" drawn by CSS over the native Mini-Cart block (label is a translatable string passed as a CSS variable). Search link dropped (v3 removed it). WooCommerce's auto-inserted Account block is unhooked | Matches approved design, stays native | **Approved** |
| ADR-020 | Motion lives in one CSS file (`assets/css/motion.css`), no JS, all inside `prefers-reduced-motion: no-preference`, scroll effects inside `@supports (animation-timeline)`. Utility classes (`uyai-reveal`, `uyai-wipe`, ...) are documented and applied to the homepage compositions by selector | Handoff motion spec without bloat | **Approved** |

## Proposed theme structure

```
uyai/ (theme, slug "uyai", text domain "uyai")
├─ style.css            (header only + small non-token CSS, or assets/css/)
├─ theme.json
├─ functions.php        (supports, block styles, pattern categories, enqueue)
├─ templates/           index, front-page, home, page, single, archive, search, 404,
│                       woocommerce: archive-product, single-product, product-search-results,
│                       taxonomy-product_cat/tag, page-cart, page-checkout, order-confirmation
├─ parts/               announcement, header, footer (+ mini-cart drawer, product-card later)
├─ patterns/            hero-slider, product-showcase, collection-grid, editorial-trio,
│                       brand-story, promo-banner, testimonials, faq, newsletter,
│                       cta, contact, editorial/blog, announcement
├─ assets/fonts, assets/images, assets/js/hero-slider.js, assets/css/
├─ styles/              optional style variations (e.g. dark)
└─ inc/                 (small, hooks only; no business logic)
```

## Interoperability principles (applied throughout)

Hooks/filters left intact; no `remove_action` of Woo core output for looks; styling via theme.json/block styles rather than overriding third-party selectors; HPOS-neutral (theme never touches orders); notices never suppressed; Cart/Checkout extensions through Store API/block integrations; compatibility documented as *tested / expected / known incompatible* in `docs/COMPATIBILITY.md` (to be created in Stage E).

## Known risks

1. Core Navigation overlay breakpoint (600px) differs from design (1000px) → CSS override, maintenance burden.
2. WC Mini-Cart block markup may change between releases; "Bag (n)" text styling depends on it.
3. Hook-based product-page extensions may not render in blockified templates (mitigation ADR-006).
4. Source imagery resolution (F1) limits achievable fidelity regardless of code.
5. Hero slider is the only custom-behaviour piece; must be kept small and tested in the Site Editor.
6. No local PHP/WP environment yet (blocker for testing; see plan).

| ADR-021 | Shop filters = WooCommerce **Product Filters** blocks using *taxonomy* filters for `product_cat`, `pa_product-type` and `pa_lace` (not attribute-ID filters), so the template does not depend on site-specific attribute IDs. Requires attributes with the slugs `product-type` and `lace`, and "Enable archives" on, so the card can print the type | Native, portable, no JS | **Approved** (stage 2) |
| ADR-022 | Stock wording ("Ready to ship", "Made to order") by a front-end `gettext` filter plus CSS badges driven by the product's stock class; no custom block | Handoff rule: availability comes from stock status and backorders | **Approved** (stage 2) |

| ADR-023 | Cart and Checkout stay the **WooCommerce Cart and Checkout blocks** (page content stays editable); the theme only restyles them and swaps the header on checkout and order confirmation. Free-shipping progress is a small progressive-enhancement script that reads the cart data store; the threshold comes from the free-shipping method in WooCommerce shipping settings, never hardcoded | Keeps Woo/gateway compatibility and no-code editing | **Approved** (stage 3) |

| ADR-024 | Product page uses WooCommerce's **Add to Cart with Options** block (variation chips = pills, fires the classic `woocommerce_before_add_to_cart_button` hook so add-on plugins render) instead of a custom variation UI. Cap size and Colour are add-on fields (plugin), Length, Lace and Density are variations | Native first; plugin interoperability | **Approved** (stage 4) |
| ADR-025 | Add-ons plugin = **Flexible Product Fields (free)**, chosen after a trial of two plugins. Advanced Product Fields rendered and validated but did not show selections in the Cart/Checkout blocks (it only prints them when `is_cart()` or `is_checkout()` is true, false for the Store API). Flexible Product Fields passes Cap size and Colour to the Store API item data (shown in the Cart block and saved to the order), validates required fields with a WooCommerce error banner, and has no hook gating. Free version covers radio fields assigned to a product | Compatibility with Cart/Checkout blocks | **Approved** (owner chose "try other plugins"; verified in the lab) |
| ADR-026 | Size guide, mobile buy bar and no-reload add are small progressive enhancements (`product.js`, native `<dialog>`); each fails back to normal behaviour | Handoff behaviours without bloat | **Approved** (stage 4) |
