/**
 * Tallpine's roof check: lists the signs a homeowner ticked, which then travel with the inspection request.
 */
( function () {
	'use strict';

	const check = document.querySelector( '[data-roof-check]' );
	const panel = document.querySelector( '.check__request' );
	const list = panel.querySelector( '[data-role="signs"]' );

	function showSigns() {
		const items = Array.from( check.querySelectorAll( ':checked' ), ( sign ) => {
			const item = document.createElement( 'li' );
			item.textContent = sign.value;
			return item;
		} );

		list.replaceChildren( ...items );
		panel.querySelector( '[data-role="none"]' ).hidden = items.length > 0;
		panel.querySelector( '[data-role="some"]' ).hidden = items.length === 0;
	}

	check.addEventListener( 'change', showSigns );
	// Coming back to the page can restore ticked boxes.
	window.addEventListener( 'pageshow', showSigns );
} )();
