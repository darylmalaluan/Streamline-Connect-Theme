<?php
/**
 * Contact page fields, photographs, and the Contact Form 7 enquiry.
 *
 * @package StreamlineConnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'slc_prepare_contact_page', 25 );
add_action( 'init', 'slc_prepare_thank_you_page', 25 );
add_action( 'init', 'slc_sync_contact_form', 30 );
add_action( 'acf/init', 'slc_seed_contact_images', 40 );
add_action( 'acf/init', 'slc_apply_contact_wip_frame', 43 );
add_action( 'acf/init', 'slc_apply_contact_intro_photo', 44 );
add_action( 'acf/init', 'slc_apply_contact_r07', 45 );
add_action( 'acf/init', 'slc_apply_contact_required', 46 );
add_action( 'acf/init', 'slc_sync_contact_form', 50 );
add_filter( 'wpcf7_autop_or_not', 'slc_contact_form_autop', 10, 2 );

/**
 * Whether a page is the Contact page, not Locations.
 *
 * @param int $post_id Page id. Defaults to the queried page.
 * @return bool
 */
function slc_is_contact_page( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_queried_object_id();
	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return false;
	}

	if ( 'page-contact.php' === get_page_template_slug( $post_id ) ) {
		return true;
	}

	return 'contact' === get_post_field( 'post_name', $post_id ) && ! wp_get_post_parent_id( $post_id );
}

/**
 * The Contact page post.
 *
 * @return WP_Post|null
 */
function slc_contact_page_post() {
	$page = get_page_by_path( 'contact' );
	return $page instanceof WP_Post ? $page : null;
}

/**
 * Use the Contact template so its fields appear in the editor.
 */
function slc_prepare_contact_page() {
	$page = slc_contact_page_post();
	if ( ! $page instanceof WP_Post || 'page-contact.php' === get_page_template_slug( $page->ID ) ) {
		return;
	}

	update_post_meta( $page->ID, '_wp_page_template', 'page-contact.php' );
}

/**
 * Publish the Thank you page and keep it on the Contact hero template.
 */
function slc_prepare_thank_you_page() {
	$page = get_page_by_path( 'thank-you' );
	if ( ! $page instanceof WP_Post ) {
		$created = wp_insert_post(
			array(
				'post_title'   => 'Thank you',
				'post_name'    => 'thank-you',
				'post_status'  => 'publish',
				'post_type'    => 'page',
				'post_content' => '',
			),
			true
		);
		if ( is_wp_error( $created ) || ! $created ) {
			return;
		}
		update_post_meta( (int) $created, '_wp_page_template', 'page-thank-you.php' );
		return;
	}

	if ( 'page-thank-you.php' !== get_page_template_slug( $page->ID ) ) {
		update_post_meta( $page->ID, '_wp_page_template', 'page-thank-you.php' );
	}
}

/**
 * The Contact hero photograph, for the Contact page and the Thank you page.
 *
 * @return string
 */
function slc_contact_hero_image() {
	$page = slc_contact_page_post();
	$id   = 0;
	$alt  = __( 'An aerial view of a red mine, with a communications tower and solar cabinets on the right.', 'streamlineconnect' );
	if ( $page instanceof WP_Post && function_exists( 'get_field' ) ) {
		$id   = function_exists( 'slc_attachment_id' ) ? slc_attachment_id( get_field( 'contact_hero_image', $page->ID ) ) : 0;
		$saved = get_field( 'contact_hero_alt', $page->ID );
		if ( is_string( $saved ) && '' !== trim( wp_strip_all_tags( $saved ) ) ) {
			$alt = trim( wp_strip_all_tags( $saved ) );
		}
	}

	if ( $id && function_exists( 'slc_attachment_exists' ) && slc_attachment_exists( $id ) ) {
		$html = wp_get_attachment_image(
			$id,
			'full',
			false,
			array(
				'class'         => 'hero-photo',
				'loading'       => 'eager',
				'decoding'      => 'async',
				'fetchpriority' => 'high',
				'alt'           => $alt,
			)
		);
		if ( $html ) {
			return $html;
		}
	}

	return sprintf(
		'<img src="%1$s" alt="%2$s" width="1920" height="800" class="hero-photo" loading="eager" decoding="async" fetchpriority="high">',
		esc_url( get_theme_file_uri( 'assets/images/contact/hero-mine.jpg' ) ),
		esc_attr( $alt )
	);
}

