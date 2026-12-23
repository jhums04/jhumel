<?php
/**
 * Title: Header
 * Slug: jhumel/header
 * Categories: jhumel
 * Inserter: no
 *
 * The wordmark and the menu. On phones the menu is a native disclosure, so it opens without a script.
 *
 * @package Jhumel
 */

// Pages with their own prices or form link to those, so the menu never takes visitors away from what they are reading.
$jhumel_has_prices = is_page( array( 'local-business', 'automation' ) );
$jhumel_form_url   = home_url( '/#contact' );

if ( is_page( 'local-business' ) ) {
	$jhumel_form_url = '#free-plan';
} elseif ( is_page( 'automation' ) ) {
	$jhumel_form_url = '#contact';
}

$jhumel_links = array(
	array( home_url( '/' ), __( 'Home', 'jhumel' ), is_front_page() ),
	array( jhumel_page_url( 'local-business', home_url( '/#contact' ) ), __( 'Local business', 'jhumel' ), is_page( 'local-business' ) ),
	array( jhumel_page_url( 'automation', home_url( '/#automations' ) ), __( 'Automation', 'jhumel' ), is_page( 'automation' ) ),
	array( home_url( '/#work' ), __( 'Work', 'jhumel' ), is_page( array( 'lead-engine', 'serviceops' ) ) ),
	array( $jhumel_has_prices ? '#prices' : home_url( '/#prices' ), __( 'Prices', 'jhumel' ), false ),
);

/**
 * Prints the menu's links. The one for the current page, or the section it belongs to, is marked.
 */
$jhumel_print_links = static function () use ( $jhumel_links, $jhumel_form_url ): void {
	foreach ( $jhumel_links as list( $url, $label, $is_current ) ) {
		printf( '<a href="%1$s"%2$s>%3$s</a>', esc_url( $url ), $is_current ? ' aria-current="true"' : '', esc_html( $label ) );
	}

	printf( '<a class="button" href="%1$s">%2$s</a>', esc_url( $jhumel_form_url ), esc_html__( 'Start a project', 'jhumel' ) );
};
?>
<!-- wp:html -->
<a class="skip-link" href="#content"><?php esc_html_e( 'Skip to content', 'jhumel' ); ?></a>
<div class="site-header wrap">
	<a class="wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Jhumel Builds', 'jhumel' ); ?></a>
	<nav class="site-nav" aria-label="<?php esc_attr_e( 'Main', 'jhumel' ); ?>">
		<?php $jhumel_print_links(); ?>
	</nav>
	<details class="site-menu" name="site-menu">
		<summary><?php esc_html_e( 'Menu', 'jhumel' ); ?></summary>
		<nav aria-label="<?php esc_attr_e( 'Main', 'jhumel' ); ?>">
			<?php $jhumel_print_links(); ?>
		</nav>
	</details>
</div>
<!-- /wp:html -->
