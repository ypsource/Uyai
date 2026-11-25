<?php
/**
 * Title: Promo banner
 * Slug: uyai/promo-banner
 * Categories: uyai-promo, featured
 * Keywords: promotion, sale, banner, offer
 * Viewport Width: 1440
 * Inserter: true
 *
 * @package uyai
 */

?>
<!-- wp:cover {"url":"<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-2.webp' ) ); ?>","dimRatio":50,"overlayColor":"ink","isUserOverlayColor":true,"focalPoint":{"x":0.5,"y":0.3},"minHeight":420,"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull" style="min-height:420px"><img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/hero-2.webp' ) ); ?>" style="object-position:50% 30%" data-object-fit="cover" data-object-position="50% 30%"/><span aria-hidden="true" class="wp-block-cover__background has-ink-background-color has-background-dim"></span><div class="wp-block-cover__inner-container"><!-- wp:group {"style":{"spacing":{"blockGap":"20px"}},"layout":{"type":"constrained","contentSize":"560px"}} -->
<div class="wp-block-group"><!-- wp:paragraph {"className":"is-style-uyai-eyebrow","style":{"typography":{"textAlign":"center"}},"textColor":"light-soft","fontSize":"eyebrow"} -->
<p class="has-text-align-center is-style-uyai-eyebrow has-light-soft-color has-text-color has-eyebrow-font-size"><?php echo esc_html__( 'Limited time', 'uyai' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"textAlign":"center"}},"textColor":"light","fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-text-align-center has-light-color has-text-color has-heading-2-font-size"><?php echo esc_html__( 'The Seasonal Offer', 'uyai' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}},"textColor":"base"} -->
<p class="has-text-align-center has-base-color has-text-color"><?php echo esc_html__( 'Describe the promotion in a sentence or two. Edit this text, the image and the button in the editor.', 'uyai' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-uyai-light"} -->
<div class="wp-block-button is-style-uyai-light"><a class="wp-block-button__link wp-element-button" href="/shop/"><?php echo esc_html__( 'Shop the offer', 'uyai' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->
