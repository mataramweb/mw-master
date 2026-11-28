/**
 * MW Master - Service archive category tabs, live search, and smooth category jumps.
 */
( function () {
	'use strict';

	const root = document.querySelector( '.mwm-archive--service' );
	if ( ! root ) {
		return;
	}

	const tabs       = Array.from( root.querySelectorAll( '[data-mwm-svc-filter]' ) );
	const groups     = Array.from( root.querySelectorAll( '[data-mwm-svc-group]' ) );
	const searchBox  = root.querySelector( '[data-mwm-svc-search]' );
	const clearBtn   = root.querySelector( '[data-mwm-svc-clear]' );
	const emptyState = root.querySelector( '[data-mwm-svc-empty]' );
	const resetBtn   = root.querySelector( '[data-mwm-svc-reset]' );
	const jumpLinks  = Array.from( root.querySelectorAll( '[data-mwm-svc-jump]' ) );

	let activeCategory = 'all';
	let searchQuery    = '';

	function normalize( str ) {
		return ( str || '' ).toLowerCase().trim();
	}

	function applyFilters() {
		const q = normalize( searchQuery );
		let totalVisible = 0;

		if ( clearBtn ) {
			clearBtn.hidden = q === '';
		}

		groups.forEach( function ( group ) {
			const groupSlug = group.getAttribute( 'data-mwm-svc-group' ) || '';
			const groupMatchesTab = activeCategory === 'all' || groupSlug === activeCategory;
			const cards = Array.from( group.querySelectorAll( '[data-mwm-svc-card]' ) );
			let visibleInGroup = 0;

			cards.forEach( function ( card ) {
				const haystack = normalize( card.getAttribute( 'data-mwm-svc-haystack' ) );
				const matches = groupMatchesTab && ( q === '' || haystack.indexOf( q ) !== -1 );
				card.hidden = ! matches;
				if ( matches ) {
					visibleInGroup++;
					totalVisible++;
				}
			} );

			group.hidden = visibleInGroup === 0;

			const countEl = group.querySelector( '[data-mwm-svc-group-count]' );
			if ( countEl ) {
				countEl.textContent = String( visibleInGroup );
			}
		} );

		if ( emptyState ) {
			emptyState.hidden = totalVisible > 0;
		}
	}

	function setCategory( slug ) {
		activeCategory = slug || 'all';
		tabs.forEach( function ( tab ) {
			const val = tab.getAttribute( 'data-mwm-svc-filter' ) || 'all';
			tab.setAttribute( 'aria-pressed', val === activeCategory ? 'true' : 'false' );
		} );
		applyFilters();
	}

	tabs.forEach( function ( tab ) {
		tab.addEventListener( 'click', function () {
			setCategory( tab.getAttribute( 'data-mwm-svc-filter' ) || 'all' );
		} );
	} );

	if ( searchBox ) {
		searchBox.addEventListener( 'input', function () {
			searchQuery = searchBox.value;
			applyFilters();
		} );
	}

	if ( clearBtn && searchBox ) {
		clearBtn.addEventListener( 'click', function () {
			searchBox.value = '';
			searchQuery = '';
			applyFilters();
			searchBox.focus();
		} );
	}

	if ( resetBtn ) {
		resetBtn.addEventListener( 'click', function () {
			if ( searchBox ) {
				searchBox.value = '';
			}
			searchQuery = '';
			setCategory( 'all' );
		} );
	}

	jumpLinks.forEach( function ( link ) {
		link.addEventListener( 'click', function ( event ) {
			const targetSlug = link.getAttribute( 'data-mwm-svc-jump' ) || '';
			if ( ! targetSlug ) {
				return;
			}

			if ( searchBox ) {
				searchBox.value = '';
			}
			searchQuery = '';
			setCategory( 'all' );

			const targetEl = document.getElementById( 'kategori-' + targetSlug );
			if ( targetEl ) {
				event.preventDefault();
				targetEl.scrollIntoView( { behavior: 'smooth', block: 'start' } );
				if ( window.history && typeof window.history.replaceState === 'function' ) {
					window.history.replaceState( null, '', '#kategori-' + targetSlug );
				}
			}
		} );
	} );
} )();
