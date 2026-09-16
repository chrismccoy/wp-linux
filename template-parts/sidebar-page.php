<?php
/**
 * The sidebar shared by static pages and the contact template.
 */

defined( 'ABSPATH' ) || exit;

$args = wp_parse_args(
	isset( $args ) ? $args : [],
	[ 'variant' => 'page' ]
);

$wplinux_is_contact = 'contact' === $args['variant'];

$wplinux_email    = trim( (string) wplinux_mod( 'contact_email' ) );
$wplinux_github   = trim( (string) wplinux_mod( 'contact_github' ) );
$wplinux_rss      = trim( (string) wplinux_mod( 'contact_rss' ) );
$wplinux_matrix   = trim( (string) wplinux_mod( 'contact_matrix' ) );
$wplinux_irc      = trim( (string) wplinux_mod( 'contact_irc' ) );
$wplinux_response = trim( (string) wplinux_mod( 'contact_response' ) );
$wplinux_history  = wplinux_get_lines( wplinux_mod( 'history_lines' ) );
$wplinux_gpg      = trim( (string) wplinux_mod( 'gpg_fingerprint' ) );
$wplinux_asc      = trim( (string) wplinux_mod( 'gpg_asc_url' ) );
$wplinux_uptime   = trim( (string) wplinux_mod( 'availability' ) );
$wplinux_cta_lbl  = trim( (string) wplinux_mod( 'page_cta_label' ) );
$wplinux_cta_url  = trim( (string) wplinux_mod( 'page_cta_url' ) );

if ( '' === $wplinux_rss ) {
	$wplinux_rss = get_bloginfo( 'rss2_url' );
}

$wplinux_pages = '';

if ( ! $wplinux_is_contact ) {
	$wplinux_pages = wp_list_pages(
		[
			'title_li' => '',
			'echo'     => false,
			'depth'    => 1,
			'number'   => 12,
		]
	);
}
?>

<aside class="col-span-12 lg:col-span-4 space-y-6">
	<div class="bg-term-panel border border-term-border rounded-lg overflow-hidden">
		<div class="px-4 py-2 border-b border-term-border text-xs text-term-dim">
			<?php wplinux_panel_command( $wplinux_is_contact ? 'cat ~/.contact' : 'cat ./CONTACT' ); ?>
		</div>

		<div class="p-4 text-xs leading-6">
			<?php if ( '' !== $wplinux_email ) : ?>
				<p>
					<span class="text-term-green"><?php esc_html_e( 'email:', 'wp-linux' ); ?></span>
					<a href="<?php echo esc_url( 'mailto:' . $wplinux_email ); ?>" class="text-zinc-300 hover:text-term-cyan"><?php echo esc_html( $wplinux_email ); ?></a>
				</p>
			<?php endif; ?>

			<?php if ( $wplinux_is_contact && '' !== $wplinux_matrix ) : ?>
				<p><span class="text-term-green"><?php esc_html_e( 'matrix:', 'wp-linux' ); ?></span> <?php echo esc_html( $wplinux_matrix ); ?></p>
			<?php endif; ?>

			<?php if ( '' !== $wplinux_github ) : ?>
				<p>
					<span class="text-term-green"><?php esc_html_e( 'code:', 'wp-linux' ); ?></span>
					<a href="<?php echo esc_url( $wplinux_github ); ?>" class="text-zinc-300 hover:text-term-cyan" rel="me noopener"><?php echo esc_html( wp_parse_url( $wplinux_github, PHP_URL_HOST ) . wp_parse_url( $wplinux_github, PHP_URL_PATH ) ); ?></a>
				</p>
			<?php endif; ?>

			<?php if ( $wplinux_is_contact && '' !== $wplinux_irc ) : ?>
				<p><span class="text-term-green"><?php esc_html_e( 'irc:', 'wp-linux' ); ?></span> <?php echo esc_html( $wplinux_irc ); ?></p>
			<?php endif; ?>

			<?php if ( ! $wplinux_is_contact ) : ?>
				<p>
					<span class="text-term-green"><?php esc_html_e( 'rss:', 'wp-linux' ); ?></span>
					<a href="<?php echo esc_url( $wplinux_rss ); ?>" class="text-zinc-300 hover:text-term-cyan"><?php esc_html_e( '/feed', 'wp-linux' ); ?></a>
				</p>
			<?php endif; ?>

			<?php if ( $wplinux_is_contact && '' !== $wplinux_response ) : ?>
				<p class="mt-3 text-term-dim"><?php echo esc_html( $wplinux_response ); ?></p>
			<?php endif; ?>

			<?php if ( ! $wplinux_is_contact && '' !== $wplinux_cta_lbl && '' !== $wplinux_cta_url ) : ?>
				<a href="<?php echo esc_url( $wplinux_cta_url ); ?>" class="tap-target mt-3 inline-flex px-3 py-1.5 bg-zinc-100 text-term-bg text-xs font-bold"><?php echo esc_html( $wplinux_cta_lbl ); ?></a>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( $wplinux_is_contact && '' !== $wplinux_gpg ) : ?>
		<div class="bg-term-bg border border-dashed border-term-border rounded-lg p-4">
			<?php wplinux_panel_command( 'gpg --fingerprint' ); ?>
			<p class="mt-2 text-2xs leading-5 break-all text-zinc-400"><?php echo esc_html( $wplinux_gpg ); ?></p>

			<?php if ( '' !== $wplinux_asc ) : ?>
				<a href="<?php echo esc_url( $wplinux_asc ); ?>" class="tap-target mt-3 inline-flex text-xs px-2 py-1 border border-term-border hover:border-term-green" download><?php esc_html_e( 'download .asc', 'wp-linux' ); ?></a>
			<?php endif; ?>
		</div>
	<?php endif; ?>

	<?php if ( $wplinux_is_contact && '' !== $wplinux_uptime ) : ?>
		<div class="bg-term-panel border border-term-border rounded-lg p-4">
			<?php wplinux_panel_command( 'uptime' ); ?>
			<p class="text-xs text-zinc-400 mt-2"><?php echo esc_html( $wplinux_uptime ); ?></p>
		</div>
	<?php endif; ?>

	<?php if ( ! $wplinux_is_contact && ! empty( $wplinux_history ) ) : ?>
		<div class="bg-term-panel border border-term-border rounded-lg p-4">
			<div class="mb-2">
				<?php wplinux_panel_command( 'history | head' ); ?>
			</div>
			<ul class="space-y-2 text-xs text-zinc-400">
				<?php foreach ( $wplinux_history as $wplinux_line ) : ?>
					<li><?php echo esc_html( $wplinux_line ); ?></li>
				<?php endforeach; ?>
			</ul>
		</div>
	<?php endif; ?>

	<?php if ( ! $wplinux_is_contact && '' !== trim( (string) $wplinux_pages ) ) : ?>
		<nav class="bg-term-bg border border-dashed border-term-border rounded-lg p-4 wplinux-pagelist" aria-label="<?php esc_attr_e( 'Pages', 'wp-linux' ); ?>">
			<?php wplinux_panel_command( 'ls ./pages' ); ?>
			<ul class="mt-2 space-y-1 text-sm">
				<?php
				echo $wplinux_pages;
				?>
			</ul>
		</nav>
	<?php endif; ?>
</aside>
