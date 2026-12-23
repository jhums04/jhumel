<?php
/**
 * Pieces of markup that more than one pattern prints.
 *
 * @package Jhumel
 */

/**
 * The site's public email address.
 */
const JHUMEL_EMAIL = 'hello@bongancisojhumel.com';

/**
 * Prints a mailto link to the public email address.
 */
function jhumel_print_email_link(): void {
	printf( '<a href="%1$s">%2$s</a>', esc_url( 'mailto:' . JHUMEL_EMAIL ), esc_html( JHUMEL_EMAIL ) );
}

/**
 * Prints the wall with sunlight falling through a window: the background behind the hero, one project, and the forms.
 */
function jhumel_print_window_light(): void {
	echo '<div class="window-light" aria-hidden="true"><div class="window-light__panes"></div></div>';
}

/**
 * Prints an arrow drawn in the text's color.
 */
function jhumel_print_arrow(): void {
	echo '<svg class="arrow" viewBox="0 0 24 16" width="24" height="16" aria-hidden="true"><path d="M1 8h20M15 2l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
}

/**
 * Prints a phone's lock screen with a new quote request on it.
 */
function jhumel_print_lock_screen_phone(): void {
	?>
	<div class="phone" data-phone>
		<div class="phone__screen phone__screen--lock">
			<span class="phone__camera"></span>
			<p class="phone__clock"><span><?php esc_html_e( 'Tuesday', 'jhumel' ); ?></span><b>10:42</b></p>
			<?php jhumel_print_phone_alert( __( 'New quote request', 'jhumel' ), jhumel_trades()[ JHUMEL_DEFAULT_TRADE ]['alert'], __( 'Call Maria', 'jhumel' ) ); ?>
		</div>
	</div>
	<?php
}

/**
 * Prints the alert an owner gets on their phone.
 *
 * @param string $title  First line.
 * @param string $text   What the customer asked for.
 * @param string $action What the owner can do from the alert.
 */
function jhumel_print_phone_alert( string $title, string $text, string $action ): void {
	?>
	<div class="phone-alert" data-phone-alert>
		<p class="phone-alert__from"><i></i><?php esc_html_e( 'Your website', 'jhumel' ); ?><em><?php esc_html_e( 'now', 'jhumel' ); ?></em></p>
		<p class="phone-alert__title"><?php echo esc_html( $title ); ?></p>
		<p data-role="alert-text"><?php echo esc_html( $text ); ?></p>
		<p class="phone-alert__action"><?php echo esc_html( $action ); ?></p>
	</div>
	<?php
}

/**
 * One screenshot: the image, and the words that go with it.
 *
 * @param string $file    File in assets/images.
 * @param int    $width   Width of the file, so the browser reserves the space before it loads.
 * @param int    $height  Height of the file.
 * @param string $alt     What the screenshot shows, for screen readers.
 * @param string $caption Caption in the viewer: what it does for the business.
 * @return array<string, string|int>
 */
function jhumel_screenshot( string $file, int $width, int $height, string $alt, string $caption ): array {
	return array(
		'file'    => $file,
		'width'   => $width,
		'height'  => $height,
		'alt'     => $alt,
		'caption' => $caption,
	);
}

/**
 * Prints a screenshot that assets/js/gallery.js opens in the page's viewer. Without JavaScript the link opens the
 * image. It must sit inside a [data-gallery] element.
 *
 * @param array<string, string|int> $shot Screenshot from jhumel_screenshot().
 */
function jhumel_print_screenshot_link( array $shot ): void {
	$url = get_theme_file_uri( 'assets/images/' . $shot['file'] );

	printf(
		'<a class="frame" href="%1$s" data-caption="%2$s"><img src="%1$s" alt="%3$s" width="%4$d" height="%5$d" loading="lazy" decoding="async"></a>',
		esc_url( $url ),
		esc_attr( $shot['caption'] ),
		esc_attr( $shot['alt'] ),
		(int) $shot['width'],
		(int) $shot['height']
	);
}

/**
 * Prints the full-screen viewer that screenshot links open in. One per page.
 */
