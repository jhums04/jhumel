<?php
/**
 * The [quote_form] shortcode.
 *
 * @package QuoteForm
 */

namespace QuoteForm\Form;

use QuoteForm\Settings\Settings;

/**
 * Renders the quote form and loads its assets only on pages that use it.
 */
final class FormShortcode {

	public const TAG = 'quote_form';

	private const ASSET_HANDLE     = 'quote-form';
	private const TURNSTILE_SCRIPT = 'https://challenges.cloudflare.com/turnstile/v0/api.js';

	/**
	 * Creates the shortcode.
	 *
	 * @param Settings $settings    Saved settings, for the Turnstile site key.
	 * @param string   $plugin_file Path to quote-form.php, used to build asset URLs.
	 */
	public function __construct(
		private Settings $settings,
		private string $plugin_file
	) {
	}

	/**
	 * Registers the stylesheet and script so render() can enqueue them on demand.
	 */
	public function register_assets(): void {
		wp_register_style(
			self::ASSET_HANDLE,
			plugins_url( 'assets/css/quote-form.css', $this->plugin_file ),
			array(),
			$this->asset_version( 'assets/css/quote-form.css' )
		);

		wp_register_script(
			self::ASSET_HANDLE,
			plugins_url( 'assets/js/quote-form.js', $this->plugin_file ),
			array(),
			$this->asset_version( 'assets/js/quote-form.js' ),
			array( 'strategy' => 'defer' )
		);
	}

	/**
	 * Renders [quote_form organization="..." page="home" need="" contact_email="..."]. "need" is what the page is about,
	 * filled in unless the visitor followed a link that says otherwise.
	 *
	 * @param array<string, string>|string $attributes Shortcode attributes; WordPress passes '' when there are none.
	 */
	public function render( array|string $attributes ): string {
		$attributes = shortcode_atts(
			array(
				'organization'  => '',
				'page'          => '',
				'need'          => '',
				'contact_email' => '',
			),
			$attributes,
			self::TAG
		);

		$organization = sanitize_key( $attributes['organization'] );

		if ( '' === $organization ) {
			return current_user_can( 'manage_options' )
				? '<p>' . esc_html__( 'Quote form: add an organization to the shortcode, for example [quote_form organization="my-company"].', 'quote-form' ) . '</p>'
				: '';
		}

		wp_enqueue_style( self::ASSET_HANDLE );
		wp_enqueue_script( self::ASSET_HANDLE );

		$form = array(
			'id'                 => 'inquiry-' . $organization,
			'organization'       => $organization,
			'page'               => $attributes['page'],
			'nonce'              => wp_create_nonce( 'quote_form_submit_' . $organization ),
			// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- It only fills in answers, from a fixed list.
			'prefill'            => Inquiry::prefill( $attributes['need'], wp_unslash( $_GET ) ),
			'turnstile_site_key' => $this->settings->all()['turnstile_site_key'],
			'config'             => array(
				'endpoint'        => rest_url( 'quote-form/v1/submissions' ),
				// Keeps logged-in users logged in for the request, so the organization nonce still matches.
				'restNonce'       => wp_create_nonce( 'wp_rest' ),
				// The script loads Turnstile itself, only when a form nears the screen, so visitors who never reach a
				// form never download it (about 230 KB per widget).
				'turnstileScript' => self::TURNSTILE_SCRIPT,
				'formType'        => Inquiry::FORM_TYPE,
				'packageNeeds'    => Inquiry::PACKAGE_NEEDS,
				'messages'        => $this->script_messages( $attributes['contact_email'] ),
			),
		);

		ob_start();
		require dirname( $this->plugin_file ) . '/templates/inquiry.php';
		return (string) ob_get_clean();
	}

	/**
	 * Text the script shows, kept here so it can be translated like the rest of the form.
	 *
	 * @param string $contact_email Where to write when the form does not work, or ''.
	 * @return array<string, string>
	 */
	private function script_messages( string $contact_email ): array {
		return array(
			'nameRequired'     => __( 'Enter your name.', 'quote-form' ),
			'emailInvalid'     => __( 'Enter an email address I can reply to.', 'quote-form' ),
			'needRequired'     => __( 'Choose what you need, or select “I’m not sure yet”.', 'quote-form' ),
			'turnstilePending' => __( 'Please finish the verification and try again.', 'quote-form' ),
			'sending'          => __( 'Sending…', 'quote-form' ),
			'sendFailed'       => '' === $contact_email
				? __( 'I couldn’t confirm your request. Please try again.', 'quote-form' )
				/* translators: %s: email address. */
				: sprintf( __( 'I couldn’t confirm your request. Please try again or email %s.', 'quote-form' ), $contact_email ),
		);
	}

	/**
	 * Cache-busting version from the file's last change.
	 *
	 * @param string $relative_path Path inside the plugin folder.
	 */
	private function asset_version( string $relative_path ): string {
		return (string) filemtime( dirname( $this->plugin_file ) . '/' . $relative_path );
	}
}
