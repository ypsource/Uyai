/**
 * UYAI product page enhancements (progressive; the page works without them).
 *  1. Size guide: buttons with data-uyai-dialog open a native <dialog> (focus trap, Escape and focus return are built in).
 *  2. Mobile buy bar: appears once the main add-to-bag button has scrolled above the viewport and forwards its click.
 *  3. Add to bag without a page reload: the normal WooCommerce form post is sent in the background, the cart store is
 *     refreshed and the bag drawer opens. Any problem falls back to the ordinary form submit.
 */
( function () {
	document.addEventListener( 'click', function ( e ) {
		var open = e.target.closest( '[data-uyai-dialog]' );
		if ( open ) {
			var dlg = document.getElementById( open.getAttribute( 'data-uyai-dialog' ) );
			if ( dlg && dlg.showModal ) {
				dlg.showModal();
			}
			return;
		}
		if ( e.target.closest( '[data-uyai-close]' ) ) {
			var parent = e.target.closest( 'dialog' );
			if ( parent ) {
				parent.close();
			}
			return;
		}
		// A click on the backdrop (the dialog element itself) closes it.
		if ( e.target.tagName === 'DIALOG' && e.target.classList.contains( 'uyai-dialog' ) ) {
			e.target.close();
		}
	} );

	var form = document.querySelector( 'form.cart' );
	if ( form && window.fetch && window.FormData ) {
		form.addEventListener( 'submit', function ( e ) {
			if ( ! form.checkValidity() || form.dataset.uyaiBusy ) {
				return;
			}
			var action = form.getAttribute( 'action' ) || window.location.href;
			var data = new FormData( form );
			e.preventDefault();
			e.stopImmediatePropagation();
			form.dataset.uyaiBusy = '1';
			fetch( action, { method: 'POST', body: data, credentials: 'same-origin' } )
				.then( function ( r ) {
					return r.text().then( function ( html ) {
						if ( ! r.ok || /woocommerce-error|wc-block-components-notice-banner is-error/.test( html ) ) {
							throw new Error( 'add failed' );
						}
					} );
				} )
				.then( function () {
					delete form.dataset.uyaiBusy;
					// The Mini-Cart block listens for this event: it refreshes the count and, with "open drawer" set, opens the bag.
					document.body.dispatchEvent( new CustomEvent( 'wc-blocks_added_to_cart', { bubbles: true, detail: { preserveCartData: false } } ) );
				} )
				.catch( function () {
					delete form.dataset.uyaiBusy;
					HTMLFormElement.prototype.submit.call( form );
				} );
		}, true );
	}

	var bar = document.querySelector( '.uyai-buybar' );
	var main = document.querySelector( 'form.cart .single_add_to_cart_button, .wp-block-add-to-cart-form .single_add_to_cart_button, .wp-block-woocommerce-add-to-cart-with-options .single_add_to_cart_button, .wp-block-woocommerce-add-to-cart-with-options .wp-block-woocommerce-product-button button' );
	if ( ! bar || ! main ) {
		return;
	}
	var title = document.querySelector( '.uyai-product h1' );
	bar.querySelector( '.uyai-buybar__title' ).textContent = title ? title.textContent : '';
	var priceEl = document.querySelector( '.uyai-product__pricing .wc-block-components-product-price' );
	function price() {
		var p = '';
		if ( priceEl ) {
			var copy = priceEl.cloneNode( true );
			copy.querySelectorAll( '.screen-reader-text' ).forEach( function ( n ) {
				n.remove();
			} );
			p = copy.textContent.replace( /\s+/g, ' ' ).trim();
		}
		bar.querySelector( '.uyai-buybar__price' ).textContent = p;
	}
	price();
	if ( priceEl && 'MutationObserver' in window ) {
		new MutationObserver( price ).observe( priceEl, { childList: true, subtree: true, characterData: true } );
	}
	bar.querySelector( '[data-uyai-buy]' ).addEventListener( 'click', function () {
		main.click();
	} );
	var ticking = false;
	function toggle() {
		ticking = false;
		// Show the bar once the main button has scrolled above the viewport.
		bar.hidden = main.getBoundingClientRect().bottom > 0;
	}
	window.addEventListener( 'scroll', function () {
		if ( ! ticking ) {
			ticking = true;
			window.setTimeout( toggle, 60 );
		}
	}, { passive: true } );
	toggle();
}() );
