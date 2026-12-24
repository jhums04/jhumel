<?php
/**
 * Title: What happens after the form?
 * Slug: jhumel/demos
 * Categories: jhumel
 * Inserter: no
 *
 * The two demo apps, each with the one part worth seeing. Lead Engine's sample request (assets/js/sample-request.js) runs in
 * the browser and sends nothing. The dashboard address differs between local and production (JHUMEL_DASHBOARD_URL in
 * wp-config.php).
 *
 * @package Jhumel
 */

use QuoteForm\Catalog;

$jhumel_dashboard_url = defined( 'JHUMEL_DASHBOARD_URL' ) ? JHUMEL_DASHBOARD_URL : 'https://app.bongancisojhumel.com';

// What the made-up customer asks for, by offer key in the plugin's catalog.json.
$jhumel_sample_requests = array(
	'starter'    => __( 'I need one page with a quote form.', 'jhumel' ),
	'main'       => __( 'I need a few pages and a phone alert for each request.', 'jhumel' ),
	'lead'       => __( 'I want inspection requests in one list.', 'jhumel' ),
	'automation' => __( 'I want a reminder when a quote needs a reply.', 'jhumel' ),
	'care'       => __( 'I need hosting and help with small edits.', 'jhumel' ),
	'custom'     => __( 'I need to pass jobs between two offices.', 'jhumel' ),
);
?>
<!-- wp:html -->
<section id="after-the-form" class="section demos">
	<div class="wrap">
		<h2><?php esc_html_e( 'What happens after the form?', 'jhumel' ); ?></h2>
		<p class="section__intro"><?php esc_html_e( 'All names and figures in these demos are fictional.', 'jhumel' ); ?></p>

		<article id="lead-engine" class="demo">
			<div>
				<h3>Lead Engine</h3>
				<p><?php esc_html_e( 'See a request arrive, read the draft and decide what to send.', 'jhumel' ); ?></p>
				<div class="actions">
					<?php jhumel_print_external_link( $jhumel_dashboard_url, __( 'Open demo dashboard', 'jhumel' ), 'button button--outline' ); ?>
					<a class="link" href="<?php echo esc_url( jhumel_page_url( 'work/lead-engine', '#contact' ) ); ?>"><?php esc_html_e( 'How Lead Engine works', 'jhumel' ); ?></a>
				</div>
				<p class="demo__note"><?php esc_html_e( 'Choose “Fill in demo login”, then “Sign in”. Use the shared demo only.', 'jhumel' ); ?></p>
			</div>
			<div id="demo" class="sample-request" data-sample-request data-needs-script>
				<h4><?php esc_html_e( 'Try a sample request', 'jhumel' ); ?></h4>
				<p><?php esc_html_e( 'This example runs in your browser. Nothing is sent.', 'jhumel' ); ?></p>
				<label for="sample-request-offer"><?php esc_html_e( 'Which example would you like to try?', 'jhumel' ); ?></label>
				<select id="sample-request-offer" aria-describedby="sample-request-details">
					<?php foreach ( $jhumel_sample_requests as $jhumel_key => $jhumel_request ) : ?>
						<?php $jhumel_offer = Catalog::offer( $jhumel_key ); ?>
						<option
							value="<?php echo esc_attr( $jhumel_key ); ?>"
							data-price="<?php echo esc_attr( Catalog::price_label( $jhumel_key ) ); ?>"
							data-scope="<?php echo esc_attr( $jhumel_offer['scope'] ); ?>"
							data-duration="<?php echo esc_attr( $jhumel_offer['duration'] ); ?>"
							data-alert="<?php echo esc_attr( "Alex · Example Roofing · {$jhumel_offer['name']}. “{$jhumel_request}”" ); ?>"
							<?php selected( $jhumel_key, 'lead' ); ?>
						><?php echo esc_html( $jhumel_offer['name'] . ' · ' . Catalog::price_label( $jhumel_key ) ); ?></option>
					<?php endforeach; ?>
				</select>
				<div id="sample-request-details" class="sample-request__details" aria-live="polite">
					<p><b data-role="price"></b> · <span data-role="duration"></span></p>
					<p data-role="scope"></p>
					<p class="demo__note"><?php esc_html_e( 'Example only. This isn’t a quote.', 'jhumel' ); ?></p>
				</div>
				<button class="button" type="button" data-role="show"><?php esc_html_e( 'Show the sample alert', 'jhumel' ); ?></button>
				<div class="sample-request__result" data-role="result" role="group" aria-labelledby="sample-request-result" tabindex="-1" hidden>
					<p id="sample-request-result" class="sample-request__heading"><?php esc_html_e( 'Here’s what the owner would see.', 'jhumel' ); ?></p>
					<?php jhumel_print_phone_alert( '' ); ?>
				</div>
			</div>
		</article>

		<article id="serviceops" class="demo demo--serviceops">
			<div>
				<h3>ServiceOps</h3>
				<p><?php esc_html_e( 'Follow a job from the office calendar to the technician’s phone and a test invoice.', 'jhumel' ); ?></p>
				<div class="actions">
					<a class="link" href="<?php echo esc_url( jhumel_page_url( 'work/serviceops', '#contact' ) ); ?>"><?php esc_html_e( 'Explore ServiceOps', 'jhumel' ); ?></a>
				</div>
			</div>
			<div class="demo__picture"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/serviceops-technician.webp' ) ); ?>" alt="<?php esc_attr_e( 'The technician’s phone: today’s jobs with times, customers, and addresses.', 'jhumel' ); ?>" width="780" height="1688" loading="lazy" decoding="async"></div>
		</article>
	</div>
</section>
<!-- /wp:html -->
