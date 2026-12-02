<?php
/**
 * Modular Infrastructure page fields and the copy from the WIP frame.
 *
 * @package StreamlineConnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'slc_prepare_modular_page', 25 );
add_action( 'acf/init', 'slc_seed_modular_images', 40 );

/**
 * The Modular Infrastructure page, under Capabilities.
 *
 * @return WP_Post|null
 */
function slc_modular_page_post() {
	$page = get_page_by_path( 'capabilities/modular-infrastructure' );
	if ( $page instanceof WP_Post ) {
		return $page;
	}

	$page = get_page_by_path( 'modular-infrastructure' );
	return $page instanceof WP_Post ? $page : null;
}

/**
 * Whether a page is Modular Infrastructure.
 *
 * @param int $post_id Page id. Defaults to the queried page.
 * @return bool
 */
function slc_is_modular_page( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_queried_object_id();
	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return false;
	}

	if ( 'page-modular.php' === get_page_template_slug( $post_id ) ) {
		return true;
	}

	return 'modular-infrastructure' === get_post_field( 'post_name', $post_id );
}

/**
 * Use the Modular Infrastructure template so its fields appear in the editor.
 */
function slc_prepare_modular_page() {
	$page = slc_modular_page_post();
	if ( ! $page instanceof WP_Post || 'page-modular.php' === get_page_template_slug( $page->ID ) ) {
		return;
	}

	update_post_meta( $page->ID, '_wp_page_template', 'page-modular.php' );
}

/**
 * Modular Infrastructure fields, in page order.
 *
 * @return array<int, array<string, string>>
 */
