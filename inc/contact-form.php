<?php
/**
 * Contact form handling.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the REST route used by the AJAX path.
 */
function wplinux_register_rest_routes() {
	register_rest_route(
		'wp-linux/v1',
		'/contact',
		[
			'methods'             => 'POST',
			'callback'            => 'wplinux_rest_contact',
			'permission_callback' => '__return_true',
			'args'                => [
				'name'    => [
					'required' => true,
					'type'     => 'string',
				],
				'email'   => [
					'required' => true,
					'type'     => 'string',
				],
				'subject' => [
					'required' => true,
					'type'     => 'string',
				],
				'message' => [
					'required' => true,
					'type'     => 'string',
				],
				'website' => [
					'required' => false,
					'type'     => 'string',
				],
			],
		]
	);
}

/**
 * Get the address contact messages are delivered to.
 */
function wplinux_contact_recipient() {
	$configured = sanitize_email( (string) wplinux_mod( 'contact_recipient' ) );

	if ( '' !== $configured && is_email( $configured ) ) {
		return $configured;
	}

	return (string) get_option( 'admin_email' );
}

/**
 * Get the requesting client's IP address.
 */
function wplinux_get_client_ip() {
	if ( ! isset( $_SERVER['REMOTE_ADDR'] ) ) {
		return '';
	}

	$ip = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );

	return (string) filter_var( $ip, FILTER_VALIDATE_IP );
}

/**
 * Get the human-readable message for a submission result code.
 */
function wplinux_contact_message( $code ) {
	$messages = [
		'sent'      => __( 'mail: message queued for delivery.', 'wp-linux' ),
		'required'  => __( 'mail: missing required field — nothing sent.', 'wp-linux' ),
		'email'     => __( 'mail: invalid sender address.', 'wp-linux' ),
		'ratelimit' => __( 'mail: too many requests — wait a minute and retry.', 'wp-linux' ),
		'transport' => __( 'mail: transport error — message not sent.', 'wp-linux' ),
	];

	return isset( $messages[ $code ] ) ? $messages[ $code ] : $messages['transport'];
}

/**
 * Get the cache key holding a slice of the rate-limit map.
 */
function wplinux_contact_throttle_key( $ip = '' ) {
	if ( wp_using_ext_object_cache() || '' === $ip ) {
		return 'wplinux_contact_throttle';
	}

	return 'wplinux_contact_throttle_' . substr( md5( $ip ), 0, 1 );
}

/**
 * Read the rate-limit map.
 */
function wplinux_get_contact_throttle_map( $ip = '' ) {
	$key = wplinux_contact_throttle_key( $ip );
	$map = wp_using_ext_object_cache()
		? wp_cache_get( $key, 'wplinux' )
		: get_transient( $key );

	return is_array( $map ) ? $map : [];
}

/**
 * Write the rate-limit map back.
 */
function wplinux_set_contact_throttle_map( $map, $ip = '' ) {
	$key = wplinux_contact_throttle_key( $ip );
	$ttl = MINUTE_IN_SECONDS * 5;

	if ( wp_using_ext_object_cache() ) {
		wp_cache_set( $key, $map, 'wplinux', $ttl );
		return;
	}

	set_transient( $key, $map, $ttl );
}

/**
 * Check whether an address has submitted within the throttle window.
 */
function wplinux_is_contact_throttled( $ip ) {
	if ( '' === $ip ) {
		return false;
	}

	$map = wplinux_get_contact_throttle_map( $ip );

	if ( empty( $map ) ) {
		return false;
	}

	$hash = md5( $ip );

	return isset( $map[ $hash ] ) && ( (int) $map[ $hash ] + MINUTE_IN_SECONDS ) > time();
}

/**
 * Record a submission attempt against an address.
 */
function wplinux_record_contact_attempt( $ip ) {
	if ( '' === $ip ) {
		return;
	}

	$map = wplinux_get_contact_throttle_map( $ip );
	$now = time();

	foreach ( $map as $hash => $stamp ) {
		if ( ( (int) $stamp + MINUTE_IN_SECONDS ) <= $now ) {
			unset( $map[ $hash ] );
		}
	}

	$limit = wp_using_ext_object_cache() ? 200 : 32;

	if ( count( $map ) >= $limit ) {
		arsort( $map );
		$map = array_slice( $map, 0, $limit - 1, true );
	}

	$map[ md5( $ip ) ] = $now;

	wplinux_set_contact_throttle_map( $map, $ip );
}

/**
 * Validate and deliver a contact submission.
 */
