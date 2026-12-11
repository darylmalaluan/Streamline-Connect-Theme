<?php
/**
 * Shared enquiry band and footer.
 *
 * @package StreamlineConnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<?php
$slc_enquiry_heading_field = 'enquiry_heading';
$slc_enquiry_heading       = __( 'Tell us about your project', 'streamlineconnect' );
$slc_enquiry_body_field    = 'enquiry_body';
$slc_enquiry_body          = __( 'Tell us what you\'re planning, where the site is and the programme you\'re working on.', 'streamlineconnect' );
$slc_enquiry_label_field   = 'discuss_enquiry_label';
$slc_enquiry_label         = __( 'Discuss your project', 'streamlineconnect' );
$slc_enquiry_body_post     = 0;

if ( function_exists( 'slc_is_capabilities_page' ) && slc_is_capabilities_page() ) {
	$slc_enquiry_heading_field = 'capabilities_enquiry_heading';
	$slc_enquiry_body_field    = 'capabilities_enquiry_body';
	$slc_enquiry_body          = __( 'Tell us what you’re planning, and we’ll discuss which parts Streamline can deliver and how they fit the rest of the project.', 'streamlineconnect' );
	$slc_enquiry_label_field   = 'capabilities_enquiry_label';
	$slc_enquiry_label         = __( 'Discuss your project', 'streamlineconnect' );
}

if ( function_exists( 'slc_is_story_page' ) && slc_is_story_page() ) {
	$slc_enquiry_heading_field = 'story_enquiry_heading';
	$slc_enquiry_heading       = __( 'Discuss your project', 'streamlineconnect' );
	$slc_enquiry_body_field    = 'story_enquiry_body';
	$slc_enquiry_body          = __( 'Tell us what you’re planning, where the site is and the programme you’re working to.', 'streamlineconnect' );
	$slc_enquiry_label_field   = 'story_enquiry_label';
	$slc_enquiry_label         = __( 'Discuss your project', 'streamlineconnect' );
}

if ( function_exists( 'slc_is_communications_page' ) && slc_is_communications_page() ) {
	$slc_enquiry_heading_field = 'comms_enquiry_heading';
	$slc_enquiry_heading       = __( 'Discuss your communications project', 'streamlineconnect' );
	$slc_enquiry_body_field    = 'comms_enquiry_body';
	$slc_enquiry_body          = __( 'Tell us what you’re planning, where it needs to be delivered and the operational requirements of the network. We’ll work with you to define a practical approach to design, construction, integration and commissioning.', 'streamlineconnect' );
	$slc_enquiry_label_field   = 'comms_enquiry_label';
	$slc_enquiry_label         = __( 'Discuss your project', 'streamlineconnect' );
}

if ( function_exists( 'slc_is_facilities_page' ) && slc_is_facilities_page() ) {
	$slc_enquiry_heading_field = 'facility_enquiry_heading';
	$slc_enquiry_heading       = __( 'Discuss your facility<br>requirements', 'streamlineconnect' );
	$slc_enquiry_body_field    = 'facility_enquiry_body';
	$slc_enquiry_body          = __( 'Tell us what you need, how many people it needs to support and where it will be used. We’ll help determine the right facility, configuration and power solution for your site.', 'streamlineconnect' );
	$slc_enquiry_label_field   = 'facility_enquiry_label';
	$slc_enquiry_label         = __( 'Discuss your requirements', 'streamlineconnect' );
}

if ( function_exists( 'slc_is_data_rooms_page' ) && slc_is_data_rooms_page() ) {
	$slc_enquiry_heading_field = 'dataroom_enquiry_heading';
	$slc_enquiry_heading       = __( 'Discuss your<br>Data Room project', 'streamlineconnect' );
	$slc_enquiry_body_field    = 'dataroom_enquiry_body';
	$slc_enquiry_body          = __( 'Tell us what equipment needs housing, the intended location and which services are available. We’ll discuss the room’s configuration and the site connections you need.', 'streamlineconnect' );
	$slc_enquiry_label_field   = 'dataroom_enquiry_label';
	$slc_enquiry_label         = __( 'Discuss your project', 'streamlineconnect' );
}

if ( function_exists( 'slc_is_modular_page' ) && slc_is_modular_page() ) {
	$slc_enquiry_heading_field = 'modular_enquiry_heading';
	$slc_enquiry_heading       = __( 'Discuss your facility<br>requirements', 'streamlineconnect' );
	$slc_enquiry_body_field    = 'modular_enquiry_body';
	$slc_enquiry_body          = __( 'Tell us what you need, how many people it needs to support and where it will be used. We’ll help determine the right facility, configuration and power solution for your site.', 'streamlineconnect' );
	$slc_enquiry_label_field   = 'modular_enquiry_label';
	$slc_enquiry_label         = __( 'Discuss your requirements', 'streamlineconnect' );
}

if ( function_exists( 'slc_is_leadership_page' ) && slc_is_leadership_page() ) {
	$slc_enquiry_heading_field = 'leadership_enquiry_heading';
	$slc_enquiry_heading       = __( 'Discuss your project', 'streamlineconnect' );
	$slc_enquiry_body_field    = 'leadership_enquiry_body';
	$slc_enquiry_body          = __( 'Tell us what you’re planning, where the site is and the programme you’re working on.', 'streamlineconnect' );
	$slc_enquiry_label_field   = 'leadership_enquiry_label';
	$slc_enquiry_label         = __( 'Discuss your project', 'streamlineconnect' );
}

if ( function_exists( 'slc_is_deliver_page' ) && slc_is_deliver_page() ) {
	$slc_enquiry_heading_field = 'deliver_enquiry_heading';
	$slc_enquiry_heading       = __( 'Discuss your project', 'streamlineconnect' );
	$slc_enquiry_body_field    = 'deliver_enquiry_body';
	$slc_enquiry_body          = __( 'Tell us what you’re planning, where the site is and the programme you’re working on.', 'streamlineconnect' );
	$slc_enquiry_label_field   = 'deliver_enquiry_label';
	$slc_enquiry_label         = __( 'Discuss your project', 'streamlineconnect' );
}

if ( function_exists( 'slc_is_power_page' ) && slc_is_power_page() ) {
	$slc_enquiry_heading_field = 'power_enquiry_heading';
	$slc_enquiry_heading       = __( 'Discuss your power project', 'streamlineconnect' );
	$slc_enquiry_body_field    = 'power_enquiry_body';
	$slc_enquiry_body          = __( 'Whether you have a defined scope or need help developing the right solution, tell us what needs to be delivered and where. We can work to your requirements or help develop a practical power solution for the site.', 'streamlineconnect' );
	$slc_enquiry_label_field   = 'power_enquiry_label';
	$slc_enquiry_label         = __( 'Discuss your project', 'streamlineconnect' );
}

if ( function_exists( 'slc_is_about_page' ) && slc_is_about_page() ) {
	$slc_enquiry_heading_field = 'about_enquiry_heading';
	$slc_enquiry_heading       = __( 'Discuss your project', 'streamlineconnect' );
}

if ( ( function_exists( 'slc_is_projects_page' ) && slc_is_projects_page() ) || ( function_exists( 'slc_is_case_study' ) && slc_is_case_study() ) ) {
	$slc_enquiry_body_field = 'projects_enquiry_body';
	$slc_enquiry_body       = __( 'Whether your scope is already defined or you need help developing the solution, talk to us about what you’re looking to deliver.', 'streamlineconnect' );
	if ( function_exists( 'slc_is_case_study' ) && slc_is_case_study() && function_exists( 'slc_projects_page_post' ) ) {
		$slc_projects_page     = slc_projects_page_post();
		$slc_enquiry_body_post = $slc_projects_page instanceof WP_Post ? (int) $slc_projects_page->ID : 0;
	}
}
?>
<?php if ( ( ! function_exists( 'slc_project_enquiry_hidden' ) || ! slc_project_enquiry_hidden() ) && ( ! function_exists( 'slc_is_under_construction_page' ) || ! slc_is_under_construction_page() ) && ( ! function_exists( 'slc_is_contact_page' ) || ! slc_is_contact_page() ) && ( ! function_exists( 'slc_is_privacy_page' ) || ! slc_is_privacy_page() ) && ( ! function_exists( 'slc_is_terms_page' ) || ! slc_is_terms_page() ) ) : ?>
<!-- Enquiry band: headline, then the note and button. Capabilities uses its own copy. The Contact page uses its own form instead. -->
<section class="enquiry" aria-labelledby="<?php echo esc_attr( slc_content_id( $slc_enquiry_heading_field, 'enquiry_heading' ) ); ?>">
	<div class="wrap enquiry-layout">
		<h2<?php echo slc_attr_html( $slc_enquiry_heading_field, '', 'enquiry_heading' ); ?> data-reveal style="--i:0"><?php echo slc_inline( $slc_enquiry_heading_field, $slc_enquiry_heading ); ?></h2>
		<div class="enquiry-copy">
			<div<?php echo slc_attr_html( $slc_enquiry_body_field ); ?> data-reveal style="--i:1"><?php echo $slc_enquiry_body_post ? slc_rich_from( $slc_enquiry_body_post, $slc_enquiry_body_field, $slc_enquiry_body ) : slc_rich( $slc_enquiry_body_field, $slc_enquiry_body ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<a<?php echo slc_attr_html( $slc_enquiry_label_field, 'btn' ); ?> data-reveal style="--i:2" href="<?php echo esc_url( slc_discuss_url() ); ?>"><?php echo esc_html( slc_discuss_label( $slc_enquiry_label_field, $slc_enquiry_label ) ); ?><?php slc_icon( 'plus.svg' ); ?></a>
		</div>
	</div>
</section>
<?php endif; ?>
<?php if ( ! function_exists( 'slc_project_chrome_hidden' ) || ! slc_project_chrome_hidden() ) : ?>
<!-- Footer: brand column, then the link columns and contact. -->
<footer class="site-footer">
	<?php // HOME-FIGMA-UPDATE: Footer-top is full-bleed so the divider spans the section width. ?>
	<div class="footer-top">
		<!-- Brand: logo, then the accreditation label and the three ISO marks. -->
		<div class="footer-brand">
			<a class="logo" href="<?php echo esc_url( slc_url( '/' ) ); ?>"><?php
				echo slc_picture(
					array(
						'field'      => 'footer_logo',
						'file'       => 'images/logo-footer.svg',
						'width'      => 240,
						'height'     => 31,
						'alt'        => 'Streamline Connect',
						'attr_field' => 'footer_logo',
					)
				);
			?></a>
			<div class="accreditations">
				<p<?php echo slc_attr_html( 'accreditations_label' ); ?>><?php echo esc_html( slc_plain( 'accreditations_label', __( 'Accreditations & licences', 'streamlineconnect' ) ) ); ?></p>
				<ul>
					<li><?php echo slc_picture( array( 'field' => 'iso_9001', 'file' => 'images/iso-9001.png', 'width' => 58, 'height' => 128, 'alt' => __( 'ISO 9001 quality management', 'streamlineconnect' ), 'attr_field' => 'iso_9001' ) ); ?></li>
					<li><?php echo slc_picture( array( 'field' => 'iso_45001', 'file' => 'images/iso-45001.png', 'width' => 58, 'height' => 128, 'alt' => __( 'ISO 45001 occupational health and safety', 'streamlineconnect' ), 'attr_field' => 'iso_45001' ) ); ?></li>
					<li><?php echo slc_picture( array( 'field' => 'iso_14001', 'file' => 'images/iso-14001.png', 'width' => 58, 'height' => 128, 'alt' => __( 'ISO 14001 environmental management', 'streamlineconnect' ), 'attr_field' => 'iso_14001' ) ); ?></li>
				</ul>
				<p class="licence">
					<?php slc_icon( 'lightning.svg' ); ?>
					<span<?php echo slc_attr_html( 'footer_licence' ); ?>><?php echo esc_html( slc_plain( 'footer_licence', __( 'Electrical Contractors License', 'streamlineconnect' ) ) ); ?></span>
					<span class="licence-rule" aria-hidden="true"></span>
					<span<?php echo slc_attr_html( 'footer_licence_number' ); ?>><?php echo esc_html( slc_plain( 'footer_licence_number', 'EC014858' ) ); ?></span>
				</p>
			</div>
		</div>
		<!-- Link columns from the sitemap, with contact as the last column. -->
		<div class="footer-columns">
			<?php foreach ( slc_footer_columns() as $column ) : ?>
				<nav class="footer-col" aria-label="<?php echo esc_attr( $column['heading'] ); ?>">
					<h2><?php echo esc_html( $column['heading'] ); ?></h2>
					<ul>
						<?php foreach ( $column['links'] as $link ) : ?>
							<li><a href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</nav>
			<?php endforeach; ?>
			<div class="footer-col">
				<h2><?php esc_html_e( 'Contact', 'streamlineconnect' ); ?></h2>
				<ul>
					<?php
					$slc_footer_email       = slc_plain( 'footer_email', 'hello@streamlineconnect.com.au' );
					$slc_footer_email_label = esc_html( $slc_footer_email );
					$slc_footer_email_label = preg_replace( '/@/', '@<wbr>', $slc_footer_email_label, 1 );
					$slc_footer_email_label = preg_replace( '/\.(?=[^.]+$)/', '<wbr>.', $slc_footer_email_label, 1 );
					?>
					<li><a<?php echo slc_attr_html( 'footer_email' ); ?> href="mailto:<?php echo esc_attr( $slc_footer_email ); ?>"><?php echo $slc_footer_email_label; ?></a></li>
					<?php
					$slc_footer_phone = slc_plain( 'footer_phone', '(08) 9303 9039' );
					if ( '' !== $slc_footer_phone ) :
						$slc_footer_tel = preg_replace( '/[^0-9+]/', '', $slc_footer_phone );
						if ( is_string( $slc_footer_tel ) && 0 === strpos( $slc_footer_tel, '0' ) ) {
							$slc_footer_tel = '+61' . substr( $slc_footer_tel, 1 );
						}
						?>
						<li><a<?php echo slc_attr_html( 'footer_phone' ); ?> href="tel:<?php echo esc_attr( $slc_footer_tel ); ?>"><?php echo esc_html( $slc_footer_phone ); ?></a></li>
					<?php endif; ?>
					<li<?php echo slc_attr_html( 'footer_location' ); ?>><?php echo esc_html( slc_plain( 'footer_location', __( 'Perth, Western Australia', 'streamlineconnect' ) ) ); ?></li>
					<?php if ( slc_link_is_live( slc_url( '/contact/locations/' ) ) ) : ?>
						<li><a href="<?php echo esc_url( slc_url( '/contact/locations/' ) ); ?>"><?php esc_html_e( 'Locations', 'streamlineconnect' ); ?></a></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>
	</div>
	<!-- Legal bar: copyright, policy links, then back to top. -->
	<div class="legal">
		<p<?php echo slc_attr_html( 'footer_copyright', 'legal-copy' ); ?>><?php echo esc_html( slc_plain( 'footer_copyright', __( '© 2026 Streamline Connect Pty Ltd', 'streamlineconnect' ) ) ); ?></p>
		<a<?php echo slc_attr_html( 'legal_privacy' ); ?> href="<?php echo esc_url( slc_url( '/privacy-policy/' ) ); ?>"><?php echo esc_html( slc_plain( 'legal_privacy', __( 'Privacy', 'streamlineconnect' ) ) ); ?></a>
		<a<?php echo slc_attr_html( 'legal_terms' ); ?> href="<?php echo esc_url( slc_url( '/terms/' ) ); ?>"><?php echo esc_html( slc_plain( 'legal_terms', __( 'Terms', 'streamlineconnect' ) ) ); ?></a>
		<?php if ( slc_link_is_live( slc_url( '/accessibility/' ) ) ) : ?>
			<a<?php echo slc_attr_html( 'legal_accessibility' ); ?> href="<?php echo esc_url( slc_url( '/accessibility/' ) ); ?>"><?php echo esc_html( slc_plain( 'legal_accessibility', __( 'Accessibility', 'streamlineconnect' ) ) ); ?></a>
		<?php endif; ?>
		<a<?php echo slc_attr_html( 'legal_top' ); ?> href="#top"><?php echo esc_html( slc_plain( 'legal_top', __( 'Back to top ↑', 'streamlineconnect' ) ) ); ?></a>
	</div>
</footer>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
