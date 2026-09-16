<?php
/**
 * Template Name: Categories Index
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wplinux_categories = get_categories(
	[
		'orderby'    => 'count',
		'order'      => 'DESC',
		'hide_empty' => true,
		'number'     => 24,
	]
);

$wplinux_total    = wplinux_get_post_total();
$wplinux_term_ids = array_map( 'intval', wp_list_pluck( $wplinux_categories, 'term_id' ) );
$wplinux_grouped  = [];

if ( ! empty( $wplinux_term_ids ) ) {
	$wplinux_recent = get_posts(
		[
			'posts_per_page'      => min( 400, count( $wplinux_term_ids ) * 6 ),
			'category__in'          => $wplinux_term_ids,
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'fields'              => 'ids',
		]
	);

	_prime_post_caches( $wplinux_recent, true, true );

	foreach ( $wplinux_recent as $wplinux_recent_id ) {
		foreach ( get_the_category( $wplinux_recent_id ) as $wplinux_assigned ) {
			$wplinux_key = (int) $wplinux_assigned->term_id;

			if ( ! in_array( $wplinux_key, $wplinux_term_ids, true ) ) {
				continue;
			}

			if ( ! isset( $wplinux_grouped[ $wplinux_key ] ) ) {
				$wplinux_grouped[ $wplinux_key ] = [];
			}

			if ( count( $wplinux_grouped[ $wplinux_key ] ) < 6 ) {
				$wplinux_grouped[ $wplinux_key ][] = (int) $wplinux_recent_id;
			}
		}
	}
}
?>

<main id="primary" class="max-w-6xl mx-auto px-4 py-8">
	<div class="mb-6">
		<h1 class="text-lg text-zinc-100">
			<span class="text-term-green" aria-hidden="true">$</span> <?php esc_html_e( 'ls -R ./categories', 'wp-linux' ); ?>
		</h1>
		<p class="text-xs text-term-dim mt-1">
			<?php
			printf(
				/* translators: 1: number of categories, 2: number of posts. */
				esc_html__( 'showing %1$s categories · %2$s posts', 'wp-linux' ),
				esc_html( number_format_i18n( count( $wplinux_categories ) ) ),
				esc_html( number_format_i18n( $wplinux_total ) )
			);
			?>
		</p>
	</div>

	<?php
	while ( have_posts() ) :
		the_post();

		if ( '' !== trim( get_the_content() ) ) :
			?>
			<div class="entry-content text-sm leading-7 text-zinc-300 mb-6">
				<?php the_content(); ?>
			</div>
			<?php
		endif;
	endwhile;
	?>

	<?php if ( ! empty( $wplinux_categories ) ) : ?>
		<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
			<?php
			foreach ( $wplinux_categories as $wplinux_category ) :
				$wplinux_key = (int) $wplinux_category->term_id;

				get_template_part(
					'template-parts/content',
					'term-panel',
					[
						'term'  => $wplinux_category,
						'posts' => isset( $wplinux_grouped[ $wplinux_key ] ) ? $wplinux_grouped[ $wplinux_key ] : [],
					]
				);
			endforeach;
			?>
		</div>
	<?php else : ?>
		<div class="bg-term-panel border border-term-border rounded-lg p-6">
			<p class="text-xs text-term-dim"><?php esc_html_e( 'no categories with published posts yet.', 'wp-linux' ); ?></p>
		</div>
	<?php endif; ?>
</main>

<?php
get_footer();
