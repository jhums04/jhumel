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

$jhumel_services      = array(
	__( 'Inside and outside windows', 'jhumel' ) => __( 'Glass, frames, and sills, wiped dry so there are no drips.', 'jhumel' ),
	__( 'Screens and tracks', 'jhumel' )         => __( 'We take screens down, wash them, and brush the dust out of the tracks.', 'jhumel' ),
	__( 'Hard water spots', 'jhumel' )           => __( 'The white marks that sprinklers leave behind.', 'jhumel' ),
	__( 'Storefronts', 'jhumel' )                => __( 'Regular visits for shops and offices, before you open.', 'jhumel' ),
);
// Made up for this sample, in US dollars. "minimum" is the smallest visit.
$jhumel_sample_prices = array(
	'outside'     => 5,
	'both'        => 8,
	'secondStory' => 2,
	'screens'     => 3,
	'minimum'     => 95,
);
$jhumel_steps         = array(
	__( 'Ask for a quote', 'jhumel' ) => __( 'Tell us about your home. It takes under a minute.', 'jhumel' ),
	__( 'Pick a day', 'jhumel' )      => __( 'We call you back with a price and a time that works.', 'jhumel' ),
	__( 'Enjoy the view', 'jhumel' )  => __( 'We clean, you check every window, then you pay.', 'jhumel' ),
);
$jhumel_faq           = array(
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
		<a href="#price"><?php esc_html_e( 'Prices', 'jhumel' ); ?></a>
		<a href="#services"><?php esc_html_e( 'Services', 'jhumel' ); ?></a>
		<a href="#faq"><?php esc_html_e( 'Questions', 'jhumel' ); ?></a>
	</nav>
	<a class="call" href="tel:+15555550100"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M6.6 2.8 9.4 7 7.6 9.3c1.3 2.9 4.2 5.8 7.1 7.1l2.3-1.8 4.2 2.8-.8 3.4c-.2.8-.9 1.3-1.7 1.2C10.3 21.3 2.7 13.7 2 5.3c-.1-.8.4-1.5 1.2-1.7z"/></svg><?php esc_html_e( '(555) 555-0100', 'jhumel' ); ?></a>
</header>

<main id="home">
	<section class="hero">
		<div class="hero__photo"><?php jhumel_print_sample_photo( 'window-room', __( 'Sun pouring through tall, clean windows that look out on palm trees and the sea.', 'jhumel' ), array( 1600, 1032 ), 800, '100vw', true ); ?></div>
		<div class="hero__text">
			<h1><?php esc_html_e( 'Clear windows. Bright rooms.', 'jhumel' ); ?></h1>
			<p><?php esc_html_e( 'Window cleaning for homes and shops in Larkhaven.', 'jhumel' ); ?></p>
			<div class="hero__buttons">
				<a class="btn" href="#quote"><?php esc_html_e( 'Get a free quote', 'jhumel' ); ?></a>
				<a class="btn btn--light" href="tel:+15555550100"><?php esc_html_e( 'Call (555) 555-0100', 'jhumel' ); ?></a>
			</div>
		</div>
	</section>

	<section id="price" class="price">
		<div>
			<h2><?php esc_html_e( 'Count your windows, see your price', 'jhumel' ); ?></h2>
			<p><?php esc_html_e( 'You get one price before we start, and it doesn’t change on the day.', 'jhumel' ); ?></p>
		</div>
		<form class="calculator" data-calculator data-prices="<?php echo esc_attr( wp_json_encode( $jhumel_sample_prices ) ); ?>" data-needs-script>
			<div class="calculator__windows">
				<label for="window-count"><?php esc_html_e( 'Windows', 'jhumel' ); ?></label>
				<div>
					<button type="button" data-change="-1" aria-label="<?php esc_attr_e( 'One window fewer', 'jhumel' ); ?>">&minus;</button>
					<input id="window-count" type="number" inputmode="numeric" name="windows" min="1" max="99" value="18">
					<button type="button" data-change="1" aria-label="<?php esc_attr_e( 'One window more', 'jhumel' ); ?>">+</button>
				</div>
			</div>
			<fieldset>
				<legend><?php esc_html_e( 'Stories', 'jhumel' ); ?></legend>
				<label class="choice"><input type="radio" name="stories" value="1" checked><span><?php esc_html_e( 'One', 'jhumel' ); ?></span></label>
				<label class="choice"><input type="radio" name="stories" value="2"><span><?php esc_html_e( 'Two', 'jhumel' ); ?></span></label>
			</fieldset>
			<fieldset>
				<legend><?php esc_html_e( 'Which sides', 'jhumel' ); ?></legend>
				<label class="choice"><input type="radio" name="sides" value="outside" checked><span><?php esc_html_e( 'Outside', 'jhumel' ); ?></span></label>
				<label class="choice"><input type="radio" name="sides" value="both"><span><?php esc_html_e( 'Inside too', 'jhumel' ); ?></span></label>
			</fieldset>
			<label class="calculator__extra"><input type="checkbox" name="screens"> <?php esc_html_e( 'Wash the screens and tracks', 'jhumel' ); ?></label>
			<div class="calculator__result">
				<p><?php esc_html_e( 'Your price', 'jhumel' ); ?> <output data-role="total" for="window-count"></output></p>
				<a class="btn" href="#quote" data-role="use"><?php esc_html_e( 'Get a free quote', 'jhumel' ); ?></a>
			</div>
			<p class="calculator__note"><?php esc_html_e( 'Sample prices for a made-up company. On your site, the calculator uses your own.', 'jhumel' ); ?></p>
		</form>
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

	<section id="how" class="how">
		<h2><?php esc_html_e( 'How it works', 'jhumel' ); ?></h2>
		<ol>
			<?php foreach ( $jhumel_steps as $jhumel_name => $jhumel_text ) : ?>
				<li><h3><?php echo esc_html( $jhumel_name ); ?></h3><p><?php echo esc_html( $jhumel_text ); ?></p></li>
			<?php endforeach; ?>
		</ol>
		<?php jhumel_print_sample_note( __( 'your real customer reviews go here.', 'jhumel' ) ); ?>
	</section>

	<?php
	jhumel_print_sample_quote_form(
		array(
			'title'     => __( 'Get a free quote', 'jhumel' ),
			'intro'     => __( 'Three quick questions, and then we call you to pick a day.', 'jhumel' ),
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

	<section id="area" class="area">
		<h2><?php esc_html_e( 'We clean windows in Larkhaven and the towns around it', 'jhumel' ); ?></h2>
		<div>
			<ul>
				<li><?php esc_html_e( 'Larkhaven', 'jhumel' ); ?></li>
				<li><?php esc_html_e( 'Westmere', 'jhumel' ); ?></li>
				<li><?php esc_html_e( 'Dune Park', 'jhumel' ); ?></li>
				<li><?php esc_html_e( 'Old Harbor', 'jhumel' ); ?></li>
			</ul>
			<p><?php esc_html_e( 'Not sure if we reach you?', 'jhumel' ); ?> <a href="tel:+15555550100"><?php esc_html_e( 'Call and ask', 'jhumel' ); ?></a></p>
		</div>
		<div class="area__photo"><?php jhumel_print_sample_photo( 'window-house', __( 'A modern two-story house with dark siding and clean windows on a green lawn.', 'jhumel' ), array( 1200, 801 ), 700, '(min-width: 64rem) 55vw, 100vw' ); ?></div>
	</section>

	<section id="faq" class="faq">
		<h2><?php esc_html_e( 'Good questions', 'jhumel' ); ?></h2>
		<div>
			<?php foreach ( $jhumel_faq as $jhumel_question => $jhumel_answer ) : ?>
				<details><summary><?php echo esc_html( $jhumel_question ); ?></summary><p><?php echo esc_html( $jhumel_answer ); ?></p></details>
			<?php endforeach; ?>
		</div>
	</section>
</main>

<footer class="bottom">
	<p><strong>Clearline Window Co.</strong> <?php esc_html_e( 'Serving Larkhaven and nearby towns', 'jhumel' ); ?></p>
	<p><?php esc_html_e( 'A sample site by Jhumel Builds. The company, its prices, and its towns are made up. Photos: CHiSA, Aaron Graham, and Outsource Image, from the WordPress photo directory.', 'jhumel' ); ?></p>
</footer>
<?php jhumel_print_sample_call_bar(); ?>
<!-- /wp:html -->
