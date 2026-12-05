/**
 * MW Master - Portfolio archive category filter, live search, and scroll preview.
 */
( function () {
	'use strict';

	var numberFormat = new Intl.NumberFormat( 'id-ID' );

	function updateScrollOffset( card ) {
		var screen = card.querySelector( '.mwm-work-browser__screen' );
		var img = screen ? screen.querySelector( 'img' ) : null;

		if ( ! screen || ! img ) {
			return;
		}

		var screenHeight = screen.clientHeight;
		var imageHeight = img.offsetHeight;

		if ( imageHeight > screenHeight && screenHeight > 0 ) {
			var maxOverflow = imageHeight - screenHeight;
			var targetShift = Math.min( maxOverflow, Math.round( imageHeight * 0.44 ) );
			card.style.setProperty( '--mwm-scroll-y', '-' + targetShift + 'px' );
		} else {
			card.style.setProperty( '--mwm-scroll-y', '-40%' );
		}
	}

	function initScrollPreview() {
		var cards = Array.prototype.slice.call( document.querySelectorAll( '.mwm-work' ) );

		cards.forEach( function ( card ) {
			var screen = card.querySelector( '.mwm-work-browser__screen' );
			var img = screen ? screen.querySelector( 'img' ) : null;

			if ( ! screen || ! img ) {
				return;
			}

			if ( img.complete ) {
				updateScrollOffset( card );
			} else {
				img.addEventListener( 'load', function () {
					updateScrollOffset( card );
				} );
			}

			card.addEventListener( 'mouseenter', function () {
				updateScrollOffset( card );
				card.classList.add( 'is-scrolling' );
			} );

			card.addEventListener( 'mouseleave', function () {
				card.classList.remove( 'is-scrolling' );
			} );

			card.addEventListener( 'focusin', function () {
				updateScrollOffset( card );
				card.classList.add( 'is-scrolling' );
			} );

			card.addEventListener( 'focusout', function () {
				card.classList.remove( 'is-scrolling' );
			} );
		} );

		window.addEventListener( 'resize', function () {
			cards.forEach( updateScrollOffset );
		} );
	}

	function initPortfolio() {
		var list = document.querySelector( '[data-mwm-works]' );
		var bar = document.querySelector( '[data-mwm-filter]' );
		var searchInput = document.querySelector( '[data-mwm-search]' );
		var countNode = document.querySelector( '[data-mwm-count]' );
		var emptyNode = document.querySelector( '[data-mwm-works-empty]' );
		var paginationNode = document.querySelector( '.mwm-archive-pagination' );

		if ( ! list ) {
			return;
		}

		var buttons = bar ? Array.prototype.slice.call( bar.querySelectorAll( '[data-mwm-filter-value]' ) ) : [];
		var items = Array.prototype.slice.call( list.querySelectorAll( '[data-mwm-categories]' ) );

		if ( ! items.length ) {
			return;
		}

		var initialTotal = countNode ? countNode.textContent.trim() : '';

		var state = {
			category: 'all',
			query: searchInput ? searchInput.value.trim().toLowerCase() : ''
		};

		function matchesCategory( item ) {
			if ( 'all' === state.category ) {
				return true;
			}
			var categories = ( item.getAttribute( 'data-mwm-categories' ) || '' ).split( /\s+/ ).filter( Boolean );
			return -1 !== categories.indexOf( state.category );
		}

		function matchesSearch( item ) {
			if ( ! state.query ) {
				return true;
			}
			var haystack = ( item.getAttribute( 'data-mwm-search' ) || item.textContent || '' ).toLowerCase();
			return -1 !== haystack.indexOf( state.query );
		}

		function refresh() {
			var visible = 0;

			items.forEach( function ( item ) {
				var show = matchesCategory( item ) && matchesSearch( item );
				item.hidden = ! show;
				item.style.display = show ? '' : 'none';
				if ( show ) {
					visible++;
				}
			} );

			var isFiltered = 'all' !== state.category || '' !== state.query;

			if ( countNode ) {
				countNode.textContent = ( ! isFiltered && '' !== initialTotal ) ? initialTotal : numberFormat.format( visible );
			}

			if ( emptyNode ) {
				emptyNode.hidden = 0 !== visible;
				emptyNode.style.display = 0 !== visible ? 'none' : 'block';
			}

			// When local category filter or query is active, hide static pagination
			if ( paginationNode ) {
				paginationNode.style.display = isFiltered ? 'none' : '';
			}
		}

		function activateTab( button ) {
			state.category = button.getAttribute( 'data-mwm-filter-value' ) || 'all';

			buttons.forEach( function ( item ) {
				var active = item === button;
				item.classList.toggle( 'is-active', active );
				item.setAttribute( 'aria-pressed', String( active ) );
			} );

			refresh();
		}

		buttons.forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				activateTab( button );
			} );
		} );

		if ( searchInput ) {
			searchInput.addEventListener( 'input', function () {
				state.query = searchInput.value.trim().toLowerCase();
				refresh();
			} );
		}

		// Initial refresh in case input has initial search value
		if ( state.query ) {
			refresh();
		}
	}

	function init() {
		initPortfolio();
		initScrollPreview();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
}() );
