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
