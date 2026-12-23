/**
 * The phone menu opens without a script. This closes it after a tap on a link to the same page, which would
 * otherwise scroll behind the open menu, after a tap outside it, and on Escape.
 */
( function () {
	'use strict';

	const menu = document.querySelector( '.site-menu' );

	document.addEventListener( 'click', ( event ) => {
		if ( ! menu.contains( event.target ) || event.target.closest( 'a' ) ) {
			menu.open = false;
		}
	} );

	document.addEventListener( 'keydown', ( event ) => {
		if ( event.key === 'Escape' && menu.open ) {
			menu.open = false;
			menu.querySelector( 'summary' ).focus();
		}
	} );
} )();
