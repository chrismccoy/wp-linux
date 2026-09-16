<?php
/**
 * Per-post file extension meta box.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the meta box on the post editor screen.
 */
function wplinux_register_meta_boxes() {
	add_meta_box(
		'wplinux_file_ext',
		__( 'File extension', 'wp-linux' ),
		'wplinux_render_file_ext_meta_box',
		'post',
		'side',
		'default'
	);
}

/**
 * Render the meta box fields.
 */
function wplinux_render_file_ext_meta_box( $post ) {
	$value = (string) get_post_meta( $post->ID, '_wplinux_file_ext', true );

	wp_nonce_field( 'wplinux_save_file_ext', 'wplinux_file_ext_nonce' );
	?>
	<p>
		<label for="wplinux-file-ext"><?php esc_html_e( 'Extension shown in listings', 'wp-linux' ); ?></label>
		<input
			type="text"
			id="wplinux-file-ext"
			name="wplinux_file_ext"
			class="widefat"
			value="<?php echo esc_attr( $value ); ?>"
			placeholder="md"
		/>
	</p>
	<p class="description">
		<?php
		printf(
			esc_html__( 'Without the dot. Leave empty for md. Example: %s', 'wp-linux' ),
			esc_html( $post->post_name . '.md' )
		);
		?>
	</p>
	<?php
}

/**
 * Save the file extension field.
 */
function wplinux_save_file_ext_meta( $post_id, $post ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	if ( 'post' !== $post->post_type ) {
		return;
	}

	if ( ! isset( $_POST['wplinux_file_ext_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['wplinux_file_ext_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'wplinux_save_file_ext' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$raw       = isset( $_POST['wplinux_file_ext'] ) ? sanitize_text_field( wp_unslash( $_POST['wplinux_file_ext'] ) ) : '';
	$extension = sanitize_key( ltrim( trim( $raw ), '.' ) );

	if ( '' === $extension ) {
		delete_post_meta( $post_id, '_wplinux_file_ext' );
		return;
	}

	update_post_meta( $post_id, '_wplinux_file_ext', $extension );
}
