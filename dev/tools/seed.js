// Dev-only demo content seeder. Run inside wp-admin (block editor page) via the browser.
// Creates demo logo, categories, products, and a Home page composed from theme patterns.
(async () => {
	const base = location.origin + '/wp-content/themes/uyai/assets/images/';
	const up = async ( f ) => {
		const b = await ( await fetch( base + f ) ).blob();
		const r = await wp.apiFetch( { path: '/wp/v2/media', method: 'POST', body: b, headers: { 'Content-Disposition': 'attachment; filename="' + f + '"', 'Content-Type': 'image/webp' } } );
		return r.id;
	};
	const logo = await up( 'logo.webp' );
	await wp.apiFetch( { path: '/wp/v2/settings', method: 'POST', data: { title: 'UYAI', site_logo: logo } } );
	const cats = {};
	for ( const n of [ 'Essentials', 'Premium' ] ) {
		cats[ n ] = ( await wp.apiFetch( { path: '/wc/v3/products/categories', method: 'POST', data: { name: n } } ) ).id;
	}
	// Global attributes used by the Shop filters (design v3): Product type and Lace.
	const attr = async ( name, slug, terms ) => {
		const a = await wp.apiFetch( { path: '/wc/v3/products/attributes', method: 'POST', data: { name, slug, type: 'select', has_archives: true } } );
		for ( const t of terms ) await wp.apiFetch( { path: '/wc/v3/products/attributes/' + a.id + '/terms', method: 'POST', data: { name: t } } );
		return a.id;
	};
	const typeId = await attr( 'Product type', 'product-type', [ 'Wigs', 'Extensions', 'Accessories' ] );
	const laceId = await attr( 'Lace', 'lace', [ '4x4 closure', '5x5 closure', '13x4 frontal' ] );
	// name, collection, product type, lace, image, featured, price, made to order
	const prods = [
		[ 'Body Wave Human Hair Wig', 'Essentials', 'Wigs', '4x4 closure', 'sq-bodywave.webp', 0, '249', 0 ],
		[ 'Luxury Straight Lace Wig', 'Premium', 'Wigs', '13x4 frontal', 'sq-straight.webp', 0, '389', 1 ],
		[ 'Deep Curly Human Hair Wig', 'Essentials', 'Wigs', '5x5 closure', 'sq-curly.webp', 0, '289', 0 ],
		[ 'Premium Hair Extensions', 'Premium', 'Extensions', '', 'sq-portrait-curls.webp', 0, '179', 0 ],
		[ 'Luxury Human Hair Wigs', 'Premium', 'Wigs', '13x4 frontal', 'portrait-duo.webp', 1, '349', 0 ],
		[ 'Clip-In Hair Extensions', 'Essentials', 'Extensions', '', 'portrait-group.webp', 1, '159', 0 ],
		[ 'Lace Front Collection', 'Premium', 'Wigs', '4x4 closure', 'sq-portrait-curls.webp', 1, '319', 0 ],
		[ 'Beauty Accessories', 'Essentials', 'Accessories', '', 'sq-tools.webp', 1, '49', 0 ],
	];
	const imgs = {};
	for ( const [ n, c, t, l, f, feat, price, mto ] of prods ) {
		imgs[ f ] = imgs[ f ] || ( await up( f ) );
		const attributes = [ { id: typeId, visible: true, variation: false, options: [ t ] } ];
		if ( l ) attributes.push( { id: laceId, visible: true, variation: false, options: [ l ] } );
		const data = { name: n, type: 'simple', status: 'publish', regular_price: price, featured: !! feat, categories: [ { id: cats[ c ] } ], images: [ { id: imgs[ f ] } ], attributes };
		if ( mto ) Object.assign( data, { backorders: 'notify', manage_stock: false, stock_status: 'onbackorder' } );
		await wp.apiFetch( { path: '/wc/v3/products', method: 'POST', data } );
	}
	const pats = await wp.apiFetch( { path: '/wp/v2/block-patterns/patterns' } );
	const get = ( s ) => pats.find( ( p ) => p.name === s ).content;
	const content = [ 'uyai/hero-slider', 'uyai/product-showcase', 'uyai/editorial-trio', 'uyai/product-showcase-curated', 'uyai/brand-story' ].map( get ).join( '\n\n' );
	const pg = await wp.apiFetch( { path: '/wp/v2/pages', method: 'POST', data: { title: 'Home', status: 'publish', template: 'page-no-title', content } } );
	await wp.apiFetch( { path: '/wp/v2/settings', method: 'POST', data: { show_on_front: 'page', page_on_front: pg.id } } );
	window.__seeded = { logo, page: pg.id };
})();
