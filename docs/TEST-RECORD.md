# Test Record

Only tests that were actually run are listed. Lab/dev environment, not production.

## Environment
| Item | Version |
| --- | --- |
| WordPress | 7.1.5 (WordPress Playground CLI, SQLite) |
| WooCommerce | 11.3.1 |
| PHP | 8.3.36 |
| Theme | UYAI 0.1.0 |
| Browser | Claude desktop in-app browser (Chromium) |

Note: the theme header says `Tested up to: 6.8`; update after Stage E on a real PHP/MySQL stack.

## Stage B/C-start results (2026-11-25)
| Test | Result |
| --- | --- |
| Theme activates, is detected as block theme | Pass |
| `theme.json` parses (valid JSON) / hero JS syntax check | Pass |
| All templates, template parts, patterns parse in the block editor with no invalid or missing blocks (63 blocks on Home, 3 parts) | Pass |
| Homepage renders full-bleed, header sticky, 4-column product grids | Pass (visual spot check, 1440px) |
| Self-hosted fonts load (Newsreader normal+italic, Hanken Grotesk); no Google request | Pass |
| No horizontal overflow at 1440 | Pass |
| Hero slider: JS enhancement, next button, pause toggle, inert on hidden slides, no-JS fallback markup | Pass (functional check; no screen reader test yet) |
| Mobile (390px) header + full-screen menu, cream overlay, 40px serif links | Pass (after fixing backdrop-filter containment) |
| 600–999px: hamburger shown (design's 1000px breakpoint) | Pass at 800px |
| PHP debug log from theme code | No notices from the theme (log contained only WooCommerce/seed notices) |

## Not yet run (do not assume)
Visual-diff vs reference screenshots, tablet/320/2560 widths, Lighthouse/CWV, WPCS/Theme Check/plugin-check, keyboard and screen-reader passes, WooCommerce-inactive behaviour, product page/cart/checkout/account templates, extension compatibility, clean-install ZIP test, real PHP/MySQL environment.

## Stage C/D results (2026-11-25, same environment; theme 0.1.1)
| Test | Result |
| --- | --- |
| Computed-style check of homepage vs design-source values at 596px: announcement, header height (73px), hero (560px min), section padding (80px), h2 (38px), fonts | Pass after fixes (spacing preset override, header child margins, announcement 11px) |
| Reference design was NOT rendered side by side (the local static server for it was blocked); fidelity so far = measured values, not pixel diff | Gap |
| All 12 patterns and 6 WooCommerce templates parse in the editor with no invalid/missing blocks | Pass |
| Shop archive, product page (simple), cart with item, checkout form (guest), My Account (logged in, orders tab), empty product search, 404 render in design language, no horizontal overflow | Pass (visual spot check at ~596px) |
| Add to cart from product page; mini-cart badge updates | Pass |
| Theme with WooCommerce inactive: home, search, 404 return 200/404, no fatals, WC stylesheet not loaded | Pass |
| PHP: theme PHP files execute on the site with WP_DEBUG on, no theme notices; `php -l`/PHPCS not run | Partial |
| Logged-out login/register/lost-password pages, variable product, order-received page, payment failure, out-of-stock, classic cart/checkout shortcodes, coupons, sandbox payment | Not run |

## Stage E results (2026-11-25; theme 0.1.1+, lab environment)

### Code quality
| Check | Result |
| --- | --- |
| ESLint (recommended rules) on `hero-slider.js` | Clean |
| Stylelint (standard config, stylistic rules relaxed) | 2 substantive findings fixed (duplicate `padding`, deprecated `clip`); remaining output was formatting style only (single-line rule blocks, `rgba` notation) and was not changed |
| `theme.json` / JS syntax | Valid |
| Security grep of theme PHP (superglobals, eval, unserialize, remote calls, direct SQL) | None present; outputs escaped (`esc_url`, `esc_html__`, `esc_attr__`); no state-changing endpoints, so no nonces/capabilities needed |
| PHP lint, PHPCS/WPCS, Theme Check, Plugin Check | **Not run** (no PHP CLI in this environment; the CLI's `php` command did not accept a script path) |

### Accessibility (axe-core 4.x, WCAG 2.0/2.1/2.2 A+AA + best-practice, desktop 1440)
Pages: home, shop, product, cart, checkout, My Account (logged in and out), 404.
| Finding | Source | Action |
| --- | --- | --- |
| Announcement bar outside a landmark | Theme | Fixed (`aside`) |
| Two unlabeled search landmarks on 404/search | Theme | Fixed (distinct label) |
| Password toggle target 22px (< 24px, SC 2.5.8) | WooCommerce core markup | Mitigated in CSS |
| `aria-hidden-focus` on `.wc-block-mini-cart__drawer` | WooCommerce core | Reported, not ours |
| `region` for WordPress skip link; dev "coming soon" banner | WordPress core / dev environment | Not ours |
Colour contrast: no axe contrast violations on the tested pages (text over hero photos is not measurable by axe).
Manual: hero controls are real buttons with labels, hidden slides are `inert`, autoplay respects reduced motion and has a pause button (verified in code and by DOM check). **No screen-reader pass and no full keyboard walkthrough yet.**

### Responsive (no horizontal overflow at 320, 768, 1024, 1280, 1440, 2560)
- Nav switches at 1000px as designed (hamburger at 768, full nav at 1024).
- Found and fixed: content width was 1480px above ~1590px viewports; the design's content box is 1368px (1480 minus gutters). Header, grids, hero text and footer now share the same left edge (588px at 2560).
- Found and fixed: footer group had lost its constrained layout (content ran edge to edge).
- Found and fixed: My Account layout broken on desktop (WooCommerce clearfix pseudo-elements became grid cells; notices wrapper took a column).

### Commerce flows (WooCommerce 11.3.1, built-in Cash on Delivery only; no card gateway, no real payment)
| Flow | Result |
| --- | --- |
| Guest checkout (blocks): form, shipping rate, COD, place order → order-received page | Pass |
| Variable product: Add to cart disabled until a length is chosen; price updates | Pass |
| Out-of-stock product page shows stock state | Pass (text present; cart-button state not separately asserted) |
| Sale product shows strikethrough price and sale badge in shop | Pass |
| Logged-out login page render and axe | Pass |
| Registration form, lost-password, coupon application, payment failure, checkout validation errors, refunds, downloadable/grouped/external products, classic shortcode cart/checkout | **Not run** |
| Theme switch data survival | **Not verified** (the activation request did not switch themes; products/orders/pages live in WooCommerce/core tables, not the theme, by design) |

### No-code acceptance (partial)
Edited the Announcement template part through the REST API (the same save path the Site Editor uses): change appeared on the front end; deleting the customisation restored the theme default. Homepage editing was validated structurally (all blocks valid in the editor). **No human walkthrough of the Site Editor UI was done.**

### Performance (lab only: Playground/WASM PHP, ~2.1 s TTFB, so absolute timings are not representative)
| Metric | Result |
| --- | --- |
| Third-party hosts contacted | 0 |
| CLS (home) | 0.0005 |
| LCP element | `hero-1.webp` (render ≈120 ms after first byte; total dominated by server time) |
| Requests on home | 40 (CSS 11 files ≈216 KB, JS 15 files ≈214 KB, images ≈300 KB, fonts ≈307 KB) |
| Fixed | First slide now `fetchpriority=high`; slides 2–3 lazy; two above-the-fold fonts preloaded |
Notes: most CSS/JS is WordPress and WooCommerce core. Theme-owned CSS is three small files; theme JS is one 5 KB file loaded only with the slider. Fonts are the heaviest theme asset (Newsreader with optical-size axis, normal 132 KB + italic 147 KB); dropping the optical-size axis or the italic would save 80–150 KB at a small fidelity cost (decision pending). Lighthouse and field Web Vitals were **not** measured.

## Stage F: package verification (2026-11-25)
| Check | Result |
| --- | --- |
| `dist/uyai-0.1.1.zip` built: 57 files, forward-slash paths, no dev/map/log files, `testzip` OK | Pass |
| Installed from the ZIP into a fresh WordPress (latest, PHP 8.3) with WooCommerce 11.3.1 via a blueprint; theme activated | Pass |
| On that clean site: 12 patterns registered; 15 theme templates and 3 parts parse with no invalid/missing blocks; fonts registered | Pass |
| Clean site front end: `/` 200, `/shop/` 200, `/cart/` 200, `/my-account/` 200, `/nope/` 404, `/checkout/` 302 (empty-cart redirect by WooCommerce) | Pass |
| Debug log on clean site | Only WooCommerce translation-timing and cron notices; none from the theme |
Same limits as before: Playground lab environment, no PHP lint/PHPCS, no extensions.

## Code-quality pass (2026-11-25; PHP 8.3.37, PHPCS with WPCS 3.4.1)
| Check | Result |
| --- | --- |
| `php -l` on all 13 theme PHP files | 0 syntax errors |
| WordPress-Extra + WordPress-Docs + full WordPress ruleset, text domain `uyai` | **0 errors, 0 warnings** after fixes. First run found 35 errors/6 warnings: CRLF line endings, missing translators comment, array formatting, string quoting/concat, pattern file-header format. All fixed (`functions.php` refactored; theme files normalised to LF) |
| PHPCompatibilityWP for PHP 7.4 and newer | 0 findings |
| Theme Check plugin (20260901) on the local site, 4,868 tests | Passed; one warning (no copyright notice) fixed, re-run: 0 required, 0 recommended, 0 warnings |
| Plugin Check | Not applicable (plugins only) |
| After the refactor: homepage renders, block styles still registered, preload and fetchpriority present | Pass |
Reproduce with `phpcs --standard=phpcs.xml.dist` (config at repo root). Still outstanding: real PHP/MySQL host, payments, extensions, screen reader, Lighthouse, pixel comparison.

## Visual comparison (2026-11-25)
Rendered the approved design locally and compared 23 landmark rectangles against the theme at 2560, 1440, 1024, 768 and 390 px. Final page heights: 5673/5673, 5420/5420, 6399/6400, 7802/7809, 9211/9218 (reference/theme). Many deviations were found and fixed (announcement height, header row, gaps between sections, card spacing, editorial grid, story section, footer, hero rhythm). Full method and remaining differences: `docs/VISUAL-COMPARISON.md`. After the CSS changes the theme was not re-run through axe, stylelint or Theme Check.

## Design v3, stage 1: header, announcement bar, motion (2026-11-29)
Lab: WordPress Playground restarted (the previous lab's WooCommerce install was missing a file, so the Store API returned 500; unrelated to the theme). Demo content re-seeded; WooCommerce "coming soon" mode switched off in the lab only (it hides the mini-cart from logged-out visitors).
| Check | Result |
| --- | --- |
| Desktop 1440: announcement 30 px, header row 73 px (matches design: 14 + 44 + 14 + 1), nav Essentials / Premium / Ready to Ship / Our Story, right side Contact / Account / Bag (0) | Pass |
| Mobile 390: burger, logo, "Bag (0)"; menu lists Essentials, Premium, Ready to Ship, Our Story, Hair Care, Contact, Account | Pass (design shows Contact and Account as a small row at the foot of the menu; ours lists them in the main list, see KNOWN-LIMITATIONS) |
| WooCommerce no longer injects extra account blocks into the header | Pass (found 2 duplicates, fixed by `hooked_block_types` filter) |
| Currency switcher slot hidden while WooPayments is inactive | Pass (block present in the part, label hidden) |
| axe-core (wcag2a, 2aa, 21aa, 22aa, best-practice) on homepage | 0 violations |
| php -l and PHPCS (WordPress-Extra/Docs) on functions.php | Pass |
| Stylelint on motion.css | Formatting-style findings only (same relaxed bar as before) |
Not yet verified: WooPayments switcher rendering (plugin not installed in the lab), motion appearance in a real browser with scroll-driven animations (Chromium in the lab supports them, but timing was not reviewed visually), header against the v3 reference at five widths, the cart count updating after add to bag.

## Design v3, stage 2: Shop (2026-11-29)
Lab: Playground restarted again with `--site-url http://lab2.localhost:9400` (block editor needs one host name; see dev/README). 8 demo products, attributes Product type and Lace, categories Essentials and Premium.
| Check | Result |
| --- | --- |
| Desktop 1440: sidebar 240 px, product grid 3 columns of about 319 px, 4:5 images, header block 168 px | Matches the design's formulas |
| Filter by Product type = Wigs: URL gets `filter_pa_product-type=wigs`, 5 of 8 products, checkbox ticked, "Clear all filters" shown | Pass |
| Two filters giving no match: empty state shown with sand panel, filters can be cleared | Pass |
| Category archive (Essentials): title, 4 cards, intro hidden | Pass |
| Mobile 390: "Filter products" button opens the overlay; cards single column; badge visible | Pass (button shown, overlay not opened in this run) |
| Tablet 820: filters render as a block above the products | Works, long (see KNOWN-LIMITATIONS) |
| axe-core on /shop/ and category archive | 0 violations from the theme (one heading-order finding fixed by making filter titles h2; WordPress admin bar and core skip link findings are not ours) |
| php -l, PHPCS on functions.php | Pass |
Not verified: filter overlay open/close with keyboard, sorting dropdown results, pagination (only 8 products), comparison with the reference at five widths, performance of the filter blocks.

## Design v3, stage 3: Cart and Checkout (2026-11-29)
| Check | Result |
| --- | --- |
| Cart desktop: breadcrumb, title "Your bag", free-shipping bar, 2 line items (wig without quantity stepper because sold individually), sand summary panel, cross-sell "Finish the look" | Pass |
| Free-shipping bar live update: remove wig, text changes from "unlocked" to "You are $171.00 away", fill 51 percent | Pass |
| Cart mobile 390: no horizontal overflow, images no longer overlap titles (fixed), sticky checkout button | Pass |
| Checkout desktop: minimal header, form, shipping options (free and flat rate), cash on delivery, sand summary | Pass |
| Guest checkout with cash on delivery placed from the UI: order 36 created, order received page shown with minimal header | Pass |
| axe-core on cart (theme-owned): 0 findings; 2 WooCommerce skeleton-loader aria findings seen while prices were loading, not ours | Pass |
| ESLint on free-shipping.js, PHPCS and php -l on functions.php | Pass after adding the wp global comment |
Not verified: checkout on mobile and tablet, checkout validation errors with the new styles, coupon flow, axe on checkout and order received, real payment gateway, cross-sells with several products, shipping bar with a multi-currency plugin.

## Design v3, stage 4: Product page (2026-11-29)
Lab: demo wig as a variable product (36 variations, 26 in and 13x4 lace made to order) with Advanced Product Fields add-ons Cap size and Colour.
| Check | Result |
| --- | --- |
| Desktop 1440: gallery with 4 thumbnails at the side, buy panel, accordion, promise strip, product details | Pass |
| Selecting Length 18 + Lace 4x4 + Density 150: price updates from range to $309 (249 + 30 + 0 + 30), variation ID set | Pass |
| Add without Cap size and Colour: blocked by validation, nothing added | Pass (native browser message) |
| Add with all options: added without page reload, bag count and drawer title update, drawer opens | Pass |
| Free-shipping bar in the drawer on a product page (cart data store not present): "unlocked", 100 percent | Pass |
| Size guide dialog opens with focus inside, closes with the close button | Pass (focus return depends on a real click) |
| Mobile 390: no horizontal overflow; buy bar hidden at the top, shown after scrolling past the button, hidden again at the top | Pass |
| Cart item data for add-ons in the Store API | Fail: empty (see ADR-025) |
| axe-core: 4 groups of findings; fixed contrast of the disabled button and the details tab link, and the card category link target size; remaining two are WooCommerce markup | Mixed |
| php -l, PHPCS, ESLint on the new scripts | Pass |
Not verified: keyboard-only walk through the page, variation images, out-of-stock and made-to-order states visually, the drawer visuals at rest (the lab browser captured it mid-animation), tablet width, WooPayments switcher.

## Design v3, stage 5: whole-site checks and package (2026-11-29)
| Check | Result |
| --- | --- |
| No horizontal overflow at 320 px on home, shop, product, cart and checkout; none at 390 on product and cart; 2000 px home, shop, product fine | Pass |
| axe-core after fixes: home and shop 0 theme findings; product page only WooCommerce-owned findings left (drawer focus while closed, variation selector role structure) | Pass |
| Footer updated to the v3 homepage (tagline, Shop, Help, Maison, Talk to us, legal links) | Pass |
| Package `dist/uyai-0.2.0.zip` (61 files, SHA-256 `4aa97e522fc96deb10ef8b807363f1913a148577c3766f91bd63086a610561ad`) | Built |
| Clean install of the 0.2.0 ZIP (built before the last CSS-only contrast fixes) into a fresh WordPress + WooCommerce: theme active, home, shop, cart, checkout and account 200, missing page 404, new assets served, no theme entries in the debug log | Pass |
Not run for 0.2.0: Theme Check plugin (last run on 0.1.1), logged-in template validity on the clean install, full keyboard and screen-reader pass, Lighthouse, real PHP/MySQL host, real payment gateway, WooPayments, Playwright-style visual diff against the new reference pages (the Shop, Product, Cart and Checkout designs were compared by eye and by measured layout formulas only).

## Add-ons plugin re-test: Flexible Product Fields (2026-11-29)
Code review of seven free add-ons plugins for Store API item data, then a lab test of the most suitable one. Advanced Product Fields was replaced by Flexible Product Fields 2.14.9 on the demo wig (Cap size and Colour as required radio fields).
| Check | Result |
| --- | --- |
| Fields render on the block product page as pills (new CSS) | Pass |
| Add with all options chosen, no page reload | Pass |
| Store API cart item data lists "Cap size: Medium" and "Colour: Dark Brown" | Pass |
| Cart block shows "Cap size: Medium / Colour: Dark Brown" beside Length, Lace, Density | Pass |
| Add without Cap size and Colour: nothing added (cart count unchanged), WooCommerce error banner "Cap size is required field. Colour is required field." | Pass |
Not verified: the add-on selections in the Checkout block and in order emails, mobile layout of the pills, the paid tier, and the other plugins at runtime.
