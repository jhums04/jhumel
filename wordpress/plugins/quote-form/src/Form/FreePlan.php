<?php
/**
 * The "free plan" request for local businesses.
 *
 * @package QuoteForm
 */

namespace QuoteForm\Form;

/**
 * The shortest form: who they are, their business, and what they need. It asks no service or timeline question,
 * so the server fills those in with values n8n and the dashboard already know.
 */
final class FreePlan {

	public const FORM_TYPE = 'plan';

	/**
	 * Where these leads come from. Decided here and never read from the browser.
	 */
	public const SOURCE = 'local-business';

	public const SERVICES = array( 'websites' );
	public const TIMELINE = 'standard';
}
