<?php
/**
 * Title: Hero
 * Slug: jhumel/hero
 * Categories: jhumel
 * Inserter: no
 *
 * What I do, the two paths, and an example of it working: a quote form and the phone that hears about it
 * (assets/js/request-demo.js plays it again).
 *
 * @package Jhumel
 */

$jhumel_example = jhumel_trades()[ JHUMEL_DEFAULT_TRADE ];
?>
<!-- wp:html -->
<section class="hero" data-request-demo>
	<?php jhumel_print_window_light(); ?>
	<div class="wrap">
		<div class="hero__copy">
			<h1><?php esc_html_e( 'Websites and automations for small businesses', 'jhumel' ); ?></h1>
			<p class="hero__lead"><?php esc_html_e( 'I’m Jhumel, a freelance software engineer. I build websites that bring in quote requests, and automations that take repeat work off your team.', 'jhumel' ); ?></p>
			<nav class="paths" aria-label="<?php esc_attr_e( 'Choose what you need', 'jhumel' ); ?>">
				<a href="<?php echo esc_url( jhumel_page_url( 'local-business', '#contact' ) ); ?>"><?php esc_html_e( 'I run a local business', 'jhumel' ); ?><?php jhumel_print_arrow(); ?></a>
				<a href="<?php echo esc_url( jhumel_page_url( 'automation', '#contact' ) ); ?>"><?php esc_html_e( 'My team repeats too much work', 'jhumel' ); ?><?php jhumel_print_arrow(); ?></a>
			</nav>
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
					<button class="button" type="button" data-role="send" data-needs-script><?php esc_html_e( 'Send request', 'jhumel' ); ?></button>
				</div>
				<p class="stage__note"><?php esc_html_e( 'An example. Press “Send request” and watch it reach the owner’s phone.', 'jhumel' ); ?> <a href="#lead-engine"><?php esc_html_e( 'Try the real one', 'jhumel' ); ?></a></p>
				<p class="visually-hidden" role="status" data-role="status" data-message="<?php esc_attr_e( 'The phone shows a new quote request from Maria, with a button to call her.', 'jhumel' ); ?>"></p>
			</div>
			<div aria-hidden="true"><?php jhumel_print_lock_screen_phone(); ?></div>
		</div>
	</div>
</section>
<!-- /wp:html -->
