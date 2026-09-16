<?php
/**
 * Template Name: Contact
 */

defined( 'ABSPATH' ) || exit;

get_header();

$wplinux_status  = wplinux_contact_status_code();
$wplinux_message = '' === $wplinux_status ? '' : wplinux_contact_message( $wplinux_status );
$wplinux_failed  = '' !== $wplinux_status && 'sent' !== $wplinux_status;
$wplinux_footer  = trim( (string) wplinux_mod( 'contact_footer' ) );
?>

<main id="primary" class="max-w-6xl mx-auto px-4 py-8 grid grid-cols-12 gap-6">
	<section class="col-span-12 lg:col-span-8">
		<div class="bg-term-panel border border-term-border rounded-lg overflow-hidden">
			<div class="px-4 py-2 border-b border-term-border bg-term-bg">
				<?php wplinux_panel_command( wplinux_mod( 'contact_command' ) ); ?>
			</div>

			<div class="px-6 py-6">
				<h1 class="text-xl text-zinc-100 font-bold"><?php echo esc_html( wplinux_get_manpage_title() ); ?></h1>
				<p class="text-xs text-term-dim mt-1"><?php echo esc_html( wplinux_mod( 'contact_subtitle' ) ); ?></p>

				<hr class="border-term-border my-6" />

				<?php
				while ( have_posts() ) :
					the_post();

					$wplinux_content = trim( get_the_content() );

					if ( '' !== $wplinux_content ) :
						?>
						<div class="entry-content text-sm leading-7 text-zinc-300 mb-6">
							<?php the_content(); ?>
						</div>
						<?php
					endif;
				endwhile;
				?>

				<form
					action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
					method="POST"
					class="space-y-4"
					data-wplinux-contact
				>
					<input type="hidden" name="action" value="wplinux_contact" />
					<input type="hidden" name="redirect_to" value="<?php echo esc_url( get_permalink() ); ?>" />
					<?php wp_nonce_field( 'wplinux_contact', 'wplinux_contact_nonce' ); ?>

					<div class="wplinux-honeypot" aria-hidden="true">
						<label for="wplinux-website"><?php esc_html_e( 'Leave this field empty', 'wp-linux' ); ?></label>
						<input type="text" id="wplinux-website" name="website" tabindex="-1" autocomplete="off" value="" />
					</div>

					<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
						<label class="block" for="wplinux-name">
							<span class="text-xs text-term-dim">$ whoami</span>
							<input
								type="text"
								id="wplinux-name"
								name="name"
								required
								aria-required="true"
								autocomplete="name"
								placeholder="<?php esc_attr_e( 'your name', 'wp-linux' ); ?>"
								class="mt-1 w-full bg-term-bg border border-term-border rounded px-3 py-2 text-sm placeholder:text-term-dim"
							/>
						</label>

						<label class="block" for="wplinux-email">
							<span class="text-xs text-term-dim">$ echo $EMAIL</span>
							<input
								type="email"
								id="wplinux-email"
								name="email"
								required
								aria-required="true"
								autocomplete="email"
								placeholder="<?php esc_attr_e( 'you@domain.tld', 'wp-linux' ); ?>"
								class="mt-1 w-full bg-term-bg border border-term-border rounded px-3 py-2 text-sm placeholder:text-term-dim"
							/>
						</label>
					</div>

					<label class="block" for="wplinux-subject">
						<span class="text-xs text-term-dim">$ cat subject.txt</span>
						<input
							type="text"
							id="wplinux-subject"
							name="subject"
							required
							aria-required="true"
							placeholder="<?php esc_attr_e( 'Subject — e.g. hello from kernel', 'wp-linux' ); ?>"
							class="mt-1 w-full bg-term-bg border border-term-border rounded px-3 py-2 text-sm placeholder:text-term-dim"
						/>
					</label>

					<label class="block" for="wplinux-message">
						<span class="text-xs text-term-dim">$ nvim message.md</span>
						<textarea
							id="wplinux-message"
							name="message"
							rows="6"
							required
							aria-required="true"
							placeholder="<?php esc_attr_e( 'Write your message here... plain text preferred.', 'wp-linux' ); ?>"
							class="mt-1 w-full bg-term-bg border border-term-border rounded px-3 py-2 text-sm placeholder:text-term-dim"
						></textarea>
					</label>

					<div class="flex flex-col sm:flex-row gap-3 pt-2">
						<button type="submit" class="tap-target px-4 py-2 bg-term-green text-term-bg text-xs font-bold hover:bg-term-greenhover">
							<?php esc_html_e( 'send --mail', 'wp-linux' ); ?>
						</button>

						<?php if ( '' !== trim( (string) wplinux_mod( 'contact_email' ) ) ) : ?>
							<a
								href="<?php echo esc_url( 'mailto:' . wplinux_mod( 'contact_email' ) ); ?>"
								class="tap-target px-4 py-2 border border-term-border text-xs justify-center hover:border-term-cyan hover:text-term-cyan"
							><?php echo esc_html( 'mailto: ' . wplinux_mod( 'contact_email' ) ); ?></a>
						<?php endif; ?>
					</div>

					<p
						class="wplinux-form-status text-xs mt-2 <?php echo esc_attr( $wplinux_failed ? 'text-term-red' : 'text-term-green' ); ?>"
						data-wplinux-status
						role="status"
						aria-live="polite"
					><?php echo esc_html( $wplinux_message ); ?></p>
				</form>
			</div>

			<?php if ( '' !== $wplinux_footer ) : ?>
				<div class="px-6 py-4 bg-term-bg border-t border-term-border text-xs text-term-dim">
					<?php echo esc_html( wplinux_mod( 'host_string' ) ); ?>$ <?php echo esc_html( $wplinux_footer ); ?>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php
	get_template_part(
		'template-parts/sidebar',
		'page',
		[ 'variant' => 'contact' ]
	);
	?>
</main>

<?php
get_footer();
