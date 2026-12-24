<?php
/**
 * Title: Header
 * Slug: jhumel/header
 * Categories: jhumel
 * Inserter: no
 *
 * The wordmark, the menu, and the one action that stays on screen. On phones the menu is a native disclosure, so it opens
 * without a script.
 *
 * @package Jhumel
 */

// Pages with their own prices link to those, so the menu never takes visitors away from what they are reading.
$jhumel_has_prices = is_page( array( 'local-business', 'automation' ) );

$jhumel_links = array(
	array( jhumel_page_url( 'local-business', home_url( '/#contact' ) ), __( 'Websites', 'jhumel' ), is_page( 'local-business' ) ? 'page' : '' ),
	array( jhumel_page_url( 'automation', home_url( '/#contact' ) ), __( 'Automation', 'jhumel' ), is_page( 'automation' ) ? 'page' : '' ),
	array( home_url( '/#work' ), __( 'Examples', 'jhumel' ), is_page( array( 'lead-engine', 'serviceops' ) ) ? 'true' : '' ),
	array( $jhumel_has_prices ? '#prices' : home_url( '/#prices' ), __( 'Prices', 'jhumel' ), '' ),
);

/**
 * Prints the menu's links. The one for the current page, or the section it belongs to, is marked.
 */
$jhumel_print_links = static function () use ( $jhumel_links ): void {
	foreach ( $jhumel_links as list( $url, $label, $current ) ) {
		if ( '' === $current ) {
			printf( '<a href="%1$s">%2$s</a>', esc_url( $url ), esc_html( $label ) );
		} else {
			printf( '<a href="%1$s" aria-current="%2$s">%3$s</a>', esc_url( $url ), esc_attr( $current ), esc_html( $label ) );
		}
	}
};
?>
<!-- wp:html -->
<a class="skip-link" href="#content"><?php esc_html_e( 'Skip to content', 'jhumel' ); ?></a>
<div class="site-header wrap">
	<a class="wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Jhumel Builds', 'jhumel' ); ?></a>
	<nav class="site-nav" aria-label="<?php esc_attr_e( 'Main', 'jhumel' ); ?>">
		<?php $jhumel_print_links(); ?>
	</nav>
	<a class="button site-header__plan" href="<?php echo esc_url( jhumel_plan_url() ); ?>"><?php esc_html_e( 'Get a free plan', 'jhumel' ); ?></a>
	<details class="site-menu">
		<summary><?php esc_html_e( 'Menu', 'jhumel' ); ?></summary>
		<nav aria-label="<?php esc_attr_e( 'Main', 'jhumel' ); ?>">
			<?php $jhumel_print_links(); ?>
		</nav>
	</details>
</div>
<!-- /wp:html -->
