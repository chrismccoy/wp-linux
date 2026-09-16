<?php
/**
 * Asset registration.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the URL of the self-hosted font stylesheet.
 */
function wplinux_fonts_url() {
	return WPLINUX_URI . '/assets/css/fonts.css';
}

/**
 * Get the URL of the primary font file.
 */
function wplinux_font_file_url() {
	return WPLINUX_URI . '/assets/fonts/jetbrains-mono-latin.woff2';
}

/**
 * Read an asset version from its modification time.
 */
function wplinux_asset_version( $relative_path ) {
	if ( 'production' === wp_get_environment_type() ) {
		return WPLINUX_VERSION;
	}

	$path = WPLINUX_DIR . '/' . ltrim( $relative_path, '/' );

	return file_exists( $path ) ? filemtime( $path ) : WPLINUX_VERSION;
}

/**
 * Enqueue front-end styles and scripts.
 */
function wplinux_enqueue_assets() {
	wp_enqueue_style(
		'wp-linux-fonts',
		wplinux_fonts_url(),
		[],
		wplinux_asset_version( 'assets/css/fonts.css' )
	);

	wp_enqueue_style(
		'wp-linux-style',
		WPLINUX_URI . '/assets/css/theme.css',
		[],
		wplinux_asset_version( 'assets/css/theme.css' )
	);

	wp_enqueue_script(
		'wp-linux-navigation',
		WPLINUX_URI . '/js/navigation.js',
		[],
		wplinux_asset_version( 'js/navigation.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	if ( is_page_template( 'template-pages/template-tags.php' ) ) {
		wp_enqueue_script(
			'wp-linux-tag-filter',
			WPLINUX_URI . '/js/tag-filter.js',
			[],
			wplinux_asset_version( 'js/tag-filter.js' ),
			[
				'in_footer' => true,
				'strategy'  => 'defer',
			]
		);
	}

	if ( ! is_page_template( 'template-pages/template-contact.php' ) ) {
		return;
	}

	wp_enqueue_script(
		'wp-linux-contact-form',
		WPLINUX_URI . '/js/contact-form.js',
		[],
		wplinux_asset_version( 'js/contact-form.js' ),
		[
			'in_footer' => true,
			'strategy'  => 'defer',
		]
	);

	wp_localize_script(
		'wp-linux-contact-form',
		'wplinuxContact',
		[
			'endpoint' => esc_url_raw( rest_url( 'wp-linux/v1/contact' ) ),
			'nonce'    => wp_create_nonce( 'wp_rest' ),
			'strings'  => [
				'sending' => __( 'sending...', 'wp-linux' ),
				'failed'  => __( 'mail: transport error — message not sent.', 'wp-linux' ),
			],
		]
	);
}

/**
 * Preload the primary font file.
 */
function wplinux_preload_resources( $resources ) {
	if ( is_admin() ) {
		return $resources;
	}

	$resources[] = [
		'href'        => wplinux_font_file_url(),
		'as'          => 'font',
		'type'        => 'font/woff2',
		'crossorigin' => 'anonymous',
	];

	return $resources;
}