function wplinux_handle_contact_submission( $input ) {
	if ( ! empty( $input['website'] ) ) {
		return true;
	}

	$ip = wplinux_get_client_ip();

	if ( wplinux_is_contact_throttled( $ip ) ) {
		return new WP_Error( 'ratelimit', wplinux_contact_message( 'ratelimit' ) );
	}

	wplinux_record_contact_attempt( $ip );

	$name    = sanitize_text_field( isset( $input['name'] ) ? $input['name'] : '' );
	$email   = sanitize_email( isset( $input['email'] ) ? $input['email'] : '' );
	$subject = sanitize_text_field( isset( $input['subject'] ) ? $input['subject'] : '' );
	$message = sanitize_textarea_field( isset( $input['message'] ) ? $input['message'] : '' );

	if ( '' === $name || '' === $subject || '' === $message || '' === $email ) {
		return new WP_Error( 'required', wplinux_contact_message( 'required' ) );
	}

	if ( ! is_email( $email ) ) {
		return new WP_Error( 'email', wplinux_contact_message( 'email' ) );
	}

	$body = sprintf(
		__( "From: %1\$s <%2\$s>\n\n%3\$s", 'wp-linux' ),
		$name,
		$email,
		$message
	);

	$sent = wp_mail(
		wplinux_contact_recipient(),
		sprintf(
			__( '[%1$s] %2$s', 'wp-linux' ),
			get_bloginfo( 'name' ),
			$subject
		),
		$body,
		[ 'Reply-To: ' . $name . ' <' . $email . '>' ]
	);

	if ( ! $sent ) {
		return new WP_Error( 'transport', wplinux_contact_message( 'transport' ) );
	}

	return true;
}

/**
 * REST callback for the AJAX submission path.
 */
function wplinux_rest_contact( $request ) {
	$result = wplinux_handle_contact_submission(
		[
			'name'    => (string) $request->get_param( 'name' ),
			'email'   => (string) $request->get_param( 'email' ),
			'subject' => (string) $request->get_param( 'subject' ),
			'message' => (string) $request->get_param( 'message' ),
			'website' => (string) $request->get_param( 'website' ),
		]
	);

	if ( is_wp_error( $result ) ) {
		return new WP_REST_Response(
			[
				'sent'    => false,
				'code'    => $result->get_error_code(),
				'message' => $result->get_error_message(),
			],
			'ratelimit' === $result->get_error_code() ? 429 : 400
		);
	}

	return new WP_REST_Response(
		[
			'sent'    => true,
			'code'    => 'sent',
			'message' => wplinux_contact_message( 'sent' ),
		],
		200
	);
}

/**
 * Handler for the no-JavaScript submission path.
 */
function wplinux_handle_contact_post() {
	$nonce = isset( $_POST['wplinux_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['wplinux_contact_nonce'] ) ) : '';

	if ( '' === $nonce || ! wp_verify_nonce( $nonce, 'wplinux_contact' ) ) {
		wp_die( esc_html__( 'Security check failed.', 'wp-linux' ), '', [ 'response' => 403 ] );
	}

	$result = wplinux_handle_contact_submission(
		[
			'name'    => isset( $_POST['name'] ) ? wp_unslash( $_POST['name'] ) : '',
			'email'   => isset( $_POST['email'] ) ? wp_unslash( $_POST['email'] ) : '',
			'subject' => isset( $_POST['subject'] ) ? wp_unslash( $_POST['subject'] ) : '',
			'message' => isset( $_POST['message'] ) ? wp_unslash( $_POST['message'] ) : '',
			'website' => isset( $_POST['website'] ) ? sanitize_text_field( wp_unslash( $_POST['website'] ) ) : '',
		]
	);

	$redirect = isset( $_POST['redirect_to'] ) ? esc_url_raw( wp_unslash( $_POST['redirect_to'] ) ) : '';
	$redirect = wp_validate_redirect( $redirect, home_url( '/' ) );
	$code     = is_wp_error( $result ) ? $result->get_error_code() : 'sent';

	wp_safe_redirect( add_query_arg( 'wplinux_status', rawurlencode( $code ), $redirect ) );
	exit;
}

/**
 * Read the submission result code from the current request.
 */
function wplinux_contact_status_code() {
	if ( ! isset( $_GET['wplinux_status'] ) ) {
		return '';
	}

	$code = sanitize_key( wp_unslash( $_GET['wplinux_status'] ) );

	$allowed = [ 'sent', 'required', 'email', 'ratelimit', 'transport' ];

	return in_array( $code, $allowed, true ) ? $code : '';
}

/**
 * Keep submission result pages out of caches and search results.
 */
function wplinux_contact_status_headers() {
	if ( '' === wplinux_contact_status_code() ) {
		return;
	}

	nocache_headers();
}

/**
 * Mark submission result pages noindex.
 */
function wplinux_contact_status_robots( $robots ) {
	if ( '' === wplinux_contact_status_code() ) {
		return $robots;
	}

	return wp_robots_no_robots( $robots );
}