function slc_modular_field_catalog() {
	$items = array();
	$add   = function ( $type, $name, $label, $default = '', $toolbar = 'basic', $instructions = '' ) use ( &$items ) {
		$items[] = array(
			'type'         => $type,
			'name'         => $name,
			'label'        => $label,
			'default'      => $default,
			'toolbar'      => $toolbar,
			'plain'        => true,
			'scope'        => 'modular',
			'instructions' => $instructions,
		);
	};

	$add( 'tab', '', 'Modular hero' );
	$add( 'image', 'modular_hero_image', 'Photograph', '', 'basic', 'Modular rooms behind the headline.' );
	$add( 'text', 'modular_hero_alt', 'Photograph description', 'Zero Emission Rooms in front of the Streamline Connect shed.' );
	$add( 'text', 'modular_breadcrumb_home', 'Breadcrumb home', 'Home' );
	$add( 'text', 'modular_breadcrumb_parent', 'Breadcrumb parent', 'Capabilities' );
	$add( 'text', 'modular_breadcrumb_current', 'Breadcrumb current', 'Modular Infrastructure' );
	$add( 'wysiwyg', 'modular_heading', 'Heading', 'Modular Infrastructure', 'inline' );
	$add( 'wysiwyg', 'modular_standfirst', 'Standfirst', 'Streamline Connect designs and manufactures modular facilities for people, communications, computing and electrical infrastructure from our facility in Embleton, Western Australia. We integrate and test the required systems before dispatch, then transport, install and commission the modules on site. Where required, Streamline Connect can also deliver the supporting civil works and service connections, providing a complete end-to-end solution.' );
	$add( 'text', 'modular_jump_label', 'Jump panel label', 'On this page' );
	foreach ( slc_modular_jump_defaults() as $index => $jump ) {
		$add( 'text', 'modular_jump_' . ( $index + 1 ), 'Jump link ' . ( $index + 1 ), $jump['label'] );
	}
	$add( 'text', 'modular_hero_button', 'Hero button', 'Discuss your modular project' );

	$add( 'tab', '', 'Modular panels' );
	foreach ( slc_modular_row_defaults() as $index => $row ) {
		$n = $index + 1;
		$add( 'image', "modular_panel_{$n}_image", $row['title'] . ' photograph' );
		$add( 'text', "modular_panel_{$n}_alt", $row['title'] . ' photograph description', $row['alt'] );
		$add( 'text', "modular_panel_{$n}_title", $row['title'] . ' title', $row['title'] );
		$add( 'wysiwyg', "modular_panel_{$n}_text", $row['title'] . ' text', $row['text'] );
		foreach ( $row['links'] as $link_index => $link ) {
			$link_number = $link_index + 1;
			$add( 'text', "modular_panel_{$n}_link_{$link_number}", $row['title'] . ' link ' . $link_number, $link['label'] );
			$add( 'text', "modular_panel_{$n}_url_{$link_number}", $row['title'] . ' link ' . $link_number . ' URL', $link['url'], 'basic', 'Path or full URL.' );
		}
	}

	$add( 'tab', '', 'Modular Embleton' );
	$add( 'image', 'modular_embleton_image', 'Photograph' );
	$add( 'text', 'modular_embleton_alt', 'Photograph description', 'A welder working inside a modular room at Embleton.' );
	$add( 'wysiwyg', 'modular_embleton_heading', 'Heading', 'Manufactured<br>at Embleton', 'inline' );
	$add( 'wysiwyg', 'modular_embleton_text', 'Text', 'Streamline Connect\'s modular facilities are manufactured, fitted out and integrated at our Embleton facility in Western Australia. From the outset, we consider the internal layout, equipment interfaces, services, access, transport and the connections required at the final site. Where Streamline Connect is delivering the broader package, site preparation and civil works can progress in parallel with off-site manufacturing, including foundations, conduits and service connections. This helps reduce work on site and allows the facility to arrive ready for installation and final connection. Factory inspections and testing allow systems, equipment and interfaces to be verified before dispatch. For technical facilities such as Communication Equipment Rooms and Modular Data Centres, Factory Acceptance Testing can be completed against the agreed requirements before delivery. Streamline Connect then coordinates transport, installation, site connections, testing and commissioning to bring the completed facility into operation.' );
	$add( 'text', 'modular_embleton_link', 'Link label', 'See how we manufacture and deliver' );
	$add( 'text', 'modular_embleton_url', 'Link', '#how_we_deliver', 'basic', 'Path or full URL.' );

	$add( 'tab', '', 'Modular projects' );
	$add( 'wysiwyg', 'modular_projects_heading', 'Heading', 'Modular projects', 'inline' );
	$add( 'wysiwyg', 'modular_projects_intro', 'Intro', 'Explore modular facilities Streamline Connect has delivered for remote operations and critical infrastructure. See the customer requirement, the solution we developed, how it was manufactured and integrated, and how the completed facility was delivered and installed on site.' );
	$add( 'image', 'modular_project_image', 'Photograph' );
	$add( 'text', 'modular_project_alt', 'Photograph description', 'Zero Emission Rooms lined along a red-dirt track at sunset.' );
	$add( 'text', 'modular_project_title', 'Title', 'Rio Tinto rail operations' );
	$add( 'wysiwyg', 'modular_project_summary', 'Summary', 'ZER supplied 20-foot office configurations to support rail operations, providing relocatable infrastructure that meets the changing requirements of regional rail environments.' );
	$add( 'text', 'modular_project_chip_1', 'Chip 1', 'Facilities' );
	$add( 'text', 'modular_project_chip_2', 'Chip 2', 'Power' );
	$add( 'text', 'modular_project_sector', 'Sector', 'Mining and resources' );
	$add( 'text', 'modular_project_client', 'Client', 'Mining operator' );
	$add( 'text', 'modular_project_location', 'Location', 'Pilbara, WA' );
	$add( 'text', 'modular_projects_bar', 'Section button', 'Explore our projects.' );
	$add( 'text', 'modular_projects_url', 'Section button link', '/projects/', 'basic', 'Path or full URL.' );

	$add( 'tab', '', 'Modular enquiry' );
	$add( 'wysiwyg', 'modular_enquiry_heading', 'Heading', 'Tell us about your project', 'inline' );
	$add( 'wysiwyg', 'modular_enquiry_body', 'Body', 'Tell us what infrastructure you’re planning, where the room will operate and what services are already available. We’ll work through the manufacturing requirements and any site works needed for installation.' );
	$add( 'text', 'modular_enquiry_label', 'Button', 'Discuss your project' );

	return $items;
}

/**
 * Hero jump links.
 *
 * @return array<int, array<string, string>>
 */
function slc_modular_jump_defaults() {
	return array(
		array(
			'label' => __( 'Modular facilities', 'streamlineconnect' ),
			'url'   => '#modular_facilities',
		),
		array(
			'label' => __( 'Modular projects', 'streamlineconnect' ),
			'url'   => '#modular_projects',
		),
		array(
			'label' => __( 'How we deliver', 'streamlineconnect' ),
			'url'   => '#how_we_deliver',
		),
		array(
			'label' => __( 'Why Streamline', 'streamlineconnect' ),
			'url'   => '#why_streamline',
		),
	);
}

