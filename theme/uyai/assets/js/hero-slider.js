/**
 * UYAI hero slider: progressive enhancement for a Group of Cover blocks.
 * No dependencies. Respects prefers-reduced-motion; autoplay pauses on hover/focus
 * and can be paused by the user (WCAG 2.2.2).
 */
( function () {
	'use strict';

	var i18n = ( window.uyaiHeroSlider && window.uyaiHeroSlider.i18n ) || {};
	var INTERVAL = 6500;
	var reduce = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	function pad( n ) {
		return '0' + n;
	}

	function el( tag, cls, attrs ) {
		var node = document.createElement( tag );
		if ( cls ) {
			node.className = cls;
		}
		Object.keys( attrs || {} ).forEach( function ( k ) {
			node.setAttribute( k, attrs[ k ] );
		} );
		return node;
	}

	function init( root ) {
		var slides = Array.prototype.slice.call( root.children ).filter( function ( c ) {
			return c.classList.contains( 'wp-block-cover' );
		} );
		if ( slides.length < 2 ) {
			return;
		}

		var index = 0;
		var timer = null;
		var userPaused = !! reduce;
		var hovering = false;

		root.setAttribute( 'role', 'region' );
		root.setAttribute( 'aria-roledescription', 'carousel' );
		if ( ! root.getAttribute( 'aria-label' ) ) {
			root.setAttribute( 'aria-label', i18n.region || 'Featured' );
		}
		slides.forEach( function ( s, i ) {
			s.setAttribute( 'role', 'group' );
			s.setAttribute( 'aria-roledescription', 'slide' );
			s.setAttribute( 'aria-label', ( i + 1 ) + ' / ' + slides.length );
		} );

		var controls = el( 'div', 'uyai-hero__controls' );
		var prev = el( 'button', 'uyai-hero__btn', { type: 'button', 'aria-label': i18n.previous || 'Previous slide' } );
		prev.textContent = '←';
		var counter = el( 'span', 'uyai-hero__counter', { 'aria-hidden': 'true' } );
		var next = el( 'button', 'uyai-hero__btn', { type: 'button', 'aria-label': i18n.next || 'Next slide' } );
		next.textContent = '→';
		var toggle = el( 'button', 'uyai-hero__btn', { type: 'button' } );
		controls.appendChild( prev );
		controls.appendChild( counter );
		controls.appendChild( next );
		controls.appendChild( toggle );

		var bars = el( 'div', 'uyai-hero__bars' );
		var barBtns = slides.map( function ( s, i ) {
			var b = el( 'button', 'uyai-hero__bar', {
				type: 'button',
				'aria-label': ( i18n.goTo || 'Go to slide %d' ).replace( '%d', i + 1 ),
			} );
			b.addEventListener( 'click', function () {
				show( i, true );
			} );
			bars.appendChild( b );
			return b;
		} );

		var live = el( 'div', 'screen-reader-text', { 'aria-live': 'off', 'aria-atomic': 'true' } );
		root.appendChild( controls );
		root.appendChild( bars );
		root.appendChild( live );

		function renderToggle() {
			var playing = ! userPaused;
			toggle.textContent = playing ? '❚❚' : '▶';
			toggle.style.fontSize = '11px';
			toggle.setAttribute( 'aria-label', playing ? i18n.pause || 'Pause slideshow' : i18n.play || 'Play slideshow' );
		}

		function show( n, manual ) {
			index = ( n + slides.length ) % slides.length;
			slides.forEach( function ( s, i ) {
				var active = i === index;
				s.classList.toggle( 'is-active', active );
				if ( active ) {
					s.removeAttribute( 'inert' );
					s.removeAttribute( 'aria-hidden' );
				} else {
					s.setAttribute( 'inert', '' );
					s.setAttribute( 'aria-hidden', 'true' );
				}
				if ( barBtns[ i ] ) {
					barBtns[ i ].setAttribute( 'aria-current', active ? 'true' : 'false' );
				}
			} );
			counter.textContent = pad( index + 1 ) + ' / ' + pad( slides.length );
			if ( manual ) {
				live.setAttribute( 'aria-live', 'polite' );
				schedule();
			}
		}

		function stop() {
			window.clearInterval( timer );
			timer = null;
		}

		function schedule() {
			stop();
			if ( ! userPaused && ! hovering && ! document.hidden ) {
				timer = window.setInterval( function () {
					show( index + 1, false );
				}, INTERVAL );
			}
		}

		prev.addEventListener( 'click', function () {
			show( index - 1, true );
		} );
		next.addEventListener( 'click', function () {
			show( index + 1, true );
		} );
		toggle.addEventListener( 'click', function () {
			userPaused = ! userPaused;
			live.setAttribute( 'aria-live', userPaused ? 'polite' : 'off' );
			renderToggle();
			schedule();
		} );
		root.addEventListener( 'mouseenter', function () {
			hovering = true;
			stop();
		} );
		root.addEventListener( 'mouseleave', function () {
			hovering = false;
			schedule();
		} );
		root.addEventListener( 'focusin', function () {
			hovering = true;
			stop();
		} );
		root.addEventListener( 'focusout', function () {
			hovering = false;
			schedule();
		} );
		document.addEventListener( 'visibilitychange', schedule );

		root.classList.add( 'is-ready' );
		renderToggle();
		show( 0, false );
		schedule();
	}

	function run() {
		Array.prototype.forEach.call( document.querySelectorAll( '.is-style-uyai-hero-slider' ), init );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', run );
	} else {
		run();
	}
} )();
