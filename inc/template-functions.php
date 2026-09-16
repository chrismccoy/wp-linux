<?php
/**
 * Utility helpers.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Resolve a post ID argument, falling back to the current post.
 */
function wplinux_resolve_post_id( $post_id = null ) {
	if ( null !== $post_id ) {
		return absint( $post_id );
	}

	return absint( get_the_ID() );
}

/**
 * Compute (or read from cache) the statistics bundle for a post.
 */
function wplinux_get_post_stats( $post_id = null ) {
	$post_id = wplinux_resolve_post_id( $post_id );

	if ( 0 === $post_id ) {
		return wplinux_empty_post_stats();
	}

	$memo = wplinux_stats_memo( $post_id );

	if ( null !== $memo ) {
		return $memo;
	}

	$stored = wplinux_get_stored_post_stats( $post_id );

	if ( false !== $stored ) {
		return wplinux_stats_memo( $post_id, wp_parse_args( $stored, wplinux_empty_post_stats() ) );
	}

	$stats = wplinux_compute_post_stats( $post_id );

	if ( wplinux_can_write_stats() ) {
		wplinux_set_stored_post_stats( $post_id, $stats );
	}

	return wplinux_stats_memo( $post_id, $stats );
}

/**
 * Get the shape a statistics bundle takes when there is nothing to report.
 */
function wplinux_empty_post_stats() {
	return [
		'words'        => 0,
		'reading_time' => 1,
		'bytes'        => 0,
		'headings'     => [],
	];
}

/**
 * Compute a post's statistics from its content.
 */
function wplinux_compute_post_stats( $post_id ) {
	$post_id = absint( $post_id );

	if ( 0 === $post_id ) {
		return wplinux_empty_post_stats();
	}

	$content = wplinux_get_raw_content( $post_id );
	$words   = wplinux_count_words( wplinux_get_plain_content( $post_id ) );

	return [
		'words'        => $words,
		'reading_time' => max( 1, (int) ceil( $words / 200 ) ),
		'bytes'        => strlen( $content ),
		'headings'     => wplinux_extract_headings( $content ),
	];
}

/**
 * Read, write or drop the per-request statistics memo.
 */
function wplinux_stats_memo( $post_id, $value = null, $forget = false ) {
	static $memo = [];

	$post_id = absint( $post_id );

	if ( $forget ) {
		unset( $memo[ $post_id ] );

		return null;
	}

	if ( null !== $value ) {
		$memo[ $post_id ] = $value;

		wplinux_trim_memo( $memo );

		return $value;
	}

	return isset( $memo[ $post_id ] ) ? $memo[ $post_id ] : null;
}

/**
 * Decide whether the current request may persist computed statistics.
 */
function wplinux_can_write_stats() {
	if ( wp_doing_cron() || ( defined( 'WP_CLI' ) && WP_CLI ) ) {
		return true;
	}

	return is_admin() && ! wp_doing_ajax();
}

/**
 * Read a post's raw content once per request.
 */
function wplinux_get_raw_content( $post_id ) {
	static $raw = [];

	$post_id = absint( $post_id );

	if ( ! isset( $raw[ $post_id ] ) ) {
		$raw[ $post_id ] = (string) get_post_field( 'post_content', $post_id );

		wplinux_trim_memo( $raw );
	}

	return $raw[ $post_id ];
}

/**
 * Keep a per-request memo from growing without limit.
 */
function wplinux_trim_memo( &$memo ) {
	$limit = 20;

	while ( count( $memo ) > $limit ) {
		$oldest = array_key_first( $memo );

		if ( null === $oldest ) {
			return;
		}

		unset( $memo[ $oldest ] );
	}
}

/**
 * Get a post's content stripped to normalised plain text, once per request.
 */
