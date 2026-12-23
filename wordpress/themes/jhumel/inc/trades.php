<?php
/**
 * The example quote request for each kind of business. The heroes show one, and visitors to /local-business/ can pick
 * their own trade. An emailed link can pick it too: /local-business/?trade=pressure-washing.
 *
 * @package Jhumel
 */

/**
 * Shown until a visitor picks a trade.
 */
const JHUMEL_DEFAULT_TRADE = 'window-cleaning';

/**
 * Every trade, by the key used in the address.
 *
 * @return array<string, array{name: string, owners: string, place: string, job: string, alert: string}>
 */
function jhumel_trades(): array {
	return array(
		'window-cleaning'  => array(
			'name'   => __( 'Window cleaning', 'jhumel' ),
			'owners' => __( 'window cleaners', 'jhumel' ),
			'place'  => __( 'Two-story house', 'jhumel' ),
			'job'    => __( '18 windows', 'jhumel' ),
			'alert'  => __( 'Maria, two-story house, 18 windows. Free this Friday.', 'jhumel' ),
		),
		'roofing'          => array(
			'name'   => __( 'Roofing', 'jhumel' ),
			'owners' => __( 'roofers', 'jhumel' ),
			'place'  => __( 'Two-story house', 'jhumel' ),
			'job'    => __( 'Leaking roof', 'jhumel' ),
			'alert'  => __( 'Maria, two-story house, leaking roof. Free this Friday.', 'jhumel' ),
		),
		'pressure-washing' => array(
			'name'   => __( 'Pressure washing', 'jhumel' ),
			'owners' => __( 'pressure washers', 'jhumel' ),
			'place'  => __( 'One-story house', 'jhumel' ),
			'job'    => __( 'Driveway and deck', 'jhumel' ),
			'alert'  => __( 'Maria, one-story house, driveway and deck. Free this Friday.', 'jhumel' ),
		),
		'landscaping'      => array(
			'name'   => __( 'Landscaping', 'jhumel' ),
			'owners' => __( 'landscapers', 'jhumel' ),
			'place'  => __( 'Front and back yard', 'jhumel' ),
			'job'    => __( 'Weekly mowing', 'jhumel' ),
			'alert'  => __( 'Maria, front and back yard, weekly mowing. Free this Friday.', 'jhumel' ),
		),
		'plumbing'         => array(
			'name'   => __( 'Plumbing', 'jhumel' ),
			'owners' => __( 'plumbers', 'jhumel' ),
			'place'  => __( 'Apartment', 'jhumel' ),
			'job'    => __( 'Leaking kitchen sink', 'jhumel' ),
			'alert'  => __( 'Maria, apartment, leaking kitchen sink. Free this Friday.', 'jhumel' ),
		),
		'house-cleaning'   => array(
			'name'   => __( 'House cleaning', 'jhumel' ),
			'owners' => __( 'house cleaners', 'jhumel' ),
			'place'  => __( 'Three bedrooms', 'jhumel' ),
			'job'    => __( 'Every two weeks', 'jhumel' ),
			'alert'  => __( 'Maria, three bedrooms, every two weeks. Free this Friday.', 'jhumel' ),
		),
	);
}

/**
 * The trade picked in the address, or null when there is none or it is unknown.
 */
function jhumel_chosen_trade(): ?string {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- It only picks which example is shown.
	$trade = isset( $_GET['trade'] ) ? sanitize_key( wp_unslash( $_GET['trade'] ) ) : '';

	return isset( jhumel_trades()[ $trade ] ) ? $trade : null;
}

/**
 * The first line on /local-business/, for one trade or for all of them.
 *
 * @param string|null $trade Trade key.
 */
function jhumel_local_business_lead( ?string $trade ): string {
	if ( null === $trade ) {
		return __( 'I build simple, fast websites for window cleaners, roofers, pressure washers, and every other local service business.', 'jhumel' );
	}

	/* translators: %s: who the websites are for, such as "roofers". */
	return sprintf( __( 'I build simple, fast websites for %s and other local service businesses.', 'jhumel' ), jhumel_trades()[ $trade ]['owners'] );
}

/**
 * Where the hero of /local-business/ leads: the sample site for the picked trade, or the list of samples when there is
 * none.
 *
 * @param string|null $trade Trade key.
 * @return array{url: string, label: string}
 */
function jhumel_sample_link( ?string $trade ): array {
	$sample = jhumel_samples()[ $trade ] ?? null;

	if ( null === $sample ) {
		return array(
			'url'   => '#sample',
			'label' => __( 'See sample sites', 'jhumel' ),
		);
	}

	return array(
		'url'   => jhumel_page_url( "samples/{$trade}", '#sample' ),
		'label' => $sample['open_label'],
	);
}
