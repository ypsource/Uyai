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
		// Hand-written source can differ slightly from what Gutenberg saves ("Attempt recovery" in the editor).
		// Rebuild every block from its attributes so the output is exactly what the editor would save.
		const rebuild = ( b ) => wp.blocks.createBlock( b.name, b.attributes, b.innerBlocks.map( rebuild ) );
		const content = wp.blocks.serialize( blocks.map( rebuild ) );
		// Verify: the result must parse back with no invalid block.
		const again = [];
		const walk2 = ( bs ) => bs.forEach( ( b ) => { if ( ! b.isValid ) again.push( b.name ); walk2( b.innerBlocks ); } );
		walk2( wp.blocks.parse( content ) );
		if ( again.length ) bad.push( 'AFTER-REBUILD:' + again.join( '/' ) );
		const r = await fetch( 'http://127.0.0.1:9500/out', { method: 'POST', body: JSON.stringify( { file: f, content } ) } );
		out.push( f + ' ' + ( await r.text() ) + ( bad.length ? ' INVALID:' + bad.join( ',' ) : '' ) );
	}
	window.__normalised = out;
} )();
