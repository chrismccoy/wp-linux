<?php
/**
 * The full single post layout.
 */

defined( 'ABSPATH' ) || exit;

$wplinux_category = wplinux_get_primary_category();
$wplinux_man      = trim( (string) wplinux_mod( 'single_man_command' ) );
$wplinux_back     = trim( (string) wplinux_mod( 'single_back_label' ) );

if ( '' !== $wplinux_man && $wplinux_category instanceof WP_Term ) {
	$wplinux_man .= ' ' . $wplinux_category->slug;
}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'col-span-12 lg:col-span-8' ); ?>>
	<div class="bg-term-panel border border-term-border rounded-lg overflow-hidden">
		<div class="px-4 py-2 border-b border-term-border bg-term-bg">
			<?php wplinux_panel_command( 'cat ' . wplinux_get_post_path() ); ?>
		</div>

		<div class="px-6 py-6">
			<?php wplinux_posted_on(); ?>

			<h1 class="text-xl text-zinc-100 leading-tight"><?php the_title(); ?></h1>

			<?php wplinux_entry_byline(); ?>

			<hr class="border-term-border my-6" />

			<div class="entry-content text-sm leading-7 text-zinc-300">
				<?php
				the_content();

				wp_link_pages(
					[
						'before'   => '<nav class="wplinux-pagination mt-6 flex flex-wrap gap-2" aria-label="' . esc_attr__( 'Post pages', 'wp-linux' ) . '">',
						'after'    => '</nav>',
						'link_before' => '<span class="page-numbers">',
						'link_after'  => '</span>',
					]
				);
				?>
			</div>

			<?php wplinux_entry_terms(); ?>
		</div>

		<div class="px-6 py-4 bg-term-bg border-t border-term-border flex justify-between gap-4 text-xs">
			<?php if ( '' !== $wplinux_back ) : ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="tap-target text-term-dim hover:text-zinc-100"><?php echo esc_html( $wplinux_back ); ?></a>
			<?php else : ?>
				<span></span>
			<?php endif; ?>

			<?php if ( '' !== $wplinux_man ) : ?>
				<span class="text-term-dim"><?php echo esc_html( wplinux_mod( 'host_string' ) ); ?>$ <?php echo esc_html( $wplinux_man ); ?></span>
			<?php endif; ?>
		</div>
	</div>

	<?php get_template_part( 'template-parts/post-nav' ); ?>
</article>
