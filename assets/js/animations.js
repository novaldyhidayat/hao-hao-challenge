/**
 * Small progressive-enhancement layer.
 *
 * - Native anchors + CSS scroll-padding/scroll-margin handle scrolling (no
 *   custom scroll engine, wheel interception, repeated scrollTo or timers).
 * - One header-offset-aware IntersectionObserver drives section navigation.
 *   It observes only the seven top-level sections linked by the primary nav;
 *   inner targets such as #quote-form map back to #home.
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

		/* These are the only top-level sections the observer may watch. */
		var pageSections = Array.prototype.slice.call( document.querySelectorAll( '.nvd-homepage > .page-section[id]' ) );
		if ( ! pageSections.length ) { return; }

		function pageSectionFor( el ) {
			if ( ! el ) { return null; }
			if ( pageSections.indexOf( el ) !== -1 ) { return el; }
			var section = el.closest ? el.closest( '.page-section[id]' ) : null;
			return section && pageSections.indexOf( section ) !== -1 ? section : null;
		}

		function targetForLink( link ) {
			var href = link.getAttribute( 'href' ) || '';
			if ( href.charAt( 0 ) === '#' ) {
				var id = href.slice( 1 );
				return id ? pageSectionFor( document.getElementById( id ) ) : null;
			}
			var home = document.getElementById( 'home' );
			if ( href === '/' || href === location.origin + '/' || href === location.href.split( '#' )[ 0 ] ) {
				return pageSectionFor( home );
			}
			return null;
		}

		var targets = [];
		links.forEach( function ( link ) {
			var target = targetForLink( link );
			if ( target && targets.indexOf( target ) === -1 ) { targets.push( target ); }
		} );
		if ( ! targets.length ) { return; }

		/* Keep DOM order, not menu order, for boundary decisions. */
		targets.sort( function ( a, b ) {
			return a.compareDocumentPosition( b ) & Node.DOCUMENT_POSITION_FOLLOWING ? -1 : 1;
		} );
		targets.forEach( function ( target ) { target.setAttribute( 'data-nvd-observed', 'true' ); } );

		/* Exactly one active link for each observed section. */
		var linksByTarget = [];
		links.forEach( function ( link ) {
			var target = targetForLink( link );
			if ( ! target ) { return; }
			var already = linksByTarget.some( function ( pair ) { return pair.target === target; } );
			if ( ! already ) { linksByTarget.push( { target: target, link: link } ); }
		} );

		function targetFromHash() {
			var id = decodeURIComponent( location.hash.slice( 1 ) );
			return id ? pageSectionFor( document.getElementById( id ) ) : null;
		}

		var activeTarget = null;
		var pendingTarget = null;
		var pendingHash = null;
		var pendingReached = false;

		function headerBottom() {
			var header = document.querySelector( '.nvd-header' );
			return header ? header.getBoundingClientRect().bottom : 0;
		}

		function setActive( target ) {
			if ( ! target || target === activeTarget ) { return; }
			activeTarget = target;
			links.forEach( function ( link ) {
				link.classList.remove( 'is-active' );
				link.removeAttribute( 'aria-current' );
			} );
			linksByTarget.forEach( function ( pair ) {
				if ( pair.target === target ) {
					pair.link.classList.add( 'is-active' );
					pair.link.setAttribute( 'aria-current', 'location' );
				}
			} );
		}

		function currentTarget( line ) {
			var de = document.documentElement;
			if ( window.pageYOffset + window.innerHeight >= de.scrollHeight - 2 ) {
				return targets[ targets.length - 1 ];
			}
			var current = targets[ 0 ];
			targets.forEach( function ( target ) {
				if ( target.getBoundingClientRect().top <= line ) { current = target; }
			} );
			return current;
		}

		function anchorLimit( target ) {
			var rootStyle = window.getComputedStyle( document.documentElement );
			var targetStyle = target ? window.getComputedStyle( target ) : null;
			var pad = parseFloat( rootStyle.scrollPaddingTop ) || 0;
			var margin = targetStyle ? ( parseFloat( targetStyle.scrollMarginTop ) || 0 ) : 0;
			return headerBottom() + pad + margin + 4;
		}

		function sync() {
			var line = headerBottom() + 2;
			/* A browser history traversal can restore the hash and scroll
			   position without dispatching popstate/hashchange. Without this
			   guard the old click target would remain active. */
			if ( pendingTarget && pendingHash !== null && location.hash !== pendingHash ) {
				pendingTarget = null;
				pendingHash = null;
				pendingReached = false;
			}
			var hashTarget = targetFromHash();
			if ( hashTarget && ! pendingTarget ) {
				var hashRect = hashTarget.getBoundingClientRect();
				if ( hashRect.top <= anchorLimit( hashTarget ) + 2 && hashRect.bottom > headerBottom() - 4 ) {
					setActive( hashTarget );
					return;
				}
			}
			if ( pendingTarget ) {
				var rect = pendingTarget.getBoundingClientRect();
				if ( rect.top <= anchorLimit( pendingTarget ) && rect.bottom > headerBottom() - 4 ) {
					pendingReached = true;
					setActive( pendingTarget );
					return;
				}
				if ( ! pendingReached ) {
					/* Native smooth scrolling is still travelling; the clicked
					   destination stays active until it reaches its anchor. */
					setActive( pendingTarget );
					return;
				}
				pendingTarget = null;
				pendingHash = null;
				pendingReached = false;
			}
			setActive( currentTarget( line ) );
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

		function startPending( target, hash ) {
			pendingTarget = target;
			pendingHash = hash === undefined ? ( target ? '#' + target.id : '' ) : hash;
			pendingReached = false;
			if ( pendingTarget ) { setActive( pendingTarget ); }
		}

		function clearUnreachedPending() {
			if ( pendingTarget && ! pendingReached ) {
				pendingTarget = null;
				pendingHash = null;
				pendingReached = false;
			}
		}

		links.forEach( function ( link ) {
			link.addEventListener( 'click', function () {
				var href = link.getAttribute( 'href' ) || '';
				startPending( targetForLink( link ), href.charAt( 0 ) === '#' ? href : '' );
			} );
		} );

		/* Passive signals only: a user-initiated scroll cancels an in-flight
		   fragment animation, but nothing is prevented or intercepted. */
		window.addEventListener( 'wheel', clearUnreachedPending, { passive: true } );
		window.addEventListener( 'touchstart', clearUnreachedPending, { passive: true } );
		window.addEventListener( 'keydown', function ( event ) {
			if ( /^(ArrowDown|ArrowUp|PageDown|PageUp|Home|End| )$/.test( event.key ) ) {
				clearUnreachedPending();
			}
		}, { passive: true } );

		window.addEventListener( 'popstate', function () { startPending( targetFromHash(), location.hash ); sync(); } );
		window.addEventListener( 'hashchange', function () { startPending( targetFromHash(), location.hash ); sync(); } );
		window.addEventListener( 'load', function () { startPending( targetFromHash(), location.hash ); buildObserver(); sync(); } );
		window.addEventListener( 'resize', function () { buildObserver(); sync(); }, { passive: true } );
		if ( 'onscrollend' in window ) {
			window.addEventListener( 'scrollend', function () { sync(); } );
		}

		startPending( targetFromHash(), location.hash );
		if ( 'IntersectionObserver' in window ) {
			buildObserver();
		} else {
			/* Legacy fallback: still a single passive listener, still one active link. */
			window.addEventListener( 'scroll', sync, { passive: true } );
		}
		sync();
	}

	ready( function () {
		initHeaderScrolled();
		initActiveNav();
	} );
}() );
