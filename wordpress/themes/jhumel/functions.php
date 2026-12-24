<?php
/**
 * Theme setup: the pattern category and WordPress cleanup. Everything else lives in inc/.
 *
 * @package Jhumel
 */

require_once __DIR__ . '/inc/assets.php';
require_once __DIR__ . '/inc/pages.php';
require_once __DIR__ . '/inc/structured-data.php';
require_once __DIR__ . '/inc/privacy.php';
require_once __DIR__ . '/inc/trades.php';
require_once __DIR__ . '/inc/samples.php';
require_once __DIR__ . '/inc/components.php';

add_action( 'init', 'jhumel_register_pattern_category' );
add_action( 'init', 'jhumel_remove_emoji_support' );
add_action( 'init', 'jhumel_remove_comment_support' );
add_action( 'init', 'jhumel_remove_extra_skip_link' );

add_filter( 'comments_open', '__return_false' );
add_filter( 'pings_open', '__return_false' );
add_filter( 'comments_array', '__return_empty_array' );
add_filter( 'xmlrpc_methods', 'jhumel_remove_pingback_methods' );
add_filter( 'wp_headers', 'jhumel_remove_pingback_header' );

/**
 * Groups the homepage patterns in the editor's pattern inserter.
 */
function jhumel_register_pattern_category(): void {
	register_block_pattern_category( 'jhumel', array( 'label' => __( 'Jhumel', 'jhumel' ) ) );
}

/**
 * Removes the emoji script and styles WordPress adds to every page.
 */
function jhumel_remove_emoji_support(): void {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'admin_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_action( 'admin_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
	remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
	remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
}

/**
 * Removes the skip link WordPress adds to block themes. The header and the sample sites print their own.
 */
function jhumel_remove_extra_skip_link(): void {
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_block_template_skip_link' );
	remove_action( 'wp_footer', 'the_block_template_skip_link' );
}

/**
 * Turns off comments and trackbacks on posts and pages.
 */
function jhumel_remove_comment_support(): void {
	foreach ( array( 'post', 'page' ) as $post_type ) {
		remove_post_type_support( $post_type, 'comments' );
		remove_post_type_support( $post_type, 'trackbacks' );
	}
}

/**
 * Removes the XML-RPC methods that receive pingbacks.
 *
 * @param array<string, callable> $methods XML-RPC methods.
 * @return array<string, callable>
 */
function jhumel_remove_pingback_methods( array $methods ): array {
	unset( $methods['pingback.ping'], $methods['pingback.extensions.getPingbacks'] );
	return $methods;
}

/**
 * Stops advertising the pingback endpoint in response headers.
 *
 * @param array<string, string> $headers Response headers.
 * @return array<string, string>
 */
function jhumel_remove_pingback_header( array $headers ): array {
	unset( $headers['X-Pingback'] );
	return $headers;
}