/**
 * Saved Contact copy, or the theme sentence when the field is empty.
 *
 * @param string $key      Field name.
 * @param string $fallback Theme copy.
 * @return string
 */
function slc_contact_copy( $key, $fallback ) {
	$page = slc_contact_page_post();
	if ( $page instanceof WP_Post && function_exists( 'get_field' ) ) {
		$value = get_field( $key, $page->ID );
		if ( is_string( $value ) && '' !== trim( wp_strip_all_tags( $value ) ) ) {
			return trim( wp_strip_all_tags( $value ) );
		}
	}

	return $fallback;
}

/**
 * Saved Contact HTML, or the theme sentence when the field is empty.
 *
 * @param string $key      Field name.
 * @param string $fallback Theme HTML.
 * @return string
 */
function slc_contact_html( $key, $fallback ) {
	$page = slc_contact_page_post();
	if ( $page instanceof WP_Post && function_exists( 'get_field' ) ) {
		$value = get_field( $key, $page->ID );
		if ( is_string( $value ) && '' !== trim( wp_strip_all_tags( $value ) ) ) {
			return $value;
		}
	}

	return $fallback;
}

/**
 * Contact fields, in page order.
 *
 * @return array<int, array<string, string>>
 */
function slc_contact_field_catalog() {
	$items = array();
	$add   = function ( $type, $name, $label, $default = '', $toolbar = 'basic', $instructions = '' ) use ( &$items ) {
		$items[] = array(
			'type'         => $type,
			'name'         => $name,
			'label'        => $label,
			'default'      => $default,
			'toolbar'      => $toolbar,
			'plain'        => true,
			'scope'        => 'contact',
			'instructions' => $instructions,
		);
	};

	$add( 'tab', '', 'Contact hero' );
	$add( 'image', 'contact_hero_image', 'Photograph', '', 'basic', 'Site photograph behind the headline.' );
	$add( 'text', 'contact_hero_alt', 'Photograph description', 'An aerial view of a red mine, with a communications tower and solar cabinets on the right.' );
	$add( 'text', 'contact_breadcrumb_home', 'Breadcrumb home', 'Home' );
	$add( 'text', 'contact_breadcrumb_current', 'Breadcrumb current', 'Contact' );
	$add( 'wysiwyg', 'contact_heading', 'Heading', 'Contact', 'inline' );
	$add( 'wysiwyg', 'contact_standfirst', 'Standfirst', 'Whether you have a project to discuss, want to work for us, are contacting us as a supplier or have a general enquiry, get in touch with the Streamline team.' );

	$add( 'tab', '', 'Enquiry introduction' );
	$add( 'wysiwyg', 'contact_intro_heading', 'Heading', 'Get in touch', 'inline' );
	$add( 'image', 'contact_intro_image', 'Photograph', '', 'basic', 'Photograph beside the enquiry form.' );
	$add( 'text', 'contact_intro_alt', 'Photograph description', 'A bulldozer secured on a low-loader on a red dirt road.' );

	$add( 'tab', '', 'Form copy' );
	$add( 'text', 'contact_required_note', 'Required note', 'Fields marked with * are required.' );
	$add( 'text', 'contact_label_type', 'Enquiry type label', 'Enquiry type' );
	$add( 'text', 'contact_label_capability', 'Capability label', 'Capability, solution or product' );
	$add( 'text', 'contact_label_industry', 'Industry label', 'Industry' );
	$add( 'text', 'contact_label_location', 'Site location label', 'Site location' );
	$add( 'text', 'contact_label_timeframe', 'Timeframe label', 'Required timeframe' );
	$add( 'text', 'contact_label_enquiry', 'Enquiry label', 'Your enquiry' );
	$add( 'text', 'contact_helper_enquiry', 'Enquiry helper', 'Tell us about your project or question, including any requirements or details you already have.' );
	$add( 'text', 'contact_helper_careers', 'Careers enquiry helper', 'Tell us about the role you’re interested in, your experience and when you’re available.' );
	$add( 'text', 'contact_label_resume', 'Resume label', 'Attach your resume' );
	$add( 'text', 'contact_helper_resume', 'Resume helper', 'PDF or Word document, up to 10 MB.' );
	$add( 'text', 'contact_file_choose', 'Choose file label', 'Choose file' );
	$add( 'text', 'contact_file_empty', 'No file label', 'No file chosen' );
	$add( 'text', 'contact_file_remove', 'Remove file label', 'Remove' );
	$add( 'text', 'contact_label_name', 'Name label', 'Name' );
	$add( 'text', 'contact_label_company', 'Company label', 'Company' );
	$add( 'text', 'contact_label_email', 'Email label', 'Email' );
	$add( 'text', 'contact_label_phone', 'Phone label', 'Phone' );
	$add( 'text', 'contact_label_privacy', 'Privacy label', 'Privacy consent' );
	$add( 'wysiwyg', 'contact_privacy_text', 'Privacy consent', 'I have read the <a href="/privacy-policy/">Privacy Policy</a> and agree to Streamline Connect using my details to respond to this enquiry.' );
	$add( 'text', 'contact_submit_label', 'Submit button', 'Send enquiry' );
	$add( 'text', 'contact_success', 'Success message', 'Thanks for contacting Streamline Connect. Your enquiry has been submitted.' );
	$add( 'text', 'contact_error', 'Send error', 'We couldn’t submit your enquiry. Please try again or contact us by phone or email.' );
	$add( 'text', 'contact_error_required', 'Required field error', 'Please complete this field.' );
	$add( 'text', 'contact_error_email', 'Email error', 'Enter a valid email address.' );
	$add( 'text', 'contact_error_privacy', 'Privacy error', 'Please confirm that you have read the Privacy Policy.' );
	$add( 'text', 'contact_error_file', 'File error', 'Please attach a PDF or Word document under 10 MB.' );

	return $items;
}

