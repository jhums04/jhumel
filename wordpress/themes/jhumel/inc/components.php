<?php
/**
 * Pieces of markup that more than one pattern prints.
 *
 * @package Jhumel
 */

use QuoteForm\Catalog;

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
 * Prints a link to another website. It opens in a new tab, so this site stays open behind it.
 *
 * @param string $url       Address.
 * @param string $label     Link text.
 * @param string $css_class Class for the link.
 */
function jhumel_print_external_link( string $url, string $label, string $css_class ): void {
	printf(
		'<a class="%1$s" href="%2$s" target="_blank" rel="noopener">%3$s<span class="visually-hidden"> %4$s</span></a>',
		esc_attr( $css_class ),
		esc_url( $url ),
		esc_html( $label ),
		esc_html__( '(opens in a new tab)', 'jhumel' )
	);
}

/**
 * Prints the wall with sunlight falling through a window: the background behind the hero, one project, and the forms.
 */
function jhumel_print_window_light(): void {
	echo '<div class="window-light" aria-hidden="true"><div class="window-light__panes"></div></div>';
}

/**
 * Prints a phone's lock screen with a new quote request on it.
 *
 * @param string $alert What the customer asked for.
 */
function jhumel_print_lock_screen_phone( string $alert ): void {
	?>
	<div class="phone" data-phone>
		<div class="phone__screen phone__screen--lock">
			<span class="phone__camera"></span>
			<p class="phone__clock"><span><?php esc_html_e( 'Tuesday', 'jhumel' ); ?></span><b>10:42</b></p>
			<?php jhumel_print_phone_alert( $alert ); ?>
		</div>
	</div>
	<?php
}

/**
 * Prints the alert an owner gets on their phone.
 *
 * @param string $text What the customer asked for.
 */
