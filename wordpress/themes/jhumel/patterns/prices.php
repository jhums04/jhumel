<?php
/**
 * Title: Two ways I can help
 * Slug: jhumel/prices
 * Categories: jhumel
 * Inserter: no
 *
 * What each service does and where its price starts. The full prices are on each service's own page.
 *
 * @package Jhumel
 */

$jhumel_services = array(
	array(
		'name'       => __( 'A website that gets you called', 'jhumel' ),
		'text'       => __( 'For roofers, window cleaners, and other local businesses. Customers see your work and ask for a quote from their phone.', 'jhumel' ),
		'price'      => __( 'From $900', 'jhumel' ),
		'link_url'   => jhumel_page_url( 'local-business', '#contact' ),
		'link_label' => __( 'See websites and prices', 'jhumel' ),
	),
	array(
		'name'       => __( 'Less admin for your team', 'jhumel' ),
		'text'       => __( 'For teams that copy, sort, and chase by hand. The routine part gets done for them, and a person still approves what matters.', 'jhumel' ),
		'price'      => __( 'From $400', 'jhumel' ),
		'link_url'   => jhumel_page_url( 'automation', '#contact' ),
		'link_label' => __( 'See automation and prices', 'jhumel' ),
	),
);
?>
<!-- wp:html -->
<section id="prices" class="section offers">
	<div class="wrap">
		<h2><?php esc_html_e( 'Two ways I can help', 'jhumel' ); ?></h2>
		<div class="offers__pair">
			<?php foreach ( $jhumel_services as $jhumel_service ) : ?>
				<article>
					<h3><?php echo esc_html( $jhumel_service['name'] ); ?></h3>
					<p><?php echo esc_html( $jhumel_service['text'] ); ?></p>
					<p class="offers__price"><?php echo esc_html( $jhumel_service['price'] ); ?></p>
					<a class="button button--outline" href="<?php echo esc_url( $jhumel_service['link_url'] ); ?>"><?php echo esc_html( $jhumel_service['link_label'] ); ?></a>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="offers__custom"><?php esc_html_e( 'Want a website built around your own idea?', 'jhumel' ); ?> <a class="link" href="<?php echo esc_url( home_url( '/local-business/#custom' ) ); ?>"><?php esc_html_e( 'See custom websites', 'jhumel' ); ?></a></p>
		<p class="offers__terms"><?php esc_html_e( 'You get a fixed price in writing before I start. Prices are in US dollars.', 'jhumel' ); ?></p>
	</div>
</section>
<!-- /wp:html -->
