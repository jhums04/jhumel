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
 * @return array<string, array{company: string, name: string, open_label: string, summary: string, action: string, font: string}>
 */
function jhumel_samples(): array {
	return array(
		'roofing'          => array(
			'company'    => 'Tallpine Roofing',
			'name'       => __( 'Roofing', 'jhumel' ),
			'open_label' => __( 'Open the roofing sample', 'jhumel' ),
			'summary'    => __( 'Describe a leak and request an inspection.', 'jhumel' ),
			'action'     => __( 'Choose a roof problem and see the request an owner would receive.', 'jhumel' ),
			'font'       => 'archivo',
		),
		'pressure-washing' => array(
			'company'    => 'Brightstone Pressure Washing',
			'name'       => __( 'Pressure washing', 'jhumel' ),
			'open_label' => __( 'Open the pressure washing sample', 'jhumel' ),
			'summary'    => __( 'Compare a driveway before and after washing.', 'jhumel' ),
			'action'     => __( 'Move the slider to compare a driveway, then try a quote request.', 'jhumel' ),
			'font'       => 'albert-sans',
		),
		'window-cleaning'  => array(
			'company'    => 'Clearline Window Co.',
			'name'       => __( 'Window cleaning', 'jhumel' ),
			'open_label' => __( 'Open the window cleaning sample', 'jhumel' ),
			'summary'    => __( 'Count windows and see a sample price.', 'jhumel' ),
			'action'     => __( 'Count the windows and see how a sample price changes.', 'jhumel' ),
			'font'       => 'lexend',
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
	<a class="skip-link" href="#home"><?php esc_html_e( 'Skip to content', 'jhumel' ); ?></a>
	<aside class="sample-bar" aria-label="<?php esc_attr_e( 'About this sample', 'jhumel' ); ?>">
		<a href="<?php echo esc_url( home_url( '/local-business/#sample' ) ); ?>"><?php esc_html_e( 'All samples', 'jhumel' ); ?></a>
		<p><?php esc_html_e( 'Fictional sample. No real booking.', 'jhumel' ); ?></p>
		<a href="<?php echo esc_url( jhumel_sample_free_plan_url() ); ?>"><?php esc_html_e( 'Get a free plan', 'jhumel' ); ?></a>
	</aside>
	<?php
}

/**
 * Prints a button that explains what a call button would do. The company has no phone, so nothing here opens a dialer.
 *
 * @param string $css_class Class for the button.
 */
function jhumel_print_call_preview_button( string $css_class ): void {
	printf( '<button type="button" class="%1$s" data-preview-call data-needs-script>%2$s</button>', esc_attr( $css_class ), esc_html__( 'Preview a call', 'jhumel' ) );
}

/**
 * Prints the call button that stays at the bottom of a phone's screen, and the message every call button opens.
 */
function jhumel_print_sample_call_bar(): void {
	?>
	<aside class="call-bar" aria-label="<?php esc_attr_e( 'Call button', 'jhumel' ); ?>">
		<?php jhumel_print_call_preview_button( '' ); ?>
	</aside>
	<dialog class="call-preview" aria-labelledby="call-preview-text" data-call-preview>
		<p id="call-preview-text"><?php esc_html_e( 'On your site, this would open the dialer with your business number.', 'jhumel' ); ?></p>
		<form method="dialog"><button class="btn"><?php esc_html_e( 'Close', 'jhumel' ); ?></button></form>
	</dialog>
	<?php
}

/**
 * Prints the sample sites as linked pictures, each with one line on what to try.
 *
 * @param string|null $first_trade The visitor's own trade, shown first.
 * @param string      $text_key    Which line to show: "summary" or "action".
 */
function jhumel_print_sample_list( ?string $first_trade, string $text_key ): void {
	$samples = array_merge( array_intersect_key( jhumel_samples(), array( (string) $first_trade => true ) ), jhumel_samples() );
	?>
	<ul class="samples">
		<?php foreach ( $samples as $trade => $sample ) : ?>
			<li>
				<a href="<?php echo esc_url( jhumel_page_url( "samples/{$trade}", '#' ) ); ?>">
					<span class="samples__screens">
						<span class="frame"><img src="<?php echo esc_url( jhumel_sample_image( $trade, 'desktop-small' ) ); ?>" alt="" width="800" height="500" loading="lazy" decoding="async"></span>
						<span class="phone"><span class="phone__screen"><img src="<?php echo esc_url( jhumel_sample_image( $trade, 'phone-small' ) ); ?>" alt="" width="300" height="616" loading="lazy" decoding="async"></span></span>
					</span>
					<span class="samples__name"><?php echo esc_html( $sample['name'] ); ?></span>
				</a>
				<p><?php echo esc_html( $sample[ $text_key ] ); ?></p>
			</li>
		<?php endforeach; ?>
	</ul>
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
 * Prints the quote form: two questions and an area, then a phone with the alert the owner would get. It runs only in the
 * browser (assets/js/sample-quote.js) and sends nothing. Anything ticked elsewhere on the page with data-quote-detail is
 * added to the alert.
 *
 * @param array{title: string, intro: string, questions: array<string, array<string, string>>, areas: string[], from: string} $quote The
 *        questions, each choice with its words in the alert, the towns, and who the alert is from.
 */
function jhumel_print_sample_quote_form( array $quote ): void {
	$steps = $quote['questions'] + array( __( 'Which area is the job in?', 'jhumel' ) => array_combine( $quote['areas'], $quote['areas'] ) );
	?>
	<section id="quote" class="quote" data-quote>
		<div class="quote__intro">
			<h2><?php echo esc_html( $quote['title'] ); ?></h2>
			<p><?php echo esc_html( $quote['intro'] ); ?></p>
			<p class="quote__safe"><?php esc_html_e( 'This example stays in your browser. Use the sample details. Nothing is sent or saved.', 'jhumel' ); ?></p>
		</div>
		<div class="quote__stage">
			<form class="quote__form" data-role="form" novalidate>
				<?php /* translators: 1: number of this question, 2: number of questions. */ ?>
				<p class="quote__progress" data-role="progress" data-template="<?php esc_attr_e( 'Question %1$s of %2$s', 'jhumel' ); ?>" data-needs-script></p>
				<?php foreach ( array_keys( $steps ) as $index => $question ) : ?>
					<?php $is_area = count( $steps ) - 1 === $index; ?>
					<fieldset data-quote-step tabindex="-1" aria-describedby="quote-error-<?php echo (int) $index; ?>">
						<legend><?php echo esc_html( $question ); ?></legend>
						<div class="choices">
							<?php foreach ( $steps[ $question ] as $choice => $alert_words ) : ?>
								<label class="choice"><input type="radio" name="question-<?php echo (int) $index; ?>" value="<?php echo esc_attr( $alert_words ); ?>"><span><?php echo esc_html( $choice ); ?></span></label>
							<?php endforeach; ?>
						</div>
						<?php if ( $is_area ) : ?>
							<p class="quote__customer"><?php esc_html_e( 'Sample customer', 'jhumel' ); ?> · <b><?php esc_html_e( 'Maria', 'jhumel' ); ?></b></p>
						<?php endif; ?>
						<p class="quote__error" id="quote-error-<?php echo (int) $index; ?>" role="alert" data-role="error" data-message="<?php echo esc_attr( $is_area ? __( 'Choose a sample area.', 'jhumel' ) : __( 'Choose an option to see the next step.', 'jhumel' ) ); ?>"></p>
					</fieldset>
				<?php endforeach; ?>
				<div class="quote__buttons" data-needs-script>
					<button type="button" class="back" data-role="back" hidden><?php esc_html_e( 'Back', 'jhumel' ); ?></button>
					<button type="submit" class="btn" data-role="next" data-next-label="<?php esc_attr_e( 'Next', 'jhumel' ); ?>" data-send-label="<?php esc_attr_e( 'Show the owner’s alert', 'jhumel' ); ?>"><?php esc_html_e( 'Next', 'jhumel' ); ?></button>
				</div>
				<noscript><p><?php esc_html_e( 'This example needs JavaScript. You can still ask for a free plan with the link at the top.', 'jhumel' ); ?></p></noscript>
			</form>
			<div class="quote__result" data-role="result" tabindex="-1" role="group" aria-labelledby="quote-result-title" hidden>
				<div class="owner-phone">
					<p class="owner-phone__time" aria-hidden="true">10:42</p>
					<div class="owner-phone__alert">
						<p class="owner-phone__from"><?php echo esc_html( $quote['from'] ); ?> <span><?php esc_html_e( 'now', 'jhumel' ); ?></span></p>
						<p class="owner-phone__title"><?php esc_html_e( 'New quote request', 'jhumel' ); ?></p>
						<p data-role="summary" data-customer="<?php esc_attr_e( 'Maria', 'jhumel' ); ?>"></p>
					</div>
				</div>
				<div>
					<h3 id="quote-result-title"><?php esc_html_e( 'Here’s what the owner would see.', 'jhumel' ); ?></h3>
					<p><?php esc_html_e( 'This was a sample. Want a form like this for your business?', 'jhumel' ); ?></p>
					<a class="btn" href="<?php echo esc_url( jhumel_sample_free_plan_url() ); ?>"><?php esc_html_e( 'Get a free plan', 'jhumel' ); ?></a>
					<button type="button" class="back" data-role="again"><?php esc_html_e( 'Start again', 'jhumel' ); ?></button>
				</div>
			</div>
		</div>
	</section>
	<?php
}
