<?php
/**
 * Field validation for the private project request.
 *
 * @package QuoteForm
 */

namespace QuoteForm\Submission;

use QuoteForm\Form\FreePlan;
use QuoteForm\Form\Inquiry;

/**
 * Cleans the submitted fields and reports one message per invalid field. The optional answers have no columns of their
 * own in the lead database, so they travel as labelled lines under the visitor's message.
 */
final class InquiryValidator {

	private const MAX_LENGTHS = array(
		'full_name'    => 100,
		'email'        => 254,
		'message'      => 1500,
		'company'      => 120,
		'service_area' => 120,
		'website'      => 500,
		'tools'        => 300,
		'handoff'      => 300,
	);

	/**
	 * Validates decoded JSON from the form.
	 *
	 * @param array<string, mixed> $input Request body.
	 * @return array{values: array{source: string, services: list<string>, timeline: string, full_name: string, email: string, phone: ?string, company: ?string, message: ?string}, errors: array<string, string>}
	 */
	public function validate( array $input ): array {
		$fields = new RequestFields( $input );
		$errors = array();
		$texts  = array();

		foreach ( self::MAX_LENGTHS as $name => $max_length ) {
			$texts[ $name ] = 'message' === $name ? $fields->paragraph( $name ) : $fields->text( $name );
			if ( mb_strlen( $texts[ $name ] ) > $max_length ) {
				/* translators: %d: maximum number of characters. */
				$errors[ $name ] = sprintf( __( 'Use %d characters or fewer.', 'quote-form' ), $max_length );
			}
		}

		if ( '' === $texts['full_name'] ) {
			$errors['full_name'] = __( 'Enter your name.', 'quote-form' );
		}
		if ( ! isset( $errors['email'] ) && ! is_email( $texts['email'] ) ) {
			$errors['email'] = __( 'Enter an email address I can reply to.', 'quote-form' );
		}

		$need = $fields->text( 'need' );
		if ( ! isset( Inquiry::needs()[ $need ] ) ) {
			$errors['need'] = __( 'Choose what you need, or select “I’m not sure yet”.', 'quote-form' );
		}

		$website = self::https_address( $texts['website'] );
		if ( null === $website && ! isset( $errors['website'] ) ) {
			$errors['website'] = __( 'Enter a website address like example.com.', 'quote-form' );
		}

		$choices = array(
			'trade'   => Inquiry::trades(),
			'package' => Inquiry::packages(),
			'size'    => Inquiry::sizes(),
			'start'   => Inquiry::starts(),
			'budget'  => Inquiry::budgets(),
		);
		$chosen  = array();
		foreach ( $choices as $name => $options ) {
			$key = $fields->text( $name );
			if ( '' !== $key && ! isset( $options[ $key ] ) ) {
				$errors[ $name ] = __( 'Choose an option from the list.', 'quote-form' );
			}
			$chosen[ $name ] = $options[ $key ] ?? '';
		}

		if ( array() !== $errors ) {
			return array(
				'values' => array(),
				'errors' => $errors,
			);
		}

		// The form clears a package that does not fit the need. This covers a request that did not come from the form.
		if ( ! in_array( $need, Inquiry::PACKAGE_NEEDS[ $fields->text( 'package' ) ] ?? array(), true ) ) {
			$chosen['package'] = '';
		}

		$page    = $fields->text( 'page' );
		$details = array(
			__( 'Help with', 'quote-form' )         => Inquiry::needs()[ $need ],
			__( 'Package', 'quote-form' )           => $chosen['package'],
			__( 'Project type', 'quote-form' )      => $fields->is_ticked( 'is_agency' ) ? __( 'Agency project', 'quote-form' ) : '',
			__( 'Trade', 'quote-form' )             => $chosen['trade'],
			__( 'Website', 'quote-form' )           => $website,
			__( 'Service area', 'quote-form' )      => $texts['service_area'],
			__( 'Size', 'quote-form' )              => $chosen['size'],
			__( 'Several locations', 'quote-form' ) => $fields->is_ticked( 'several_locations' ) ? __( 'Yes', 'quote-form' ) : '',
			__( 'Start', 'quote-form' )             => $chosen['start'],
			__( 'Budget (USD)', 'quote-form' )      => $chosen['budget'],
			__( 'Tools today', 'quote-form' )       => $texts['tools'],
			__( 'Slow handoff', 'quote-form' )      => $texts['handoff'],
			__( 'Page', 'quote-form' )              => Inquiry::pages()[ $page ] ?? '',
		);

		return array(
			'values' => array(
				'source'    => 'websites' === $page ? FreePlan::SOURCE : 'website',
				'services'  => array( Inquiry::SERVICE_KEYS[ $need ] ),
				'timeline'  => 'soon' === $fields->text( 'start' ) ? 'rush' : 'standard',
				'full_name' => $texts['full_name'],
				'email'     => $texts['email'],
				'phone'     => null,
				'company'   => '' === $texts['company'] ? null : $texts['company'],
				'message'   => self::message_with_details( $texts['message'], $details ),
			),
			'errors' => array(),
		);
	}

	/**
	 * The visitor's words first, then one line for each detail they gave.
	 *
	 * @param string                $message What the visitor wrote, or ''.
	 * @param array<string, string> $details Values by label. Empty ones are left out.
	 */
	private static function message_with_details( string $message, array $details ): string {
		$lines = array( '' === $message ? __( '(No message written.)', 'quote-form' ) : $message, '', __( 'From the form:', 'quote-form' ) );

		foreach ( array_filter( $details ) as $label => $value ) {
			$lines[] = "{$label}: {$value}";
		}

		return implode( "\n", $lines );
	}

	/**
	 * A website address with https in front, '' when none was given, or null when it is not a web address.
	 *
	 * @param string $address What the visitor typed, such as "example.com".
	 */
	private static function https_address( string $address ): ?string {
		if ( '' === $address ) {
			return '';
		}

		$without_scheme = preg_replace( '#^https?://#i', '', $address );
		$url            = 'https://' . $without_scheme;
		$host           = (string) parse_url( $url, PHP_URL_HOST ); // phpcs:ignore WordPress.WP.AlternativeFunctions.parse_url_parse_url -- The tests run without WordPress, and PHP 8.1 parses this the same way.

		$is_web_address = ! preg_match( '#^[a-z][a-z0-9+.\-]*:(?!\d)#i', $without_scheme )
			&& str_contains( $host, '.' )
			&& false !== filter_var( $url, FILTER_VALIDATE_URL );

		return $is_web_address ? $url : null;
	}
}
