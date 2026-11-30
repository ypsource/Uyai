/**
 * UYAI shop loading feedback (progressive enhancement; presentation only).
 * WooCommerce filters, sorting and pagination reload the product grid in the background and show nothing while
 * they wait. This marks the page as busy (CSS dims the grid and shows a thin progress bar) from the moment a
 * control is used until the grid has been replaced, with a safety timeout.
 */
( function () {
	var root = document.documentElement;
	var timer = null;
	var settle = null;

	function done() {
		window.clearTimeout( timer );
		window.clearTimeout( settle );
		root.classList.remove( 'uyai-busy' );
		root.removeAttribute( 'aria-busy' );
	}

	function start() {
		root.classList.add( 'uyai-busy' );
		root.setAttribute( 'aria-busy', 'true' );
		window.clearTimeout( timer );
		timer = window.setTimeout( done, 10000 );
	}

	var controls = '.wp-block-woocommerce-product-filters, .wp-block-woocommerce-catalog-sorting, .wp-block-query-pagination, .wc-block-product-filter-removable-chips, .wp-block-woocommerce-product-filter-active';

	function used( e ) {
		var t = e.target;
		if ( ! t.closest || ! t.closest( controls ) ) {
			return;
		}
		if ( e.type === 'click' && ! t.closest( 'a, button, label, [role="button"]' ) ) {
			return;
		}
		start();
	}

	document.addEventListener( 'change', used );
	document.addEventListener( 'click', used );

	// The grid is swapped when the new results arrive: finish shortly after the last change to it.
	var region = document.querySelector( '.wp-block-woocommerce-product-collection' );
	if ( region && window.MutationObserver ) {
		new MutationObserver( function () {
			if ( ! root.classList.contains( 'uyai-busy' ) ) {
				return;
			}
			window.clearTimeout( settle );
			settle = window.setTimeout( done, 250 );
		} ).observe( region, { childList: true, subtree: true } );
	}
	window.addEventListener( 'pageshow', done );
}() );
