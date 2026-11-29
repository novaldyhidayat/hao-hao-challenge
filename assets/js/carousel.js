/**
 * Dependency-free portfolio gallery enhancement.
 *
 * Native horizontal scrolling + CSS scroll snap are the interaction in all
 * modes. JS only lets the buttons and keyboard drive that same scroller.
 * Touch is never intercepted; no transform paging, no drag hijack, no timers.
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

		var prevBtn = root.querySelector( '[data-nvd-prev]' );
		var nextBtn = root.querySelector( '[data-nvd-next]' );
		var section = root.closest( '.nvd-section' );
		if ( ! prevBtn || ! nextBtn ) {
			if ( section ) {
				prevBtn = prevBtn || section.querySelector( '[data-nvd-prev]' );
				nextBtn = nextBtn || section.querySelector( '[data-nvd-next]' );
			}
		}

		function maxScroll() {
			return Math.max( 0, track.scrollWidth - track.clientWidth );
		}

		function slideStep() {
			var slide = track.querySelector( '.nvd-carousel__slide' );
			if ( ! slide ) { return track.clientWidth; }
			var style = window.getComputedStyle( track );
			var gap = parseFloat( style.columnGap || style.gap || '0' ) || 0;
			return slide.getBoundingClientRect().width + gap;
		}

		function updateButtons() {
			var left = track.scrollLeft;
			var max = maxScroll();
			if ( prevBtn ) { prevBtn.disabled = left <= 1; }
			if ( nextBtn ) { nextBtn.disabled = left >= max - 1; }
		}

		function scrollToLeft( left ) {
			var clamped = Math.min( maxScroll(), Math.max( 0, left ) );
			// 'auto' is deliberate: the browser still applies native scroll
			// snap, and button/keyboard movement is deterministic everywhere.
			if ( typeof track.scrollTo === 'function' ) {
				track.scrollTo( { left: clamped, behavior: 'auto' } );
			} else {
				track.scrollLeft = clamped;
			}
			updateButtons();
		}

		function step( direction ) {
			scrollToLeft( track.scrollLeft + direction * slideStep() );
		}

		if ( prevBtn ) { prevBtn.addEventListener( 'click', function () { step( -1 ); } ); }
		if ( nextBtn ) { nextBtn.addEventListener( 'click', function () { step( 1 ); } ); }

		track.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'ArrowRight' ) { event.preventDefault(); step( 1 ); }
			else if ( event.key === 'ArrowLeft' ) { event.preventDefault(); step( -1 ); }
			else if ( event.key === 'Home' ) { event.preventDefault(); scrollToLeft( 0 ); }
			else if ( event.key === 'End' ) { event.preventDefault(); scrollToLeft( maxScroll() ); }
		} );

		track.addEventListener( 'scroll', updateButtons, { passive: true } );
		window.addEventListener( 'resize', updateButtons, { passive: true } );
		window.addEventListener( 'orientationchange', updateButtons, { passive: true } );

		root.classList.add( 'nvd-carousel--enhanced' );
		updateButtons();
	}

	onReady( function () {
		document.querySelectorAll( '[data-nvd-carousel]' ).forEach( initCarousel );
	} );
}() );