/**
 * Capability choices for a project enquiry.
 *
 * @return string[]
 */
function slc_contact_capabilities() {
	return array(
		__( 'Communications infrastructure', 'streamlineconnect' ),
		__( 'Power and energy', 'streamlineconnect' ),
		__( 'Modular infrastructure', 'streamlineconnect' ),
		__( 'Data Rooms', 'streamlineconnect' ),
		__( 'Communication Equipment Rooms', 'streamlineconnect' ),
		__( 'Modular Data Centres', 'streamlineconnect' ),
		__( 'Facilities', 'streamlineconnect' ),
	);
}

/**
 * Industry choices for a project enquiry.
 *
 * @return string[]
 */
function slc_contact_industries() {
	return array(
		__( 'Mining and resources', 'streamlineconnect' ),
		__( 'Telecommunications', 'streamlineconnect' ),
		__( 'Energy and utilities', 'streamlineconnect' ),
		__( 'Rail and transport', 'streamlineconnect' ),
		__( 'Government', 'streamlineconnect' ),
	);
}

/**
 * Quote a Contact Form 7 option.
 *
 * @param string $value Option label.
 * @return string
 */
function slc_contact_form_option( $value ) {
	return '"' . str_replace( '"', '', $value ) . '"';
}

/**
 * Contact Form 7 markup. Project fields stay in the form and are shown for project enquiries.
 *
 * @return string
 */
