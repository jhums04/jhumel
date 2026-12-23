<?php
/**
 * Title: Footer
 * Slug: jhumel/footer
 * Categories: jhumel
 * Inserter: no
 *
 * A PHP pattern because the footer needs the current year and the page addresses.
 *
 * @package Jhumel
 */

?>
<!-- wp:html -->
<div class="site-footer wrap">
	<p class="wordmark"><?php esc_html_e( 'Jhumel Builds', 'jhumel' ); ?></p>
	<p><?php jhumel_print_email_link(); ?></p>
	<nav aria-label="<?php esc_attr_e( 'Footer', 'jhumel' ); ?>">
		<a href="<?php echo esc_url( jhumel_page_url( 'local-business', home_url( '/#contact' ) ) ); ?>"><?php esc_html_e( 'Local business', 'jhumel' ); ?></a>
		<a href="<?php echo esc_url( jhumel_page_url( 'automation', home_url( '/#automations' ) ) ); ?>"><?php esc_html_e( 'Automation', 'jhumel' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/local-business/#sample' ) ); ?>"><?php esc_html_e( 'Sample sites', 'jhumel' ); ?></a>
		<a href="<?php echo esc_url( home_url( '/#work' ) ); ?>"><?php esc_html_e( 'Work', 'jhumel' ); ?></a>
		<a href="<?php echo esc_url( get_privacy_policy_url() ); ?>"><?php esc_html_e( 'Privacy policy', 'jhumel' ); ?></a>
	</nav>
	<p class="site-footer__small"><?php esc_html_e( 'Based in the Philippines. Working with clients worldwide.', 'jhumel' ); ?> &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php esc_html_e( 'Jhumel Builds', 'jhumel' ); ?></p>
</div>
<!-- /wp:html -->
