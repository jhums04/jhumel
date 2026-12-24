<?php
/**
 * The choices on the project brief, which Inquiry replaced.
 *
 * @package QuoteForm
 */

namespace QuoteForm\Form;

/**
 * The brief asks what kind of help is needed and a timeline, with no price calculator and no budget question:
 * scope is agreed on the call, so the brief stays open. Keys are what gets stored and sent to n8n. No page shows it
 * any more, but briefs from pages opened before the change are still accepted.
 */
final class ProjectBrief {

	public const FORM_TYPE = 'brief';

	/**
	 * What the visitor can ask for, by key.
	 *
	 * @return array<string, string>
	 */
	public static function services(): array {
		return array(
			'websites'        => __( 'A website', 'quote-form' ),
			'automation_ai'   => __( 'Less repetitive work', 'quote-form' ),
			'systems_crm'     => __( 'Track customers and jobs', 'quote-form' ),
			'integrations'    => __( 'Connect my apps', 'quote-form' ),
			'dashboards'      => __( 'See my numbers', 'quote-form' ),
			'solution_design' => __( 'Help deciding what I need', 'quote-form' ),
			'other'           => __( 'Something else', 'quote-form' ),
		);
	}

	/**
	 * Timelines, using the same keys as the quote form so n8n and the dashboard treat both alike.
	 *
	 * @return array<string, string>
	 */
	public static function timelines(): array {
		return array(
			'rush'     => __( 'As soon as possible', 'quote-form' ),
			'standard' => __( 'No rush', 'quote-form' ),
		);
	}
}
