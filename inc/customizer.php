<?php
/**
 * Customizer settings.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the default ASCII art for the home sidebar.
 */
function wplinux_default_ascii_art() {
	return implode(
		"\n",
		[
			'      /\\',
			'     /  \\',
			'    /____\\',
			'   /  /\\  \\',
			'  /__/  \\__\\',
			'     TUX',
		]
	);
}

/**
 * Get the default ASCII art for the 404 template.
 */
function wplinux_default_404_art() {
	return implode(
		"\n",
		[
			'  _',
			' /  \\',
			'| 404|',
			' \\__/',
			'404',
			'NOT FOUND',
		]
	);
}

/**
 * Get a machine name derived from the site title.
 */
function wplinux_default_machine_name() {
	$name = sanitize_title( get_bloginfo( 'name' ) );

	if ( '' === $name ) {
		$name = 'localhost';
	}

	return $name;
}

/**
 * Get the default terminal prompt string.
 */
function wplinux_default_host_string() {
	return 'wp@' . wplinux_default_machine_name() . ':~/blog';
}

/**
 * Get the default intro paragraph.
 */
function wplinux_default_intro_text() {
	$tagline = trim( (string) get_bloginfo( 'description' ) );

	if ( '' === $tagline || 'Just another WordPress site' === $tagline ) {
		return 'Notes, logs and fixes worth keeping. Written in plain text, rendered like a terminal.';
	}

	return $tagline;
}

/**
 * Get the default man-page command for static pages.
 */
function wplinux_default_page_command() {
	return 'man ' . wplinux_default_machine_name();
}

/**
 * Get the default OS line for the system panel.
 */
function wplinux_default_os_line() {
	return 'WordPress ' . get_bloginfo( 'version' );
}

/**
 * Get the default kernel line for the system panel.
 */
function wplinux_default_kernel_line() {
	$parts = explode( '.', PHP_VERSION );

	return 'PHP ' . $parts[0] . '.' . ( isset( $parts[1] ) ? $parts[1] : '0' );
}

/**
 * Declare the default value of every Customizer control.
 */
function wplinux_customizer_defaults() {
	static $defaults = null;

	if ( null !== $defaults ) {
		return $defaults;
	}

	$defaults = [
		'host_string'         => wplinux_default_host_string(),
		'term_size'           => 'zsh — 80x24',
		'footer_global'       => true,
		'footer_text'         => 'press / to search',
		'footer_link_label'   => 'return home',
		'neofetch_command'    => 'neofetch',
		'ascii_art'           => wplinux_default_ascii_art(),
		'neofetch_os'         => wplinux_default_os_line(),
		'neofetch_kernel'     => wplinux_default_kernel_line(),
		'readme_command'      => 'cat ./README.md',
		'readme_text'         => wplinux_default_intro_text(),
		'readme_focus'        => '',
		'readme_cta_1_label'  => 'ls -la',
		'readme_cta_1_url'    => '',
		'readme_cta_2_label'  => 'grep -r',
		'readme_cta_2_url'    => '',
		'index_command'       => 'ls -lt ./posts | head -n 20',
		'index_footer_label'  => '→ archive',
		'index_footer_url'    => '',
		'single_info_command' => 'ls -la',
		'single_toc_command'  => 'cat ./TOC.md',
		'single_related_command' => 'file ./related',
		'single_back_label'   => '← cd ..',
		'single_man_command'  => 'man',
		'page_command'        => wplinux_default_page_command(),
		'page_subtitle'       => 'User Manual',
		'page_chip_1'         => '',
		'page_chip_2'         => '',
		'page_cta_label'      => '--contact',
		'page_cta_url'        => '',
		'contact_email'       => '',
		'contact_github'      => '',
		'contact_rss'         => '',
		'contact_matrix'      => '',
		'contact_irc'         => '',
		'contact_response'    => 'Response time: < 48h.',
		'history_lines'       => '',
		'gpg_fingerprint'     => '',
		'gpg_asc_url'         => '',
		'availability'        => '',
		'contact_command'     => 'write --inbox',
		'contact_subtitle'    => 'Send a message — POST /wp-json/wp-linux/v1/contact',
		'contact_footer'      => 'write --help → sends via SMTP',
		'contact_recipient'   => '',
		'nf_command'          => './request --path',
		'nf_ascii'            => wplinux_default_404_art(),
		'nf_title'            => '404 — file not found',
		'nf_text'             => 'The path you requested does not exist in this hierarchy. Check the spelling or list available files.',
		'nf_1_label'          => 'cd ~/blog',
		'nf_1_url'            => '',
		'nf_2_label'          => 'ls ./archive',
		'nf_2_url'            => '',
		'nf_3_label'          => 'grep -r',
		'nf_3_url'            => '',
		'nf_4_label'          => 'man contact',
		'nf_4_url'            => '',
		'nf_exit_code'        => 'exit code: 127',
	];

	return $defaults;
}

