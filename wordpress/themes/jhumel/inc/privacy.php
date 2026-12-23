<?php
/**
 * Keeps the WordPress account's name and username away from visitors. By default WordPress shows them in author
 * pages, the REST API, link embeds, feeds, and the sitemap.
 *
 * @package Jhumel
 */

add_action( 'template_redirect', 'jhumel_close_author_pages', 1 );
add_filter( 'rest_endpoints', 'jhumel_hide_users_from_visitors' );
add_filter( 'oembed_response_data', 'jhumel_remove_embed_author' );
add_filter( 'the_author', 'jhumel_feed_author' );
add_filter( 'wp_sitemaps_add_provider', 'jhumel_leave_users_out_of_sitemap', 10, 2 );

/**
 * Sends author pages, including /?author=1, to the homepage. It runs before WordPress redirects /?author=1 to an
 * address with the username in it.
 */
function jhumel_close_author_pages(): void {
	if ( is_author() || get_query_var( 'author' ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}

/**
 * Removes the user list from the REST API for visitors. The editor still needs it for people who are logged in.
 *
 * @param array<string, mixed> $endpoints REST endpoints by route.
 * @return array<string, mixed>
 */
function jhumel_hide_users_from_visitors( array $endpoints ): array {
	if ( is_user_logged_in() ) {
		return $endpoints;
	}

	return array_filter(
		$endpoints,
		static fn( string $route ): bool => ! str_starts_with( $route, '/wp/v2/users' ),
		ARRAY_FILTER_USE_KEY
	);
}

/**
 * Removes the author from the data other sites use to embed a link.
 *
 * @param array<string, mixed> $data Embed data.
 * @return array<string, mixed>
 */
function jhumel_remove_embed_author( array $data ): array {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
}

/**
 * Signs feeds with the site's name.
 *
 * @param string|null $author Display name of the account.
 */
function jhumel_feed_author( ?string $author ): ?string {
	return is_feed() ? __( 'Jhumel Builds', 'jhumel' ) : $author;
}

/**
 * Leaves the list of authors out of the sitemap.
 *
 * @param WP_Sitemaps_Provider $provider Sitemap section.
 * @param string               $name     Its name.
 */
function jhumel_leave_users_out_of_sitemap( WP_Sitemaps_Provider $provider, string $name ): WP_Sitemaps_Provider|false {
	return 'users' === $name ? false : $provider;
}
