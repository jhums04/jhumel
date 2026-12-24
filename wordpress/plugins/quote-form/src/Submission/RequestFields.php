<?php
/**
 * Reads text out of a submitted request.
 *
 * @package QuoteForm
 */

namespace QuoteForm\Submission;

/**
 * Anything that is not text reads as empty, so the validators only ever see clean strings.
 */
final class RequestFields {

	/**
	 * Wraps decoded JSON from a form.
	 *
	 * @param array<string, mixed> $input Request body.
	 */
	public function __construct( private array $input ) {
	}

	/**
	 * A single-line field, sanitized.
	 *
	 * @param string $key Field name.
	 */
	public function text( string $key ): string {
		return sanitize_text_field( $this->raw( $key ) );
	}

	/**
	 * A field with several lines, sanitized.
	 *
	 * @param string $key Field name.
	 */
	public function paragraph( string $key ): string {
		return trim( sanitize_textarea_field( $this->raw( $key ) ) );
	}

	/**
	 * Whether a checkbox was ticked.
	 *
	 * @param string $key Field name.
	 */
	public function is_ticked( string $key ): bool {
		return true === ( $this->input[ $key ] ?? null );
	}

	/**
	 * A field's value when it is a string, otherwise an empty string.
	 *
	 * @param string $key Field name.
	 */
	private function raw( string $key ): string {
		return is_string( $this->input[ $key ] ?? null ) ? $this->input[ $key ] : '';
	}
}
