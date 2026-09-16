<?php
/**
 * The single post sidebar: file statistics, contents and recent files.
 */

defined( 'ABSPATH' ) || exit;

$wplinux_id       = get_the_ID();
$wplinux_stats    = wplinux_get_post_stats( $wplinux_id );
$wplinux_headings = isset( $wplinux_stats['headings'] ) ? $wplinux_stats['headings'] : [];
$wplinux_recent   = wplinux_get_recent_post_ids( 3, $wplinux_id );
$wplinux_minutes  = wplinux_get_reading_time( $wplinux_id );
?>

<aside class="col-span-12 lg:col-span-4 space-y-6">
	<div class="bg-term-panel border border-term-border rounded-lg overflow-hidden">
		<div class="px-4 py-2 border-b border-term-border text-xs text-term-dim">
			<?php wplinux_panel_command( wplinux_mod( 'single_info_command' ) ); ?>
		</div>

		<div class="p-4 text-xs leading-6">
			<p><span class="text-term-green"><?php esc_html_e( 'File:', 'wp-linux' ); ?></span> <?php echo esc_html( wplinux_get_filename( $wplinux_id ) ); ?></p>

			<p>
				<span class="text-term-green"><?php esc_html_e( 'Words:', 'wp-linux' ); ?></span>
				<?php echo esc_html( number_format_i18n( (int) $wplinux_stats['words'] ) ); ?> &middot;
				<?php
				printf(
					esc_html( _n( '%d min read', '%d min read', $wplinux_minutes, 'wp-linux' ) ),
					(int) $wplinux_minutes
				);
				?>
			</p>

			<p>
				<span class="text-term-green"><?php esc_html_e( 'Created:', 'wp-linux' ); ?></span>
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $wplinux_id ) ); ?>"><?php echo esc_html( get_the_date( 'Y-m-d', $wplinux_id ) ); ?></time>
			</p>

			<?php wplinux_updated_on( $wplinux_id ); ?>

			<p><span class="text-term-green"><?php esc_html_e( 'Author:', 'wp-linux' ); ?></span> <?php echo esc_html( get_the_author() ); ?></p>

			<p><span class="text-term-green"><?php esc_html_e( 'Size:', 'wp-linux' ); ?></span> <?php echo esc_html( wplinux_get_filesize( $wplinux_id ) ); ?></p>
		</div>
	</div>

	<?php if ( count( $wplinux_headings ) > 1 ) : ?>
		<nav class="bg-term-panel border border-term-border rounded-lg p-4" aria-label="<?php esc_attr_e( 'Table of contents', 'wp-linux' ); ?>">
			<div class="text-xs text-term-dim mb-3">
				<?php wplinux_panel_command( wplinux_mod( 'single_toc_command' ) ); ?>
			</div>

			<ul class="space-y-2 text-sm">
				<?php foreach ( $wplinux_headings as $wplinux_heading ) : ?>
					<li>
						<a href="#<?php echo esc_attr( $wplinux_heading['id'] ); ?>" class="text-term-cyan hover:underline"><?php echo esc_html( $wplinux_heading['text'] ); ?></a>
					</li>
				<?php endforeach; ?>
			</ul>
		</nav>
	<?php endif; ?>

	<?php if ( ! empty( $wplinux_recent ) ) : ?>
		<div class="bg-term-bg border border-dashed border-term-border rounded-lg p-4">
			<?php wplinux_panel_command( wplinux_mod( 'single_related_command' ) ); ?>

			<div class="mt-3 space-y-2">
				<?php foreach ( $wplinux_recent as $wplinux_recent_id ) : ?>
					<a href="<?php echo esc_url( get_permalink( $wplinux_recent_id ) ); ?>" class="block text-sm text-zinc-300 hover:text-term-cyan"><?php echo esc_html( wplinux_get_filename( $wplinux_recent_id ) ); ?></a>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endif; ?>
</aside>
