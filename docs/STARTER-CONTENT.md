# Starter content (optional, no code)

Nothing is imported automatically. Activating the theme never changes your content, products, orders or settings. Do these steps only if you want the demo layout.

1. **Install and activate** the theme: Appearance > Themes > Add New > Upload Theme > `uyai-0.2.4.zip`. Install and activate WooCommerce first if you sell products.
2. **Products (optional):** WooCommerce > Products > Import > choose `starter/products.csv`. The importer matches existing products by SKU, so re-running updates instead of duplicating. Add product images in the product editor (upload your own high-resolution photos; the design images are in the theme's `assets/images` folder).
3. **Homepage:** Pages > Add New > title "Home". In the sidebar set Template to **Page without title**. In the editor click "+" > Patterns > "UYAI: Hero" > **Homepage (full composition)**. Publish.
4. **Show it first:** Settings > Reading > "A static page" > Homepage: Home. WooCommerce sets the Shop page automatically.
5. **Logo:** Appearance > Editor > Patterns > Template parts > Header > click the logo block > upload your logo. Do the same in the Footer.
6. **Menus:** edit the Navigation blocks in the Header and Footer parts; replace the sample links with your pages and categories (Wigs, Extensions, Essentials, About, Contact, legal pages).
7. **Trending / Curated sections:** Trending shows best sellers. Curated shows featured products: star products in WooCommerce > Products.
8. **Pages to create:** About ("The Maison"), Contact (use the "Contact details" pattern plus your form plugin), Terms & Conditions, Privacy Policy, Returns. The footer links expect the slugs `about`, `contact`, `terms-and-conditions`, `privacy-policy`, `returns`.

9. **Shop filters (design v3):** create two global attributes under Products > Attributes: **Product type** (slug `product-type`; terms Wigs, Extensions, Accessories) and **Lace** (slug `lace`; terms 4x4 closure, 5x5 closure, 13x4 frontal), tick "Enable archives" on both, and add the terms to each product. Collections are the product categories **Essentials** and **Premium**. "Ready to ship" is simply a product in stock; "Made to order" is a product with backorders allowed and stock status "On backorder".

## Updating an existing homepage (0.2.2)
Patterns are copied into a page when inserted, so an existing Home page does not change when the theme updates. To adopt the new homepage: edit the Home page, select all blocks and delete them, then insert the pattern UYAI: Hero > "Homepage (full composition)" and Update. The Subscribe button links to an email address: replace it with your newsletter plugin's signup block.
