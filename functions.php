<?php
/**
 * WP Linux theme functions and definitions.
 */

defined( 'ABSPATH' ) || exit;

define( 'WPLINUX_VERSION', wp_get_theme()->get( 'Version' ) );
define( 'WPLINUX_DIR', get_template_directory() );
define( 'WPLINUX_URI', get_template_directory_uri() );

if ( ! isset( $content_width ) ) {
	$content_width = 736;
}

require WPLINUX_DIR . '/inc/cache.php';
require WPLINUX_DIR . '/inc/template-functions.php';
require WPLINUX_DIR . '/inc/template-tags.php';
require WPLINUX_DIR . '/inc/setup.php';
require WPLINUX_DIR . '/inc/enqueue.php';
require WPLINUX_DIR . '/inc/navigation.php';
require WPLINUX_DIR . '/inc/customizer.php';
require WPLINUX_DIR . '/inc/schema.php';
require WPLINUX_DIR . '/inc/meta-boxes.php';
require WPLINUX_DIR . '/inc/contact-form.php';

if ( is_admin() ) {
	require WPLINUX_DIR . '/inc/demo-content.php';
}

/*
 * Theme setup and assets.
 */
add_action( 'after_setup_theme', 'wplinux_setup' );
add_action( 'wp_enqueue_scripts', 'wplinux_enqueue_assets' );
add_filter( 'wp_preload_resources', 'wplinux_preload_resources' );

/*
 * Content filters.
 */
add_filter( 'the_content', 'wplinux_add_heading_ids', 12 );
add_filter( 'excerpt_length', 'wplinux_excerpt_length' );
add_filter( 'excerpt_more', 'wplinux_excerpt_more' );
add_filter( 'body_class', 'wplinux_body_classes' );
add_filter( 'document_title_separator', 'wplinux_title_separator' );

add_filter( 'nav_menu_css_class', 'wplinux_nav_menu_css_class', 10, 4 );
add_filter( 'nav_menu_link_attributes', 'wplinux_nav_menu_link_attributes', 10, 4 );

/*
 * Query and routing.
 */
add_action( 'init', 'wplinux_register_search_route' );
add_action( 'wp_loaded', 'wplinux_maybe_flush_rewrite_rules' );
add_action( 'after_switch_theme', 'flush_rewrite_rules' );
add_filter( 'query_vars', 'wplinux_register_query_vars' );
add_action( 'parse_query', 'wplinux_empty_search_is_search' );

/*
 * Customizer.
 */
add_action( 'customize_register', 'wplinux_customize_register' );

/*
 * Schema.org JSON-LD, printed after core's own head output.
 */
add_action( 'wp_head', 'wplinux_print_schema', 20 );

/*
 * Transient cache invalidation.
 */
add_action( 'save_post', 'wplinux_refresh_post_cache' );
add_action( 'deleted_post', 'wplinux_flush_post_cache', 10, 2 );
add_action( 'transition_post_status', 'wplinux_flush_index_on_transition', 10, 3 );
add_action( 'created_term', 'wplinux_flush_term_cache', 10, 3 );
add_action( 'edited_term', 'wplinux_flush_term_cache', 10, 3 );
add_action( 'delete_term', 'wplinux_flush_term_cache', 10, 3 );
add_action( 'switch_theme', 'wplinux_flush_index_cache' );
add_action( 'customize_save_after', 'wplinux_flush_index_cache' );

/*
 * Per-post file extension meta box.
 */
add_action( 'add_meta_boxes', 'wplinux_register_meta_boxes' );
add_action( 'save_post', 'wplinux_save_file_ext_meta', 10, 2 );

/*
 * Contact form.
 */
add_action( 'rest_api_init', 'wplinux_register_rest_routes' );
add_action( 'admin_post_wplinux_contact', 'wplinux_handle_contact_post' );
add_action( 'admin_post_nopriv_wplinux_contact', 'wplinux_handle_contact_post' );
add_action( 'template_redirect', 'wplinux_contact_status_headers' );
add_filter( 'wp_robots', 'wplinux_contact_status_robots' );

/*
 * Demo content importer, exposed under Appearance > Demo Content.
 */
if ( is_admin() ) {
	add_action( 'admin_menu', 'wplinux_register_demo_page' );
	add_action( 'admin_post_wplinux_demo_import', 'wplinux_handle_demo_import' );
	add_action( 'admin_post_wplinux_demo_remove', 'wplinux_handle_demo_remove' );
}
