<?php
/**
 * Title: Editorial trio (The Evening Edit)
 * Slug: uyai/editorial-trio
 * Categories: uyai-editorial, uyai-promo, featured
 * Keywords: edit, editorial, promo, portrait, campaign
 * Viewport Width: 1440
 * Inserter: true
 *
 * @package uyai
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"backgroundColor":"ink","textColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-color has-ink-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"verticalAlignment":"center","className":"is-style-uyai-edit","style":{"spacing":{"blockGap":{"left":"clamp(32px,4vw,64px)"}}}} -->
<div class="wp-block-columns are-vertically-aligned-center is-style-uyai-edit"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"aspectRatio":"1/2","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"uyai-portrait"} -->
<figure class="wp-block-image size-large uyai-portrait"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/portrait-blonde.webp' ) ); ?>" alt="" style="aspect-ratio:1/2;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","style":{"spacing":{"blockGap":"28px"}}} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"is-style-uyai-eyebrow","textColor":"light-muted","fontSize":"eyebrow"} -->
<p class="is-style-uyai-eyebrow has-light-muted-color has-text-color has-eyebrow-font-size"><?php echo esc_html__( 'The Season’s Edit', 'uyai' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"heading-2-lg"} -->
<h2 class="wp-block-heading has-heading-2-lg-font-size"><?php echo esc_html__( 'The Evening', 'uyai' ); ?> <em><?php echo esc_html__( 'Edit', 'uyai' ); ?></em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.75"}},"textColor":"light-soft"} -->
<p class="has-light-soft-color has-text-color" style="line-height:1.75"><?php echo esc_html__( 'Long, full, high-density wigs made for weddings, dinners and nights you want to be remembered. Hand-finished lace, ready to ship.', 'uyai' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-uyai-outline-light"} -->
<div class="wp-block-button is-style-uyai-outline-light"><a class="wp-block-button__link wp-element-button" href="/shop/"><?php echo esc_html__( 'Shop the Evening Edit', 'uyai' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"aspectRatio":"1/2","scale":"cover","sizeSlug":"large","linkDestination":"none","className":"uyai-portrait"} -->
<figure class="wp-block-image size-large uyai-portrait"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/portrait-orange.webp' ) ); ?>" alt="" style="aspect-ratio:1/2;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
