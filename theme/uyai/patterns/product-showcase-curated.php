<?php
/**
 * Title: Product showcase (Curated, portrait cards)
 * Slug: uyai/product-showcase-curated
 * Categories: uyai-products
 * Keywords: products, curated, featured, grid
 * Viewport Width: 1440
 * Inserter: true
 *
 * @package uyai
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"style":{"spacing":{"margin":{"bottom":"56px"},"blockGap":"16px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="margin-bottom:56px"><!-- wp:paragraph {"className":"is-style-uyai-eyebrow","style":{"typography":{"textAlign":"center"}},"textColor":"muted","fontSize":"eyebrow"} -->
<p class="has-text-align-center is-style-uyai-eyebrow has-muted-color has-text-color has-eyebrow-font-size"><?php echo esc_html__( 'Chosen to complement', 'uyai' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"textAlign":"center"}},"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-text-align-center has-heading-2-font-size"><?php echo esc_html__( 'Curated for You', 'uyai' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection {"queryId":102,"query":{"perPage":4,"pages":0,"offset":0,"postType":"product","order":"desc","orderBy":"popularity","search":"","exclude":[],"inherit":false,"taxQuery":[],"isProductCollectionBlock":true,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true}},"tagName":"div","displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"collection":"woocommerce/product-collection/featured","hideControls":["inherit"],"queryContextIncludes":["collection"],"className":"uyai-product-collection uyai-product-collection\u002d\u002dreveal"} -->
<div class="wp-block-woocommerce-product-collection uyai-product-collection uyai-product-collection--reveal"><!-- wp:woocommerce/product-template -->
<!-- wp:woocommerce/product-image {"showSaleBadge":false,"aspectRatio":"3/4"} -->
<!-- wp:woocommerce/product-sale-badge {"align":"right"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:post-terms {"term":"product_cat","separator":" / ","style":{"layout":{"selfStretch":"fit","flexSize":null},"typography":{"textAlign":"center"}},"fontSize":"eyebrow"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"style":{"typography":{"textAlign":"center"}},"fontSize":"product"} /-->

<!-- wp:woocommerce/product-price {"textAlign":"center","fontSize":"caption"} /-->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:group -->
