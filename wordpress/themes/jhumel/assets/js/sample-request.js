/**
 * Lead Engine's sample request: the visitor picks a made-up request and sees the alert an owner would get. It all
 * happens in the browser. Nothing is sent.
 */
( function () {
	'use strict';

	const demo = document.querySelector( '[data-sample-request]' );
	const picker = demo.querySelector( 'select' );
	const result = demo.querySelector( '[data-role="result"]' );

	function showOffer() {
		const { price, scope, duration } = picker.selectedOptions[ 0 ].dataset;

		demo.querySelector( '[data-role="price"]' ).textContent = price;
		demo.querySelector( '[data-role="scope"]' ).textContent = scope;
		demo.querySelector( '[data-role="duration"]' ).textContent = duration;
		result.hidden = true;
	}

	function showAlert() {
		result.querySelector( '[data-role="alert-text"]' ).textContent = picker.selectedOptions[ 0 ].dataset.alert;
		result.hidden = false;
		result.focus();
	}

	picker.addEventListener( 'change', showOffer );
	demo.querySelector( '[data-role="show"]' ).addEventListener( 'click', showAlert );
	// A reload can bring back the visitor's last choice, so the details follow the picker from the start.
	showOffer();
} )();