function wplinux_get_plain_content( $post_id ) {
	static $plain = [];

	$post_id = absint( $post_id );

	if ( ! isset( $plain[ $post_id ] ) ) {
		$text              = wp_strip_all_tags( strip_shortcodes( wplinux_get_raw_content( $post_id ) ) );
		$plain[ $post_id ] = trim( preg_replace( '/\s+/u', ' ', $text ) );

		wplinux_trim_memo( $plain );
	}

	return $plain[ $post_id ];
}

/**
 * Count words in a plain-text string.
 */
function wplinux_count_words( $text ) {
	$text = trim( preg_replace( '/\s+/u', ' ', $text ) );

	if ( '' === $text ) {
		return 0;
	}

	return count( explode( ' ', $text ) );
}

/**
 * Get the estimated reading time for a post.
 */
function wplinux_get_reading_time( $post_id = null ) {
	$stats = wplinux_get_post_stats( $post_id );

	return (int) $stats['reading_time'];
}

/**
 * Get the word count for a post.
 */
function wplinux_get_word_count( $post_id = null ) {
	$stats = wplinux_get_post_stats( $post_id );

	return (int) $stats['words'];
}

/**
 * Format a byte count the way `ls -l` would abbreviate it.
 */
function wplinux_format_bytes( $bytes ) {
	$bytes = absint( $bytes );

	if ( $bytes < 1024 ) {
		return $bytes . 'B';
	}

	if ( $bytes < 1024 * 1024 ) {
		return number_format_i18n( $bytes / 1024, 1 ) . 'K';
	}

	return number_format_i18n( $bytes / ( 1024 * 1024 ), 1 ) . 'M';
}

/**
 * Get the formatted content size for a post.
 */
function wplinux_get_filesize( $post_id = null ) {
	$stats = wplinux_get_post_stats( $post_id );

	return wplinux_format_bytes( $stats['bytes'] );
}

/**
 * Build a unique, stable slug for a heading.
 */
function wplinux_heading_slug( $text, &$used ) {
	$slug = sanitize_title( $text );

	if ( '' === $slug ) {
		$slug = 'section';
	}

	$base      = $slug;
	$increment = 2;

	while ( in_array( $slug, $used, true ) ) {
		$slug = $base . '-' . $increment;
		++$increment;
	}

	$used[] = $slug;

	return $slug;
}

/**
 * Extract level-two headings from raw post content.
 */
function wplinux_extract_headings( $content ) {
	$headings = [];
	$used     = [];

	if ( ! preg_match_all( '/<h2\b[^>]*>(.*?)<\/h2>/is', $content, $matches ) ) {
		return $headings;
	}

	foreach ( $matches[1] as $raw ) {
		$text = trim( wp_strip_all_tags( $raw ) );

		if ( '' === $text ) {
			continue;
		}

		$headings[] = [
			'id'   => wplinux_heading_slug( $text, $used ),
			'text' => $text,
		];
	}

	return $headings;
}

/**
 * Inject id attributes into level-two headings in rendered post content.
 */
function wplinux_add_heading_ids( $content ) {
	if ( ! is_singular() || ! is_main_query() || ! in_the_loop() ) {
		return $content;
	}

	$used = [];

	$result = preg_replace_callback(
		'/<h2\b(?![^>]*\sid=)([^>]*)>(.*?)<\/h2>/is',
		function ( $matches ) use ( &$used ) {
			$text = trim( wp_strip_all_tags( $matches[2] ) );

			if ( '' === $text ) {
				return $matches[0];
			}

			$id = wplinux_heading_slug( $text, $used );

			return '<h2 id="' . esc_attr( $id ) . '"' . $matches[1] . '>' . $matches[2] . '</h2>';
		},
		$content
	);

	return null === $result ? $content : $result;
}

/**
 * Get the file extension configured for a post.
 */
function wplinux_get_file_extension( $post_id = null ) {
	$post_id   = wplinux_resolve_post_id( $post_id );
	$extension = '';

	if ( $post_id > 0 ) {
		$extension = (string) get_post_meta( $post_id, '_wplinux_file_ext', true );
	}

	$extension = ltrim( trim( $extension ), '.' );

	if ( '' === $extension ) {
		$extension = 'md';
	}

	return '.' . sanitize_key( $extension );
}

