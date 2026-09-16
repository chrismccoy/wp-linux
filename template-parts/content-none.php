<?php
/**
 * The empty-result block.
 */

defined( 'ABSPATH' ) || exit;

$wplinux_term  = is_search() ? get_search_query() : '';
$wplinux_empty = wplinux_is_empty_search();
?>

<p class="text-xs text-term-dim mb-2">
	<?php
	if ( $wplinux_empty ) {
		esc_html_e( '$ grep -Rin', 'wp-linux' );
	} elseif ( '' !== $wplinux_term ) {
		printf(
			esc_html__( '$ grep -Rin "%s"', 'wp-linux' ),
			esc_html( $wplinux_term )
		);
	} else {
		esc_html_e( '$ ls ./posts', 'wp-linux' );
	}
	?>
</p>

<div class="border border-dashed border-term-border rounded p-4 text-center">
	<?php if ( $wplinux_empty ) : ?>
		<p class="text-xs text-term-dim"><?php esc_html_e( 'no pattern given — type one below to search posts and pages.', 'wp-linux' ); ?></p>
	<?php elseif ( '' !== $wplinux_term ) : ?>
		<p class="text-xs text-term-dim">
			<?php
			printf(
				esc_html__( 'no matches for %s — try another keyword.', 'wp-linux' ),
				'<span class="text-zinc-100">"' . esc_html( $wplinux_term ) . '"</span>'
			);
			?>
		</p>
	<?php else : ?>
		<p class="text-xs text-term-dim"><?php esc_html_e( 'no files in this directory yet.', 'wp-linux' ); ?></p>
	<?php endif; ?>

	<div class="mt-4 max-w-md mx-auto text-left">
		<?php get_search_form(); ?>
	</div>
</div>
