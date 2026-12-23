<?php
/**
 * Creates the pages the theme has templates for. Their content lives in the theme, so each page is only an address.
 * Safe to run again: pages that exist are left alone.
 *
 * Local:      wp eval-file wordpress/create-pages.php
 * Production: see infra/SERVER_SETUP.md, step 7
 *
 * @package Jhumel
 */

if ( ! defined( 'ABSPATH' ) ) {
	require '/var/www/html/wp-load.php';
}

/**
 * Creates a published page unless its address is taken.
 *
 * @param string $path  Page path, such as "samples/window-cleaning". Its parent must exist.
 * @param string $title Page title, shown in the WordPress admin.
 */
function jhumel_create_page( string $path, string $title ): void {
	if ( get_page_by_path( $path ) ) {
		echo esc_html( "Exists:  /{$path}/" ) . "\n";
		return;
	}

	$parent_path = dirname( $path );
	$page_id     = wp_insert_post(
		array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			'post_title'  => $title,
			'post_name'   => basename( $path ),
			'post_parent' => '.' === $parent_path ? 0 : get_page_by_path( $parent_path )->ID,
		),
		true
	);

	if ( is_wp_error( $page_id ) ) {
		echo esc_html( "Failed:  /{$path}/ " . $page_id->get_error_message() ) . "\n";
		exit( 1 );
	}

	echo esc_html( "Created: /{$path}/" ) . "\n";
}

jhumel_create_page( 'local-business', 'Local business' );
jhumel_create_page( 'samples', 'Samples' );
jhumel_create_page( 'samples/roofing', 'Roofing sample' );
jhumel_create_page( 'samples/pressure-washing', 'Pressure washing sample' );
jhumel_create_page( 'samples/window-cleaning', 'Window cleaning sample' );
jhumel_create_page( 'automation', 'Automation' );
jhumel_create_page( 'work', 'Work' );
jhumel_create_page( 'work/lead-engine', 'Lead Engine' );
jhumel_create_page( 'work/serviceops', 'ServiceOps' );
