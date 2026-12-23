<?php
/**
 * Title: Sample site: window cleaning
 * Slug: jhumel/sample-window-cleaning
 * Categories: jhumel
 * Inserter: no
 *
 * A complete one-page site for a made-up window cleaning company. The photos are in the public domain (see
 * docs/SITE.md). The parts every sample shares are in inc/samples.php.
 *
 * @package Jhumel
 */

$jhumel_services = array(
	__( 'Inside and outside windows', 'jhumel' ) => __( 'Glass, frames, and sills, wiped dry so there are no drips.', 'jhumel' ),
	__( 'Screens and tracks', 'jhumel' )         => __( 'We take screens down, wash them, and brush the dust out of the tracks.', 'jhumel' ),
	__( 'Hard water spots', 'jhumel' )           => __( 'The white marks that sprinklers leave behind.', 'jhumel' ),
	__( 'Storefronts', 'jhumel' )                => __( 'Regular visits for shops and offices, before you open.', 'jhumel' ),
);
$jhumel_price    = array(
	__( 'How many windows you have', 'jhumel' ),
	__( 'How many stories, so we bring the right ladder', 'jhumel' ),
	__( 'Outside only, or inside too', 'jhumel' ),
	__( 'Screens, tracks, and hard water spots', 'jhumel' ),
);
$jhumel_steps    = array(
	__( 'Ask for a quote', 'jhumel' ) => __( 'Tell us about your home. It takes under a minute.', 'jhumel' ),
	__( 'Pick a day', 'jhumel' )      => __( 'We call you back with a price and a time that works.', 'jhumel' ),
	__( 'Enjoy the view', 'jhumel' )  => __( 'We clean, you check every window, then you pay.', 'jhumel' ),
);
$jhumel_faq      = array(
	__( 'Do I need to be home?', 'jhumel' )              => __( 'Only if you want the inside done. For outside windows, we just need the gates unlocked.', 'jhumel' ),
	__( 'What if it rains?', 'jhumel' )                  => __( 'We call you and move your visit to the next dry day.', 'jhumel' ),
	__( 'Do you clean second-story windows?', 'jhumel' ) => __( 'Yes. Tell us how many stories you have when you ask for a quote.', 'jhumel' ),
	__( 'How do I pay?', 'jhumel' )                      => __( 'After the job is done, once you are happy with it.', 'jhumel' ),
);
?>
<!-- wp:html -->
<?php jhumel_print_sample_bar(); ?>

<header class="top">
	<a class="logo" href="#home"><svg viewBox="0 0 32 32" width="32" height="32" aria-hidden="true"><rect x="2" y="2" width="28" height="28" rx="6" fill="#1386c8"/><path d="M8 24 24 8" stroke="#fff" stroke-width="5" stroke-linecap="round"/><path d="M7 14l7-7" stroke="#bfe6fb" stroke-width="3" stroke-linecap="round"/></svg><span>Clearline <small>Window Co.</small></span></a>
	<nav aria-label="<?php esc_attr_e( 'Main', 'jhumel' ); ?>">
		<a href="#services"><?php esc_html_e( 'Services', 'jhumel' ); ?></a>
		<a href="#price"><?php esc_html_e( 'Prices', 'jhumel' ); ?></a>
		<a href="#faq"><?php esc_html_e( 'Questions', 'jhumel' ); ?></a>
	</nav>
	<a class="call" href="tel:+15555550100"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M6.6 2.8 9.4 7 7.6 9.3c1.3 2.9 4.2 5.8 7.1 7.1l2.3-1.8 4.2 2.8-.8 3.4c-.2.8-.9 1.3-1.7 1.2C10.3 21.3 2.7 13.7 2 5.3c-.1-.8.4-1.5 1.2-1.7z"/></svg><?php esc_html_e( '(555) 555-0100', 'jhumel' ); ?></a>
</header>

