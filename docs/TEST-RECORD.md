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
