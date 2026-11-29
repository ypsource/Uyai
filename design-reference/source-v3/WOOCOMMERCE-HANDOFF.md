# UYAI: WooCommerce handoff

Source of truth for the look: `UYAI Homepage v2.dc.html` and `UYAI Product.dc.html` in this project. Treat them as visual specs. Rebuild the markup as PHP templates; do not embed the `.dc.html` files.

## Recommended build
- Custom classic theme `uyai` (PHP templates, no page builder). The design relies on exact markup, and WooCommerce template overrides are simplest in a classic theme.
- WooCommerce core for catalog, variations, cart, checkout, reviews.
- Plugins to evaluate: a product add-ons plugin (cap size, colour), a multi-currency plugin (currency selector), a swatches plugin only if the custom pill UI below is not built by hand, an email provider plugin for the newsletter.

## Design tokens
- Colours: cream `#F1ECE4`, sand `#E4DCCF`, border `#DDD3C4`, espresso `#2B2622`, body `#453C35`, muted text `#675B50` (on cream) or `#5A4F45` (on sand), accent hover `#8C6E55`, ready dot `#4F6B4A`, error `#8A3B2A`.
- Fonts (Google Fonts): Newsreader 300/400 + italic for headings and prices, Hanken Grotesk 300/400/500 for UI.
- Labels: 11-12px, uppercase, letter-spacing 0.14-0.24em. Buttons: 48-56px high, square corners, no shadows.
- Breakpoint: 1000px switches desktop nav to hamburger and the gallery from side thumbs to stacked.

## Template map
| Design | Woo template / hook |
|---|---|
| Header, banner, mobile menu | `header.php`; banner text from a theme option; free-shipping amount from the shipping zone |
| Homepage sections | `front-page.php`; collections cards = product category terms `essentials`, `premium`; bestsellers = `wc_get_products` ordered by total sales; "Ready to ship" filter = in-stock query (see availability) |
| Product page | `woocommerce/single-product.php` + `content-single-product.php`; variation UI in `woocommerce/single-product/add-to-cart/variable.php` |
| Cap-size guide modal | `template-parts/size-guide.php`, opened by a button, `role="dialog"` |
| Accordions | native `<details>`; content from product long description sections or ACF fields |
| Reviews | Woo native reviews; empty state copy from design |
| Related | `woocommerce_output_related_products`, 3 items |
| Mini-cart drawer | `woocommerce/cart/mini-cart.php` inside a drawer; refresh with the `woocommerce_add_to_cart_fragments` filter |
| Free-shipping progress | read cart subtotal vs the free-shipping method minimum; render in the drawer and update in the same fragment |
| Footer, newsletter | `footer.php`; newsletter posts to the chosen email provider |

## Data model decisions
1. Variable product with real attributes for anything that changes price or stock: Length (14, 18, 22, 26), Lace (4x4, 5x5, 13x4), Density (130, 150, 180). That is 36 variations per wig, which is manageable.
2. Do NOT make Cap size and Colour variation attributes. 36 x 3 x 3 = 324 variations per wig is too many to maintain. Use product add-ons (required for cap size, price-neutral). Colour only becomes an attribute if colours have different stock or prices.
3. Show the price change on each pill ("+$60"). Calculate from variation prices against the default variation. The design shows this already.
4. Availability is per variation. "Ready to ship" = variation in stock. "Made to order" = backorders allowed, with a custom backorder message. The design's rule (26" and 13x4 are made to order) is demo logic, not real. Production time and returns policy text are still to be supplied by UYAI.
5. Sold individually (no quantity field) for wigs; extensions and essentials may need quantity.
6. Prices in the design are placeholders ($249 default).

## Behaviour to reproduce
- Add to bag is blocked until cap size is chosen; show the inline alert, do not use a browser alert.
- Option pills are radio inputs with visible labels in markup, styled as pills (keyboard and screen reader friendly), kept in sync with Woo's hidden variation selects.
- Add to bag runs AJAX, then opens the mini-cart drawer. No page reload.
- Drawer: shipping progress bar, line items with variation summary, remove, subtotal, checkout, continue shopping. Escape closes it.
- Mobile sticky buy bar appears only after the main Add to bag button has scrolled out of view.
- Gallery: product image plus gallery images; clicking a thumb swaps the main image. Swap to the variation image when one exists. The design's close-up thumbs are crops of one photo, so real angle shots are needed.
- Currency selector changes displayed prices via the multi-currency plugin. Rates in the design are illustrative.
- Respect `prefers-reduced-motion` (hero autoplay is off when set; carousel has a Pause button).

