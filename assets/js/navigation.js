/**
 * Accessible mobile navigation.
 *
 * Native links keep working without JS. With JS the panel opens/closes,
 * locks background scroll, traps Tab sensibly, closes on Escape or link
 * selection, and never masks the anchor target with the sticky header.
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

		var desktop = window.matchMedia( '(min-width: 1121px)' );

		function focusableItems() {
			var items = [ toggle ];
			Array.prototype.forEach.call( nav.querySelectorAll( 'a[href], button:not([disabled])' ), function ( el ) {
				if ( el.offsetParent !== null || el === document.activeElement ) { items.push( el ); }
			} );
			return items;
		}

		function setOpen( open, options ) {
			options = options || {};
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			nav.classList.toggle( 'is-open', open );
			document.documentElement.classList.toggle( 'nvd-nav-open', open );
			document.body.classList.toggle( 'nvd-nav-open', open );

			if ( open && options.focus ) {
				var firstLink = nav.querySelector( 'a[href]' );
				if ( firstLink ) { firstLink.focus(); }
			}
			if ( ! open && options.restoreFocus ) {
				toggle.focus();
			}
		}

		toggle.addEventListener( 'click', function () {
			var opening = toggle.getAttribute( 'aria-expanded' ) !== 'true';
			setOpen( opening, { focus: opening, restoreFocus: ! opening } );
		} );

		document.addEventListener( 'keydown', function ( event ) {
			var open = toggle.getAttribute( 'aria-expanded' ) === 'true';

			if ( event.key === 'Escape' && open ) {
				event.preventDefault();
				setOpen( false, { restoreFocus: true } );
				return;
			}

			if ( event.key !== 'Tab' || ! open ) { return; }
			var items = focusableItems();
			if ( ! items.length ) { return; }
			var first = items[ 0 ];
			var last = items[ items.length - 1 ];
			if ( event.shiftKey && document.activeElement === first ) {
				event.preventDefault();
				last.focus();
			} else if ( ! event.shiftKey && document.activeElement === last ) {
				event.preventDefault();
				first.focus();
			}
		} );

		nav.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( 'a' ) ) {
				// Do not steal focus from the native anchor target.
				setOpen( false );
			}
		} );

		document.addEventListener( 'pointerdown', function ( event ) {
			if ( toggle.getAttribute( 'aria-expanded' ) !== 'true' ) { return; }
			if ( ! event.target.closest( '.nvd-header' ) ) { setOpen( false ); }
		} );

		function onChange() {
			if ( desktop.matches ) { setOpen( false ); }
		}
		if ( desktop.addEventListener ) { desktop.addEventListener( 'change', onChange ); }
		else if ( desktop.addListener ) { desktop.addListener( onChange ); }
		onChange();
	} );
}() );
