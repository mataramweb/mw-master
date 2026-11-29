/**
 * Lightweight entrance & tactile hover motion for MW Template Grid cards.
 * Uses native IntersectionObserver + Web Animations API (zero external 140 KB bundle).
 */
(function () {
	'use strict';

	if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		return;
	}

	var EASE = 'cubic-bezier(0.22, 1, 0.36, 1)';
	var canHover = window.matchMedia && window.matchMedia('(hover: hover) and (pointer: fine)').matches;
	var supportsWAAPI = typeof Element !== 'undefined' && typeof Element.prototype.animate === 'function';

	function revealCard(card, delayMs) {
		if (card.dataset.mwtRevealed === '1') {
			return;
		}
		card.dataset.mwtRevealed = '1';

		if (supportsWAAPI) {
			var anim = card.animate(
				[
					{ opacity: 0, transform: 'translate3d(0, 26px, 0) scale(0.985)' },
					{ opacity: 1, transform: 'translate3d(0, 0, 0) scale(1)' }
				],
				{
					duration: 620,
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

	function bindHover(card) {
		if (!canHover) {
			return;
		}
		card.style.transition = card.style.transition
			? card.style.transition + ', transform 280ms ' + EASE
			: 'transform 280ms ' + EASE;

		card.addEventListener('pointerenter', function () {
			card.style.transform = 'translate3d(0, -6px, 0) scale(1.012)';
		});

		card.addEventListener('pointerleave', function () {
			card.style.transform = '';
		});
	}

	function init() {
		var grids = Array.prototype.slice.call(document.querySelectorAll('[data-mwt-grid]'));
		if (!grids.length) {
			return;
		}

		grids.forEach(function (grid) {
			grid.classList.add('mwt-motion');

			var cards = Array.prototype.slice.call(grid.querySelectorAll('.mwt-card'));
			if (!cards.length) {
				return;
			}

			if (!('IntersectionObserver' in window) || !supportsWAAPI) {
				cards.forEach(bindHover);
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
						revealCard(entry.target, Math.min(batchIndex, 8) * 45);
						batchIndex += 1;
					});
				},
				{ threshold: 0.15 }
			);

			cards.forEach(function (card) {
				card.style.opacity = '0';
				observer.observe(card);
				bindHover(card);
			});
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
}());
