<?php
/**
 * Template Name: Tags Index
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wplinux_tags = get_tags(
	[
		'orderby'    => 'count',
		'order'      => 'DESC',
		'hide_empty' => false,
		'number'     => 40,
	]
);

$wplinux_term_ids = [];

foreach ( $wplinux_tags as $wplinux_tag ) {
	if ( (int) $wplinux_tag->count > 0 ) {
		$wplinux_term_ids[] = (int) $wplinux_tag->term_id;
	}
}

$wplinux_grouped = [];

if ( ! empty( $wplinux_term_ids ) ) {
	$wplinux_recent = get_posts(
		[
			'posts_per_page'      => min( 400, count( $wplinux_term_ids ) * 10 ),
			'tag__in'             => $wplinux_term_ids,
			'post_status'         => 'publish',
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
			'fields'              => 'ids',
		]
	);

	_prime_post_caches( $wplinux_recent, true, true );

	foreach ( $wplinux_recent as $wplinux_recent_id ) {
		$wplinux_assigned = get_the_tags( $wplinux_recent_id );

		if ( ! is_array( $wplinux_assigned ) ) {
			continue;
		}

		foreach ( $wplinux_assigned as $wplinux_assigned_tag ) {
			$wplinux_key = (int) $wplinux_assigned_tag->term_id;

			if ( ! in_array( $wplinux_key, $wplinux_term_ids, true ) ) {
				continue;
			}

			if ( ! isset( $wplinux_grouped[ $wplinux_key ] ) ) {
				$wplinux_grouped[ $wplinux_key ] = [];
			}

			if ( count( $wplinux_grouped[ $wplinux_key ] ) < 10 ) {
				$wplinux_grouped[ $wplinux_key ][] = (int) $wplinux_recent_id;
			}
		}
	}
}
?>

<main id="primary" class="max-w-6xl mx-auto px-4 py-8">
	<div class="mb-6">
		<h1 class="text-lg text-zinc-100">
			<span class="text-term-green" aria-hidden="true">$</span> <?php esc_html_e( 'ls --tags', 'wp-linux' ); ?>
		</h1>
		<p class="text-xs text-term-dim mt-1">
			<?php
			printf(
				esc_html( _n( 'showing %s tag · select one to jump to its files', 'showing %s tags · select one to jump to its files', count( $wplinux_tags ), 'wp-linux' ) ),
				esc_html( number_format_i18n( count( $wplinux_tags ) ) )
			);
			?>
		</p>
	</div>

	<div class="bg-term-panel border border-term-border rounded-lg overflow-hidden">
		<div class="px-4 py-2 border-b border-term-border bg-term-bg">
			<?php wplinux_panel_command( 'for t in $(ls tags/); do echo "#$t"; done' ); ?>
		</div>

		<div class="p-6">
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

			<?php if ( ! empty( $wplinux_tags ) ) : ?>
				<div class="mb-4" data-wplinux-tag-filter-row hidden>
					<label class="flex items-center gap-2" for="wplinux-tag-filter">
						<span class="text-xs text-term-dim shrink-0" aria-hidden="true">$ grep -i</span>
						<span class="screen-reader-text"><?php esc_html_e( 'Filter tags', 'wp-linux' ); ?></span>
						<input
							type="search"
							id="wplinux-tag-filter"
							data-wplinux-tag-filter
							autocomplete="off"
							placeholder="<?php esc_attr_e( 'filter tags…', 'wp-linux' ); ?>"
							class="flex-1 bg-term-bg border border-term-border rounded px-3 py-2 text-sm placeholder:text-term-dim"
						/>
					</label>
				</div>

				<nav class="flex flex-wrap gap-2 mb-8" aria-label="<?php esc_attr_e( 'Tag list', 'wp-linux' ); ?>">
					<a
						href="<?php echo esc_url( get_permalink() ); ?>"
						class="wplinux-tag-chip is-active"
						data-wplinux-tag-chip
						data-slug=""
						data-name="<?php esc_attr_e( 'all', 'wp-linux' ); ?>"
						data-wplinux-tag-reset
					>
						<?php
						printf(
							esc_html__( '#all (%s)', 'wp-linux' ),
							esc_html( number_format_i18n( count( $wplinux_tags ) ) )
						);
						?>
					</a>

					<?php
					foreach ( $wplinux_tags as $wplinux_tag ) :
						$wplinux_empty = 0 === (int) $wplinux_tag->count;

						$wplinux_class = $wplinux_empty ? 'is-empty' : '';
						?>
						<a
							href="<?php echo $wplinux_empty ? esc_url( get_tag_link( $wplinux_tag->term_id ) ) : esc_url( '#' . $wplinux_tag->slug ); ?>"
							class="wplinux-tag-chip <?php echo esc_attr( $wplinux_class ); ?>"
							<?php if ( ! $wplinux_empty ) : ?>
								data-wplinux-tag-chip
								data-slug="<?php echo esc_attr( $wplinux_tag->slug ); ?>"
								data-name="<?php echo esc_attr( $wplinux_tag->name ); ?>"
							<?php endif; ?>
						>
							<?php
							printf(
								esc_html__( '#%1$s (%2$s)', 'wp-linux' ),
								esc_html( $wplinux_tag->slug ),
								esc_html( number_format_i18n( (int) $wplinux_tag->count ) )
							);
							?>
						</a>
					<?php endforeach; ?>
				</nav>

				<p class="text-xs text-term-dim mb-6" data-wplinux-tag-status role="status" aria-live="polite" hidden></p>

				<p class="text-xs text-term-dim mb-6" data-wplinux-tag-empty hidden>
					<?php esc_html_e( 'no tags match that filter.', 'wp-linux' ); ?>
				</p>

				<div class="space-y-8">
					<?php
					foreach ( $wplinux_tags as $wplinux_tag ) :
						$wplinux_key = (int) $wplinux_tag->term_id;

						if ( 0 === (int) $wplinux_tag->count ) {
							continue;
						}

						get_template_part(
							'template-parts/content',
							'term-section',
							[
								'term'  => $wplinux_tag,
								'posts' => isset( $wplinux_grouped[ $wplinux_key ] ) ? $wplinux_grouped[ $wplinux_key ] : [],
							]
						);
					endforeach;
					?>
				</div>
			<?php else : ?>
				<p class="text-xs text-term-dim"><?php esc_html_e( 'no tags defined yet.', 'wp-linux' ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</main>

<?php
get_footer();