## Accessibility notes already designed in
- Small text uses the darker muted colours listed above (contrast checked against cream and sand).
- Carousel dots are labelled "Go to slide N of M".
- Prices are always visible and not hover-only.
- Dialogs need focus trapping and focus return when built for real.

## Shop, cart and checkout (now designed)
| Design file | Woo template |
|---|---|
| `UYAI Shop.dc.html` | `archive-product.php` and `content-product.php`. Filters are checkboxes (layered navigation: product_cat, a product type attribute, a lace attribute, in-stock). Sort uses the standard ordering dropdown. Counts beside each filter come from the layered nav widget. Empty state uses `woocommerce_no_products_found`. |
| `UYAI Cart.dc.html` | `cart/cart.php`, `cart/cart-totals.php`. Quantity stepper only for products not sold individually. Free-shipping bar reads the free-shipping method minimum. "Finish the look" = cross-sells. Discount code uses the standard coupon form. |
| `UYAI Checkout.dc.html` | `checkout/form-checkout.php` with a custom minimal header. Fields map to billing fields (email, name, address, city, state, postcode, phone). Shipping methods and payment methods render from Woo. Card fields must be the gateway's hosted fields, never custom inputs. Confirmation = `checkout/thankyou.php` with the real order number. |
The sample cart in cart and checkout is static design data; the live state comes from WooCommerce.

## Variations (decided)
Variable attributes: Length, Lace, Density only (36 per wig). Cap size and colour are add-ons and do not create variations. Each pill shows its price change against the default variation. Availability ("Ready to ship" or "Made to order") comes from each variation's stock status and backorder setting, not from a fixed label.

## Currency
Use a real multi-currency solution; do not store fixed rates in the theme. Options to evaluate: WooPayments multi-currency (if the store uses WooPayments), or a plugin such as Price Based on Country. Confirm the choice supports your payment gateway and shows converted prices on product, cart and checkout. The selector in the design is the front-end for whichever plugin is chosen. The rates in the design are illustrative only.

## Dialogs and focus
The size guide and bag drawer in the design trap Tab, close on Escape and return focus to the button that opened them. Reproduce this in the theme JS: on open, remember `document.activeElement`, move focus to the first control, keep Tab inside, and restore focus on close. Use `role="dialog"`, `aria-modal="true"` and a label. Checkout focuses the first invalid field on submit and the confirmation heading on success.

## Not yet designed
Account pages, order tracking, 404, search results, policy pages, email templates.

## Content still needed from UYAI
- Real prices, product names, photos (several angles per wig), model and length details.
- Delivery times and costs, returns policy, made-to-order production time, sourcing statement for "100% human hair" and "hand-finished" claims.
- Founder photo and note (name is Koko), care guide, FAQs, WhatsApp, email and social links.
- Confirm cap size measurements (design uses 21, 22 and 23 inches).

## Motion spec
All motion lives in CSS (a `<style>` block in each page; copy into the theme stylesheet). Easing everywhere: `cubic-bezier(.2,.7,.2,1)`. Everything sits inside `@media (prefers-reduced-motion: no-preference)`; reduced-motion users get the static design.
- Scroll reveals: `.rv` (fade and rise 30px), `.wipe` (image unveils top to bottom), `.px` (image parallax, +/-5%), `.stg` on a grid staggers its `.rv` children. These use CSS scroll-driven animations (`animation-timeline: view()`) inside `@supports`, so unsupported browsers show the content with no animation. No JS needed.
- Header: padding and logo shrink slightly over the first 160px of scroll (`animation-timeline: scroll(root)`).
- Hero: slide text crossfades and rises in a stagger (eyebrow, headline, body, button), image crossfades with a slow zoom, the active progress bar fills over the 6.5s slide time and pauses with the Pause button.
- Buttons sweep a fill in from the left on hover (`.btn`, `.btn-dark`, `.btn-cream`, `.btn-ghost`). Text links redraw their underline (`.ul`).
- Cards: image zooms 4% over 1.8s on hover (`.zm`).
- Product page: buy panel items rise in sequence on load, price fades in when options change, bag count pulses on add, drawer slides in with an overlay fade and the shipping bar grows, accordions fade open, option pills ease between states.
- In WooCommerce: price and bag pulses are triggered by toggling an alternating class (`tickA`/`tickB`) from the variation-change and `added_to_cart` events.
