<?php
/**
 * What I sell and what it costs.
 *
 * @package QuoteForm
 */

namespace QuoteForm;

/**
 * Reads catalog.json, the one place prices are written down. The theme, the structured data, and the tests that check
 * the workflow and dashboard copies all use it.
 */
final class Catalog {

	/**
	 * The whole catalog.
	 *
	 * @return array{version: string, currency: string, offers: array<string, array{name: string, amount_cents: ?int, price_basis: string, scope: string, duration: string}>, introductory_main: string, prerequisites: array{website: string, automation: string}, terms: string, ongoing_costs: string}
	 */
	public static function load(): array {
		static $catalog = null;

		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- A file inside this plugin, not a remote address.
		$catalog ??= json_decode( (string) file_get_contents( dirname( __DIR__ ) . '/catalog.json' ), true, 512, JSON_THROW_ON_ERROR );

		return $catalog;
	}

	/**
	 * One offer.
	 *
	 * @param string $key Offer key, such as "main".
	 * @return array{name: string, amount_cents: ?int, price_basis: string, scope: string, duration: string}
	 */
	public static function offer( string $key ): array {
		return self::load()['offers'][ $key ];
	}

	/**
	 * An offer's amount, such as "$1,200". Only for offers that have one.
	 *
	 * @param string $key Offer key.
	 */
	public static function amount( string $key ): string {
		return '$' . number_format( self::offer( $key )['amount_cents'] / 100 );
	}

	/**
	 * An offer's price the way visitors read it: "$1,200", "From $3,500", "$99/month", or "Priced after scoping".
	 *
	 * @param string $key Offer key.
	 */
	public static function price_label( string $key ): string {
		return match ( self::offer( $key )['price_basis'] ) {
			'fixed'   => self::amount( $key ),
			/* translators: %s: starting price, such as $3,500. */
			'minimum' => sprintf( __( 'From %s', 'quote-form' ), self::amount( $key ) ),
			/* translators: %s: monthly price, such as $99. */
			'monthly' => sprintf( __( '%s/month', 'quote-form' ), self::amount( $key ) ),
			'scoped'  => __( 'Priced after scoping', 'quote-form' ),
		};
	}
}
