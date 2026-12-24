<?php
/**
 * Title: Sample site: roofing
 * Slug: jhumel/sample-roofing
 * Categories: jhumel
 * Inserter: no
 *
 * A complete one-page site for a made-up roofing company. The photos are in the public domain (see docs/SITE.md). The
 * parts every sample shares are in inc/samples.php.
 *
 * @package Jhumel
 */

$jhumel_other_work = array(
	__( 'Storm and hail damage', 'jhumel' ) => __( 'We check the whole roof, take photos, and write down what we find for your insurance claim.', 'jhumel' ),
	__( 'Gutters and flashing', 'jhumel' )  => __( 'The metal and seals around chimneys, walls, and edges, where most leaks begin.', 'jhumel' ),
	__( 'Roof inspections', 'jhumel' )      => __( 'For buying, selling, or peace of mind. You get photos and a plain-English report.', 'jhumel' ),
);
// Each sign, and its words in the owner's alert.
$jhumel_signs      = array(
	__( 'A brown stain on a ceiling or wall', 'jhumel' ) => __( 'Brown stain on a ceiling or wall', 'jhumel' ),
	__( 'Daylight showing in the attic', 'jhumel' )      => __( 'Daylight showing in the attic', 'jhumel' ),
	__( 'Shingles in the yard after a storm', 'jhumel' ) => __( 'Shingles in the yard after a storm', 'jhumel' ),
	__( 'Shingle edges that curl or crack', 'jhumel' )   => __( 'Shingle edges that curl or crack', 'jhumel' ),
	__( 'Dark grit collecting in the gutters', 'jhumel' ) => __( 'Dark grit collecting in the gutters', 'jhumel' ),
);
$jhumel_steps      = array(
	__( 'We look', 'jhumel' )                 => __( 'We go up, check the roof, and show you photos of what we found.', 'jhumel' ),
	__( 'You get a written price', 'jhumel' ) => __( 'It lists the materials, the work, and the cleanup. Nothing starts until you say yes.', 'jhumel' ),
	__( 'We do the work', 'jhumel' )          => __( 'We cover your plants, protect the driveway, and keep you posted each day.', 'jhumel' ),
	__( 'We clean up', 'jhumel' )             => __( 'We haul the old roof away and run a magnet over the yard for nails.', 'jhumel' ),
);
$jhumel_faq        = array(
	__( 'Do I need a repair or replacement?', 'jhumel' ) => __( 'An inspection helps compare both options.', 'jhumel' ),
	__( 'How long does a new roof take?', 'jhumel' ) => __( 'A written estimate can include a schedule for the property.', 'jhumel' ),
	__( 'Do I need to be home?', 'jhumel' ) => __( 'Agree on access before the visit.', 'jhumel' ),
	__( 'What documentation can I ask for?', 'jhumel' ) => __( 'Ask for photos and a written description of the work.', 'jhumel' ),
);
?>
<!-- wp:html -->
<?php jhumel_print_sample_bar(); ?>

<header class="top">
	<a class="logo" href="#home"><svg viewBox="0 0 40 32" width="40" height="32" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="5" d="M2 20 20 5l18 15"/><path fill="none" stroke="#d9642b" stroke-width="5" d="M9 28l11-9 11 9"/></svg><span>Tallpine <small>Roofing</small></span></a>
	<nav aria-label="<?php esc_attr_e( 'Main', 'jhumel' ); ?>">
		<a href="#signs"><?php esc_html_e( 'Check your roof', 'jhumel' ); ?></a>
		<a href="#services"><?php esc_html_e( 'Services', 'jhumel' ); ?></a>
		<a href="#how"><?php esc_html_e( 'How it works', 'jhumel' ); ?></a>
		<a href="#faq"><?php esc_html_e( 'Questions', 'jhumel' ); ?></a>
	</nav>
	<?php jhumel_print_call_preview_button( 'call' ); ?>
</header>