function slc_contact_form_markup() {
	$privacy = slc_contact_html(
		'contact_privacy_text',
		'I have read the <a href="' . esc_url( slc_url( '/privacy-policy/' ) ) . '">Privacy Policy</a> and agree to Streamline Connect using my details to respond to this enquiry.'
	);
	$privacy = wp_kses(
		$privacy,
		array(
			'a' => array(
				'href' => true,
			),
		)
	);

	$capabilities = implode( ' ', array_map( 'slc_contact_form_option', slc_contact_capabilities() ) );
	$industries   = implode( ' ', array_map( 'slc_contact_form_option', slc_contact_industries() ) );

	$label_html = function ( $key, $fallback, $required = false ) {
		$html = esc_html( slc_contact_copy( $key, $fallback ) );
		if ( $required ) {
			$html .= '<span class="contact-required" aria-hidden="true">*</span>';
		}
		return '<span>' . $html . '</span>';
	};
	$field = function ( $label_key, $label, $control, $required = false ) use ( $label_html ) {
		return '<div class="contact-field"><label>' . $label_html( $label_key, $label, $required ) . $control . '</label></div>';
	};

	$note    = esc_html( slc_contact_copy( 'contact_required_note', __( 'Fields marked with * are required.', 'streamlineconnect' ) ) );
	$note    = preg_replace( '/\*/', '<span class="contact-required" aria-hidden="true">*</span>', $note, 1 );
	$markup  = '<p class="contact-required-note">' . $note . '</p>';
	$markup .= $field( 'contact_label_type', 'Enquiry type', '[select* enquiry-type id:enquiry-type class:contact-control "Project enquiry" "Careers / Employment" "Supplier enquiry" "General enquiry" "Accounts / Commercial"]', true );
	$markup .= '<div class="contact-project" data-contact-project>';
	$markup .= $field( 'contact_label_capability', 'Capability, solution or product', '[select capability id:capability class:contact-control include_blank ' . $capabilities . ']' );
	$markup .= $field( 'contact_label_industry', 'Industry', '[select industry id:industry class:contact-control first_as_label "Select industry." ' . $industries . ']' );
	$markup .= $field( 'contact_label_location', 'Site location', '[text site-location id:site-location class:contact-control placeholder "Suburb, region or project site."]' );
	$markup .= $field( 'contact_label_timeframe', 'Required timeframe', '[text timeframe id:timeframe class:contact-control placeholder "Target commencement or delivery date, if known."]' );
	$markup .= '</div>';
	$markup .= '<div class="contact-field"><label>' . $label_html( 'contact_label_enquiry', 'Your enquiry', true );
	$markup .= '<span class="contact-helper" data-contact-helper="default">' . esc_html( slc_contact_copy( 'contact_helper_enquiry', 'Tell us about your project or question, including any requirements or details you already have.' ) ) . '</span>';
	$markup .= '<span class="contact-helper" data-contact-helper="careers" hidden>' . esc_html( slc_contact_copy( 'contact_helper_careers', 'Tell us about the role you’re interested in, your experience and when you’re available.' ) ) . '</span>';
	$markup .= '[textarea* enquiry id:enquiry class:contact-control]</label></div>';
	$markup .= '<div class="contact-file" data-contact-file hidden>';
	$markup .= '<label class="contact-label" for="resume">' . $label_html( 'contact_label_resume', 'Attach your resume' ) . '</label>';
	$markup .= '<p class="contact-helper">' . esc_html( slc_contact_copy( 'contact_helper_resume', 'PDF or Word document, up to 10 MB.' ) ) . '</p>';
	$markup .= '<div class="contact-file-row">';
	$markup .= '<button class="contact-file-choose" type="button" data-contact-choose>' . esc_html( slc_contact_copy( 'contact_file_choose', 'Choose file' ) ) . '</button>';
	$markup .= '<span class="contact-file-name" data-contact-file-name>' . esc_html( slc_contact_copy( 'contact_file_empty', 'No file chosen' ) ) . '</span>';
	$markup .= '<button class="contact-file-remove" type="button" data-contact-remove hidden>' . esc_html( slc_contact_copy( 'contact_file_remove', 'Remove' ) ) . '</button>';
	$markup .= '</div>';
	$markup .= '[file resume limit:10485760 filetypes:pdf|doc|docx id:resume class:contact-file-input]';
	$markup .= '</div>';
	$markup .= '<div class="contact-pair">';
	$markup .= $field( 'contact_label_name', 'Name', '[text* your-name akismet:author autocomplete:name id:your-name class:contact-control]', true );
	$markup .= $field( 'contact_label_company', 'Company', '[text* company autocomplete:organization id:company class:contact-control]', true );
	$markup .= '</div><div class="contact-pair">';
	$markup .= $field( 'contact_label_email', 'Email', '[email* your-email akismet:author_email autocomplete:email id:your-email class:contact-control]', true );
	$markup .= $field( 'contact_label_phone', 'Phone', '[tel* phone autocomplete:tel id:phone class:contact-control]', true );
	$markup .= '</div>';
	$markup .= '<div class="contact-consent"><p class="contact-label">' . $label_html( 'contact_label_privacy', 'Privacy consent', true ) . '</p><label class="contact-check">[acceptance privacy]<span class="contact-check-text">' . $privacy . '</span></label></div>';
	$markup .= '<span class="contact-submit-wrap">[submit class:btn class:contact-submit "' . esc_attr( slc_contact_copy( 'contact_submit_label', 'Send enquiry' ) ) . '"]';
	$markup .= '<p class="contact-sending-note" data-contact-sending role="status" hidden>' . esc_html( slc_contact_copy( 'contact_sending_resume', 'Please wait while we upload your resume and attach it to this enquiry.' ) ) . '</p></span>';

	return $markup;
}

