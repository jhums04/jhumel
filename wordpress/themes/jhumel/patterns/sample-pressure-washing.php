<?php
/**
 * Title: Sample site: pressure washing
 * Slug: jhumel/sample-pressure-washing
 * Categories: jhumel
 * Inserter: no
 *
 * A complete one-page site for a made-up pressure washing company. The photos are in the public domain (see
 * docs/SITE.md). The parts every sample shares are in inc/samples.php.
 *
 * @package Jhumel
 */

$jhumel_surfaces = array(
	array( __( 'Driveways and sidewalks', 'jhumel' ), __( 'High pressure with a surface cleaner', 'jhumel' ), __( 'Oil, tire marks, and black buildup', 'jhumel' ) ),
	array( __( 'House siding', 'jhumel' ), __( 'Low pressure with soap', 'jhumel' ), __( 'Green algae, dust, and cobwebs', 'jhumel' ) ),
	array( __( 'Decks and fences', 'jhumel' ), __( 'Low pressure, along the grain', 'jhumel' ), __( 'Gray, weathered wood and mildew', 'jhumel' ) ),
	array( __( 'Brick and stone', 'jhumel' ), __( 'Medium pressure, tested first', 'jhumel' ), __( 'Moss, soot, and water stains', 'jhumel' ) ),
);
$jhumel_ready    = array(
	__( 'Close windows and doors', 'jhumel' )       => __( 'We check them again before we start.', 'jhumel' ),
	__( 'Move cars and light furniture', 'jhumel' ) => __( 'We can move the heavy things with you.', 'jhumel' ),
	__( 'Keep pets inside', 'jhumel' )              => __( 'Just until the ground is dry.', 'jhumel' ),
	__( 'Leave an outdoor tap free', 'jhumel' )     => __( 'We bring everything else.', 'jhumel' ),
);
$jhumel_faq      = array(
	__( 'Will it damage my siding or deck?', 'jhumel' ) => __( 'Not with the right pressure. We use low pressure and soap on siding and wood, and test a small spot first.', 'jhumel' ),
	__( 'Is the soap safe for plants and pets?', 'jhumel' ) => __( 'We wet the plants before and rinse them after. Keep pets inside until everything is dry.', 'jhumel' ),
	__( 'How long does it take?', 'jhumel' )            => __( 'It depends on the size and how dirty it is. We tell you how long to expect when we give you the price.', 'jhumel' ),
	__( 'Will every stain come out?', 'jhumel' )        => __( 'Most dirt and algae will. Old oil and rust can leave a shadow, and we tell you before we start.', 'jhumel' ),
);
?>
<!-- wp:html -->
<?php jhumel_print_sample_bar(); ?>

<header class="top">
	<a class="logo" href="#home"><svg viewBox="0 0 32 32" width="32" height="32" aria-hidden="true"><circle cx="16" cy="16" r="15" fill="currentColor"/><path fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" d="M7 20c3-3 6-3 9 0s6 3 9 0M7 13c3-3 6-3 9 0s6 3 9 0"/></svg><span>Brightstone <small><?php esc_html_e( 'Pressure Washing', 'jhumel' ); ?></small></span></a>
	<nav aria-label="<?php esc_attr_e( 'Main', 'jhumel' ); ?>">
		<a href="#surfaces"><?php esc_html_e( 'What we wash', 'jhumel' ); ?></a>
		<a href="#ready"><?php esc_html_e( 'Before we arrive', 'jhumel' ); ?></a>
		<a href="#faq"><?php esc_html_e( 'Questions', 'jhumel' ); ?></a>
	</nav>
	<a class="call" href="tel:+15555550100"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M6.6 2.8 9.4 7 7.6 9.3c1.3 2.9 4.2 5.8 7.1 7.1l2.3-1.8 4.2 2.8-.8 3.4c-.2.8-.9 1.3-1.7 1.2C10.3 21.3 2.7 13.7 2 5.3c-.1-.8.4-1.5 1.2-1.7z"/></svg><?php esc_html_e( '(555) 555-0100', 'jhumel' ); ?></a>
</header>

