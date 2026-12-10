<?php
/**
 * Template Name: Contact
 *
 * Contact page. The header and footer are the shared theme sections.
 * The enquiry form is on this page, so the shared enquiry band is not shown.
 *
 * @package StreamlineConnect
 */

get_header();
?>
<main id="main">
	<section class="hero contact-hero" aria-label="<?php esc_attr_e( 'Contact', 'streamlineconnect' ); ?>">
		<?php
		echo slc_picture(
			array(
				'field'         => 'contact_hero_image',
				'file'          => 'images/contact/hero-mine.jpg',
				'width'         => 1944,
				'height'        => 810,
				'alt'           => slc_plain( 'contact_hero_alt', __( 'An aerial view of a red mine, with a communications tower and solar cabinets on the right.', 'streamlineconnect' ) ),
				'class'         => 'hero-photo',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
			)
		);
		?>
		<div class="hero-scrim" aria-hidden="true"></div>
		<div class="hero-body">
			<nav class="contact-crumb" aria-label="<?php esc_attr_e( 'Breadcrumb', 'streamlineconnect' ); ?>">
				<a href="<?php echo esc_url( slc_url( '/' ) ); ?>"><?php echo esc_html( slc_plain( 'contact_breadcrumb_home', __( 'Home', 'streamlineconnect' ) ) ); ?></a>
				<span aria-hidden="true">/</span>
				<span aria-current="page"><?php echo esc_html( slc_plain( 'contact_breadcrumb_current', __( 'Contact', 'streamlineconnect' ) ) ); ?></span>
			</nav>
			<div class="hero-copy">
				<div class="hero-text" data-reveal data-reveal-on="load" style="--i:0">
					<h1><?php echo slc_inline( 'contact_heading', __( 'Contact', 'streamlineconnect' ) ); ?></h1>
					<div class="hero-intro"><?php echo slc_rich( 'contact_standfirst', __( 'Whether you have a project to discuss, want to work for us, are contacting us as a supplier or have a general enquiry, get in touch with the Streamline team.', 'streamlineconnect' ) ); ?></div>
				</div>
			</div>
		</div>
	</section>
	<section class="section contact-enquiry" aria-labelledby="contact_intro_heading">
		<div class="wrap contact-layout">
			<div class="contact-intro">
				<h2 class="section-heading" id="contact_intro_heading" data-reveal><?php echo slc_inline( 'contact_intro_heading', __( 'Get in touch', 'streamlineconnect' ) ); ?></h2>
				<div data-reveal="fade" style="--i:1"><?php
				echo slc_picture(
					array(
						'field'  => 'contact_intro_image',
						'file'   => 'images/contact/low-loader.jpg',
						'width'  => 739,
						'height' => 493,
						'alt'    => slc_plain( 'contact_intro_alt', __( 'A bulldozer secured on a low-loader on a red dirt road.', 'streamlineconnect' ) ),
						'class'  => 'contact-photo',
					)
				);
				?></div>
			</div>
			<div class="contact-form" data-reveal style="--i:1" data-thank-you="<?php echo esc_url( slc_url( '/thank-you/' ) ); ?>">
				<?php echo slc_contact_form_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
