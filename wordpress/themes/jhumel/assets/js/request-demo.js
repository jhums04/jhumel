/**
 * The hero's example request: "Show the owner's alert" makes the alert arrive on the phone, and "Try again" clears it.
 * Without this script the alert is simply there.
 */
( function () {
	'use strict';

	const hero = document.querySelector( '[data-request-demo]' );
	const phone = hero.querySelector( '[data-phone]' );
	const button = hero.querySelector( '[data-role="toggle"]' );
	const status = hero.querySelector( '[data-role="status"]' );

	button.addEventListener( 'click', () => {
		const isShown = hero.classList.toggle( 'is-arriving' );

		button.textContent = isShown ? button.dataset.resetLabel : button.dataset.showLabel;
		status.textContent = isShown ? status.dataset.message : '';
		if ( isShown ) {
			phone.scrollIntoView( { block: 'nearest' } );
		}
	} );
} )();