<main id="home">
	<section class="hero">
		<div class="hero__text">
			<h1><?php esc_html_e( 'Leaking roof? Request an inspection.', 'jhumel' ); ?></h1>
			<p><?php esc_html_e( 'Roof repairs and replacements in Fernwick and nearby towns.', 'jhumel' ); ?></p>
			<div class="hero__buttons">
				<a class="btn" href="#quote"><?php esc_html_e( 'Try an inspection request', 'jhumel' ); ?></a>
				<?php jhumel_print_call_preview_button( 'btn btn--outline' ); ?>
			</div>
		</div>
		<div class="hero__photo"><?php jhumel_print_sample_photo( 'roofing-nailing', __( 'A roofer kneeling on a brick home’s roof, nailing down the edge of a new layer.', 'jhumel' ), array( 1600, 893 ), 800, '(min-width: 64rem) 60vw, 100vw', true ); ?></div>
	</section>

	<section id="signs" class="signs">
		<div>
			<h2><?php esc_html_e( 'What have you noticed?', 'jhumel' ); ?></h2>
			<form class="check" data-roof-check>
				<fieldset>
					<legend><?php esc_html_e( 'Choose what you’ve seen to preview an inspection request.', 'jhumel' ); ?></legend>
					<?php foreach ( $jhumel_signs as $jhumel_sign => $jhumel_alert_words ) : ?>
						<label><input type="checkbox" name="sign" value="<?php echo esc_attr( $jhumel_alert_words ); ?>" data-quote-detail> <span><?php echo esc_html( $jhumel_sign ); ?></span></label>
					<?php endforeach; ?>
				</fieldset>
			</form>
			<div class="check__request">
				<div role="status">
					<p data-role="none"><?php esc_html_e( 'You can request a general inspection, too.', 'jhumel' ); ?></p>
					<div data-role="some" hidden>
						<h3><?php esc_html_e( 'Include this in the request', 'jhumel' ); ?></h3>
						<ul data-role="signs"></ul>
					</div>
				</div>
				<a class="btn" href="#quote"><?php esc_html_e( 'Try an inspection request', 'jhumel' ); ?></a>
			</div>
		</div>
	</section>

	<?php
	jhumel_print_sample_quote_form(
		array(
			'title'     => __( 'Try an inspection request', 'jhumel' ),
			'intro'     => __( 'Answer three questions, then see what the owner would receive.', 'jhumel' ),
			'questions' => array(
				__( 'What’s going on with your roof?', 'jhumel' ) => array(
					__( 'A leak', 'jhumel' ) => __( 'A leak', 'jhumel' ),
					__( 'Storm damage', 'jhumel' ) => __( 'Storm damage', 'jhumel' ),
					__( 'Considering a replacement', 'jhumel' ) => __( 'Considering a replacement', 'jhumel' ),
					__( 'General inspection', 'jhumel' ) => __( 'General inspection', 'jhumel' ),
				),
				__( 'When did you notice it?', 'jhumel' ) => array(
					__( 'Today', 'jhumel' ) => __( 'Today', 'jhumel' ),
					__( 'This week', 'jhumel' ) => __( 'This week', 'jhumel' ),
					__( 'Earlier', 'jhumel' ) => __( 'Earlier', 'jhumel' ),
					__( 'Unsure', 'jhumel' ) => __( 'Time unsure', 'jhumel' ),
				),
			),
			'areas'     => array( __( 'Fernwick', 'jhumel' ), __( 'Alder Mill', 'jhumel' ), __( 'Pine Hollow', 'jhumel' ), __( 'Stonebrook', 'jhumel' ) ),
			'from'      => __( 'Tallpine website', 'jhumel' ),
		)
	);
	?>

	<section id="services" class="services">
		<h2><?php esc_html_e( 'What we do', 'jhumel' ); ?></h2>
		<div class="services__main">
			<article>
				<img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/samples/roofing-repair.webp' ) ); ?>" alt="<?php esc_attr_e( 'A leather tool belt and hammer resting on a half-shingled roof.', 'jhumel' ); ?>" width="1000" height="665" loading="lazy" decoding="async">
				<h3><?php esc_html_e( 'Roof repair', 'jhumel' ); ?></h3>
				<p><?php esc_html_e( 'Leaks, missing shingles, and worn-out seals. We find where the water gets in and fix that, not the whole roof.', 'jhumel' ); ?></p>
			</article>
			<article>
				<?php jhumel_print_sample_photo( 'roofing-house', __( 'A brick house with a new roof going on and bundles of shingles stacked at the top.', 'jhumel' ), array( 1400, 865 ), 700, '(min-width: 48rem) 50vw, 100vw' ); ?>
				<h3><?php esc_html_e( 'New roofs', 'jhumel' ); ?></h3>
				<p><?php esc_html_e( 'When repairs no longer make sense. We take off the old roof, fix the wood underneath, and build it back up.', 'jhumel' ); ?></p>
			</article>
		</div>
		<dl>
			<?php foreach ( $jhumel_other_work as $jhumel_name => $jhumel_text ) : ?>
				<div><dt><?php echo esc_html( $jhumel_name ); ?></dt><dd><?php echo esc_html( $jhumel_text ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
		<?php jhumel_print_sample_note( __( 'your real reviews, license number, and insurance go here.', 'jhumel' ) ); ?>
	</section>

	<section id="how" class="how">
		<h2><?php esc_html_e( 'From first call to clean yard', 'jhumel' ); ?></h2>
		<ol>
			<?php foreach ( $jhumel_steps as $jhumel_name => $jhumel_text ) : ?>
				<li><h3><?php echo esc_html( $jhumel_name ); ?></h3><p><?php echo esc_html( $jhumel_text ); ?></p></li>
			<?php endforeach; ?>
		</ol>
	</section>

	<section id="area" class="area">
		<h2><?php esc_html_e( 'Roofing in Fernwick and nearby', 'jhumel' ); ?></h2>
		<div>
			<ul>
				<li><?php esc_html_e( 'Fernwick', 'jhumel' ); ?></li>
				<li><?php esc_html_e( 'Alder Mill', 'jhumel' ); ?></li>
				<li><?php esc_html_e( 'Pine Hollow', 'jhumel' ); ?></li>
				<li><?php esc_html_e( 'Stonebrook', 'jhumel' ); ?></li>
			</ul>
		</div>
	</section>

	<section id="faq" class="faq">
		<h2><?php esc_html_e( 'Questions homeowners ask', 'jhumel' ); ?></h2>
		<div>
			<?php foreach ( $jhumel_faq as $jhumel_question => $jhumel_answer ) : ?>
				<details><summary><?php echo esc_html( $jhumel_question ); ?></summary><p><?php echo esc_html( $jhumel_answer ); ?></p></details>
			<?php endforeach; ?>
		</div>
	</section>

</main>

<footer class="bottom">
	<p><strong>Tallpine Roofing</strong> <?php esc_html_e( 'Serving Fernwick and nearby towns', 'jhumel' ); ?></p>
	<p><?php esc_html_e( 'A sample site by Jhumel Builds. The company and its towns are made up. Photos: Patsy Lynch for FEMA, and rawpixel. Public domain, no endorsement implied.', 'jhumel' ); ?></p>
</footer>
<?php jhumel_print_sample_call_bar(); ?>
<!-- /wp:html -->