/**
 * Messages from the Contact form-states frame.
 *
 * @return array<string, string>
 */
function slc_contact_form_messages() {
	return array(
		'mail_sent_ok'     => slc_contact_copy( 'contact_success', 'Thanks for contacting Streamline Connect. Your enquiry has been submitted.' ),
		'mail_sent_ng'     => slc_contact_copy( 'contact_error', 'We couldn’t submit your enquiry. Please try again or contact us by phone or email.' ),
		'invalid_required' => slc_contact_copy( 'contact_error_required', 'Please complete this field.' ),
		'invalid_email'    => slc_contact_copy( 'contact_error_email', 'Enter a valid email address.' ),
		'accept_terms'             => slc_contact_copy( 'contact_error_privacy', 'Please confirm that you have read the Privacy Policy.' ),
		'upload_failed'            => slc_contact_copy( 'contact_error_file', 'Please attach a PDF or Word document under 10 MB.' ),
		'upload_file_type_invalid' => slc_contact_copy( 'contact_error_file', 'Please attach a PDF or Word document under 10 MB.' ),
		'upload_file_too_large'    => slc_contact_copy( 'contact_error_file', 'Please attach a PDF or Word document under 10 MB.' ),
	);
}

/**
 * Keep Contact Form 7 from adding paragraphs around the designed fields.
 *
 * @param bool              $autop        Whether to wrap the form.
 * @param WPCF7_ContactForm $contact_form Form object.
 * @return bool
 */
function slc_contact_form_autop( $autop ) {
	if ( function_exists( 'slc_is_contact_page' ) && slc_is_contact_page() ) {
		return false;
	}

	return $autop;
}

/**
 * Create or update the enquiry form so Flamingo can store submissions.
 */
