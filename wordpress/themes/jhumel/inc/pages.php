<?php
/**
 * What each page is called in search results and link previews, which pages stay out of them, and links between pages.
 *
 * @package Jhumel
 */

add_action( 'wp_head', 'jhumel_output_meta_tags', 1 );
add_filter( 'pre_get_document_title', 'jhumel_document_title' );
add_filter( 'wp_robots', 'jhumel_hide_sample_from_search' );
add_filter( 'wp_sitemaps_posts_query_args', 'jhumel_leave_pages_out_of_sitemap' );
add_action( 'template_redirect', 'jhumel_redirect_parent_pages' );

/**
 * Title, description, and link preview picture for each page, by slug. The homepage is ''. Pictures are in
 * assets/images/social, and each one shows its page's headline.
 *
 * @return array<string, array{title: string, description: string, image: string}>
 */
function jhumel_page_descriptions(): array {
	return array(
		''                 => array(
			'title'       => __( 'Jhumel Builds | Websites and Automations for Small Businesses', 'jhumel' ),
			'description' => __( 'A freelance software engineer who builds websites and automations for small businesses. Fixed prices in writing, and three working demos to try.', 'jhumel' ),
			'image'       => 'home.jpg',
		),
		'local-business'   => array(
			'title'       => __( 'Websites for Local Service Businesses | Jhumel Builds', 'jhumel' ),
			'description' => __( 'Websites for roofers, pressure washers, window cleaners, and other local businesses. From $900, ready 2 weeks after I have your photos, and yours to keep.', 'jhumel' ),
			'image'       => 'local-business.jpg',
		),
		'automation'       => array(
			'title'       => __( 'Small Business Automation You Own | Jhumel Builds', 'jhumel' ),
			'description' => __( 'Automate repetitive tasks like sorting email, entering invoices, and customer follow-up. Built around how you work, and yours to keep. From $400.', 'jhumel' ),
			'image'       => 'automation.jpg',
		),
		'lead-engine'      => array(
			'title'       => __( 'Lead Engine: Quote Requests, Tracked | Jhumel Builds', 'jhumel' ),
			'description' => __( 'A demo project you can try: every quote request is saved, scored, sent to the owner’s phone, and answered with a draft. See how it works.', 'jhumel' ),
			'image'       => 'lead-engine.jpg',
		),
		'serviceops'       => array(
			'title'       => __( 'ServiceOps: Jobs, Schedules, and Invoices | Jhumel Builds', 'jhumel' ),
			'description' => __( 'A demo project you can try: booking, a phone screen for technicians, invoices, and card payments for a repair company, all in one place.', 'jhumel' ),
			'image'       => 'serviceops.jpg',
		),
		'roofing'          => array(
			'title'       => __( 'Tallpine Roofing | Sample Site by Jhumel Builds', 'jhumel' ),
			'description' => __( 'A sample roofing website by Jhumel Builds. Tallpine Roofing is not a real company.', 'jhumel' ),
			'image'       => 'local-business.jpg',
		),
		'pressure-washing' => array(
			'title'       => __( 'Brightstone Pressure Washing | Sample Site by Jhumel Builds', 'jhumel' ),
			'description' => __( 'A sample pressure washing website by Jhumel Builds. Brightstone Pressure Washing is not a real company.', 'jhumel' ),
			'image'       => 'local-business.jpg',
		),
		'window-cleaning'  => array(
			'title'       => __( 'Clearline Window Co. | Sample Site by Jhumel Builds', 'jhumel' ),
			'description' => __( 'A sample window cleaning website by Jhumel Builds. Clearline Window Co. is not a real company.', 'jhumel' ),
			'image'       => 'local-business.jpg',
		),
		'privacy-policy'   => array(
			'title'       => __( 'Privacy Policy | Jhumel Builds', 'jhumel' ),
			'description' => __( 'What the forms on this site collect, why, where it goes, and how to have it deleted.', 'jhumel' ),
			'image'       => 'home.jpg',
		),
	);
}

/**
 * The current page's title and description, or null for pages that have none, such as the 404.
 *
 * @return array{title: string, description: string, image: string}|null
 */
function jhumel_current_page_description(): ?array {
	if ( is_front_page() ) {
		return jhumel_page_descriptions()[''];
	}

	return is_page() ? jhumel_page_descriptions()[ get_post()->post_name ] ?? null : null;
}

