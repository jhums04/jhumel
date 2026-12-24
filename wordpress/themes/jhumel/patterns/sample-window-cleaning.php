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
$jhumel_faq           = array(
	__( 'Do I need to be home?', 'jhumel' ) => __( 'For inside windows, yes. For outside work, arrange access first.', 'jhumel' ),
	__( 'What if it rains?', 'jhumel' ) => __( 'A new date can be arranged.', 'jhumel' ),
	__( 'Do you clean second-story windows?', 'jhumel' ) => __( 'Yes. Choose two stories in the calculator.', 'jhumel' ),
	__( 'How do I pay?', 'jhumel' ) => __( 'In this example, payment is due after the job.', 'jhumel' ),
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
	<?php jhumel_print_call_preview_button( 'call' ); ?>
</header>

<main id="home">
	<section class="hero">
		<div class="hero__photo"><?php jhumel_print_sample_photo( 'window-room', __( 'Sun pouring through tall, clean windows that look out on palm trees and the sea.', 'jhumel' ), array( 1600, 1032 ), 800, '100vw', true ); ?></div>
		<div class="hero__text">
			<h1><?php esc_html_e( 'Clear windows. Bright rooms.', 'jhumel' ); ?></h1>
			<p><?php esc_html_e( 'Window cleaning for homes and shops in Larkhaven.', 'jhumel' ); ?></p>
			<div class="hero__buttons">
				<a class="btn" href="#price"><?php esc_html_e( 'Try a sample quote', 'jhumel' ); ?></a>
				<?php jhumel_print_call_preview_button( 'btn btn--light' ); ?>
			</div>
		</div>
	</section>

	<section id="price" class="price">
		<div>
			<h2><?php esc_html_e( 'Count your windows, see a sample price.', 'jhumel' ); ?></h2>
			<p><?php esc_html_e( 'These are fictional prices. Your calculator would use your rates.', 'jhumel' ); ?></p>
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
				<p><?php esc_html_e( 'Sample price', 'jhumel' ); ?> <output data-role="total" for="window-count"></output></p>
				<a class="btn" href="#quote" data-role="use"><?php esc_html_e( 'Use this in the sample quote', 'jhumel' ); ?></a>
			</div>
		</form>
	</section>

	<section id="services" class="services">
		<div class="services__photo"><?php jhumel_print_sample_photo( 'window-cleaner', __( 'A window cleaner in an orange shirt, seen from behind, washing the glass of an office building.', 'jhumel' ), array( 1200, 800 ), 700, '(min-width: 64rem) 45vw, 100vw' ); ?></div>
		<div>
			<h2><?php esc_html_e( 'What gets cleaned', 'jhumel' ); ?></h2>
			<dl>
				<?php foreach ( $jhumel_services as $jhumel_name => $jhumel_text ) : ?>
					<div><dt><?php echo esc_html( $jhumel_name ); ?></dt><dd><?php echo esc_html( $jhumel_text ); ?></dd></div>
				<?php endforeach; ?>
			</dl>
			<?php jhumel_print_sample_note( __( 'your real customer reviews go here.', 'jhumel' ) ); ?>
		</div>
	</section>

	<?php
	jhumel_print_sample_quote_form(
		array(
			'title'     => __( 'Try a sample quote', 'jhumel' ),
			'intro'     => __( 'Answer three questions, then see what the owner would receive.', 'jhumel' ),
			'questions' => array(
				__( 'What are you cleaning?', 'jhumel' ) => array(
					__( 'One-story house', 'jhumel' ) => __( 'One-story house', 'jhumel' ),
					__( 'Two-story house', 'jhumel' ) => __( 'Two-story house', 'jhumel' ),
					__( 'Apartment or condo', 'jhumel' ) => __( 'Apartment or condo', 'jhumel' ),
					__( 'Shop or office', 'jhumel' ) => __( 'Shop or office', 'jhumel' ),
				),
				__( 'About how many windows?', 'jhumel' ) => array(
					__( '1 to 10', 'jhumel' ) => __( '1 to 10 windows', 'jhumel' ),
					__( '11 to 20', 'jhumel' ) => __( '11 to 20 windows', 'jhumel' ),
					__( '21 to 30', 'jhumel' ) => __( '21 to 30 windows', 'jhumel' ),
					__( 'More than 30', 'jhumel' ) => __( 'More than 30 windows', 'jhumel' ),
				),
			),
			'areas'     => array( __( 'Larkhaven', 'jhumel' ), __( 'Dune Park', 'jhumel' ), __( 'Westmere', 'jhumel' ), __( 'Old Harbor', 'jhumel' ) ),
			'from'      => __( 'Clearline website', 'jhumel' ),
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
	<p><strong>Clearline Window Co.</strong><br><?php esc_html_e( 'Serving Larkhaven and nearby towns.', 'jhumel' ); ?></p>
	<p><?php esc_html_e( 'A sample site by Jhumel Builds. The company, prices and towns are fictional. Photos: CHiSA, Aaron Graham, and Outsource Image, from the WordPress photo directory.', 'jhumel' ); ?></p>
</footer>
<?php jhumel_print_sample_call_bar(); ?>
<!-- /wp:html -->
