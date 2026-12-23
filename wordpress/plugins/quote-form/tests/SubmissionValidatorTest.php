<?php
/**
 * Tests for the submitted fields of all three forms.
 *
 * @package QuoteForm
 */

namespace QuoteForm\Tests;

use PHPUnit\Framework\TestCase;
use QuoteForm\Form\PriceEstimator;
use QuoteForm\Settings\Settings;
use QuoteForm\Submission\SubmissionValidator;

/**
 * Checks what each form requires and which source its leads are tagged with.
 */
final class SubmissionValidatorTest extends TestCase {

	/**
	 * Validates a form's fields against the default settings.
	 *
	 * @param array<string, mixed> $input Request body.
	 */
	private function validate( array $input ): array {
		return ( new SubmissionValidator( new Settings() ) )->validate( $input );
	}

	/**
	 * A complete free plan request, with any field replaced.
	 *
	 * @param array<string, mixed> $changes Fields to replace.
	 */
	private function plan_request( array $changes = array() ): array {
		return array_merge(
			array(
				'form'      => 'plan',
				'full_name' => 'Dana Reed',
				'company'   => 'Reed Window Cleaning',
				'email'     => 'dana@example.com',
				'message'   => 'I only have a Facebook page.',
			),
			$changes
		);
	}

	/**
	 * The phone number is optional; the service and timeline are filled in, and there is no price.
	 */
	public function test_accepts_a_free_plan_request_without_a_phone(): void {
		$result = $this->validate( $this->plan_request() );

		$this->assertSame( array(), $result['errors'] );
		$this->assertSame( 'local-business', $result['values']['source'] );
		$this->assertSame( array( 'websites' ), $result['values']['services'] );
		$this->assertSame( 'standard', $result['values']['timeline'] );
		$this->assertNull( $result['values']['phone'] );
		$this->assertFalse( $result['values']['has_price'] );
	}

	/**
	 * A busy owner can ask for a plan with only a name, a business, and an email address.
	 */
	public function test_accepts_a_free_plan_request_without_a_message(): void {
		$result = $this->validate( $this->plan_request( array( 'message' => '' ) ) );

		$this->assertSame( array(), $result['errors'] );
		$this->assertNull( $result['values']['message'] );
	}

	/**
	 * Every required field gets its own message.
	 */
	public function test_reports_each_missing_free_plan_field(): void {
		$result = $this->validate( array( 'form' => 'plan' ) );

		$this->assertSame( array( 'full_name', 'email', 'company' ), array_keys( $result['errors'] ) );
	}

	/**
	 * A visitor cannot pick the source or the service by editing the request.
	 */
	public function test_ignores_a_tampered_source_and_service(): void {
		$result = $this->validate(
			$this->plan_request(
				array(
					'source'   => 'somewhere-else',
					'services' => array( 'teleportation' ),
				)
			)
		);

		$this->assertSame( array(), $result['errors'] );
		$this->assertSame( 'local-business', $result['values']['source'] );
		$this->assertSame( array( 'websites' ), $result['values']['services'] );
	}

	/**
	 * The demo's quote form keeps its price and its source, and does not need a company.
	 */
	public function test_quote_form_leads_keep_their_price_and_source(): void {
		$result = $this->validate(
			array(
				'form'      => 'quote',
				'services'  => array( 'lead_system' ),
				'timeline'  => 'standard',
				'full_name' => 'Maria',
				'email'     => 'maria@example.com',
			)
		);

		$this->assertSame( array(), $result['errors'] );
		$this->assertSame( 'website', $result['values']['source'] );
		$this->assertTrue( $result['values']['has_price'] );
	}

	/**
	 * The project brief still needs a choice and a description, but no company.
	 */
	public function test_project_brief_rules_are_unchanged(): void {
		$result = $this->validate(
			array(
				'form'      => 'brief',
				'timeline'  => 'rush',
				'full_name' => 'Maria',
				'email'     => 'maria@example.com',
			)
		);

		$this->assertSame( array( 'services', 'message' ), array_keys( $result['errors'] ) );
		$this->assertSame( 'website', $result['values']['source'] );
		$this->assertFalse( $result['values']['has_price'] );
	}

	/**
	 * The full lead system starts at 2,500 dollars.
	 */
	public function test_default_price_of_the_lead_system(): void {
		$prices = array_column( Settings::defaults()['services'], 'price', 'key' );

		$this->assertSame( 2500.0, ( new PriceEstimator( $prices ) )->estimate( array( 'lead_system' ), 'standard' ) );
	}
}
