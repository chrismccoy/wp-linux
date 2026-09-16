( function () {
	'use strict';

	var IGNORED_TAGS = [ 'INPUT', 'TEXTAREA', 'SELECT' ];

	function isShortcut( event ) {
		if ( event.key !== '/' ) {
			return false;
		}

		if ( event.ctrlKey || event.metaKey || event.altKey ) {
			return false;
		}

		var target = event.target;

		if ( ! target ) {
			return true;
		}

		if ( IGNORED_TAGS.indexOf( target.tagName ) !== -1 ) {
			return false;
		}

		return ! target.isContentEditable;
	}

	document.addEventListener( 'keydown', function ( event ) {
		if ( ! isShortcut( event ) ) {
			return;
		}

		var field = document.querySelector( '[role="search"] input[type="search"]' );

		if ( ! field ) {
			return;
		}

		event.preventDefault();
		field.focus();
		field.select();
	} );
}() );
