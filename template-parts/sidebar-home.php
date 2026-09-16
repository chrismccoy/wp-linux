<?php
/**
 * The blog index sidebar: system summary and site intro.
 */

defined( 'ABSPATH' ) || exit;

$wplinux_host   = (string) wplinux_mod( 'host_string' );
$wplinux_short  = strtok( $wplinux_host, ':' );
$wplinux_art    = (string) wplinux_mod( 'ascii_art' );
$wplinux_os     = trim( (string) wplinux_mod( 'neofetch_os' ) );
$wplinux_kernel = trim( (string) wplinux_mod( 'neofetch_kernel' ) );
$wplinux_posts  = wplinux_get_post_total();
$wplinux_uptime = wplinux_get_uptime_days();
$wplinux_intro  = trim( (string) wplinux_mod( 'readme_text' ) );
$wplinux_focus  = trim( (string) wplinux_mod( 'readme_focus' ) );

if ( false === $wplinux_short || '' === $wplinux_short ) {
	$wplinux_short = $wplinux_host;
}

$wplinux_ctas = [];

for ( $wplinux_i = 1; $wplinux_i <= 2; $wplinux_i++ ) {
	$wplinux_label = trim( (string) wplinux_mod( 'readme_cta_' . $wplinux_i . '_label' ) );
	$wplinux_url   = trim( (string) wplinux_mod( 'readme_cta_' . $wplinux_i . '_url' ) );

	if ( '' !== $wplinux_label && '' !== $wplinux_url ) {
		$wplinux_ctas[] = [
			'label'   => $wplinux_label,
			'url'     => $wplinux_url,
			'primary' => 1 === $wplinux_i,
		];
	}
}
?>

<aside class="col-span-12 lg:col-span-4 space-y-6">
	<div class="bg-term-panel border border-term-border rounded-lg overflow-hidden">
		<div class="px-4 py-2 border-b border-term-border text-xs text-term-dim">
			<?php wplinux_panel_command( wplinux_mod( 'neofetch_command' ) ); ?>
		</div>

		<div class="p-5 flex gap-5">
			<?php if ( '' !== trim( $wplinux_art ) ) : ?>
				<pre class="text-term-green text-3xs leading-none" aria-hidden="true"><?php echo esc_html( $wplinux_art ); ?></pre>
			<?php endif; ?>

			<div class="text-xs leading-5">
				<p><span class="text-term-cyan"><?php echo esc_html( $wplinux_short ); ?></span></p>
				<p class="text-term-dim" aria-hidden="true">------------------</p>

				<?php if ( '' !== $wplinux_os ) : ?>
					<p><span class="text-term-green"><?php esc_html_e( 'OS:', 'wp-linux' ); ?></span> <?php echo esc_html( $wplinux_os ); ?></p>
				<?php endif; ?>

				<?php if ( '' !== $wplinux_kernel ) : ?>
					<p><span class="text-term-green"><?php esc_html_e( 'Kernel:', 'wp-linux' ); ?></span> <?php echo esc_html( $wplinux_kernel ); ?></p>
				<?php endif; ?>

				<p>
					<span class="text-term-green"><?php esc_html_e( 'Posts:', 'wp-linux' ); ?></span>
					<?php
					printf(
						esc_html( _n( '%s article', '%s articles', $wplinux_posts, 'wp-linux' ) ),
						esc_html( number_format_i18n( $wplinux_posts ) )
					);
					?>
				</p>

				<p>
					<span class="text-term-green"><?php esc_html_e( 'Uptime:', 'wp-linux' ); ?></span>
					<?php
					printf(
						esc_html( _n( '%s day', '%s days', $wplinux_uptime, 'wp-linux' ) ),
						esc_html( number_format_i18n( $wplinux_uptime ) )
					);
					?>
				</p>
			</div>
		</div>
	</div>

	<?php if ( '' !== $wplinux_intro || '' !== $wplinux_focus || ! empty( $wplinux_ctas ) ) : ?>
		<div class="bg-term-panel border border-term-border rounded-lg p-4">
			<div class="text-xs text-term-dim mb-2">
				<?php wplinux_panel_command( wplinux_mod( 'readme_command' ) ); ?>
			</div>

			<?php if ( '' !== $wplinux_intro ) : ?>
				<div class="text-sm leading-relaxed text-zinc-200"><?php echo wp_kses_post( wpautop( $wplinux_intro ) ); ?></div>
			<?php endif; ?>

			<?php if ( '' !== $wplinux_focus ) : ?>
				<p class="text-xs text-term-dim mt-2"><?php echo esc_html( $wplinux_focus ); ?></p>
			<?php endif; ?>

			<?php if ( ! empty( $wplinux_ctas ) ) : ?>
				<div class="mt-4 flex flex-wrap gap-2">
					<?php foreach ( $wplinux_ctas as $wplinux_cta ) : ?>
						<a
							href="<?php echo esc_url( $wplinux_cta['url'] ); ?>"
							class="tap-target text-xs px-2 py-1 <?php echo esc_attr( $wplinux_cta['primary'] ? 'bg-term-green text-term-bg font-bold hover:bg-term-greenhover' : 'border border-term-border hover:border-term-green' ); ?>"
						><?php echo esc_html( $wplinux_cta['label'] ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</aside>
