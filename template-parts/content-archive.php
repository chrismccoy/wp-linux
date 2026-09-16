<?php
/**
 * One post line inside the archive tree.
 */

defined( 'ABSPATH' ) || exit;

$wplinux_tags  = get_the_tags();
$wplinux_first = is_array( $wplinux_tags ) && ! empty( $wplinux_tags ) ? '#' . $wplinux_tags[0]->slug : '';
?>

<article <?php post_class( 'flex flex-col sm:flex-row sm:items-center gap-2' ); ?>>
	<time class="text-xs text-term-dim" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?></time>

	<h3 class="text-sm font-normal">
		<a href="<?php the_permalink(); ?>" class="text-term-cyan hover:underline"><?php echo esc_html( wplinux_get_filename() ); ?></a>
	</h3>

	<span class="text-xs text-term-dim">
		&mdash; <?php echo esc_html( wplinux_get_filesize() ); ?>
		<?php if ( '' !== $wplinux_first ) : ?>
			&mdash; <?php echo esc_html( $wplinux_first ); ?>
		<?php endif; ?>
	</span>
</article>