/**
 * Declare every Customizer section and its controls.
 */
function wplinux_customizer_config() {
	static $config = null;

	if ( null !== $config ) {
		return $config;
	}

	$config = [
		'wplinux_shell'   => [
			'title'    => __( 'Terminal Shell', 'wp-linux' ),
			'controls' => [
				'host_string'       => [
					'label'       => __( 'Prompt string', 'wp-linux' ),
					'description' => __( 'Shown in the header, the listing footer and the 404 bar. Defaults to a machine name derived from the site title.', 'wp-linux' ),
					'type'        => 'text',
				],
				'term_size'         => [
					'label'       => __( 'Terminal size label', 'wp-linux' ),
					'description' => __( 'Shown beside the prompt on the blog index only.', 'wp-linux' ),
					'type'        => 'text',
				],
				'footer_global'     => [
					'label'   => __( 'Show the footer bar on every template', 'wp-linux' ),
					'type'    => 'checkbox',
				],
				'footer_text'       => [
					'label'   => __( 'Footer text', 'wp-linux' ),
					'type'    => 'text',
				],
				'footer_link_label' => [
					'label'   => __( 'Footer home link label', 'wp-linux' ),
					'type'    => 'text',
				],
			],
		],
		'wplinux_home'    => [
			'title'    => __( 'Home Listing', 'wp-linux' ),
			'controls' => [
				'neofetch_command'    => [
					'label'   => __( 'System panel command', 'wp-linux' ),
					'type'    => 'text',
				],
				'ascii_art'           => [
					'label'       => __( 'ASCII art', 'wp-linux' ),
					'description' => __( 'Leading spaces are kept, so the art can be positioned by indenting it.', 'wp-linux' ),
					'type'        => 'ascii',
				],
				'neofetch_os'         => [
					'label'       => __( 'OS line', 'wp-linux' ),
					'description' => __( 'Defaults to the WordPress version. Edit or clear it if you would rather not publish that.', 'wp-linux' ),
					'type'        => 'text',
				],
				'neofetch_kernel'     => [
					'label'       => __( 'Kernel line', 'wp-linux' ),
					'description' => __( 'Defaults to the PHP major and minor version. Clear it to hide the line.', 'wp-linux' ),
					'type'        => 'text',
				],
				'readme_command'      => [
					'label'   => __( 'Intro panel command', 'wp-linux' ),
					'type'    => 'text',
				],
				'readme_text'         => [
					'label'       => __( 'Intro text', 'wp-linux' ),
					'description' => __( 'Defaults to the site tagline from Settings → General.', 'wp-linux' ),
					'type'        => 'html',
				],
				'readme_focus'        => [
					'label'       => __( 'Intro footnote', 'wp-linux' ),
					'description' => __( 'One dim line under the intro, e.g. a topic list. Empty by default.', 'wp-linux' ),
					'type'        => 'text',
				],
				'readme_cta_1_label'  => [
					'label'   => __( 'Intro button 1 label', 'wp-linux' ),
					'type'    => 'text',
				],
				'readme_cta_1_url'    => [
					'label'   => __( 'Intro button 1 URL', 'wp-linux' ),
					'type'    => 'url',
				],
				'readme_cta_2_label'  => [
					'label'   => __( 'Intro button 2 label', 'wp-linux' ),
					'type'    => 'text',
				],
				'readme_cta_2_url'    => [
					'label'   => __( 'Intro button 2 URL', 'wp-linux' ),
					'type'    => 'url',
				],
				'index_command'       => [
					'label'   => __( 'Listing panel command', 'wp-linux' ),
					'type'    => 'text',
				],
				'index_footer_label'  => [
					'label'   => __( 'Listing footer link label', 'wp-linux' ),
					'type'    => 'text',
				],
				'index_footer_url'    => [
					'label'       => __( 'Listing footer link URL', 'wp-linux' ),
					'description' => __( 'Leave empty to hide the link.', 'wp-linux' ),
					'type'        => 'url',
				],
			],
		],
		'wplinux_single'  => [
			'title'    => __( 'Single Post', 'wp-linux' ),
			'controls' => [
				'single_info_command'    => [
					'label'   => __( 'File info panel command', 'wp-linux' ),
					'type'    => 'text',
				],
				'single_toc_command'     => [
					'label'   => __( 'Contents panel command', 'wp-linux' ),
					'type'    => 'text',
				],
				'single_related_command' => [
					'label'   => __( 'Recent posts panel command', 'wp-linux' ),
					'type'    => 'text',
				],
				'single_back_label'      => [
					'label'   => __( 'Back link label', 'wp-linux' ),
					'type'    => 'text',
				],
				'single_man_command'     => [
					'label'       => __( 'Footer command', 'wp-linux' ),
					'description' => __( 'The post category is appended automatically.', 'wp-linux' ),
					'type'        => 'text',
				],
			],
		],
		'wplinux_pages'   => [
			'title'    => __( 'Pages & Contact', 'wp-linux' ),
			'controls' => [
				'page_command'      => [
					'label'   => __( 'Page panel command', 'wp-linux' ),
					'type'    => 'text',
				],
				'page_subtitle'     => [
					'label'   => __( 'Page subtitle', 'wp-linux' ),
					'type'    => 'text',
				],
				'page_chip_1'       => [
					'label'       => __( 'Page footer chip 1', 'wp-linux' ),
					'description' => __( 'Small bordered label under page content, e.g. LICENSE: MIT. Empty by default.', 'wp-linux' ),
					'type'        => 'text',
				],
				'page_chip_2'       => [
					'label'   => __( 'Page footer chip 2', 'wp-linux' ),
					'type'    => 'text',
				],
				'page_cta_label'    => [
					'label'   => __( 'Page footer button label', 'wp-linux' ),
					'type'    => 'text',
				],
				'page_cta_url'      => [
					'label'   => __( 'Page footer button URL', 'wp-linux' ),
					'type'    => 'url',
				],
				'contact_email'     => [
					'label'   => __( 'Contact email', 'wp-linux' ),
					'type'    => 'email',
				],
				'contact_github'    => [
					'label'   => __( 'Code host URL', 'wp-linux' ),
					'type'    => 'url',
				],
				'contact_rss'       => [
					'label'       => __( 'Feed URL', 'wp-linux' ),
					'description' => __( 'Leave empty to use the site feed.', 'wp-linux' ),
					'type'        => 'url',
				],
				'contact_matrix'    => [
					'label'   => __( 'Matrix handle', 'wp-linux' ),
					'type'    => 'text',
				],
				'contact_irc'       => [
					'label'   => __( 'IRC channel', 'wp-linux' ),
					'type'    => 'text',
				],
				'contact_response'  => [
					'label'   => __( 'Response time note', 'wp-linux' ),
					'type'    => 'text',
				],
				'history_lines'     => [
					'label'       => __( 'History panel entries', 'wp-linux' ),
					'description' => __( 'One entry per line. Leave empty to hide the panel.', 'wp-linux' ),
					'type'        => 'textarea',
				],
				'gpg_fingerprint'   => [
					'label'   => __( 'GPG fingerprint', 'wp-linux' ),
					'type'    => 'text',
				],
				'gpg_asc_url'       => [
					'label'   => __( 'Public key file URL', 'wp-linux' ),
					'type'    => 'url',
				],
				'availability'      => [
					'label'   => __( 'Availability note', 'wp-linux' ),
					'type'    => 'textarea',
				],
				'contact_command'   => [
					'label'   => __( 'Contact panel command', 'wp-linux' ),
					'type'    => 'text',
				],
				'contact_subtitle'  => [
					'label'   => __( 'Contact subtitle', 'wp-linux' ),
					'type'    => 'text',
				],
				'contact_footer'    => [
					'label'   => __( 'Contact footer note', 'wp-linux' ),
					'type'    => 'text',
				],
				'contact_recipient' => [
					'label'       => __( 'Contact form recipient', 'wp-linux' ),
					'description' => __( 'Leave empty to send to the site administration email.', 'wp-linux' ),
					'type'        => 'email',
				],
			],
		],
		'wplinux_notfound' => [
			'title'    => __( '404 Page', 'wp-linux' ),
			'controls' => [
				'nf_command'    => [
					'label'       => __( '404 panel command', 'wp-linux' ),
					'description' => __( 'The requested path is appended automatically.', 'wp-linux' ),
					'type'        => 'text',
				],
				'nf_ascii'      => [
					'label'       => __( '404 ASCII art', 'wp-linux' ),
					'description' => __( 'Leading spaces are kept, so the art can be positioned by indenting it.', 'wp-linux' ),
					'type'        => 'ascii',
				],
				'nf_title'      => [
					'label'   => __( '404 heading', 'wp-linux' ),
					'type'    => 'text',
				],
				'nf_text'       => [
					'label'   => __( '404 body text', 'wp-linux' ),
					'type'    => 'textarea',
				],
				'nf_1_label'    => [
					'label'   => __( '404 button 1 label', 'wp-linux' ),
					'type'    => 'text',
				],
				'nf_1_url'      => [
					'label'       => __( '404 button 1 URL', 'wp-linux' ),
					'description' => __( 'Leave empty to link to the home page.', 'wp-linux' ),
					'type'        => 'url',
				],
				'nf_2_label'    => [
					'label'   => __( '404 button 2 label', 'wp-linux' ),
					'type'    => 'text',
				],
				'nf_2_url'      => [
					'label'   => __( '404 button 2 URL', 'wp-linux' ),
					'type'    => 'url',
				],
				'nf_3_label'    => [
					'label'   => __( '404 button 3 label', 'wp-linux' ),
					'type'    => 'text',
				],
				'nf_3_url'      => [
					'label'   => __( '404 button 3 URL', 'wp-linux' ),
					'type'    => 'url',
				],
				'nf_4_label'    => [
					'label'   => __( '404 button 4 label', 'wp-linux' ),
					'type'    => 'text',
				],
				'nf_4_url'      => [
					'label'   => __( '404 button 4 URL', 'wp-linux' ),
					'type'    => 'url',
				],
				'nf_exit_code'  => [
					'label'   => __( '404 exit code line', 'wp-linux' ),
					'type'    => 'text',
				],
			],
		],
	];

	return $config;
}

