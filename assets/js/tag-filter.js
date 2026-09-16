/**
 * filtering for the tags index.
 */
( function () {
	'use strict';

	var root = document.querySelector( '[data-wplinux-tag-filter]' );
	var sections = [].slice.call( document.querySelectorAll( '[data-wplinux-tag-section]' ) );
	var chips = [].slice.call( document.querySelectorAll( '[data-wplinux-tag-chip]' ) );

	if ( ! root || ! sections.length || ! chips.length ) {
		return;
	}

	var row = document.querySelector( '[data-wplinux-tag-filter-row]' );
	var status = document.querySelector( '[data-wplinux-tag-status]' );
	var empty = document.querySelector( '[data-wplinux-tag-empty]' );

	var activeSlug = '';
	var term = '';

	function haystack( node ) {
		return ( ( node.getAttribute( 'data-slug' ) || '' ) + ' ' +
			( node.getAttribute( 'data-name' ) || '' ) ).toLowerCase();
	}

	function matches( section ) {
		if ( activeSlug && section.getAttribute( 'data-slug' ) !== activeSlug ) {
			return false;
		}

		return term === '' || haystack( section ).indexOf( term ) !== -1;
	}

	function apply() {
		var shown = 0;

		sections.forEach( function ( section ) {
			var visible = matches( section );

			section.hidden = ! visible;

			if ( visible ) {
				shown++;
			}
		} );

		chips.forEach( function ( chip ) {
			var slug = chip.getAttribute( 'data-slug' );
			var isReset = chip.hasAttribute( 'data-wplinux-tag-reset' );
			var isActive = slug === activeSlug;

			if ( ! isReset ) {
				chip.hidden = term !== '' && haystack( chip ).indexOf( term ) === -1;
			}

			chip.classList.toggle( 'is-active', isActive );
			chip.setAttribute( 'aria-pressed', isActive ? 'true' : 'false' );
		} );

		if ( empty ) {
			empty.hidden = shown !== 0;
		}

		if ( status ) {
			status.hidden = false;
			status.textContent = shown === sections.length
				? sections.length + ' tags'
				: shown + ' of ' + sections.length + ' tags';
		}
	}

	function enhance( chip ) {
		chip.setAttribute( 'role', 'button' );
		chip.setAttribute( 'aria-pressed', 'false' );

		chip.addEventListener( 'click', function ( event ) {
			event.preventDefault();

			var slug = chip.getAttribute( 'data-slug' ) || '';

			activeSlug = ( slug === activeSlug ) ? '' : slug;

			apply();
		} );
	}

	root.addEventListener( 'input', function () {
		term = root.value.trim().toLowerCase();

		apply();
	} );

	root.addEventListener( 'keydown', function ( event ) {
		if ( event.key !== 'Escape' ) {
			return;
		}

		root.value = '';
		term = '';
		activeSlug = '';

		apply();
	} );

	chips.forEach( enhance );

	if ( row ) {
		row.hidden = false;
	}

	apply();
}() );
