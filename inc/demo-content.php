<?php
/**
 * Demo content importer.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the option name holding the import state.
 */
function wplinux_demo_option() {
	return 'wplinux_demo_state';
}

/**
 * Get the absolute path of the bundled WXR file.
 */
function wplinux_demo_file() {
	return WPLINUX_DIR . '/demo/demo-content.xml';
}

/**
 * Read the recorded import state.
 */
function wplinux_demo_state() {
	$state = get_option( wplinux_demo_option(), [] );

	return is_array( $state ) ? $state : [];
}

/**
 * Get the Customizer values the demo import applies.
 */
function wplinux_demo_theme_mods( $pages ) {
	$contact_url = isset( $pages['contact'] ) ? get_permalink( $pages['contact'] ) : '';
	$year        = gmdate( 'Y' );

	return [
		'host_string'        => 'fris@kernel:~/blog',
		'term_size'          => 'zsh — 80x24',
		'footer_text'        => 'press / to search',
		'neofetch_os'        => 'Arch Linux',
		'neofetch_kernel'    => '6.8.0-arch1',
		'readme_text'        => 'Minimal notes on Linux, dotfiles and building software that survives a reboot.',
		'readme_focus'       => 'Focus: kernel, bash, containers, networking.',
		'readme_cta_1_label' => 'ls -la',
		'readme_cta_1_url'   => home_url( '/' . $year . '/' ),
		'readme_cta_2_label' => 'grep -r',
		'readme_cta_2_url'   => home_url( '/?s=' ),
		'index_footer_label' => '→ archive',
		'index_footer_url'   => home_url( '/' . $year . '/' ),
		'page_command'       => 'man fris',
		'page_subtitle'      => 'User Manual',
		'page_chip_1'        => 'LICENSE: MIT',
		'page_chip_2'        => 'PGP: 0x4A1F 9B2C',
		'page_cta_label'     => '--contact',
		'page_cta_url'       => $contact_url,
		'contact_email'      => (string) get_option( 'admin_email' ),
		'contact_matrix'     => '@fris:kernel.local',
		'contact_irc'        => 'irc.libera/#archlinux',
		'contact_response'   => 'Response time: < 48h. PGP available.',
		'history_lines'      => "2019 — first Arch install\n2021 — containers in prod\n2024 — switched to Hyprland\n2026 — this blog",
		'gpg_fingerprint'    => '4A1F 9B2C 3D0E 7F1A 8C2D 9E3F 1A2B 3C4D 5E6F 7A8B',
		'availability'       => 'Usually online 09:00–18:00 UTC. For urgent kernel oops, use email with [URGENT] in the subject.',
		'contact_command'    => 'write fris --inbox',
		'nf_2_url'           => home_url( '/' . $year . '/' ),
		'nf_3_url'           => home_url( '/?s=' ),
		'nf_4_url'           => $contact_url,
	];
}

/**
 * Register the Appearance screen.
 */
function wplinux_register_demo_page() {
	add_theme_page(
		__( 'WP Linux Demo Content', 'wp-linux' ),
		__( 'Demo Content', 'wp-linux' ),
		'manage_options',
		'wplinux-demo',
		'wplinux_render_demo_page'
	);
}

/**
 * Render the Appearance screen.
 */
