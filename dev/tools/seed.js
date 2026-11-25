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
	for ( const n of [ 'Wigs', 'Extensions', 'Essentials' ] ) {
		cats[ n ] = ( await wp.apiFetch( { path: '/wc/v3/products/categories', method: 'POST', data: { name: n } } ) ).id;
	}
	const prods = [
		[ 'Body Wave Human Hair Wig', 'Wigs', 'sq-bodywave.webp', 0 ],
		[ 'Luxury Straight Lace Wig', 'Wigs', 'sq-straight.webp', 0 ],
		[ 'Deep Curly Human Hair Wig', 'Wigs', 'sq-curly.webp', 0 ],
		[ 'Premium Hair Extensions', 'Extensions', 'sq-portrait-curls.webp', 0 ],
		[ 'Luxury Human Hair Wigs', 'Wigs', 'portrait-duo.webp', 1 ],
		[ 'Clip-In Hair Extensions', 'Extensions', 'portrait-group.webp', 1 ],
		[ 'Lace Front Collection', 'Wigs', 'sq-portrait-curls.webp', 1 ],
		[ 'Beauty Accessories', 'Essentials', 'sq-tools.webp', 1 ],
	];
	const imgs = {};
	for ( const [ n, c, f, feat ] of prods ) {
		imgs[ f ] = imgs[ f ] || ( await up( f ) );
		await wp.apiFetch( { path: '/wc/v3/products', method: 'POST', data: { name: n, type: 'simple', status: 'publish', regular_price: '99', featured: !! feat, categories: [ { id: cats[ c ] } ], images: [ { id: imgs[ f ] } ], meta_data: [ { key: 'total_sales', value: feat ? '0' : '50' } ] } } );
	}
	const pats = await wp.apiFetch( { path: '/wp/v2/block-patterns/patterns' } );
	const get = ( s ) => pats.find( ( p ) => p.name === s ).content;
	const content = [ 'uyai/hero-slider', 'uyai/product-showcase', 'uyai/editorial-trio', 'uyai/product-showcase-curated', 'uyai/brand-story' ].map( get ).join( '\n\n' );
	const pg = await wp.apiFetch( { path: '/wp/v2/pages', method: 'POST', data: { title: 'Home', status: 'publish', template: 'page-no-title', content } } );
	await wp.apiFetch( { path: '/wp/v2/settings', method: 'POST', data: { show_on_front: 'page', page_on_front: pg.id } } );
	window.__seeded = { logo, page: pg.id };
})();
