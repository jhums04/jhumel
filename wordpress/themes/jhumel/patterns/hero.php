<?php
/**
 * Title: Hero
 * Slug: jhumel/hero
 * Categories: jhumel
 * Inserter: no
 *
 * Who it is for, what they get, and an example of it working: a quote request and the phone that hears about it
 * (assets/js/request-demo.js).
 *
 * @package Jhumel
 */

use QuoteForm\Catalog;

$jhumel_example = jhumel_trades()[ JHUMEL_DEFAULT_TRADE ];
?>
<!-- wp:html -->
<section class="hero" data-request-demo>
	<?php jhumel_print_window_light(); ?>
	<div class="wrap">
		<div class="hero__copy">
			<h1><?php esc_html_e( 'Websites and quote follow-up for home service businesses.', 'jhumel' ); ?></h1>
			<p class="hero__lead"><?php esc_html_e( 'I’m Jhumel. I build websites that let homeowners describe the job, ask for a quote and get their request to the right person.', 'jhumel' ); ?></p>
			<div class="actions">
				<a class="button" href="#contact"><?php esc_html_e( 'Get a free plan', 'jhumel' ); ?></a>
				<a class="link" href="<?php echo esc_url( home_url( '/local-business/#sample' ) ); ?>"><?php esc_html_e( 'Try a sample site', 'jhumel' ); ?></a>
			</div>
			<p class="hero__note"><?php /* translators: 1: starting price of a website, 2: starting price of an automation. */ echo esc_html( sprintf( __( 'Websites from %1$s. One automation from %2$s.', 'jhumel' ), Catalog::amount( 'starter' ), Catalog::amount( 'automation' ) ) ); ?></p>
		</div>
		<div class="stage">
			<div class="stage__side">
				<div class="stage__card">
					<p class="stage__title"><?php esc_html_e( 'Get a quote', 'jhumel' ); ?></p>
					<dl>
						<div><dt><?php esc_html_e( 'Name', 'jhumel' ); ?></dt><dd><?php esc_html_e( 'Maria', 'jhumel' ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Place', 'jhumel' ); ?></dt><dd><?php echo esc_html( $jhumel_example['place'] ); ?></dd></div>
						<div><dt><?php esc_html_e( 'Job', 'jhumel' ); ?></dt><dd><?php echo esc_html( $jhumel_example['job'] ); ?></dd></div>
					</dl>
					<button class="button button--outline" type="button" data-role="toggle" data-show-label="<?php esc_attr_e( 'Show the owner’s alert', 'jhumel' ); ?>" data-reset-label="<?php esc_attr_e( 'Try again', 'jhumel' ); ?>" data-needs-script><?php esc_html_e( 'Show the owner’s alert', 'jhumel' ); ?></button>
				</div>
				<p class="stage__note"><?php esc_html_e( 'Try a made-up request and see the alert.', 'jhumel' ); ?></p>
				<p class="visually-hidden" role="status" data-role="status" data-message="<?php echo esc_attr( __( 'New quote request', 'jhumel' ) . ': ' . $jhumel_example['alert'] ); ?>"></p>
			</div>
			<div aria-hidden="true"><?php jhumel_print_lock_screen_phone( $jhumel_example['alert'] ); ?></div>
		</div>
	</div>
</section>
<!-- /wp:html -->
