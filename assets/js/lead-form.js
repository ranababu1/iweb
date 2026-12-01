/**
 * Lead forms: fetch a fresh signed form token on page load.
 *
 * Pages are cached, so the token that sets the minimum time to submit is
 * loaded from the REST API instead of being printed into the HTML. The
 * server checks it in inc/lead-forms.php. Turnstile loads separately.
 *
 * @package iweb
 */
( function () {
	'use strict';

	var settings = window.iwebLeadForm || {};

	function fill( data ) {
		document.querySelectorAll( '[data-iweb-ts]' ).forEach( function ( input ) {
			input.value = data.ts;
		} );
		document.querySelectorAll( '[data-iweb-sig]' ).forEach( function ( input ) {
			input.value = data.sig;
		} );
	}

	function load( attempt ) {
		if ( ! settings.tokenUrl || ! window.fetch ) {
			return;
		}

		fetch( settings.tokenUrl, { credentials: 'same-origin', cache: 'no-store' } )
			.then( function ( response ) {
				if ( ! response.ok ) {
					throw new Error( 'token' );
				}
				return response.json();
			} )
			.then( fill )
			.catch( function () {
				if ( attempt < 2 ) {
					setTimeout( function () {
						load( attempt + 1 );
					}, 2000 );
				}
			} );
	}

	document.addEventListener( 'DOMContentLoaded', function () {
		if ( document.querySelector( '[data-iweb-ts]' ) ) {
			load( 0 );
		}
	} );
}() );
