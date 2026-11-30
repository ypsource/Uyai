<?php
/**
 * Title: Brand story (image and text)
 * Slug: uyai/brand-story
 * Categories: uyai-editorial, featured
 * Keywords: story, about, maison, brand, founder, media text
 * Viewport Width: 1440
 * Inserter: true
 *
 * @package uyai
 */
?>
<!-- wp:media-text {"align":"full","anchor":"story","mediaPosition":"left","mediaType":"image","mediaWidth":50,"imageFill":true,"backgroundColor":"sand","className":"uyai-fill-media","style":{"spacing":{"padding":{"top":"0","bottom":"0"}}}} -->
<div id="story" class="wp-block-media-text alignfull is-stacked-on-mobile is-image-fill-element has-sand-background-color has-background uyai-fill-media"><figure class="wp-block-media-text__media"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/portrait-salon.webp' ) ); ?>" alt="<?php echo esc_attr__( 'A stylist finishing a UYAI piece', 'uyai' ); ?>"/></figure><div class="wp-block-media-text__content">
<!-- wp:paragraph {"className":"is-style-uyai-eyebrow","textColor":"muted","fontSize":"eyebrow"} -->
<p class="is-style-uyai-eyebrow has-muted-color has-text-color has-eyebrow-font-size"><?php echo esc_html__( 'Our story', 'uyai' ); ?></p>
<!-- /wp:paragraph -->


<!-- wp:heading {"style":{"typography":{"lineHeight":"1.02"}},"fontSize":"heading-2-md"} -->
<h2 class="wp-block-heading has-heading-2-md-font-size" style="line-height:1.02"><?php echo esc_html__( 'More than hair.', 'uyai' ); ?> <em><?php echo esc_html__( 'A world of our own.', 'uyai' ); ?></em></h2>
<!-- /wp:heading -->


<!-- wp:paragraph {"textColor":"body-soft","fontSize":"lead","style":{"typography":{"lineHeight":"1.8"}}} -->
<p class="has-body-soft-color has-text-color has-lead-font-size" style="line-height:1.8"><?php echo esc_html__( 'UYAI was founded on a simple belief: beauty is personal. Every wig and extension is made from human hair, cut, coloured and finished by hand to look natural, feel weightless and last.', 'uyai' ); ?></p>
<!-- /wp:paragraph -->


<!-- wp:group {"className":"uyai-founder","style":{"border":{"top":{"color":"var:preset|color|line","width":"1px"}},"spacing":{"padding":{"top":"28px"},"blockGap":"20px"}},"layout":{"type":"flex","flexWrap":"nowrap","verticalAlignment":"top"}} -->
<div class="wp-block-group uyai-founder" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px;padding-top:28px">
<!-- wp:paragraph {"className":"uyai-monogram"} -->
<p class="uyai-monogram" aria-hidden="true"><?php echo esc_html__( 'U', 'uyai' ); ?></p>
<!-- /wp:paragraph -->


<!-- wp:group {"style":{"spacing":{"blockGap":"10px"}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"is-style-uyai-eyebrow","textColor":"muted","fontSize":"eyebrow"} -->
<p class="is-style-uyai-eyebrow has-muted-color has-text-color has-eyebrow-font-size"><?php echo esc_html__( 'A note from the founder', 'uyai' ); ?></p>
<!-- /wp:paragraph -->


<!-- wp:quote {"className":"uyai-founder__quote"} -->
<blockquote class="wp-block-quote uyai-founder__quote">
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'We make pieces for the everyday and the extraordinary, and for the woman who wears both.', 'uyai' ); ?></p>
<!-- /wp:paragraph -->
<cite><?php echo esc_html__( 'Koko, Founder of UYAI', 'uyai' ); ?></cite></blockquote>
<!-- /wp:quote -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->


<!-- wp:buttons {"layout":{"type":"flex","flexWrap":"wrap"},"style":{"spacing":{"blockGap":"28px"}}} -->
<div class="wp-block-buttons">
<!-- wp:button {"className":"is-style-uyai-link"} -->
<div class="wp-block-button is-style-uyai-link"><a class="wp-block-button__link wp-element-button" href="/about/"><?php echo esc_html__( 'Read our story', 'uyai' ); ?></a></div>
<!-- /wp:button -->


<!-- wp:button {"className":"is-style-uyai-link"} -->
<div class="wp-block-button is-style-uyai-link"><a class="wp-block-button__link wp-element-button" href="/about/"><?php echo esc_html__( 'Meet the founder', 'uyai' ); ?></a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div></div>
<!-- /wp:media-text -->
