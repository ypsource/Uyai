<?php
/**
 * Title: Product showcase (Bestsellers)
 * Slug: uyai/product-showcase
 * Categories: uyai-products, featured
 * Keywords: products, bestsellers, trending, best sellers, grid
 * Viewport Width: 1440
 * Inserter: true
 *
 * @package uyai
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:group {"style":{"spacing":{"margin":{"bottom":"48px"}}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between","verticalAlignment":"bottom"}} -->
<div class="wp-block-group" style="margin-bottom:48px"><!-- wp:group {"style":{"spacing":{"blockGap":"16px"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-uyai-eyebrow","textColor":"muted","fontSize":"eyebrow"} -->
<p class="is-style-uyai-eyebrow has-muted-color has-text-color has-eyebrow-font-size"><?php echo esc_html__( 'The most coveted', 'uyai' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size"><?php echo esc_html__( 'Bestsellers', 'uyai' ); ?></h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:buttons {"className":"uyai-filter-pills"} -->
<div class="wp-block-buttons uyai-filter-pills"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/shop/?orderby=popularity"><?php echo esc_html__( 'All', 'uyai' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-outline","style":{"border":{"width":"1px"}}} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/shop/?filter_stock_status=instock&amp;orderby=popularity" style="border-width:1px"><?php echo esc_html__( 'Ready to ship', 'uyai' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:woocommerce/product-collection {"queryId":101,"query":{"perPage":4,"pages":0,"offset":0,"postType":"product","order":"desc","orderBy":"popularity","search":"","exclude":[],"inherit":false,"taxQuery":[],"isProductCollectionBlock":true,"woocommerceOnSale":false,"woocommerceStockStatus":["instock","outofstock","onbackorder"],"woocommerceAttributes":[],"woocommerceHandPickedProducts":[],"filterable":false,"relatedBy":{"categories":true,"tags":true}},"tagName":"div","displayLayout":{"type":"flex","columns":4,"shrinkColumns":true},"dimensions":{"widthType":"fill"},"collection":"woocommerce/product-collection/best-sellers","hideControls":["inherit"],"queryContextIncludes":["collection"],"className":"uyai-product-collection uyai-home-products"} -->
<div class="wp-block-woocommerce-product-collection uyai-product-collection uyai-home-products"><!-- wp:woocommerce/product-template -->
<!-- wp:woocommerce/product-image {"showSaleBadge":false,"aspectRatio":"1"} -->
<!-- wp:woocommerce/product-sale-badge {"align":"right"} /-->
<!-- /wp:woocommerce/product-image -->

<!-- wp:group {"className":"uyai-card-type","layout":{"type":"flex","flexWrap":"nowrap"}} -->
<div class="wp-block-group uyai-card-type"><!-- wp:post-terms {"term":"product_cat","fontSize":"eyebrow"} /-->

<!-- wp:post-terms {"term":"pa_product-type","fontSize":"eyebrow"} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"product"} /-->

<!-- wp:woocommerce/product-price {"fontSize":"caption"} /-->
<!-- /wp:woocommerce/product-template --></div>
<!-- /wp:woocommerce/product-collection --></div>
<!-- /wp:group -->
