<?php
/**
 * One tag section in the tags index.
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

if ( empty( $args['posts'] ) && 0 === (int) $args['term']->count ) {
	return;
}
?>

<section
	id="<?php echo esc_attr( $args['term']->slug ); ?>"
	class="scroll-mt-20"
	data-wplinux-tag-section
	data-slug="<?php echo esc_attr( $args['term']->slug ); ?>"
	data-name="<?php echo esc_attr( $args['term']->name ); ?>"
>
	<h2 class="text-xs tracking-widest text-term-green mb-3 border-b border-term-border pb-2">
		<?php
		printf(
			esc_html( _n( '#%1$s — %2$s post', '#%1$s — %2$s posts', (int) $args['term']->count, 'wp-linux' ) ),
			esc_html( $args['term']->slug ),
			esc_html( number_format_i18n( (int) $args['term']->count ) )
		);
		?>
	</h2>

	<div class="space-y-2">
		<?php if ( empty( $args['posts'] ) ) : ?>
			<a href="<?php echo esc_url( get_tag_link( $args['term']->term_id ) ); ?>" class="block px-3 py-2 text-sm text-term-cyan hover:underline">
				<?php esc_html_e( 'cd into this tag to list its files', 'wp-linux' ); ?>
			</a>
		<?php endif; ?>

		<?php foreach ( $args['posts'] as $wplinux_post_id ) : ?>
			<a href="<?php echo esc_url( get_permalink( $wplinux_post_id ) ); ?>" class="flex justify-between gap-4 px-3 py-2 hover:bg-term-bg border border-transparent hover:border-term-border no-underline">
				<span class="text-sm text-term-cyan"><?php echo esc_html( wplinux_get_filename( $wplinux_post_id ) ); ?></span>
				<time class="text-xs text-term-dim" datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $wplinux_post_id ) ); ?>"><?php echo esc_html( get_the_date( 'Y-m-d', $wplinux_post_id ) ); ?></time>
			</a>
		<?php endforeach; ?>
	</div>
</section>
