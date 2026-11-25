# Stage A — Design & Technical Audit

Status: **draft for approval** · Date: 2026-11-25

## 1. Source inventory

Source: Claude Design export (artifact `eb46ca2b-b6a8-4532-a407-96412bab23d2`, project `182c2334…`). Originals remain in the artifact; read-only copies of the relevant files are in `design-reference/` (never edit these).

| File | Role | Status |
| --- | --- | --- |
| `UYAI Homepage v2.dc.html` | **Approved design** ("luxury redesign", entry page in `compat.json`) | Source of truth |
| `UYAI Homepage v2 -standalone src-.dc.html` | Same as v2; images routed through a bundler `__resources` shim | Identical design, ignore |
| `UYAI Homepage.dc.html` | v1 wireframe (Bodoni Moda/Jost, striped placeholders) | **Superseded**; used only for features v2 dropped (see §6) |
| `UYAI Homepage.html` (12 MB) | Bundled/rendered export | Not copied; redundant |
| `support.js`, `artifact-type/*` | Claude Design runtime (React-based `x-dc` renderer) | Tooling only; **not shipped** |
| `assets/*.png` (14) | Logo, 3 heroes, 5 portraits, 5 square product shots | Reusable (see §5 quality issues) |

Only **one page** exists in the design: the homepage. Everything else must be extended from the design system (§7).

## 2. Design system (extracted from v2)

**Fonts** (Google Fonts today): Newsreader (display/serif; weights 300/400, italic, opsz 6–72) and Hanken Grotesk (UI/body; 300/400/500).

**Colours**

| Token | Hex | Use |
| --- | --- | --- |
| base | `#F1ECE4` | page background, light buttons |
| sand | `#E4DCCF` | announcement bar, image placeholders, story section |
| line | `#DDD3C4` | borders/dividers |
| ink | `#2B2622` | text, dark sections |
| muted | `#7A6E62` | eyebrows, footer labels, legal |
| muted-on-sand | `#6E6257` | eyebrow on sand |
| body-on-sand | `#453C35` | paragraphs on sand |
| price | `#5A5048` | price text |
| accent (hover) | `#8C6E55` | link hover |
| light-on-dark | `#F7F3EE` / `#EDE5DA` / `#DDD3C4` / `#C9BBA8` | text on dark/hero |

**Type scale (fluid):** H1 `clamp(44px,6vw,92px)`/1.0 · H2 `clamp(38px,4.4vw,64px)` (also 44–80, 40–72 variants) · product name 21px serif · eyebrow 11px/0.24em uppercase · nav/CTA 12px/0.14–0.16em uppercase · body 16–17px/1.65–1.8, weight 300. No bold anywhere.

**Layout:** container 1480px, gutter `clamp(20px,4vw,56px)`, section padding `clamp(80px,10vw,140px)`, grid gap `clamp(20px,2vw,32px)`, product grid `auto-fill minmax(min(100%,250px),1fr)`. Radii: none (except round 44px hero arrows). No shadows. Single nav breakpoint at **1000px**.

**Components:** announcement bar · sticky blurred header (3-col: nav / logo / utilities) · full-screen mobile menu · hero slider (3 slides, cross-fade 1.4s + slow scale, 6.5s autoplay, arrows, counter, progress bars) · product card (square) · product card (3:4, centred) · "Edit" 3-column editorial (image / text / image, 1:2 portraits) · split brand story (image / text) · 4-column footer w/ legal row · buttons: solid-light, outline-light, underlined text link.

## 3. Page & section inventory (homepage)

| # | Section | Static/dynamic today | Native mapping |
| --- | --- | --- | --- |
| 1 | Announcement bar | static text | Header template-part paragraph (editable) |
| 2 | Header | static; `Bag (0)` is mock | Navigation, Site Logo, Search, WC Customer Account, WC Mini-Cart blocks |
| 3 | Mobile menu | JS toggle | Navigation block overlay menu |
| 4 | Hero slider | 3 hard-coded slides, JS state | Group of Cover blocks + tiny progressive-enhancement script (see ADR-004) |
| 5 | Trending Now | hard-coded names, **`$99` literal**, mock images | WC Product Collection (Best Sellers/Featured/hand-picked) |
| 6 | The Glamour Edit | static | Columns (Image / Text / Image) pattern |
| 7 | Curated for You | hard-coded, **`$99` literal** | Product Collection (hand-picked) **or** category tiles — see Q2 |
| 8 | Brand story | static | Media & Text pattern |
| 9 | Footer | static links | Footer template part: Columns, Navigation, Social Links, legal nav |

## 4. Static → dynamic & mock functionality

Mock/simulated and **not production-ready**: the `$99` price literal on every card; `Bag (0)`; hover state in React; 3 hero slides and all copy hard-coded in JS; "Wishlist" link in mobile menu (no feature behind it); all links are `#`; v1-only bag drawer/wishlist/newsletter use fake state.

All copy, images, links, product names, prices and categories must become editable content or WooCommerce data. Nothing is to be hard-coded in PHP/JS.

## 5. Findings & proposed least-disruptive resolutions

