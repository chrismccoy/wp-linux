<?php
/**
 * A single category archive, rendered as a `tree` listing.
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wplinux_term = get_queried_object();
$wplinux_slug = $wplinux_term instanceof WP_Term ? $wplinux_term->slug : 'all';
?>

<main id="primary" class="max-w-6xl mx-auto px-4 py-8">
	<?php
	get_template_part(
		'template-parts/archive',
		'tree',
		[
			'path'  => './categories/' . $wplinux_slug
		]
	);
	?>
</main>

<?php
get_footer();
