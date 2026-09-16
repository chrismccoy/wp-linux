<?php
/**
 * The blog index
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wplinux_footer_label = trim( (string) wplinux_mod( 'index_footer_label' ) );
$wplinux_footer_url   = trim( (string) wplinux_mod( 'index_footer_url' ) );
?>

<main id="primary" class="max-w-6xl mx-auto px-4 py-8 grid grid-cols-12 gap-6">
	<h1 class="screen-reader-text"><?php bloginfo( 'name' ); ?></h1>

	<?php get_template_part( 'template-parts/sidebar', 'home' ); ?>

	<section class="col-span-12 lg:col-span-8">
		<div class="bg-term-panel border border-term-border rounded-lg overflow-hidden">
			<div class="px-4 py-3 border-b border-term-border bg-term-bg/50">
				<?php wplinux_panel_command( wplinux_mod( 'index_command' ) ); ?>
			</div>

			<div class="hidden sm:grid grid-cols-12 gap-2 px-4 py-2 text-2xs tracking-widest text-term-dim border-b border-term-border bg-term-bg" aria-hidden="true">
				<span class="col-span-2"><?php echo esc_html_x( 'PERMS', 'listing column header', 'wp-linux' ); ?></span>
				<span class="col-span-2"><?php echo esc_html_x( 'DATE', 'listing column header', 'wp-linux' ); ?></span>
				<span class="col-span-6"><?php echo esc_html_x( 'NAME', 'listing column header', 'wp-linux' ); ?></span>
				<span class="col-span-2 text-right"><?php echo esc_html_x( 'SIZE', 'listing column header', 'wp-linux' ); ?></span>
			</div>

			<?php if ( have_posts() ) : ?>
				<div class="divide-y divide-term-border">
					<?php
					while ( have_posts() ) :
						the_post();

						get_template_part( 'template-parts/content', get_post_type() );
					endwhile;
					?>
				</div>
			<?php else : ?>
				<div class="p-6">
					<?php get_template_part( 'template-parts/content', 'none' ); ?>
				</div>
			<?php endif; ?>

			<div class="px-4 py-3 bg-term-bg border-t border-term-border flex justify-between gap-4 text-xs">
				<span class="text-term-dim"><?php echo esc_html( wplinux_mod( 'host_string' ) ); ?>$ <span class="text-zinc-100" aria-hidden="true">&#9608;</span></span>
				<?php if ( '' !== $wplinux_footer_label && '' !== $wplinux_footer_url ) : ?>
					<a href="<?php echo esc_url( $wplinux_footer_url ); ?>" class="tap-target text-term-green hover:underline"><?php echo esc_html( $wplinux_footer_label ); ?></a>
				<?php endif; ?>
			</div>
		</div>

		<?php get_template_part( 'template-parts/pagination' ); ?>
	</section>
</main>

<?php
get_footer();