function wplinux_render_demo_page() {
	$state     = wplinux_demo_state();
	$imported  = ! empty( $state['posts'] ) || ! empty( $state['menu'] );
	$file      = wplinux_demo_file();
	$available = file_exists( $file ) && class_exists( 'SimpleXMLElement' );

	$notice = isset( $_GET['wplinux_demo'] ) ? sanitize_key( wp_unslash( $_GET['wplinux_demo'] ) ) : '';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'WP Linux Demo Content', 'wp-linux' ); ?></h1>

		<?php if ( 'imported' === $notice ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Demo content imported. Visit the site to see it.', 'wp-linux' ); ?></p></div>
		<?php elseif ( 'removed' === $notice ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Demo content removed and previous settings restored.', 'wp-linux' ); ?></p></div>
		<?php elseif ( 'exists' === $notice ) : ?>
			<div class="notice notice-warning"><p><?php esc_html_e( 'Demo content is already imported. Remove it first to import again.', 'wp-linux' ); ?></p></div>
		<?php elseif ( 'missing' === $notice ) : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'demo/demo-content.xml is missing from the theme directory.', 'wp-linux' ); ?></p></div>
		<?php elseif ( 'unreadable' === $notice ) : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'The demo file could not be read or is not valid XML.', 'wp-linux' ); ?></p></div>
		<?php elseif ( 'nothing' === $notice ) : ?>
			<div class="notice notice-warning"><p><?php esc_html_e( 'No demo content was found to remove.', 'wp-linux' ); ?></p></div>
		<?php endif; ?>

		<p>
			<?php esc_html_e( 'One click populates a fresh site with the content this theme was designed around: thirty posts across six categories and seventeen tags, an About page, a Contact page, the Categories and Tags index pages, a primary menu assigned to the header, and the Customizer copy that fills the terminal panels.', 'wp-linux' ); ?>
		</p>
		<p>
			<?php esc_html_e( 'Everything created is tagged as demo content. Removing it deletes exactly those items and restores the Customizer values and menu location that were in place beforehand. Posts and pages you wrote yourself are never touched.', 'wp-linux' ); ?>
		</p>

		<?php if ( ! $available ) : ?>
			<div class="notice notice-error inline">
				<p>
					<?php if ( ! file_exists( $file ) ) : ?>
						<?php esc_html_e( 'demo/demo-content.xml is missing from the theme directory, so importing is unavailable.', 'wp-linux' ); ?>
					<?php else : ?>
						<?php esc_html_e( 'This PHP installation has no SimpleXML support, so importing is unavailable. Use Tools → Import → WordPress with demo/demo-content.xml instead.', 'wp-linux' ); ?>
					<?php endif; ?>
				</p>
			</div>
		<?php endif; ?>

		<h2><?php esc_html_e( 'Status', 'wp-linux' ); ?></h2>
		<table class="widefat striped" style="max-width:40em">
			<tbody>
				<tr>
					<td><?php esc_html_e( 'Demo content', 'wp-linux' ); ?></td>
					<td><strong><?php echo $imported ? esc_html__( 'imported', 'wp-linux' ) : esc_html__( 'not imported', 'wp-linux' ); ?></strong></td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Posts and pages created', 'wp-linux' ); ?></td>
					<td><?php echo esc_html( number_format_i18n( isset( $state['posts'] ) ? count( $state['posts'] ) : 0 ) ); ?></td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Terms created', 'wp-linux' ); ?></td>
					<td><?php echo esc_html( number_format_i18n( isset( $state['terms'] ) ? count( $state['terms'] ) : 0 ) ); ?></td>
				</tr>
				<tr>
					<td><?php esc_html_e( 'Imported on', 'wp-linux' ); ?></td>
					<td><?php echo isset( $state['time'] ) ? esc_html( wp_date( get_option( 'date_format' ) . ' H:i', (int) $state['time'] ) ) : '&mdash;'; ?></td>
				</tr>
			</tbody>
		</table>

		<h2><?php esc_html_e( 'Actions', 'wp-linux' ); ?></h2>
		<div style="display:flex;gap:1em;flex-wrap:wrap;align-items:center">
			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<input type="hidden" name="action" value="wplinux_demo_import" />
				<?php wp_nonce_field( 'wplinux_demo_import', 'wplinux_demo_nonce' ); ?>
				<?php
				submit_button(
					__( 'Import demo content', 'wp-linux' ),
					'primary',
					'submit',
					false,
					$available && ! $imported ? [] : [ 'disabled' => 'disabled' ]
				);
				?>
			</form>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm( '<?php echo esc_js( __( 'Delete all demo content and restore the previous settings?', 'wp-linux' ) ); ?>' );">
				<input type="hidden" name="action" value="wplinux_demo_remove" />
				<?php wp_nonce_field( 'wplinux_demo_remove', 'wplinux_demo_nonce' ); ?>
				<?php
				submit_button(
					__( 'Remove demo content', 'wp-linux' ),
					'delete',
					'submit',
					false,
					$imported ? [] : [ 'disabled' => 'disabled' ]
				);
				?>
			</form>
		</div>

		<h2><?php esc_html_e( 'What the import creates', 'wp-linux' ); ?></h2>
		<ul class="ul-disc">
			<li><?php esc_html_e( 'Categories: kernel, bash, arch, network', 'wp-linux' ); ?></li>
			<li><?php esc_html_e( 'Tags: kernel, bash, arch, network, systemd', 'wp-linux' ); ?></li>
			<li><?php esc_html_e( 'Thirty posts dated April to August, each with a file extension, one marked sticky and several edited after publication — enough to fill three pages at the default reading setting', 'wp-linux' ); ?></li>
			<li><?php esc_html_e( 'Pages: About, Contact, Categories, Tags — the last three already assigned to their page templates', 'wp-linux' ); ?></li>
			<li><?php esc_html_e( 'A "Primary" menu with index, archive, category, tag and search, assigned to the Primary Menu location', 'wp-linux' ); ?></li>
			<li><?php esc_html_e( 'Customizer copy for the terminal panels, sidebars and 404 page', 'wp-linux' ); ?></li>
		</ul>

		<p class="description">
			<?php esc_html_e( 'The archive links point at the current year archive, so switch Settings → Permalinks away from Plain for them to resolve.', 'wp-linux' ); ?>
		</p>
	</div>
	<?php
}

