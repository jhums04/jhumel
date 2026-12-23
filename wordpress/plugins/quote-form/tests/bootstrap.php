<?php
/**
 * Loads the plugin's classes and simple stand-ins for the few WordPress functions they call,
 * so the tests run without WordPress.
 *
 * @package QuoteForm
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals, WordPress.WP.AlternativeFunctions, Squiz.Commenting.FunctionComment.Missing -- Stand-ins must have WordPress's own names.

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

function __( string $text ): string {
	return $text;
}

function sanitize_text_field( string $text ): string {
	return trim( (string) preg_replace( '/\s+/', ' ', strip_tags( $text ) ) );
}

function sanitize_textarea_field( string $text ): string {
	return trim( strip_tags( $text ) );
}

function sanitize_key( string $key ): string {
	return (string) preg_replace( '/[^a-z0-9_\-]/', '', strtolower( $key ) );
}

function sanitize_email( string $email ): string {
	return trim( $email );
}

function is_email( string $email ): string|false {
	return filter_var( $email, FILTER_VALIDATE_EMAIL );
}

function get_option( string $name, mixed $fallback = false ): mixed {
	return $fallback;
}

function wp_parse_args( array $values, array $defaults ): array {
	return array_merge( $defaults, $values );
}