/**
 * Build the terminal-style filename for a post.
 */
function wplinux_get_filename( $post_id = null ) {
	$post_id = wplinux_resolve_post_id( $post_id );

	if ( 0 === $post_id ) {
		return '';
	}

	$slug = get_post_field( 'post_name', $post_id );

	if ( '' === $slug ) {
		$slug = sanitize_title( get_the_title( $post_id ) );
	}

	if ( '' === $slug ) {
		$slug = 'untitled';
	}

	return $slug . wplinux_get_file_extension( $post_id );
}

/**
 * Get the Unix permission string shown in listings.
 */
function wplinux_get_perms( $post_id = null ) {
	$post_id = wplinux_resolve_post_id( $post_id );

	return is_sticky( $post_id ) ? '-rwxr-xr-x' : '-rw-r--r--';
}

/**
 * Get the primary category of a post.
 */
function wplinux_get_primary_category( $post_id = null ) {
	$post_id    = wplinux_resolve_post_id( $post_id );
	$categories = get_the_category( $post_id );

	if ( empty( $categories ) ) {
		return null;
	}

	return $categories[0];
}

/**
 * Build the pseudo filesystem path shown above a post.
 */
function wplinux_get_post_path( $post_id = null ) {
	$post_id  = wplinux_resolve_post_id( $post_id );
	$category = wplinux_get_primary_category( $post_id );
	$segment  = $category instanceof WP_Term ? $category->slug . '/' : '';

	return './posts/' . $segment . wplinux_get_filename( $post_id );
}

/**
 * Decide whether a post counts as edited after publication.
 */
function wplinux_is_updated( $post_id = null ) {
	$post_id = wplinux_resolve_post_id( $post_id );

	if ( 0 === $post_id ) {
		return false;
	}

	$published = (int) get_post_time( 'U', true, $post_id );
	$modified  = (int) get_post_modified_time( 'U', true, $post_id );

	return ( $modified - $published ) > DAY_IN_SECONDS;
}

/**
 * Count published posts, cached.
 */
function wplinux_get_post_total() {
	return (int) wplinux_remember(
		'post_total',
		function () {
			return (int) wp_count_posts( 'post' )->publish;
		},
		HOUR_IN_SECONDS
	);
}

/**
 * Count days since the oldest published post, cached.
 */
function wplinux_get_uptime_days() {
	return (int) wplinux_remember(
		'uptime_days',
		function () {
			$oldest = get_posts(
				[
					'numberposts'            => 1,
					'orderby'                => 'date',
					'order'                  => 'ASC',
					'post_status'            => 'publish',
					'fields'                 => 'ids',
					'no_found_rows'          => true,
					'update_post_meta_cache' => false,
					'update_post_term_cache' => false,
				]
			);

			if ( empty( $oldest ) ) {
				return 0;
			}

			$first = (int) get_post_time( 'U', true, $oldest[0] );

			return max( 0, (int) floor( ( time() - $first ) / DAY_IN_SECONDS ) );
		},
		HOUR_IN_SECONDS * 6
	);
}

/**
 * Get recent published posts, excluding one ID, cached.
 */
function wplinux_get_recent_post_ids( $count = 3, $exclude = 0 ) {
	$count   = absint( $count );
	$exclude = absint( $exclude );

	$ids = wplinux_remember(
		'recent_posts',
		function () {
			return get_posts(
				[
					'numberposts'            => 12,
					'post_status'            => 'publish',
					'fields'                 => 'ids',
					'ignore_sticky_posts'    => true,
					'no_found_rows'          => true,
					'update_post_meta_cache' => false,
					'update_post_term_cache' => false,
				]
			);
		},
		HOUR_IN_SECONDS
	);

	if ( ! is_array( $ids ) ) {
		return [];
	}

	$ids = array_values(
		array_filter(
			$ids,
			function ( $id ) use ( $exclude ) {
				return (int) $id !== $exclude;
			}
		)
	);

	$ids = array_slice( $ids, 0, $count );

	if ( ! empty( $ids ) ) {
		static $primed = [];

		$pending = array_values( array_diff( $ids, $primed ) );

		if ( ! empty( $pending ) ) {
			$primed = array_merge( $primed, $pending );

			_prime_post_caches( $pending, false, true );
		}
	}

	return $ids;
}

