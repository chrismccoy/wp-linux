<?php
/**
 * The static page layout, rendered as a man page.
 */

defined( 'ABSPATH' ) || exit;

$wplinux_chip_one  = trim( (string) wplinux_mod( 'page_chip_1' ) );
$wplinux_chip_two  = trim( (string) wplinux_mod( 'page_chip_2' ) );
$wplinux_cta_label = trim( (string) wplinux_mod( 'page_cta_label' ) );
$wplinux_cta_url   = trim( (string) wplinux_mod( 'page_cta_url' ) );
$wplinux_subtitle  = trim( (string) wplinux_mod( 'page_subtitle' ) );
$wplinux_has_chips = '' !== $wplinux_chip_one || '' !== $wplinux_chip_two || ( '' !== $wplinux_cta_label && '' !== $wplinux_cta_url );
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'col-span-12 lg:col-span-8' ); ?>>
	<div class="bg-term-panel border border-term-border rounded-lg overflow-hidden">
		<div class="px-4 py-2 border-b border-term-border bg-term-bg flex justify-between gap-4">
			<?php wplinux_panel_command( wplinux_mod( 'page_command' ) ); ?>
			<p class="text-xs text-term-dim">
				<?php
				printf(
					esc_html__( 'PAGE(1) — %s', 'wp-linux' ),
					esc_html( get_the_modified_date( 'Y-m-d' ) )
				);
				?>
			</p>
		</div>

		<div class="px-6 py-6">
			<h1 class="text-xl text-zinc-100 font-bold"><?php echo esc_html( wplinux_get_manpage_title() ); ?></h1>

			<?php if ( '' !== $wplinux_subtitle ) : ?>
				<p class="text-xs text-term-dim mt-1"><?php echo esc_html( $wplinux_subtitle ); ?> &mdash; <?php echo esc_html( wplinux_mod( 'host_string' ) ); ?></p>
			<?php endif; ?>

			<hr class="border-term-border my-6" />

			<div class="entry-content text-sm leading-7 text-zinc-300">
				<?php
				the_content();

				wp_link_pages(
					[
						'before'      => '<nav class="wplinux-pagination mt-6 flex flex-wrap gap-2" aria-label="' . esc_attr__( 'Page sections', 'wp-linux' ) . '">',
						'after'       => '</nav>',
						'link_before' => '<span class="page-numbers">',
						'link_after'  => '</span>',
					]
				);
				?>
			</div>

			<?php if ( $wplinux_has_chips ) : ?>
				<div class="mt-8 border-t border-term-border pt-6 flex flex-wrap gap-2 text-xs">
					<?php if ( '' !== $wplinux_chip_one ) : ?>
						<span class="px-2 py-1 border border-term-border text-term-dim"><?php echo esc_html( $wplinux_chip_one ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $wplinux_chip_two ) : ?>
						<span class="px-2 py-1 border border-term-border text-term-dim"><?php echo esc_html( $wplinux_chip_two ); ?></span>
					<?php endif; ?>
					<?php if ( '' !== $wplinux_cta_label && '' !== $wplinux_cta_url ) : ?>
						<a href="<?php echo esc_url( $wplinux_cta_url ); ?>" class="tap-target px-2 py-1 bg-term-green text-term-bg font-bold hover:bg-term-greenhover"><?php echo esc_html( $wplinux_cta_label ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="px-6 py-4 bg-term-bg border-t border-term-border flex justify-between gap-4 text-xs">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="tap-target text-term-dim hover:text-zinc-100"><?php echo esc_html( wplinux_mod( 'single_back_label' ) ); ?></a>
			<span class="text-term-dim"><?php echo esc_html( wplinux_mod( 'host_string' ) ); ?>$ man page</span>
		</div>
	</div>
</article>