/**
 * Jump links with saved labels.
 *
 * @return array<int, array<string, string>>
 */
function slc_modular_jumps() {
	$rows = slc_modular_jump_defaults();
	foreach ( $rows as $index => &$row ) {
		$row['label'] = slc_plain( 'modular_jump_' . ( $index + 1 ), $row['label'] );
	}
	unset( $row );

	return $rows;
}

/**
 * The five vertical panels. The first is open.
 *
 * @return array<int, array<string, mixed>>
 */
function slc_modular_row_defaults() {
	return array(
		array(
			'title'  => __( 'Zero Emission Rooms', 'streamlineconnect' ),
			'anchor' => 'zero_emission_rooms',
			'text'   => __( 'Zero Emission Rooms (ZERs) are self-powered, relocatable facilities designed for remote and operational environments. They can be configured as offices, crib rooms, meeting spaces, first aid rooms and other site facilities. Integrated solar, battery storage and intelligent power management can reduce or eliminate the need for permanent mains connections and diesel generators, making these quiet, cool and a comfortable working environment. When requirements change, the modular facilities can also be relocated and redeployed rather than left behind. Explore our dedicated Zero Emission Rooms website for configurations and options.', 'streamlineconnect' ),
			'file'   => 'images/modular/panel-1.jpg',
			'alt'    => __( 'A white Zero Emission Room with rooftop solar panels.', 'streamlineconnect' ),
			'links'  => array(
				array(
					'label' => __( 'Explore Zero Emission Rooms', 'streamlineconnect' ),
					'url'   => '/products/facilities/#explore_our_facilities',
				),
			),
		),
		array(
			'title'  => __( 'Communication Equipment Rooms', 'streamlineconnect' ),
			'anchor' => 'communication_equipment_rooms',
			'text'   => __( 'Communication Equipment Rooms (CERs) house and protect critical fibre, radio, networks and communications equipment across mining, rail, telecommunications and remote infrastructure. Each CER is configured around the equipment and operational requirements, including racks, power, UPS, battery backup, cooling, fire protection, security, monitoring and cable management. Streamline Connect can manufacture and integrate the room off-site and also deliver the associated foundations, conduits, fibre and service connections required to any site.', 'streamlineconnect' ),
			'file'   => 'images/modular/panel-2.png',
			'alt'    => __( 'Communication equipment racks inside a modular room.', 'streamlineconnect' ),
			'links'  => array(
				array(
					'label' => __( 'Explore Communication Equipment Rooms', 'streamlineconnect' ),
					'url'   => '/products/data-rooms/#communication_equipment_rooms',
				),
				array(
					'label' => __( 'Discuss your Communication Equipment Room requirements', 'streamlineconnect' ),
					'url'   => '/contact/?capability=data-rooms',
				),
			),
		),
		array(
			'title'  => __( 'Modular Data Centres', 'streamlineconnect' ),
			'anchor' => 'modular_data_centres',
			'text'   => __( 'Streamline Connect\'s Modular Data Centres are designed around each customer\'s computing and operational requirements. From compact edge facilities to larger modular deployments, solutions can be configured to suit the required capacity, environment and level of resilience. Each facility integrates the required racks, power distribution, UPS and battery backup, cooling, fire protection, security, monitoring and network connectivity into a complete modular solution. Designed to be rugged, reliable and resilient, our modular data centres can support applications in metropolitan, regional and remote environments. Manufacturing, integration and Factory Acceptance Testing are completed at our West Australian facility before delivery, helping reduce site works and simplify final installation and commissioning.', 'streamlineconnect' ),
			'file'   => 'images/modular/panel-3.jpg',
			'alt'    => __( 'A modular data centre on a prepared site.', 'streamlineconnect' ),
			'links'  => array(
				array(
					'label' => __( 'Explore Modular Data Centres', 'streamlineconnect' ),
					'url'   => '/products/data-rooms/#modular_data_centres',
				),
				array(
					'label' => __( 'Discuss your Modular Data Centre project', 'streamlineconnect' ),
					'url'   => '/contact/?capability=modular-infrastructure',
				),
			),
		),
		array(
			'title'  => __( 'Custom Modular Buildings', 'streamlineconnect' ),
			'anchor' => 'custom_modular_buildings',
			'text'   => __( 'Streamline Connect designs and manufactures Custom Modular Buildings around the people, equipment and operational requirements they need to support. Solutions can be based on standard 10-, 20- or 40-foot formats, larger custom modules, or multiple connected modules where additional space or functionality is required. Applications can include grid-connected offices and amenities, control rooms, cable landing stations, workshops, specialist Defence facilities and other operational buildings. We consider layout, services, equipment access, maintainability, transport and site conditions from the outset, so the completed facility is designed for how and where it will actually be used.', 'streamlineconnect' ),
			'file'   => 'images/modular/panel-4.jpg',
			'alt'    => __( 'A custom modular building on a remote site.', 'streamlineconnect' ),
			'links'  => array(
				array(
					'label' => __( 'Discuss your custom modular building', 'streamlineconnect' ),
					'url'   => '/contact/?capability=modular-infrastructure',
				),
			),
		),
		array(
			'title'  => __( 'Switchrooms & Electrical Rooms', 'streamlineconnect' ),
			'anchor' => 'switchrooms_and_electrical_rooms',
			'text'   => __( 'Switchrooms and Electrical Rooms provide a secure, controlled environment for the equipment used to receive, control and distribute electrical power across a site. Streamline Connect designs and manufactures these facilities around switchboards, motor control centres (MCCs), protection and control systems and associated electrical equipment. Each facility is configured around the equipment and operational requirements, including HVAC, fire protection, controls, cable management, access and maintenance clearances. Where required, Streamline Connect can also coordinate equipment integration, factory testing, delivery and installation, together with the supporting civil works and site service connections.', 'streamlineconnect' ),
			'file'   => 'images/modular/panel-5.jpg',
			'alt'    => __( 'A switchroom beside solar panels on a remote site.', 'streamlineconnect' ),
			'links'  => array(
				array(
					'label' => __( 'Discuss your switchroom requirements', 'streamlineconnect' ),
					'url'   => '/contact/?capability=power-and-energy',
				),
			),
		),
	);
}

