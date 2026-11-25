// Dev-only: run on the WordPress tab after measure.js; diffs against the reference measure stored in the mailbox.
( async () => {
	const ref = JSON.parse( await ( await fetch( 'http://127.0.0.1:9500/mb?k=ref' ) ).text() );
	const mine = JSON.parse( window.__measure );
	const rows = [];
	for ( const k of Object.keys( ref ) ) {
		if ( [ 'vw', 'doc' ].includes( k ) ) continue;
		const a = ref[ k ], b = mine[ k ];
		if ( ! a || ! b ) { rows.push( k + ' MISSING(' + ( a ? 'mine' : 'ref' ) + ')' ); continue; }
		const d = b.map( ( v, i ) => v - a[ i ] );
		if ( d.some( ( v ) => Math.abs( v ) > 1 ) ) rows.push( k + ' ref[' + a.join( ',' ) + '] d[' + d.join( ',' ) + ']' );
	}
	window.__diff = 'vw ' + mine.vw + ' doc ref ' + ref.doc + ' mine ' + mine.doc + '\n' + ( rows.join( '\n' ) || 'ALL WITHIN 1px' );
} )();
