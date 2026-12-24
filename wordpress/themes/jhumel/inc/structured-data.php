<?php
/**
 * Facts for search engines, as JSON-LD. Everything here is also visible on the page it describes.
 *
 * @package Jhumel
 */

use QuoteForm\Catalog;

add_action( 'wp_head', 'jhumel_output_structured_data' );

/**
 * Prints the current page's structured data, if it has any.
 */
function jhumel_output_structured_data(): void {
	$data = jhumel_structured_data();

	if ( null === $data ) {
		return;
	}

	wp_print_inline_script_tag(
		wp_json_encode( array( '@context' => 'https://schema.org' ) + $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ),
		array( 'type' => 'application/ld+json' )
	);
}

/**
 * The current page's structured data, or null for pages that have none.
 *
 * @return array<string, mixed>|null
 */
function jhumel_structured_data(): ?array {
	if ( is_front_page() ) {
		return array(
			'@type' => 'WebSite',
			'name'  => __( 'Jhumel Builds', 'jhumel' ),
			'url'   => home_url( '/' ),
		);
	}

	if ( is_page( 'local-business' ) ) {
		return jhumel_service_data(
			__( 'Websites for local service businesses', 'jhumel' ),
			array( 'starter', 'main', 'lead' )
		);
	}

	if ( is_page( 'automation' ) ) {
		return jhumel_service_data(
			__( 'Small business automation', 'jhumel' ),
			array( 'automation', 'lead' )
		);
	}

	if ( is_page( 'lead-engine' ) ) {
		return jhumel_project_trail_data( 'Lead Engine' );
	}

	if ( is_page( 'serviceops' ) ) {
		return jhumel_project_trail_data( 'ServiceOps' );
	}

	return null;
}

/**
 * One offer and its price in US dollars.
 *
 * @param string $key Offer key in the plugin's catalog.json.
 * @return array<string, mixed>
 */
function jhumel_offer_data( string $key ): array {
	$offer        = Catalog::offer( $key );
	$price_field  = 'fixed' === $offer['price_basis'] ? 'price' : 'minPrice';
	$whole_amount = intdiv( $offer['amount_cents'], 100 );

	return array(
		'@type'              => 'Offer',
		'name'               => $offer['name'],
		'priceSpecification' => array(
			'@type'         => 'PriceSpecification',
			'priceCurrency' => Catalog::load()['currency'],
			$price_field    => $whole_amount,
		),
	);
}

/**
 * A service and what it costs.
 *
 * @param string   $name       What the service is.
 * @param string[] $offer_keys Offer keys in the plugin's catalog.json.
 * @return array<string, mixed>
 */
function jhumel_service_data( string $name, array $offer_keys ): array {
	return array(
		'@type'       => 'Service',
		'name'        => $name,
		'description' => jhumel_current_page_description()['description'],
		'url'         => get_permalink(),
		'provider'    => array(
			'@type' => 'Organization',
			'name'  => __( 'Jhumel Builds', 'jhumel' ),
			'url'   => home_url( '/' ),
		),
		'offers'      => array_map( 'jhumel_offer_data', $offer_keys ),
	);
}

/**
 * The trail that jhumel_print_project_trail() shows on a project page.
 *
 * @param string $project Project name.
 * @return array<string, mixed>
 */
function jhumel_project_trail_data( string $project ): array {
	$trail = array(
		__( 'Home', 'jhumel' ) => home_url( '/' ),
		__( 'Examples', 'jhumel' ) => home_url( '/#work' ),
		$project               => get_permalink(),
	);
	$items = array();

	foreach ( $trail as $name => $address ) {
		$items[] = array(
			'@type'    => 'ListItem',
			'position' => count( $items ) + 1,
			'name'     => $name,
			'item'     => $address,
		);
	}

	return array(
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $items,
	);
}