/**
 * Get the declared default for a Customizer key.
 */
function wplinux_customizer_default( $key ) {
	$defaults = wplinux_customizer_defaults();

	return isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
}

/**
 * Read a Customizer value together with its declared default.
 */
function wplinux_mod( $key ) {
	return get_theme_mod( 'wplinux_' . $key, wplinux_customizer_default( $key ) );
}

/**
 * Map a declared control type to its sanitizer.
 */
function wplinux_customizer_sanitizer( $type ) {
	$map = [
		'text'     => 'sanitize_text_field',
		'textarea' => 'sanitize_textarea_field',
		'ascii'    => 'wplinux_sanitize_ascii',
		'html'     => 'wp_kses_post',
		'url'      => 'esc_url_raw',
		'email'    => 'sanitize_email',
		'checkbox' => 'wplinux_sanitize_checkbox',
	];

	return isset( $map[ $type ] ) ? $map[ $type ] : 'sanitize_text_field';
}

/**
 * Sanitize a block of ASCII art without messing up its layout.
 */
function wplinux_sanitize_ascii( $value ) {
	$value = wp_check_invalid_utf8( (string) $value );
	$value = strip_tags( $value );
	$value = str_replace( [ "\r\n", "\r" ], "\n", $value );

	return preg_replace( '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/', '', $value );
}

