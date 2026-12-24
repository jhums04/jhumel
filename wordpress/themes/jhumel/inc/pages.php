<?php
/**
 * What each page is called in search results and link previews, which pages stay out of them, and links between pages.
 *
 * @package Jhumel
 */

use QuoteForm\Catalog;

add_action( 'wp_head', 'jhumel_output_meta_tags', 1 );
add_filter( 'pre_get_document_title', 'jhumel_document_title' );
add_filter( 'get_site_icon_url', 'jhumel_site_icon_url', 10, 2 );
add_filter( 'wp_robots', 'jhumel_hide_sample_from_search' );
add_filter( 'wp_sitemaps_posts_query_args', 'jhumel_leave_pages_out_of_sitemap' );
add_action( 'template_redirect', 'jhumel_redirect_parent_pages' );

/**
 * Title, description, and link preview picture for each page, by slug. The homepage is ''. Pictures are in
 * assets/images/social. Most show their page's headline.
 *
 * @return array<string, array{title: string, description: string, image: string}>
 */
function jhumel_page_descriptions(): array {
	return array(
		''                 => array(
			'title'       => __( 'Home Service Websites and Quote Follow-up | Jhumel Builds', 'jhumel' ),
			'description' => __( 'I build websites and follow-up tools for roofers, pressure washers and window cleaners. Try a sample and ask for a free plan.', 'jhumel' ),
			'image'       => 'home.jpg',
		),
		'local-business'   => array(
			'title'       => __( 'Websites for Local Service Businesses | Jhumel Builds', 'jhumel' ),
			/* translators: %s: starting price, such as $1,200. */
			'description' => sprintf( __( 'Compare website packages from %s. Try roofing, pressure washing and window cleaning examples and see what reaches your phone.', 'jhumel' ), Catalog::amount( 'starter' ) ),
			'image'       => 'local-business.jpg',
		),
		'automation'       => array(
			'title'       => __( 'Quote Follow-up and Office Automation | Jhumel Builds', 'jhumel' ),
			/* translators: %s: starting price, such as $1,200. */
			'description' => sprintf( __( 'See how one request can reach your list and become a draft you approve. One defined automation starts at %s.', 'jhumel' ), Catalog::amount( 'automation' ) ),
			'image'       => 'automation.jpg',
		),
		'lead-engine'      => array(
			'title'       => __( 'Quote Request Tracking Demo | Jhumel Builds', 'jhumel' ),
			'description' => __( 'Follow a fictional request from form to alert, draft and decision in my Lead Engine demo.', 'jhumel' ),
			'image'       => 'lead-engine.jpg',
		),
		'serviceops'       => array(
			'title'       => __( 'Crew Scheduling and Invoice Demo | Jhumel Builds', 'jhumel' ),
			'description' => __( 'See how an office assigns a job, a technician checks the details and a customer previews a test invoice.', 'jhumel' ),
			'image'       => 'serviceops.jpg',
		),
		'window-cleaning'  => array(
			'title'       => __( 'Window Cleaning Website Sample | Jhumel Builds', 'jhumel' ),
			'description' => __( 'Try a fictional window count and quote form, then ask for a plan for your own business.', 'jhumel' ),
			'image'       => 'local-business.jpg',
		),
		'pressure-washing' => array(
			'title'       => __( 'Pressure Washing Website Sample | Jhumel Builds', 'jhumel' ),
			'description' => __( 'Try a driveway comparison and sample request for a fictional pressure washing company.', 'jhumel' ),
			'image'       => 'local-business.jpg',
		),
		'roofing'          => array(
			'title'       => __( 'Roofing Website Sample | Jhumel Builds', 'jhumel' ),
			'description' => __( 'Try a fictional roof inspection request and preview the information an owner receives.', 'jhumel' ),
			'image'       => 'local-business.jpg',
		),
		'privacy-policy'   => array(
			'title'       => __( 'Privacy Policy | Jhumel Builds', 'jhumel' ),
			'description' => __( 'See how I handle project inquiries, what appears in public demos and how to contact me about your information.', 'jhumel' ),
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
	if ( is_404() ) {
		return __( 'Page Not Found | Jhumel Builds', 'jhumel' );
	}

	return jhumel_current_page_description()['title'] ?? $title;
}

/**
 * Prints the meta description, the canonical address, and the tags apps read to build a link preview.
 */
function jhumel_output_meta_tags(): void {
	$page = jhumel_current_page_description();

	if ( is_404() ) {
		jhumel_print_meta_tag( 'name', 'description', __( 'Find website examples, prices and automation services from Jhumel Builds.', 'jhumel' ) );
	}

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

/**
 * The site's icon, for browser tabs, bookmarks, phones' home screens, and /favicon.ico. WordPress prints the tags. An
 * icon uploaded under Settings > General is used instead of this one.
 *
 * @param string $url  Address of the uploaded icon, or a fallback.
 * @param int    $size Width in pixels.
 */
function jhumel_site_icon_url( string $url, int $size ): string {
	if ( get_option( 'site_icon' ) ) {
		return $url;
	}

	$file_size = match ( true ) {
		$size <= 32  => 32,
		$size <= 180 => 180,
		$size <= 192 => 192,
		default      => 512,
	};

	return get_theme_file_uri( "assets/images/icon/icon-{$file_size}.png" );
}
