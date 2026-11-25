<?php
/**
 * Title: Latest from the journal
 * Slug: uyai/journal-latest
 * Categories: uyai-editorial
 * Keywords: blog, posts, journal, news, editorial
 * Viewport Width: 1440
 * Inserter: true
 *
 * @package uyai
 */

?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="padding-top:var(--wp--preset--spacing--70);padding-bottom:var(--wp--preset--spacing--70)"><!-- wp:heading {"fontSize":"heading-2"} -->
<h2 class="wp-block-heading has-heading-2-font-size"><?php echo esc_html__( 'From the Journal', 'uyai' ); ?></h2>
<!-- /wp:heading -->

<!-- wp:query {"queryId":201,"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"layout":{"type":"default"}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"4/5"} /-->

<!-- wp:post-terms {"term":"category","className":"is-style-uyai-eyebrow","textColor":"muted","fontSize":"eyebrow"} /-->

<!-- wp:post-title {"level":3,"isLink":true,"fontSize":"product"} /-->
<!-- /wp:post-template -->

<!-- wp:query-no-results -->
<!-- wp:paragraph -->
<p><?php echo esc_html__( 'Journal posts will appear here once published.', 'uyai' ); ?></p>
<!-- /wp:paragraph -->
<!-- /wp:query-no-results --></div>
<!-- /wp:query --></div>
<!-- /wp:group -->
