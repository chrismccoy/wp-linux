<?php
/**
 * The search form.
 */

defined( 'ABSPATH' ) || exit;

$wplinux_search_id = wp_unique_id( 'wplinux-search-field-' );
?>
<form role="search" method="get" class="flex gap-2" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<span class="hidden sm:flex items-center text-xs text-term-dim" aria-hidden="true">$</span>
	<label class="screen-reader-text" for="<?php echo esc_attr( $wplinux_search_id ); ?>"><?php esc_html_e( 'Search for:', 'wp-linux' ); ?></label>
	<input
		type="search"
		id="<?php echo esc_attr( $wplinux_search_id ); ?>"
		name="s"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		placeholder="<?php esc_attr_e( "grep -r 'keyword' ./posts", 'wp-linux' ); ?>"
		class="flex-1 bg-term-panel border border-term-border rounded px-3 py-2 text-sm placeholder:text-term-dim"
		<?php echo wplinux_is_empty_search() ? 'autofocus' : ''; ?>
	/>
	<button type="submit" class="tap-target px-4 py-2 bg-term-green text-term-bg text-xs font-bold hover:bg-term-greenhover">
		<?php echo esc_html_x( 'grep', 'search submit button', 'wp-linux' ); ?>
	</button>
</form>
