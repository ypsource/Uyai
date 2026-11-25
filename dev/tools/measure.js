// Dev-only: returns document-space rects for matching landmarks on the reference (x-dc) page or the WordPress page.
// Paste into the page via the browser tool; returns JSON.
( async () => {
	await new Promise( ( r ) => setTimeout( r, 2500 ) );
	const isRef = !! document.querySelector( '[data-screen-label="Hero"]' );
	const abar = document.getElementById( 'wpadminbar' );
	if ( abar ) {
		abar.style.display = 'none';
		document.documentElement.style.setProperty( 'margin-top', '0', 'important' );
	}
	const R = ( e ) => {
		if ( ! e ) return null;
		const b = e.getBoundingClientRect();
		return [ Math.round( b.left + scrollX ), Math.round( b.top + scrollY ), Math.round( b.width ), Math.round( b.height ) ];
	};
	const byText = ( sel, re, root = document ) => [ ...root.querySelectorAll( sel ) ].find( ( e ) => re.test( e.textContent ) );
	const out = { vw: innerWidth, doc: document.documentElement.scrollHeight };
	if ( isRef ) {
		const q = ( s ) => document.querySelector( s );
		const tr = q( '#trending' ), cu = q( '#curated' ), gl = q( '[data-screen-label="The Glamour Edit"]' ), st = q( '#story' );
		Object.assign( out, {
			announce: R( q( '[data-screen-label="Shipping banner"]' ) ),
			header: R( q( 'header' ) ),
			logo: R( q( 'header img' ) ),
			hero: R( q( '[data-screen-label="Hero"]' ) ),
			heroH1: R( q( '[data-screen-label="Hero"] h1' ) ),
			trending: R( tr ), trendH2: R( tr.querySelector( 'h2' ) ),
			trendImg1: R( tr.querySelector( 'img' ) ), trendName1: R( byText( 'span', /Body Wave|Luxury Straight|Deep Curly|Premium Hair Ext/, tr ) ),
			trendImg4: R( [ ...tr.querySelectorAll( 'img' ) ][ 3 ] ),
			glamour: R( gl ), glamourH2: R( gl.querySelector( 'h2' ) ), glamourImg1: R( gl.querySelector( 'img' ) ), glamourImg2: R( [ ...gl.querySelectorAll( 'img' ) ][ 1 ] ),
			curated: R( cu ), curatedH2: R( cu.querySelector( 'h2' ) ), curatedImg1: R( cu.querySelector( 'img' ) ), curatedImg4: R( [ ...cu.querySelectorAll( 'img' ) ][ 3 ] ),
			story: R( st ), storyH2: R( st.querySelector( 'h2' ) ), storyImg: R( st.querySelector( 'img' ) ),
			footer: R( q( 'footer' ) ), footerLogo: R( q( 'footer img' ) ),
		} );
	} else {
		const q = ( s ) => document.querySelector( s );
		const sec = ( el ) => el && el.closest( '.wp-block-group.alignfull' );
		const cols = [ ...document.querySelectorAll( '.uyai-product-collection' ) ];
		const tr = sec( cols[ 0 ] ), cu = sec( cols[ 1 ] ), gl = q( '.is-style-uyai-edit' ).closest( '.wp-block-group.alignfull' ), st = q( '.uyai-fill-media' );
		const act = q( '.is-style-uyai-hero-slider .wp-block-cover.is-active h1, .is-style-uyai-hero-slider h1' );
		Object.assign( out, {
			announce: R( q( '.uyai-announcement' ) ),
			header: R( q( '.uyai-header' ) ),
			logo: R( q( '.uyai-header .wp-block-site-logo img' ) ),
			hero: R( q( '.is-style-uyai-hero-slider' ) ),
			heroH1: R( act ),
			trending: R( tr ), trendH2: R( tr.querySelector( 'h2' ) ),
			trendImg1: R( tr.querySelector( '.wc-block-components-product-image' ) ), trendName1: R( tr.querySelector( '.wp-block-post-title' ) ),
			trendImg4: R( [ ...tr.querySelectorAll( '.wc-block-components-product-image' ) ][ 3 ] ),
			glamour: R( gl ), glamourH2: R( gl.querySelector( 'h2' ) ), glamourImg1: R( gl.querySelector( '.uyai-portrait img' ) ), glamourImg2: R( [ ...gl.querySelectorAll( '.uyai-portrait img' ) ][ 1 ] ),
			curated: R( cu ), curatedH2: R( cu.querySelector( 'h2' ) ), curatedImg1: R( cu.querySelector( '.wc-block-components-product-image' ) ), curatedImg4: R( [ ...cu.querySelectorAll( '.wc-block-components-product-image' ) ][ 3 ] ),
			story: R( st ), storyH2: R( st.querySelector( 'h2' ) ), storyImg: R( st.querySelector( 'img' ) ),
			footer: R( q( '.uyai-footer' ).closest( 'footer' ) || q( '.uyai-footer' ) ), footerLogo: R( q( '.uyai-footer .wp-block-site-logo img' ) ),
		} );
	}
	window.__measure = JSON.stringify( out );
} )();
