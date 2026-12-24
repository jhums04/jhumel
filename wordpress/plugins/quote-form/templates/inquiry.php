<?php
/**
 * The private project request. Included by FormShortcode::render(), which supplies $form. Three required answers; the
 * rest sits in a disclosure. The form needs JavaScript for its spam check, so the button works only with it.
 *
 * @package QuoteForm
 *
 * @var array<string, mixed> $form
 */

use QuoteForm\Form\Inquiry;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- Variables are local to FormShortcode::render().

$prefill  = $form['prefill'];
$field_id = static fn( string $field ): string => $form['id'] . '-' . $field;

$print_error_slot = static function ( string $name ) use ( $field_id ): void {
	?>
	<p class="quote-form__error" id="<?php echo esc_attr( $field_id( $name . '-error' ) ); ?>" data-error-for="<?php echo esc_attr( $name ); ?>" hidden></p>
	<?php
};

$print_text_field = static function ( string $name, string $label, int $max_length, string $type = 'text', string $autocomplete = 'off', bool $is_required = false, string $hint = '' ) use ( $field_id, $print_error_slot ): void {
	$described_by = $field_id( $name . '-error' ) . ( '' === $hint ? '' : ' ' . $field_id( $name . '-hint' ) );
	?>
	<div class="quote-form__field">
		<label class="quote-form__label" for="<?php echo esc_attr( $field_id( $name ) ); ?>"><?php echo esc_html( $label ); ?></label>
		<?php if ( '' !== $hint ) : ?>
			<p class="quote-form__hint" id="<?php echo esc_attr( $field_id( $name . '-hint' ) ); ?>"><?php echo esc_html( $hint ); ?></p>
		<?php endif; ?>
		<input class="quote-form__input" type="<?php echo esc_attr( $type ); ?>"<?php echo 'website' === $name ? ' inputmode="url"' : ''; ?> id="<?php echo esc_attr( $field_id( $name ) ); ?>" name="<?php echo esc_attr( $name ); ?>" maxlength="<?php echo (int) $max_length; ?>" autocomplete="<?php echo esc_attr( $autocomplete ); ?>" aria-describedby="<?php echo esc_attr( $described_by ); ?>"<?php echo $is_required ? ' aria-required="true"' : ''; ?>>
		<?php $print_error_slot( $name ); ?>
	</div>
	<?php
};

$print_select = static function ( string $name, string $label, string $empty_label, array $options, string $selected = '', bool $is_required = false ) use ( $field_id, $print_error_slot ): void {
	?>
	<div class="quote-form__field">
		<label class="quote-form__label" for="<?php echo esc_attr( $field_id( $name ) ); ?>"><?php echo esc_html( $label ); ?></label>
		<select class="quote-form__input" id="<?php echo esc_attr( $field_id( $name ) ); ?>" name="<?php echo esc_attr( $name ); ?>" aria-describedby="<?php echo esc_attr( $field_id( $name . '-error' ) ); ?>"<?php echo $is_required ? ' aria-required="true"' : ''; ?>>
			<option value=""><?php echo esc_html( $empty_label ); ?></option>
			<?php foreach ( $options as $key => $option_label ) : ?>
				<option value="<?php echo esc_attr( $key ); ?>"<?php selected( $selected, (string) $key ); ?>><?php echo esc_html( $option_label ); ?></option>
			<?php endforeach; ?>
		</select>
		<?php $print_error_slot( $name ); ?>
	</div>
	<?php
};

