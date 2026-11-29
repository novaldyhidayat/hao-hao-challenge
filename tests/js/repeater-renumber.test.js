/**
 * Node test for the PURE renumbering helper in meta-boxes.js.
 * No DOM/browser required. Run: node tests/js/repeater-renumber.test.js
 * Exit 0 = pass. NOT a browser test of full DOM renumbering.
 */
'use strict';

const fs = require( 'fs' );
const path = require( 'path' );

// Load meta-boxes.js with minimal window/document stubs.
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
if ( ! api || typeof api.replaceIndexSegment !== 'function' ) {
	console.error( 'FAIL  replaceIndexSegment not exposed' );
	process.exit( 1 );
}
const { replaceIndexSegment, escapeRegExp } = api;

let pass = 0, fail = 0;
function test( name, cond ) { if ( cond ) { pass++; console.log( 'PASS  ' + name ); } else { fail++; console.log( 'FAIL  ' + name ); } }

// escapeRegExp
test( 'escapeRegExp escapes brackets', escapeRegExp( 'a[b]' ) === 'a\\[b\\]' );

const base = 'nvd_meta[nvd_pricing][packages]';
test( 'rewrites index segment', replaceIndexSegment( base + '[3][name]', base, 0 ) === base + '[0][name]' );
test( 'preserves field after segment', replaceIndexSegment( base + '[3][name]', base, 2 ) === base + '[2][name]' );
test( 'preserves nested segment', replaceIndexSegment( base + '[3][features][1][text]', base, 0 ) === base + '[0][features][1][text]' );

// Nested base.
const nested = base + '[0][features]';
test( 'nested renumber only nested level', replaceIndexSegment( nested + '[2][text]', nested, 1 ) === nested + '[1][text]' );
// Parent renumber rewrites parent segment but preserves nested.
test( 'parent renumber preserves nested', replaceIndexSegment( base + '[2][features][1][text]', base, 0 ) === base + '[0][features][1][text]' );

// Does not touch unrelated names.
test( 'unrelated name unchanged', replaceIndexSegment( 'nvd_meta[nvd_hero][x]', base, 0 ) === 'nvd_meta[nvd_hero][x]' );

console.log( `\nPassed: ${ pass }  Failed: ${ fail }` );
process.exit( fail > 0 ? 1 : 0 );