<main id="home">
	<section class="hero">
		<div class="hero__text">
			<h1><?php esc_html_e( 'Get the clean concrete back.', 'jhumel' ); ?></h1>
			<div>
				<p><?php esc_html_e( 'Pressure washing for driveways, houses, and shops in Your City.', 'jhumel' ); ?></p>
				<div class="hero__buttons">
					<a class="btn" href="#quote"><?php esc_html_e( 'Get a free quote', 'jhumel' ); ?></a>
					<a class="btn btn--light" href="tel:+15555550100"><?php esc_html_e( 'Call (555) 555-0100', 'jhumel' ); ?></a>
				</div>
			</div>
		</div>
		<div class="hero__photo"><?php jhumel_print_sample_photo( 'washing-concrete', __( 'A round surface cleaner lifting brown dirt off a concrete path, with clean wet concrete behind it.', 'jhumel' ), array( 1600, 880 ), 800, '100vw', true ); ?></div>
	</section>

	<section id="surfaces" class="surfaces">
		<h2><?php esc_html_e( 'The right pressure for each surface', 'jhumel' ); ?></h2>
		<p class="intro"><?php esc_html_e( 'Too much pressure can strip paint and splinter wood. So we change how we wash for what we’re washing.', 'jhumel' ); ?></p>
		<table>
			<thead><tr><th scope="col"><?php esc_html_e( 'Surface', 'jhumel' ); ?></th><th scope="col"><?php esc_html_e( 'How we wash it', 'jhumel' ); ?></th><th scope="col"><?php esc_html_e( 'What comes off', 'jhumel' ); ?></th></tr></thead>
			<tbody>
				<?php foreach ( $jhumel_surfaces as $jhumel_surface ) : ?>
					<tr><th scope="row"><?php echo esc_html( $jhumel_surface[0] ); ?></th><td><?php echo esc_html( $jhumel_surface[1] ); ?></td><td><?php echo esc_html( $jhumel_surface[2] ); ?></td></tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</section>

	<section id="work" class="photos">
		<h2><?php esc_html_e( 'Homes, shops, and everything outside them', 'jhumel' ); ?></h2>
		<div>
			<figure><?php jhumel_print_sample_photo( 'washing-wall', __( 'A worker in shorts and a T-shirt spraying the ground beside a weathered concrete wall.', 'jhumel' ), array( 1200, 707 ), 700, '(min-width: 48rem) 60vw, 100vw' ); ?><figcaption><?php esc_html_e( 'Walls and walkways', 'jhumel' ); ?></figcaption></figure>
			<figure><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/samples/washing-brick.webp' ) ); ?>" alt="<?php esc_attr_e( 'A worker on a lift washing the upper part of a brick building.', 'jhumel' ); ?>" width="620" height="664" loading="lazy" decoding="async"><figcaption><?php esc_html_e( 'Brick, up high', 'jhumel' ); ?></figcaption></figure>
			<figure><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/samples/washing-lot.webp' ) ); ?>" alt="<?php esc_attr_e( 'A worker in a safety vest washing the parking lot in front of a commercial building.', 'jhumel' ); ?>" width="700" height="414" loading="lazy" decoding="async"><figcaption><?php esc_html_e( 'Storefronts and parking lots', 'jhumel' ); ?></figcaption></figure>
		</div>
	</section>

	<section id="ready" class="ready">
		<h2><?php esc_html_e( 'Before we arrive', 'jhumel' ); ?></h2>
		<dl>
			<?php foreach ( $jhumel_ready as $jhumel_name => $jhumel_text ) : ?>
				<div><dt><?php echo esc_html( $jhumel_name ); ?></dt><dd><?php echo esc_html( $jhumel_text ); ?></dd></div>
			<?php endforeach; ?>
		</dl>
	</section>

	<section id="reviews" class="reviews">
		<p><?php esc_html_e( 'Your customer reviews and your own before and after photos go here', 'jhumel' ); ?></p>
	</section>

	<section id="faq" class="faq">
		<h2><?php esc_html_e( 'Good to know', 'jhumel' ); ?></h2>
		<div>
			<?php foreach ( $jhumel_faq as $jhumel_question => $jhumel_answer ) : ?>
				<details><summary><?php echo esc_html( $jhumel_question ); ?></summary><p><?php echo esc_html( $jhumel_answer ); ?></p></details>
			<?php endforeach; ?>
		</div>
	</section>

	<?php
	jhumel_print_sample_quote_form(
		array(
			'intro'     => __( 'Three quick questions, and then we call you with a price.', 'jhumel' ),
			'questions' => array(
				__( 'What needs washing?', 'jhumel' ) => array( __( 'Driveway', 'jhumel' ), __( 'House siding', 'jhumel' ), __( 'Deck or fence', 'jhumel' ), __( 'Shop or parking lot', 'jhumel' ) ),
				__( 'How big is it?', 'jhumel' )      => array( __( 'Small', 'jhumel' ), __( 'Medium', 'jhumel' ), __( 'Large', 'jhumel' ), __( 'Not sure', 'jhumel' ) ),
			),
			'from'      => __( 'Brightstone website', 'jhumel' ),
			/* translators: 1: customer's name, 2: what needs washing, 3: its size. */
			'summary'   => __( '%1$s. %2$s, size: %3$s.', 'jhumel' ),
		)
	);
	?>
</main>

<footer class="bottom">
	<p><strong>Brightstone Pressure Washing</strong> <?php esc_html_e( 'Serving Your City and nearby towns', 'jhumel' ); ?></p>
	<p><?php esc_html_e( 'A made-up company on a sample site by Jhumel Builds. Public domain photos: U.S. Space Force, U.S. Army, and DVIDS. Their use does not imply endorsement by the Department of Defense.', 'jhumel' ); ?></p>
</footer>
<a class="call-bar" href="tel:+15555550100"><?php esc_html_e( 'Call (555) 555-0100', 'jhumel' ); ?></a>
<!-- /wp:html -->
