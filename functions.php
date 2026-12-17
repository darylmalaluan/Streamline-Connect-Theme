<?php
/**
 * Streamline Connect theme setup.
 *
 * @package StreamlineConnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require get_template_directory() . '/inc/helpers.php';
require get_template_directory() . '/inc/content.php';
require get_template_directory() . '/inc/case-study.php';
require get_template_directory() . '/inc/about.php';
require get_template_directory() . '/inc/capabilities.php';
require get_template_directory() . '/inc/story.php';
require get_template_directory() . '/inc/communications.php';
require get_template_directory() . '/inc/facilities.php';
require get_template_directory() . '/inc/data-rooms.php';
require get_template_directory() . '/inc/products.php';
require get_template_directory() . '/inc/modular.php';
require get_template_directory() . '/inc/leadership.php';
require get_template_directory() . '/inc/contact.php';
require get_template_directory() . '/inc/power.php';
require get_template_directory() . '/inc/privacy.php';
require get_template_directory() . '/inc/terms.php';
require get_template_directory() . '/inc/projects.php';
require get_template_directory() . '/inc/locations.php';
require get_template_directory() . '/inc/deliver.php';
require get_template_directory() . '/inc/acf-fields.php';

/**
 * Theme supports and assets.
 */
function slc_setup() {
	load_theme_textdomain( 'streamlineconnect', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array(
			'search-form',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);
}
add_action( 'after_setup_theme', 'slc_setup' );

/**
 * The default page and post banner is the featured image.
 *
 * The box sits above the editor and is named Banner. It is shown only while
 * the Template choice is Default template.
 */
function slc_banner_meta_box( $post_type ) {
	if ( ! in_array( $post_type, array( 'page', 'post' ), true ) ) {
		return;
	}

	$post_id = isset( $GLOBALS['post'] ) ? (int) $GLOBALS['post']->ID : 0;
	$thumb   = $post_id ? (int) get_post_thumbnail_id( $post_id ) : 0;
	if ( $thumb && ! wp_get_attachment_metadata( $thumb ) && function_exists( 'slc_attachment_exists' ) && slc_attachment_exists( $thumb ) ) {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$file = get_attached_file( $thumb );
		$meta = is_string( $file ) ? wp_generate_attachment_metadata( $thumb, $file ) : array();
		if ( $meta ) {
			wp_update_attachment_metadata( $thumb, $meta );
		}
	}

	remove_meta_box( 'postimagediv', $post_type, 'side' );
	add_meta_box(
		'postimagediv',
		__( 'Banner', 'streamlineconnect' ),
		'post_thumbnail_meta_box',
		$post_type,
		'acf_after_title',
		'high'
	);
}
add_action( 'add_meta_boxes', 'slc_banner_meta_box', 20 );

/**
 * Keep the Banner box above the editor. A saved layout still has it in the sidebar.
 *
 * @param mixed $order Saved column order.
 * @return mixed
 */
function slc_banner_meta_box_order( $order ) {
	if ( ! is_array( $order ) ) {
		return $order;
	}

	foreach ( $order as $context => $ids ) {
		$list = array_values(
			array_filter(
				array_map( 'trim', explode( ',', (string) $ids ) ),
				static function ( $id ) {
					return 'postimagediv' !== $id && '' !== $id;
				}
			)
		);
		$order[ $context ] = implode( ',', $list );
	}

	$after                    = isset( $order['acf_after_title'] ) ? $order['acf_after_title'] : '';
	$order['acf_after_title'] = 'postimagediv' . ( '' !== $after ? ',' . $after : '' );

	return $order;
}
add_filter( 'get_user_option_meta-box-order_page', 'slc_banner_meta_box_order' );
add_filter( 'get_user_option_meta-box-order_post', 'slc_banner_meta_box_order' );

/**
 * Tell the editor that the featured image is the hero banner.
 *
 * @param string $content Featured image field markup.
 * @param int    $post_id Post id.
 * @return string
 */
function slc_banner_thumbnail_html( $content, $post_id ) {
	$post_type = get_post_type( $post_id );
	if ( ! in_array( $post_type, array( 'page', 'post' ), true ) ) {
		return $content;
	}

	$content = str_replace(
		array( 'Set featured image', 'Remove featured image' ),
		array( 'Set banner image', 'Remove banner image' ),
		$content
	);

	return $content . '<p class="description">' . esc_html__( 'This photograph is the hero banner.', 'streamlineconnect' ) . '</p>';
}
add_filter( 'admin_post_thumbnail_html', 'slc_banner_thumbnail_html', 10, 2 );

/**
 * Whether this edit screen is a page or a post.
 *
 * @return bool
 */
function slc_banner_edit_screen() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	return $screen
		&& in_array( $screen->base, array( 'post', 'post-new' ), true )
		&& in_array( $screen->post_type, array( 'page', 'post' ), true );
}