| # | Finding | Severity | Resolution |
| --- | --- | --- | --- |
| F1 | Product/portrait images are tiny (300×300 products, 400×800 portraits) and visibly upscaled on desktop and any 2× display; hero PNGs are ~1.5–2.1 MB each | High (fidelity + LCP) | Need higher-res originals from the owner (≥1200 px products, ≥1600 px portraits). Meanwhile import as-is, serve via WP responsive images; convert heroes to WebP/AVIF (~150–250 KB) with identical look |
| F2 | Hero: all 3 images eager in DOM; carousel autoplays with no pause control | High (LCP, WCAG 2.2.2) | First slide `fetchpriority=high`, others lazy; add pause/play button + stop on hover/focus; honour `prefers-reduced-motion`; keep visuals unchanged |
| F3 | Price appears **only on hover** (≥1000px) | High (touch, keyboard, WCAG 1.4.13/2.1.1) | Keep the hover-reveal on `(hover:hover) and (pointer:fine)` and also reveal on `:focus-within`; always visible otherwise (design already does this <1000px) |
| F4 | Contrast failures: muted `#7A6E62` on base = **4.22:1**, on sand **3.65:1**; `#6E6257` on sand **4.35:1**; hover `#8C6E55` **3.99:1** (all at 11–12px text, need 4.5:1) | Medium (WCAG 1.4.3) | Darken muted tokens by a few % (≈`#6F6357` on base, `#625649` on sand); hover accent → `#7A5E47`. Visually imperceptible; flag as deviation |
| F5 | Text over hero photo relies on a bottom gradient; contrast depends on the photo | Medium | Keep gradient; verify per image at build; editors get an overlay-opacity control (native Cover block) |
| F6 | Sticky header + hash anchors; `backdrop-filter` | Low | Add `scroll-margin-top`; keep blur (supported) |
| F7 | Header breakpoint 1000px vs. core Navigation overlay 600px | Medium (fidelity) | Small CSS override on core nav classes; document as maintenance risk (verify in current Gutenberg) |
| F8 | Mini-cart text `Bag (0)` vs. WC Mini-Cart block (icon + count) | Low | Style block as text "Bag (n)" via CSS; fall back to icon if WC changes markup |
| F9 | "Lace Front Collection" re-uses the same image as "Premium Hair Extensions" | Low | Owner to supply a unique image |
| F10 | Mobile menu lists "Wishlist" with nothing behind it | Low | Needs decision (Q4) |
| F11 | Fonts loaded from Google CDN | Medium (privacy/GDPR, perf) | Self-host variable woff2 via theme.json `fontFace` (both families are OFL — verify licence files at build) |
| F12 | "© 2026" hard-coded | Low | Editable footer text; optional current-year dynamic via small block filter |
| F13 | Body copy at weight 300 / 11 px caps | Low | Preserved; minimum 16 px body retained |

## 6. Gaps: pages, states and functionality **not** in the design

Needed for production (implemented in the existing design language; routine states done independently, anything requiring a new design direction flagged for approval):

**Commerce:** shop archive (+ pagination, sorting, filters), category/tag archive, product page (gallery, variations, stock, sale, reviews, related/upsell), search results (+ empty), mini-cart drawer (v1 had a drawer worth reusing), cart (+ empty), checkout (+ errors, payment failure), order confirmation, My Account (dashboard, orders, addresses, downloads, details), login / register / lost password, out-of-stock, sale badges, notices.

**Content:** About / "Our Story", Contact (form), legal (Terms, Privacy, Returns), blog index + single post + archive (design has none; handoff lists blog), 404, generic page, loading/validation/focus states.

**Dropped between v1 and v2 — need confirmation:** newsletter signup, wishlist, collection tabs, category tiles, "Best Sellers" nav link. v2 supersedes v1, so I will **not** build these unless you say so (Q3/Q4).

**Global/policy:** cookie/consent banner (jurisdiction-dependent), SEO/schema compatibility (Yoast/Rank Math), i18n/RTL, redirects (none, new site).

## 7. Technical audit of the prototype code

- **CSS:** 100% inline styles, no classes, no stylesheet. Reusable only as values; will be re-expressed as theme.json tokens + block styles + one small CSS file.
- **JS:** React runtime (`support.js`, 69 KB) is not needed. Behaviour to port: hero slider (~40 lines), hover price reveal (CSS only), responsive nav toggle (native block).
- **Dependencies to remove:** React runtime, `x-dc` runtime, Google Fonts CDN. Dependencies to add: **none** beyond WordPress, WooCommerce.
- **SEO:** design has one H1 per slide (three H1s swap via JS — only one in DOM, acceptable but needs a stable H1 in markup); no meta, schema, alt text on decorative heroes (empty alt is correct), but `portrait-orange`/`blonde` have empty alt; product alts come from names (good).
- **Security:** prototype has no forms/input; no secrets present. Risk is limited to future work.
- **Licensing:** images appear AI-generated or stock and have no provenance record → owner must confirm usage rights before launch. Fonts OFL.

## 8. Environment assessment

This machine has Node 24, npm, Git, Python — **no PHP, Composer, WP-CLI, Docker or Local**. No WordPress test site exists. Options (approval requested, see plan): **WordPress Playground CLI** (`@wp-playground/cli`, runs WP + PHP in WASM on Node, no install of PHP/MySQL; good for dev/screenshots, SQLite-based) or **Local by Flywheel / PHP+MySQL** for full WooCommerce payment-sandbox testing. Recommendation: Playground for daily dev, plus a real PHP/MySQL stack (Local) before Stage E.
