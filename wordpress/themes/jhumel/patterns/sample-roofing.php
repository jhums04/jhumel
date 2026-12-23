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
$jhumel_signs      = array(
	__( 'A brown stain on a ceiling or wall', 'jhumel' ),
	__( 'Shingles in the yard after a storm', 'jhumel' ),
	__( 'Shingle edges that curl or crack', 'jhumel' ),
	__( 'Dark grit collecting in the gutters', 'jhumel' ),
	__( 'Daylight showing in the attic', 'jhumel' ),
);
$jhumel_steps      = array(
	__( 'We look', 'jhumel' )                 => __( 'We go up, check the roof, and show you photos of what we found.', 'jhumel' ),
	__( 'You get a written price', 'jhumel' ) => __( 'It lists the materials, the work, and the cleanup. Nothing starts until you say yes.', 'jhumel' ),
	__( 'We do the work', 'jhumel' )          => __( 'We cover your plants, protect the driveway, and keep you posted each day.', 'jhumel' ),
	__( 'We clean up', 'jhumel' )             => __( 'We haul the old roof away and run a magnet over the yard for nails.', 'jhumel' ),
);
$jhumel_faq        = array(
	__( 'Do I need a new roof or just a repair?', 'jhumel' ) => __( 'Often a repair is enough. We show you photos and tell you what we would do if it were our own house.', 'jhumel' ),
	__( 'How long does a new roof take?', 'jhumel' ) => __( 'It depends on the size, the slope, and the weather. Your written quote says how many days to expect.', 'jhumel' ),
	__( 'Do I need to be home?', 'jhumel' )          => __( 'Not for most work. We need a clear driveway and access to an outdoor outlet.', 'jhumel' ),
	__( 'Can you help with my insurance claim?', 'jhumel' ) => __( 'We give you photos and a written report to send to your insurer. The decision is theirs.', 'jhumel' ),
);
?>
<!-- wp:html -->
<?php jhumel_print_sample_bar(); ?>

<header class="top">
	<a class="logo" href="#home"><svg viewBox="0 0 40 32" width="40" height="32" aria-hidden="true"><path fill="none" stroke="currentColor" stroke-width="5" d="M2 20 20 5l18 15"/><path fill="none" stroke="#d9642b" stroke-width="5" d="M9 28l11-9 11 9"/></svg><span>Tallpine <small>Roofing</small></span></a>
	<nav aria-label="<?php esc_attr_e( 'Main', 'jhumel' ); ?>">
		<a href="#services"><?php esc_html_e( 'Services', 'jhumel' ); ?></a>
		<a href="#signs"><?php esc_html_e( 'Warning signs', 'jhumel' ); ?></a>
		<a href="#how"><?php esc_html_e( 'How it works', 'jhumel' ); ?></a>
		<a href="#faq"><?php esc_html_e( 'Questions', 'jhumel' ); ?></a>
	</nav>
	<a class="call" href="tel:+15555550100"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M6.6 2.8 9.4 7 7.6 9.3c1.3 2.9 4.2 5.8 7.1 7.1l2.3-1.8 4.2 2.8-.8 3.4c-.2.8-.9 1.3-1.7 1.2C10.3 21.3 2.7 13.7 2 5.3c-.1-.8.4-1.5 1.2-1.7z"/></svg><?php esc_html_e( '(555) 555-0100', 'jhumel' ); ?></a>
</header>

