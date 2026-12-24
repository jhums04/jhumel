<?php
/**
 * Tests for the private project request.
 *
 * @package QuoteForm
 */

namespace QuoteForm\Tests;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use QuoteForm\Catalog;
use QuoteForm\Form\Inquiry;
use QuoteForm\Submission\SubmissionValidator;

/**
 * Checks the three required answers, what the optional ones turn into, and what a link may fill in.
 */
final class InquiryValidatorTest extends TestCase {

	/**
	 * Validates a request with only the required answers, plus any changes.
	 *
	 * @param array<string, mixed> $changes Fields to add or replace.
	 */
	private function validate( array $changes = array() ): array {
		return ( new SubmissionValidator() )->validate(
			array_merge(
				array(
					'form'      => 'inquiry',
					'page'      => 'home',
					'full_name' => 'Dana Reed',
					'email'     => 'dana@example.com',
					'need'      => 'unsure',
				),
				$changes
			)
		);
	}

	/**
	 * Name, email, and need are enough.
	 */
	public function test_three_answers_are_enough(): void {
		$result = $this->validate();

		$this->assertSame( array(), $result['errors'] );
		$this->assertSame( array( 'solution_design' ), $result['values']['services'] );
		$this->assertSame( 'standard', $result['values']['timeline'] );
		$this->assertNull( $result['values']['company'] );
		$this->assertSame( "(No message written.)\n\nFrom the form:\nHelp with: I’m not sure yet\nPage: Home", $result['values']['message'] );
	}

	/**
	 * Each required answer has its own message.
	 */
	public function test_reports_each_missing_answer(): void {
		$result = $this->validate(
			array(
				'full_name' => ' ',
				'email'     => 'dana',
				'need'      => '',
			)
		);

		$this->assertSame(
			array(
				'full_name' => 'Enter your name.',
				'email'     => 'Enter an email address I can reply to.',
				'need'      => 'Choose what you need, or select “I’m not sure yet”.',
			),
			$result['errors']
		);
	}

	/**
	 * Optional answers reach the owner as readable lines.
	 */
	public function test_details_travel_under_the_message(): void {
		$result = $this->validate(
			array(
				'page'              => 'websites',
				'need'              => 'crews',
				'message'           => "Jobs get lost.\nTwice a week.",
				'package'           => 'custom',
				'trade'             => 'roofing',
				'website'           => 'http://example.com/roof',
				'size'              => 'two_to_five',
				'several_locations' => true,
				'start'             => 'soon',
				'budget'            => '5000_plus',
				'tools'             => 'Google Sheets',
			)
		);

		$this->assertSame( 'local-business', $result['values']['source'] );
		$this->assertSame( 'rush', $result['values']['timeline'] );
		$this->assertSame(
			"Jobs get lost.\nTwice a week.\n\nFrom the form:\nHelp with: Coordinating crews or locations\nPackage: Custom project\nTrade: Roofing\nWebsite: https://example.com/roof\nSize: 2 to 5 crews\nSeveral locations: Yes\nStart: As soon as practical\nBudget (USD): $5,000 or more\nTools today: Google Sheets\nPage: Websites",
			$result['values']['message']
		);
	}

	/**
	 * Website addresses and what they become. Null means refused.
	 *
	 * @return array<string, array{string, ?string}>
	 */
	public static function website_addresses(): array {
		return array(
			'bare domain' => array( 'example.com', 'https://example.com' ),
			'port'        => array( 'example.com:8080/a', 'https://example.com:8080/a' ),
			'script'      => array( 'javascript:alert(1)', null ),
			'file'        => array( 'ftp://example.com', null ),
			'email link'  => array( 'mailto:dana@example.com', null ),
			'words'       => array( 'not yet', null ),
			'no dot'      => array( 'localhost', null ),
		);
	}

	/**
	 * Bare domains work, and other kinds of links are refused.
	 *
	 * @param string  $address  What the visitor typed.
	 * @param ?string $expected Saved address.
	 */
	#[DataProvider( 'website_addresses' )]
	public function test_website_address( string $address, ?string $expected ): void {
		$result = $this->validate( array( 'website' => $address ) );

		if ( null === $expected ) {
			$this->assertSame( array( 'website' ), array_keys( $result['errors'] ) );
		} else {
			$this->assertStringContainsString( "Website: {$expected}\n", $result['values']['message'] );
		}
	}

	/**
	 * Made-up options and overlong text are refused, never saved.
	 */
	public function test_refuses_unknown_options_and_long_text(): void {
		$result = $this->validate(
			array(
				'package'   => 'main-for-100',
				'budget'    => array( '5000_plus' ),
				'full_name' => str_repeat( 'a', 101 ),
				'tools'     => str_repeat( 'a', 301 ),
			)
		);

		$this->assertSame( array( 'full_name', 'tools', 'package' ), array_keys( $result['errors'] ) );
	}

	/**
	 * A package that does not fit the need is left out.
	 */
	public function test_leaves_out_a_conflicting_package(): void {
		$result = $this->validate(
			array(
				'need'    => 'care',
				'package' => 'main',
			)
		);

		$this->assertStringNotContainsString( 'Package', $result['values']['message'] );
	}

	/**
	 * Every offer in the catalog can be chosen, and every need has a service key.
	 */
	public function test_choices_cover_the_catalog(): void {
		$this->assertSame( array_keys( Catalog::load()['offers'] ), array_keys( Inquiry::PACKAGE_NEEDS ) );
		$this->assertSame( array_keys( Inquiry::needs() ), array_keys( Inquiry::SERVICE_KEYS ) );
	}

	/**
	 * Links and what they fill in: default need, query, then the expected need, package, trade, and agency label.
	 *
	 * @return array<string, array{string, array<string, mixed>, array{string, string, string, bool}}>
	 */
	public static function links(): array {
		return array(
			'nothing'          => array( '', array(), array( '', '', '', false ) ),
			'page default'     => array( 'task', array(), array( 'task', '', '', false ) ),
			'lead'             => array( '', array( 'need' => 'lead' ), array( 'requests', 'lead', '', false ) ),
			'crews'            => array( '', array( 'need' => 'crews' ), array( 'crews', '', '', false ) ),
			'agency'           => array( 'task', array( 'need' => 'agency' ), array( 'other', '', '', true ) ),
			'package on trade' => array(
				'website',
				array(
					'trade'   => 'roofing',
					'package' => 'main',
				),
				array( 'website', 'main', 'roofing', false ),
			),
			'tampered'         => array(
				'',
				array(
					'need'    => '<script>',
					'package' => array( 'main' ),
					'trade'   => 'banking',
				),
				array( '', '', '', false ),
			),
		);
	}

	/**
	 * Only known keys fill anything in.
	 *
	 * @param string               $default_need The page's own need.
	 * @param array<string, mixed> $query        Query parameters.
	 * @param array                $expected     Expected result.
	 */
	#[DataProvider( 'links' )]
	public function test_prefill( string $default_need, array $query, array $expected ): void {
		$this->assertSame( $expected, array_values( Inquiry::prefill( $default_need, $query ) ) );
	}
}
