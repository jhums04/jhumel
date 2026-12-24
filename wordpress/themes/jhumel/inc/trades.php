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
 * @return array<string, array{name: string, place: string, job: string, alert: string}>
 */
function jhumel_trades(): array {
	return array(
		'roofing'          => array(
			'name'  => __( 'Roofing', 'jhumel' ),
			'place' => __( 'Two-story house', 'jhumel' ),
			'job'   => __( 'Leaking roof', 'jhumel' ),
			'alert' => __( 'Maria · Two-story house · Leaking roof · Available Friday', 'jhumel' ),
		),
		'pressure-washing' => array(
			'name'  => __( 'Pressure washing', 'jhumel' ),
			'place' => __( 'One-story house', 'jhumel' ),
			'job'   => __( 'Driveway and deck', 'jhumel' ),
			'alert' => __( 'Maria · One-story house · Driveway and deck · Available Friday', 'jhumel' ),
		),
		'window-cleaning'  => array(
			'name'  => __( 'Window cleaning', 'jhumel' ),
			'place' => __( 'Two-story house', 'jhumel' ),
			'job'   => __( '18 windows', 'jhumel' ),
			'alert' => __( 'Maria · Two-story house · 18 windows · Available Friday', 'jhumel' ),
		),
		'landscaping'      => array(
			'name'  => __( 'Landscaping', 'jhumel' ),
			'place' => __( 'Front and back yard', 'jhumel' ),
			'job'   => __( 'Weekly mowing', 'jhumel' ),
			'alert' => __( 'Maria · Front and back yard · Weekly mowing · Available Friday', 'jhumel' ),
		),
		'plumbing'         => array(
			'name'  => __( 'Plumbing', 'jhumel' ),
			'place' => __( 'Apartment', 'jhumel' ),
			'job'   => __( 'Leaking kitchen sink', 'jhumel' ),
			'alert' => __( 'Maria · Apartment · Leaking kitchen sink · Available Friday', 'jhumel' ),
		),
		'house-cleaning'   => array(
			'name'  => __( 'House cleaning', 'jhumel' ),
			'place' => __( 'Three bedrooms', 'jhumel' ),
			'job'   => __( 'Every two weeks', 'jhumel' ),
			'alert' => __( 'Maria · Three bedrooms · Every two weeks · Available Friday', 'jhumel' ),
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
 * Heading above the form on /local-business/. Trades with a sample site get their own.
 *
 * @param string|null $trade Trade key.
 */
function jhumel_plan_title( ?string $trade ): string {
	return match ( $trade ) {
		'roofing'          => __( 'Your roofing website plan', 'jhumel' ),
		'pressure-washing' => __( 'Your pressure washing website plan', 'jhumel' ),
		'window-cleaning'  => __( 'Your window cleaning website plan', 'jhumel' ),
		default            => __( 'Get a free plan', 'jhumel' ),
	};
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
