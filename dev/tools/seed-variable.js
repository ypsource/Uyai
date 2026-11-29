// Dev-only: turns the demo "Body Wave Human Hair Wig" into a variable product (Length x Lace x Density = 36 variations)
// and attaches two required add-on fields (Cap size, Colour) with Advanced Product Fields.
// Run in a block-editor page (wp-admin/post-new.php?post_type=page) after seed.js, with the plugin
// "advanced-product-fields-for-woocommerce" active. Prices: base 249 plus length, lace and density steps.
( async () => {
	const H = { 'X-WP-Nonce': wpApiSettings.nonce, 'Content-Type': 'application/json' };
	const api = async ( m, p, b ) => {
		const r = await fetch( '/wp-json' + p, { method: m, headers: H, body: b ? JSON.stringify( b ) : undefined } );
		const t = await r.json();
		if ( ! r.ok ) throw new Error( p + ' ' + r.status + ' ' + ( t.message || '' ) );
		return t;
	};
	const make = async ( name, slug, terms ) => {
		const a = await api( 'POST', '/wc/v3/products/attributes', { name, slug, type: 'select', has_archives: false } );
		for ( const t of terms ) await api( 'POST', '/wc/v3/products/attributes/' + a.id + '/terms', { name: t } );
		return a.id;
	};
	const lenId = await make( 'Length', 'length', [ '14', '18', '22', '26' ] );
	const denId = await make( 'Density', 'density', [ '130', '150', '180' ] );
	const attrs = await api( 'GET', '/wc/v3/products/attributes' );
	const laceId = attrs.find( ( a ) => a.slug === 'pa_lace' ).id;
	const typeId = attrs.find( ( a ) => a.slug === 'pa_product-type' ).id;
	const prods = await api( 'GET', '/wc/v3/products?per_page=50&search=Body Wave' );
	const id = prods[ 0 ].id;
	await api( 'PUT', '/wc/v3/products/' + id, {
		type: 'variable', sold_individually: true, backorders: 'notify',
		attributes: [
			{ id: typeId, visible: true, variation: false, options: [ 'Wigs' ] },
			{ id: lenId, position: 1, visible: true, variation: true, options: [ '14', '18', '22', '26' ] },
			{ id: laceId, position: 2, visible: true, variation: true, options: [ '4x4 closure', '5x5 closure', '13x4 frontal' ] },
			{ id: denId, position: 3, visible: true, variation: true, options: [ '130', '150', '180' ] },
		],
	} );
	const L = { 14: 0, 18: 30, 22: 60, 26: 90 }, C = { '4x4 closure': 0, '5x5 closure': 30, '13x4 frontal': 60 }, D = { 130: 0, 150: 30, 180: 60 };
	const create = [];
	for ( const l of Object.keys( L ) ) for ( const c of Object.keys( C ) ) for ( const d of Object.keys( D ) ) {
		const mto = l === '26' || c === '13x4 frontal'; // demo rule: these are made to order
		create.push( { regular_price: String( 249 + L[ l ] + C[ c ] + D[ d ] ), manage_stock: false, stock_status: mto ? 'onbackorder' : 'instock', backorders: mto ? 'notify' : 'no', attributes: [ { id: lenId, option: l }, { id: laceId, option: c }, { id: denId, option: d } ] } );
	}
	for ( let i = 0; i < create.length; i += 18 ) await api( 'POST', '/wc/v3/products/' + id + '/variations/batch', { create: create.slice( i, i + 18 ) } );
	// Add-ons (stored by the plugin as product meta). Price-neutral.
	const ch = ( slug, label ) => ( { slug, label, selected: false, pricing_type: 'fixed', pricing_amount: 0 } );
	const f = ( fid, label, choices ) => ( { id: fid, label, description: '', type: 'radio', required: true, class: '', width: 100, options: { choices }, conditionals: [], pricing: { type: 'fixed', amount: 0, enabled: false } } );
	const fg = { id: 'p_' + id, type: 'wapf_product', layout: { labels_position: 'above', instructions_position: 'field', mark_required: true }, rule_groups: [], fields: [
		f( 'f_cap', 'Cap size', [ ch( 'small', 'Small' ), ch( 'medium', 'Medium' ), ch( 'large', 'Large' ) ] ),
		f( 'f_col', 'Colour', [ ch( 'natural-black', 'Natural Black' ), ch( 'dark-brown', 'Dark Brown' ), ch( 'honey-blonde', 'Honey Blonde' ) ] ),
	] };
	await api( 'PUT', '/wc/v3/products/' + id, { meta_data: [ { key: '_wapf_fieldgroup', value: fg } ] } );
	window.__seededVariable = id;
} )();
