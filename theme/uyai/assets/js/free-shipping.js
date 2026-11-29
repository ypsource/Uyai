/**
 * UYAI free-shipping progress bar.
 * Presentation only: reads the cart from the WooCommerce Blocks data store and the free-shipping minimum
 * that the theme passes in (read from the store's shipping zones). Progressive enhancement: with no store or
 * no threshold nothing is added.
 */
( function () {
	var cfg = window.uyaiShip;
	if ( ! cfg || ! cfg.min ) {
		return;
	}
	var data = window.wp && window.wp.data;
	var KEY = 'wc/store/cart';
	var bars = [];

	function money( amount, t ) {
		var d = t.currency_minor_unit;
		var parts = Math.abs( amount ).toFixed( d ).split( '.' );
		parts[ 0 ] = parts[ 0 ].replace( /\B(?=(\d{3})+(?!\d))/g, t.currency_thousand_separator );
		return t.currency_prefix + parts.join( t.currency_decimal_separator ) + t.currency_suffix;
	}

	var cached = null;

	function fromTotals( t ) {
		var unit = Math.pow( 10, t.currency_minor_unit );
		return { spent: ( parseInt( t.total_items, 10 ) - parseInt( t.total_discount || 0, 10 ) ) / unit, totals: t };
	}

	function state() {
		var store = data && data.select( KEY );
		if ( store && store.getCartTotals ) {
			var t = store.getCartTotals();
			if ( t && t.total_items !== undefined ) {
				return fromTotals( t );
			}
		}
		return cached;
	}

	/** Pages without the cart data store (e.g. product pages): read the public Store API cart instead. */
	function refresh() {
		if ( ! cfg.cartUrl ) {
			return;
		}
		fetch( cfg.cartUrl, { credentials: 'same-origin' } )
			.then( function ( r ) {
				return r.json();
			} )
			.then( function ( c ) {
				if ( c && c.totals ) {
					cached = fromTotals( c.totals );
					bars.forEach( paint );
				}
			} )
			.catch( function () {} );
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
		// Mini-cart drawer: one bar after the drawer title; re-added if the drawer re-renders.
		var title = document.querySelector( '.wp-block-woocommerce-mini-cart-title-block' );
		if ( title && ! ( title.nextElementSibling && title.nextElementSibling.classList.contains( 'uyai-shipbar' ) ) ) {
			var bar = make();
			bar.classList.add( 'uyai-shipbar--drawer' );
			bars.push( bar );
			title.parentNode.insertBefore( bar, title.nextSibling );
			paint( bar );
		}
	}

	if ( data ) {
		data.subscribe( function () {
			bars.forEach( paint );
		} );
	}
	if ( ! ( data && data.select( KEY ) ) ) {
		['wc-blocks_added_to_cart', 'wc-blocks_removed_from_cart'].forEach( function ( name ) {
			document.body.addEventListener( name, function () {
				window.setTimeout( refresh, 400 );
			} );
		} );
		refresh();
	}
	if ( window.MutationObserver ) {
		new MutationObserver( function () {
			if ( document.querySelector( '.wp-block-woocommerce-mini-cart-title-block' ) ) {
				scan();
			}
		} ).observe( document.body, { childList: true, subtree: true } );
	}
	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', scan );
	} else {
		scan();
	}
}() );
