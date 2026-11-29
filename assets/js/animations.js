/**
 * Small progressive-enhancement layer.
 *
 * - Native anchors + CSS scroll-padding handle scrolling (no custom scroll
 *   engine, wheel interception, repeated scrollTo or forced timers).
 * - One header-offset-aware IntersectionObserver drives section navigation.
 * - One passive scroll listener only toggles the header's scrolled style.
 * - No reveal gating: content is always visible, with or without JS.
 */
( function () {
	'use strict';

	function ready( fn ) {
		if ( document.readyState !== 'loading' ) { fn(); }
		else { document.addEventListener( 'DOMContentLoaded', fn ); }
	}

	function initHeaderScrolled() {
		var header = document.querySelector( '.nvd-header' );
		if ( ! header ) { return; }

		var ticking = false;
		function update() {
			header.classList.toggle( 'nvd-header--scrolled', window.pageYOffset > 8 );
			ticking = false;
		}
		window.addEventListener( 'scroll', function () {
			if ( ! ticking ) { ticking = true; requestAnimationFrame( update ); }
		}, { passive: true } );
		update();
	}

	function initActiveNav() {
		var nav = document.getElementById( 'nvd-header-nav' );
		if ( ! nav ) { return; }

		var links = Array.prototype.slice.call( nav.querySelectorAll( 'a[href]' ) );
		if ( ! links.length ) { return; }

		var sections = Array.prototype.slice.call( document.querySelectorAll( '.nvd-homepage > .nvd-section[id]' ) );
		var contact = document.getElementById( 'contact' );
		var targets = sections.slice();
		if ( contact && targets.indexOf( contact ) === -1 ) { targets.push( contact ); }
		if ( ! targets.length ) { return; }

		function targetForLink( link ) {
			var href = link.getAttribute( 'href' ) || '';
			if ( href.charAt( 0 ) === '#' ) {
				var id = href.slice( 1 );
				var el = id ? document.getElementById( id ) : null;
				if ( ! el ) { return null; }
				if ( el === contact ) { return contact; }
				if ( sections.indexOf( el ) !== -1 ) { return el; }
				var section = el.closest( '.nvd-section' );
				return section && sections.indexOf( section ) !== -1 ? section : el;
			}
			var home = document.getElementById( 'home' ) || sections[ 0 ];
			if ( href === '/' || href === location.origin + '/' || href === location.href.split( '#' )[ 0 ] ) {
				return home;
			}
			return null;
		}

		var linksByTarget = [];
		links.forEach( function ( link ) {
			var target = targetForLink( link );
			if ( ! target ) { return; }
			linksByTarget.push( { target: target, link: link } );
		} );

		var activeTarget = null;
		var pendingTarget = null;

		function headerBottom() {
			var header = document.querySelector( '.nvd-header' );
			return header ? header.getBoundingClientRect().bottom : 0;
		}

		function setActive( target ) {
			if ( ! target || target === activeTarget ) { return; }
			activeTarget = target;
			links.forEach( function ( link ) { link.removeAttribute( 'aria-current' ); } );
			linksByTarget.forEach( function ( pair ) {
				if ( pair.target === target ) { pair.link.setAttribute( 'aria-current', 'location' ); }
			} );
		}

		function currentTarget( line ) {
			var matches = targets.filter( function ( target ) {
				var rect = target.getBoundingClientRect();
				return rect.top <= line && rect.bottom > line;
			} );
			if ( matches.length ) { return matches[ matches.length - 1 ]; }

			var de = document.documentElement;
			if ( window.pageYOffset + window.innerHeight >= de.scrollHeight - 2 ) {
				return sections[ sections.length - 1 ] || targets[ 0 ];
			}
			return targets[ 0 ];
		}

		function sync() {
			var offset = headerBottom();
			if ( pendingTarget ) {
				// Keep the clicked link active immediately; release the lock
				// once its target actually reaches the header line.
				var rect = pendingTarget.getBoundingClientRect();
				if ( rect.top <= offset + 28 && rect.bottom > offset - 4 ) {
					pendingTarget = null;
				}
				setActive( pendingTarget || currentTarget( offset ) );
				return;
			}
			setActive( currentTarget( offset + 2 ) );
		}

		var observer = null;
		function buildObserver() {
			if ( observer ) { observer.disconnect(); }
			var offset = Math.round( headerBottom() );
			var bottomGap = Math.max( 0, Math.round( window.innerHeight - offset - 1 ) );
			observer = new IntersectionObserver( function () { sync(); }, {
				root: null,
				rootMargin: '-' + offset + 'px 0px -' + bottomGap + 'px 0px',
				threshold: 0
			} );
			targets.forEach( function ( target ) { observer.observe( target ); } );
		}

		links.forEach( function ( link ) {
			link.addEventListener( 'click', function () {
				pendingTarget = targetForLink( link );
				if ( pendingTarget ) { setActive( pendingTarget ); }
			} );
		} );

		window.addEventListener( 'popstate', function () { pendingTarget = null; sync(); } );
		window.addEventListener( 'hashchange', function () { pendingTarget = null; sync(); } );
		window.addEventListener( 'load', function () { pendingTarget = null; buildObserver(); sync(); } );
		window.addEventListener( 'resize', function () { buildObserver(); sync(); }, { passive: true } );
		if ( 'onscrollend' in window ) {
			window.addEventListener( 'scrollend', function () { pendingTarget = null; sync(); } );
		}

		if ( 'IntersectionObserver' in window ) {
			buildObserver();
		} else {
			// Legacy fallback: still a single passive listener, still one active link.
			window.addEventListener( 'scroll', sync, { passive: true } );
		}
		sync();
	}

	ready( function () {
		initHeaderScrolled();
		initActiveNav();
	} );
}() );
