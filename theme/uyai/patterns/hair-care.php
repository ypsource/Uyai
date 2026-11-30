<?php
/**
 * Title: Hair care feature
 * Slug: uyai/hair-care
 * Categories: uyai-editorial, featured
 * Keywords: hair care, care guide, feature, image and text
 * Viewport Width: 1440
 * Inserter: true
 *
 * @package uyai
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"},"anchor":"care"} -->
<div class="wp-block-group alignfull" id="care" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"clamp(32px,5vw,80px)","top":"32px"}}}} -->
<div class="wp-block-columns alignwide are-vertically-aligned-center"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"aspectRatio":"1","scale":"cover","sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/sq-tools.webp' ) ); ?>" alt="<?php echo esc_attr__( 'Brushes and styling tools for caring for a wig', 'uyai' ); ?>" style="aspect-ratio:1;object-fit:cover"/></figure>
<!-- /wp:image --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","style":{"spacing":{"blockGap":"26px"}}} -->
<div class="wp-block-column is-vertically-aligned-center"><!-- wp:paragraph {"className":"is-style-uyai-eyebrow","textColor":"muted","fontSize":"eyebrow"} -->
<p class="is-style-uyai-eyebrow has-muted-color has-text-color has-eyebrow-font-size"><?php echo esc_html__( 'Hair care', 'uyai' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size"><?php echo esc_html__( 'Made to last.', 'uyai' ); ?> <em><?php echo esc_html__( 'Cared for to stay.', 'uyai' ); ?></em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.8"}},"textColor":"body-soft","fontSize":"lead"} -->
<p class="has-body-soft-color has-text-color has-lead-font-size" style="line-height:1.8"><?php echo esc_html__( 'Good hair stays beautiful with the right routine. Wash, detangle, store and style your piece the way our stylists do.', 'uyai' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"style":{"spacing":{"blockGap":"28px"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/hair-care/"><?php echo esc_html__( 'Read the care guide', 'uyai' ); ?></a></div>
<!-- /wp:button -->

<!-- wp:button {"className":"is-style-uyai-link"} -->
<div class="wp-block-button is-style-uyai-link"><a class="wp-block-button__link wp-element-button" href="/product-category/essentials/"><?php echo esc_html__( 'Shop essentials', 'uyai' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
