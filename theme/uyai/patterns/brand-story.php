<?php
/**
 * Title: Brand story (image and text)
 * Slug: uyai/brand-story
 * Categories: uyai-editorial, featured
 * Keywords: story, about, maison, brand, media text
 * Viewport Width: 1440
 * Inserter: true
 *
 * @package uyai
 */

?>
<!-- wp:media-text {"align":"full","mediaType":"image","isStackedOnMobile":false,"className":"alignfull is-stacked-on-mobile is-image-fill-element has-background uyai-fill-media","style":{"spacing":{"padding":{"top":"0","bottom":"0"}}},"backgroundColor":"sand"} -->
<div class="wp-block-media-text alignfull is-stacked-on-mobile is-image-fill-element has-background uyai-fill-media has-sand-background-color" style="padding-top:0;padding-bottom:0"><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/portrait-salon.webp' ) ); ?>" alt="<?php echo esc_attr__( 'A stylist finishing a UYAI piece', 'uyai' ); ?>"/></figure><div class="wp-block-media-text__content"><!-- wp:paragraph {"className":"is-style-uyai-eyebrow","textColor":"muted","fontSize":"eyebrow"} -->
<p class="is-style-uyai-eyebrow has-muted-color has-text-color has-eyebrow-font-size"><?php echo esc_html__( 'The Maison', 'uyai' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"lineHeight":"1.02"}},"fontSize":"heading-2-md"} -->
<h2 class="wp-block-heading has-heading-2-md-font-size" style="line-height:1.02"><?php echo esc_html__( 'Beauty Begins with', 'uyai' ); ?> <em><?php echo esc_html__( 'Confidence', 'uyai' ); ?></em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.8"}},"textColor":"body-soft","fontSize":"lead"} -->
<p class="has-body-soft-color has-text-color has-lead-font-size" style="line-height:1.8"><?php echo esc_html__( 'UYAI was founded on a simple belief: beauty is personal. Every wig and extension is made from premium human hair, cut, coloured and finished by hand to look natural, feel weightless and last.', 'uyai' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.8"}},"textColor":"body-soft","fontSize":"lead"} -->
<p class="has-body-soft-color has-text-color has-lead-font-size" style="line-height:1.8"><?php echo esc_html__( 'We make pieces for the everyday and the extraordinary, and for the woman who wears both.', 'uyai' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-uyai-link"} -->
<div class="wp-block-button is-style-uyai-link"><a class="wp-block-button__link wp-element-button" href="/about/"><?php echo esc_html__( 'Our Story', 'uyai' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div></div>
<!-- /wp:media-text -->