/**
 * Group post IDs by year and month, newest first.
 */
function wplinux_group_posts_by_month( $post_ids ) {
	$groups = [];

	foreach ( $post_ids as $post_id ) {
		$key = get_post_time( 'Y/m', false, $post_id );

		if ( ! isset( $groups[ $key ] ) ) {
			$groups[ $key ] = [
				'label' => $key,
				'ids'   => [],
			];
		}

		$groups[ $key ]['ids'][] = (int) $post_id;
	}

	return $groups;
}

/**
 * Get the line number of the first search-term match in a post.
 */
function wplinux_get_match_line( $post_id, $term ) {
	$term = trim( (string) $term );

	if ( '' === $term ) {
		return 1;
	}

	$content  = wplinux_get_raw_content( $post_id );
	$position = stripos( $content, $term );

	if ( false === $position ) {
		return 1;
	}

	return substr_count( substr( $content, 0, $position ), "\n" ) + 1;
}

/**
 * Build an excerpt with the search term highlighted.
 */
function wplinux_get_highlighted_excerpt( $post_id, $term, $length = 180 ) {
	$plain = wplinux_get_plain_content( $post_id );
	$term  = trim( (string) $term );

	if ( '' === $plain ) {
		return '';
	}

	$position = '' === $term ? false : stripos( $plain, $term );
	$prefix   = '';
	$suffix   = '';

	if ( false === $position ) {
		$snippet = mb_substr( $plain, 0, $length );
		$suffix  = mb_strlen( $plain ) > $length ? '...' : '';
	} else {
		$start   = max( 0, $position - (int) floor( $length / 3 ) );
		$snippet = mb_substr( $plain, $start, $length );
		$prefix  = $start > 0 ? '...' : '';
		$suffix  = ( $start + $length ) < mb_strlen( $plain ) ? '...' : '';
	}

	$escaped = esc_html( $prefix . $snippet . $suffix );

	if ( '' === $term ) {
		return $escaped;
	}

	$pattern = '/' . preg_quote( esc_html( $term ), '/' ) . '/iu';

	$highlighted = preg_replace(
		$pattern,
		'<mark class="bg-term-yellow text-term-bg px-1">$0</mark>',
		$escaped
	);

	return null === $highlighted ? $escaped : $highlighted;
}

/**
 * Split a multi-line Customizer value into trimmed, non-empty lines.
 */
function wplinux_get_lines( $value ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $value );

	if ( ! is_array( $lines ) ) {
		return [];
	}

	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

/**
 * Shorten excerpts to roughly the length the listing design allows.
 */
function wplinux_excerpt_length( $length ) {
	unset( $length );

	return 24;
}

/**
 * Replace the excerpt ellipsis with a terminal-style continuation marker.
 */
function wplinux_excerpt_more( $more ) {
	unset( $more );

	return '...';
}

/**
 * Add theme-specific classes to the body element.
 */
function wplinux_body_classes( $classes ) {
	$classes[] = 'bg-term-bg';
	$classes[] = 'text-zinc-300';
	$classes[] = 'font-mono';
	$classes[] = 'min-h-screen';

	if ( ! is_singular() ) {
		$classes[] = 'wplinux-listing';
	}

	return $classes;
}

/**
 * Use a shell-flavoured separator in the document title.
 */
function wplinux_title_separator( $separator ) {
	unset( $separator );

	return '—';
}

/**
 * Build the man-page style heading for a static page.
 */
