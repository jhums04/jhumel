<?php
/**
 * Styles and scripts. Each page loads only what it uses.
 *
 * @package Jhumel
 */

add_action( 'wp_enqueue_scripts', 'jhumel_enqueue_assets', 20 );
add_action( 'wp_head', 'jhumel_preload_font', 2 );
add_action( 'wp_head', 'jhumel_mark_javascript', 0 );
add_filter( 'wp_speculation_rules_configuration', 'jhumel_fetch_pages_early' );

/**
 * Loads the shared stylesheet, then the current page's own files. A sample site is a client's site, so it
 * gets none of this site's styles.
 */
function jhumel_enqueue_assets(): void {
	$sample = jhumel_current_sample();

	if ( null !== $sample ) {
		wp_dequeue_style( 'global-styles' );
		jhumel_enqueue_style( 'jhumel-sample', 'assets/css/sample.css' );
		jhumel_enqueue_style( "jhumel-sample-{$sample}", "assets/css/sample-{$sample}.css" );
		jhumel_enqueue_script( 'jhumel-sample-quote', 'assets/js/sample-quote.js' );
		jhumel_enqueue_script( 'jhumel-sample-call', 'assets/js/sample-call.js' );
		jhumel_enqueue_script( "jhumel-sample-{$sample}", "assets/js/sample-{$sample}.js" );
		return;
	}

	jhumel_enqueue_style( 'jhumel', 'style.css' );
	jhumel_enqueue_script( 'jhumel-menu', 'assets/js/menu.js' );

	if ( is_front_page() ) {
		jhumel_enqueue_style( 'jhumel-home', 'assets/css/home.css' );
		jhumel_enqueue_script( 'jhumel-request-demo', 'assets/js/request-demo.js' );
		jhumel_enqueue_script( 'jhumel-sample-request', 'assets/js/sample-request.js' );
	}

	if ( is_page( 'local-business' ) ) {
		jhumel_enqueue_style( 'jhumel-local-business', 'assets/css/local-business.css' );
		jhumel_enqueue_script( 'jhumel-phone-story', 'assets/js/phone-story.js' );
		jhumel_enqueue_script( 'jhumel-plan-choices', 'assets/js/plan-choices.js' );
	}

	if ( is_page( 'automation' ) ) {
		jhumel_enqueue_style( 'jhumel-automation', 'assets/css/automation.css' );
		jhumel_enqueue_script( 'jhumel-inbox-sort', 'assets/js/inbox-sort.js' );
	}

	if ( is_page( array( 'lead-engine', 'serviceops' ) ) ) {
		jhumel_enqueue_style( 'jhumel-project', 'assets/css/project.css' );
		jhumel_enqueue_style( 'jhumel-viewer', 'assets/css/viewer.css' );
		jhumel_enqueue_script( 'jhumel-gallery', 'assets/js/gallery.js' );
	}
}

/**
 * Enqueues a theme stylesheet, versioned by its last change.
 *
 * @param string $handle Style handle.
 * @param string $path   Path inside the theme.
 */
function jhumel_enqueue_style( string $handle, string $path ): void {
	wp_enqueue_style( $handle, get_theme_file_uri( $path ), array(), (string) filemtime( get_theme_file_path( $path ) ) );
}

/**
 * Enqueues a deferred theme script, versioned by its last change.
 *
 * @param string $handle Script handle.
 * @param string $path   Path inside the theme.
 */
function jhumel_enqueue_script( string $handle, string $path ): void {
	wp_enqueue_script(
		$handle,
		get_theme_file_uri( $path ),
		array(),
		(string) filemtime( get_theme_file_path( $path ) ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
}

/**
 * Fetches the page's one font early, so headings do not change shape after they appear.
 */
function jhumel_preload_font(): void {
	$sample = jhumel_current_sample();
	$font   = null === $sample ? 'commissioner' : jhumel_samples()[ $sample ]['font'];

	printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_theme_file_uri( "assets/fonts/{$font}.woff2" ) ) );
}

/**
 * Marks the page as having JavaScript before anything is drawn. Controls that need a script stay hidden without it.
 */
function jhumel_mark_javascript(): void {
	wp_print_inline_script_tag( "document.documentElement.classList.add( 'js' );" );
}

/**
 * Fetches a page when the pointer rests on its link, so it opens without a wait. WordPress by default waits for the
 * click. It turns this off for people who are logged in.
 *
 * @param array<string, string>|null $configuration Null when WordPress has turned it off.
 * @return array<string, string>|null
 */
function jhumel_fetch_pages_early( ?array $configuration ): ?array {
	if ( null === $configuration ) {
		return null;
	}

	return array(
		'mode'      => 'prefetch',
		'eagerness' => 'moderate',
	);
}
