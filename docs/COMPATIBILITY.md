# Compatibility Matrix

Status key: **Tested** (run in the lab), **Expected** (uses supported APIs, untested), **Known incompatible**. No universal compatibility is claimed.

| Component | Status | Notes |
| --- | --- | --- |
| WordPress 7.1.5, PHP 8.3 | Tested (Playground) | Real PHP/MySQL host not yet tested |
| WooCommerce 11.3.1 core | Tested (partial) | Shop, product, cart, checkout form, account, search, 404. Payments/orders not yet |
| WooCommerce inactive | Tested | Front end renders; commerce blocks output nothing |
| Cart/Checkout blocks | Tested (render) | Store API extensions: expected |
| Classic cart/checkout shortcodes | Expected, untested | Styled by `woocommerce.css` |
| Yoast SEO, Rank Math | Expected, untested | Theme emits no SEO markup |
| Payment gateways, subscriptions, bundles, add-ons, wishlists, filters, multilingual | Expected, untested | Hook-based product-page extensions may need the Classic Product Template fallback (ADR-006) |
| Page builders (Elementor etc.) | Not a target | |