/**
 * Parse the bundled WXR file.
 */
function wplinux_demo_parse( $file ) {
	if ( ! file_exists( $file ) ) {
		return new WP_Error( 'missing', __( 'Demo file not found.', 'wp-linux' ) );
	}

	if ( ! class_exists( 'SimpleXMLElement' ) ) {
		return new WP_Error( 'unreadable', __( 'SimpleXML is not available.', 'wp-linux' ) );
	}

	$data = file_get_contents( $file );

	if ( false === $data || '' === $data ) {
		return new WP_Error( 'unreadable', __( 'Demo file could not be read.', 'wp-linux' ) );
	}

	$previous = libxml_use_internal_errors( true );
	$xml      = simplexml_load_string( $data, 'SimpleXMLElement', LIBXML_NOCDATA | LIBXML_NONET );
	libxml_clear_errors();
	libxml_use_internal_errors( $previous );

	if ( false === $xml || ! isset( $xml->channel ) ) {
		return new WP_Error( 'unreadable', __( 'Demo file is not valid XML.', 'wp-linux' ) );
	}

	return $xml;
}

/**
 * Import the bundled demo content.
 */
function wplinux_demo_import() {
	$xml = wplinux_demo_parse( wplinux_demo_file() );

	if ( is_wp_error( $xml ) ) {
		return $xml;
	}

	$channel = $xml->channel;
	$state   = [
		'posts'     => [],
		'terms'     => [],
		'menu'      => 0,
		'mods'      => [],
		'locations' => get_theme_mod( 'nav_menu_locations', [] ),
		'time'      => time(),
	];

	$id_map = [];

	$wp_channel = $channel->children( 'wp', true );

	foreach ( $wp_channel->category as $category ) {
		$slug = sanitize_title( (string) $category->children( 'wp', true )->category_nicename );
		$name = sanitize_text_field( (string) $category->children( 'wp', true )->cat_name );
		$desc = sanitize_textarea_field( (string) $category->children( 'wp', true )->category_description );

		if ( '' === $slug || term_exists( $slug, 'category' ) ) {
			continue;
		}

		$created = wp_insert_term( $name, 'category', [ 'slug' => $slug, 'description' => $desc ] );

		if ( ! is_wp_error( $created ) ) {
			$state['terms'][] = [ 'id' => (int) $created['term_id'], 'taxonomy' => 'category' ];
		}
	}

	foreach ( $wp_channel->tag as $tag ) {
		$slug = sanitize_title( (string) $tag->children( 'wp', true )->tag_slug );
		$name = sanitize_text_field( (string) $tag->children( 'wp', true )->tag_name );

		if ( '' === $slug || term_exists( $slug, 'post_tag' ) ) {
			continue;
		}

		$created = wp_insert_term( $name, 'post_tag', [ 'slug' => $slug ] );

		if ( ! is_wp_error( $created ) ) {
			$state['terms'][] = [ 'id' => (int) $created['term_id'], 'taxonomy' => 'post_tag' ];
		}
	}

	$menu_items = [];
	$page_slugs = [];

	remove_action( 'save_post', 'wplinux_refresh_post_cache' );

	foreach ( $channel->item as $item ) {
		$wp   = $item->children( 'wp', true );
		$type = (string) $wp->post_type;

		if ( 'nav_menu_item' === $type ) {
			$menu_items[] = $item;
			continue;
		}

		if ( 'post' !== $type && 'page' !== $type ) {
			continue;
		}

		$content = (string) $item->children( 'http://purl.org/rss/1.0/modules/content/' )->encoded;
		$excerpt = (string) $item->children( 'http://wordpress.org/export/1.2/excerpt/' )->encoded;
		$old_id  = (int) $wp->post_id;
		$slug    = sanitize_title( (string) $wp->post_name );

		$new_id = wp_insert_post(
			[
				'post_title'   => sanitize_text_field( (string) $item->title ),
				'post_name'    => $slug,
				'post_content' => wp_kses_post( $content ),
				'post_excerpt' => sanitize_textarea_field( $excerpt ),
				'post_status'  => 'publish',
				'post_type'    => $type,
				'post_author'  => get_current_user_id(),
				'post_date'    => sanitize_text_field( (string) $wp->post_date ),
				'menu_order'   => (int) $wp->menu_order,
				'comment_status' => 'closed',
				'ping_status'  => 'closed',
			],
			true
		);

		if ( is_wp_error( $new_id ) || 0 === $new_id ) {
			continue;
		}

		$id_map[ $old_id ] = $new_id;
		$state['posts'][]  = $new_id;

		update_post_meta( $new_id, '_wplinux_demo', 1 );

		if ( 'page' === $type ) {
			$page_slugs[ $slug ] = $new_id;
		}

		$categories = [];
		$tags       = [];

		foreach ( $item->category as $term ) {
			$domain   = (string) $term->attributes()->domain;
			$nicename = sanitize_title( (string) $term->attributes()->nicename );

			if ( 'category' === $domain ) {
				$categories[] = $nicename;
			} elseif ( 'post_tag' === $domain ) {
				$tags[] = $nicename;
			}
		}

		$category_ids = wplinux_demo_term_ids( $categories, 'category' );
		$tag_ids      = wplinux_demo_term_ids( $tags, 'post_tag' );

		if ( ! empty( $category_ids ) ) {
			wp_set_post_terms( $new_id, $category_ids, 'category', false );
		}

		if ( ! empty( $tag_ids ) ) {
			wp_set_post_terms( $new_id, $tag_ids, 'post_tag', false );
		}

		foreach ( $wp->postmeta as $postmeta ) {
			$fields = $postmeta->children( 'wp', true );
			$key    = sanitize_text_field( (string) $fields->meta_key );
			$value  = (string) $fields->meta_value;

			if ( '_wplinux_file_ext' === $key ) {
				update_post_meta( $new_id, $key, sanitize_key( $value ) );
			} elseif ( '_wp_page_template' === $key && '' !== $value ) {
				update_post_meta( $new_id, $key, sanitize_text_field( $value ) );
			}
		}

		if ( '1' === (string) $wp->is_sticky ) {
			stick_post( $new_id );
		}

		wplinux_demo_set_modified( $new_id, (string) $wp->post_modified );

		wplinux_refresh_post_cache( $new_id );
	}

	add_action( 'save_post', 'wplinux_refresh_post_cache' );

	$menu_id = wplinux_demo_build_menu( $menu_items, $id_map );

	if ( $menu_id > 0 ) {
		$state['menu'] = $menu_id;

		$locations             = (array) $state['locations'];
		$locations['primary']  = $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	foreach ( wplinux_demo_theme_mods( $page_slugs ) as $key => $value ) {
		$setting               = 'wplinux_' . $key;
		$state['mods'][ $key ] = get_theme_mod( $setting, null );

		set_theme_mod( $setting, $value );
	}

	update_option( wplinux_demo_option(), $state, false );

	wplinux_flush_index_cache();

	return $state;
}

/**
 * Force a post's modified timestamp.
 */
function wplinux_demo_set_modified( $post_id, $modified ) {
	global $wpdb;

	$modified = sanitize_text_field( $modified );

	if ( '' === $modified ) {
		return;
	}

	$wpdb->update(
		$wpdb->posts,
		[
			'post_modified'     => $modified,
			'post_modified_gmt' => $modified,
		],
		[ 'ID' => (int) $post_id ],
		[ '%s', '%s' ],
		[ '%d' ]
	);

	clean_post_cache( $post_id );
}

/**
 * Resolve term slugs to term IDs.
 */
function wplinux_demo_term_ids( $slugs, $taxonomy ) {
	$ids = [];

	foreach ( array_unique( (array) $slugs ) as $slug ) {
		if ( '' === $slug ) {
			continue;
		}

		$term = get_term_by( 'slug', $slug, $taxonomy );

		if ( $term instanceof WP_Term ) {
			$ids[] = (int) $term->term_id;
		}
	}

	return $ids;
}

/**
 * Create the primary menu from the parsed menu items.
 */
function wplinux_demo_build_menu( $items, $id_map ) {
	if ( empty( $items ) ) {
		return 0;
	}

	$name = __( 'Primary', 'wp-linux' );

	if ( is_nav_menu( $name ) ) {
		$name = 'Primary (WP Linux demo)';
	}

	$menu_id = wp_create_nav_menu( $name );

	if ( is_wp_error( $menu_id ) ) {
		return 0;
	}

	foreach ( $items as $item ) {
		$wp    = $item->children( 'wp', true );
		$metas = [];

		foreach ( $wp->postmeta as $postmeta ) {
			$fields = $postmeta->children( 'wp', true );

			$metas[ (string) $fields->meta_key ] = (string) $fields->meta_value;
		}

		$type      = isset( $metas['_menu_item_type'] ) ? sanitize_key( $metas['_menu_item_type'] ) : 'custom';
		$object    = isset( $metas['_menu_item_object'] ) ? sanitize_key( $metas['_menu_item_object'] ) : 'custom';
		$old_id    = isset( $metas['_menu_item_object_id'] ) ? (int) $metas['_menu_item_object_id'] : 0;
		$raw_url   = isset( $metas['_menu_item_url'] ) ? (string) $metas['_menu_item_url'] : '';

		if ( '%wplinux_search_url%' === $raw_url ) {
			$raw_url = wplinux_search_url();
		}

		$url       = '' === $raw_url ? '' : esc_url_raw( $raw_url );
		$object_id = isset( $id_map[ $old_id ] ) ? $id_map[ $old_id ] : 0;

		if ( 'custom' !== $type && 0 === $object_id ) {
			continue;
		}

		if ( 'custom' === $type && '' !== $url && '/' === substr( $url, 0, 1 ) ) {
			$url = home_url( $url );
		}

		wp_update_nav_menu_item(
			(int) $menu_id,
			0,
			[
				'menu-item-title'     => sanitize_text_field( (string) $item->title ),
				'menu-item-status'    => 'publish',
				'menu-item-position'  => (int) $wp->menu_order,
				'menu-item-type'      => $type,
				'menu-item-object'    => $object,
				'menu-item-object-id' => $object_id,
				'menu-item-url'       => 'custom' === $type ? $url : '',
			]
		);
	}

	return (int) $menu_id;
}

/**
 * Delete everything the import created and restore what it overwrote.
 */
function wplinux_demo_remove() {
	$state   = wplinux_demo_state();
	$removed = 0;

	if ( empty( $state ) ) {
		return 0;
	}

	if ( ! empty( $state['posts'] ) ) {
		foreach ( (array) $state['posts'] as $post_id ) {
			$post_id = (int) $post_id;

			if ( ! get_post( $post_id ) ) {
				continue;
			}

			if ( '1' !== (string) get_post_meta( $post_id, '_wplinux_demo', true ) ) {
				continue;
			}

			unstick_post( $post_id );
			wp_delete_post( $post_id, true );
			++$removed;
		}
	}

	if ( ! empty( $state['menu'] ) ) {
		$menu = wp_get_nav_menu_object( (int) $state['menu'] );

		if ( $menu ) {
			wp_delete_nav_menu( (int) $state['menu'] );
		}
	}

	if ( ! empty( $state['terms'] ) ) {
		foreach ( (array) $state['terms'] as $term ) {
			if ( ! isset( $term['id'], $term['taxonomy'] ) ) {
				continue;
			}

			wp_delete_term( (int) $term['id'], sanitize_key( $term['taxonomy'] ) );
			++$removed;
		}
	}

	if ( isset( $state['mods'] ) && is_array( $state['mods'] ) ) {
		foreach ( $state['mods'] as $key => $value ) {
			$setting = 'wplinux_' . sanitize_key( $key );

			if ( null === $value ) {
				remove_theme_mod( $setting );
			} else {
				set_theme_mod( $setting, $value );
			}
		}
	}

	if ( isset( $state['locations'] ) && is_array( $state['locations'] ) ) {
		set_theme_mod( 'nav_menu_locations', $state['locations'] );
	} else {
		remove_theme_mod( 'nav_menu_locations' );
	}

	delete_option( wplinux_demo_option() );

	wplinux_flush_index_cache();

	return $removed;
}

/**
 * Handle the import button.
 */
function wplinux_handle_demo_import() {
	wplinux_demo_verify( 'wplinux_demo_import' );

	if ( ! empty( wplinux_demo_state() ) ) {
		wplinux_demo_redirect( 'exists' );
	}

	$result = wplinux_demo_import();

	if ( is_wp_error( $result ) ) {
		wplinux_demo_redirect( $result->get_error_code() );
	}

	wplinux_demo_redirect( 'imported' );
}

/**
 * Handle the remove button.
 */
function wplinux_handle_demo_remove() {
	wplinux_demo_verify( 'wplinux_demo_remove' );

	$removed = wplinux_demo_remove();

	wplinux_demo_redirect( $removed > 0 ? 'removed' : 'nothing' );
}

/**
 * Verify capability and nonce for a demo action.
 */
function wplinux_demo_verify( $action ) {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to manage demo content.', 'wp-linux' ), '', [ 'response' => 403 ] );
	}

	$nonce = isset( $_POST['wplinux_demo_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['wplinux_demo_nonce'] ) ) : '';

	if ( '' === $nonce || ! wp_verify_nonce( $nonce, $action ) ) {
		wp_die( esc_html__( 'Security check failed.', 'wp-linux' ), '', [ 'response' => 403 ] );
	}
}

/**
 * Redirect back to the demo screen with a result code.
 */
function wplinux_demo_redirect( $code ) {
	wp_safe_redirect(
		add_query_arg(
			[
				'page'         => 'wplinux-demo',
				'wplinux_demo' => rawurlencode( sanitize_key( $code ) ),
			],
			admin_url( 'themes.php' )
		)
	);
	exit;
}
