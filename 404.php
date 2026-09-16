<?php
/**
 * The 404 template
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wplinux_path = isset( $_SERVER['REQUEST_URI'] )
	? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) )
	: '/';

$wplinux_art = (string) wplinux_mod( 'nf_ascii' );

$wplinux_links = [];

for ( $wplinux_i = 1; $wplinux_i <= 4; $wplinux_i++ ) {
	$wplinux_label = trim( (string) wplinux_mod( 'nf_' . $wplinux_i . '_label' ) );
	$wplinux_url   = trim( (string) wplinux_mod( 'nf_' . $wplinux_i . '_url' ) );

	if ( '' === $wplinux_label ) {
		continue;
	}

	if ( '' === $wplinux_url ) {
		if ( 1 === $wplinux_i ) {
			$wplinux_url = home_url( '/' );
		} elseif ( 3 === $wplinux_i ) {
			$wplinux_url = wplinux_search_url();
		}
	}

	if ( '' === $wplinux_url ) {
		continue;
	}

	$wplinux_links[] = [
		'label'   => $wplinux_label,
		'url'     => $wplinux_url,
		'primary' => 1 === $wplinux_i,
	];
}

$wplinux_recent = wplinux_get_recent_post_ids( 5, 0 );
?>

<main id="primary" class="max-w-6xl mx-auto px-4 py-8">
	<div class="bg-term-panel border border-term-border rounded-lg overflow-hidden max-w-3xl mx-auto">
		<div class="px-4 py-2 border-b border-term-border bg-term-bg">
			<?php wplinux_panel_command( wplinux_mod( 'nf_command' ) . ' ' . $wplinux_path ); ?>
		</div>

		<div class="p-8">
			<div class="flex gap-6">
				<?php if ( '' !== trim( $wplinux_art ) ) : ?>
					<pre class="hidden sm:block text-term-red text-xs leading-none" aria-hidden="true"><?php echo esc_html( $wplinux_art ); ?></pre>
				<?php endif; ?>

				<div class="flex-1">
					<p class="text-sm text-term-red">
						<?php
						printf(
							esc_html__( 'bash: cd: %s: No such file or directory', 'wp-linux' ),
							esc_html( $wplinux_path )
						);
						?>
					</p>

					<h1 class="text-2xl text-zinc-100 mt-3 font-bold"><?php echo esc_html( wplinux_mod( 'nf_title' ) ); ?></h1>

					<p class="text-sm text-zinc-400 mt-2 leading-relaxed"><?php echo esc_html( wplinux_mod( 'nf_text' ) ); ?></p>

					<?php if ( ! empty( $wplinux_recent ) ) : ?>
						<div class="mt-6 bg-term-bg border border-term-border rounded p-4 text-xs leading-5">
							<p class="text-term-dim">$ ls -la ~/blog</p>
							<?php foreach ( $wplinux_recent as $wplinux_recent_id ) : ?>
								<p class="text-zinc-300">
									<span class="text-term-dim"><?php echo esc_html( wplinux_get_perms( $wplinux_recent_id ) ); ?></span>
									<a href="<?php echo esc_url( get_permalink( $wplinux_recent_id ) ); ?>" class="text-term-cyan hover:underline"><?php echo esc_html( wplinux_get_filename( $wplinux_recent_id ) ); ?></a>
								</p>
							<?php endforeach; ?>
							<p class="text-term-red mt-2">
								<?php
								printf(
									esc_html__( "ls: cannot access '%s': No such file", 'wp-linux' ),
									esc_html( $wplinux_path )
								);
								?>
							</p>
						</div>
					<?php endif; ?>

					<div class="mt-6">
						<?php get_search_form(); ?>
					</div>

					<?php if ( ! empty( $wplinux_links ) ) : ?>
						<div class="mt-6 flex flex-wrap gap-2 text-xs">
							<?php foreach ( $wplinux_links as $wplinux_link ) : ?>
								<a
									href="<?php echo esc_url( $wplinux_link['url'] ); ?>"
									class="tap-target px-3 py-2 <?php echo esc_attr( $wplinux_link['primary'] ? 'bg-term-green text-term-bg font-bold hover:bg-term-greenhover' : 'border border-term-border hover:border-term-green hover:text-term-green' ); ?>"
								><?php echo esc_html( $wplinux_link['label'] ); ?></a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		</div>

		<div class="px-4 py-3 bg-term-bg border-t border-term-border flex justify-between text-xs text-term-dim">
			<span><?php echo esc_html( wplinux_mod( 'nf_exit_code' ) ); ?></span>
			<span><?php echo esc_html( wplinux_mod( 'host_string' ) ); ?>$ _</span>
		</div>
	</div>
</main>

<?php
get_footer();
