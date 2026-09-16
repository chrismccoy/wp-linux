/**
 * Contact form submission over the REST API.
 */
( function () {
	'use strict';

	var config = window.wplinuxContact;

	if ( ! config || ! config.endpoint ) {
		return;
	}

	var form = document.querySelector( '[data-wplinux-contact]' );

	if ( ! form ) {
		return;
	}

	var status = form.querySelector( '[data-wplinux-status]' );
	var submit = form.querySelector( 'button[type="submit"]' );

	function report( message, failed ) {
		if ( ! status ) {
			return;
		}

		status.textContent = message;
		status.className = failed
			? 'wplinux-form-status text-xs mt-2 text-term-red'
			: 'wplinux-form-status text-xs mt-2 text-term-green';
	}

	form.addEventListener( 'submit', function ( event ) {
		if ( ! form.checkValidity() ) {
			return;
		}

		event.preventDefault();

		var data = new FormData( form );

		report( config.strings.sending, false );

		if ( submit ) {
			submit.disabled = true;
		}

		window
			.fetch( config.endpoint, {
				method: 'POST',
				credentials: 'same-origin',
				headers: {
					'X-WP-Nonce': config.nonce,
					Accept: 'application/json'
				},
				body: data
			} )
			.then( function ( response ) {
				return response.json().then( function ( payload ) {
					return { ok: response.ok, payload: payload };
				} );
			} )
			.then( function ( result ) {
				var message = result.payload && result.payload.message
					? result.payload.message
					: config.strings.failed;

				report( message, ! result.ok );

				if ( result.ok ) {
					form.reset();
				}
			} )
			.catch( function () {
				report( config.strings.failed, true );
			} )
			.then( function () {
				if ( submit ) {
					submit.disabled = false;
				}
			} );
	} );
}() );