function jhumel_print_phone_alert( string $text ): void {
	?>
	<div class="phone-alert" data-phone-alert>
		<p class="phone-alert__from"><i></i><?php esc_html_e( 'Your website', 'jhumel' ); ?><em><?php esc_html_e( 'now', 'jhumel' ); ?></em></p>
		<p class="phone-alert__title"><?php esc_html_e( 'New quote request', 'jhumel' ); ?></p>
		<p data-role="alert-text"><?php echo esc_html( $text ); ?></p>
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
 * Where this page's "Get a free plan" leads: its own form, or the homepage's with the page's subject filled in.
 */
function jhumel_plan_url(): string {
	return match ( true ) {
		is_page( 'local-business' )                 => '#free-plan',
		is_front_page() || is_page( 'automation' )  => '#contact',
		is_page( 'lead-engine' )                    => home_url( '/?need=lead#contact' ),
		is_page( 'serviceops' )                     => home_url( '/?need=crews#contact' ),
		default                                     => home_url( '/#contact' ),
	};
}

/**
 * Prints the section with the private request form.
 *
 * @param string $anchor The section's id.
 * @param string $title  Heading.
 * @param string $page   Which page this is, by the plugin's page key.
 * @param string $need   What the page is about, by the plugin's need key, or ''.
 */
function jhumel_print_plan_form( string $anchor, string $title, string $page, string $need = '' ): void {
	?>
	<section id="<?php echo esc_attr( $anchor ); ?>" class="section contact">
		<?php jhumel_print_window_light(); ?>
		<div class="wrap">
			<div class="contact__text">
				<h2 tabindex="-1" data-role="plan-title" data-default="<?php esc_attr_e( 'Get a free plan', 'jhumel' ); ?>"><?php echo esc_html( $title ); ?></h2>
				<p class="section__intro"><?php esc_html_e( 'Tell me what you’d like to change. I’ll reply within one business day with a first step and an estimated cost, or one question if I need more detail. The plan is free.', 'jhumel' ); ?></p>
				<p class="contact__email"><?php esc_html_e( 'Prefer email?', 'jhumel' ); ?> <?php jhumel_print_email_link(); ?></p>
			</div>
			<div class="form-card">
				<?php
				// Patterns are not passed through the shortcode filter, so the form is rendered here directly.
				echo do_shortcode( sprintf( '[quote_form organization="jhumel" page="%s" need="%s" contact_email="%s"]', $page, $need, JHUMEL_EMAIL ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the shortcode escapes its own output.
				?>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Prints empty targets for sections that were merged into this one, so old links still land in the right place.
 *
 * @param string[] $anchors The old ids.
 */
function jhumel_print_old_anchors( array $anchors ): void {
	foreach ( $anchors as $anchor ) {
		printf( '<span class="old-anchor" id="%s"></span>', esc_attr( $anchor ) );
	}
}

/**
 * Prints questions and answers as disclosures.
 *
 * @param array<string, string> $questions Answers by question.
 */
function jhumel_print_questions( array $questions ): void {
	?>
	<section id="questions" class="section questions">
		<div class="wrap">
			<h2><?php esc_html_e( 'Questions people ask', 'jhumel' ); ?></h2>
			<div>
				<?php foreach ( $questions as $question => $answer ) : ?>
					<details><summary><?php echo esc_html( $question ); ?></summary><p><?php echo esc_html( $answer ); ?></p></details>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php
}

/**
 * Prints how larger, custom work starts: a free call, then an optional paid review.
 */
function jhumel_print_custom_note(): void {
	printf( '<p>%s</p>', esc_html__( 'We can start with a free 20-minute call. If the work spans several tools or locations, I may suggest a paid process review. You’ll get a map of the current steps, a plan for the first change and a fixed quote. I’ll confirm the review fee before you decide.', 'jhumel' ) );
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
			<li><a href="<?php echo esc_url( home_url( '/#work' ) ); ?>"><?php esc_html_e( 'Examples', 'jhumel' ); ?></a></li>
			<li aria-current="page"><?php echo esc_html( $project ); ?></li>
		</ol>
	</nav>
	<?php
}

/**
 * Prints a project's technical details, closed until someone wants them.
 *
 * @param array<string, string> $details Part of the system => how it is built.
 */
function jhumel_print_project_details( array $details ): void {
	?>
	<section class="section details">
		<div class="wrap">
			<details>
				<summary><h2><?php esc_html_e( 'Technical details', 'jhumel' ); ?></h2></summary>
				<dl>
					<?php foreach ( $details as $part => $description ) : ?>
						<div><dt><?php echo esc_html( $part ); ?></dt><dd><?php echo esc_html( $description ); ?></dd></div>
					<?php endforeach; ?>
				</dl>
			</details>
		</div>
	</section>
	<?php
}

/**
 * Prints the website packages, the optional extras, and the terms that go with them. Each package fills itself in on
 * the form (assets/js/plan-choices.js, or a page load without JavaScript).
 *
 * @param string|null $trade The visitor's trade, kept in the link.
 */
function jhumel_print_website_prices( ?string $trade ): void {
	$notes = array(
		'starter' => __( 'For a single page and a way to ask for a quote.', 'jhumel' ),
		'main'    => __( 'For a full service list, working area and alerts on your phone.', 'jhumel' ),
		'lead'    => __( 'For an office that needs to see which requests still need a reply.', 'jhumel' ),
	);
	?>
		<div class="packages">
			<?php foreach ( $notes as $key => $note ) : ?>
				<?php
				$offer    = Catalog::offer( $key );
				$is_main  = 'main' === $key;
				$form_url = add_query_arg( array_filter( array( 'trade' => $trade ) ) + array( 'package' => $key ), get_permalink() ) . '#free-plan';
				?>
				<article class="package<?php echo $is_main ? ' package--main' : ''; ?>">
					<h3><?php echo esc_html( $offer['name'] ); ?></h3>
					<p class="package__price"><?php echo esc_html( Catalog::price_label( $key ) ); ?></p>
					<?php if ( $is_main ) : ?>
						<p class="package__introductory"><?php echo esc_html( Catalog::load()['introductory_main'] ); ?></p>
					<?php endif; ?>
					<p class="package__note"><?php echo esc_html( $note ); ?></p>
					<p class="package__scope"><?php echo esc_html( "{$offer['scope']} {$offer['duration']}." ); ?></p>
					<a class="button<?php echo $is_main ? '' : ' button--outline'; ?>" href="<?php echo esc_url( $form_url ); ?>" data-package="<?php echo esc_attr( $key ); ?>"><?php esc_html_e( 'Get a free plan', 'jhumel' ); ?><span class="visually-hidden">: <?php echo esc_html( $offer['name'] ); ?></span></a>
				</article>
			<?php endforeach; ?>
		</div>
		<dl class="terms">
			<?php foreach ( array( 'care', 'custom' ) as $key ) : ?>
				<div><dt><?php echo esc_html( Catalog::offer( $key )['name'] . ' · ' . Catalog::price_label( $key ) ); ?></dt><dd><?php echo esc_html( Catalog::offer( $key )['scope'] ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
	<?php
	jhumel_print_price_terms();
}

/**
 * Prints the payment and timing terms, and what may cost extra. They belong beside every full price list.
 */
function jhumel_print_price_terms(): void {
	?>
	<div class="price-terms">
		<p><?php echo esc_html( Catalog::load()['terms'] ); ?></p>
		<p><?php echo esc_html( Catalog::load()['ongoing_costs'] ); ?></p>
	</div>
	<?php
}
