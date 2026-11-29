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

## Added with design v3 (0.2.0)
| Component | Status | Notes |
| --- | --- | --- |
| Product Filters blocks (WooCommerce 11.3.1) | Tested | Shop sidebar; filtering by product type and clear button verified |
| Add to Cart with Options block + classic add-to-cart hooks | Tested | Variation chips; add-on plugin fields render and validate |
| Flexible Product Fields (free), 2.14.9 | **Tested, compatible** | Radio fields render as pills, required validation works, selections appear in the Cart block (Store API item data) and are saved to the order |
| Advanced Product Fields (free), 1.7.5 | Tested, **not recommended** | Renders and validates, but does not show selections in the Cart/Checkout blocks |
| Other free add-ons plugins (Product Addons for WooCommerce, Extra Product Options, PPOM, YITH) | Code reviewed only | Product Addons (Acowebs), PPOM and YITH have no cart-page gating in their item-data code; Extra Product Options and Product Addons (WowAddons) gate on `is_cart()` or `is_checkout()` and likely hit the same issue. Not run |
| WooPayments Multi-Currency | Not tested (not installed in the lab) | The announcement bar holds the switcher block; check your country is supported first |
| Free-shipping bar with multi-currency | Not supported | Threshold is in the store base currency |
