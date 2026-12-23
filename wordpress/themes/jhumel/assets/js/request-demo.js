/**
 * The hero's example request: "Send request" makes the alert arrive on the phone again and the light brighten.
 * The alert is on the phone from the start, so the picture makes sense before anyone presses the button.
 */
( function () {
	'use strict';

	const ANIMATION_CLASS = 'is-arriving';

	const hero = document.querySelector( '[data-request-demo]' );
	const phone = hero.querySelector( '[data-phone]' );
	const status = hero.querySelector( '[data-role="status"]' );

	function sendRequest() {
		hero.classList.remove( ANIMATION_CLASS );
		// Reading the size makes the browser notice the class is gone, so the animation starts again.
		void hero.offsetWidth;
		hero.classList.add( ANIMATION_CLASS );

		phone.scrollIntoView( { block: 'nearest' } );
		status.textContent = '';
		window.requestAnimationFrame( () => {
			status.textContent = status.dataset.message;
		} );
	}

	hero.querySelector( '[data-role="send"]' ).addEventListener( 'click', sendRequest );
} )();
