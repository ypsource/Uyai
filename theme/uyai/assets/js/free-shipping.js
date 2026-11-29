/**
 * UYAI free-shipping progress bar.
 * Presentation only: reads the cart from the WooCommerce Blocks data store and the free-shipping minimum
 * that the theme passes in (read from the store's shipping zones). Progressive enhancement: with no store or
 * no threshold nothing is added.
 */
/* global wp */
( function () {
	var cfg = window.uyaiShip;
	if ( ! cfg || ! cfg.min || ! window.wp || ! wp.data ) {
		return;
	}
	var KEY = 'wc/store/cart';
	var bars = [];

	function money( amount, t ) {
		var d = t.currency_minor_unit;
		var parts = Math.abs( amount ).toFixed( d ).split( '.' );
		parts[ 0 ] = parts[ 0 ].replace( /\B(?=(\d{3})+(?!\d))/g, t.currency_thousand_separator );
		return t.currency_prefix + parts.join( t.currency_decimal_separator ) + t.currency_suffix;
	}

	function state() {
		var store = wp.data.select( KEY );
		if ( ! store || ! store.getCartTotals ) {
			return null;
		}
		var t = store.getCartTotals();
		if ( ! t || t.total_items === undefined ) {
			return null;
		}
		var unit = Math.pow( 10, t.currency_minor_unit );
		var spent = ( parseInt( t.total_items, 10 ) - parseInt( t.total_discount || 0, 10 ) ) / unit;
		return { spent: spent, totals: t };
	}

	function paint( bar ) {
		var s = state();
		if ( ! s ) {
			return;
		}
		var left = cfg.min - s.spent;
		var pct = Math.max( 0, Math.min( 100, ( s.spent / cfg.min ) * 100 ) );
		var text = left > 0 ? cfg.away.replace( '%s', money( left, s.totals ) ) : cfg.unlocked;
		bar.querySelector( '.uyai-shipbar__text' ).textContent = text;
		bar.querySelector( '.uyai-shipbar__fill' ).style.width = pct + '%';
		bar.hidden = parseInt( s.totals.total_items, 10 ) === 0;
	}

	function make() {
		var el = document.createElement( 'div' );
		el.className = 'uyai-shipbar';
		el.setAttribute( 'role', 'status' );
		el.innerHTML = '<span class="uyai-shipbar__text"></span><span class="uyai-shipbar__track"><span class="uyai-shipbar__fill"></span></span>';
		return el;
	}

	/** Put a bar before a container (outside React's tree, so it is never re-rendered away). */
	function mount( anchor, where ) {
		if ( ! anchor || anchor.getAttribute( 'data-uyai-ship' ) ) {
			return;
		}
		anchor.setAttribute( 'data-uyai-ship', '1' );
		var bar = make();
		bars.push( bar );
		anchor.parentNode.insertBefore( bar, where === 'after' ? anchor.nextSibling : anchor );
		paint( bar );
	}

	function scan() {
		mount( document.querySelector( '.wp-block-woocommerce-cart' ), 'before' );
	}

	wp.data.subscribe( function () {
		bars.forEach( paint );
	} );
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', scan );
	} else {
		scan();
	}
}() );