/**
 * Panels with saved copy. Empty link labels are omitted.
 *
 * @return array<int, array<string, mixed>>
 */
function slc_modular_rows() {
	$rows = slc_modular_row_defaults();
	foreach ( $rows as $index => &$row ) {
		$n            = $index + 1;
		$row['number'] = str_pad( (string) $n, 2, '0', STR_PAD_LEFT );
		$row['image']  = "modular_panel_{$n}_image";
		$row['alt']    = slc_plain( "modular_panel_{$n}_alt", $row['alt'] );
		$row['title']  = slc_plain( "modular_panel_{$n}_title", $row['title'] );
		$row['text']   = slc_rich( "modular_panel_{$n}_text", $row['text'] );
		$links         = array();
		foreach ( $row['links'] as $link_index => $link ) {
			$link_number = $link_index + 1;
			$label       = slc_plain( "modular_panel_{$n}_link_{$link_number}", $link['label'] );
			if ( '' === $label ) {
				continue;
			}
			$fallback = 0 === strpos( $link['url'], '#' ) ? $link['url'] : slc_url( $link['url'] );
			$links[]  = array(
				'label' => $label,
				'url'   => slc_href( "modular_panel_{$n}_url_{$link_number}", $fallback ),
			);
		}
		$row['links'] = $links;
	}
	unset( $row );

	return $rows;
}

/**
 * Put the Figma photographs into the Modular Infrastructure image fields when those fields are empty.
 */
function slc_seed_modular_images() {
	if ( '1' === get_option( 'slc_modular_embleton_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$page = slc_modular_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$assets = array(
		'modular_hero_image'    => array( 'images/modular/hero.jpg', 'Modular Infrastructure hero, Zero Emission Rooms' ),
		'modular_panel_1_image' => array( 'images/modular/panel-1.jpg', 'Modular Infrastructure, Zero Emission Room' ),
		'modular_panel_2_image' => array( 'images/modular/panel-2.png', 'Modular Infrastructure, communication equipment' ),
		'modular_panel_3_image' => array( 'images/modular/panel-3.jpg', 'Modular Infrastructure, modular data centre' ),
		'modular_panel_4_image' => array( 'images/modular/panel-4.jpg', 'Modular Infrastructure, custom modular building' ),
		'modular_panel_5_image' => array( 'images/modular/panel-5.jpg', 'Modular Infrastructure, switchroom and solar' ),
		'modular_embleton_image' => array( 'images/modular/embleton.png', 'Modular Infrastructure, welder at Embleton' ),
		'modular_project_image' => array( 'images/facilities/project.jpg', 'Modular Infrastructure, Pilbara project' ),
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
		update_option( 'slc_modular_embleton_seeded', '1', false );
	}
}
