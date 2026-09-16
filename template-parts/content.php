<?php
/**
 * One row of the blog index, rendered as a long-listing entry.
 */

defined( 'ABSPATH' ) || exit;

$wplinux_sticky  = is_sticky();
$wplinux_excerpt = trim( wp_strip_all_tags( get_the_excerpt() ) );
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<a href="<?php the_permalink(); ?>" class="grid grid-cols-12 gap-2 px-4 py-4 hover:bg-term-bg transition no-underline">
		<span class="col-span-2 text-xs text-term-dim"><?php echo esc_html( wplinux_get_perms() ); ?></span>

		<time class="col-span-10 sm:col-span-2 text-xs text-term-yellow" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?></time>

		<span class="col-span-12 sm:col-span-6">
			<h2 class="text-sm text-term-cyan font-normal<?php echo esc_attr( $wplinux_sticky ? ' underline decoration-term-green underline-offset-4' : '' ); ?>"><?php echo esc_html( wplinux_get_filename() ); ?></h2>

			<?php if ( '' !== $wplinux_excerpt ) : ?>
				<span class="block text-xs text-zinc-400 mt-1 leading-relaxed"><?php echo esc_html( $wplinux_excerpt ); ?></span>
			<?php endif; ?>

			<?php wplinux_listing_tags(); ?>
		</span>

		<span class="hidden sm:block col-span-2 text-xs text-term-dim text-right"><?php echo esc_html( wplinux_get_filesize() ); ?></span>
	</a>
</article>
