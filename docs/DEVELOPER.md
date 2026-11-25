# Developer notes

Layout: see `docs/ARCHITECTURE.md`. Theme source is `theme/uyai/`. Dev-only tooling is in `dev/` (never packaged).

- **Tokens:** `theme.json` (palette, fluid type, spacing presets incl. `70` = section padding, content width 1368px). CSS custom properties only where theme.json cannot express them.
- **CSS/JS:** `assets/css/theme.css` (global components), `woocommerce.css` (only when WooCommerce is active), `hero-slider.css` + `assets/js/hero-slider.js` (loaded only when a slider renders, via `render_block_core/group`), `editor.css`.
- **Block styles:** registered in `functions.php` (eyebrow, button variants, hero slider, editorial trio).
- **Hooks:** the theme removes no WordPress or WooCommerce action or filter. WooCommerce templates are block templates mirroring WooCommerce defaults with theme markup. For a hook-based product page, replace the product details in `templates/single-product.html` with the Classic Product Template block.
- **Editing patterns/templates:** edit `dev/src/**`, run `dev/tools/writer.mjs`, then the normaliser snippet in a local block editor (`dev/README.md`); or edit theme markup directly and open it in the editor to confirm it validates.
- **Maintenance risks:** 1000px nav breakpoint override of core Navigation CSS; mini-cart and account markup selectors; WooCommerce clearfix pseudo-elements in the account grid.
- **Package:** `python dev/tools/package.py` writes `dist/uyai-<version>.zip` (forward-slash paths, theme files only).
