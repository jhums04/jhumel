/**
 * The sample sites' quote form: three questions, then a phone showing the alert the owner would get.
 * It makes no network request and stores nothing.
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
	const error = form.querySelector( '[data-role="error"]' );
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

	function showNameError( isShown ) {
		error.hidden = ! isShown;
		form.elements.contact.toggleAttribute( 'aria-invalid', isShown );
	}

	function showAlert() {
		const [ firstChoice, secondChoice ] = Array.from( form.querySelectorAll( ':checked' ), ( choice ) => choice.value );
		const answers = [ form.elements.contact.value.trim(), firstChoice, secondChoice.toLowerCase() ];

		summary.textContent = answers.reduce(
			( text, answer, index ) => text.replace( '%' + ( index + 1 ) + '$s', () => answer ),
			summary.dataset.template
		);
		form.hidden = true;
		result.hidden = false;
		result.focus( { preventScroll: true } );
		result.scrollIntoView( { block: 'nearest' } );
	}

	function handleSubmit( event ) {
		event.preventDefault();

		if ( currentStep < steps.length - 1 ) {
			moveToStep( currentStep + 1 );
			return;
		}
		if ( form.elements.contact.value.trim() === '' ) {
			showNameError( true );
			form.elements.contact.focus();
			return;
		}
		showAlert();
	}

	function startAgain() {
		form.reset();
		showNameError( false );
		result.hidden = true;
		form.hidden = false;
		moveToStep( 0 );
	}

	form.addEventListener( 'submit', handleSubmit );
	form.elements.contact.addEventListener( 'input', () => showNameError( false ) );
	backButton.addEventListener( 'click', () => moveToStep( currentStep - 1 ) );
	result.querySelector( '[data-role="again"]' ).addEventListener( 'click', startAgain );
	showStep( 0 );
} )();