<main id="home">
	<section class="hero">
		<div class="hero__photo"><?php jhumel_print_sample_photo( 'window-room', __( 'Sun pouring through tall, clean windows that look out on palm trees and the sea.', 'jhumel' ), array( 1600, 1032 ), 800, '100vw', true ); ?></div>
		<div class="hero__text">
			<h1><?php esc_html_e( 'Clear windows. Bright rooms.', 'jhumel' ); ?></h1>
			<p><?php esc_html_e( 'Window cleaning for homes and shops in Your City.', 'jhumel' ); ?></p>
			<div class="hero__buttons">
				<a class="btn" href="#quote"><?php esc_html_e( 'Get a free quote', 'jhumel' ); ?></a>
				<a class="btn btn--light" href="tel:+15555550100"><?php esc_html_e( 'Call (555) 555-0100', 'jhumel' ); ?></a>
			</div>
		</div>
	</section>

	<section id="services" class="services">
		<div class="services__photo"><?php jhumel_print_sample_photo( 'window-cleaner', __( 'A window cleaner in an orange shirt, seen from behind, washing the glass of an office building.', 'jhumel' ), array( 1200, 800 ), 700, '(min-width: 64rem) 45vw, 100vw' ); ?></div>
		<div>
			<h2><?php esc_html_e( 'What we clean', 'jhumel' ); ?></h2>
			<dl>
				<?php foreach ( $jhumel_services as $jhumel_name => $jhumel_text ) : ?>
					<div><dt><?php echo esc_html( $jhumel_name ); ?></dt><dd><?php echo esc_html( $jhumel_text ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
		</div>
	</section>

	<section id="price" class="price">
		<div>
			<h2><?php esc_html_e( 'What your price depends on', 'jhumel' ); ?></h2>
			<ul>
				<?php foreach ( $jhumel_price as $jhumel_reason ) : ?>
					<li><?php echo esc_html( $jhumel_reason ); ?></li>
				<?php endforeach; ?>
			</ul>
			<p><?php esc_html_e( 'You get one price before we start, and it doesn’t change on the day.', 'jhumel' ); ?></p>
		</div>
		<div class="price__photo"><?php jhumel_print_sample_photo( 'window-house', __( 'A modern two-story house with dark siding and clean windows on a green lawn.', 'jhumel' ), array( 1200, 801 ), 700, '(min-width: 64rem) 55vw, 100vw' ); ?></div>
	</section>

	<section id="how" class="how">
		<h2><?php esc_html_e( 'How it works', 'jhumel' ); ?></h2>
		<ol>
			<?php foreach ( $jhumel_steps as $jhumel_name => $jhumel_text ) : ?>
				<li><h3><?php echo esc_html( $jhumel_name ); ?></h3><p><?php echo esc_html( $jhumel_text ); ?></p></li>
			<?php endforeach; ?>
		</ol>
	</section>

	<section id="reviews" class="reviews">
		<p><?php esc_html_e( 'Your customer reviews go here', 'jhumel' ); ?></p>
	</section>

	<section id="area" class="area">
		<h2><?php esc_html_e( 'We clean windows in Your City and the towns around it.', 'jhumel' ); ?></h2>
		<p><?php esc_html_e( 'Not sure if we reach you?', 'jhumel' ); ?> <a href="tel:+15555550100"><?php esc_html_e( 'Call and ask', 'jhumel' ); ?></a></p>
	</section>

	<section id="faq" class="faq">
		<h2><?php esc_html_e( 'Good questions', 'jhumel' ); ?></h2>
		<div>
			<?php foreach ( $jhumel_faq as $jhumel_question => $jhumel_answer ) : ?>
				<details><summary><?php echo esc_html( $jhumel_question ); ?></summary><p><?php echo esc_html( $jhumel_answer ); ?></p></details>
			<?php endforeach; ?>
		</div>
	</section>

	<?php
	jhumel_print_sample_quote_form(
		array(
			'intro'     => __( 'Three quick questions, and then we call you.', 'jhumel' ),
			'questions' => array(
				__( 'What are we cleaning?', 'jhumel' )   => array( __( 'One-story house', 'jhumel' ), __( 'Two-story house', 'jhumel' ), __( 'Apartment or condo', 'jhumel' ), __( 'Shop or office', 'jhumel' ) ),
				__( 'About how many windows?', 'jhumel' ) => array( __( '1 to 10', 'jhumel' ), __( '11 to 20', 'jhumel' ), __( '21 to 30', 'jhumel' ), __( 'More than 30', 'jhumel' ) ),
			),
			'from'      => __( 'Clearline website', 'jhumel' ),
			/* translators: 1: customer's name, 2: type of home, 3: number of windows. */
			'summary'   => __( '%1$s. %2$s, %3$s windows.', 'jhumel' ),
		)
	);
	?>
</main>

<footer class="bottom">
	<p><strong>Clearline Window Co.</strong> <?php esc_html_e( 'Your City', 'jhumel' ); ?></p>
	<p><?php esc_html_e( 'A made-up company on a sample site by Jhumel Builds. Photos: CHiSA, Aaron Graham, and Outsource Image, from the WordPress photo directory.', 'jhumel' ); ?></p>
</footer>
<a class="call-bar" href="tel:+15555550100"><?php esc_html_e( 'Call (555) 555-0100', 'jhumel' ); ?></a>
<!-- /wp:html -->
