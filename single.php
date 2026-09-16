<?php
/**
 * A single post, rendered as a file opened in the terminal.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="max-w-6xl mx-auto px-4 py-8 grid grid-cols-12 gap-6">
	<?php
	while ( have_posts() ) :
		the_post();

		get_template_part( 'template-parts/content', 'single' );
	endwhile;
	?>

	<?php get_template_part( 'template-parts/sidebar', 'single' ); ?>
</main>

<?php
get_footer();
