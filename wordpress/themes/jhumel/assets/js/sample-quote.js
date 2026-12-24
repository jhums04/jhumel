/**
 * The sample sites' quote form: three questions, then a phone showing the alert the owner would get.
 * It makes no network request and stores nothing.
 *
 * A choice can carry a more exact answer in data-exact, such as the calculator's window count.
 */
( function () {
	'use strict';

	const quote = document.querySelector( '[data-quote]' );
	const form = quote.querySelector( '[data-role="form"]' );
	const result = quote.querySelector( '[data-role="result"]' );
	const steps = Array.from( form.querySelectorAll( '[data-quote-step]' ) );
	const progress = form.querySelector( '[data-role="progress"]' );
	const backButton = form.querySelector( '[data-role="back"]' );
	const nextButton = form.querySelector( '[data-role="next"]' );
	const summary = result.querySelector( '[data-role="summary"]' );
	let currentStep = 0;

	function showStep( index ) {
		const isLastStep = index === steps.length - 1;

		currentStep = index;
		steps.forEach( ( step, stepIndex ) => {
			step.hidden = stepIndex !== index;
		} );
		backButton.hidden = index === 0;
		nextButton.textContent = isLastStep ? nextButton.dataset.sendLabel : nextButton.dataset.nextLabel;
		progress.textContent = progress.dataset.template
			.replace( '%1$s', String( index + 1 ) )
			.replace( '%2$s', String( steps.length ) );
	}

	function moveToStep( index ) {
		showStep( index );
		steps[ index ].focus( { preventScroll: true } );
	}

	function chosenAnswer( step ) {
		const choice = step.querySelector( ':checked' );
		return choice === null ? null : choice.dataset.exact ?? choice.value;
	}

	function showError( step ) {
		const error = step.querySelector( '[data-role="error"]' );
		error.textContent = error.dataset.message;
		step.querySelector( 'input' ).focus();
	}

	function clearError( step ) {
		step.querySelector( '[data-role="error"]' ).textContent = '';
	}

	function showAlert() {
		const details = Array.from( document.querySelectorAll( '[data-quote-detail]:checked' ), ( detail ) => detail.value );

		summary.textContent = [ summary.dataset.customer, ...steps.map( chosenAnswer ), ...details ].join( ' · ' );
		form.hidden = true;
		result.hidden = false;
		result.focus( { preventScroll: true } );
		result.scrollIntoView( { block: 'start' } );
	}

	function handleSubmit( event ) {
		event.preventDefault();

		if ( chosenAnswer( steps[ currentStep ] ) === null ) {
			showError( steps[ currentStep ] );
		} else if ( currentStep < steps.length - 1 ) {
			moveToStep( currentStep + 1 );
		} else {
			showAlert();
		}
	}

	function showFirstStep() {
		steps.forEach( clearError );
		result.hidden = true;
		form.hidden = false;
		showStep( 0 );
	}

	function startAgain() {
		form.reset();
		steps[ 0 ].focus( { preventScroll: true } );
		quote.scrollIntoView( { block: 'start' } );
	}

	form.addEventListener( 'submit', handleSubmit );
	form.addEventListener( 'reset', showFirstStep );
	form.addEventListener( 'change', () => clearError( steps[ currentStep ] ) );
	backButton.addEventListener( 'click', () => moveToStep( currentStep - 1 ) );
	result.querySelector( '[data-role="again"]' ).addEventListener( 'click', startAgain );
	showStep( 0 );
} )();
