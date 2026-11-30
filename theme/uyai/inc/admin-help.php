<?php
/**
 * UYAI Help: a read-only guide for the site owner under Appearance > UYAI Help.
 * Stores nothing; the setup checklist only reads the site's current state.
 *
 * @package uyai
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the page.
 */
function uyai_help_menu() {
	add_theme_page(
		__( 'UYAI Help', 'uyai' ),
		__( 'UYAI Help', 'uyai' ),
		'edit_theme_options',
		'uyai-help',
		'uyai_help_page'
	);
}
add_action( 'admin_menu', 'uyai_help_menu' );

/**
 * Whether a plugin whose folder starts with $slug is active.
 *
 * @param string $slug Plugin folder name.
 * @return bool
 */
function uyai_help_plugin_active( $slug ) {
	foreach ( (array) get_option( 'active_plugins', array() ) as $plugin ) {
		if ( 0 === strpos( $plugin, $slug . '/' ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Setup checklist: label, done state, and where to fix it.
 *
 * @return array[]
 */
function uyai_help_checklist() {
	$has_wc   = class_exists( 'WooCommerce' );
	$min      = ( $has_wc && function_exists( 'uyai_free_shipping_minimum' ) ) ? uyai_free_shipping_minimum() : 0;
	$home_set = 'page' === get_option( 'show_on_front' ) && (int) get_option( 'page_on_front' ) > 0;

	return array(
		array( __( 'WooCommerce is installed and active', 'uyai' ), $has_wc, admin_url( 'plugin-install.php?s=woocommerce&tab=search&type=term' ) ),
		array( __( 'A homepage is set (Settings > Reading)', 'uyai' ), $home_set, admin_url( 'options-reading.php' ) ),
		array( __( 'Shop attributes "Product type" and "Lace" exist', 'uyai' ), $has_wc && taxonomy_exists( 'pa_product-type' ) && taxonomy_exists( 'pa_lace' ), admin_url( 'edit.php?post_type=product&page=product_attributes' ) ),
		array( __( 'Collections "Essentials" and "Premium" exist', 'uyai' ), $has_wc && term_exists( 'essentials', 'product_cat' ) && term_exists( 'premium', 'product_cat' ), admin_url( 'edit-tags.php?taxonomy=product_cat&post_type=product' ) ),
		array( __( 'Free shipping has a minimum amount (drives the shipping bar)', 'uyai' ), $min > 0, admin_url( 'admin.php?page=wc-settings&tab=shipping' ) ),
		array( __( 'Flexible Product Fields is active (Cap size, Colour options)', 'uyai' ), uyai_help_plugin_active( 'flexible-product-fields' ), admin_url( 'plugin-install.php?s=flexible+product+fields&tab=search&type=term' ) ),
	);
}

/**
 * Question and answer pairs shown as expandable rows.
 *
 * @return array[]
 */
function uyai_help_topics() {
	return array(
		__( 'Setting up', 'uyai' )            => array(
			array( __( 'How do I show the demo homepage?', 'uyai' ), __( 'Pages > Add New, title it Home, set the template to "Page without title", then insert the pattern UYAI: Hero > "Homepage (full composition)". Publish it, then choose it under Settings > Reading > A static page.', 'uyai' ) ),
			array( __( 'How do I add products?', 'uyai' ), __( 'Products > Add New, or import a CSV under Products > Import. Add your own photos in the product editor.', 'uyai' ) ),
			array( __( 'How do I sell wigs with Length, Lace and Density?', 'uyai' ), __( 'Make the wig a Variable product. Under Attributes add Length, Lace and Density, tick "Used for variations", then Variations > Generate variations. Set each price in the variation.', 'uyai' ) ),
			array( __( 'How do I add Cap size and Colour?', 'uyai' ), __( 'Install Flexible Product Fields. Go to Products > Flexible Product Fields > Add new, add two Radio fields (tick Required), then assign the group to the product.', 'uyai' ) ),
			array( __( 'How do the shop filters work?', 'uyai' ), __( 'They come from the categories (Essentials, Premium) and from the attributes Product type and Lace. Create the attributes with "Enable archives" ticked and set them on each product.', 'uyai' ) ),
		),
		__( 'Everyday editing', 'uyai' )      => array(
			array( __( 'Where do I change the menu, header and footer?', 'uyai' ), __( 'Appearance > Editor > Patterns > Template parts. Open Header, Announcement or Footer and click the links to edit them.', 'uyai' ) ),
			array( __( 'How do I change colours, fonts or the logo?', 'uyai' ), __( 'Appearance > Editor > Styles for colours and fonts. For the logo, open the Header template part and replace the logo image.', 'uyai' ) ),
			array( __( 'How do I change the product page wording?', 'uyai' ), __( 'Appearance > Editor > Templates > Single Product. The accordion text, shipping note and size guide are normal blocks.', 'uyai' ) ),
			array( __( 'How do I mark a product Ready to ship or Made to order?', 'uyai' ), __( 'A product in stock reads Ready to ship. For Made to order, allow backorders and set the stock status to "On backorder" (per variation for variable products).', 'uyai' ) ),
			array( __( 'How do I change the free-shipping amount?', 'uyai' ), __( 'WooCommerce > Settings > Shipping > your zone > Free shipping > "A minimum order amount". The bar in the cart and bag drawer follows it.', 'uyai' ) ),
		),
		__( 'Something looks wrong', 'uyai' ) => array(
			array( __( 'I updated the theme but a page still looks the old way.', 'uyai' ), __( 'Changes saved in the Site Editor override the theme files. Open Appearance > Editor, open that template or part, and choose "Clear customizations" from its menu. Also clear any caching plugin or CDN cache.', 'uyai' ) ),
			array( __( 'The shop is slow to filter.', 'uyai' ), __( 'The grid dims and a bar shows while results load. Speed depends on hosting: use a caching plugin and check that PHP is a current version.', 'uyai' ) ),
			array( __( 'Cap size or Colour does not show in the cart.', 'uyai' ), __( 'Use Flexible Product Fields. Some other add-on plugins do not support the Cart block.', 'uyai' ) ),
			array( __( 'The shipping bar does not appear.', 'uyai' ), __( 'It needs a Free shipping method with a minimum amount, and at least one item in the bag.', 'uyai' ) ),
		),
	);
}

/**
 * Render the page.
 */
function uyai_help_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$links = array(
		__( 'Site Editor', 'uyai' ) => admin_url( 'site-editor.php' ),
		__( 'Pages', 'uyai' )       => admin_url( 'edit.php?post_type=page' ),
		__( 'Products', 'uyai' )    => admin_url( 'edit.php?post_type=product' ),
		__( 'Attributes', 'uyai' )  => admin_url( 'edit.php?post_type=product&page=product_attributes' ),
		__( 'Shipping', 'uyai' )    => admin_url( 'admin.php?page=wc-settings&tab=shipping' ),
		__( 'Plugins', 'uyai' )     => admin_url( 'plugins.php' ),
	);
	$items = uyai_help_checklist();
	$done  = count( array_filter( wp_list_pluck( $items, 1 ) ) );
	?>
	<div class="wrap uyai-help">
		<h1><?php echo esc_html__( 'UYAI Help', 'uyai' ); ?></h1>
		<p><?php echo esc_html( sprintf( /* translators: %s: theme version */ __( 'A short guide to running your store with the UYAI theme (version %s). Everything here is done in the WordPress admin; no code is needed.', 'uyai' ), UYAI_VERSION ) ); ?></p>

		<p>
			<?php foreach ( $links as $label => $url ) : ?>
				<a class="button" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $label ); ?></a>
			<?php endforeach; ?>
		</p>

		<div class="card" style="max-width:720px">
			<h2 style="margin-top:0"><?php echo esc_html( sprintf( /* translators: 1: done, 2: total */ __( 'Setup checklist (%1$d of %2$d done)', 'uyai' ), $done, count( $items ) ) ); ?></h2>
			<ul>
				<?php foreach ( $items as $item ) : ?>
					<li>
						<span aria-hidden="true"><?php echo $item[1] ? '&#10003;' : '&#9675;'; ?></span>
						<span class="screen-reader-text"><?php echo $item[1] ? esc_html__( 'Done:', 'uyai' ) : esc_html__( 'To do:', 'uyai' ); ?></span>
						<?php echo esc_html( $item[0] ); ?>
						<?php if ( ! $item[1] ) : ?>
							&ndash; <a href="<?php echo esc_url( $item[2] ); ?>"><?php echo esc_html__( 'set it up', 'uyai' ); ?></a>
						<?php endif; ?>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>

		<?php foreach ( uyai_help_topics() as $heading => $topics ) : ?>
			<h2><?php echo esc_html( $heading ); ?></h2>
			<?php foreach ( $topics as $topic ) : ?>
				<details class="card" style="max-width:720px;margin-top:8px;padding:0.5em 1em">
					<summary style="cursor:pointer;font-weight:600;padding:0.4em 0"><?php echo esc_html( $topic[0] ); ?></summary>
					<p><?php echo esc_html( $topic[1] ); ?></p>
				</details>
			<?php endforeach; ?>
		<?php endforeach; ?>

		<h2><?php echo esc_html__( 'More', 'uyai' ); ?></h2>
		<p><?php echo esc_html__( 'The full guides (site owner guide, starter content, deployment, known limitations) are in the docs folder of the project repository, not inside the theme.', 'uyai' ); ?></p>
	</div>
	<?php
}
