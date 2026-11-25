<?php
/**
 * Title: Call to action
 * Slug: uyai/cta
 * Categories: uyai-engage, featured
 * Keywords: cta, call to action, button, newsletter, signup
 * Viewport Width: 1440
 * Inserter: true
 *
 * @package uyai
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"},"blockGap":"24px"},"border":{"top":{"color":"var:preset|color|line","width":"1px"}}},"layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group alignfull" style="border-top-color:var(--wp--preset--color--line);border-top-width:1px;padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:heading {"style":{"typography":{"textAlign":"center"}},"fontSize":"heading-3"} -->
<h2 class="wp-block-heading has-text-align-center has-heading-3-font-size"><?php echo esc_html__( 'Join the UYAI community', 'uyai' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"style":{"typography":{"textAlign":"center"}}} -->
<p class="has-text-align-center"><?php echo esc_html__( 'New arrivals, exclusive offers and beauty guidance. To collect email addresses, replace the button below with your email plugin\'s signup block.', 'uyai' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/"><?php echo esc_html__( 'Get in touch', 'uyai' ); ?></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->
