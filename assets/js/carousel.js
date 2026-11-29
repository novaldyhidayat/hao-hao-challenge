/**
 * Dependency-free horizontal carousel enhancement.
 * Without JS the track remains a scrollable row (CSS overflow).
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

		var visible = parseInt( root.getAttribute( 'data-visible' ), 10 ) || 5;
		var offset = 0;
		var maxOffset = 0;
		var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

		function slideWidth() {
			var slide = track.querySelector( '.nvd-carousel__slide' );
			if ( ! slide ) { return track.clientWidth / visible; }
			var style = window.getComputedStyle( track );
			var gap = parseFloat( style.columnGap || style.gap || '0' ) || 0;
			return slide.getBoundingClientRect().width + gap;
		}

		function recalc() {
			var viewport = track.parentElement ? track.parentElement.clientWidth : track.clientWidth;
			var total = track.scrollWidth;
			maxOffset = Math.max( 0, total - viewport );
			if ( offset > maxOffset ) { offset = maxOffset; }
			apply();
		}

		function apply() {
			track.style.transform = 'translateX(' + ( -offset ) + 'px)';
			var prev = root.querySelector( '[data-nvd-prev]' );
			var next = root.querySelector( '[data-nvd-next]' );
			if ( prev ) { prev.disabled = offset <= 0; }
			if ( next ) { next.disabled = offset >= maxOffset - 1; }
		}

		function step( dir ) {
			var w = slideWidth();
			var viewport = track.parentElement ? track.parentElement.clientWidth : track.clientWidth;
			var amount = Math.max( w, viewport );
			offset = Math.min( maxOffset, Math.max( 0, offset + dir * amount ) );
			apply();
		}

		var prevBtn = root.querySelector( '[data-nvd-prev]' );
		var nextBtn = root.querySelector( '[data-nvd-next]' );
		// Buttons may live just outside the carousel root (in section bar).
		if ( ! prevBtn || ! nextBtn ) {
			var section = root.closest( '.nvd-section' );
			if ( section ) {
				prevBtn = prevBtn || section.querySelector( '[data-nvd-prev]' );
				nextBtn = nextBtn || section.querySelector( '[data-nvd-next]' );
			}
		}

		if ( prevBtn ) { prevBtn.addEventListener( 'click', function () { step( -1 ); } ); }
		if ( nextBtn ) { nextBtn.addEventListener( 'click', function () { step( 1 ); } ); }

		// Mark carousel as enhanced so CSS switches from scroll to transform mode.
		root.classList.add( 'nvd-carousel--enhanced' );
		if ( reduceMotion ) { track.style.transition = 'none'; }

		window.addEventListener( 'resize', recalc, { passive: true } );
		recalc();
	}

	onReady( function () {
		var carousels = document.querySelectorAll( '[data-nvd-carousel]' );
		carousels.forEach( initCarousel );
	} );
}() );
