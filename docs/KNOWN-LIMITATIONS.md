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

## Added with design v3 stage 1
- Header "Bag" is drawn by CSS over the Mini-Cart block (icon hidden, text label and count shown). A WooCommerce update that renames its mini-cart classes would need a CSS touch-up.
- The mobile menu lists Contact and Account in the main list; the design sets them as a small row at the bottom.
- The header no longer has a search link (v3 removed it). Search remains available through the Search template and block if you want to add it back from the Site Editor.
- The currency switcher appears only when WooPayments Multi-Currency is installed, activated and enabled for the store, and only in countries WooPayments supports.

## Shop page (design v3 stage 2)
- Shop title shows the plain page title ("Shop"); the design's italic "UYAI" word is not reproducible with a dynamic title.
- Result count reads "Showing all 8 results" (WooCommerce wording) instead of "8 pieces"; sorting dropdown labels are WooCommerce's ("Default sorting", "Sort by price: low to high").
- Filters collapse into a "Filter products" overlay button below the Product Filters block's own breakpoint (not exactly 1000px). Between that breakpoint and 1000px the filters show as a block above the products.
- When a filter combination returns no products, WooCommerce hides filter groups that have nothing to offer, so only the groups still relevant remain beside "Clear all filters".
- The card's "Collection . Type" line needs the `product-type` attribute to have archives enabled (Products > Attributes > edit > Enable archives). Without it the type is simply omitted.
- Price shows as WooCommerce prints it ("$249" or a range), not always the design's "From $249".
