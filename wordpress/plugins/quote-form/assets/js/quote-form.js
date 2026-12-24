/**
 * The private project request: optional details that follow the visitor's choices, validation, and sending.
 *
 * A page can fill in "trade" or "package" for the visitor by setting the field and dispatching a "change" event on it.
 */
( function () {
	'use strict';

	const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
	const TIMEOUT_MILLISECONDS = 30000;
	// Turnstile's flexible size needs this much room. Narrower phones get its compact size.
	const TURNSTILE_FLEXIBLE_WIDTH = 300;
	const TEXT_FIELDS = [
		'organization', 'nonce', 'page', 'full_name', 'email', 'need', 'message', 'company', 'website', 'trade',
		'service_area', 'package', 'size', 'start', 'budget', 'tools', 'handoff',
	];
	const NEEDS_WITH_PROCESS_QUESTIONS = [ 'task', 'requests', 'crews' ];

	// Turnstile (the spam check) is loaded once, the first time the form nears the screen or is focused.
	// Until then the page does not download it, which keeps the page light for visitors who never reach the form.
	let turnstileLoading = null;

	function loadTurnstile( scriptUrl ) {
		if ( turnstileLoading === null ) {
			turnstileLoading = new Promise( ( resolve, reject ) => {
				const script = document.createElement( 'script' );
				script.src = scriptUrl + '?render=explicit';
				script.async = true;
				script.onload = () => resolve( window.turnstile );
				script.onerror = () => {
					// Lets the next attempt load it again.
					turnstileLoading = null;
					reject();
				};
				document.head.appendChild( script );
			} );
		}
		return turnstileLoading;
	}

	// crypto.randomUUID() exists only on https, and the local site has none.
	function createSubmissionKey() {
		const bytes = window.crypto.getRandomValues( new Uint8Array( 16 ) );
		bytes[ 6 ] = ( bytes[ 6 ] % 16 ) + 64;
		bytes[ 8 ] = ( bytes[ 8 ] % 64 ) + 128;
		const hex = Array.from( bytes, ( byte ) => byte.toString( 16 ).padStart( 2, '0' ) ).join( '' );

		return hex.replace( /^(.{8})(.{4})(.{4})(.{4})(.{12})$/, '$1-$2-$3-$4-$5' );
	}

	function initializeQuoteForm( form ) {
		const config = JSON.parse( form.dataset.config );
		const fields = form.elements;
		const status = form.querySelector( '[data-role="status"]' );
		const chosen = form.querySelector( '[data-role="chosen"]' );
		const details = form.querySelector( 'details' );
		const detailsBody = details.querySelector( '.quote-form__details-body' );
		const processQuestions = form.querySelector( '[data-role="process"]' );
		const messageHint = form.querySelector( '[data-role="message-hint"]' );
		const generalHint = messageHint.textContent;
		const submitButton = form.querySelector( '.quote-form__submit' );
		const submitLabel = submitButton.textContent;
		const turnstileWidget = form.querySelector( '.cf-turnstile' );
		// One key for this request, kept for every retry, so the server saves it once.
		const submissionKey = createSubmissionKey();
		let isTurnstileRendered = false;
		let isSending = false;

		function isAgencyProject() {
			return form.querySelector( '[data-role="agency"]' ) !== null;
		}

		/* What the visitor chose, and the questions that depend on it */

		function showChoices() {
			[ 'trade', 'package' ].forEach( ( name ) => {
				const line = chosen.querySelector( `[data-chosen="${ name }"]` );
				line.hidden = fields[ name ].value === '';
				line.querySelector( 'b' ).textContent = fields[ name ].selectedOptions[ 0 ].text;
			} );
			chosen.querySelector( '[data-role="change"]' ).hidden = fields.trade.value === '' && fields.package.value === '';
			chosen.hidden = fields.trade.value === '' && fields.package.value === '' && ! isAgencyProject();
		}

		function showQuestionsForNeed() {
			const need = fields.need.value;

			messageHint.textContent = need === 'task' ? messageHint.dataset.taskHint : generalHint;
			processQuestions.hidden = ! NEEDS_WITH_PROCESS_QUESTIONS.includes( need );
			if ( need === 'crews' ) {
				details.before( processQuestions );
			} else {
				detailsBody.append( processQuestions );
			}
		}

		function handleChange( event ) {
			const needsForPackage = config.packageNeeds[ fields.package.value ] ?? [];
			const isConflict = fields.package.value !== '' && ! needsForPackage.includes( fields.need.value );

			// The answer changed last wins: a package fills in its need, and a new need clears a package that does not fit.
			if ( isConflict && event.target === fields.package ) {
				fields.need.value = needsForPackage[ 0 ];
				clearFieldError( 'need' );
			} else if ( isConflict ) {
				fields.package.value = '';
			}
			showQuestionsForNeed();
			showChoices();
		}

		function openPackageChoice() {
			details.open = true;
			( fields.trade.value === '' ? fields.package : fields.trade ).focus();
		}

		/* Errors */

		function errorSlot( name ) {
			return form.querySelector( `[data-error-for="${ name }"]` );
		}

		function clearFieldError( name ) {
			const slot = errorSlot( name );
			if ( slot === null || slot.hidden ) {
				return;
			}
			slot.hidden = true;
			slot.textContent = '';
			fields[ name ].removeAttribute( 'aria-invalid' );
		}

		function clearErrors() {
			form.querySelectorAll( '[data-error-for]' ).forEach( ( slot ) => clearFieldError( slot.dataset.errorFor ) );
			status.hidden = true;
			status.replaceChildren();
		}

		function showStatus( ...content ) {
			status.replaceChildren( ...content );
			status.hidden = false;
			status.focus();
		}

		function createErrorLink( name, message ) {
			const link = document.createElement( 'a' );
			link.href = '#' + fields[ name ].id;
			link.textContent = message;
			link.addEventListener( 'click', ( event ) => {
				event.preventDefault();
				fields[ name ].focus();
			} );
			return link;
		}

		// Every problem is listed above the form, in the order of the fields, and again beside its own field.
		function showErrors( errors ) {
			const list = document.createElement( 'ul' );

			form.querySelectorAll( '[data-error-for]' ).forEach( ( slot ) => {
				const name = slot.dataset.errorFor;
				if ( errors[ name ] === undefined ) {
					return;
				}
				slot.textContent = errors[ name ];
				slot.hidden = false;
				fields[ name ].setAttribute( 'aria-invalid', 'true' );
				if ( details.contains( slot ) ) {
					details.open = true;
				}
				const item = document.createElement( 'li' );
				item.append( createErrorLink( name, errors[ name ] ) );
				list.append( item );
			} );
			// The spam check has no field of its own.
			if ( errors.turnstile_token !== undefined ) {
				const item = document.createElement( 'li' );
				item.textContent = errors.turnstile_token;
				list.append( item );
			}
			showStatus( list );
		}

		function findErrors() {
			const errors = {};

			if ( fields.full_name.value.trim() === '' ) {
				errors.full_name = config.messages.nameRequired;
			}
			if ( ! EMAIL_PATTERN.test( fields.email.value.trim() ) ) {
				errors.email = config.messages.emailInvalid;
			}
			if ( fields.need.value === '' ) {
				errors.need = config.messages.needRequired;
			}
			return errors;
		}

		/* The spam check */

		function renderTurnstile() {
			if ( turnstileWidget === null || isTurnstileRendered ) {
				return;
			}
			isTurnstileRendered = true;
			loadTurnstile( config.turnstileScript )
				.then( ( turnstile ) =>
					turnstile.render( turnstileWidget, {
						sitekey: turnstileWidget.dataset.sitekey,
						size: turnstileWidget.clientWidth < TURNSTILE_FLEXIBLE_WIDTH ? 'compact' : 'flexible',
					} )
				)
				.catch( () => {
					isTurnstileRendered = false;
				} );
		}

		function turnstileToken() {
			return fields[ 'cf-turnstile-response' ]?.value ?? '';
		}

		// A token works once, so every failed attempt needs a new one.
		function resetTurnstile() {
			if ( turnstileWidget !== null && window.turnstile ) {
				window.turnstile.reset( turnstileWidget );
			}
		}

		/* Sending */

		function setSending( isNowSending ) {
			isSending = isNowSending;
			submitButton.setAttribute( 'aria-disabled', String( isNowSending ) );
			submitButton.textContent = isNowSending ? config.messages.sending : submitLabel;
		}

		function showSuccess() {
			const success = form.parentElement.querySelector( '[data-role="success"]' );
			form.hidden = true;
			success.hidden = false;
			success.focus();
		}

		async function sendRequest() {
			const answers = Object.fromEntries( TEXT_FIELDS.map( ( name ) => [ name, fields[ name ].value.trim() ] ) );

			// These questions are not on screen for the other needs, so an earlier answer is not sent either.
			if ( processQuestions.hidden ) {
				answers.tools = '';
				answers.handoff = '';
			}

			const response = await fetch( config.endpoint, {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json',
					'X-WP-Nonce': config.restNonce,
				},
				body: JSON.stringify( {
					...answers,
					form: config.formType,
					submission_key: submissionKey,
					several_locations: fields.several_locations.checked,
					is_agency: isAgencyProject(),
					turnstile_token: turnstileToken(),
				} ),
				signal: AbortSignal.timeout( TIMEOUT_MILLISECONDS ),
			} );

			if ( response.ok ) {
				showSuccess();
				return;
			}

			const body = await response.json().catch( () => ( {} ) );

			// 422 carries one message per field. An expired form, too many requests, and a spam check that is down carry
			// one message. Anything else is the server's own error text, which visitors should not see.
			if ( response.status === 422 && body.errors ) {
				showErrors( body.errors );
			} else if ( [ 403, 429, 503 ].includes( response.status ) && typeof body.message === 'string' ) {
				showStatus( body.message );
			} else {
				showStatus( config.messages.sendFailed );
			}
			resetTurnstile();
		}

		async function handleSubmit( event ) {
			event.preventDefault();
			if ( isSending ) {
				return;
			}
			clearErrors();

			const errors = findErrors();
			if ( Object.keys( errors ).length > 0 ) {
				showErrors( errors );
				return;
			}
			if ( turnstileWidget !== null && turnstileToken() === '' ) {
				renderTurnstile();
				showStatus( config.messages.turnstilePending );
				return;
			}

			setSending( true );
			try {
				await sendRequest();
			} catch {
				showStatus( config.messages.sendFailed );
				resetTurnstile();
			}
			setSending( false );
		}

		form.addEventListener( 'input', ( event ) => clearFieldError( event.target.name ) );
		form.addEventListener( 'change', handleChange );
		form.addEventListener( 'submit', handleSubmit );
		form.querySelector( '[data-role="change"]' ).addEventListener( 'click', openPackageChoice );
		form.querySelector( '[data-role="remove-agency"]' )?.addEventListener( 'click', ( event ) => {
			event.target.closest( '[data-role="agency"]' ).remove();
			showChoices();
			fields.need.focus();
		} );

		// Coming back to the page can restore earlier answers after this script has run.
		window.addEventListener( 'pageshow', () => {
			showQuestionsForNeed();
			showChoices();
		} );

		if ( turnstileWidget !== null ) {
			const observer = new IntersectionObserver(
				( entries ) => {
					if ( entries.some( ( entry ) => entry.isIntersecting ) ) {
						observer.disconnect();
						renderTurnstile();
					}
				},
				{ rootMargin: '600px 0px' }
			);
			observer.observe( turnstileWidget );
			form.addEventListener( 'focusin', renderTurnstile, { once: true } );
		}

		submitButton.disabled = false;
		showQuestionsForNeed();
		showChoices();
	}

	document.querySelectorAll( '.quote-form' ).forEach( initializeQuoteForm );
} )();
