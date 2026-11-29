/**
 * Progressive-enhancement form validation. Server remains authoritative.
 */
( function () {
	'use strict';

	function onReady( fn ) {
		if ( document.readyState !== 'loading' ) { fn(); }
		else { document.addEventListener( 'DOMContentLoaded', fn ); }
	}

	onReady( function () {
		var form = document.getElementById( 'nvd-quote-form' );
		if ( ! form ) { return; }

		form.setAttribute( 'data-enhanced', 'true' );

		form.addEventListener( 'submit', function ( event ) {
			var valid = true;

			// Clear previous states.
			form.querySelectorAll( '[aria-invalid="true"]' ).forEach( function ( el ) {
				el.removeAttribute( 'aria-invalid' );
			} );

			var required = form.querySelectorAll( '[required]' );
			required.forEach( function ( field ) {
				var value = ( field.value || '' ).trim();
				if ( value === '' ) {
					field.setAttribute( 'aria-invalid', 'true' );
					valid = false;
				}
			} );

			var email = form.querySelector( 'input[type="email"]' );
			if ( email && email.value.trim() !== '' ) {
				// Simple client check; server re-validates with is_email().
				var re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
				if ( ! re.test( email.value.trim() ) ) {
					email.setAttribute( 'aria-invalid', 'true' );
					valid = false;
				}
			}

			if ( ! valid ) {
				event.preventDefault();
				var firstInvalid = form.querySelector( '[aria-invalid="true"]' );
				if ( firstInvalid ) { firstInvalid.focus(); }
				return;
			}

			// Prevent double submission.
			var submit = form.querySelector( '[type="submit"]' );
			if ( submit ) { submit.disabled = true; }
		} );
	} );
}() );
