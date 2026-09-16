<?php
/**
 * One search result, rendered as a grep hit.
 */

defined( 'ABSPATH' ) || exit;

$wplinux_term    = get_search_query();
$wplinux_line    = wplinux_get_match_line( get_the_ID(), $wplinux_term );
$wplinux_snippet = wplinux_get_highlighted_excerpt( get_the_ID(), $wplinux_term );
$wplinux_path    = 'page' === get_post_type() ? './pages/' . get_post_field( 'post_name' ) . '.md' : wplinux_get_post_path();
?>

<article <?php post_class( 'block' ); ?>>
	<a href="<?php the_permalink(); ?>" class="block px-4 py-4 hover:bg-term-bg no-underline">
		<h2 class="text-sm text-term-cyan font-normal">
			<?php echo esc_html( wplinux_get_filename() ); ?>
			<span class="text-term-dim">:<?php echo esc_html( number_format_i18n( $wplinux_line ) ); ?></span>
		</h2>

		<p class="text-xs text-zinc-400 mt-1 leading-relaxed">
			<?php
			echo wp_kses(
				$wplinux_snippet,
				[
					'mark' => [ 'class' => [] ],
				]
			);
			?>
		</p>

		<p class="text-2xs text-term-dim mt-2"><?php echo esc_html( $wplinux_path ); ?></p>
	</a>
</article>
