<?php
/**
 * Template tags.
 */

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( 'wplinux_posted_on' ) ) :
	/**
	 * Print the metadata strip above a single post title.
	 */
	function wplinux_posted_on() {
		$tags  = get_the_tags();
		$names = [];

		if ( is_array( $tags ) ) {
			foreach ( $tags as $tag ) {
				$names[] = '#' . $tag->slug;
			}
		}
		?>
		<div class="flex flex-wrap gap-2 text-2xs tracking-widest text-term-dim mb-3">
			<span><?php echo esc_html( wplinux_get_perms() ); ?></span>
			<time class="text-term-yellow" datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'Y-m-d' ) ); ?></time>
			<span><?php echo esc_html( wplinux_get_filesize() ); ?></span>
			<?php if ( ! empty( $names ) ) : ?>
				<span class="text-term-cyan"><?php echo esc_html( implode( ' ', $names ) ); ?></span>
			<?php endif; ?>
		</div>
		<?php
	}
endif;

if ( ! function_exists( 'wplinux_entry_byline' ) ) :
	/**
	 * Print the author, reading time and category line under a post title.
	 */
	function wplinux_entry_byline() {
		$categories = get_the_category();
		$paths      = [];

		foreach ( $categories as $category ) {
			$paths[] = '/' . $category->slug;
		}

		$minutes = wplinux_get_reading_time();
		?>
		<p class="text-xs text-term-dim mt-2">
			<?php
			printf(
				esc_html__( 'by %s', 'wp-linux' ),
				esc_html( get_the_author() )
			);
			?>
			&middot;
			<?php
			printf(
				esc_html( _n( '%d min read', '%d min read', $minutes, 'wp-linux' ) ),
				(int) $minutes
			);
			?>
			<?php if ( ! empty( $paths ) ) : ?>
				&middot; <?php echo esc_html( implode( ' ', $paths ) ); ?>
			<?php endif; ?>
		</p>
		<?php
	}
endif;

if ( ! function_exists( 'wplinux_reading_time' ) ) :
	/**
	 * Print the reading time for a post.
	 */
	function wplinux_reading_time( $post_id = null ) {
		$minutes = wplinux_get_reading_time( $post_id );

		printf(
			esc_html( _n( '%d min read', '%d min read', $minutes, 'wp-linux' ) ),
			(int) $minutes
		);
	}
endif;

if ( ! function_exists( 'wplinux_updated_on' ) ) :
	/**
	 * Print the last-updated row for an edited post.
	 */
	function wplinux_updated_on( $post_id = null ) {
		$post_id = wplinux_resolve_post_id( $post_id );

		if ( ! wplinux_is_updated( $post_id ) ) {
			return;
		}
		?>
		<p>
			<span class="text-term-green"><?php esc_html_e( 'Updated:', 'wp-linux' ); ?></span>
			<time datetime="<?php echo esc_attr( get_the_modified_date( DATE_W3C, $post_id ) ); ?>"><?php echo esc_html( get_the_modified_date( 'Y-m-d', $post_id ) ); ?></time>
		</p>
		<?php
	}
endif;

if ( ! function_exists( 'wplinux_entry_terms' ) ) :
	/**
	 * Print the tag chips and category chip below post content.
	 */
	function wplinux_entry_terms() {
		$tags     = get_the_tags();
		$category = wplinux_get_primary_category();

		if ( empty( $tags ) && null === $category ) {
			return;
		}
		?>
		<div class="mt-8 flex flex-wrap gap-2 border-t border-term-border pt-6">
			<?php
			if ( is_array( $tags ) ) :
				foreach ( $tags as $tag ) :
					?>
					<a href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>" class="tap-target text-xs px-2 py-1 border border-term-border hover:border-term-green hover:text-term-green">#<?php echo esc_html( $tag->slug ); ?></a>
					<?php
				endforeach;
			endif;

			if ( null !== $category ) :
				?>
				<a href="<?php echo esc_url( get_category_link( $category->term_id ) ); ?>" class="tap-target text-xs px-2 py-1 bg-zinc-100 text-term-bg font-bold">
					<?php
					printf(
						esc_html__( 'category: %s', 'wp-linux' ),
						esc_html( $category->slug )
					);
					?>
				</a>
			<?php endif; ?>
		</div>
		<?php
	}
endif;

if ( ! function_exists( 'wplinux_listing_tags' ) ) :
	/**
	 * Print the compact tag chips used inside listing rows.
	 */
	function wplinux_listing_tags() {
		$tags = get_the_tags();

		if ( empty( $tags ) ) {
			return;
		}
		?>
		<span class="flex flex-wrap gap-1.5 mt-2">
			<?php foreach ( $tags as $tag ) : ?>
				<span class="text-3xs px-1.5 py-0.5 border border-term-border text-term-dim">#<?php echo esc_html( $tag->slug ); ?></span>
			<?php endforeach; ?>
		</span>
		<?php
	}
endif;

if ( ! function_exists( 'wplinux_panel_command' ) ) :
	/**
	 * Print a panel header line rendered as a shell prompt.
	 */
	function wplinux_panel_command( $command ) {
		if ( '' === trim( (string) $command ) ) {
			return;
		}
		?>
		<p class="text-xs text-term-dim">$ <?php echo esc_html( $command ); ?></p>
		<?php
	}
endif;
