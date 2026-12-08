<?php
/**
 * UYAI theme bootstrap. Presentation only: no business data, no commerce logic.
 *
 * @package uyai
 */

defined( 'ABSPATH' ) || exit;

define( 'UYAI_VERSION', '0.2.16' );

if ( is_admin() ) {
	require_once get_theme_file_path( 'inc/admin-help.php' );
}

/**
 * Asset version: theme version plus file mtime, so edits bust caches.
 *
 * @param string $file Path relative to the theme.
 * @return string
 */
function uyai_asset_ver( $file ) {
	$path = get_theme_file_path( $file );
	return file_exists( $path ) ? UYAI_VERSION . '.' . filemtime( $path ) : UYAI_VERSION;
}

/**
 * Theme supports. Block themes need very little.
 */
function uyai_setup() {
	load_theme_textdomain( 'uyai', get_template_directory() . '/languages' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_editor_style( array( 'assets/css/theme.css', 'assets/css/editor.css' ) );

	// WooCommerce product gallery features (no-ops when WooCommerce is inactive).
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'uyai_setup' );

/**
 * Front-end styles. One small file; slider assets load only when a slider renders.
 */
function uyai_enqueue_assets() {
	wp_enqueue_style( 'uyai-theme', get_theme_file_uri( 'assets/css/theme.css' ), array(), uyai_asset_ver( 'assets/css/theme.css' ) );
	wp_enqueue_style( 'uyai-motion', get_theme_file_uri( 'assets/css/motion.css' ), array( 'uyai-theme' ), uyai_asset_ver( 'assets/css/motion.css' ) );
	// Translatable header labels used by CSS (the design shows "Bag (n)").
	wp_add_inline_style(
		'uyai-theme',
		':root{--uyai-bag-label:' . wp_json_encode( __( 'Bag', 'uyai' ) ) . ';'
		. '--uyai-label-ready:' . wp_json_encode( __( 'Ready to ship', 'uyai' ) ) . ';'
		. '--uyai-label-mto:' . wp_json_encode( __( 'Made to order', 'uyai' ) ) . ';'
		. '--uyai-label-out:' . wp_json_encode( __( 'Sold out', 'uyai' ) ) . ';}'
	);
	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style( 'uyai-woocommerce', get_theme_file_uri( 'assets/css/woocommerce.css' ), array( 'uyai-theme' ), uyai_asset_ver( 'assets/css/woocommerce.css' ) );
	}
	if ( function_exists( 'is_product' ) && is_product() ) {
		wp_enqueue_script(
			'uyai-product',
			get_theme_file_uri( 'assets/js/product.js' ),
			array(),
			uyai_asset_ver( 'assets/js/product.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
	if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() ) ) {
		wp_enqueue_script(
			'uyai-shop',
			get_theme_file_uri( 'assets/js/shop.js' ),
			array(),
			uyai_asset_ver( 'assets/js/shop.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
	wp_register_style( 'uyai-hero-slider', get_theme_file_uri( 'assets/css/hero-slider.css' ), array( 'uyai-theme' ), uyai_asset_ver( 'assets/css/hero-slider.css' ) );
	wp_register_script(
		'uyai-hero-slider',
		get_theme_file_uri( 'assets/js/hero-slider.js' ),
		array(),
		uyai_asset_ver( 'assets/js/hero-slider.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'uyai_enqueue_assets' );

/**
 * The header carries its own "Account" link, so stop WooCommerce injecting an account block after each navigation block.
 *
 * @param string[] $hooked_block_types Block types hooked at this position.
 * @return string[]
 */
function uyai_unhook_account_block( $hooked_block_types ) {
	return array_values( array_diff( $hooked_block_types, array( 'woocommerce/customer-account' ) ) );
}
add_filter( 'hooked_block_types', 'uyai_unhook_account_block', 20 );

/**
 * Storefront wording from the design (front end only): stock statuses read "Ready to ship" and "Made to order"; cart cross-sells read "Finish the look".
 *
 * @param string $translation Translated text.
 * @param string $text        Original text.
 * @param string $domain      Text domain.
 * @return string
 */
function uyai_stock_wording( $translation, $text, $domain ) {
	if ( is_admin() || 'woocommerce' !== $domain ) {
		return $translation;
	}
	if ( 'In stock' === $text ) {
		return __( 'Ready to ship', 'uyai' );
	}
	if ( 'On backorder' === $text ) {
		return __( 'Made to order', 'uyai' );
	}
	if ( 'Add to cart' === $text ) {
		return __( 'Add to bag', 'uyai' );
	}
	if ( 'You may be interested inâ€¦' === $text ) {
		return __( 'Finish the look', 'uyai' );
	}
	return $translation;
}
add_filter( 'gettext', 'uyai_stock_wording', 10, 3 );

/**
 * Smallest "free shipping" minimum configured in the store's shipping zones, or 0 when there is none.
 * Read-only: shipping stays configured in WooCommerce.
 *
 * @return float
 */
function uyai_free_shipping_minimum() {
	if ( ! class_exists( 'WC_Shipping_Zones' ) ) {
		return 0.0;
	}
	$zones   = WC_Shipping_Zones::get_zones();
	$zones[] = array( 'zone_id' => 0 );
	$min     = 0.0;
	foreach ( $zones as $zone_data ) {
		$zone = new WC_Shipping_Zone( $zone_data['zone_id'] );
		foreach ( $zone->get_shipping_methods( true ) as $method ) {
			if ( 'free_shipping' !== $method->id ) {
				continue;
			}
			$requires = $method->get_option( 'requires' );
			$amount   = (float) $method->get_option( 'min_amount', 0 );
			if ( in_array( $requires, array( 'min_amount', 'either', 'both' ), true ) && $amount > 0 ) {
				$min = ( 0.0 === $min ) ? $amount : min( $min, $amount );
			}
		}
	}
	return $min;
}

/**
 * Load the free-shipping progress bar where a cart is shown (cart block, mini-cart drawer).
 *
 * @param string $content Rendered block content.
 * @return string
 */
function uyai_enqueue_free_shipping( $content ) {
	static $done = false;
	if ( $done ) {
		return $content;
	}
	$min = uyai_free_shipping_minimum();
	if ( $min <= 0 ) {
		return $content;
	}
	$done = true;
	wp_enqueue_script(
		'uyai-free-shipping',
		get_theme_file_uri( 'assets/js/free-shipping.js' ),
		array( 'wp-data' ),
		uyai_asset_ver( 'assets/js/free-shipping.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
	wp_localize_script(
		'uyai-free-shipping',
		'uyaiShip',
		array(
			'min'      => $min,
			'cartUrl'  => esc_url_raw( rest_url( 'wc/store/v1/cart' ) ),
			/* translators: %s: amount still needed, formatted with currency. */
			'away'     => __( 'You are %s away from complimentary shipping.', 'uyai' ),
			'unlocked' => __( 'You have unlocked complimentary shipping.', 'uyai' ),
		)
	);
	return $content;
}
add_filter( 'render_block_woocommerce/cart', 'uyai_enqueue_free_shipping' );
add_filter( 'render_block_woocommerce/mini-cart', 'uyai_enqueue_free_shipping' );

/**
 * Load the hero slider assets only on pages that contain one.
 *
 * @param string $content Rendered block content.
 * @param array  $block   Parsed block.
 * @return string
 */
function uyai_maybe_enqueue_slider( $content, $block ) {
	if ( ! empty( $block['attrs']['className'] ) && false !== strpos( $block['attrs']['className'], 'is-style-uyai-hero-slider' ) ) {
		wp_enqueue_style( 'uyai-hero-slider' );
		wp_enqueue_script( 'uyai-hero-slider' );
		$content = uyai_prioritise_hero_images( $content );
		wp_localize_script(
			'uyai-hero-slider',
			'uyaiHeroSlider',
			array(
				'i18n' => array(
					'previous' => __( 'Previous slide', 'uyai' ),
					'next'     => __( 'Next slide', 'uyai' ),
					'pause'    => __( 'Pause slideshow', 'uyai' ),
					'play'     => __( 'Play slideshow', 'uyai' ),
					/* translators: %d: slide number. */
					'goTo'     => __( 'Go to slide %d', 'uyai' ),
					'region'   => __( 'Featured collections', 'uyai' ),
				),
			)
		);
	}
	return $content;
}
add_filter( 'render_block_core/group', 'uyai_maybe_enqueue_slider', 10, 2 );

/**
 * Block styles (selectable in the editor's Styles panel; no code needed by editors).
 */
function uyai_register_block_styles() {
	$styles = array(
		'core/group'     => array(
			'uyai-hero-slider' => __( 'Hero slider', 'uyai' ),
		),
		'core/paragraph' => array(
			'uyai-eyebrow' => __( 'Eyebrow', 'uyai' ),
		),
		'core/button'    => array(
			'uyai-light'         => __( 'Light (for dark backgrounds)', 'uyai' ),
			'uyai-outline-light' => __( 'Outline light', 'uyai' ),
			'uyai-link'          => __( 'Underlined link', 'uyai' ),
		),
		'core/columns'   => array(
			'uyai-edit' => __( 'Editorial trio', 'uyai' ),
		),
	);
	foreach ( $styles as $block => $variants ) {
		foreach ( $variants as $name => $label ) {
			register_block_style(
				$block,
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
}
add_action( 'init', 'uyai_register_block_styles' );

/**
 * Pattern categories.
 */
function uyai_register_pattern_categories() {
	$cats = array(
		'uyai-hero'      => __( 'UYAI: Hero', 'uyai' ),
		'uyai-products'  => __( 'UYAI: Products & collections', 'uyai' ),
		'uyai-editorial' => __( 'UYAI: Editorial & story', 'uyai' ),
		'uyai-promo'     => __( 'UYAI: Promotions & banners', 'uyai' ),
		'uyai-trust'     => __( 'UYAI: Testimonials & FAQs', 'uyai' ),
		'uyai-engage'    => __( 'UYAI: Newsletter, contact & CTA', 'uyai' ),
	);
	foreach ( $cats as $slug => $label ) {
		register_block_pattern_category( $slug, array( 'label' => $label ) );
	}
}
add_action( 'init', 'uyai_register_pattern_categories' );

/**
 * LCP: the first slide image loads eagerly with high priority; later slides are lazy.
 * Images added from the Media Library carry width/height so core handles them too;
 * this covers bundled/demo images and keeps the first slide deterministic.
 *
 * @param string $html Rendered slider markup.
 * @return string
 */
function uyai_prioritise_hero_images( $html ) {
	$processor = new WP_HTML_Tag_Processor( $html );
	$first     = true;
	while ( $processor->next_tag(
		array(
			'tag_name'   => 'img',
			'class_name' => 'wp-block-cover__image-background',
		)
	) ) {
		if ( $first ) {
			$processor->remove_attribute( 'loading' );
			$processor->set_attribute( 'fetchpriority', 'high' );
			$processor->set_attribute( 'decoding', 'async' );
			$first = false;
		} else {
			$processor->set_attribute( 'loading', 'lazy' );
			$processor->set_attribute( 'decoding', 'async' );
		}
	}
	return $processor->get_updated_html();
}

/**
 * Preload the two fonts used above the fold (normal Newsreader + Hanken Grotesk).
 */
function uyai_preload_fonts() {
	foreach ( array( 'newsreader-latin-opsz-normal.woff2', 'hanken-grotesk-latin-wght-normal.woff2' ) as $font ) {
		printf(
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . PHP_EOL,
			esc_url( get_theme_file_uri( 'assets/fonts/' . $font ) )
		);
	}
}
add_action( 'wp_head', 'uyai_preload_fonts', 1 );
