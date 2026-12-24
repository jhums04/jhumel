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
	__( 'How is the method chosen?', 'jhumel' ) => __( 'The surface and its condition guide the cleaning method.', 'jhumel' ),
	__( 'What should I mention?', 'jhumel' ) => __( 'Flag nearby plants, pets and access needs when asking for a quote.', 'jhumel' ),
	__( 'How long does it take?', 'jhumel' ) => __( 'Timing depends on the size and condition of the area.', 'jhumel' ),
	__( 'Will every stain come out?', 'jhumel' ) => __( 'Older marks can remain. Ask what to expect before booking.', 'jhumel' ),
);
?>
<!-- wp:html -->
<?php jhumel_print_sample_bar(); ?>

<header class="top">
	<a class="logo" href="#home"><svg viewBox="0 0 32 32" width="32" height="32" aria-hidden="true"><circle cx="16" cy="16" r="15" fill="currentColor"/><path fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" d="M7 20c3-3 6-3 9 0s6 3 9 0M7 13c3-3 6-3 9 0s6 3 9 0"/></svg><span>Brightstone <small><?php esc_html_e( 'Pressure Washing', 'jhumel' ); ?></small></span></a>
	<nav aria-label="<?php esc_attr_e( 'Main', 'jhumel' ); ?>">
		<a href="#results"><?php esc_html_e( 'Before and after', 'jhumel' ); ?></a>
		<a href="#surfaces"><?php esc_html_e( 'What we wash', 'jhumel' ); ?></a>
		<a href="#ready"><?php esc_html_e( 'Before we arrive', 'jhumel' ); ?></a>
		<a href="#faq"><?php esc_html_e( 'Questions', 'jhumel' ); ?></a>
	</nav>
	<?php jhumel_print_call_preview_button( 'call' ); ?>
</header>

