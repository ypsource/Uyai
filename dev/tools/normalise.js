// Dev-only: run in a block-editor page on the local site (wp-admin/post-new.php?post_type=page) while the writer is running.
// Usage: set window.__files = ['templates/archive-product.html'] (or omit for all), then run this file.
// Each source in dev/src is parsed and re-serialised by Gutenberg, then written into theme/uyai by the writer.
( async () => {
	const src = await ( await fetch( 'http://127.0.0.1:9500/list' ) ).json();
	const files = window.__files || Object.keys( src );
	const out = [];
	for ( const f of files ) {
		const raw = src[ f ].replace( /^<!-- PATTERN .*? -->\s*/, '' );
		const blocks = wp.blocks.parse( raw );
		const bad = [];
		const walk = ( bs ) => bs.forEach( ( b ) => { if ( ! b.isValid ) bad.push( b.name ); walk( b.innerBlocks ); } );
		walk( blocks );
		const content = wp.blocks.serialize( blocks );
		const r = await fetch( 'http://127.0.0.1:9500/out', { method: 'POST', body: JSON.stringify( { file: f, content } ) } );
		out.push( f + ' ' + ( await r.text() ) + ( bad.length ? ' INVALID:' + bad.join( ',' ) : '' ) );
	}
	window.__normalised = out;
} )();
