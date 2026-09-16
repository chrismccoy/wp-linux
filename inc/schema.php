<?php
/**
 * Schema.org structured data.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Build the WebSite node.
 */
function wplinux_schema_website() {
	return [
		'@type'           => 'WebSite',
		'@id'             => home_url( '/#website' ),
		'name'            => get_bloginfo( 'name' ),
		'description'     => get_bloginfo( 'description' ),
		'url'             => home_url( '/' ),
		'inLanguage'      => get_bloginfo( 'language' ),
		'potentialAction' => [
			'@type'       => 'SearchAction',
			'target'      => [
				'@type'       => 'EntryPoint',
				'urlTemplate' => home_url( '/?s={search_term_string}' ),
			],
			'query-input' => 'required name=search_term_string',
		],
	];
}

/**
 * Build the author node for a post.
 */
function wplinux_schema_author( $post_id ) {
	$author_id = (int) get_post_field( 'post_author', $post_id );

	return [
		'@type' => 'Person',
		'@id'   => get_author_posts_url( $author_id ) . '#person',
		'name'  => get_the_author_meta( 'display_name', $author_id ),
		'url'   => get_author_posts_url( $author_id ),
	];
}

/**
 * Build the breadcrumb trail for a single post.
 */
function wplinux_schema_breadcrumbs( $post_id ) {
	$items = [
		[
			'@type'    => 'ListItem',
			'position' => 1,
			'name'     => __( 'Home', 'wp-linux' ),
			'item'     => home_url( '/' ),
		],
	];

	$category = wplinux_get_primary_category( $post_id );

	if ( $category instanceof WP_Term ) {
		$items[] = [
			'@type'    => 'ListItem',
			'position' => 2,
			'name'     => $category->name,
			'item'     => get_category_link( $category->term_id ),
		];
	}

	$items[] = [
		'@type'    => 'ListItem',
		'position' => count( $items ) + 1,
		'name'     => get_the_title( $post_id ),
		'item'     => get_permalink( $post_id ),
	];

	return [
		'@type'           => 'BreadcrumbList',
		'@id'             => get_permalink( $post_id ) . '#breadcrumbs',
		'itemListElement' => $items,
	];
}

/**
 * Build the graph for the current request.
 */
function wplinux_schema_graph() {
	if ( is_front_page() || is_home() ) {
		return [ wplinux_schema_website() ];
	}

	if ( is_singular( 'post' ) ) {
		$post_id = get_queried_object_id();
		$stats   = wplinux_get_post_stats( $post_id );
		$tags    = get_the_tags( $post_id );
		$keys    = [];

		if ( is_array( $tags ) ) {
			foreach ( $tags as $tag ) {
				$keys[] = $tag->name;
			}
		}

		$category = wplinux_get_primary_category( $post_id );
		$author   = wplinux_schema_author( $post_id );

		$article = [
			'@type'            => 'BlogPosting',
			'@id'              => get_permalink( $post_id ) . '#article',
			'headline'         => get_the_title( $post_id ),
			'description'      => wp_strip_all_tags( get_the_excerpt( $post_id ) ),
			'url'              => get_permalink( $post_id ),
			'datePublished'    => get_the_date( DATE_W3C, $post_id ),
			'dateModified'     => get_the_modified_date( DATE_W3C, $post_id ),
			'wordCount'        => (int) $stats['words'],
			'inLanguage'       => get_bloginfo( 'language' ),
			'author'           => $author,
			'publisher'        => $author,
			'mainEntityOfPage' => [
				'@type' => 'WebPage',
				'@id'   => get_permalink( $post_id ),
			],
		];

		if ( ! empty( $keys ) ) {
			$article['keywords'] = implode( ', ', $keys );
		}

		if ( $category instanceof WP_Term ) {
			$article['articleSection'] = $category->name;
		}

		return [ $article, wplinux_schema_breadcrumbs( $post_id ) ];
	}

	if ( is_page() ) {
		$page_id = get_queried_object_id();

		return [
			[
				'@type'        => 'WebPage',
				'@id'          => get_permalink( $page_id ) . '#webpage',
				'name'         => get_the_title( $page_id ),
				'url'          => get_permalink( $page_id ),
				'dateModified' => get_the_modified_date( DATE_W3C, $page_id ),
				'inLanguage'   => get_bloginfo( 'language' ),
				'isPartOf'     => [ '@id' => home_url( '/#website' ) ],
			],
		];
	}

	if ( is_search() ) {
		return [
			[
				'@type'      => 'SearchResultsPage',
				'name'       => get_search_query(),
				'url'        => '' === get_search_query() ? wplinux_search_url() : get_search_link( get_search_query() ),
				'inLanguage' => get_bloginfo( 'language' ),
				'isPartOf'   => [ '@id' => home_url( '/#website' ) ],
			],
		];
	}

	if ( is_archive() ) {
		return [
			[
				'@type'       => 'CollectionPage',
				'name'        => wp_strip_all_tags( get_the_archive_title() ),
				'description' => wp_strip_all_tags( get_the_archive_description() ),
				'url'         => wplinux_current_url(),
				'inLanguage'  => get_bloginfo( 'language' ),
				'isPartOf'    => [ '@id' => home_url( '/#website' ) ],
			],
		];
	}

	return [];
}

/**
 * Get the canonical URL of the current request.
 */
function wplinux_current_url() {
	$path = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';

	return home_url( $path );
}

/**
 * Print the JSON-LD block in the document head.
 */
function wplinux_print_schema() {
	$graph = wplinux_schema_graph();

	if ( empty( $graph ) ) {
		return;
	}

	$payload = wp_json_encode(
		[
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		],
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
	);

	if ( false === $payload ) {
		return;
	}

	echo '<script type="application/ld+json">' . $payload . '</script>' . "\n";
}