function jhumel_print_screenshot_viewer(): void {
	?>
	<?php /* translators: 1: number of the screenshot shown, 2: number of screenshots. The script fills them in. */ ?>
	<dialog class="lightbox" aria-label="<?php esc_attr_e( 'Screenshots', 'jhumel' ); ?>" data-counter="<?php esc_attr_e( '%1$s of %2$s', 'jhumel' ); ?>" data-lightbox>
		<div class="lightbox__bar">
			<p class="lightbox__counter" data-role="counter"></p>
			<button class="lightbox__button" type="button" data-role="close"><?php esc_html_e( 'Close', 'jhumel' ); ?></button>
		</div>
		<figure class="lightbox__figure">
			<img class="lightbox__image" src="" alt="" draggable="false" data-role="image">
			<figcaption class="lightbox__caption" data-role="caption"></figcaption>
		</figure>
		<button class="lightbox__button lightbox__nav lightbox__nav--previous" type="button" data-role="previous"><span aria-hidden="true">←</span> <?php esc_html_e( 'Previous', 'jhumel' ); ?></button>
		<button class="lightbox__button lightbox__nav lightbox__nav--next" type="button" data-role="next"><?php esc_html_e( 'Next', 'jhumel' ); ?> <span aria-hidden="true">→</span></button>
	</dialog>
	<?php
}

/**
 * Prints one automation as a line of steps.
 *
 * @param array{name: string, steps: list<string>} $flow Automation.
 */
function jhumel_print_flow( array $flow ): void {
	?>
	<div class="flow">
		<h3><?php echo esc_html( $flow['name'] ); ?></h3>
		<ol>
			<?php foreach ( $flow['steps'] as $step ) : ?>
				<li><?php echo esc_html( $step ); ?></li>
			<?php endforeach; ?>
		</ol>
	</div>
	<?php
}

/**
 * Prints the contact section with the project brief.
 *
 * @param string $title Heading.
 * @param string $intro What the visitor gets back.
 */