function wplinux_get_manpage_title( $post_id = null ) {
	$post_id = wplinux_resolve_post_id( $post_id );
	$title   = wp_strip_all_tags( get_the_title( $post_id ) );

	if ( function_exists( 'mb_strtoupper' ) ) {
		$title = mb_strtoupper( $title, 'UTF-8' );
	} else {
		$title = strtoupper( $title );
	}

	return $title . '(1)';
}

/**
 * Treat an empty search parameter as a search rather than the blog index.
 */
function wplinux_empty_search_is_search( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$vars = (array) $query->query;

	if ( ! isset( $vars['wplinux_search'] ) && ! array_key_exists( 's', $vars ) ) {
		return;
	}

	if ( '' !== trim( (string) $query->get( 's' ) ) ) {
		return;
	}

	$query->is_search = true;
	$query->is_home   = false;

	$query->set( 'post__in', [ 0 ] );
	$query->set( 'ignore_sticky_posts', true );
}

/**
 * Decide whether the current view is a search with no term entered.
 */
function wplinux_is_empty_search() {
	return is_search() && '' === trim( (string) get_search_query() );
}

/**
 * Get the page number the current query is on.
 */
function wplinux_get_current_page( $query = null ) {
	$query = $query instanceof WP_Query ? $query : $GLOBALS['wp_query'];
	$paged = (int) $query->get( 'paged' );

	if ( 0 === $paged ) {
		$paged = (int) $query->get( 'page' );
	}

	return max( 1, $paged );
}

/**
 * Build the numbered pagination for a query.
 */
function wplinux_get_pagination_items( $args = [] ) {
	$args = wp_parse_args(
		$args,
		[
			'query'     => null,
			'mid_size'  => 2,
			'end_size'  => 1,
			'prev_text' => __( '← prev', 'wp-linux' ),
			'next_text' => __( 'next →', 'wp-linux' ),
		]
	);

	$query = $args['query'] instanceof WP_Query ? $args['query'] : $GLOBALS['wp_query'];
	$total = (int) $query->max_num_pages;

	if ( $total < 2 ) {
		return [];
	}

	$current  = min( $total, wplinux_get_current_page( $query ) );
	$mid_size = max( 0, (int) $args['mid_size'] );
	$end_size = max( 1, (int) $args['end_size'] );
	$items    = [];

	if ( $current > 1 ) {
		$items[] = [
			'type'    => 'prev',
			'page'    => $current - 1,
			'url'     => get_pagenum_link( $current - 1, false ),
			'label'   => (string) $args['prev_text'],
			'current' => false,
		];
	}

	$pages = array_merge(
		range( 1, min( $end_size, $total ) ),
		range( max( 1, $current - $mid_size ), min( $total, $current + $mid_size ) ),
		range( max( 1, $total - $end_size + 1 ), $total )
	);

	$pages = array_unique( $pages );
	sort( $pages );

	$last = 0;

	foreach ( $pages as $page ) {
		if ( $last > 0 && $page - $last > 1 ) {
			$items[] = [
				'type'    => 'dots',
				'page'    => 0,
				'url'     => '',
				'label'   => '…',
				'current' => false,
			];
		}

		$is_current = ( $page === $current );

		$items[] = [
			'type'    => 'number',
			'page'    => $page,
			'url'     => $is_current ? '' : get_pagenum_link( $page, false ),
			'label'   => number_format_i18n( $page ),
			'current' => $is_current,
		];

		$last = $page;
	}

	if ( $current < $total ) {
		$items[] = [
			'type'    => 'next',
			'page'    => $current + 1,
			'url'     => get_pagenum_link( $current + 1, false ),
			'label'   => (string) $args['next_text'],
			'current' => false,
		];
	}

	return $items;
}

/**
 * Get the URL of the search page.
 */
function wplinux_search_url() {
	if ( '' === (string) get_option( 'permalink_structure' ) ) {
		return home_url( '/?s=' );
	}

	return home_url( '/search/' );
}
