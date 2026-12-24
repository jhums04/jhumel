<?php
/**
 * The plugin's saved settings.
 *
 * @package QuoteForm
 */

namespace QuoteForm\Settings;

/**
 * Reads the quote_form_settings option and supplies its defaults.
 */
final class Settings {

	public const OPTION_NAME = 'quote_form_settings';

	/**
	 * Values used before anything is saved. Prices are not a setting: they live in catalog.json, and a price list saved
	 * by an older version is ignored.
	 *
	 * @return array{webhook_url: string, webhook_secret: string, turnstile_site_key: string, turnstile_secret_key: string}
	 */
	public static function defaults(): array {
		return array(
			'webhook_url'          => '',
			'webhook_secret'       => '',
			'turnstile_site_key'   => '',
			'turnstile_secret_key' => '',
		);
	}

	/**
	 * All saved settings, with defaults for anything not saved yet.
	 *
	 * @return array{webhook_url: string, webhook_secret: string, turnstile_site_key: string, turnstile_secret_key: string}
	 */
	public function all(): array {
		return wp_parse_args( get_option( self::OPTION_NAME, array() ), self::defaults() );
	}
}
