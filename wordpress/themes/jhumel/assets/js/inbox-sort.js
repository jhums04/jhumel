/**
 * The example inbox on /automation/: a button sorts six emails into what needs you, what has a drafted reply, and
 * what is filed. The page's HTML is already sorted, so without this script visitors see the result.
 */
( function () {
	'use strict';

	const MOVE_MILLISECONDS = 550;

	const inbox = document.querySelector( '[data-inbox]' );
	const list = inbox.querySelector( 'ul' );
	const title = inbox.querySelector( '[data-role="title"]' );
	const button = inbox.querySelector( '[data-role="sort"]' );
	const sortedEmails = Array.from( list.children );
	const arrivedEmails = [ ...sortedEmails ].sort( ( a, b ) => a.dataset.arrived - b.dataset.arrived );
	const reducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' );
	let isSorted = false;

	function show() {
		const state = isSorted ? 'sorted' : 'unsorted';

		inbox.classList.toggle( 'is-unsorted', ! isSorted );
		list.append( ...( isSorted ? sortedEmails : arrivedEmails ) );
		title.textContent = title.dataset[ state ];
		button.textContent = button.dataset[ state ];
	}

	// Each email slides from where it was to where it now belongs.
	function showWithMotion() {
		const previousTops = new Map( sortedEmails.map( ( email ) => [ email, email.offsetTop ] ) );

		show();
		sortedEmails.forEach( ( email ) => {
			const distance = previousTops.get( email ) - email.offsetTop;
			email.animate( [ { transform: `translateY(${ distance }px)` }, { transform: 'none' } ], {
				duration: MOVE_MILLISECONDS,
				easing: 'cubic-bezier(0.2, 0.8, 0.2, 1)',
			} );
		} );
	}

	button.addEventListener( 'click', () => {
		isSorted = ! isSorted;
		if ( reducedMotion.matches ) {
			show();
		} else {
			showWithMotion();
		}
	} );

	show();
} )();
