<?php
/**
 * A static page, rendered as a man page.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="max-w-6xl mx-auto px-4 py-8 grid grid-cols-12 gap-6">
	<?php
	while ( have_posts() ) :
		the_post();

		get_template_part( 'template-parts/content', 'page' );
	endwhile;
	?>

	<?php
	get_template_part(
		'template-parts/sidebar',
		'page',
		[ 'variant' => 'page' ]
	);
	?>
</main>

<?php
get_footer();
