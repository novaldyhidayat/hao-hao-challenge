/**
 * Accessible mobile navigation toggle. No-JS fallback keeps menu in DOM.
 */
( function () {
	'use strict';

	function onReady( fn ) {
		if ( document.readyState !== 'loading' ) { fn(); }
		else { document.addEventListener( 'DOMContentLoaded', fn ); }
	}

	onReady( function () {
		var toggle = document.querySelector( '.nvd-nav-toggle' );
		var nav = document.getElementById( 'nvd-header-nav' );
		if ( ! toggle || ! nav ) { return; }

		function setOpen( open ) {
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			nav.classList.toggle( 'is-open', open );
			document.body.classList.toggle( 'nvd-nav-open', open );
		}

		toggle.addEventListener( 'click', function () {
			setOpen( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
		} );

		// Close on Escape.
		document.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' && toggle.getAttribute( 'aria-expanded' ) === 'true' ) {
				setOpen( false );
				toggle.focus();
			}
		} );

		// Close when a link is activated.
		nav.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( 'a' ) ) { setOpen( false ); }
		} );

		// Reset state when returning to desktop width.
		var mql = window.matchMedia( '(min-width: 768px)' );
		function onChange() { if ( mql.matches ) { setOpen( false ); } }
		if ( mql.addEventListener ) { mql.addEventListener( 'change', onChange ); }
		else if ( mql.addListener ) { mql.addListener( onChange ); }
	} );
}() );
