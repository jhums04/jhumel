<?php
/**
 * The sample client sites: made-up companies that show a visitor what their own site could be. Each one is a page
 * under /samples/ with the same slug as its trade, its own pattern (patterns/sample-<trade>.php), font, and stylesheet.
 * They share only the parts below. None of them loads this site's own styles.
 *
 * @package Jhumel
 */

/**
 * Every sample site, by trade.
 *
 * @return array<string, array{company: string, name: string, open_label: string, feature: string, font: string, desktop_alt: string, phone_alt: string}>
 */
function jhumel_samples(): array {
	return array(
		'window-cleaning'  => array(
			'company'     => 'Clearline Window Co.',
			'name'        => __( 'Window cleaning', 'jhumel' ),
			'open_label'  => __( 'Open the window cleaning site', 'jhumel' ),
			'feature'     => __( 'Customers count their windows and see a price before they call.', 'jhumel' ),
			'font'        => 'lexend',
			'desktop_alt' => __( 'The sample window cleaning site on a computer: a sunny room with tall, clean windows.', 'jhumel' ),
			'phone_alt'   => __( 'The sample window cleaning site on a phone, with a call button at the bottom.', 'jhumel' ),
		),
		'pressure-washing' => array(
			'company'     => 'Brightstone Pressure Washing',
			'name'        => __( 'Pressure washing', 'jhumel' ),
			'open_label'  => __( 'Open the pressure washing site', 'jhumel' ),
			'feature'     => __( 'Customers drag a line across a driveway to see before and after.', 'jhumel' ),
			'font'        => 'albert-sans',
			'desktop_alt' => __( 'The sample pressure washing site on a computer: a round surface cleaner lifting dirt off concrete.', 'jhumel' ),
			'phone_alt'   => __( 'The sample pressure washing site on a phone, with a call button at the bottom.', 'jhumel' ),
		),
		'roofing'          => array(
			'company'     => 'Tallpine Roofing',
			'name'        => __( 'Roofing', 'jhumel' ),
			'open_label'  => __( 'Open the roofing site', 'jhumel' ),
			'feature'     => __( 'Homeowners tick what they see and learn how soon to call.', 'jhumel' ),
			'font'        => 'archivo',
			'desktop_alt' => __( 'The sample roofing site on a computer: a roofer nailing down a new roof, with inspection and call buttons.', 'jhumel' ),
			'phone_alt'   => __( 'The sample roofing site on a phone, with a call button at the bottom.', 'jhumel' ),
		),
	);
}

/**
 * The trade whose sample site is being viewed, or null on every other page.
 */
function jhumel_current_sample(): ?string {
	return is_page( array_keys( jhumel_samples() ) ) ? get_post()->post_name : null;
}

/**
 * Address of a screenshot of a sample site.
 *
 * @param string $trade  Trade key.
 * @param string $device "desktop" (1600 by 1000) or "phone" (600 by 1232). Add "-small" for half the size.
 */
function jhumel_sample_image( string $trade, string $device ): string {
	return get_theme_file_uri( "assets/images/samples/{$trade}-{$device}.webp" );
}

/**
 * Address of the free plan form, with the trade of the sample the visitor is looking at already picked.
 */
function jhumel_sample_free_plan_url(): string {
	return add_query_arg( 'trade', jhumel_current_sample(), home_url( '/local-business/' ) ) . '#free-plan';
}

/**
 * Prints the bar that says the company is not real and leads back to this site.
 */
function jhumel_print_sample_bar(): void {
	?>
	<aside class="sample-bar" aria-label="<?php esc_attr_e( 'About this sample', 'jhumel' ); ?>">
		<a href="<?php echo esc_url( home_url( '/local-business/#sample' ) ); ?>"><span aria-hidden="true">←</span>&nbsp;<?php esc_html_e( 'All samples', 'jhumel' ); ?></a>
		<p><?php esc_html_e( 'Sample site, not a real company', 'jhumel' ); ?></p>
		<a href="<?php echo esc_url( jhumel_sample_free_plan_url() ); ?>"><?php esc_html_e( 'Get one like this', 'jhumel' ); ?></a>
	</aside>
	<?php
}

/**
 * Prints the call button that stays at the bottom of a phone's screen.
 */
function jhumel_print_sample_call_bar(): void {
	?>
	<aside class="call-bar" aria-label="<?php esc_attr_e( 'Call us', 'jhumel' ); ?>">
		<a href="tel:+15555550100"><?php esc_html_e( 'Call (555) 555-0100', 'jhumel' ); ?></a>
	</aside>
	<?php
}

/**
 * Prints a short note to the business owner looking at the sample, where their own proof would go.
 *
 * @param string $text What belongs there.
 */
function jhumel_print_sample_note( string $text ): void {
	printf( '<p class="sample-note"><strong>%1$s</strong> %2$s</p>', esc_html__( 'On your site:', 'jhumel' ), esc_html( $text ) );
}

/**
 * Prints one photo at two sizes, so phones download the small one.
 *
 * @param string $name   File name in assets/images/samples, without "-small" or the extension.
 * @param string $alt    What the photo shows.
 * @param int[]  $size   Width and height of the large file.
 * @param int    $small  Width of the small file.
 * @param string $sizes  The "sizes" attribute.
 * @param bool   $is_hero Whether it is the first thing people see, so it loads at once.
 */
