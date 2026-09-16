<?php
/**
 * Search results, rendered as recursive grep output.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wplinux_query = get_search_query();
$wplinux_found = (int) $GLOBALS['wp_query']->found_posts;
$wplinux_empty = wplinux_is_empty_search();

ob_start();

if ( have_posts() ) {
	echo '<div class="divide-y divide-term-border">';

	while ( have_posts() ) {
		the_post();

		get_template_part( 'template-parts/content', 'search' );
	}

	echo '</div>';

	echo '<div class="px-4 py-3 bg-term-bg border-t border-term-border">';
	get_template_part( 'template-parts/pagination', null, [ 'compact' => true ] );
	echo '</div>';
} else {
	echo '<div class="px-4 py-4 bg-term-bg">';
	get_template_part( 'template-parts/content', 'none' );
	echo '</div>';
}

wp_reset_postdata();

$wplinux_results = ob_get_clean();
$wplinux_seconds = timer_stop( 0, 3 );
?>

<main id="primary" class="max-w-6xl mx-auto px-4 py-8">
	<div class="mb-6">
		<h1 class="text-lg text-zinc-100">
			<span class="text-term-green" aria-hidden="true">$</span>
			<?php
			if ( $wplinux_empty ) {
				esc_html_e( 'grep -Rin ./posts', 'wp-linux' );
			} else {
				printf(
					esc_html__( 'grep -Rin "%s" ./posts', 'wp-linux' ),
					esc_html( $wplinux_query )
				);
			}
			?>
		</h1>
		<p class="text-xs text-term-dim mt-1"><?php esc_html_e( 'Full-text search across published posts and pages.', 'wp-linux' ); ?></p>
	</div>

	<div class="bg-term-panel border border-term-border rounded-lg overflow-hidden">
		<div class="p-4 border-b border-term-border bg-term-bg">
			<?php get_search_form(); ?>

			<p class="text-xs text-term-dim mt-2">
				<?php if ( $wplinux_empty ) : ?>
					<?php esc_html_e( 'usage: grep -Rin PATTERN ./posts', 'wp-linux' ); ?>
				<?php else : ?>
					<?php esc_html_e( 'query:', 'wp-linux' ); ?>
					<span class="text-term-yellow">"<?php echo esc_html( $wplinux_query ); ?>"</span>
					&mdash;
					<?php
					printf(
						esc_html( _n( '%1$s result found in %2$ss', '%1$s results found in %2$ss', $wplinux_found, 'wp-linux' ) ),
						esc_html( number_format_i18n( $wplinux_found ) ),
						esc_html( $wplinux_seconds )
					);
					?>
				<?php endif; ?>
			</p>
		</div>

		<?php
		echo $wplinux_results;
		?>
	</div>
</main>

<?php
get_footer();
