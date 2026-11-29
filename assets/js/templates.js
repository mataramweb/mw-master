/**
 * Mataram Web Templates — client-side filter, live search, sort, and Kirki-style scroll preview.
 */
(function () {
    'use strict';

    var numberFormat = new Intl.NumberFormat('id-ID');

    function updateScrollOffset(card) {
        var screen = card.querySelector('.mwt-card__screen, .mwt-shot__screen');
        var img = screen ? screen.querySelector('img') : null;
        if (!screen || !img) {
            return;
        }
        var screenH = screen.clientHeight;
        var imgH = img.offsetHeight;
        if (imgH > screenH && screenH > 0) {
            var maxOverflow = imgH - screenH;
            var targetShift = Math.min(maxOverflow, Math.round(imgH * 0.44));
            card.style.setProperty('--mwt-scroll-y', '-' + targetShift + 'px');
        } else {
            card.style.setProperty('--mwt-scroll-y', '-40%');
        }
    }

    function initScrollPreview() {
        var cards = Array.prototype.slice.call(document.querySelectorAll('.mwt-card, .mwt-shot--hero'));
        cards.forEach(function (card) {
            var screen = card.querySelector('.mwt-card__screen, .mwt-shot__screen');
            var img = screen ? screen.querySelector('img') : null;
            if (!screen || !img) {
                return;
            }

            // Compute scroll offset lazily on user interaction (avoids forced reflow on initial page load).
            card.addEventListener('mouseenter', function () {
                updateScrollOffset(card);
                card.classList.add('is-scrolling');
            });

            card.addEventListener('mouseleave', function () {
                if (!card.classList.contains('is-scroll-locked')) {
                    card.classList.remove('is-scrolling');
                }
            });

            // Click on thumbnail triggers/toggles smooth scroll-down preview (Kirki style)
            screen.addEventListener('click', function (e) {
                e.preventDefault();
                updateScrollOffset(card);
                var locked = card.classList.toggle('is-scroll-locked');
                card.classList.toggle('is-scrolling', locked);
            });
        });

        var resizeRaf = 0;
        window.addEventListener('resize', function () {
            if (resizeRaf) {
                return;
            }
            resizeRaf = window.requestAnimationFrame(function () {
                resizeRaf = 0;
                cards.forEach(function (card) {
                    if (card.classList.contains('is-scrolling') || card.classList.contains('is-scroll-locked')) {
                        updateScrollOffset(card);
                    }
                });
            });
        }, { passive: true });
    }

    function initGrid(grid) {
        var scope = grid.closest('.mwt-catalog, .mwt-shortcode, .mwt-archive');
        var filterBar = scope ? scope.querySelector('[data-mwt-filter]') : null;
        var sortSelect = scope ? scope.querySelector('[data-mwt-sort]') : null;
        var searchInput = scope ? scope.querySelector('[data-mwt-search]') : null;
        var countNode = scope ? scope.querySelector('[data-mwt-count]') : null;
        var emptyNode = scope ? scope.querySelector('[data-mwt-empty]') : null;
        var tabs = filterBar ? Array.prototype.slice.call(filterBar.querySelectorAll('[data-mwt-filter-value]')) : [];
        var items = Array.prototype.slice.call(grid.querySelectorAll('[data-mwt-item]'));

        if (!items.length) {
            return;
        }

        items.forEach(function (item, index) {
            item.dataset.mwtIndex = String(index);
        });

        var state = {
            category: 'all',
            sort: 'featured',
            query: ''
        };

        function matchesCategory(item) {
            if (state.category === 'all') {
                return true;
            }
            var categories = (item.getAttribute('data-category') || '').split(/\s+/);
            return categories.indexOf(state.category) !== -1;
        }

        function matchesSearch(item) {
            if (!state.query) {
                return true;
            }
            var haystack = (item.getAttribute('data-search') || item.textContent || '').toLowerCase();
            return haystack.indexOf(state.query) !== -1;
        }

        function compare(a, b) {
            var featuredA = parseInt(a.getAttribute('data-featured') || '0', 10);
            var featuredB = parseInt(b.getAttribute('data-featured') || '0', 10);
            var titleA = (a.getAttribute('data-title') || '').toLowerCase();
            var titleB = (b.getAttribute('data-title') || '').toLowerCase();
            var dateA = parseInt(a.getAttribute('data-date') || '0', 10);
            var dateB = parseInt(b.getAttribute('data-date') || '0', 10);
            var indexA = parseInt(a.dataset.mwtIndex || '0', 10);
            var indexB = parseInt(b.dataset.mwtIndex || '0', 10);

            if (state.sort === 'title-asc') {
                return titleA.localeCompare(titleB, 'id') || indexA - indexB;
            }
            if (state.sort === 'newest') {
                return dateB - dateA || indexA - indexB;
            }
            return featuredB - featuredA || indexA - indexB;
        }

        function refresh() {
            var visible = 0;

            items.forEach(function (item) {
                var show = matchesCategory(item) && matchesSearch(item);
                item.hidden = !show;
                if (show) {
                    visible += 1;
                }
            });

            var sorted = items.slice().sort(compare);
            sorted.forEach(function (item) {
                grid.appendChild(item);
            });

            if (countNode) {
                countNode.textContent = numberFormat.format(visible);
            }

            if (emptyNode) {
                emptyNode.hidden = visible !== 0;
            }
        }

        function activateTab(tab) {
            state.category = tab.getAttribute('data-mwt-filter-value') || 'all';
            tabs.forEach(function (other) {
                var active = other === tab;
                other.classList.toggle('is-active', active);
                other.setAttribute('aria-pressed', active ? 'true' : 'false');
            });
            refresh();
        }

        tabs.forEach(function (tab) {
            tab.addEventListener('click', function () {
                activateTab(tab);
            });
        });

        var initialCategory = new URLSearchParams(window.location.search).get('kategori');
        if (initialCategory) {
            var initialTab = tabs.filter(function (tab) {
                return tab.getAttribute('data-mwt-filter-value') === initialCategory;
            })[0];
            if (initialTab) {
                activateTab(initialTab);
            }
        }

        if (sortSelect) {
            sortSelect.addEventListener('change', function () {
                state.sort = sortSelect.value;
                refresh();
            });
        }

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                state.query = searchInput.value.trim().toLowerCase();
                refresh();
            });
        }
    }

    function init() {
        Array.prototype.slice.call(document.querySelectorAll('[data-mwt-grid]')).forEach(initGrid);
        initScrollPreview();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
