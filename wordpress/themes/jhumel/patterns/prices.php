<?php
/**
 * Title: Prices
 * Slug: jhumel/prices
 * Categories: jhumel
 * Inserter: no
 *
 * The website packages, the same as on /local-business/, and where automation starts.
 *
 * @package Jhumel
 */

?>
<!-- wp:html -->
<section id="prices" class="section prices">
	<div class="wrap">
		<h2><?php esc_html_e( 'Prices', 'jhumel' ); ?></h2>
		<?php jhumel_print_website_prices( jhumel_page_url( 'local-business', '' ) . '#free-plan' ); ?>
		<div class="automation-price">
			<h3><?php esc_html_e( 'Only need something automated?', 'jhumel' ); ?></h3>
			<p><?php esc_html_e( 'One automation starts at $400. You get a fixed price before I start.', 'jhumel' ); ?></p>
			<a class="link" href="<?php echo esc_url( jhumel_page_url( 'automation', '#automations' ) ); ?>"><?php esc_html_e( 'See automations', 'jhumel' ); ?></a>
		</div>
	</div>
</section>
<!-- /wp:html -->
