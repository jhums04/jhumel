<?php
/**
 * Title: What do you need first?
 * Slug: jhumel/prices
 * Categories: jhumel
 * Inserter: no
 *
 * The two routes and where their prices start, from the plugin's catalog.json. Full scopes and terms are on each route's own
 * page.
 *
 * @package Jhumel
 */

use QuoteForm\Catalog;

$jhumel_routes = array(
	array(
		'name'       => __( 'A website homeowners can use on a phone', 'jhumel' ),
		'offers'     => array( 'starter', 'main' ),
		'link_url'   => home_url( '/local-business/#prices' ),
		'link_label' => __( 'See website prices', 'jhumel' ),
	),
	array(
		'name'       => __( 'Help keeping up with requests', 'jhumel' ),
		'offers'     => array( 'automation', 'lead' ),
		'link_url'   => jhumel_page_url( 'automation', '#contact' ),
		'link_label' => __( 'See how follow-up works', 'jhumel' ),
	),
);
?>
<!-- wp:html -->
<section id="prices" class="section routes">
	<div class="wrap">
		<h2><?php esc_html_e( 'What do you need first?', 'jhumel' ); ?></h2>
		<?php foreach ( $jhumel_routes as $jhumel_route ) : ?>
			<article class="route">
				<div>
					<h3><?php echo esc_html( $jhumel_route['name'] ); ?></h3>
					<a class="link" href="<?php echo esc_url( $jhumel_route['link_url'] ); ?>"><?php echo esc_html( $jhumel_route['link_label'] ); ?></a>
				</div>
				<dl>
					<?php foreach ( $jhumel_route['offers'] as $jhumel_key ) : ?>
						<?php $jhumel_offer = Catalog::offer( $jhumel_key ); ?>
						<div>
							<dt><?php echo esc_html( $jhumel_offer['name'] ); ?></dt>
							<dd class="route__price"><?php echo esc_html( Catalog::price_label( $jhumel_key ) ); ?></dd>
							<dd><?php echo esc_html( "{$jhumel_offer['scope']} {$jhumel_offer['duration']}." ); ?></dd>
							<?php if ( 'main' === $jhumel_key ) : ?>
								<dd class="route__note"><?php echo esc_html( Catalog::load()['introductory_main'] ); ?></dd>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</dl>
			</article>
		<?php endforeach; ?>
		<div class="route route--custom">
			<div>
				<h3><?php echo esc_html( Catalog::offer( 'custom' )['name'] . ' · ' . Catalog::price_label( 'custom' ) ); ?></h3>
				<a class="link" href="<?php echo esc_url( home_url( '/local-business/#custom' ) ); ?>"><?php esc_html_e( 'See how custom work starts', 'jhumel' ); ?></a>
			</div>
			<p><?php esc_html_e( 'Several crews or locations? Tell me where the handoff gets difficult.', 'jhumel' ); ?> <a href="<?php echo esc_url( jhumel_page_url( 'work/serviceops', '#serviceops' ) ); ?>"><?php esc_html_e( 'See a scheduling example', 'jhumel' ); ?></a></p>
		</div>
		<p class="routes__terms"><?php esc_html_e( 'Prices are in US dollars. You pay half to start and half before launch.', 'jhumel' ); ?></p>
	</div>
</section>
<!-- /wp:html -->