/**
 * Uses the page's own title in the browser tab and in search results.
 *
 * @param string $title Title WordPress would build itself when this is empty.
 */
function jhumel_document_title( string $title ): string {
	return jhumel_current_page_description()['title'] ?? $title;
}

/**
 * Prints the meta description, the canonical address, and the tags apps read to build a link preview.
 */
function jhumel_output_meta_tags(): void {
	$page = jhumel_current_page_description();

	if ( null === $page ) {
		return;
	}

	$address = is_front_page() ? home_url( '/' ) : get_permalink();

	jhumel_print_meta_tag( 'name', 'description', $page['description'] );
	jhumel_print_meta_tag( 'property', 'og:type', 'website' );
	jhumel_print_meta_tag( 'property', 'og:site_name', __( 'Jhumel Builds', 'jhumel' ) );
	jhumel_print_meta_tag( 'property', 'og:title', $page['title'] );
	jhumel_print_meta_tag( 'property', 'og:description', $page['description'] );
	jhumel_print_meta_tag( 'property', 'og:url', $address );
	jhumel_print_meta_tag( 'property', 'og:image', get_theme_file_uri( 'assets/images/social/' . $page['image'] ) );
	jhumel_print_meta_tag( 'property', 'og:image:width', '1200' );
	jhumel_print_meta_tag( 'property', 'og:image:height', '630' );
	jhumel_print_meta_tag( 'property', 'og:image:alt', $page['title'] );
	jhumel_print_meta_tag( 'name', 'twitter:card', 'summary_large_image' );

	// WordPress prints the canonical address on every page but this one.
	if ( is_front_page() && ! is_singular() ) {
		printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $address ) );
	}

	// Proves to Google Search Console who owns the site. Set in wp-config.php.
	if ( is_front_page() && defined( 'JHUMEL_GOOGLE_VERIFICATION' ) && JHUMEL_GOOGLE_VERIFICATION ) {
		jhumel_print_meta_tag( 'name', 'google-site-verification', JHUMEL_GOOGLE_VERIFICATION );
	}
}

/**
 * Prints one meta tag.
 *
 * @param string $attribute "name" or "property".
 * @param string $key       What the tag describes.
 * @param string $content   Its value.
 */
function jhumel_print_meta_tag( string $attribute, string $key, string $content ): void {
	printf( '<meta %s="%s" content="%s">' . "\n", esc_attr( $attribute ), esc_attr( $key ), esc_attr( $content ) );
}

/**
 * Keeps the made-up companies out of search results. robots.txt must not block it, or search engines never see this.
 *
 * @param array<string, bool|string> $robots Robots directives.
 * @return array<string, bool|string>
 */
function jhumel_hide_sample_from_search( array $robots ): array {
	if ( null !== jhumel_current_sample() ) {
		$robots['noindex'] = true;
	}

	return $robots;
}

/**
 * Leaves the sample sites and the empty parent pages out of the sitemap.
 *
 * @param array<string, mixed> $query Sitemap query.
 * @return array<string, mixed>
 */
function jhumel_leave_pages_out_of_sitemap( array $query ): array {
	$samples      = array_map( static fn( string $trade ): string => "samples/{$trade}", array_keys( jhumel_samples() ) );
	$hidden_pages = array_filter( array_map( 'get_page_by_path', array( 'work', 'samples', ...$samples ) ) );

	$query['post__not_in'] = array_merge( $query['post__not_in'] ?? array(), wp_list_pluck( $hidden_pages, 'ID' ) );

	return $query;
}

/**
 * /samples/ and /work/ exist only to give the pages under them an address, so they lead to where those are shown.
 */
function jhumel_redirect_parent_pages(): void {
	if ( is_page( 'work' ) ) {
		wp_safe_redirect( home_url( '/#work' ), 301 );
		exit;
	}

	if ( is_page( 'samples' ) ) {
		wp_safe_redirect( home_url( '/local-business/#sample' ), 301 );
		exit;
	}
}

/**
 * Link to a page, or a fallback while that page does not exist yet, so a deploy never leaves a broken link.
 *
 * @param string $path     Page path, such as "samples/roofing".
 * @param string $fallback Where to link until the page is published.
 */
function jhumel_page_url( string $path, string $fallback ): string {
	$page = get_page_by_path( $path );

	return $page && 'publish' === $page->post_status ? get_permalink( $page ) : $fallback;
}
