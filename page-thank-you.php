<?php
/**
 * Template Name: Thank you
 *
 * Shown after the Contact enquiry form is sent. It uses the Contact hero.
 *
 * @package StreamlineConnect
 */

get_header();
?>
<main id="main">
	<section class="hero contact-hero contact-hero--thanks" aria-label="<?php esc_attr_e( 'Thank you', 'streamlineconnect' ); ?>">
		<?php echo slc_contact_hero_image(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<div class="hero-scrim" aria-hidden="true"></div>
		<div class="hero-body">
			<nav class="contact-crumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'streamlineconnect' ); ?>">
				<a href="<?php echo esc_url( slc_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'streamlineconnect' ); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php esc_html_e( 'Thank you', 'streamlineconnect' ); ?></span>
			</nav>
			<div class="hero-copy">
				<div class="hero-text" data-reveal data-reveal-on="load" style="--i:0">
					<h1><?php esc_html_e( 'Thank you', 'streamlineconnect' ); ?></h1>
					<div class="hero-intro">
						<p><?php echo esc_html( slc_contact_copy( 'contact_success', __( 'Thanks for contacting Streamline Connect. Your enquiry has been submitted.', 'streamlineconnect' ) ) ); ?></p>
					</div>
					<a class="btn" href="<?php echo esc_url( slc_url( '/' ) ); ?>"><?php esc_html_e( 'Return to Homepage', 'streamlineconnect' ); ?><?php slc_icon( 'plus.svg' ); ?></a>
				</div>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
