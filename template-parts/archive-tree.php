<?php
/**
 * The archive tree body, shared by archive.php, category.php and tag.php.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	isset( $args ) ? $args : [],
	[ 'path' => './archive' ]
);

$wplinux_query  = $GLOBALS['wp_query'];
$wplinux_ids    = wp_list_pluck( $wplinux_query->posts, 'ID' );
$wplinux_groups = wplinux_group_posts_by_month( $wplinux_ids );
$wplinux_total  = (int) $wplinux_query->found_posts;
$wplinux_owner  = strtok( (string) wplinux_mod( 'host_string' ), '@' );

if ( '' === $wplinux_owner || false === $wplinux_owner ) {
	$wplinux_owner = 'root';
}

global $post;
?>

<div class="mb-6">
	<h1 class="text-lg text-zinc-100">
		<span class="text-term-green" aria-hidden="true">$</span>
		<?php
		printf(
			esc_html__( 'tree --time %s', 'wp-linux' ),
			esc_html( $args['path'] )
		);
		?>
	</h1>
	<p class="text-xs text-term-dim mt-1">
		<?php
		printf(
			esc_html( _n( '%1$s — %2$s file.', '%1$s — %2$s files.', $wplinux_total, 'wp-linux' ) ),
			esc_html( wp_strip_all_tags( get_the_archive_title() ) ),
			esc_html( number_format_i18n( $wplinux_total ) )
		);
		?>
	</p>
</div>

<div class="bg-term-panel border border-term-border rounded-lg overflow-hidden">
	<div class="px-4 py-2 border-b border-term-border bg-term-bg">
		<p class="text-xs text-term-dim">
			<?php
			printf(
				esc_html__( 'drwxr-xr-x 2 %1$s %1$s 4096 %2$s', 'wp-linux' ),
				esc_html( $wplinux_owner ),
				esc_html( $args['path'] )
			);
			?>
		</p>
	</div>

	<?php if ( ! empty( $wplinux_groups ) ) : ?>
		<div class="p-6 space-y-8">
			<?php foreach ( $wplinux_groups as $wplinux_group ) : ?>
				<section>
					<h2 class="text-sm font-bold text-term-yellow mb-3">
						<?php
						printf(
							esc_html( _n( '%1$s — %2$s post', '%1$s — %2$s posts', count( $wplinux_group['ids'] ), 'wp-linux' ) ),
							esc_html( $wplinux_group['label'] ),
							esc_html( number_format_i18n( count( $wplinux_group['ids'] ) ) )
						);
						?>
					</h2>

					<div class="border-l-2 border-term-border ml-2 pl-6 space-y-3">
						<?php
						foreach ( $wplinux_group['ids'] as $wplinux_post_id ) :
							$post = get_post( $wplinux_post_id );
							setup_postdata( $post );

							get_template_part( 'template-parts/content', 'archive' );
						endforeach;

						wp_reset_postdata();
						?>
					</div>
				</section>
			<?php endforeach; ?>
		</div>
	<?php else : ?>
		<div class="p-6">
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		</div>
	<?php endif; ?>

	<div class="px-4 py-3 bg-term-bg border-t border-term-border text-xs text-term-dim">
		<?php
		printf(
			esc_html__( '%1$s directories, %2$s files', 'wp-linux' ),
			esc_html( number_format_i18n( count( $wplinux_groups ) ) ),
			esc_html( number_format_i18n( $wplinux_total ) )
		);
		?>
	</div>
</div>

<?php get_template_part( 'template-parts/pagination' ); ?>
