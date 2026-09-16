<?php
/**
 * The site footer
 */

defined( 'ABSPATH' ) || exit;

$wplinux_show_footer = (bool) wplinux_mod( 'footer_global' ) || is_404();
$wplinux_footer_text = trim( (string) wplinux_mod( 'footer_text' ) );
$wplinux_footer_link = trim( (string) wplinux_mod( 'footer_link_label' ) );
?>

<?php if ( $wplinux_show_footer ) : ?>
	<footer class="border-t border-term-border py-4 text-center text-2xs text-term-dim">
		<?php echo esc_html( wplinux_mod( 'host_string' ) ); ?>
		<?php if ( '' !== $wplinux_footer_text ) : ?>
			&mdash; <?php echo esc_html( $wplinux_footer_text ); ?>
		<?php endif; ?>
		<?php if ( '' !== $wplinux_footer_link ) : ?>
			&middot; <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-term-green underline"><?php echo esc_html( $wplinux_footer_link ); ?></a>
		<?php endif; ?>
	</footer>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