function slc_sync_contact_form() {
	if ( ! class_exists( 'WPCF7_ContactForm' ) ) {
		return;
	}

	$markup   = slc_contact_form_markup();
	$messages = slc_contact_form_messages();
	$settings = implode(
		"\n",
		array(
			'flamingo_email: "[your-email]"',
			'flamingo_name: "[your-name]"',
			'flamingo_subject: "[enquiry-type] from [your-name]"',
		)
	);
	$attachments = '[resume]';
	$body        = "Enquiry type: [enquiry-type]\nCapability, solution or product: [capability]\nIndustry: [industry]\nSite location: [site-location]\nRequired timeframe: [timeframe]\n\nEnquiry:\n[enquiry]\n\nResume: [resume] (see attached file)\n\nName: [your-name]\nCompany: [company]\nEmail: [your-email]\nPhone: [phone]";
	$hash        = md5( $markup . wp_json_encode( $messages ) . $settings . $attachments . $body );
	if ( get_option( 'slc_contact_form_hash' ) === $hash ) {
		return;
	}

	$form_id = (int) get_option( 'slc_contact_form_id' );
	$form    = $form_id ? WPCF7_ContactForm::get_instance( $form_id ) : null;
	if ( ! $form instanceof WPCF7_ContactForm ) {
		$form = WPCF7_ContactForm::get_template(
			array(
				'title' => 'Contact enquiry',
			)
		);
	}

	$mail = $form->prop( 'mail' );
	if ( ! is_array( $mail ) ) {
		$mail = array();
	}
	$mail['active']             = true;
	$mail['recipient']          = 'hello@streamlineconnect.com.au';
	$mail['sender']             = '[_site_title] <[_site_admin_email]>';
	$mail['subject']            = '[enquiry-type] from [your-name]';
	$mail['additional_headers'] = 'Reply-To: [your-name] <[your-email]>';
	$mail['body']               = $body;
	$mail['attachments']        = $attachments;
	$mail['exclude_blank']      = true;

	$stored = $form->prop( 'messages' );
	if ( ! is_array( $stored ) ) {
		$stored = array();
	}

	$form->set_properties(
		array(
			'form'                => $markup,
			'mail'                => $mail,
			'messages'            => array_merge( $stored, $messages ),
			'additional_settings' => $settings,
		)
	);
	$form->save();

	update_option( 'slc_contact_form_id', $form->id(), false );
	update_option( 'slc_contact_form_hash', $hash, false );
}

/**
 * The Contact Form 7 shortcode for this page.
 *
 * @return string
 */
function slc_contact_form_html() {
	$form_id = (int) get_option( 'slc_contact_form_id' );
	if ( ! $form_id ) {
		return '';
	}

	return do_shortcode( '[contact-form-7 id="' . $form_id . '"]' );
}

/**
 * Put the Contact photographs into the image fields when those fields are empty.
 */
