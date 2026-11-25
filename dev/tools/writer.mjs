// Dev-only helper (never shipped). Serves block-markup sources to the block editor
// and writes the editor-normalised output into the theme. Run: node dev/tools/writer.mjs
// Why: Gutenberg is the only reliable serializer of core/WooCommerce block markup.
import http from 'node:http';
import fs from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const root = path.resolve( path.dirname( fileURLToPath( import.meta.url ) ), '..', '..' );
const src = path.join( root, 'dev', 'src' );
const theme = path.join( root, 'theme', 'uyai' );

const walk = ( d ) =>
	fs.readdirSync( d, { withFileTypes: true } ).flatMap( ( e ) => ( e.isDirectory() ? walk( path.join( d, e.name ) ) : [ path.join( d, e.name ) ] ) );

const phpStr = ( s ) => s.replace( /\\/g, '\\\\' ).replace( /'/g, "\\'" );

function toPattern( raw, content ) {
	const m = raw.match( /^<!-- PATTERN (\{.*?\}) -->\s*/ );
	const meta = JSON.parse( m[ 1 ] );
	let body = content;
	// Translatable text nodes.
	body = body.replace( />([^<>]*[A-Za-z][^<>]*)</g, ( all, text ) => {
		const t = text.trim();
		if ( ! t || t.startsWith( '<?php' ) ) return all;
		const lead = text.match( /^\s*/ )[ 0 ];
		const trail = text.match( /\s*$/ )[ 0 ];
		return `>${ lead }<?php echo esc_html__( '${ phpStr( t ) }', 'uyai' ); ?>${ trail }<`;
	} );
	// Non-empty alt text.
	body = body.replace( /alt="([^"]+)"/g, ( all, a ) => `alt="<?php echo esc_attr__( '${ phpStr( a ) }', 'uyai' ); ?>"` );
	// Bundled demo images.
	body = body.replace( /uyai-asset:\/\/([\w.-]+)/g, ( all, f ) => `<?php echo esc_url( get_theme_file_uri( 'assets/images/${ f }' ) ); ?>` );
	const head = [
		'<?php',
		'/**',
		` * Title: ${ meta.title }`,
		` * Slug: ${ meta.slug }`,
		` * Categories: ${ ( meta.categories || [] ).join( ', ' ) }`,
		meta.keywords ? ` * Keywords: ${ meta.keywords.join( ', ' ) }` : null,
		meta.viewportWidth ? ` * Viewport Width: ${ meta.viewportWidth }` : null,
		' * Inserter: true',
		' *',
		' * @package uyai',
		' */',
		'',
		'?>',
	]
		.filter( Boolean )
		.join( '\n' );
	return `${ head }\n${ body.trim() }\n`;
}

const server = http.createServer( ( req, res ) => {
	res.setHeader( 'Access-Control-Allow-Origin', '*' );
	res.setHeader( 'Access-Control-Allow-Headers', 'content-type' );
	if ( req.method === 'OPTIONS' ) return res.end();
	if ( req.url === '/list' ) {
		const out = {};
		walk( src ).forEach( ( f ) => ( out[ path.relative( src, f ).replace( /\\/g, '/' ) ] = fs.readFileSync( f, 'utf8' ) ) );
		res.setHeader( 'content-type', 'application/json' );
		return res.end( JSON.stringify( out ) );
	}
	if ( req.url === '/axe' ) { res.setHeader( 'content-type', 'text/javascript' ); return res.end( fs.readFileSync( process.env.AXE_PATH ) ); }
	if ( req.url.startsWith( '/tool/' ) ) { res.setHeader( 'content-type', 'text/javascript' ); return res.end( fs.readFileSync( path.join( root, 'dev', 'tools', path.basename( req.url.slice( 6 ) ) ) ) ); }
	if ( req.url.startsWith( '/mb' ) ) {
		const k = new URL( req.url, 'http://x' ).searchParams.get( 'k' );
		if ( req.method === 'POST' ) {
			let b = '';
			req.on( 'data', ( c ) => ( b += c ) );
			return req.on( 'end', () => { globalThis.__mb = globalThis.__mb || {}; globalThis.__mb[ k ] = b; res.end( 'ok' ); } );
		}
		return res.end( ( globalThis.__mb || {} )[ k ] || 'null' );
	}
	if ( req.url === '/seed' ) { res.setHeader( 'content-type', 'text/javascript' ); return res.end( fs.readFileSync( path.join( root, 'dev', 'tools', 'seed.js' ) ) ); }
	if ( req.url === '/out' && req.method === 'POST' ) {
		let b = '';
		req.on( 'data', ( c ) => ( b += c ) );
		req.on( 'end', () => {
			const { file, content } = JSON.parse( b );
			const raw = file.startsWith( 'patterns/' ) ? fs.readFileSync( path.join( src, file ), 'utf8' ) : '';
			let dest;
			let text = content;
			if ( file.startsWith( 'patterns/' ) ) {
				dest = path.join( theme, 'patterns', file.slice( 9 ).replace( /\.html$/, '.php' ) );
				text = toPattern( raw, content );
			} else {
				dest = path.join( theme, file );
				text = content.replace( /\n*$/, '\n' );
			}
			fs.mkdirSync( path.dirname( dest ), { recursive: true } );
			fs.writeFileSync( dest, text );
			res.end( 'ok ' + path.relative( root, dest ) );
		} );
		return;
	}
	res.statusCode = 404;
	res.end();
} );
server.listen( 9500, '127.0.0.1', () => console.log( 'writer on 9500' ) );
