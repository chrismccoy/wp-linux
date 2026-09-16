<?php
/**
 * Theme setup.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme supports, menus and text domain.
 */
function wplinux_setup() {
	load_theme_textdomain( 'wp-linux', WPLINUX_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );

	add_theme_support( 'post-thumbnails' );

	add_theme_support(
		'html5',
		[
			'search-form',
			'gallery',
			'caption',
			'style',
			'script',
		]
	);

	register_nav_menus(
		[
			'primary' => esc_html__( 'Primary Menu', 'wp-linux' ),
		]
	);
}

/**
 * Register the /search/ route.
 */
function wplinux_register_search_route() {
	add_rewrite_rule( '^search/?$', 'index.php?wplinux_search=1', 'top' );
}

/**
 * Allow the search route variable through WP_Query.
 */
function wplinux_register_query_vars( $vars ) {
	$vars[] = 'wplinux_search';

	return $vars;
}

/**
 * Rebuild the rewrite rules once, when the search route is missing from them.
 */
function wplinux_maybe_flush_rewrite_rules() {
	$rules = get_option( 'rewrite_rules' );

	if ( ! is_array( $rules ) || empty( $rules ) ) {
		return;
	}

	if ( isset( $rules['^search/?$'] ) ) {
		return;
	}

	flush_rewrite_rules( false );
}
