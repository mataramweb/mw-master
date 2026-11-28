/**
 * MW Master - About Hero GSAP + ScrollTrigger word-by-word reveal animation.
 */
(function () {
	'use strict';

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

	function initHero(hero) {
		if (!hero || hero.dataset.mwAbInit === '1') {
			return;
		}
		hero.dataset.mwAbInit = '1';

		if (hero.getAttribute('data-animate') !== '1') {
			return;
		}

		if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			return;
		}

		var gsap = window.gsap;
		var ScrollTrigger = window.ScrollTrigger;

		if (!gsap || !ScrollTrigger) {
			return;
		}

		gsap.registerPlugin(ScrollTrigger);

		var titleEl = hero.querySelector('.mw-ab-title');
		var words = splitTitleWords(titleEl);

		var stagger = parseFloat(hero.getAttribute('data-stagger') || '0.06');
		var duration = parseFloat(hero.getAttribute('data-duration') || '0.7');
		var start = hero.getAttribute('data-start') || 'top 85%';
		var replay = hero.getAttribute('data-replay') === '1';

		if (isNaN(stagger) || stagger < 0.01) {
			stagger = 0.06;
		}
		if (isNaN(duration) || duration < 0.1) {
			duration = 0.7;
		}

		var tl = gsap.timeline({
			scrollTrigger: {
				trigger: hero,
				start: start,
				toggleActions: replay ? 'play none none reverse' : 'play none none none',
				once: !replay
			}
		});

		var kicker = hero.querySelector('.mw-ab-kicker');
		var desc = hero.querySelector('.mw-ab-desc');
		var points = hero.querySelectorAll('.mw-ab-pts li');
		var actions = hero.querySelector('.mw-ab-acts');
		var card = hero.querySelector('.mw-ab-card');

		if (kicker) {
			tl.from(kicker, {
				y: 16,
				opacity: 0,
				duration: 0.45,
				ease: 'power2.out'
			}, 0);
		}

		if (words.length) {
			tl.from(words, {
				yPercent: 115,
				opacity: 0,
				duration: duration,
				stagger: stagger,
				ease: 'power3.out'
			}, 0.08);
		}

		if (desc) {
			tl.from(desc, {
				y: 20,
				opacity: 0,
				duration: 0.55,
				ease: 'power2.out'
			}, '-=0.35');
		}

		if (points.length) {
			tl.from(points, {
				y: 14,
				opacity: 0,
				duration: 0.4,
				stagger: 0.07,
				ease: 'power2.out'
			}, '-=0.3');
		}

		if (actions) {
			tl.from(actions, {
				y: 16,
				opacity: 0,
				duration: 0.45,
				ease: 'power2.out'
			}, '-=0.25');
		}

		if (card) {
			tl.from(card, {
				y: 26,
				opacity: 0,
				duration: 0.65,
				ease: 'power3.out'
			}, 0.2);
		}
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