$choose_one = __( 'Choose one', 'quote-form' );
?>
<div class="quote-form-wrapper">
	<form class="quote-form" id="<?php echo esc_attr( $form['id'] ); ?>" method="post" data-config="<?php echo esc_attr( wp_json_encode( $form['config'] ) ); ?>" novalidate>
		<input type="hidden" name="organization" value="<?php echo esc_attr( $form['organization'] ); ?>">
		<input type="hidden" name="nonce" value="<?php echo esc_attr( $form['nonce'] ); ?>">
		<input type="hidden" name="page" value="<?php echo esc_attr( $form['page'] ); ?>">

		<div class="quote-form__status" data-role="status" tabindex="-1" hidden></div>

		<div class="quote-form__chosen" data-role="chosen" hidden>
			<div>
				<p data-chosen="trade" hidden><?php esc_html_e( 'Trade', 'quote-form' ); ?>: <b></b></p>
				<p data-chosen="package" hidden><?php esc_html_e( 'Package', 'quote-form' ); ?>: <b></b></p>
				<?php if ( $prefill['is_agency'] ) : ?>
					<p data-role="agency"><b><?php esc_html_e( 'Agency project', 'quote-form' ); ?></b> <button class="quote-form__link" type="button" data-role="remove-agency"><?php esc_html_e( 'Remove', 'quote-form' ); ?><span class="quote-form__visually-hidden"> <?php esc_html_e( 'agency project', 'quote-form' ); ?></span></button></p>
				<?php endif; ?>
			</div>
			<button class="quote-form__link" type="button" data-role="change"><?php esc_html_e( 'Change', 'quote-form' ); ?><span class="quote-form__visually-hidden"> <?php esc_html_e( 'trade or package', 'quote-form' ); ?></span></button>
		</div>

		<div class="quote-form__row">
			<?php $print_text_field( 'full_name', __( 'Your name', 'quote-form' ), 100, 'text', 'name', true ); ?>
			<?php $print_text_field( 'email', __( 'Work email', 'quote-form' ), 254, 'email', 'email', true ); ?>
		</div>

		<?php $print_select( 'need', __( 'What would you like help with?', 'quote-form' ), $choose_one, Inquiry::needs(), $prefill['need'], true ); ?>

		<div class="quote-form__field">
			<label class="quote-form__label" for="<?php echo esc_attr( $field_id( 'message' ) ); ?>"><?php esc_html_e( 'What would you like to change? (optional)', 'quote-form' ); ?></label>
			<p class="quote-form__hint" id="<?php echo esc_attr( $field_id( 'message-hint' ) ); ?>" data-role="message-hint" data-task-hint="<?php esc_attr_e( 'For example, I copy quote requests from email into a spreadsheet.', 'quote-form' ); ?>"><?php esc_html_e( 'For example, I want inspection requests to reach the right crew.', 'quote-form' ); ?></p>
			<textarea class="quote-form__input" id="<?php echo esc_attr( $field_id( 'message' ) ); ?>" name="message" rows="4" maxlength="1500" aria-describedby="<?php echo esc_attr( $field_id( 'message-error' ) . ' ' . $field_id( 'message-hint' ) ); ?>"></textarea>
			<?php $print_error_slot( 'message' ); ?>
		</div>

		<details class="quote-form__details">
			<summary><?php esc_html_e( 'Add business details (optional)', 'quote-form' ); ?></summary>
			<div class="quote-form__details-body">
				<?php
				$print_text_field( 'company', __( 'Business name', 'quote-form' ), 120, 'text', 'organization' );
				$print_text_field( 'website', __( 'Website', 'quote-form' ), 500, 'text', 'url' );
				$print_select( 'trade', __( 'Trade', 'quote-form' ), $choose_one, Inquiry::trades(), $prefill['trade'] );
				$print_text_field( 'service_area', __( 'City or service area', 'quote-form' ), 120 );
				$print_select( 'package', __( 'Which option interests you?', 'quote-form' ), __( 'Help me choose', 'quote-form' ), Inquiry::packages(), $prefill['package'] );
				$print_select( 'size', __( 'How big is your operation?', 'quote-form' ), $choose_one, Inquiry::sizes() );
				?>
				<label class="quote-form__check"><input type="checkbox" name="several_locations"> <?php esc_html_e( 'Several locations', 'quote-form' ); ?></label>
				<?php
				$print_select( 'start', __( 'When would you like to start?', 'quote-form' ), $choose_one, Inquiry::starts() );
				$print_select( 'budget', __( 'What budget do you have in mind? (USD)', 'quote-form' ), $choose_one, Inquiry::budgets() );
				?>
				<div class="quote-form__process" data-role="process">
					<?php
					$private_hint = __( 'Please leave out passwords and customer details.', 'quote-form' );
					$print_text_field( 'tools', __( 'What tools do you use today?', 'quote-form' ), 300, 'text', 'off', false, $private_hint );
					$print_text_field( 'handoff', __( 'Where does the handoff slow down?', 'quote-form' ), 300, 'text', 'off', false, $private_hint );
					?>
				</div>
			</div>
		</details>

		<?php if ( '' !== $form['turnstile_site_key'] ) : ?>
			<div class="cf-turnstile quote-form__turnstile" data-sitekey="<?php echo esc_attr( $form['turnstile_site_key'] ); ?>"></div>
		<?php endif; ?>

		<p class="quote-form__privacy">
			<?php /* translators: %s: site name. */ echo esc_html( sprintf( __( 'This goes privately to %s. Please leave out passwords, payment details and customer records.', 'quote-form' ), get_bloginfo( 'name' ) ) ); ?>
			<?php the_privacy_policy_link(); ?>
		</p>

		<?php // Enabled by the script. Without it the browser would leave the page and lose what was typed. ?>
		<button class="quote-form__submit" type="submit" disabled><?php esc_html_e( 'Send my request', 'quote-form' ); ?></button>

		<noscript>
			<p class="quote-form__noscript"><?php esc_html_e( 'This form needs JavaScript for its spam check. Turn JavaScript on, or send me an email instead.', 'quote-form' ); ?></p>
		</noscript>
	</form>

	<div class="quote-form__success" data-role="success" role="status" tabindex="-1" hidden>
		<p class="quote-form__success-title"><?php esc_html_e( 'I’ve received your request.', 'quote-form' ); ?></p>
		<p><?php esc_html_e( 'I’ll reply by email within one business day.', 'quote-form' ); ?></p>
	</div>
</div>
