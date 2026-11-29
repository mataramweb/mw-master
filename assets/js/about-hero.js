/**
 * MW Master - About Hero LCP-safe reveal animation.
 * Uses native IntersectionObserver + Web Animations API (zero external GSAP CDN bundle)
 * and keeps LCP headline/description painted at opacity 1 so First Paint & LCP are never delayed.
 */
(function () {
	'use strict';

	var EASE_OUT = 'cubic-bezier(0.22, 1, 0.36, 1)';
	var supportsWAAPI = typeof Element !== 'undefined' && typeof Element.prototype.animate === 'function';

	function splitTextNodeIntoWords(textNode, extraClass) {
		var text = textNode.nodeValue || '';
		var tokens = text.split(/(\s+)/);
		var frag = document.createDocumentFragment();

		tokens.forEach(function (token) {
			if (!token) {
				return;
			}
			if (/^\s+$/.test(token)) {
				frag.appendChild(document.createTextNode(token));
				return;
			}

			var mask = document.createElement('span');
			mask.className = 'mw-ab-word-mask';

			var word = document.createElement('span');
			word.className = extraClass ? 'mw-ab-word ' + extraClass : 'mw-ab-word';
			word.textContent = token;

			mask.appendChild(word);
			frag.appendChild(mask);
		});

		return frag;
	}

	function splitTitleWords(titleEl) {
		if (!titleEl || titleEl.dataset.mwWordsSplit === '1') {
			return titleEl ? Array.prototype.slice.call(titleEl.querySelectorAll('.mw-ab-word')) : [];
		}

		var children = Array.prototype.slice.call(titleEl.childNodes);

		children.forEach(function (node) {
			if (node.nodeType === 3) {
				var frag = splitTextNodeIntoWords(node, '');
				titleEl.replaceChild(frag, node);
			} else if (node.nodeType === 1 && node.classList && node.classList.contains('mw-ab-accent')) {
				var innerChildren = Array.prototype.slice.call(node.childNodes);
				innerChildren.forEach(function (child) {
					if (child.nodeType === 3) {
						node.replaceChild(splitTextNodeIntoWords(child, ''), child);
					}
				});
			}
		});

		titleEl.dataset.mwWordsSplit = '1';
		return Array.prototype.slice.call(titleEl.querySelectorAll('.mw-ab-word'));
	}

	function runReveal(hero) {
		var stagger = parseFloat(hero.getAttribute('data-stagger') || '0.045');
		var duration = parseFloat(hero.getAttribute('data-duration') || '0.55');
		if (isNaN(stagger) || stagger < 0.01) {
			stagger = 0.045;
		}
		if (isNaN(duration) || duration < 0.1) {
			duration = 0.55;
		}

		var durationMs = Math.round(duration * 1000);
		var staggerMs = Math.round(stagger * 1000);

		var titleEl = hero.querySelector('.mw-ab-title');
		var words = splitTitleWords(titleEl);
		var kicker = hero.querySelector('.mw-ab-kicker');
		var desc = hero.querySelector('.mw-ab-desc');
		var points = Array.prototype.slice.call(hero.querySelectorAll('.mw-ab-pts li'));
		var actions = hero.querySelector('.mw-ab-acts');
		var card = hero.querySelector('.mw-ab-card');

		// Keep above-the-fold LCP elements (title & desc) at full opacity so LCP is never blocked.
		if (kicker) {
			kicker.animate(
				[
					{ transform: 'translate3d(0, 10px, 0)' },
					{ transform: 'translate3d(0, 0, 0)' }
				],
				{ duration: 380, easing: EASE_OUT }
			);
		}

		words.forEach(function (word, idx) {
			word.animate(
				[
					{ transform: 'translate3d(0, 28%, 0)' },
					{ transform: 'translate3d(0, 0, 0)' }
				],
				{
					duration: durationMs,
					delay: Math.min(idx, 10) * staggerMs,
					easing: EASE_OUT,
					fill: 'backwards'
				}
			);
		});

		if (desc) {
			desc.animate(
				[
					{ transform: 'translate3d(0, 10px, 0)' },
					{ transform: 'translate3d(0, 0, 0)' }
				],
				{ duration: 420, delay: 80, easing: EASE_OUT }
			);
		}

		points.forEach(function (pt, idx) {
			pt.animate(
				[
					{ opacity: 0.25, transform: 'translate3d(0, 12px, 0)' },
					{ opacity: 1, transform: 'translate3d(0, 0, 0)' }
				],
				{ duration: 380, delay: 120 + idx * 55, easing: EASE_OUT, fill: 'backwards' }
			);
		});

		if (actions) {
			actions.animate(
				[
					{ opacity: 0.25, transform: 'translate3d(0, 12px, 0)' },
					{ opacity: 1, transform: 'translate3d(0, 0, 0)' }
				],
				{ duration: 420, delay: 180, easing: EASE_OUT, fill: 'backwards' }
			);
		}

		if (card) {
			card.animate(
				[
					{ opacity: 0.25, transform: 'translate3d(0, 18px, 0)' },
					{ opacity: 1, transform: 'translate3d(0, 0, 0)' }
				],
				{ duration: 540, delay: 140, easing: EASE_OUT, fill: 'backwards' }
			);
		}
	}

	function initHero(hero) {
		if (!hero || hero.dataset.mwAbInit === '1') {
			return;
		}
		hero.dataset.mwAbInit = '1';

		if (hero.getAttribute('data-animate') !== '1' || !supportsWAAPI) {
			return;
		}

		if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			return;
		}

		var replay = hero.getAttribute('data-replay') === '1';

		if (!('IntersectionObserver' in window)) {
			runReveal(hero);
			return;
		}

		var observer = new IntersectionObserver(
			function (entries) {
				entries.forEach(function (entry) {
					if (!entry.isIntersecting) {
						return;
					}
					runReveal(hero);
					if (!replay) {
						observer.unobserve(hero);
					}
				});
			},
			{ threshold: 0.1 }
		);

		observer.observe(hero);
	}

	function initAll(scope) {
		var root = scope || document;
		var heroes = Array.prototype.slice.call(root.querySelectorAll('[data-mw-ab-hero]'));
		heroes.forEach(initHero);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', function () {
			initAll(document);
		});
	} else {
		initAll(document);
	}

	// Support Elementor live editor preview.
	window.addEventListener('elementor/frontend/init', function () {
		if (window.elementorFrontend && window.elementorFrontend.hooks) {
			window.elementorFrontend.hooks.addAction(
				'frontend/element_ready/mwm_about_hero.default',
				function ($scope) {
					var el = $scope && $scope[0] ? $scope[0] : $scope;
					if (el) {
						initAll(el);
					}
				}
			);
		}
	});
})();
