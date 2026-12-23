/**
 * The hero's phone: a customer fills in a quote form, then the owner's phone shows the alert. It plays once when it
 * is in view, and again for each trade a visitor picks. The page's own markup is the last frame, so for people who
 * prefer less motion the phone simply shows the alert. Without JavaScript, the trades are links that reload the page.
 */
( function () {
	'use strict';

	const FIRST_ANSWER_MILLISECONDS = 900;
	const NEXT_ANSWER_MILLISECONDS = 750;
	const PRESS_MILLISECONDS = 900;
	const SENT_MILLISECONDS = 500;

	const story = document.querySelector( '[data-phone-story]' );
	const answers = Array.from( story.querySelectorAll( '[data-story-answer]' ) );
	const trades = Array.from( story.querySelectorAll( '[data-trade]' ) );
	const lead = story.querySelector( '[data-role="lead"]' );
	const sampleLink = story.querySelector( '[data-role="sample-link"]' );
	const alertText = story.querySelector( '[data-role="alert-text"]' );
	const status = story.querySelector( '[data-role="status"]' );
	const replayButton = story.querySelector( '[data-role="replay"]' );
	const prefersReducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	let timers = [];

	function after( milliseconds, action ) {
		timers.push( window.setTimeout( action, milliseconds ) );
	}

	function showCustomer() {
		story.classList.remove( 'is-arriving', 'is-pressed' );
		story.classList.add( 'is-customer' );
		answers.forEach( ( answer ) => answer.classList.remove( 'is-filled' ) );
	}

	function showOwner() {
		story.classList.remove( 'is-customer' );
		story.classList.add( 'is-arriving' );
	}

	function play() {
		timers.forEach( window.clearTimeout );
		timers = [];
		showCustomer();

		let time = FIRST_ANSWER_MILLISECONDS;
		answers.forEach( ( answer ) => {
			after( time, () => answer.classList.add( 'is-filled' ) );
			time += NEXT_ANSWER_MILLISECONDS;
		} );
		time += PRESS_MILLISECONDS - NEXT_ANSWER_MILLISECONDS;
		after( time, () => story.classList.add( 'is-pressed' ) );
		after( time + SENT_MILLISECONDS, showOwner );
	}

	function pickTrade( event ) {
		const link = event.currentTarget;
		const trade = JSON.parse( link.dataset.trade );

		event.preventDefault();
		trades.forEach( ( other ) => other.removeAttribute( 'aria-current' ) );
		link.setAttribute( 'aria-current', 'true' );
		window.history.replaceState( null, '', link.href );

		lead.textContent = trade.lead;
		sampleLink.textContent = trade.sample.label;
		sampleLink.href = trade.sample.url;
		story.querySelector( '[data-story-answer="place"]' ).textContent = trade.place;
		story.querySelector( '[data-story-answer="job"]' ).textContent = trade.job;
		alertText.textContent = trade.alert;
		status.textContent = trade.alert;

		if ( ! prefersReducedMotion ) {
			play();
		}
	}

	trades.forEach( ( link ) => link.addEventListener( 'click', pickTrade ) );

	if ( prefersReducedMotion ) {
		replayButton.hidden = true;
		return;
	}

	replayButton.addEventListener( 'click', play );

	const observer = new IntersectionObserver(
		( entries ) => {
			if ( entries.some( ( entry ) => entry.isIntersecting ) ) {
				observer.disconnect();
				play();
			}
		},
		{ threshold: 0.4 }
	);
	observer.observe( story.querySelector( '.phone' ) );
} )();
