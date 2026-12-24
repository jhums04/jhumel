<?php
/**
 * Tests for the submitted fields of both forms.
 *
 * @package QuoteForm
 */

namespace QuoteForm\Tests;

use PHPUnit\Framework\TestCase;
use QuoteForm\Submission\SubmissionValidator;

/**
 * Checks what each form requires and which source its leads are tagged with.
 */
final class SubmissionValidatorTest extends TestCase {

	/**
	 * Validates a form's fields.
	 *
	 * @param array<string, mixed> $input Request body.
	 */
	private function validate( array $input ): array {
		return ( new SubmissionValidator() )->validate( $input );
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
	 * The phone number is optional; the service and timeline are filled in.
	 */
	public function test_accepts_a_free_plan_request_without_a_phone(): void {
		$result = $this->validate( $this->plan_request() );

		$this->assertSame( array(), $result['errors'] );
		$this->assertSame( 'local-business', $result['values']['source'] );
		$this->assertSame( array( 'websites' ), $result['values']['services'] );
		$this->assertSame( 'standard', $result['values']['timeline'] );
		$this->assertNull( $result['values']['phone'] );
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
	 * The old priced form's services are refused, so an old price can never be recalculated.
	 */
	public function test_rejects_services_of_the_removed_quote_form(): void {
		$result = $this->validate(
			array(
				'form'      => 'quote',
				'services'  => array( 'lead_system' ),
				'timeline'  => 'standard',
				'full_name' => 'Maria',
				'email'     => 'maria@example.com',
				'message'   => 'Hello',
			)
		);

		$this->assertSame( array( 'services' ), array_keys( $result['errors'] ) );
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
	}
}
