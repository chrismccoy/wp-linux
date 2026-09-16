<?php
/**
 * Caching layer.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the post meta key holding the statistics bundle.
 */
function wplinux_stats_meta_key() {
	return '_wplinux_stats';
}

/**
 * List every site-wide cache key the theme writes.
 */
function wplinux_index_cache_keys() {
	return [
		'uptime_days',
		'recent_posts',
		'post_total',
	];
}

/**
 * Read a site-wide cached value, computing and storing it on a miss.
 */
function wplinux_remember( $key, $callback, $ttl = HOUR_IN_SECONDS ) {
	$transient = 'wplinux_' . sanitize_key( $key );
	$cached    = get_transient( $transient );

	if ( false !== $cached ) {
		return $cached;
	}

	$value = call_user_func( $callback );

	set_transient( $transient, $value, $ttl );

	return $value;
}

/**
 * Read the stored statistics bundle for a post.
 */
function wplinux_get_stored_post_stats( $post_id ) {
	$stored = get_post_meta( $post_id, wplinux_stats_meta_key(), true );

	if ( ! is_array( $stored ) || ! isset( $stored['modified'] ) ) {
		return false;
	}

	if ( (int) $stored['modified'] !== (int) get_post_modified_time( 'U', true, $post_id ) ) {
		return false;
	}

	return $stored;
}

/**
 * Store the statistics bundle for a post.
 */
function wplinux_set_stored_post_stats( $post_id, $stats ) {
	$stats['modified'] = (int) get_post_modified_time( 'U', true, $post_id );

	update_post_meta( $post_id, wplinux_stats_meta_key(), $stats );
}

/**
 * Recompute a post's statistics when it is saved.
 */
function wplinux_refresh_post_cache( $post_id ) {
	if ( ! wplinux_is_cacheable_post( $post_id ) ) {
		return;
	}

	$stats = wplinux_compute_post_stats( $post_id );

	wplinux_set_stored_post_stats( $post_id, $stats );
	wplinux_stats_memo( $post_id, null, true );

	if ( 'post' === get_post_type( $post_id ) ) {
		wplinux_flush_adjacent_cache();
	}
}

/**
 * Drop the site-wide indexes when a post is deleted.
 */
function wplinux_flush_post_cache( $post_id, $post = null ) {
	$type = $post instanceof WP_Post ? $post->post_type : get_post_type( $post_id );

	if ( 'post' !== $type ) {
		return;
	}

	wplinux_flush_adjacent_cache();
	wplinux_flush_index_cache();
}

/**
 * Drop the site-wide indexes when a post enters or leaves publication.
 */
function wplinux_flush_index_on_transition( $new_status, $old_status, $post ) {
	if ( $new_status === $old_status || 'post' !== $post->post_type ) {
		return;
	}

	if ( 'publish' !== $new_status && 'publish' !== $old_status ) {
		return;
	}

	wplinux_flush_index_cache();
}

/**
 * Decide whether a post ID is one the theme caches for.
 */
function wplinux_is_cacheable_post( $post_id ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return false;
	}

	return in_array( get_post_type( $post_id ), [ 'post', 'page' ], true );
}

/**
 * Drop the site-wide indexes when a post or tag term changes.
 */
function wplinux_flush_term_cache( $term_id, $tt_id, $taxonomy ) {
	unset( $term_id, $tt_id );

	if ( ! in_array( $taxonomy, [ 'category', 'post_tag' ], true ) ) {
		return;
	}

	wplinux_flush_index_cache();
}

/**
 * Get the version stamp that namespaces the adjacent-post cache.
 */
function wplinux_adjacent_cache_version() {
	return max( 1, (int) get_option( 'wplinux_adjacent_version', 1 ) );
}

/**
 * Get the previous or next post, cached.
 */
function wplinux_get_adjacent_post( $previous = true ) {
	$post_id = absint( get_the_ID() );

	if ( 0 === $post_id ) {
		return null;
	}

	$key = sprintf(
		'wplinux_adjacent_%d_%d_%s',
		wplinux_adjacent_cache_version(),
		$post_id,
		$previous ? 'prev' : 'next'
	);

	$cached = wp_cache_get( $key, 'wplinux' );

	if ( false !== $cached ) {
		return 0 === (int) $cached ? null : get_post( (int) $cached );
	}

	$adjacent = $previous ? get_previous_post() : get_next_post();
	$store    = $adjacent instanceof WP_Post ? $adjacent->ID : 0;

	wp_cache_set( $key, $store, 'wplinux', HOUR_IN_SECONDS );

	return $adjacent instanceof WP_Post ? $adjacent : null;
}

/**
 * Retire every cached adjacency by bumping the version.
 */
function wplinux_flush_adjacent_cache() {
	if ( ! wp_using_ext_object_cache() ) {
		return;
	}

	update_option( 'wplinux_adjacent_version', wplinux_adjacent_cache_version() + 1, true );
}

/**
 * Drop every site-wide cached index.
 */
function wplinux_flush_index_cache() {
	foreach ( wplinux_index_cache_keys() as $key ) {
		delete_transient( 'wplinux_' . $key );
	}
}
