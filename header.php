<?php
/**
 * The document head
 */

defined( 'ABSPATH' ) || exit;

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="wplinux-skip-link" href="#primary"><?php esc_html_e( 'Skip to content', 'wp-linux' ); ?></a>

<header class="border-b border-term-border bg-term-panel sticky top-0 z-20">
	<div class="max-w-6xl mx-auto px-4 h-14 flex items-center justify-between gap-4">
		<div class="flex items-center gap-3 shrink-0">
			<span class="w-3 h-3 rounded-full bg-term-red" aria-hidden="true"></span>
			<span class="w-3 h-3 rounded-full bg-term-yellow" aria-hidden="true"></span>
			<span class="w-3 h-3 rounded-full bg-term-green" aria-hidden="true"></span>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="ml-3 text-sm text-zinc-300 no-underline hover:text-term-green" rel="home"><?php echo esc_html( wplinux_mod( 'host_string' ) ); ?></a>
			<?php if ( is_home() && '' !== trim( (string) wplinux_mod( 'term_size' ) ) ) : ?>
				<span class="hidden sm:inline text-term-dim text-xs ml-2"><?php echo esc_html( wplinux_mod( 'term_size' ) ); ?></span>
			<?php endif; ?>
		</div>

		<nav class="wplinux-nav flex items-center gap-1 text-xs overflow-x-auto" aria-label="<?php esc_attr_e( 'Primary', 'wp-linux' ); ?>">
			<?php
			wp_nav_menu(
				[
					'theme_location' => 'primary',
					'container'      => false,
					'items_wrap'     => '%3$s',
					'depth'          => 1,
					'fallback_cb'    => 'wplinux_nav_fallback',
				]
			);
			?>
		</nav>
	</div>
</header>
