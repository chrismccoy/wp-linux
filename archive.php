<?php
/**
 * Date, author and generic archives, rendered as a `tree` listing.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<main id="primary" class="max-w-6xl mx-auto px-4 py-8">
	<?php
	get_template_part(
		'template-parts/archive',
		'tree',
		[
			'path'  => './archive'
		]
	);
	?>
</main>

<?php
get_footer();
