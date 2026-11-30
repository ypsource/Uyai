<?php
/**
 * Title: Newsletter (The inner circle)
 * Slug: uyai/newsletter
 * Categories: uyai-engage, featured
 * Keywords: newsletter, subscribe, signup, email, join
 * Viewport Width: 1440
 * Inserter: true
 *
 * @package uyai
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"},"blockGap":"22px"}},"backgroundColor":"ink","textColor":"base","layout":{"type":"constrained","contentSize":"760px"}} -->
<div class="wp-block-group alignfull has-base-color has-ink-background-color has-text-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)"><!-- wp:paragraph {"className":"is-style-uyai-eyebrow","style":{"typography":{"textAlign":"center"}},"textColor":"light-muted","fontSize":"eyebrow"} -->
<p class="has-text-align-center is-style-uyai-eyebrow has-light-muted-color has-text-color has-eyebrow-font-size"><?php echo esc_html__( 'The inner circle', 'uyai' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:heading {"style":{"typography":{"textAlign":"center"}},"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-text-align-center has-heading-2-font-size"><?php echo esc_html__( 'Join the', 'uyai' ); ?> <em><?php echo esc_html__( 'Maison', 'uyai' ); ?></em></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.7","textAlign":"center"}},"textColor":"light-soft"} -->
<p class="has-text-align-center has-light-soft-color has-text-color" style="line-height:1.7"><?php echo esc_html__( 'New arrivals, styling notes and early access to every drop, straight to your inbox.', 'uyai' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button {"className":"is-style-uyai-light"} -->
<div class="wp-block-button is-style-uyai-light"><a class="wp-block-button__link wp-element-button" href="mailto:hello@example.com?subject=Join%20the%20Maison"><?php echo esc_html__( 'Subscribe', 'uyai' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
