/**
 * Zero-library Hybrid Editorial Motion for MW Template Grid cards.
 * Uses IntersectionObserver + Web Animations API (12px rise, 380ms, cubic-bezier(0.22, 1, 0.36, 1)).
 * Hover lift (-3px) and image zoom (1.035) are handled purely in CSS.
 */
(function () {
	'use strict';

	if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		return;
	}

	var EASE = 'cubic-bezier(0.22, 1, 0.36, 1)';
	var supportsWAAPI = typeof Element !== 'undefined' && typeof Element.prototype.animate === 'function';

	function revealCard(card, delayMs) {
		if (card.dataset.mwtRevealed === '1') {
			return;
		}
		card.dataset.mwtRevealed = '1';

		if (supportsWAAPI) {
			var anim = card.animate(
				[
					{ opacity: 0, transform: 'translate3d(0, 12px, 0)' },
					{ opacity: 1, transform: 'translate3d(0, 0, 0)' }
				],
				{
					duration: 380,
					delay: delayMs,
					easing: EASE,
					fill: 'both'
				}
			);
			anim.onfinish = function () {
				card.style.opacity = '';
				card.style.transform = '';
				anim.cancel();
			};
		} else {
			card.style.opacity = '';
		}
	}

	function init() {
		var grids = Array.prototype.slice.call(document.querySelectorAll('[data-mwt-grid]'));
		if (!grids.length) {
			return;
		}

		grids.forEach(function (grid) {
			grid.classList.add('mwt-motion');

			var cards = Array.prototype.slice.call(grid.querySelectorAll('.mwt-card'));
			if (!cards.length || !('IntersectionObserver' in window) || !supportsWAAPI) {
				return;
			}

			var observer = new IntersectionObserver(
				function (entries) {
					var batchIndex = 0;
					entries.forEach(function (entry) {
						if (!entry.isIntersecting) {
							return;
						}
						observer.unobserve(entry.target);
						revealCard(entry.target, Math.min(batchIndex, 6) * 55);
						batchIndex += 1;
					});
				},
				{ threshold: 0.12 }
			);

			cards.forEach(function (card) {
				card.style.opacity = '0';
				observer.observe(card);
			});
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init, { once: true });
	} else {
		init();
	}
})();
