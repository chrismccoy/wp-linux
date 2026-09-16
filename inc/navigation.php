<?php
/**
 * Primary navigation.
 */

defined( 'ABSPATH' ) || exit;

/**
 * Get the Tailwind classes for a navigation link.
 */
function wplinux_nav_link_classes( $is_current ) {
	$base = 'tap-target px-2 py-1 text-xs no-underline';

	if ( $is_current ) {
		return $base . ' bg-zinc-100 text-term-bg font-bold';
	}

	return $base . ' border border-term-border hover:border-term-green';
}

/**
 * Strip WordPress's default list classes from menu items.
 */
function wplinux_nav_menu_css_class( $classes, $item, $args, $depth ) {
	unset( $item, $depth );

	if ( ! isset( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $classes;
	}

	return array_values(
		array_intersect(
			$classes,
			[
				'current-menu-item',
				'current-menu-parent',
				'current-menu-ancestor',
				'current_page_item',
				'current_page_parent',
			]
		)
	);
}

/**
 * Apply the design's anchor classes to primary menu links.
 */
function wplinux_nav_menu_link_attributes( $attributes, $item, $args, $depth ) {
	unset( $depth );

	if ( ! isset( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $attributes;
	}

	$states = [
		'current-menu-item',
		'current-menu-parent',
		'current-menu-ancestor',
		'current_page_item',
		'current_page_parent',
	];

	$is_current = ! empty( array_intersect( (array) $item->classes, $states ) );

	$attributes['class'] = wplinux_nav_link_classes( $is_current );

	if ( $is_current ) {
		$attributes['aria-current'] = 'page';
	}

	return $attributes;
}

/**
 * Render a usable navigation row when no menu is assigned.
 */
function wplinux_nav_fallback( $args ) {
	$items = [
		[
			'url'     => home_url( '/' ),
			'label'   => 'index',
			'current' => is_home() || is_front_page(),
		],
	];

	$pages = get_pages(
		[
			'sort_column' => 'menu_order,post_title',
			'number'      => 4,
			'post_status' => 'publish',
		]
	);

	if ( is_array( $pages ) ) {
		foreach ( $pages as $page ) {
			$items[] = [
				'url'     => get_permalink( $page->ID ),
				'label'   => strtolower( $page->post_title ),
				'current' => is_page( $page->ID ),
			];
		}
	}

	$markup = '';

	foreach ( $items as $item ) {
		$markup .= sprintf(
			'<a href="%1$s" class="%2$s"%3$s>%4$s</a>',
			esc_url( $item['url'] ),
			esc_attr( wplinux_nav_link_classes( $item['current'] ) ),
			$item['current'] ? ' aria-current="page"' : '',
			esc_html( $item['label'] )
		);
	}

	if ( isset( $args['echo'] ) && ! $args['echo'] ) {
		return $markup;
	}

	echo $markup;
}
