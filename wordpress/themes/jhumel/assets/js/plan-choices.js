/**
 * Keeps the form on /local-business/ in step with what a visitor picks higher up: their trade in the hero, or a package.
 * Without this script the same links reload the page with the choice in the address.
 */
( function () {
	'use strict';

	const plan = document.querySelector( '#free-plan' );
	const title = plan.querySelector( '[data-role="plan-title"]' );
	const tradeField = plan.querySelector( '[name="trade"]' );
	const packageField = plan.querySelector( '[name="package"]' );
	const tradeLinks = Array.from( document.querySelectorAll( '[data-trade-key]' ) );
	const packageLinks = Array.from( document.querySelectorAll( '[data-package]' ) );

	function choose( field, value ) {
		field.value = value;
		field.dispatchEvent( new Event( 'change', { bubbles: true } ) );
	}

	function showTrade() {
		const link = tradeLinks.find( ( tradeLink ) => tradeLink.dataset.tradeKey === tradeField.value );

		title.textContent = link === undefined ? title.dataset.default : JSON.parse( link.dataset.trade ).planTitle;
		packageLinks.forEach( ( packageLink ) => {
			const url = new URL( packageLink.href );
			if ( tradeField.value === '' ) {
				url.searchParams.delete( 'trade' );
			} else {
				url.searchParams.set( 'trade', tradeField.value );
			}
			packageLink.href = url.href;
		} );
	}

	tradeLinks.forEach( ( link ) => link.addEventListener( 'click', () => choose( tradeField, link.dataset.tradeKey ) ) );
	packageLinks.forEach( ( link ) => {
		link.addEventListener( 'click', ( event ) => {
			event.preventDefault();
			window.history.pushState( null, '', link.href );
			choose( packageField, link.dataset.package );
			plan.scrollIntoView( { block: 'start' } );
			title.focus( { preventScroll: true } );
		} );
	} );
	tradeField.addEventListener( 'change', showTrade );
	// Coming back to the page can restore an earlier choice.
	window.addEventListener( 'pageshow', showTrade );
} )();