/**
 * Saved template is the default one when the slug is empty.
 *
 * @param int $post_id Post id.
 * @return bool
 */
function slc_banner_template_is_default( $post_id ) {
	$template = $post_id ? (string) get_page_template_slug( $post_id ) : '';

	return '' === $template || 'default' === $template;
}

/**
 * Mark the edit screen so the Banner box can follow the Template choice.
 *
 * @param string $classes Admin body classes.
 * @return string
 */
function slc_banner_admin_class( $classes ) {
	if ( ! slc_banner_edit_screen() ) {
		return $classes;
	}

	$post_id = isset( $_GET['post'] ) ? (int) $_GET['post'] : 0;
	$on      = slc_banner_template_is_default( $post_id );

	return $classes . ( $on ? ' slc-banner-on' : ' slc-banner-off' );
}
add_filter( 'admin_body_class', 'slc_banner_admin_class' );

/**
 * Leave the Banner box out of ACF's hide list. This screen decides when it shows.
 *
 * @param string $style Hide rules for the current field group.
 * @return string
 */
function slc_banner_field_group_style( $style ) {
	if ( ! is_string( $style ) || false === strpos( $style, 'postimagediv' ) ) {
		return $style;
	}

	$parts     = explode( '{', $style, 2 );
	$selectors = array_filter(
		array_map( 'trim', explode( ',', $parts[0] ) ),
		static function ( $selector ) {
			return false === strpos( $selector, 'postimagediv' );
		}
	);
	if ( ! $selectors ) {
		return '';
	}

	$rest = isset( $parts[1] ) ? '{' . $parts[1] : '';

	return implode( ', ', $selectors ) . ' ' . $rest;
}
add_filter( 'acf/get_field_group_style', 'slc_banner_field_group_style' );

/**
 * Show the Banner box and its Screen Options row only for the Default template.
 */
function slc_banner_editor_assets() {
	if ( ! slc_banner_edit_screen() ) {
		return;
	}

	$css = 'body.slc-banner-off #postimagediv,'
		. 'body.slc-banner-off #screen-meta label[for="postimagediv-hide"]{display:none !important;}';
	wp_register_style( 'slc-banner-editor', false, array(), '1' );
	wp_enqueue_style( 'slc-banner-editor' );
	wp_add_inline_style( 'slc-banner-editor', $css );

	$js = 'document.addEventListener("change",function(event){'
		. 'if(!event.target||event.target.id!=="page_template"){return;}'
		. 'var on=!event.target.value||event.target.value==="default";'
		. 'document.body.classList.toggle("slc-banner-on",on);'
		. 'document.body.classList.toggle("slc-banner-off",!on);'
		. '});';
	wp_register_script( 'slc-banner-editor', false, array(), '1', true );
	wp_enqueue_script( 'slc-banner-editor' );
	wp_add_inline_script( 'slc-banner-editor', $js );
}
add_action( 'admin_enqueue_scripts', 'slc_banner_editor_assets' );

add_filter( 'use_block_editor_for_post', '__return_false', 100 );
add_filter( 'use_block_editor_for_post_type', '__return_false', 100 );
add_filter( 'use_widgets_block_editor', '__return_false' );
add_filter( 'gutenberg_use_widgets_block_editor', '__return_false' );

/**
 * This theme does not render blocks, so the block library stays off the front.
 */
function slc_disable_block_assets() {
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'wp-block-library-theme' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}
add_action( 'wp_enqueue_scripts', 'slc_disable_block_assets', 100 );

/**
 * Styles and the menu script.
 */
