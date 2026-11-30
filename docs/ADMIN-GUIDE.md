# Site owner guide (no code)

All of this is done in the WordPress admin. Nothing needs HTML, CSS or PHP.

- **Edit the homepage:** Pages > Home > Edit. Click any text, image or button. Use the "+" inserter > Patterns > "UYAI: ..." to add hero, product, editorial, promo, testimonial, FAQ, journal, contact or call-to-action sections. Use the block toolbar arrows or drag to reorder; the three-dot menu duplicates or removes a section.
- **Hero slides:** each slide is a Cover block inside the slider group. Change the image, text and button on each; duplicate a slide to add one. The slider adds its arrows and pause button automatically on the live site.
- **Header, announcement bar, footer, menus:** Appearance > Editor > Patterns > Template parts (Header, Announcement, Footer). Edit the Navigation block's links directly.
- **Colours and fonts:** Appearance > Editor > Styles. Changes apply site-wide.
- **Logo:** Appearance > Editor > Header > select the logo > replace.
- **Products and collections:** WooCommerce > Products. "Trending Now" shows best sellers and "Curated for You" shows featured products: mark products as featured (star) in the product list. To pick specific products, select the product block and change its collection settings.
- **Promotions:** insert the "Promo banner" pattern on any page; use WooCommerce > Marketing > Coupons for discounts.
- **Blog:** Posts > Add New. The "From the Journal" pattern lists the latest posts.
- **Needs a plugin:** newsletter signup and contact forms (use any compatible email/form plugin and place its block where the patterns say).

## Design v3 pages (0.2.0)
- **Header and mobile menu:** Appearance > Editor > Patterns > Template parts > Header. Edit the Navigation blocks. Contact and Account are in the right-hand navigation; Hair Care, Contact and Account in the main menu are shown only inside the mobile menu.
- **Announcement bar and currency:** edit the shipping text in the Announcement bar part. The currency selector appears automatically when WooPayments Multi-Currency is installed and enabled.
- **Shop filters:** Products > Attributes: create **Product type** (slug `product-type`) and **Lace** (slug `lace`) with "Enable archives" ticked, add terms, and set them on each product. Collections are the categories **Essentials** and **Premium**.
- **Ready to ship / Made to order:** a product in stock reads "Ready to ship"; allow backorders and set stock status "On backorder" for "Made to order" (per variation for variable products).
- **Free-shipping bar:** add a Free shipping method with a minimum amount under WooCommerce > Settings > Shipping.
- **Wigs with options:** make the wig a Variable product with attributes Length, Lace and Density (36 variations). Cap size and Colour are fields from the Flexible Product Fields plugin: install it, then Products > Flexible Product Fields > Add new, add two Radio fields (tick Required) and assign the group to the product.
- **Product page text:** the accordion, shipping note and size guide are blocks in Appearance > Editor > Templates > Single Product. "About this piece" shows the product description.
- **Cart and checkout labels:** edit the page "Your bag" and the Checkout page in the editor (select a block to change its label).

## In-admin help
Appearance > **UYAI Help** shows a setup checklist (live status), quick links and short how-to answers. It is read-only and stores nothing (`theme/uyai/inc/admin-help.php`, loaded in the admin only).
