<?php
/**
 * Previous and next post links.
 */

defined( 'ABSPATH' ) || exit;

$wplinux_prev = wplinux_get_adjacent_post( true );
$wplinux_next = wplinux_get_adjacent_post( false );

if ( ! $wplinux_prev && ! $wplinux_next ) {
	return;
}
?>

<nav class="mt-4 bg-term-panel border border-term-border rounded-lg p-4 flex justify-between gap-4 text-xs" aria-label="<?php esc_attr_e( 'Post navigation', 'wp-linux' ); ?>">
	<?php if ( $wplinux_prev instanceof WP_Post ) : ?>
		<a href="<?php echo esc_url( get_permalink( $wplinux_prev->ID ) ); ?>" class="tap-target text-term-dim hover:text-term-cyan">
			<?php
			printf(
				esc_html__( '← prev: %s', 'wp-linux' ),
				esc_html( wplinux_get_filename( $wplinux_prev->ID ) )
			);
			?>
		</a>
	<?php else : ?>
		<span></span>
	<?php endif; ?>

	<?php if ( $wplinux_next instanceof WP_Post ) : ?>
		<a href="<?php echo esc_url( get_permalink( $wplinux_next->ID ) ); ?>" class="tap-target text-term-dim hover:text-term-cyan text-right">
			<?php
			printf(
				esc_html__( 'next: %s →', 'wp-linux' ),
				esc_html( wplinux_get_filename( $wplinux_next->ID ) )
			);
			?>
		</a>
	<?php endif; ?>
</nav>
