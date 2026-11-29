# Dependency and licence inventory

| Item | Purpose | Licence | Shipped in theme |
| --- | --- | --- | --- |
| WordPress | Platform | GPL-2.0-or-later | No (required) |
| WooCommerce | Commerce (optional) | GPL-3.0-or-later | No (required for shop) |
| Newsreader variable font | Display typeface | SIL OFL 1.1 | Yes, `assets/fonts` + licence text |
| Hanken Grotesk variable font | UI/body typeface | SIL OFL 1.1 | Yes, `assets/fonts` + licence text |
| Demo images (14 WebP) | Demo/pattern placeholders | **Unconfirmed; from the design prototype** | Yes, `assets/images` (owner must confirm rights or replace) |
| Theme code (PHP/CSS/JS) | Presentation | GPL-2.0-or-later | Yes |

Runtime third-party requests: none. JavaScript libraries: none (one 5 KB vanilla file). Telemetry: none. Production needs no Node.js.
Development-only (not shipped): `@wp-playground/cli`, `sharp`, `@fontsource-variable/*`, `eslint`, `stylelint`, `axe-core`.

Added with 0.2.0: `assets/js/free-shipping.js` and `assets/js/product.js` (vanilla, about 5 KB together, no libraries), `assets/css/motion.css`. Optional plugins used with the design (not bundled, not required by the theme): WooPayments (GPL-3.0-or-later, free, per-transaction fees, selected countries only) for the currency switcher; Flexible Product Fields (free, GPL-2.0-or-later) for Cap size and Colour (Advanced Product Fields was trialled and rejected).
