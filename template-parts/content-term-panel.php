<?php
/**
 * One category panel in the categories index.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	isset( $args ) ? $args : [],
	[
		'term'  => null,
		'posts' => [],
	]
);

if ( ! $args['term'] instanceof WP_Term ) {
	return;
}
?>

<section class="bg-term-panel border border-term-border rounded-lg overflow-hidden">
	<div class="px-4 py-2 border-b border-term-border bg-term-bg flex justify-between gap-4">
		<h2 class="text-sm font-normal">
			<a href="<?php echo esc_url( get_category_link( $args['term']->term_id ) ); ?>" class="text-term-cyan hover:underline"><?php echo esc_html( $args['term']->slug ); ?>/</a>
		</h2>
		<span class="text-xs text-term-dim">
			<?php
			printf(
				esc_html( _n( '%s file', '%s files', (int) $args['term']->count, 'wp-linux' ) ),
				esc_html( number_format_i18n( (int) $args['term']->count ) )
			);
			?>
		</span>
	</div>

	<?php if ( ! empty( $args['posts'] ) ) : ?>
		<div class="divide-y divide-term-border">
			<?php foreach ( $args['posts'] as $wplinux_post_id ) : ?>
				<a href="<?php echo esc_url( get_permalink( $wplinux_post_id ) ); ?>" class="block px-4 py-3 hover:bg-term-bg no-underline">
					<p class="text-sm text-zinc-200"><?php echo esc_html( wplinux_get_filename( $wplinux_post_id ) ); ?></p>
					<p class="text-xs text-term-dim mt-1">
						<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $wplinux_post_id ) ); ?>"><?php echo esc_html( get_the_date( 'Y-m-d', $wplinux_post_id ) ); ?></time>
						&middot; <?php echo esc_html( wplinux_get_filesize( $wplinux_post_id ) ); ?>
					</p>
				</a>
			<?php endforeach; ?>
		</div>
	<?php elseif ( (int) $args['term']->count > 0 ) : ?>
		<p class="px-4 py-3 text-xs text-term-dim">
			<a href="<?php echo esc_url( get_category_link( $args['term']->term_id ) ); ?>" class="text-term-cyan hover:underline"><?php esc_html_e( 'cd into this directory to list its files', 'wp-linux' ); ?></a>
		</p>
	<?php else : ?>
		<p class="px-4 py-3 text-xs text-term-dim"><?php esc_html_e( 'empty directory.', 'wp-linux' ); ?></p>
	<?php endif; ?>
</section>
