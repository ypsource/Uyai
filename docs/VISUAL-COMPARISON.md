# Visual comparison against the approved design

Date: 2026-11-25 · Theme 0.1.1 · Lab environment (WordPress Playground, WooCommerce 11.3.1)

## Method
The approved `UYAI Homepage v2.dc.html` was rendered locally (read-only copy of the Claude Design export, original untouched) next to the WordPress homepage in the same browser at the same viewport width. `dev/tools/measure.js` records the document-space rectangle (x, y, width, height) of 23 landmarks on each page (announcement bar, header, logo, hero and hero title, section containers, section headings, first and last product images, product name, the editorial portraits, curated cards, story section, footer and footer logo). `dev/tools/diff.js` reports any landmark that differs by more than 1 px. This is a geometry comparison, not an image diff: it proves layout, sizes and spacing match, and it was supplemented by side-by-side screenshots for colour, type and imagery. A per-pixel image diff was not produced because the browser tool returns screenshots to the reviewer rather than to files.

The WordPress side was measured logged in with the admin bar hidden. At 768 px the WordPress admin bar's 46 px offset makes the sticky header sit 12 px lower than it would for visitors; that is a measurement artefact, not a visitor-facing difference.

## Results (after fixes)
| Viewport | Total page height (reference / theme) | Landmarks outside 1 px |
| --- | --- | --- |
| 2560 | 5673 / 5673 | Section container boxes of Trending and Curated (the design caps those section boxes at 1480 px; the theme keeps them full width with identical content positions, same background colour, so nothing differs visually); story heading 2 px |
| 1440 | 5420 / 5420 | Story heading 3 px |
| 1024 | 6399 / 6400 | Story heading 3 px |
| 768 | 7802 / 7809 | Up to 7 px cumulative from story and footer (sub-line text rhythm); header offset is the admin-bar artefact above |
| 390 | 9211 / 9218 | Up to 7 px cumulative |

## Deviations found by this comparison and fixed
Announcement bar height; header height (search field forced 54 px and 44 px touch minimums on desktop); 29 px gaps between template parts and between full-bleed sections; product card spacing and line heights; editorial trio column gap, image proportions, auto-fit column behaviour at 782 to 1200 px and text-column padding; brand-story heading size, min-height, padding and natural-height image; footer label spacing, line heights and logo size; hero text rhythm and mobile controls spacing; content width above 1590 px; story content cap on ultra-wide screens.

## Deliberate or remaining differences
| Item | Status |
| --- | --- |
| Header text: design shows "Search / Account / Bag (0)"; theme shows "Search / My account / cart icon with count" | Known (WooCommerce blocks); documented in KNOWN-LIMITATIONS |
| Product order and category labels in the demo ("Wig", "Lace wig" vs category names) | Demo data only; the design's labels were hand-typed, the theme shows WooCommerce category names |
| Muted text and hover colours slightly darker | Approved accessibility deviation (ADR-014) |
| Price reveal only on mouse hover devices | Approved (ADR-015) |
| Hero slide controls have an added pause button | Accessibility addition (WCAG 2.2.2) |
| Story section height follows the portrait photo's proportions (1425 px tall at 1440), exactly as in the reference; a landscape photo gives a shorter section (minimum 440 to 820 px) | Reproduces the reference; worth knowing when replacing the image |
| Not compared: hover and animation timing, sticky header behaviour while scrolling, mobile menu overlay against the reference, all pages other than the homepage (the design has none) | Not verified |