<main id="home">
	<section class="hero">
		<div class="hero__text">
			<h1><?php esc_html_e( 'Get the clean concrete back.', 'jhumel' ); ?></h1>
			<div>
				<p><?php esc_html_e( 'Pressure washing for driveways, houses and shops around Sandry Point.', 'jhumel' ); ?></p>
				<div class="hero__buttons">
					<a class="btn" href="#quote"><?php esc_html_e( 'Try a sample quote', 'jhumel' ); ?></a>
					<?php jhumel_print_call_preview_button( 'btn btn--light' ); ?>
				</div>
			</div>
		</div>
		<div class="hero__photo"><?php jhumel_print_sample_photo( 'washing-concrete', __( 'A round surface cleaner lifting brown dirt off a concrete path, with clean wet concrete behind it.', 'jhumel' ), array( 1600, 880 ), 800, '100vw', true ); ?></div>
	</section>

	<section id="results" class="results">
		<h2><?php esc_html_e( 'Compare the driveway', 'jhumel' ); ?></h2>
		<div class="compare" data-compare>
			<?php jhumel_print_sample_photo( 'driveway-after', __( 'The same driveway after washing: pale, even concrete.', 'jhumel' ), array( 1200, 750 ), 700, '(min-width: 48rem) 90vw, 100vw' ); ?>
			<div class="compare__before"><?php jhumel_print_sample_photo( 'driveway-before', __( 'A driveway with black buildup, tire marks, an oil stain, and moss in the joints.', 'jhumel' ), array( 1200, 750 ), 700, '(min-width: 48rem) 90vw, 100vw' ); ?></div>
			<span class="compare__label" aria-hidden="true"><?php esc_html_e( 'Before', 'jhumel' ); ?></span>
			<span class="compare__label compare__label--after" aria-hidden="true"><?php esc_html_e( 'After', 'jhumel' ); ?></span>
			<span class="compare__handle" aria-hidden="true"></span>
			<?php /* translators: %s: how much of the driveway is washed, from 0 to 100. */ ?>
			<input type="range" min="0" max="100" value="45" step="1" aria-label="<?php esc_attr_e( 'How much of the driveway is washed', 'jhumel' ); ?>" data-template="<?php esc_attr_e( '%s percent washed', 'jhumel' ); ?>" data-needs-script>
		</div>
		<div class="compare__buttons" data-needs-script>
			<button type="button" class="btn btn--light" data-split="0"><?php esc_html_e( 'Show before', 'jhumel' ); ?></button>
			<button type="button" class="btn btn--light" data-split="100"><?php esc_html_e( 'Show after', 'jhumel' ); ?></button>
			<button type="button" class="back" data-split="45"><?php esc_html_e( 'Reset', 'jhumel' ); ?></button>
			<p class="visually-hidden" role="status" data-role="split-status"></p>
		</div>
		<p class="compare__caption"><?php esc_html_e( 'This illustration shows how your own before and after photos could work.', 'jhumel' ); ?></p>
		<?php jhumel_print_sample_note( __( 'your real customer reviews go here.', 'jhumel' ) ); ?>
	</section>

	<section id="surfaces" class="surfaces">
		<h2><?php esc_html_e( 'The right pressure for each surface', 'jhumel' ); ?></h2>
		<p class="intro"><?php esc_html_e( 'Too much pressure can strip paint and splinter wood. So we change how we wash for what we’re washing.', 'jhumel' ); ?></p>
		<table>
			<thead><tr><th scope="col"><?php esc_html_e( 'Surface', 'jhumel' ); ?></th><th scope="col"><?php esc_html_e( 'How we wash it', 'jhumel' ); ?></th><th scope="col"><?php esc_html_e( 'What comes off', 'jhumel' ); ?></th></tr></thead>
			<tbody>
				<?php foreach ( $jhumel_surfaces as $jhumel_surface ) : ?>
					<tr><th scope="row"><?php echo esc_html( $jhumel_surface[0] ); ?></th><td><span class="cell-label" aria-hidden="true"><?php esc_html_e( 'How we wash it', 'jhumel' ); ?></span> <?php echo esc_html( $jhumel_surface[1] ); ?></td><td><span class="cell-label" aria-hidden="true"><?php esc_html_e( 'What comes off', 'jhumel' ); ?></span> <?php echo esc_html( $jhumel_surface[2] ); ?></td></tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</section>

	<?php
	jhumel_print_sample_quote_form(
		array(
			'title'     => __( 'Try a sample quote', 'jhumel' ),
			'intro'     => __( 'Answer three questions, then see what the owner would receive.', 'jhumel' ),
			'questions' => array(
				__( 'What needs washing?', 'jhumel' ) => array(
					__( 'Driveway', 'jhumel' ) => __( 'Driveway', 'jhumel' ),
					__( 'House siding', 'jhumel' ) => __( 'House siding', 'jhumel' ),
					__( 'Deck or fence', 'jhumel' ) => __( 'Deck or fence', 'jhumel' ),
					__( 'Shop or parking lot', 'jhumel' ) => __( 'Shop or parking lot', 'jhumel' ),
				),
				__( 'How much needs washing?', 'jhumel' ) => array(
					__( 'One small area', 'jhumel' ) => __( 'One small area', 'jhumel' ),
					__( 'One full surface', 'jhumel' ) => __( 'One full surface', 'jhumel' ),
					__( 'Several areas', 'jhumel' ) => __( 'Several areas', 'jhumel' ),
					__( 'Unsure', 'jhumel' ) => __( 'Size unsure', 'jhumel' ),
				),
			),
			'areas'     => array( __( 'Sandry Point', 'jhumel' ), __( 'Coral Flats', 'jhumel' ), __( 'Port Ellery', 'jhumel' ), __( 'Gulfmere', 'jhumel' ) ),
			'from'      => __( 'Brightstone website', 'jhumel' ),
		)
	);
	?>

	<section id="work" class="photos">
		<h2><?php esc_html_e( 'Walls, brick and parking lots', 'jhumel' ); ?></h2>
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

	<section id="area" class="area">
		<h2><?php esc_html_e( 'Sandry Point and the coast around it', 'jhumel' ); ?></h2>
		<div>
			<ul>
				<li><?php esc_html_e( 'Sandry Point', 'jhumel' ); ?></li>
				<li><?php esc_html_e( 'Coral Flats', 'jhumel' ); ?></li>
				<li><?php esc_html_e( 'Port Ellery', 'jhumel' ); ?></li>
				<li><?php esc_html_e( 'Gulfmere', 'jhumel' ); ?></li>
			</ul>
		</div>
	</section>

	<section id="faq" class="faq">
		<h2><?php esc_html_e( 'Good to know', 'jhumel' ); ?></h2>
		<div>
			<?php foreach ( $jhumel_faq as $jhumel_question => $jhumel_answer ) : ?>
				<details><summary><?php echo esc_html( $jhumel_question ); ?></summary><p><?php echo esc_html( $jhumel_answer ); ?></p></details>
			<?php endforeach; ?>
		</div>
	</section>
</main>

<footer class="bottom">
	<p><strong>Brightstone Pressure Washing</strong> <?php esc_html_e( 'Serving Sandry Point and nearby towns', 'jhumel' ); ?></p>
	<p><?php esc_html_e( 'A sample site by Jhumel Builds. The company and its towns are made up. Public domain photos: U.S. Space Force, U.S. Army, and DVIDS. Their use does not imply endorsement by the Department of Defense.', 'jhumel' ); ?></p>
</footer>
<?php jhumel_print_sample_call_bar(); ?>
<!-- /wp:html -->