function jhumel_print_contact( string $title, string $intro ): void {
	?>
	<section id="contact" class="section contact">
		<?php jhumel_print_window_light(); ?>
		<div class="wrap">
			<div class="contact__text">
				<h2><?php echo esc_html( $title ); ?></h2>
				<p class="section__intro"><?php echo esc_html( $intro ); ?></p>
				<div class="contact__details">
					<p><?php esc_html_e( 'I reply within one business day.', 'jhumel' ); ?></p>
					<p><?php esc_html_e( 'Prefer email?', 'jhumel' ); ?> <?php jhumel_print_email_link(); ?></p>
				</div>
			</div>
			<div class="form-card">
				<?php
				// Patterns are not passed through the shortcode filter, so the form is rendered here directly.
				echo do_shortcode( '[quote_form organization="jhumel" type="brief" success_message="Thanks, your brief is in. I read every one myself and will reply within one business day."]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the shortcode escapes its own output.
				?>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Prints where a project page sits in the site. The same trail is in the page's structured data (inc/pages.php).
 *
 * @param string $project Project name.
 */
function jhumel_print_project_trail( string $project ): void {
	?>
	<nav class="trail" aria-label="<?php esc_attr_e( 'Breadcrumb', 'jhumel' ); ?>">
		<ol>
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'jhumel' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/#work' ) ); ?>"><?php esc_html_e( 'Work', 'jhumel' ); ?></a></li>
			<li aria-current="page"><?php echo esc_html( $project ); ?></li>
		</ol>
	</nav>
	<?php
}

/**
 * Prints a project's technical details and what would be improved next.
 *
 * @param array<string, string> $details      Part of the system => how it is built.
 * @param string[]              $improvements What comes next.
 */
function jhumel_print_project_details( array $details, array $improvements ): void {
	?>
	<section class="section details">
		<div class="wrap">
			<div>
				<h2><?php esc_html_e( 'Technical details', 'jhumel' ); ?></h2>
				<dl>
					<?php foreach ( $details as $part => $description ) : ?>
						<div><dt><?php echo esc_html( $part ); ?></dt><dd><?php echo esc_html( $description ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
			</div>
			<div>
				<h2><?php esc_html_e( 'What I’d improve next', 'jhumel' ); ?></h2>
				<ul>
					<?php foreach ( $improvements as $improvement ) : ?>
						<li><?php echo esc_html( $improvement ); ?></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Prints the end of a project page: one way to get in touch and one other project to look at.
 *
 * @param string $other_url   Address of the other project.
 * @param string $other_label Link text for it.
 */
function jhumel_print_project_end( string $other_url, string $other_label ): void {
	?>
	<section class="section project-end">
		<?php jhumel_print_window_light(); ?>
		<div class="wrap">
			<h2><?php esc_html_e( 'Need something like this?', 'jhumel' ); ?></h2>
			<p class="section__intro"><?php esc_html_e( 'Tell me how the work happens today. I’ll write back within one business day with what I’d build and what it would cost.', 'jhumel' ); ?></p>
			<div class="actions">
				<a class="button" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Start a project', 'jhumel' ); ?></a>
				<a class="link" href="<?php echo esc_url( $other_url ); ?>"><?php echo esc_html( $other_label ); ?></a>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Prints the website packages and the terms that go with them.
 *
 * @param string $form_url Where the button on the main package leads.
 */
function jhumel_print_website_prices( string $form_url ): void {
	$packages = array(
		array(
			'name'    => __( 'Starter', 'jhumel' ),
			'price'   => '$900',
			'from'    => '',
			'summary' => __( 'A simple page that gets you called.', 'jhumel' ),
			'items'   => array( __( 'One page', 'jhumel' ), __( 'Tap-to-call button', 'jhumel' ), __( 'Quote request form', 'jhumel' ) ),
			'is_main' => false,
		),
		array(
			'name'    => __( 'Main', 'jhumel' ),
			'price'   => '$1,500',
			'from'    => '',
			'summary' => __( 'What I’d suggest for most local businesses.', 'jhumel' ),
			'items'   => array( __( '3 to 5 pages', 'jhumel' ), __( 'Quote form with instant phone alerts', 'jhumel' ), __( 'Google Business Profile setup', 'jhumel' ) ),
			'is_main' => true,
		),
		array(
			'name'    => __( 'Lead system', 'jhumel' ),
			'price'   => '$2,500',
			'from'    => __( 'from', 'jhumel' ),
			'summary' => __( 'For when requests come in faster than you can track them.', 'jhumel' ),
			'items'   => array( __( 'A website', 'jhumel' ), __( 'Every request tracked in one list', 'jhumel' ), __( 'Automatic follow-up', 'jhumel' ) ),
			'is_main' => false,
		),
	);
	?>
		<div class="packages">
			<?php foreach ( $packages as $package ) : ?>
				<article class="package<?php echo $package['is_main'] ? ' package--main' : ''; ?>">
					<h3><?php echo esc_html( $package['name'] ); ?></h3>
					<p class="package__price">
					<?php
					if ( '' !== $package['from'] ) :
						?>
						<span><?php echo esc_html( $package['from'] ); ?></span> <?php endif; ?><?php echo esc_html( $package['price'] ); ?></p>
					<p><?php echo esc_html( $package['summary'] ); ?></p>
					<ul>
						<?php foreach ( $package['items'] as $item ) : ?>
							<li><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
					<?php if ( $package['is_main'] ) : ?>
						<a class="button" href="<?php echo esc_url( $form_url ); ?>"><?php esc_html_e( 'Get a free plan', 'jhumel' ); ?></a>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
		<dl class="terms">
			<div><dt><?php esc_html_e( 'Monthly care, if you want it', 'jhumel' ); ?></dt><dd><?php esc_html_e( '$79 a month for hosting, backups, and small edits. It’s optional.', 'jhumel' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'How long it takes', 'jhumel' ); ?></dt><dd><?php esc_html_e( '2 weeks from the day I have your photos and details.', 'jhumel' ); ?></dd></div>
			<div><dt><?php esc_html_e( 'How you pay', 'jhumel' ); ?></dt><dd><?php esc_html_e( 'Half to start, half before launch. Prices are in US dollars.', 'jhumel' ); ?></dd></div>
		</dl>
	<?php
}
