/**
 * The sample companies have no phone. Their call buttons say what the button does on a real site, and nothing here can
 * open a dialer.
 */
( function () {
	'use strict';

	const message = document.querySelector( '[data-call-preview]' );

	document.querySelectorAll( '[data-preview-call]' ).forEach( ( button ) => {
		button.addEventListener( 'click', () => message.showModal() );
	} );
} )();
