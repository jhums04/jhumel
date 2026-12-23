/**
 * The phone menu opens without a script. This closes it after a tap on a link to the same page, which would
 * otherwise scroll behind the open menu.
 */
( function () {
	'use strict';

	const menu = document.querySelector( '.site-menu' );

	menu.addEventListener( 'click', ( event ) => {
		if ( event.target.closest( 'a' ) ) {
			menu.open = false;
		}
	} );
} )();
