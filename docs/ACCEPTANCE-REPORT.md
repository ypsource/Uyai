# Acceptance report (Stage F)

Package: `dist/uyai-0.1.1.zip` (57 files, ~1.0 MB, SHA-256 `3379ca6315345c35cf136be4ffc7ad6b7e83d89474c1bec0f8da389977254168`; rebuild with `python dev/tools/package.py`, the checksum changes if any file changes).

Verdict: **release candidate, not signed off.** The theme installs and runs, but several required checks could not be run in this environment. They are listed as blockers below rather than treated as passed.

## Acceptance criteria (docs/HANDOFF.md section 10)
| Criterion | Status | Evidence / gap |
| --- | --- | --- |
| Faithfully reproduces the approved design | **Partly verified** | Measured values match the design source (spacing, type, header height, content width, hero). Layout compared against the rendered reference at five widths: every landmark within 1 px except a few 2 to 7 px text-rhythm differences (docs/VISUAL-COMPARISON.md). Known deviations: contrast tokens, price reveal on fine pointers only, account/cart header text (see KNOWN-LIMITATIONS) |
| WordPress manages content, WooCommerce manages commerce | Met | Theme holds no business data; products/orders/pages live in core/WooCommerce |
| Non-technical admin can operate and customise | **Partly verified** | All sections are native blocks/patterns/template parts; a template-part edit via the REST path used by the Site Editor worked and reverted. No human walkthrough of the editor UI |
| Third-party extensions integrate through supported mechanisms | Not verified | Only WooCommerce core was tested; no extension compatibility run |
| No unnecessary bloat; data survives theme change | **Partly verified** | No third-party requests, no JS libraries, one 5 KB script. Theme-switch data survival was not exercised (activation request did not switch) |
| Security and quality checks executed; critical journeys tested | **Partly** (code checks complete; journeys partial) | ESLint, stylelint, axe, manual security grep done. PHP lint, WordPress-Extra/Docs coding standards, PHP 7.4+ compatibility and Theme Check (4,868 tests) all pass. Guest checkout with cash-on-delivery passed; other journeys untested |
| Installs on a clean supported WordPress | Met (one environment) | ZIP uploaded into a fresh WordPress 7.x + WooCommerce 11.3.1 + PHP 8.3 (Playground): activates, 12 patterns, 15 templates and 3 parts all valid, home/shop/cart/account 200, 404 correct, no theme notices in debug log |
| Known limitations documented; ZIP verified | Met | `docs/KNOWN-LIMITATIONS.md`; ZIP integrity tested and installed |
| No production deployment | Respected | Nothing deployed |

## Blockers / required before launch
1. ~~Run PHP lint, WPCS/PHPCS and Theme Check~~ Done 2026-11-25 (see TEST-RECORD). Plugin Check applies to plugins, not themes, so it is not applicable.
2. Install and test on a real PHP/MySQL host (not Playground), including the payment gateway(s) you will use in their sandbox modes.
3. Supply high-resolution images and confirm image rights (design images are 300 px to 400 px wide).
4. Keyboard and screen-reader pass; Lighthouse and field Web Vitals on a production-like host.
5. Test the extensions you actually need (see COMPATIBILITY.md) and registration, lost-password, coupon and error flows.
6. ~~Pixel comparison~~ Geometry comparison done at 2560/1440/1024/768/390 (see docs/VISUAL-COMPARISON.md); a per-pixel image diff and non-homepage pages are not covered.
7. Decisions: font weight trade-off, header text ("Account"/"Bag"), wishlist, newsletter.

## Deliverables present
Theme ZIP and source (`theme/uyai`), preserved design source (`design-reference/`), architecture and decision log, Stage A audit, implementation plan, test record, compatibility matrix, known limitations, administrator guide, starter-content guide and products CSV, developer notes, deployment/rollback guide, dependency and licence inventory, changelog.
Not produced: separate WooCommerce store-management guide beyond ADMIN-GUIDE; migration/redirect map (new site, no legacy URLs); a standalone security/performance assessment beyond TEST-RECORD.


## Update: design v3 (theme 0.2.0, 2026-11-29)
Package: `dist/uyai-0.2.0.zip` (61 files, about 1.05 MB, SHA-256 `4aa97e522fc96deb10ef8b807363f1913a148577c3766f91bd63086a610561ad`). Verdict unchanged: **release candidate, not signed off**.
Delivered: header and footer from v3, motion, Shop with native filters, Cart, Checkout with minimal header, free-shipping bar, Product page with pills, add-ons, size guide, mobile buy bar and bag drawer.
New or changed open items:
1. **Add-ons in the cart:** the trialled free plugin does not show Cap size and Colour in the Cart/Checkout blocks (ADR-025). Owner decision needed.
2. WooPayments Multi-Currency not installed or tested; confirm your country is supported and that WooPayments is your gateway.
3. Per-pill price change ("+$60"), round colour swatches, inline validation alert and some WooCommerce wording differ from the design (KNOWN-LIMITATIONS).
4. Theme Check, keyboard and screen-reader pass, Lighthouse, real host and gateway testing still to do; v3 pages were not image-diffed against the reference.
5. Shop, product, cart and checkout copy still contains placeholders: prices, production time, delivery and returns text, sourcing claims, images in higher resolution.