<main id="home">
	<section class="hero">
		<div class="hero__text">
			<h1><?php esc_html_e( 'Leaking roof? Let’s get it fixed.', 'jhumel' ); ?></h1>
			<p><?php esc_html_e( 'Roof repairs and new roofs for homes in Your City. The inspection is free, and so is the quote.', 'jhumel' ); ?></p>
			<div class="hero__buttons">
				<a class="btn" href="#quote"><?php esc_html_e( 'Book a free inspection', 'jhumel' ); ?></a>
				<a class="btn btn--outline" href="tel:+15555550100"><?php esc_html_e( 'Call (555) 555-0100', 'jhumel' ); ?></a>
			</div>
		</div>
		<div class="hero__photo"><?php jhumel_print_sample_photo( 'roofing-nailing', __( 'A roofer kneeling on a brick home’s roof, nailing down the edge of a new layer.', 'jhumel' ), array( 1600, 893 ), 800, '(min-width: 64rem) 60vw, 100vw', true ); ?></div>
	</section>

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
	</section>

	<section id="signs" class="signs">
		<div>
			<h2><?php esc_html_e( 'Five signs your roof needs a look', 'jhumel' ); ?></h2>
			<ul>
				<?php foreach ( $jhumel_signs as $jhumel_sign ) : ?>
					<li><?php echo esc_html( $jhumel_sign ); ?></li>
				<?php endforeach; ?>
			</ul>
			<p><?php esc_html_e( 'Seen one of these? Small leaks are cheaper to fix early.', 'jhumel' ); ?></p>
			<a class="btn" href="#quote"><?php esc_html_e( 'Book a free inspection', 'jhumel' ); ?></a>
		</div>
	</section>

	<section id="how" class="how">
		<h2><?php esc_html_e( 'From first call to clean yard', 'jhumel' ); ?></h2>
		<ol>
			<?php foreach ( $jhumel_steps as $jhumel_name => $jhumel_text ) : ?>
				<li><h3><?php echo esc_html( $jhumel_name ); ?></h3><p><?php echo esc_html( $jhumel_text ); ?></p></li>
			<?php endforeach; ?>
		</ol>
	</section>

	<section id="reviews" class="reviews reviews--two">
		<p><?php esc_html_e( 'Your customer reviews go here', 'jhumel' ); ?></p>
		<p><?php esc_html_e( 'Your license and insurance details go here', 'jhumel' ); ?></p>
	</section>

	<section id="area" class="area">
		<h2><?php esc_html_e( 'Roofing in Your City and nearby', 'jhumel' ); ?></h2>
		<div>
			<ul>
				<li><?php esc_html_e( 'Your City', 'jhumel' ); ?></li>
				<li><?php esc_html_e( 'The next town over', 'jhumel' ); ?></li>
				<li><?php esc_html_e( 'The towns you drive to', 'jhumel' ); ?></li>
			</ul>
			<p><?php esc_html_e( 'Not sure if we reach you?', 'jhumel' ); ?> <a href="tel:+15555550100"><?php esc_html_e( 'Call (555) 555-0100', 'jhumel' ); ?></a></p>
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

	<?php
	jhumel_print_sample_quote_form(
		array(
			'intro'     => __( 'Three quick questions, and then we call you to set a time for your free inspection.', 'jhumel' ),
			'questions' => array(
				__( 'What’s going on with your roof?', 'jhumel' ) => array( __( 'It’s leaking', 'jhumel' ), __( 'Storm damage', 'jhumel' ), __( 'It’s old, I want a new one', 'jhumel' ), __( 'I need an inspection', 'jhumel' ) ),
				__( 'What kind of building?', 'jhumel' ) => array( __( 'One-story house', 'jhumel' ), __( 'Two-story house', 'jhumel' ), __( 'Townhouse', 'jhumel' ), __( 'Business', 'jhumel' ) ),
			),
			'from'      => __( 'Tallpine website', 'jhumel' ),
			/* translators: 1: customer's name, 2: what is wrong with the roof, 3: type of building. */
			'summary'   => __( '%1$s: “%2$s.” Building: %3$s.', 'jhumel' ),
		)
	);
	?>
</main>

<footer class="bottom">
	<p><strong>Tallpine Roofing</strong> <?php esc_html_e( 'Your City', 'jhumel' ); ?></p>
	<p><?php esc_html_e( 'A made-up company on a sample site by Jhumel Builds. Photos: Patsy Lynch for FEMA, and rawpixel. Public domain, no endorsement implied.', 'jhumel' ); ?></p>
</footer>
<a class="call-bar" href="tel:+15555550100"><?php esc_html_e( 'Call (555) 555-0100', 'jhumel' ); ?></a>
<!-- /wp:html -->