function slc_assets() {
	$css = get_theme_file_path( 'assets/css/theme.css' );
	$js  = get_theme_file_path( 'assets/js/theme.js' );

	wp_enqueue_style(
		'slc-fonts',
		'https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'slc-theme',
		get_theme_file_uri( 'assets/css/theme.css' ),
		array( 'slc-fonts' ),
		file_exists( $css ) ? (string) filemtime( $css ) : '1.0.0'
	);

	wp_enqueue_script(
		'slc-theme',
		get_theme_file_uri( 'assets/js/theme.js' ),
		array(),
		file_exists( $js ) ? (string) filemtime( $js ) : '1.0.0',
		true
	);

	if ( is_page( 'about' ) || is_page_template( 'page-about.php' ) ) {
		$about_css = get_theme_file_path( 'assets/css/about.css' );
		$about_js = get_theme_file_path( 'assets/js/about.js' );
		wp_enqueue_style(
			'slc-about',
			get_theme_file_uri( 'assets/css/about.css' ),
			array( 'slc-theme' ),
			file_exists( $about_css ) ? (string) filemtime( $about_css ) : '1.0.0'
		);
		wp_enqueue_script(
			'slc-about',
			get_theme_file_uri( 'assets/js/about.js' ),
			array(),
			file_exists( $about_js ) ? (string) filemtime( $about_js ) : '1.0.0',
			true
		);
	}

	if ( is_page( 'products' ) || is_page_template( 'page-products.php' ) ) {
		$products_css = get_theme_file_path( 'assets/css/products.css' );
		wp_enqueue_style(
			'slc-products',
			get_theme_file_uri( 'assets/css/products.css' ),
			array( 'slc-theme' ),
			file_exists( $products_css ) ? (string) filemtime( $products_css ) : '1.0.0'
		);
	}

	if ( is_page( 'capabilities' ) || is_page_template( 'page-capabilities.php' ) ) {
		$capabilities_css = get_theme_file_path( 'assets/css/capabilities.css' );
		wp_enqueue_style(
			'slc-capabilities',
			get_theme_file_uri( 'assets/css/capabilities.css' ),
			array( 'slc-theme' ),
			file_exists( $capabilities_css ) ? (string) filemtime( $capabilities_css ) : '1.0.0'
		);
	}

	if ( is_page( 'our-story' ) || is_page_template( 'page-our-story.php' ) ) {
		$story_css = get_theme_file_path( 'assets/css/our-story.css' );
		wp_enqueue_style(
			'slc-story',
			get_theme_file_uri( 'assets/css/our-story.css' ),
			array( 'slc-theme' ),
			file_exists( $story_css ) ? (string) filemtime( $story_css ) : '1.0.0'
		);
	}

	if ( is_page( 'communications-infrastructure' ) || is_page_template( 'page-communications.php' ) ) {
		$comms_css   = get_theme_file_path( 'assets/css/communications.css' );
		$modular_css = get_theme_file_path( 'assets/css/modular.css' );
		$modular_js  = get_theme_file_path( 'assets/js/modular.js' );
		wp_enqueue_style(
			'slc-communications',
			get_theme_file_uri( 'assets/css/communications.css' ),
			array( 'slc-theme' ),
			file_exists( $comms_css ) ? (string) filemtime( $comms_css ) : '1.0.0'
		);
		wp_enqueue_style(
			'slc-modular',
			get_theme_file_uri( 'assets/css/modular.css' ),
			array( 'slc-communications' ),
			file_exists( $modular_css ) ? (string) filemtime( $modular_css ) : '1.0.0'
		);
		wp_enqueue_script(
			'slc-modular',
			get_theme_file_uri( 'assets/js/modular.js' ),
			array(),
			file_exists( $modular_js ) ? (string) filemtime( $modular_js ) : '1.0.0',
			true
		);
	}

	if ( is_page( 'facilities' ) || is_page_template( 'page-facilities.php' ) ) {
		$facilities_css = get_theme_file_path( 'assets/css/facilities.css' );
		wp_enqueue_style(
			'slc-facilities',
			get_theme_file_uri( 'assets/css/facilities.css' ),
			array( 'slc-theme' ),
			file_exists( $facilities_css ) ? (string) filemtime( $facilities_css ) : '1.0.0'
		);
	}

	if ( is_page( 'data-rooms' ) || is_page_template( 'page-data-rooms.php' ) ) {
		$data_rooms_css = get_theme_file_path( 'assets/css/data-rooms.css' );
		wp_enqueue_style(
			'slc-data-rooms',
			get_theme_file_uri( 'assets/css/data-rooms.css' ),
			array( 'slc-theme' ),
			file_exists( $data_rooms_css ) ? (string) filemtime( $data_rooms_css ) : '1.0.0'
		);
	}

	if ( is_page( 'modular-infrastructure' ) || is_page_template( 'page-modular.php' ) ) {
		$modular_css = get_theme_file_path( 'assets/css/modular.css' );
		$modular_js  = get_theme_file_path( 'assets/js/modular.js' );
		wp_enqueue_style(
			'slc-modular',
			get_theme_file_uri( 'assets/css/modular.css' ),
			array( 'slc-theme' ),
			file_exists( $modular_css ) ? (string) filemtime( $modular_css ) : '1.0.0'
		);
		wp_enqueue_script(
			'slc-modular',
			get_theme_file_uri( 'assets/js/modular.js' ),
			array(),
			file_exists( $modular_js ) ? (string) filemtime( $modular_js ) : '1.0.0',
			true
		);
	}

	if ( is_page( 'terms' ) || is_page_template( 'page-terms.php' ) ) {
		$terms_css = get_theme_file_path( 'assets/css/terms.css' );
		$terms_js  = get_theme_file_path( 'assets/js/privacy.js' );
		wp_enqueue_style(
			'slc-terms',
			get_theme_file_uri( 'assets/css/terms.css' ),
			array( 'slc-theme' ),
			file_exists( $terms_css ) ? (string) filemtime( $terms_css ) : '1.0.0'
		);
		wp_enqueue_script(
			'slc-terms',
			get_theme_file_uri( 'assets/js/privacy.js' ),
			array(),
			file_exists( $terms_js ) ? (string) filemtime( $terms_js ) : '1.0.0',
			true
		);
	}

	if ( is_page( 'privacy-policy' ) || is_page_template( 'page-privacy-policy.php' ) ) {
		$privacy_css = get_theme_file_path( 'assets/css/privacy.css' );
		$privacy_js  = get_theme_file_path( 'assets/js/privacy.js' );
		wp_enqueue_style(
			'slc-privacy',
			get_theme_file_uri( 'assets/css/privacy.css' ),
			array( 'slc-theme' ),
			file_exists( $privacy_css ) ? (string) filemtime( $privacy_css ) : '1.0.0'
		);
		wp_enqueue_script(
			'slc-privacy',
			get_theme_file_uri( 'assets/js/privacy.js' ),
			array(),
			file_exists( $privacy_js ) ? (string) filemtime( $privacy_js ) : '1.0.0',
			true
		);
	}

	if ( is_page( 'power-and-energy' ) || is_page_template( 'page-power.php' ) ) {
		$power_css = get_theme_file_path( 'assets/css/power.css' );
		wp_enqueue_style(
			'slc-power',
			get_theme_file_uri( 'assets/css/power.css' ),
			array( 'slc-theme' ),
			file_exists( $power_css ) ? (string) filemtime( $power_css ) : '1.0.0'
		);
	}

	if ( is_page( 'projects' ) || is_page_template( 'page-projects.php' ) || is_singular( 'project' ) ) {
		$projects_css = get_theme_file_path( 'assets/css/projects.css' );
		wp_enqueue_style(
			'slc-projects',
			get_theme_file_uri( 'assets/css/projects.css' ),
			array( 'slc-theme' ),
			file_exists( $projects_css ) ? (string) filemtime( $projects_css ) : '1.0.0'
		);
	}

	if ( is_page( 'projects' ) || is_page_template( 'page-projects.php' ) ) {
		$projects_js = get_theme_file_path( 'assets/js/projects.js' );
		wp_enqueue_script(
			'slc-projects',
			get_theme_file_uri( 'assets/js/projects.js' ),
			array(),
			file_exists( $projects_js ) ? (string) filemtime( $projects_js ) : '1.0.0',
			true
		);
	}

	if ( is_singular( 'project' ) ) {
		$project_lightbox_js = get_theme_file_path( 'assets/js/project-lightbox.js' );
		wp_enqueue_script(
			'slc-project-lightbox',
			get_theme_file_uri( 'assets/js/project-lightbox.js' ),
			array(),
			file_exists( $project_lightbox_js ) ? (string) filemtime( $project_lightbox_js ) : '1.0.0',
			true
		);
	}

	$contact_view = is_page( 'contact' ) || is_page_template( 'page-contact.php' );
	$thanks_view  = is_page( 'thank-you' ) || is_page_template( 'page-thank-you.php' );
	if ( $contact_view || $thanks_view ) {
		$contact_css = get_theme_file_path( 'assets/css/contact.css' );
		wp_enqueue_style(
			'slc-contact',
			get_theme_file_uri( 'assets/css/contact.css' ),
			array( 'slc-theme' ),
			file_exists( $contact_css ) ? (string) filemtime( $contact_css ) : '1.0.0'
		);
	}
	if ( $contact_view ) {
		$contact_js = get_theme_file_path( 'assets/js/contact.js' );
		wp_enqueue_script(
			'slc-contact',
			get_theme_file_uri( 'assets/js/contact.js' ),
			array(),
			file_exists( $contact_js ) ? (string) filemtime( $contact_js ) : '1.0.0',
			true
		);
	}

	if ( is_page( 'locations' ) || is_page_template( 'page-locations.php' ) ) {
		$locations_css = get_theme_file_path( 'assets/css/locations.css' );
		wp_enqueue_style(
			'slc-locations',
			get_theme_file_uri( 'assets/css/locations.css' ),
			array( 'slc-theme' ),
			file_exists( $locations_css ) ? (string) filemtime( $locations_css ) : '1.0.0'
		);
	}

	if ( is_page( 'how-we-deliver' ) || is_page_template( 'page-how-we-deliver.php' ) ) {
		$deliver_css = get_theme_file_path( 'assets/css/deliver.css' );
		wp_enqueue_style(
			'slc-deliver',
			get_theme_file_uri( 'assets/css/deliver.css' ),
			array( 'slc-theme' ),
			file_exists( $deliver_css ) ? (string) filemtime( $deliver_css ) : '1.0.0'
		);
	}

	if ( is_page( 'leadership' ) || is_page_template( 'page-leadership.php' ) ) {
		$leadership_css = get_theme_file_path( 'assets/css/leadership.css' );
		$leadership_js  = get_theme_file_path( 'assets/js/leadership.js' );
		wp_enqueue_style(
			'slc-leadership',
			get_theme_file_uri( 'assets/css/leadership.css' ),
			array( 'slc-theme' ),
			file_exists( $leadership_css ) ? (string) filemtime( $leadership_css ) : '1.0.0'
		);
		wp_enqueue_script(
			'slc-leadership',
			get_theme_file_uri( 'assets/js/leadership.js' ),
			array(),
			file_exists( $leadership_js ) ? (string) filemtime( $leadership_js ) : '1.0.0',
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'slc_assets' );

/**
 * The Contact page uses the theme form styles instead of the Contact Form 7 stylesheet.
 */
function slc_dequeue_contact_form_styles() {
	if ( function_exists( 'slc_is_contact_page' ) && slc_is_contact_page() ) {
		wp_dequeue_style( 'contact-form-7' );
	}
}
add_action( 'wp_enqueue_scripts', 'slc_dequeue_contact_form_styles', 100 );

/**
 * Create the pages Home links to, once an editor is present.
 */
function slc_ensure_page( $title, $slug, $content, $parent_id = 0 ) {
	$path = $slug;

	if ( $parent_id ) {
		$parent = get_post( $parent_id );
		if ( $parent instanceof WP_Post ) {
			$path = $parent->post_name . '/' . $slug;
		}
	}

	$existing = get_page_by_path( $path );
	if ( $existing instanceof WP_Post ) {
		wp_update_post(
			array(
				'ID'           => $existing->ID,
				'post_title'   => $title,
				'post_parent'  => $parent_id,
				'post_content' => $content,
				'post_status'  => 'publish',
			)
		);
		return (int) $existing->ID;
	}

	$created = wp_insert_post(
		array(
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_status'  => 'publish',
			'post_type'    => 'page',
			'post_parent'  => $parent_id,
			'post_content' => $content,
		),
		true
	);

	if ( is_wp_error( $created ) ) {
		return 0;
	}

	return (int) $created;
}

/**
 * Publish the approved sitemap and remove every other page.
 */
function slc_section_html( $sections ) {
	$html = '';
	foreach ( $sections as $id => $label ) {
		$html .= '<h2 id="' . esc_attr( $id ) . '">' . esc_html( $label ) . '</h2>';
	}
	return $html;
}

/**
 * Publish the approved sitemap and remove every other page.
 */
function slc_create_pages() {
	if ( '3' === get_option( 'slc_content_version' ) ) {
		return;
	}

	$can_publish = current_user_can( 'publish_pages' ) || ( defined( 'WP_CLI' ) && WP_CLI );
	if ( ! $can_publish ) {
		return;
	}

	$home = (int) get_option( 'page_on_front' );
	if ( ! $home ) {
		$existing = get_page_by_path( 'home' );
		$home     = $existing instanceof WP_Post ? (int) $existing->ID : slc_ensure_page( 'Home', 'home', '' );
	}
	if ( $home ) {
		wp_update_post(
			array(
				'ID'         => $home,
				'post_title' => 'Home',
				'post_name'  => 'home',
			)
		);
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home );
	}

	$keep = array( $home );

	$capabilities = slc_ensure_page( 'Capabilities', 'capabilities', '<p>' . esc_html__( 'Streamline Connect delivers communications networks, power systems and modular facilities using its own crews, specialist plant and manufacturing capability.', 'streamlineconnect' ) . '</p>' );
	$keep[]       = $capabilities;
	$keep[]       = slc_ensure_page( 'Communications Infrastructure', 'communications-infrastructure', slc_section_html( array( 'fibre_networks' => 'Fibre Networks', 'wireless_infrastructure' => 'Wireless Infrastructure', 'communications_power' => 'Communications Power', 'network_installation_and_integration' => 'Network Installation & Integration', 'communications_facilities' => 'Communications Facilities' ) ), $capabilities );
	$keep[]       = slc_ensure_page( 'Modular Infrastructure', 'modular-infrastructure', '<p>' . esc_html__( 'Data Rooms for communications and IT equipment, and Facilities for project crews, designed and manufactured by Streamline.', 'streamlineconnect' ) . '</p>' . slc_section_html( array( 'design_manufacturing_and_delivery' => 'Design, manufacturing and delivery capability', 'data_rooms' => 'Data Rooms', 'facilities' => 'Facilities' ) ), $capabilities );
	$keep[]       = slc_ensure_page( 'Power and Energy', 'power-and-energy', slc_section_html( array( 'electrical_infrastructure' => 'Electrical Infrastructure', 'remote_power' => 'Remote & Hybrid Power', 'integrated_power_systems' => 'Integrated Power Systems', 'zero_emission_rooms' => 'Zero Emission Rooms' ) ), $capabilities );

	$products = slc_ensure_page( 'Products', 'products', '<p>' . esc_html__( 'Data Rooms for communications and IT equipment, and Facilities for project crews, designed and manufactured by Streamline.', 'streamlineconnect' ) . '</p>' );
	$keep[]   = $products;
	$keep[]   = slc_ensure_page( 'Data Rooms', 'data-rooms', slc_section_html( array( 'communication_equipment_rooms' => 'Communication Equipment Rooms', 'modular_data_centres' => 'Modular Data Centres' ) ), $products );
	$keep[]   = slc_ensure_page( 'Facilities', 'facilities', slc_section_html( array( 'zer' => 'ZER' ) ), $products );

	$about = slc_ensure_page( 'About', 'about', '<p>' . esc_html__( 'Our fibre and underground construction roots go back to Streamline Underground Services in 1996.', 'streamlineconnect' ) . '</p>' );
	$keep[] = $about;
	$keep[] = slc_ensure_page( 'Our Story', 'our-story', slc_section_html( array( 'about' => 'About', 'our_story' => 'Our Story' ) ), $about );
	$keep[] = slc_ensure_page( 'Leadership', 'leadership', slc_section_html( array( 'management' => 'Management', 'team_capabilities' => 'Team Capabilities' ) ), $about );

	$contact = slc_ensure_page( 'Contact', 'contact', '<p>' . esc_html__( 'Tell us what you\'re planning, where the site is and the programme you\'re working on.', 'streamlineconnect' ) . '</p><p><a href="mailto:hello@streamlineconnect.com.au">hello@streamlineconnect.com.au</a></p><p>' . esc_html__( 'Perth, Western Australia', 'streamlineconnect' ) . '</p>' );
	$keep[]  = $contact;
	$keep[]  = slc_ensure_page( 'Locations', 'locations', '<p>' . esc_html__( 'Perth, Western Australia', 'streamlineconnect' ) . '</p>', $contact );

	$projects = slc_ensure_page( 'Projects', 'projects', '<p>' . esc_html__( 'Clients keep our teams on between scopes and talk to us early about their next project.', 'streamlineconnect' ) . '</p>' );
	$keep[]   = $projects;
	$keep[]   = slc_ensure_page( 'Industries', 'industries', '', $projects );

	$keep[] = slc_ensure_page( 'Privacy Policy', 'privacy-policy', '<p>' . esc_html__( 'Privacy information for Streamline Connect Pty Ltd will be published here.', 'streamlineconnect' ) . '</p>' );

	$keep = array_filter( array_map( 'intval', $keep ) );
	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	foreach ( $pages as $page_id ) {
		if ( ! in_array( (int) $page_id, $keep, true ) ) {
			wp_delete_post( (int) $page_id, true );
		}
	}

	update_option( 'slc_content_version', '3' );
	flush_rewrite_rules( false );
}
add_action( 'init', 'slc_create_pages', 20 );
add_action( 'init', 'slc_retire_how_we_deliver_page', 26 );

/**
 * The old How We Deliver stub was removed once. The published page uses
 * page-how-we-deliver.php and must stay. Leave slc_how_we_deliver_page at removed.
 */
function slc_retire_how_we_deliver_page() {
	if ( 'removed' === get_option( 'slc_how_we_deliver_page' ) ) {
		return;
	}

	$page = get_page_by_path( 'about/how-we-deliver' );
	if ( $page instanceof WP_Post && 'page-how-we-deliver.php' === get_page_template_slug( $page->ID ) ) {
		update_option( 'slc_how_we_deliver_page', 'removed', false );
		return;
	}

	if ( ! $page instanceof WP_Post ) {
		$page = get_page_by_path( 'how-we-deliver' );
	}
	if ( $page instanceof WP_Post && 'trash' !== $page->post_status ) {
		wp_trash_post( $page->ID );
	}

	global $wpdb;
	$rows = $wpdb->get_results( "SELECT meta_id, meta_value FROM {$wpdb->postmeta} WHERE meta_value LIKE '%/about/how-we-deliver%'" );
	foreach ( $rows as $row ) {
		$next = preg_replace( '#/about/how-we-deliver/?(\#[^"\'\s<]*)?#', '/home/#how_we_deliver', (string) $row->meta_value );
		if ( ! is_string( $next ) || $next === $row->meta_value ) {
			continue;
		}
		$wpdb->update(
			$wpdb->postmeta,
			array( 'meta_value' => $next ),
			array( 'meta_id' => (int) $row->meta_id ),
			array( '%s' ),
			array( '%d' )
		);
	}

	update_option( 'slc_how_we_deliver_page', 'removed', false );
}
add_action( 'init', 'slc_ensure_legal_pages', 21 );
add_action( 'init', 'slc_publish_under_construction_front', 30 );

/**
 * Publish Terms and Accessibility when the footer links have no page yet.
 */
function slc_ensure_legal_pages() {
	$pages = array(
		'terms'         => __( 'Terms', 'streamlineconnect' ),
		'accessibility' => __( 'Accessibility', 'streamlineconnect' ),
	);

	foreach ( $pages as $slug => $title ) {
		if ( get_page_by_path( $slug ) instanceof WP_Post ) {
			continue;
		}
		slc_ensure_page( $title, $slug, '<p>' . esc_html( $title ) . '</p>' );
	}
}

/**
 * Whether this page uses the under-construction template.
 *
 * @param int $post_id Page id. Defaults to the queried page.
 * @return bool
 */
function slc_is_under_construction_page( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_queried_object_id();
	return $post_id && 'page-under-construction.php' === get_page_template_slug( $post_id );
}

/**
 * Publish the under-construction page once and show it at the front.
 * The Home page and its template stay in place for when this is turned off.
 */
function slc_publish_under_construction_front() {
	if ( '1' === get_option( 'slc_under_construction_front' ) ) {
		return;
	}

	$page = get_page_by_path( 'under-construction' );
	if ( $page instanceof WP_Post ) {
		$page_id = (int) $page->ID;
	} else {
		$created = wp_insert_post(
			array(
				'post_title'  => 'Under Construction',
				'post_name'   => 'under-construction',
				'post_status' => 'publish',
				'post_type'   => 'page',
			),
			true
		);
		if ( is_wp_error( $created ) || ! $created ) {
			return;
		}
		$page_id = (int) $created;
	}

	update_post_meta( $page_id, '_wp_page_template', 'page-under-construction.php' );
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $page_id );
	update_option( 'slc_under_construction_front', '1', false );
}

