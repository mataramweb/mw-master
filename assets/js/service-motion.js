/**
 * MW Master - Zero-library Hybrid Editorial Motion for Service archive cards.
 * Rise 12px, 380ms, cubic-bezier(0.22, 1, 0.36, 1), stagger 55ms.
 */
(function () {
	'use strict';

	if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
		return;
	}

	var root = document.querySelector('.mwm-archive--service');
	if (!root) {
		return;
	}

	var EASE = 'cubic-bezier(0.22, 1, 0.36, 1)';
	var supportsWAAPI = typeof Element !== 'undefined' && typeof Element.prototype.animate === 'function';
	var cards = Array.prototype.slice.call(root.querySelectorAll('[data-mwm-svc-card]'));

	if (!cards.length || !('IntersectionObserver' in window) || !supportsWAAPI) {
		return;
	}

	root.classList.add('mwm-svc-motion');

	function reveal(card, delayMs) {
		if ('1' === card.getAttribute('data-mwm-svc-in')) {
			return;
		}
		card.setAttribute('data-mwm-svc-in', '1');
		var anim = card.animate(
			[
				{ opacity: 0, transform: 'translate3d(0, 12px, 0)' },
				{ opacity: 1, transform: 'translate3d(0, 0, 0)' }
			],
			{ duration: 380, delay: delayMs, easing: EASE, fill: 'both' }
		);
		anim.onfinish = function () {
			card.style.opacity = '';
			card.style.transform = '';
			anim.cancel();
		};
	}

	var observer = new IntersectionObserver(
		function (entries) {
			var batch = 0;
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) {
					return;
				}
				observer.unobserve(entry.target);
				reveal(entry.target, Math.min(batch, 6) * 55);
				batch += 1;
			});
		},
		{ threshold: 0.12 }
	);

	cards.forEach(function (card) {
		card.style.opacity = '0';
		observer.observe(card);
	});
})();
