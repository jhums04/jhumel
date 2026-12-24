<?php
/**
 * Field validation for submissions.
 *
 * @package QuoteForm
 */

namespace QuoteForm\Submission;

use QuoteForm\Form\FreePlan;
use QuoteForm\Form\Inquiry;
use QuoteForm\Form\ProjectBrief;

/**
 * Cleans the submitted fields and reports one message per invalid field.
 * Messages match the form's own browser-side checks.
 *
 * The site's form is the project request (InquiryValidator). The two forms it replaced, the project brief and the free
 * plan request, are still accepted, because a visitor may have one open from before the change.
 */
final class SubmissionValidator {

	private const MAX_NAME_LENGTH    = 200;
	private const MAX_PHONE_LENGTH   = 50;
	private const MAX_COMPANY_LENGTH = 200;
	private const MAX_MESSAGE_LENGTH = 5000;
	private const DEFAULT_SOURCE     = 'website';

	/**
	 * Validates decoded JSON from the form.
	 *
	 * @param array<string, mixed> $input Request body.
	 * @return array{values: array{source: string, services: list<string>, timeline: string, full_name: string, email: string, phone: ?string, company: ?string, message: ?string}, errors: array<string, string>}
	 */
	public function validate( array $input ): array {
		if ( Inquiry::FORM_TYPE === ( $input['form'] ?? null ) ) {
			return ( new InquiryValidator() )->validate( $input );
		}

		$errors  = array();
		$is_plan = FreePlan::FORM_TYPE === ( $input['form'] ?? null );

		if ( $is_plan ) {
			$input['services'] = FreePlan::SERVICES;
			$input['timeline'] = FreePlan::TIMELINE;
		}

		$fields   = new RequestFields( $input );
		$services = $this->service_keys( $input['services'] ?? null );
		if ( array() === $services ) {
			$errors['services'] = __( 'Choose at least one thing you need help with.', 'quote-form' );
		} elseif ( array_diff( $services, array_keys( ProjectBrief::services() ) ) !== array() ) {
			$errors['services'] = __( 'Choose services from the list.', 'quote-form' );
		}

		$timeline = $fields->text( 'timeline' );
		if ( ! array_key_exists( $timeline, ProjectBrief::timelines() ) ) {
			$errors['timeline'] = __( 'Choose a timeline.', 'quote-form' );
		}

		$full_name = $fields->text( 'full_name' );
		if ( '' === $full_name ) {
			$errors['full_name'] = __( 'Enter your name.', 'quote-form' );
		} elseif ( mb_strlen( $full_name ) > self::MAX_NAME_LENGTH ) {
			$errors['full_name'] = $this->too_long_message( self::MAX_NAME_LENGTH );
		}

		$email = sanitize_email( $fields->text( 'email' ) );
		if ( ! is_email( $email ) ) {
			$errors['email'] = __( 'Enter an email address like name@example.com.', 'quote-form' );
		}

		$phone = $fields->text( 'phone' );
		if ( mb_strlen( $phone ) > self::MAX_PHONE_LENGTH ) {
			$errors['phone'] = $this->too_long_message( self::MAX_PHONE_LENGTH );
		}

		$company = $fields->text( 'company' );
		if ( $is_plan && '' === $company ) {
			$errors['company'] = __( 'Enter your business name.', 'quote-form' );
		} elseif ( mb_strlen( $company ) > self::MAX_COMPANY_LENGTH ) {
			$errors['company'] = $this->too_long_message( self::MAX_COMPANY_LENGTH );
		}

		$message = $fields->paragraph( 'message' );
		if ( ! $is_plan && '' === $message ) {
			$errors['message'] = __( 'Tell me a little about how the work happens today.', 'quote-form' );
		} elseif ( mb_strlen( $message ) > self::MAX_MESSAGE_LENGTH ) {
			$errors['message'] = $this->too_long_message( self::MAX_MESSAGE_LENGTH );
		}

		return array(
			'values' => array(
				'source'    => $is_plan ? FreePlan::SOURCE : self::DEFAULT_SOURCE,
				'services'  => $services,
				'timeline'  => $timeline,
				'full_name' => $full_name,
				'email'     => $email,
				'phone'     => '' === $phone ? null : $phone,
				'company'   => '' === $company ? null : $company,
				'message'   => '' === $message ? null : $message,
			),
			'errors' => $errors,
		);
	}

	/**
	 * Unique service keys from the submitted list; anything that is not a list of strings counts as empty.
	 *
	 * @param mixed $submitted Submitted services.
	 * @return list<string>
	 */
	private function service_keys( mixed $submitted ): array {
		if ( ! is_array( $submitted ) ) {
			return array();
		}

		$keys = array_map(
			static fn( mixed $key ): string => is_string( $key ) ? sanitize_key( $key ) : '',
			$submitted
		);

		return array_values( array_unique( array_filter( $keys ) ) );
	}

	/**
	 * Message for a field over its length limit.
	 *
	 * @param int $max_length Allowed characters.
	 */
	private function too_long_message( int $max_length ): string {
		/* translators: %d: maximum number of characters. */
		return sprintf( __( 'Use %d characters or fewer.', 'quote-form' ), $max_length );
	}
}