function jhumel_print_sample_photo( string $name, string $alt, array $size, int $small, string $sizes, bool $is_hero = false ): void {
	printf(
		'<img src="%1$s" srcset="%2$s %3$dw, %1$s %4$dw" sizes="%5$s" width="%4$d" height="%6$d" alt="%7$s" decoding="async" %8$s>',
		esc_url( get_theme_file_uri( "assets/images/samples/{$name}.webp" ) ),
		esc_url( get_theme_file_uri( "assets/images/samples/{$name}-small.webp" ) ),
		(int) $small,
		(int) $size[0],
		esc_attr( $sizes ),
		(int) $size[1],
		esc_attr( $alt ),
		$is_hero ? 'fetchpriority="high"' : 'loading="lazy"'
	);
}

/**
 * Prints the quote form: two questions with choices, a name, then a phone with the alert the owner would get. It runs
 * only in the browser (assets/js/sample-quote.js) and sends nothing.
 *
 * @param array{title: string, intro: string, questions: array<string, string[]>, from: string, summary: string} $quote The questions
 *        with their choices, who the alert is from, and the alert's text (1: name, 2 and 3: the two answers).
 */
function jhumel_print_sample_quote_form( array $quote ): void {
	?>
	<section id="quote" class="quote" data-quote>
		<div class="quote__intro">
			<h2><?php echo esc_html( $quote['title'] ); ?></h2>
			<p><?php echo esc_html( $quote['intro'] ); ?></p>
			<p class="quote__safe"><?php esc_html_e( 'This is a sample form. It runs only in your browser: nothing is sent and nothing is saved.', 'jhumel' ); ?></p>
		</div>
		<div class="quote__stage">
			<form class="quote__form" data-role="form" novalidate>
				<?php /* translators: 1: number of this question, 2: number of questions. */ ?>
				<p class="quote__progress" data-role="progress" data-template="<?php esc_attr_e( 'Question %1$s of %2$s', 'jhumel' ); ?>" data-needs-script></p>
				<?php foreach ( array_keys( $quote['questions'] ) as $index => $question ) : ?>
					<fieldset data-quote-step tabindex="-1">
						<legend><?php echo esc_html( $question ); ?></legend>
						<div class="choices">
							<?php foreach ( $quote['questions'][ $question ] as $choice_index => $choice ) : ?>
								<label class="choice"><input type="radio" name="question-<?php echo (int) $index; ?>" value="<?php echo esc_attr( $choice ); ?>"<?php checked( 0, $choice_index ); ?>><span><?php echo esc_html( $choice ); ?></span></label>
							<?php endforeach; ?>
						</div>
					</fieldset>
				<?php endforeach; ?>
				<fieldset data-quote-step tabindex="-1">
					<legend><?php esc_html_e( 'Who should we ask for?', 'jhumel' ); ?></legend>
					<label for="contact-name"><?php esc_html_e( 'Your name', 'jhumel' ); ?></label>
					<input id="contact-name" type="text" name="contact" autocomplete="off" maxlength="40" aria-describedby="contact-error">
					<p class="quote__error" id="contact-error" data-role="error" hidden><?php esc_html_e( 'Enter a name. Any name works for this sample.', 'jhumel' ); ?></p>
				</fieldset>
				<div class="quote__buttons" data-needs-script>
					<button type="button" class="back" data-role="back" hidden><?php esc_html_e( 'Back', 'jhumel' ); ?></button>
					<button type="submit" class="btn" data-role="next" data-next-label="<?php esc_attr_e( 'Next', 'jhumel' ); ?>" data-send-label="<?php esc_attr_e( 'Send my request', 'jhumel' ); ?>"><?php esc_html_e( 'Next', 'jhumel' ); ?></button>
				</div>
				<noscript><p><?php esc_html_e( 'This sample form needs JavaScript to play its demo.', 'jhumel' ); ?></p></noscript>
			</form>
			<div class="quote__result" data-role="result" tabindex="-1" hidden>
				<div class="owner-phone" data-role="phone">
					<p class="owner-phone__time" aria-hidden="true">10:42</p>
					<div class="owner-phone__alert">
						<p class="owner-phone__from"><?php echo esc_html( $quote['from'] ); ?> <span><?php esc_html_e( 'now', 'jhumel' ); ?></span></p>
						<p class="owner-phone__title"><?php esc_html_e( 'New quote request', 'jhumel' ); ?></p>
						<p data-role="summary" data-template="<?php echo esc_attr( $quote['summary'] ); ?>"></p>
					</div>
				</div>
				<div>
					<h3><?php esc_html_e( 'This is what the owner sees', 'jhumel' ); ?></h3>
					<p><?php esc_html_e( 'On a real site, this alert reaches your phone seconds after a customer taps send. Nothing was sent just now.', 'jhumel' ); ?></p>
					<a class="btn" href="<?php echo esc_url( jhumel_sample_free_plan_url() ); ?>"><?php esc_html_e( 'Get one like this', 'jhumel' ); ?></a>
					<button type="button" class="back" data-role="again"><?php esc_html_e( 'Try it again', 'jhumel' ); ?></button>
				</div>
			</div>
		</div>
	</section>
	<?php
}
