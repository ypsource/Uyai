# Implementation Plan

Status: Stages 0, B, C, D, E and F executed 2026-11-25 in a lab environment; see docs/ACCEPTANCE-REPORT.md for remaining blockers.

## Stage 0 — Setup (on approval)
- [ ] `git init`, baseline commit of docs + untouched `design-reference/` (needs your OK to commit).
- [ ] Test environment: WordPress Playground CLI (Node) for dev; Local (PHP/MySQL) before Stage E. Record exact WP / WooCommerce / PHP versions.
- [ ] Capture reference screenshots of v2 at 1440, 1024, 768, 390 (and 320/2560 extremes) into `design-reference/screenshots/`.
- [ ] Confirm current official docs for WC block templates, Product Collection, Navigation overlay, theme.json version.

## Stage B — Theme foundation (≈ 1–2 days of work)
1. Scaffold `wp-content/themes/uyai/`; `theme.json` with palette, fluid type, spacing, layout, element + block styles.
2. Self-hosted fonts; enqueue strategy; editor styles parity.
3. Template parts: header (announcement + nav/logo/utilities), footer; core templates (index, page, single, archive, search, 404).
4. Pattern categories + first patterns: announcement, hero slider, product showcase, editorial trio, brand story.
**Exit:** blank site shows header/footer matching design; Global Styles edits propagate.

## Stage C — Homepage conversion
Compose front-page from patterns; hero slider script (ADR-004); Product Collection cards styled to the two card variants; import images; side-by-side screenshot diff vs. reference at 4 widths; fix deviations or log them.
**Exit:** homepage matches v2 within agreed tolerance; every text/image/link editable in the Site Editor.

## Stage D — WooCommerce
Shop/archive, single product (simple/variable/grouped/external/virtual/downloadable), mini-cart drawer, cart + empty, checkout (+ errors/payment failure), order confirmation, My Account suite, login/register/reset, search + empty, out-of-stock/sale states, notices, pagination, 404. Classic-fallback verification (ADR-006).
**Exit:** guest + registered checkout works with a sandbox gateway (WooCommerce's built-in test methods — no live payments).

## Stage E — QA
WPCS/PHPCS, PHP lint, Theme Check, plugin-check, ESLint/Stylelint, console/debug log, deprecations; manual keyboard + screen-reader passes (WCAG 2.2 AA); Lighthouse/CWV on home/shop/product/cart/checkout; no-code owner simulation; compatibility run with representative **free** extensions (e.g. Yoast SEO, Rank Math, a wishlist, a variation-swatch, a Stripe-test or PayPal-sandbox gateway, a multilingual plugin) → `COMPATIBILITY.md`; WooCommerce-inactive behaviour; theme switch data-survival test; clean-install ZIP test.

## Stage F — Delivery
Installable ZIP (production files only), optional starter content (WXR + product CSV + media), admin & store-manager guides, developer docs, security/performance/accessibility assessments, dependency & licence inventory, deployment/rollback, changelog, known limitations. **No production deployment without your approval.**

## Maintained project documents
`docs/ARCHITECTURE.md` (decision log), `docs/IMPLEMENTATION-PLAN.md` (this), `docs/TEST-RECORD.md` (created at Stage B with results only for tests actually run), `CHANGELOG.md` (created with first commit).

## Decisions I need from you

| # | Question | My recommendation |
| --- | --- | --- |
| Q1 | Approve **block-theme architecture** (A) and the hero-slider approach (ADR-004)? | Yes |
| Q2 | "Curated for You": are the tiles **products** (price shown) or **categories**? | Products (hand-picked Product Collection) since a price is shown; category tiles possible instead |
| Q3 | Newsletter signup (was in v1, absent in v2): include? Contact form / email plugin preference? | Omit newsletter unless wanted; provide pattern only |
| Q4 | Wishlist (mentioned in v2 mobile menu only) — drop the link, or support via a free plugin? | Drop link; add plugin later if wanted |
| Q5 | Accept accessibility deviations ADR-014 (slightly darker muted text/hover colours) and ADR-015 (hover price only on fine pointers)? | Yes |
| Q6 | Can you supply **higher-resolution product/portrait images** and confirm image usage rights? | Needed for full fidelity |
| Q7 | Test environment: OK to install WordPress Playground CLI via npm now, and Local (PHP/MySQL) later? | Yes |
| Q8 | Store scope: currency, shipping/tax regions, payment gateways, product types (variable wigs by length/texture?), languages/RTL? | Needed for Stage D scoping |
| Q9 | Blog / About / Contact / legal pages: design in the existing language and proceed without further review? | Yes (routine) |
