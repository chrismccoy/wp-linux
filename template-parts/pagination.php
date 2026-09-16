<?php
/**
 * Pagination for listing templates.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	isset( $args ) ? $args : [],
	[ 'compact' => false ]
);

$wplinux_items = wplinux_get_pagination_items();

if ( empty( $wplinux_items ) ) {
	return;
}
?>

<nav class="wplinux-pagination flex flex-wrap gap-2<?php echo esc_attr( $args['compact'] ? '' : ' mt-4' ); ?>" aria-label="<?php esc_attr_e( 'Posts pagination', 'wp-linux' ); ?>">
	<?php foreach ( $wplinux_items as $wplinux_item ) : ?>
		<?php if ( 'dots' === $wplinux_item['type'] ) : ?>
			<span class="page-numbers dots" aria-hidden="true"><?php echo esc_html( $wplinux_item['label'] ); ?></span>
		<?php elseif ( $wplinux_item['current'] ) : ?>
			<span class="page-numbers current" aria-current="page">
				<span class="screen-reader-text"><?php esc_html_e( 'Page', 'wp-linux' ); ?> </span><?php echo esc_html( $wplinux_item['label'] ); ?>
			</span>
		<?php else : ?>
			<a
				class="page-numbers"
				href="<?php echo esc_url( $wplinux_item['url'] ); ?>"
				<?php if ( 'prev' === $wplinux_item['type'] ) : ?>
					rel="prev"
				<?php elseif ( 'next' === $wplinux_item['type'] ) : ?>
					rel="next"
				<?php endif; ?>
				<?php if ( 'number' === $wplinux_item['type'] ) : ?>
					<?php
					printf(
						'aria-label="%s"',
						esc_attr( sprintf( __( 'Page %s', 'wp-linux' ), $wplinux_item['label'] ) )
					);
					?>
				<?php endif; ?>
			><?php echo esc_html( $wplinux_item['label'] ); ?></a>
		<?php endif; ?>
	<?php endforeach; ?>
</nav>
