/**
 * Brightstone's before and after picture. A range input lies over it, so touch, mouse, and arrow keys all move the
 * line, and swiping up or down still scrolls the page (touch-action in the stylesheet). The buttons do the same in one
 * tap.
 */
( function () {
	'use strict';

	const compare = document.querySelector( '[data-compare]' );
	const range = compare.querySelector( 'input' );

	function showSplit() {
		compare.style.setProperty( '--washed', range.value + '%' );
		range.setAttribute( 'aria-valuetext', range.dataset.template.replace( '%s', range.value ) );
	}

	document.querySelectorAll( '[data-split]' ).forEach( ( button ) => {
		button.addEventListener( 'click', () => {
			range.value = button.dataset.split;
			showSplit();
			document.querySelector( '[data-role="split-status"]' ).textContent = range.getAttribute( 'aria-valuetext' );
		} );
	} );
	range.addEventListener( 'input', showSplit );
	showSplit();
} )();
