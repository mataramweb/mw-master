/**
 * Entrance and hover animation for MW Template Grid cards, powered by Motion (motion.dev).
 */
(function () {
	'use strict';

	var motion = window.Motion;

	if (!motion || typeof motion.animate !== 'function' || typeof motion.inView !== 'function') {
		return;
	}

	if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		return;
	}

	var EASE = [0.22, 1, 0.36, 1];
	var canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

	function animateIn(card, delay) {
		motion.animate(
			card,
			{ opacity: [0, 1], y: [26, 0], scale: [0.985, 1] },
			{ duration: 0.62, ease: EASE, delay: delay }
		);
	}

	Array.prototype.forEach.call(document.querySelectorAll('[data-mwt-grid]'), function (grid) {
		grid.classList.add('mwt-motion');

		var cards = Array.prototype.slice.call(grid.querySelectorAll('.mwt-card'));

		if (!cards.length) {
			return;
		}

		cards.forEach(function (card, index) {
			card.style.opacity = '0';

			var stop = motion.inView(
				card,
				function () {
					stop();
					animateIn(card, Math.min(index, 8) * 0.045);
				},
				{ amount: 0.2 }
			);

			if (!canHover) {
				return;
			}

			card.addEventListener('pointerenter', function () {
				motion.animate(card, { y: -6, scale: 1.012 }, { type: 'spring', stiffness: 320, damping: 26 });
			});

			card.addEventListener('pointerleave', function () {
				motion.animate(card, { y: 0, scale: 1 }, { type: 'spring', stiffness: 320, damping: 30 });
			});
		});
	});
}());
