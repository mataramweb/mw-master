/**
 * MW Master - Portfolio archive Motion entrance and hover animation.
 */
( function () {
	'use strict';

	var motion = window.Motion;

	if ( ! motion || typeof motion.animate !== 'function' || typeof motion.inView !== 'function' ) {
		return;
	}

	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		return;
	}

	var root = document.querySelector( '[data-mwm-works]' );

	if ( ! root ) {
		return;
	}

	var EASE = [ 0.22, 1, 0.36, 1 ];
	var canHover = window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches;
	var cards = Array.prototype.slice.call( root.querySelectorAll( '.mwm-work' ) );

	if ( ! cards.length ) {
		return;
	}

	root.classList.add( 'mwm-works-motion' );

	function reveal( card, delay ) {
		if ( '1' === card.getAttribute( 'data-mwm-work-in' ) ) {
			return;
		}
		card.setAttribute( 'data-mwm-work-in', '1' );
		motion.animate(
			card,
			{ opacity: [ 0, 1 ], y: [ 26, 0 ], scale: [ 0.985, 1 ] },
			{ duration: 0.62, ease: EASE, delay: delay }
		);
	}

	cards.forEach( function ( card, index ) {
		card.style.opacity = '0';

		var stop = motion.inView(
			card,
			function () {
				stop();
				reveal( card, Math.min( index, 8 ) * 0.045 );
			},
			{ amount: 0.2 }
		);

		if ( ! canHover ) {
			return;
		}

		card.addEventListener( 'pointerenter', function () {
			motion.animate(
				card,
				{ y: -4, scale: 1.01 },
				{ type: 'spring', stiffness: 320, damping: 26 }
			);
		} );

		card.addEventListener( 'pointerleave', function () {
			motion.animate(
				card,
				{ y: 0, scale: 1 },
				{ type: 'spring', stiffness: 320, damping: 30 }
			);
		} );
	} );
}() );