/**
 * Keep the designed Home page on its own template while the front page is temporary.
 */
function slc_keep_home_template() {
	if ( '1' === get_option( 'slc_home_template' ) ) {
		return;
	}

	$home = get_page_by_path( 'home' );
	if ( ! $home instanceof WP_Post ) {
		return;
	}

	update_post_meta( $home->ID, '_wp_page_template', 'page-home.php' );
	update_option( 'slc_home_template', '1', false );
}
add_action( 'init', 'slc_keep_home_template', 31 );

/**
 * The Home template uses the same header treatment as the site front.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function slc_home_body_class( $classes ) {
	if ( is_page_template( 'page-home.php' ) && ! in_array( 'home', $classes, true ) ) {
		$classes[] = 'home';
	}

	return $classes;
}
add_filter( 'body_class', 'slc_home_body_class' );

/**
 * Put the prepared titles and descriptions into Yoast on the pages that match.
 *
 * How We Deliver has no page. Locations is still a stub, so it is left alone.
 * A field is filled only while its Yoast title is empty. Runs once Yoast is active.
 */
function slc_apply_yoast_meta() {
	if ( '1' === get_option( 'slc_yoast_meta' ) || ! class_exists( 'WPSEO_Meta' ) ) {
		return;
	}

	$pages = array(
		'home'                                      => array(
			'Critical Infrastructure Delivery | Streamline Connect',
			'Communications networks, power systems and modular facilities, with civil construction and technical capability from Streamline Connect.',
		),
		'capabilities'                              => array(
			'Infrastructure Capabilities | Streamline Connect',
			'Explore Streamline Connect’s communications infrastructure, modular infrastructure and power and energy capabilities for remote and operational environments.',
		),
		'capabilities/communications-infrastructure' => array(
			'Communications Infrastructure | Streamline Connect',
			'Fibre, wireless and critical communications infrastructure, with specialist civil construction, network installation and commissioning.',
		),
		'capabilities/power-and-energy'             => array(
			'Power & Energy Infrastructure | Streamline Connect',
			'Electrical infrastructure, solar and hybrid energy, remote power and monitoring for communications networks, facilities and operational sites.',
		),
		'capabilities/modular-infrastructure'       => array(
			'Modular Infrastructure | Streamline Connect',
			'Explore Zero Emission Rooms, Communication Equipment Rooms, Modular Data Centres, custom modular buildings and electrical switchrooms from Streamline Connect.',
		),
		'products/facilities'                       => array(
			'Modular Site Facilities | Streamline Connect',
			'Modular site offices, crib rooms, ablution facilities and Zero Emission Rooms, with off-grid and grid-connected options manufactured in Western Australia.',
		),
		'about'                                     => array(
			'About Streamline Connect | Critical Infrastructure',
			'Learn about Streamline Connect, our people, origins and approach to delivering communications, power and modular infrastructure.',
		),
		'about/our-story'                           => array(
			'Our Story | Streamline Connect',
			'Read how Streamline Connect developed from its telecommunications heritage into an integrated communications, power and modular infrastructure business.',
		),
		'about/leadership'                          => array(
			'Leadership & Team | Streamline Connect',
			'Meet the leadership team at Streamline Connect and the experienced people responsible for our projects, clients and infrastructure delivery.',
		),
		'projects'                                  => array(
			'Infrastructure Projects | Streamline Connect',
			'Explore Streamline Connect projects across communications, power and modular infrastructure. See how our teams deliver for clients across Australia.',
		),
		'contact'                                   => array(
			'Contact Streamline Connect | Project Enquiries',
			'Contact Streamline Connect to discuss communications, power and modular infrastructure requirements, project locations and delivery timeframes.',
		),
		'privacy-policy'                            => array(
			'Privacy Policy | Streamline Connect',
			'Read Streamline Connect’s Privacy Policy to learn how we collect, use, store and protect personal information, including website enquiries and analytics.',
		),
		'terms'                                     => array(
			'Legal Terms & Company Policies | Streamline Connect',
			'Access Streamline Connect’s Purchase Order Terms and Conditions, Health and Safety Policy, Environmental Policy and Quality Policy as downloadable PDFs.',
		),
	);

	$ready = true;
	foreach ( $pages as $path => $copy ) {
		$page = get_page_by_path( $path );
		if ( ! $page instanceof WP_Post || 'publish' !== $page->post_status ) {
			$ready = false;
			continue;
		}

		if ( '' === (string) get_post_meta( $page->ID, '_yoast_wpseo_title', true ) ) {
			WPSEO_Meta::set_value( 'title', $copy[0], $page->ID );
			WPSEO_Meta::set_value( 'metadesc', $copy[1], $page->ID );
		}

		if ( ! function_exists( 'YoastSEO' ) ) {
			continue;
		}

		$builder    = YoastSEO()->classes->get( \Yoast\WP\SEO\Builders\Indexable_Builder::class );
		$repository = YoastSEO()->classes->get( \Yoast\WP\SEO\Repositories\Indexable_Repository::class );
		$indexable  = $repository->find_by_id_and_type( $page->ID, 'post', false );
		$builder->build_for_id_and_type( $page->ID, 'post', $indexable );
	}

	if ( $ready ) {
		update_option( 'slc_yoast_meta', '1', false );
	}
}
add_action( 'init', 'slc_apply_yoast_meta', 40 );
