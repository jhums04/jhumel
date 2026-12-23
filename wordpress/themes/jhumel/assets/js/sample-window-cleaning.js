/**
 * Clearline's price calculator. The prices are made up for the sample and come from the page. "Get a free quote" fills
 * in the quote form's first two questions, so nobody answers them twice.
 */
( function () {
	'use strict';

	const calculator = document.querySelector( '[data-calculator]' );
	const quote = document.querySelector( '[data-quote]' );
	const prices = JSON.parse( calculator.dataset.prices );
	const { windows, stories, sides, screens } = calculator.elements;
	const total = calculator.querySelector( '[data-role="total"]' );

	function windowCount() {
		return Math.min( Math.max( Math.round( windows.valueAsNumber ) || 1, 1 ), Number( windows.max ) );
	}

	function showTotal() {
		const perWindow =
			prices[ sides.value ] +
			( stories.value === '2' ? prices.secondStory : 0 ) +
			( screens.checked ? prices.screens : 0 );

		total.textContent = '$' + Math.max( perWindow * windowCount(), prices.minimum );
	}

	function answerQuote() {
		const homes = quote.querySelectorAll( '[name="question-0"]' );
		const counts = quote.querySelectorAll( '[name="question-1"]' );

		homes[ Number( stories.value ) - 1 ].checked = true;
		counts[ Math.min( Math.floor( ( windowCount() - 1 ) / 10 ), counts.length - 1 ) ].checked = true;
	}

	calculator.querySelectorAll( '[data-change]' ).forEach( ( button ) => {
		button.addEventListener( 'click', () => {
			windows.value = String( windowCount() + Number( button.dataset.change ) );
			windows.value = String( windowCount() );
			showTotal();
		} );
	} );
	calculator.addEventListener( 'input', showTotal );
	windows.addEventListener( 'change', () => {
		windows.value = String( windowCount() );
	} );
	calculator.addEventListener( 'submit', ( event ) => event.preventDefault() );
	calculator.querySelector( '[data-role="use"]' ).addEventListener( 'click', answerQuote );
	showTotal();
} )();
