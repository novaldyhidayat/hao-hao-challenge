/**
 * Dependency-free horizontal carousel enhancement.
 * - No JS: native scrollable row with scroll-snap.
 * - JS: transform-based paging with buttons, keyboard arrows, touch drag.
 * - No autoplay, no timers, no dependencies.
 */
( function () {
	'use strict';

	function onReady( fn ) {
		if ( document.readyState !== 'loading' ) { fn(); }
		else { document.addEventListener( 'DOMContentLoaded', fn ); }
	}

	function initCarousel( root ) {
		var track = root.querySelector( '[data-nvd-track]' );
		if ( ! track ) { return; }

		var offset = 0;
		var maxOffset = 0;
		var startX = 0;
		var startOffset = 0;
		var dragging = false;
		var reduceMotion = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		var prevBtn = root.querySelector( '[data-nvd-prev]' );
		var nextBtn = root.querySelector( '[data-nvd-next]' );
		var section = root.closest( '.nvd-section' );
		if ( ! prevBtn || ! nextBtn ) {
			if ( section ) {
				prevBtn = prevBtn || section.querySelector( '[data-nvd-prev]' );
				nextBtn = nextBtn || section.querySelector( '[data-nvd-next]' );
			}
		}

		function slideWidth() {
			var slide = track.querySelector( '.nvd-carousel__slide' );
			if ( ! slide ) { return track.clientWidth; }
			var style = window.getComputedStyle( track );
			var gap = parseFloat( style.columnGap || style.gap || '0' ) || 0;
			return slide.getBoundingClientRect().width + gap;
		}

		function viewportWidth() {
			return track.parentElement ? track.parentElement.clientWidth : track.clientWidth;
		}

		function apply() {
			track.style.transform = 'translate3d(' + ( -offset ) + 'px, 0, 0)';
			if ( prevBtn ) { prevBtn.disabled = offset <= 1; }
			if ( nextBtn ) { nextBtn.disabled = offset >= maxOffset - 1; }
		}

		function recalc() {
			maxOffset = Math.max( 0, track.scrollWidth - viewportWidth() );
			if ( offset > maxOffset ) { offset = maxOffset; }
			apply();
		}

		function step( dir ) {
			var amount = Math.max( slideWidth(), viewportWidth() * 0.8 );
			offset = Math.min( maxOffset, Math.max( 0, offset + dir * amount ) );
			apply();
		}

		if ( prevBtn ) { prevBtn.addEventListener( 'click', function () { step( -1 ); } ); }
		if ( nextBtn ) { nextBtn.addEventListener( 'click', function () { step( 1 ); } ); }

		// Keyboard support on the focusable track.
		track.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'ArrowRight' ) { event.preventDefault(); step( 1 ); }
			else if ( event.key === 'ArrowLeft' ) { event.preventDefault(); step( -1 ); }
			else if ( event.key === 'Home' ) { event.preventDefault(); offset = 0; apply(); }
			else if ( event.key === 'End' ) { event.preventDefault(); offset = maxOffset; apply(); }
		} );

		// Touch support in enhanced (transform) mode.
		track.addEventListener( 'touchstart', function ( event ) {
			if ( ! event.touches || event.touches.length !== 1 ) { return; }
			dragging = true;
			startX = event.touches[0].clientX;
			startOffset = offset;
			track.style.transition = 'none';
		}, { passive: true } );

		track.addEventListener( 'touchmove', function ( event ) {
			if ( ! dragging || ! event.touches || event.touches.length !== 1 ) { return; }
			var delta = startX - event.touches[0].clientX;
			offset = Math.min( maxOffset, Math.max( 0, startOffset + delta ) );
			track.style.transform = 'translate3d(' + ( -offset ) + 'px, 0, 0)';
			if ( event.cancelable ) { event.preventDefault(); }
		}, { passive: false } );

		function endDrag() {
			if ( ! dragging ) { return; }
			dragging = false;
			track.style.transition = reduceMotion ? 'none' : '';
			apply();
		}
		track.addEventListener( 'touchend', endDrag, { passive: true } );
		track.addEventListener( 'touchcancel', endDrag, { passive: true } );

		root.classList.add( 'nvd-carousel--enhanced' );
		if ( reduceMotion ) { track.style.transition = 'none'; }

		window.addEventListener( 'resize', recalc, { passive: true } );
		window.addEventListener( 'orientationchange', recalc, { passive: true } );
		recalc();
	}

	onReady( function () {
		document.querySelectorAll( '[data-nvd-carousel]' ).forEach( initCarousel );
	} );
}() );
