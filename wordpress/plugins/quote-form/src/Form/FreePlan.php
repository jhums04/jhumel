<?php
/**
 * The short free plan request for local businesses, which Inquiry replaced.
 *
 * @package QuoteForm
 */

namespace QuoteForm\Form;

/**
 * The shortest form: who they are, their business, and what they need. It asks no service or timeline question,
 * so the server fills those in with values n8n and the dashboard already know. No page shows it any more, but requests
 * from pages opened before the change are still accepted.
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
