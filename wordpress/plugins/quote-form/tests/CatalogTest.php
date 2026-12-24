<?php
/**
 * Tests for the price catalog.
 *
 * @package QuoteForm
 */

namespace QuoteForm\Tests;

use PHPUnit\Framework\TestCase;
use QuoteForm\Catalog;

/**
 * Checks how prices read, and that every copy of them elsewhere in the repository matches the catalog.
 */
final class CatalogTest extends TestCase {

	private const REPOSITORY_ROOT = __DIR__ . '/../../../..';

	/**
	 * Every offer reads the way it was approved for release jb-2026-12-24.
	 */
	public function test_price_labels(): void {
		$labels = array();
		foreach ( array_keys( Catalog::load()['offers'] ) as $key ) {
			$labels[ $key ] = Catalog::price_label( $key );
		}

		$this->assertSame( 'jb-2026-12-24', Catalog::load()['version'] );
		$this->assertSame(
			array(
				'starter'    => '$1,200',
				'main'       => '$2,400',
				'lead'       => 'From $3,500',
				'automation' => 'From $750',
				'care'       => '$99/month',
				'custom'     => 'Priced after scoping',
			),
			$labels
		);
	}

	/**
	 * An unknown price is empty, never 0, so it cannot be shown as free.
	 */
	public function test_custom_projects_have_no_amount(): void {
		$this->assertNull( Catalog::offer( 'custom' )['amount_cents'] );
	}

	/**
	 * The AI that drafts replies to website requests knows every offer at its current price, and no other price.
	 */
	public function test_lead_intake_instructions_match(): void {
		$workflow = json_decode( $this->read( 'n8n/workflows/lead-intake.json' ), true );
		$nodes    = array_column( $workflow['nodes'], null, 'name' );
		$services = strstr( $nodes['Prepare scoring request']['parameters']['jsCode'], 'const SYSTEM_PROMPT', true );

		foreach ( Catalog::load()['offers'] as $key => $offer ) {
			$this->assertStringContainsString( "  {$key}: '{$offer['name']} (" . lcfirst( Catalog::price_label( $key ) ) . ')', $services );
		}

		preg_match_all( '/\$[\d,]*\d/', $services, $amounts );
		$this->assertSame( array( '$1,200', '$2,400', '$3,500', '$750', '$99' ), array_values( array_unique( $amounts[0] ) ) );
	}

	/**
	 * The dashboard names every offer the same way.
	 */
	public function test_dashboard_labels_match(): void {
		$labels = $this->read( 'dashboard/src/features/leads/serviceLabels.ts' );

		foreach ( Catalog::load()['offers'] as $key => $offer ) {
			$this->assertStringContainsString( "  {$key}: '{$offer['name']}',", $labels );
		}
	}

	/**
	 * Each sample lead asks for one offer, at its current price, or at none when it is priced after scoping.
	 */
	public function test_demo_leads_match(): void {
		$migration = $this->read( 'supabase/migrations/20261224090100_update_demo_leads.sql' );
		preg_match_all( "/'\{(\w+)\}', '(?:standard|rush)',\n.*\n\s+(null|[\d.]+),/", $migration, $leads, PREG_SET_ORDER );

		$this->assertCount( 8, $leads );
		foreach ( $leads as list( , $key, $price ) ) {
			$amount_cents = Catalog::offer( $key )['amount_cents'];
			$this->assertSame( null === $amount_cents ? 'null' : number_format( $amount_cents / 100, 2, '.', '' ), $price );
		}
	}

	/**
	 * Reads a file of this repository.
	 *
	 * @param string $path Path from the repository root.
	 */
	private function read( string $path ): string {
		// phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- A file in this repository, not a remote address.
		return (string) file_get_contents( self::REPOSITORY_ROOT . '/' . $path );
	}
}
