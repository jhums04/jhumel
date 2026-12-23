<?php
/**
 * Title: Case study
 * Slug: jhumel/case-study
 * Categories: jhumel
 * Inserter: no
 *
 * One quote request followed through Lead Engine, with real screenshots. Lead Engine is a demo project, so this
 * says so and claims no client results. Screenshots open in the viewer (assets/js/gallery.js).
 *
 * @package Jhumel
 */

$jhumel_moments = array(
	array(
		'title' => __( 'Tom asks for a quote', 'jhumel' ),
		'text'  => __( 'He runs a roofing company. He picks what he needs and sees a starting price right away. His request is saved before anything else happens.', 'jhumel' ),
		'shot'  => jhumel_screenshot( 'case-form.webp', 1200, 900, __( 'The quote form with one service ticked and a starting price of 600 dollars.', 'jhumel' ), __( 'The form shows a starting price as the customer picks services.', 'jhumel' ) ),
	),
	array(
		'title' => __( 'The owner knows in seconds', 'jhumel' ),
		'text'  => __( 'An alert reaches the owner’s phone in about five seconds. The request is already marked high, medium, or low, with the reason written out.', 'jhumel' ),
		'shot'  => jhumel_screenshot( 'case-request.webp', 1152, 864, __( 'Tom’s request in the dashboard: medium score, a 600 dollar estimate, and the reason for the score.', 'jhumel' ), __( 'Each request is marked high, medium, or low, and says why.', 'jhumel' ) ),
	),
	array(
		'title' => __( 'The reply is already written', 'jhumel' ),
		'text'  => __( 'A draft is waiting. The owner reads it, changes what they like, and sends it with one click. Nothing goes out without them.', 'jhumel' ),
		'shot'  => jhumel_screenshot( 'case-reply.webp', 1152, 864, __( 'The drafted reply to Tom, ready to edit and send.', 'jhumel' ), __( 'The owner checks the draft before it goes out.', 'jhumel' ) ),
	),
);
?>
<!-- wp:html -->
<section id="case-study" class="section case-study">
	<div class="wrap">
		<div class="case-study__heading">
			<h2><?php esc_html_e( 'Case study: a quote request that can’t get lost', 'jhumel' ); ?></h2>
			<div>
				<p class="section__intro"><?php esc_html_e( 'Requests come in by form, call, and text. One gets forgotten, and that customer hires someone else. I built Lead Engine to fix that.', 'jhumel' ); ?></p>
				<p class="project__note"><?php esc_html_e( 'Lead Engine is my own demo project. The people in these pictures are made up.', 'jhumel' ); ?></p>
			</div>
		</div>
		<ol class="moments" data-gallery>
			<?php foreach ( $jhumel_moments as $jhumel_moment ) : ?>
				<li>
					<?php jhumel_print_screenshot_link( $jhumel_moment['shot'] ); ?>
					<div>
						<h3><?php echo esc_html( $jhumel_moment['title'] ); ?></h3>
						<p><?php echo esc_html( $jhumel_moment['text'] ); ?></p>
					</div>
				</li>
			<?php endforeach; ?>
		</ol>
		<div class="case-study__end">
			<div>
				<h3><?php esc_html_e( 'And if something breaks?', 'jhumel' ); ?></h3>
				<p><?php esc_html_e( 'If a request can’t be delivered, it stays saved and is tried again. If a step fails, I get an alert.', 'jhumel' ); ?></p>
			</div>
			<div class="actions">
				<a class="button" href="#contact"><?php esc_html_e( 'Get something like this', 'jhumel' ); ?></a>
				<a class="link" href="#lead-engine"><?php esc_html_e( 'Try it yourself', 'jhumel' ); ?></a>
			</div>
		</div>
	</div>

	<?php jhumel_print_screenshot_viewer(); ?>
</section>
<!-- /wp:html -->