/**
 * Sanitize a checkbox value to a strict boolean.
 */
function wplinux_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Register the theme panel, its sections, settings and controls.
 */
function wplinux_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'wplinux_panel',
		[
			'title'       => __( 'WP Linux', 'wp-linux' ),
			'description' => __( 'Terminal copy, prompts and call-to-action links used across the theme.', 'wp-linux' ),
			'priority'    => 30,
		]
	);

	$priority = 10;

	foreach ( wplinux_customizer_config() as $section_id => $section ) {
		$wp_customize->add_section(
			$section_id,
			[
				'title'    => $section['title'],
				'panel'    => 'wplinux_panel',
				'priority' => $priority,
			]
		);

		$priority += 10;

		foreach ( $section['controls'] as $key => $control ) {
			$setting_id    = 'wplinux_' . $key;
			$control_type  = in_array( $control['type'], [ 'html', 'ascii' ], true ) ? 'textarea' : $control['type'];

			$wp_customize->add_setting(
				$setting_id,
				[
					'default'           => wplinux_customizer_default( $key ),
					'type'              => 'theme_mod',
					'capability'        => 'edit_theme_options',
					'transport'         => 'refresh',
					'sanitize_callback' => wplinux_customizer_sanitizer( $control['type'] ),
				]
			);

			$wp_customize->add_control(
				$setting_id,
				[
					'label'       => $control['label'],
					'description' => isset( $control['description'] ) ? $control['description'] : '',
					'section'     => $section_id,
					'type'        => $control_type,
				]
			);
		}
	}
}
