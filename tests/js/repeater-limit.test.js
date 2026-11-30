/**
 * Node test for the pure repeater limit helper in meta-boxes.js.
 * Run: node tests/js/repeater-limit.test.js
 */
'use strict';

const fs = require( 'fs' );
const path = require( 'path' );

const src = fs.readFileSync( path.join( __dirname, '../../assets/js/meta-boxes.js' ), 'utf8' );
global.window = {};
global.document = {
	readyState: 'complete',
	addEventListener() {},
	querySelectorAll() { return []; },
};
// eslint-disable-next-line no-eval
eval( src );

const api = global.window.nvdRepeaterRenumber;
if ( ! api || typeof api.canAddRow !== 'function' ) {
	console.error( 'FAIL  canAddRow not exposed' );
	process.exit( 1 );
}

const { canAddRow } = api;
let pass = 0, fail = 0;
function test( name, cond ) {
	if ( cond ) { pass++; console.log( 'PASS  ' + name ); }
	else { fail++; console.log( 'FAIL  ' + name ); }
}

test( 'no limit allows another row', canAddRow( 9, 0 ) === true );
test( 'below limit allows another row', canAddRow( 3, 4 ) === true );
test( 'at limit blocks another row', canAddRow( 4, 4 ) === false );
test( 'above limit blocks another row', canAddRow( 5, 4 ) === false );
test( 'string limit parsed', canAddRow( 4, '4' ) === false );
test( 'invalid limit treated as unlimited', canAddRow( 9, 'none' ) === true );

console.log( `\nPassed: ${ pass }  Failed: ${ fail }` );
process.exit( fail > 0 ? 1 : 0 );
