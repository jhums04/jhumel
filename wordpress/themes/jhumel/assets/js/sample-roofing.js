/**
 * Tallpine's roof check: shows the advice for the most urgent sign that is ticked.
 */
( function () {
	'use strict';

	const check = document.querySelector( '[data-roof-check]' );
	const panel = document.querySelector( '[data-role="advice"]' );
	const advice = Array.from( panel.querySelectorAll( '[data-advice]' ) );

	function showAdvice() {
		const ticked = Array.from( check.querySelectorAll( ':checked' ), ( sign ) => sign.value );
		const urgency = [ 'now', 'soon' ].find( ( level ) => ticked.includes( level ) ) ?? 'none';

		advice.forEach( ( words ) => {
			words.hidden = words.dataset.advice !== urgency;
		} );
		panel.classList.toggle( 'is-urgent', urgency === 'now' );
	}

	check.addEventListener( 'change', showAdvice );
	showAdvice();
} )();
