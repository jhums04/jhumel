<?php
/**
 * The free plan request for local businesses. Included by FormShortcode::render() with type="plan", which supplies
 * $form. One short screen that shares the quote form's script, endpoint, spam check, and delivery.
 *
 * @package QuoteForm
 *
 * @var array<string, mixed> $form
 */

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Variables are local to FormShortcode::render().

$field_id = static fn( string $field ): string => $form['id'] . '-' . $field;

$error_slot = static function ( string $field ) use ( $field_id ): void {
	?>
	<p class="quote-form__error" id="<?php echo esc_attr( $field_id( $field . '-error' ) ); ?>" hidden><span class="quote-form__visually-hidden"><?php esc_html_e( 'Error:', 'quote-form' ); ?></span> <span data-role="error-message"></span></p>
	<?php
};

$text_field = static function ( string $name, string $label, string $type, string $autocomplete ) use ( $field_id, $error_slot ): void {
	?>
	<div class="quote-form__field">
		<label class="quote-form__label" for="<?php echo esc_attr( $field_id( $name ) ); ?>"><?php echo esc_html( $label ); ?></label>
		<input class="quote-form__input" type="<?php echo esc_attr( $type ); ?>" id="<?php echo esc_attr( $field_id( $name ) ); ?>" name="<?php echo esc_attr( $name ); ?>" autocomplete="<?php echo esc_attr( $autocomplete ); ?>" aria-required="true" aria-describedby="<?php echo esc_attr( $field_id( $name . '-error' ) ); ?>">
		<?php $error_slot( $name ); ?>
	</div>
	<?php
};
?>
<div class="quote-form-wrapper">
	<form class="quote-form quote-form--plan" id="<?php echo esc_attr( $form['id'] ); ?>" data-config="<?php echo esc_attr( wp_json_encode( $form['config'] ) ); ?>" novalidate>
		<input type="hidden" name="organization" value="<?php echo esc_attr( $form['organization'] ); ?>">
		<input type="hidden" name="nonce" value="<?php echo esc_attr( $form['nonce'] ); ?>">

		<div class="quote-form__row">
			<?php $text_field( 'full_name', __( 'Your name', 'quote-form' ), 'text', 'name' ); ?>
			<?php $text_field( 'company', __( 'Business name', 'quote-form' ), 'text', 'organization' ); ?>
		</div>

		<div class="quote-form__row">
			<?php $text_field( 'email', __( 'Email', 'quote-form' ), 'email', 'email' ); ?>

			<div class="quote-form__field">
				<label class="quote-form__label" for="<?php echo esc_attr( $field_id( 'phone' ) ); ?>">
					<?php esc_html_e( 'Phone', 'quote-form' ); ?> <span class="quote-form__optional"><?php esc_html_e( '(optional)', 'quote-form' ); ?></span>
				</label>
				<input class="quote-form__input" type="tel" id="<?php echo esc_attr( $field_id( 'phone' ) ); ?>" name="phone" autocomplete="tel">
			</div>
		</div>

		<div class="quote-form__field">
			<label class="quote-form__label" for="<?php echo esc_attr( $field_id( 'message' ) ); ?>">
				<?php esc_html_e( 'What do you need?', 'quote-form' ); ?> <span class="quote-form__optional"><?php esc_html_e( '(optional)', 'quote-form' ); ?></span>
			</label>
			<textarea class="quote-form__input" id="<?php echo esc_attr( $field_id( 'message' ) ); ?>" name="message" rows="4" aria-describedby="<?php echo esc_attr( $field_id( 'message-error' ) ); ?>"></textarea>
			<?php $error_slot( 'message' ); ?>
		</div>

		<?php if ( '' !== $form['turnstile_site_key'] ) : ?>
			<div class="cf-turnstile quote-form__turnstile" data-sitekey="<?php echo esc_attr( $form['turnstile_site_key'] ); ?>"></div>
		<?php endif; ?>

		<p class="quote-form__status" data-role="status" role="alert" hidden></p>

		<button class="quote-form__submit" type="submit"><?php esc_html_e( 'Get my free plan', 'quote-form' ); ?></button>

		<noscript>
			<p class="quote-form__noscript"><?php esc_html_e( 'This form needs JavaScript for its spam check. Turn JavaScript on, or send me an email instead.', 'quote-form' ); ?></p>
		</noscript>
	</form>

	<div class="quote-form__success" data-role="success" role="status" tabindex="-1" hidden>
		<p class="quote-form__success-title"><?php esc_html_e( 'Got it', 'quote-form' ); ?></p>
		<p><?php echo esc_html( $form['success_message'] ); ?></p>
		<button class="quote-form__again" type="button" data-role="send-another"><?php esc_html_e( 'Send another request', 'quote-form' ); ?></button>
	</div>
</div>