function slc_seed_contact_images() {
	if ( '1' === get_option( 'slc_contact_images_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$page = slc_contact_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$assets = array(
		'contact_hero_image'  => array( 'images/contact/hero-mine.jpg', 'Contact hero, aerial mine with tower and solar' ),
		'contact_intro_image' => array( 'images/contact/low-loader.jpg', 'Contact, bulldozer on a low-loader' ),
	);

	$ready = true;
	foreach ( $assets as $field => $asset ) {
		$current = get_field( $field, $page->ID );
		if ( function_exists( 'slc_attachment_exists' ) && slc_attachment_exists( slc_attachment_id( $current ) ) ) {
			continue;
		}
		$id = slc_import_theme_asset( $asset[0], $asset[1] );
		if ( ! $id || ! update_field( $field, $id, $page->ID ) ) {
			$ready = false;
		}
	}

	if ( $ready ) {
		update_option( 'slc_contact_images_seeded', '1', false );
	}
}

/**
 * Bring saved Contact copy in line with the current WIP frame.
 *
 * The introduction sentence is removed. The hero photograph stays.
 * Runs once.
 */
function slc_apply_contact_wip_frame() {
	if ( '1' === get_option( 'slc_contact_wip_frame' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) ) {
		return;
	}

	$page = slc_contact_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$id = $page->ID;
	slc_replace_saved_copy( $id, 'contact_standfirst', 'Whether you’re planning a project, contacting us as a supplier or making a general enquiry, you can reach Streamline here. Early project briefs are welcome.', 'Whether you have a project to discuss, want to work for us, are contacting us as a supplier or have a general enquiry, get in touch with the Streamline team.' );
	slc_replace_saved_copy( $id, 'contact_intro_heading', 'Let’s talk about the job', 'Get in touch' );

	if ( function_exists( 'acf_get_field' ) && function_exists( 'acf_delete_field' ) ) {
		$field = acf_get_field( 'contact_intro_body' );
		if ( is_array( $field ) && ! empty( $field['ID'] ) ) {
			acf_delete_field( $field['ID'] );
		}
	}

	update_option( 'slc_contact_wip_frame', '1', false );
}

/**
 * Use the frame photograph beside the enquiry form.
 *
 * Swaps the saved image only while it still points at the truck photograph.
 * Runs once.
 */
function slc_apply_contact_intro_photo() {
	if ( '1' === get_option( 'slc_contact_intro_photo' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_import_theme_asset' ) ) {
		return;
	}

	$page = slc_contact_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$id       = $page->ID;
	$previous = (int) slc_import_theme_asset( 'images/contact/enquiry.jpg', 'Contact, truck crane beside a solar-powered container' );
	$next     = (int) slc_import_theme_asset( 'images/contact/low-loader.jpg', 'Contact, bulldozer on a low-loader' );
	$current  = (int) get_post_meta( $id, 'contact_intro_image', true );
	if ( $previous && $next && $current === $previous ) {
		update_field( 'contact_intro_image', $next, $id );
	}

	if ( function_exists( 'slc_replace_saved_copy' ) ) {
		slc_replace_saved_copy(
			$id,
			'contact_intro_alt',
			'Streamline truck crane lifting equipment beside a solar-powered site container.',
			'A bulldozer secured on a low-loader on a red dirt road.'
		);
	}

	if ( $next ) {
		update_option( 'slc_contact_intro_photo', '1', false );
	}
}

/**
 * Bring the Contact hero in line with R07.
 *
 * The beside-form photograph already matches. The hero moves only while it
 * still uses the dusk site. Runs once. The thank-you page reads the same field.
 */
function slc_apply_contact_r07() {
	if ( '1' === get_option( 'slc_contact_r07' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) || ! function_exists( 'slc_replace_saved_image' ) ) {
		return;
	}

	$page = slc_contact_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$id = $page->ID;
	slc_replace_saved_copy( $id, 'contact_hero_alt', 'Communications tower and site buildings on red earth at dusk.', 'An aerial view of a red mine, with a communications tower and solar cabinets on the right.' );
	slc_replace_saved_image( $id, 'contact_hero_image', 'images/contact/hero.png', 'images/contact/hero-mine.jpg', 'Contact hero, aerial mine with tower and solar' );

	update_option( 'slc_contact_r07', '1', false );
}

/**
 * Make Company and Phone required, and drop Optional and Required from the labels.
 *
 * A red asterisk marks each required field. The saved label is replaced only
 * while it still has the previous wording. Runs once.
 */
function slc_apply_contact_required() {
	if ( '1' === get_option( 'slc_contact_required' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) ) {
		return;
	}

	$page = slc_contact_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$id     = $page->ID;
	$labels = array(
		array( 'contact_label_type', 'Enquiry type (Required)', 'Enquiry type' ),
		array( 'contact_label_capability', 'Capability, solution or product (Optional)', 'Capability, solution or product' ),
		array( 'contact_label_industry', 'Industry (Optional)', 'Industry' ),
		array( 'contact_label_location', 'Site location (Optional)', 'Site location' ),
		array( 'contact_label_timeframe', 'Required timeframe (Optional)', 'Required timeframe' ),
		array( 'contact_label_enquiry', 'Your enquiry (Required)', 'Your enquiry' ),
		array( 'contact_label_resume', 'Attach your resume (Optional)', 'Attach your resume' ),
		array( 'contact_label_name', 'Name (Required)', 'Name' ),
		array( 'contact_label_company', 'Company (Optional)', 'Company' ),
		array( 'contact_label_email', 'Email (Required)', 'Email' ),
		array( 'contact_label_phone', 'Phone (Optional)', 'Phone' ),
		array( 'contact_label_privacy', 'Privacy consent (Required)', 'Privacy consent' ),
	);
	foreach ( $labels as $row ) {
		slc_replace_saved_copy( $id, $row[0], $row[1], $row[2] );
	}

	update_option( 'slc_contact_required', '1', false );
}
