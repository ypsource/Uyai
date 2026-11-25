# Known limitations

1. Header uses WooCommerce's account and mini-cart blocks: the account link reads "My account"/"Log in" and the cart is an icon with a count, not the design's "Account" and "Bag (0)" text.
2. The mobile menu lacks the design's Search/Account/Wishlist row. Wishlist is not implemented (needs a plugin).
3. Navigation breakpoint (1000px) relies on a CSS override of core Navigation classes; re-check after major WordPress upgrades.
4. Mini-cart styling depends on WooCommerce block class names.
5. Product and portrait images supplied in the design are low resolution (300×300 and 400×800); replace with high-resolution originals before launch. Image usage rights must be confirmed by the owner.
6. Newsletter signup and contact forms need a plugin; patterns mark where to place it.
7. Newsreader's optical-size font adds weight (see TEST-RECORD performance notes).
8. Not yet tested: PHP lint/WPCS/Theme Check are done; still untested are card payment gateways, subscriptions and other extensions, multilingual/RTL, real PHP/MySQL host, Lighthouse/field metrics, screen readers.
9. Hook-based product-page extensions may not render in the block product template; the Classic Product Template block is the documented fallback (ADR-006).
10. Demo content (products, logo, Home page) exists only in the local dev site, not in the theme.
