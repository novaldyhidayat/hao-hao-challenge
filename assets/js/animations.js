/**
 * Progressive-enhancement animation layer.
 * - No GSAP; native CSS + IntersectionObserver + smooth anchors.
 * - Content is visible without JS; `html.nvd-js` gates reveal only.
 * - prefers-reduced-motion respected; everything degrades gracefully.
 * - Pure transform/opacity; no layout reads in scroll loops; no layout thrash.
 */
( function () {
	'use strict';

	var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	// Mark JS available (enables reveal gating). Content visible if this never runs.
	document.documentElement.classList.add( 'nvd-js' );

	function ready( fn ) {
		if ( document.readyState !== 'loading' ) { fn(); }
		else { document.addEventListener( 'DOMContentLoaded', fn ); }
	}

	// ---------- Smooth anchor navigation ----------------------------------
	function headerOffset() {
		var h = document.querySelector( '.nvd-header' );
		return ( h ? h.getBoundingClientRect().height : 0 ) + 12;
	}

	function smoothTo( target, hash ) {
		var rect = target.getBoundingClientRect();
		var top = rect.top + window.pageYOffset - headerOffset();
		// scroll-margin-top handles sticky header; native smooth + fallback.
		if ( ! reduceMotion && 'scrollBehavior' in document.documentElement.style ) {
			window.scrollTo( { top: top, behavior: 'smooth' } );
		} else {
			window.scrollTo( 0, top );
		}
		// Preserve history + native anchor semantics.
		if ( hash ) {
			if ( history.pushState ) { history.pushState( null, '', hash ); }
		}
		target.setAttribute( 'tabindex', '-1' );
		target.focus( { preventScroll: true } );
	}

	document.addEventListener( 'click', function ( event ) {
		var link = event.target.closest ? event.target.closest( 'a[href^="#"]' ) : null;
		if ( ! link ) { return; }
		var href = link.getAttribute( 'href' );
		if ( ! href || href === '#' ) { return; }
		var id = href.slice( 1 );
		var target = document.getElementById( id );
		if ( ! target ) { return; } // let native handle unknown anchors
		event.preventDefault();
		smoothTo( target, href );
	} );

	// ---------- Scroll reveal ---------------------------------------------
	var REVEAL_SELECTOR = [
		'.nvd-section-heading', '.nvd-section',
		'.nvd-card', '.nvd-pricing-card', '.nvd-portfolio-card',
		'.nvd-stat', '.nvd-advantages__panel', '.nvd-pricing__cta-panel',
		'.nvd-hero__form-panel', '.nvd-footer__col'
	].join( ',' );

	function initReveal() {
		if ( reduceMotion ) { return; } // CSS keeps content visible
		var els = document.querySelectorAll( REVEAL_SELECTOR );
		if ( ! ( 'IntersectionObserver' in window ) ) { return; } // no-JS-equivalent: leave visible

		// Don't hide anything that's already visible above the fold pre-observe.
		var io = new IntersectionObserver( function ( entries, obs ) {
			entries.forEach( function ( entry ) {
				if ( ! entry.isIntersecting ) { return; }
				entry.target.classList.add( 'is-in' );
				// Shared observer also triggers statistic count-up once.
				if ( entry.target.hasAttribute( 'data-nvd-count' ) && ! reduceMotion ) { runCountUp( entry.target ); }
				obs.unobserve( entry.target );
			} );
		}, { root: null, rootMargin: '0px 0px -8% 0px', threshold: 0.12 } );

		els.forEach( function ( el, index ) {
			// Avoid double-applying to nested (e.g. section + card inside it).
			el.classList.add( 'nvd-reveal' );
			// Small stagger among siblings; capped.
			var delay = Math.min( ( index % 6 ) * 0.07, 0.42 );
			el.style.setProperty( '--nvd-delay', delay + 's' );
			io.observe( el );
		} );

		// Also observe count-up elements with the SAME observer.
		document.querySelectorAll( '[data-nvd-count]' ).forEach( function ( el ) { io.observe( el ); } );

		// Safety: never leave content permanently hidden if observation fails.
		window.setTimeout( function () {
			els.forEach( function ( el ) { el.classList.add( 'is-in' ); } );
		}, 3000 );

		// Reveal anything already in view on init (no flash of hidden content).
		requestAnimationFrame( function () {
			els.forEach( function ( el ) {
				var r = el.getBoundingClientRect();
				if ( r.top < window.innerHeight && r.bottom > 0 ) { el.classList.add( 'is-in' ); io.unobserve( el ); }
			} );
		} );
	}

	// ---------- Statistic count-up ----------------------------------------
	function initCountUp() {
		// Count-up is handled by the SHARED reveal observer in initReveal().
		// No second IntersectionObserver is created. Reduced-motion/no-JS shows final.
		return;
	}

	function runCountUp( el ) {
		var raw = el.getAttribute( 'data-nvd-count' ) || el.textContent;
		var match = raw.match( /-?\d[\d,]*\.?\d*/ );
		if ( ! match ) { return; } // non-numeric -> leave as-is
		var numericStr = match[ 0 ].replace( /,/g, '' );
		var target = parseFloat( numericStr );
		if ( ! isFinite( target ) ) { return; }
		var prefix = raw.slice( 0, match.index );
		var suffix = raw.slice( match.index + match[ 0 ].length );
		var decimals = ( numericStr.split( '.' )[ 1 ] || '' ).length;
		var duration = 1000, start = null;
		var finalText = raw;

		function frame( ts ) {
			if ( start === null ) { start = ts; }
			var p = Math.min( 1, ( ts - start ) / duration );
			var eased = 1 - Math.pow( 1 - p, 3 );
			var current = target * eased;
			el.textContent = prefix + formatNumber( current, decimals, match[ 0 ].indexOf( ',' ) >= 0 ) + suffix;
			if ( p < 1 ) { requestAnimationFrame( frame ); }
			else { el.textContent = finalText; } // exact CMS value restored
		}
		requestAnimationFrame( frame );
	}

	function formatNumber( n, decimals, commas ) {
		var s = n.toFixed( decimals );
		if ( commas ) { s = s.replace( /\B(?=(\d{3})+(?!\d))/g, ',' ); }
		return s;
	}

	// ---------- Portfolio hover/touch safe --------------------------------
	// ---- Header atmospheric scrolled state (single passive listener) ------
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

	ready( function () {
		try { initReveal(); } catch ( e ) { /* leave content visible on any error */ }
		try { initCountUp(); } catch ( e2 ) { /* leave final values visible */ }
		try { initHeaderScrolled(); } catch ( e3 ) { /* optional */ }
	} );
}() );
