<?php
/**
 * UYAI theme bootstrap. Presentation only: no business data, no commerce logic.
 *
 * @package uyai
 */

defined( 'ABSPATH' ) || exit;

define( 'UYAI_VERSION', '0.1.1' );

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
	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_style( 'uyai-woocommerce', get_theme_file_uri( 'assets/css/woocommerce.css' ), array( 'uyai-theme' ), uyai_asset_ver( 'assets/css/woocommerce.css' ) );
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
	register_block_style( 'core/group', array( 'name' => 'uyai-hero-slider', 'label' => __( 'Hero slider', 'uyai' ) ) );
	register_block_style( 'core/group', array( 'name' => 'uyai-sticky-header', 'label' => __( 'Sticky header bar', 'uyai' ) ) );
	register_block_style( 'core/paragraph', array( 'name' => 'uyai-eyebrow', 'label' => __( 'Eyebrow', 'uyai' ) ) );
	register_block_style( 'core/button', array( 'name' => 'uyai-light', 'label' => __( 'Light (for dark backgrounds)', 'uyai' ) ) );
	register_block_style( 'core/button', array( 'name' => 'uyai-outline-light', 'label' => __( 'Outline light', 'uyai' ) ) );
	register_block_style( 'core/button', array( 'name' => 'uyai-link', 'label' => __( 'Underlined link', 'uyai' ) ) );
	register_block_style( 'core/columns', array( 'name' => 'uyai-edit', 'label' => __( 'Editorial trio', 'uyai' ) ) );
}
add_action( 'init', 'uyai_register_block_styles' );

/**
 * Pattern categories.
 */
function uyai_register_pattern_categories() {
	$cats = array(
		'uyai-hero'       => __( 'UYAI: Hero', 'uyai' ),
		'uyai-products'   => __( 'UYAI: Products & collections', 'uyai' ),
		'uyai-editorial'  => __( 'UYAI: Editorial & story', 'uyai' ),
		'uyai-promo'      => __( 'UYAI: Promotions & banners', 'uyai' ),
		'uyai-trust'      => __( 'UYAI: Testimonials & FAQs', 'uyai' ),
		'uyai-engage'     => __( 'UYAI: Newsletter, contact & CTA', 'uyai' ),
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
	while ( $processor->next_tag( array( 'tag_name' => 'img', 'class_name' => 'wp-block-cover__image-background' ) ) ) {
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
			'<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "
",
			esc_url( get_theme_file_uri( 'assets/fonts/' . $font ) )
		);
	}
}
add_action( 'wp_head', 'uyai_preload_fonts', 1 );
