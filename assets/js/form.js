/**
 * Progressive-enhancement form validation. Server remains authoritative.
 * All feedback is written into a reserved status region (no layout shift).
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

		var statusWrap = form.querySelector( '.nvd-form__status' );
		var submit = form.querySelector( '[type="submit"]' );
		var labelEl = submit ? ( submit.querySelector( '.nvd-button__label' ) || submit ) : null;
		var label = labelEl ? labelEl.textContent : '';

		form.setAttribute( 'data-enhanced', 'true' );

		function setStatus( text, kind ) {
			if ( ! statusWrap ) { return; }
			statusWrap.textContent = '';
			if ( ! text ) { return; }
			var notice = document.createElement( 'span' );
			notice.className = 'nvd-form__notice nvd-form__notice--' + ( kind || 'error' );
			notice.textContent = text;
			statusWrap.appendChild( notice );
		}

		form.addEventListener( 'submit', function ( event ) {
			var valid = true;
			var firstInvalid = null;

			form.querySelectorAll( '[aria-invalid="true"]' ).forEach( function ( el ) {
				el.removeAttribute( 'aria-invalid' );
			} );

			form.querySelectorAll( '[required]' ).forEach( function ( field ) {
				if ( ( field.value || '' ).trim() === '' ) {
					field.setAttribute( 'aria-invalid', 'true' );
					if ( ! firstInvalid ) { firstInvalid = field; }
					valid = false;
				}
			} );

			var email = form.querySelector( 'input[type="email"]' );
			if ( email && email.value.trim() !== '' ) {
				var re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
				if ( ! re.test( email.value.trim() ) ) {
					email.setAttribute( 'aria-invalid', 'true' );
					if ( ! firstInvalid ) { firstInvalid = email; }
					valid = false;
				}
			}

			var phone = form.querySelector( 'input[type="tel"]' );
			if ( phone && phone.value.trim() !== '' ) {
				var digits = phone.value.replace( /[^0-9]/g, '' );
				if ( ! /^[0-9+()\s.-]+$/.test( phone.value.trim() ) || digits.length < 7 || digits.length > 20 ) {
					phone.setAttribute( 'aria-invalid', 'true' );
					if ( ! firstInvalid ) { firstInvalid = phone; }
					valid = false;
				}
			}

			if ( ! valid ) {
				event.preventDefault();
				setStatus( 'Please check the highlighted fields and try again.', 'error' );
				if ( firstInvalid ) { firstInvalid.focus(); }
				return;
			}

			// Prevent double submission and provide loading feedback.
			if ( submit ) {
				submit.disabled = true;
			}
			if ( labelEl ) {
				labelEl.textContent = 'Sending…';
			}
			setStatus( 'Sending your request…', 'pending' );
		} );

		// Clear an invalid state as soon as the visitor corrects the field.
		form.addEventListener( 'input', function ( event ) {
			var field = event.target;
			if ( field && field.hasAttribute( 'aria-invalid' ) && ( field.value || '' ).trim() !== '' ) {
				field.removeAttribute( 'aria-invalid' );
			}
		} );

		// Restore the button label if the browser aborts the navigation.
		window.addEventListener( 'pageshow', function () {
			if ( submit ) {
				submit.disabled = false;
			}
			if ( labelEl ) {
				labelEl.textContent = label;
			}
			setStatus( '', '' );
		} );
	} );
}() );
