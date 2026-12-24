<?php
/**
 * The questions and choices on the private project request form.
 *
 * @package QuoteForm
 */

namespace QuoteForm\Form;

use QuoteForm\Catalog;

/**
 * Three required answers and optional details. A link can fill in what the visitor already chose, but only with the
 * keys listed here, so an address can never add an offer or a price.
 */
final class Inquiry {

	public const FORM_TYPE = 'inquiry';

	/**
	 * What the visitor wants help with.
	 *
	 * @return array<string, string>
	 */
	public static function needs(): array {
		return array(
			'website'  => __( 'A website', 'quote-form' ),
			'requests' => __( 'Tracking quote requests', 'quote-form' ),
			'task'     => __( 'One repetitive task', 'quote-form' ),
			'crews'    => __( 'Coordinating crews or locations', 'quote-form' ),
			'care'     => __( 'Monthly care', 'quote-form' ),
			'other'    => __( 'Something else', 'quote-form' ),
			'unsure'   => __( 'I’m not sure yet', 'quote-form' ),
		);
	}

	/**
	 * The service key each need is saved under. n8n and the dashboard already know these.
	 */
	public const SERVICE_KEYS = array(
		'website'  => 'websites',
		'requests' => 'systems_crm',
		'task'     => 'automation_ai',
		'crews'    => 'systems_crm',
		'care'     => 'care',
		'other'    => 'other',
		'unsure'   => 'solution_design',
	);

	/**
	 * The needs each package answers. The first is filled in when a visitor chooses the package.
	 */
	public const PACKAGE_NEEDS = array(
		'starter'    => array( 'website' ),
		'main'       => array( 'website' ),
		'lead'       => array( 'requests' ),
		'automation' => array( 'task' ),
		'care'       => array( 'care' ),
		'custom'     => array( 'other', 'crews' ),
	);

	/**
	 * Packages, named as in catalog.json.
	 *
	 * @return array<string, string>
	 */
	public static function packages(): array {
		return array_map( static fn( array $offer ): string => $offer['name'], Catalog::load()['offers'] );
	}

	/**
	 * Trades.
	 *
	 * @return array<string, string>
	 */
	public static function trades(): array {
		return array(
			'roofing'          => __( 'Roofing', 'quote-form' ),
			'pressure-washing' => __( 'Pressure washing', 'quote-form' ),
			'window-cleaning'  => __( 'Window cleaning', 'quote-form' ),
			'landscaping'      => __( 'Landscaping', 'quote-form' ),
			'plumbing'         => __( 'Plumbing', 'quote-form' ),
			'house-cleaning'   => __( 'House cleaning', 'quote-form' ),
			'other'            => __( 'Other', 'quote-form' ),
		);
	}

	/**
	 * Size of the business.
	 *
	 * @return array<string, string>
	 */
	public static function sizes(): array {
		return array(
			'solo'        => __( 'Just me', 'quote-form' ),
			'one_crew'    => __( 'One crew', 'quote-form' ),
			'two_to_five' => __( '2 to 5 crews', 'quote-form' ),
			'six_plus'    => __( '6 or more crews', 'quote-form' ),
			'other'       => __( 'Other or unsure', 'quote-form' ),
		);
	}

	/**
	 * When they would like to start.
	 *
	 * @return array<string, string>
	 */
	public static function starts(): array {
		return array(
			'soon'      => __( 'As soon as practical', 'quote-form' ),
			'month'     => __( 'Within a month', 'quote-form' ),
			'quarter'   => __( 'In 1 to 3 months', 'quote-form' ),
			'later'     => __( 'Later', 'quote-form' ),
			'exploring' => __( 'Just exploring', 'quote-form' ),
		);
	}

	/**
	 * Budgets in US dollars. The steps follow the prices in catalog.json.
	 *
	 * @return array<string, string>
	 */
	public static function budgets(): array {
		return array(
			'under_1200' => __( 'Under $1,200', 'quote-form' ),
			'1200_2399'  => __( '$1,200 to $2,399', 'quote-form' ),
			'2400_3499'  => __( '$2,400 to $3,499', 'quote-form' ),
			'3500_4999'  => __( '$3,500 to $4,999', 'quote-form' ),
			'5000_plus'  => __( '$5,000 or more', 'quote-form' ),
			'unsure'     => __( 'Help me decide', 'quote-form' ),
		);
	}

	/**
	 * Pages the form can be on. Set in the shortcode and checked again on the server.
	 *
	 * @return array<string, string>
	 */
	public static function pages(): array {
		return array(
			'home'       => __( 'Home', 'quote-form' ),
			'websites'   => __( 'Websites', 'quote-form' ),
			'automation' => __( 'Automation', 'quote-form' ),
		);
	}

	/**
	 * What to fill in for a visitor, from the page's own default and the address they followed. Unknown keys are
	 * ignored.
	 *
	 * @param string               $default_need Need or package the page is about, or ''.
	 * @param array<string, mixed> $query        Query parameters: need, package, and trade.
	 * @return array{need: string, package: string, trade: string, is_agency: bool}
	 */
	public static function prefill( string $default_need, array $query ): array {
		$read = static fn( string $key ): string => is_string( $query[ $key ] ?? null ) ? sanitize_key( $query[ $key ] ) : '';

		$need      = $read( 'need' );
		$package   = $read( 'package' );
		$trade     = $read( 'trade' );
		$is_agency = 'agency' === $need;

		// ?need= also accepts a package, as in /?need=lead.
		if ( ! isset( self::PACKAGE_NEEDS[ $package ] ) ) {
			$package = isset( self::PACKAGE_NEEDS[ $need ] ) ? $need : '';
		}
		if ( '' !== $package ) {
			$need = self::PACKAGE_NEEDS[ $package ][0];
		} elseif ( $is_agency ) {
			$need = 'other';
		} elseif ( ! isset( self::needs()[ $need ] ) ) {
			$need = $default_need;
		}

		return array(
			'need'      => $need,
			'package'   => $package,
			'trade'     => isset( self::trades()[ $trade ] ) ? $trade : '',
			'is_agency' => $is_agency,
		);
	}
}
