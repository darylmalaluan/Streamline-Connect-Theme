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
add_action( 'acf/init', 'slc_apply_modular_wip_frame', 43 );
add_action( 'acf/init', 'slc_apply_modular_r07', 44 );
add_action( 'acf/init', 'slc_apply_modular_projects_heading', 45 );
add_action( 'acf/init', 'slc_apply_modular_projects_nav', 46 );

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
	$add( 'wysiwyg', 'modular_standfirst', 'Standfirst', 'Streamline designs, manufactures and delivers modular infrastructure in Western Australia. By bringing design, manufacturing, integration, testing and site delivery together, we provide greater control from concept through to commissioning.' );
	$add( 'text', 'modular_jump_label', 'Jump panel label', 'On this page' );
	foreach ( slc_modular_jump_defaults() as $index => $jump ) {
		$add( 'text', 'modular_jump_' . ( $index + 1 ), 'Jump link ' . ( $index + 1 ), $jump['label'] );
	}

	$add( 'tab', '', 'Modular panels' );
	$add( 'wysiwyg', 'modular_solutions_heading', 'Heading', 'Modular Solutions', 'inline' );
	$add( 'wysiwyg', 'modular_solutions_intro', 'Intro', 'From critical equipment rooms and data centres to remote facilities and electrical infrastructure, our modular solutions are designed, manufactured and tested in Western Australia.' );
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

	$add( 'tab', '', 'Zero Emission Rooms' );
	$add( 'text', 'modular_zer_label', 'Label', 'Zero Emission Rooms' );
	$add( 'wysiwyg', 'modular_zer_heading', 'Heading', 'Off-grid facilities without dependence on<br>diesel generation.', 'inline' );
	$add( 'wysiwyg', 'modular_zer_text', 'Text', 'Developed by Streamline for our own remote operations, Zero Emission Rooms combine modular facilities with solar generation, battery storage and intelligent power management to operate without permanent mains power or a separate diesel generator.

Available across a range of facility configurations, ZER provides a practical off-grid alternative for remote and operational sites.' );
	$add( 'text', 'modular_zer_link', 'Link label', 'Explore Zero Emission Rooms' );
	$add( 'text', 'modular_zer_url', 'Link', '/products/facilities/#explore_our_facilities', 'basic', 'Path or full URL.' );

	$add( 'tab', '', 'Modular Embleton' );
	$add( 'image', 'modular_embleton_image', 'Photograph' );
	$add( 'text', 'modular_embleton_alt', 'Photograph description', 'A welder working inside a modular room at Embleton.' );
	$add( 'wysiwyg', 'modular_embleton_heading', 'Heading', 'Manufacturing', 'inline' );
	$add( 'wysiwyg', 'modular_embleton_text', 'Text', 'Our modular infrastructure is manufactured, fitted out and integrated at our Embleton facility in Western Australia. Completing more work in a controlled environment improves quality, reduces site activity and allows systems to be tested before deployment.

Customers can inspect their solution and participate in Factory Acceptance Testing before shipment. Once tested, Streamline can coordinate transport, installation and commissioning at site where required.' );
	$add( 'text', 'modular_embleton_link', 'Link label', 'See how we manufacture and deliver' );
	$add( 'text', 'modular_embleton_url', 'Link', '/about/how-we-deliver/', 'basic', 'Path or full URL.' );

	$add( 'tab', '', 'Modular projects' );
	$add( 'wysiwyg', 'modular_projects_heading', 'Heading', 'Modular Projects', 'inline' );
	$add( 'wysiwyg', 'modular_projects_intro', 'Intro', 'Explore the modular infrastructure Streamline has delivered for remote operations and critical infrastructure. See the customer requirement, the solution we developed, how it was manufactured and integrated, and how the completed facility was delivered and installed on site.' );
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
	$add( 'wysiwyg', 'modular_enquiry_heading', 'Heading', 'Discuss your facility<br>requirements', 'inline' );
	$add( 'wysiwyg', 'modular_enquiry_body', 'Body', 'Tell us what you need, how many people it needs to support and where it will be used. We’ll help determine the right facility, configuration and power solution for your site.' );
	$add( 'text', 'modular_enquiry_label', 'Button', 'Discuss your requirements' );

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
			'label' => __( 'Modular Solutions', 'streamlineconnect' ),
			'url'   => '#modular_solutions',
		),
		array(
			'label' => __( 'Zero Emission Rooms', 'streamlineconnect' ),
			'url'   => '#zero_emission_rooms',
		),
		array(
			'label' => __( 'Manufacturing', 'streamlineconnect' ),
			'url'   => '#manufacturing',
		),
		array(
			'label' => __( 'Modular Projects', 'streamlineconnect' ),
			'url'   => '#modular_projects',
		),
		array(
			'label' => __( 'How we Deliver', 'streamlineconnect' ),
			'url'   => '#how_we_deliver',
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
			'title'  => __( 'Communication Equipment Rooms', 'streamlineconnect' ),
			'anchor' => 'communication_equipment_rooms',
			'text'   => __( 'Streamline designs and manufactures Communication Equipment Rooms for critical communications and network equipment. Rooms can incorporate power distribution, cooling, fire detection and suppression, security, monitoring and communications systems, integrated and tested before deployment. From remote telecommunications sites to mining, rail and utility networks, each room can be configured around the equipment, site conditions and operational requirements of the project.', 'streamlineconnect' ),
			'file'   => 'images/modular/cer-tower.jpg',
			'alt'    => __( 'A white communications room with a lattice tower behind it.', 'streamlineconnect' ),
			'links'  => array(
				array(
					'label' => __( 'Explore Communication Equipment Rooms', 'streamlineconnect' ),
					'url'   => '/products/data-rooms/#communication_equipment_rooms',
				),
			),
		),
		array(
			'title'  => __( 'Modular Data Centres', 'streamlineconnect' ),
			'anchor' => 'modular_data_centres',
			'text'   => __( 'Streamline manufactures Modular Data Centres for critical IT and data infrastructure, bringing structural, electrical, cooling, fire, security and monitoring systems together within a factory-integrated solution. Facilities can be configured around project-specific capacity, resilience and site requirements, with integration and Factory Acceptance Testing completed before shipment.', 'streamlineconnect' ),
			'file'   => 'images/modular/panel-3.jpg',
			'alt'    => __( 'A cutaway view of a modular data centre with server racks.', 'streamlineconnect' ),
			'links'  => array(
				array(
					'label' => __( 'Explore Modular Data Centres', 'streamlineconnect' ),
					'url'   => '/products/data-rooms/#modular_data_centres',
				),
			),
		),
		array(
			'title'  => __( 'Modular Facilities', 'streamlineconnect' ),
			'anchor' => 'modular_facilities',
			'text'   => __( 'Streamline designs and manufactures modular facilities for project and operational teams, including offices, crib rooms, ablutions, accommodation and customised solutions. Facilities can be supplied for connection to existing site services or configured as Zero Emission Rooms, incorporating solar generation, battery storage and intelligent power management for off-grid operation.', 'streamlineconnect' ),
			'file'   => 'images/modular/facilities-pad.jpg',
			'alt'    => __( 'Modular rooms with external stairs on a gravel pad.', 'streamlineconnect' ),
			'links'  => array(
				array(
					'label' => __( 'Explore Modular Facilities', 'streamlineconnect' ),
					'url'   => '/products/facilities/#explore_our_facilities',
				),
			),
		),
		array(
			'title'  => __( 'Switchrooms & Electrical Rooms', 'streamlineconnect' ),
			'anchor' => 'switchrooms_and_electrical_rooms',
			'text'   => __( 'Streamline designs and manufactures modular switchrooms and electrical rooms to house and protect critical power and electrical equipment. Electrical systems can be installed, integrated and tested within the facility before deployment, reducing site-based work and supporting more efficient installation and commissioning.', 'streamlineconnect' ),
			'file'   => 'images/modular/switchroom-frame.jpg',
			'alt'    => __( 'A modular switchroom raised on a steel frame.', 'streamlineconnect' ),
			'links'  => array(
				array(
					'label' => __( 'Explore Switchrooms & Electrical Rooms', 'streamlineconnect' ),
					'url'   => '/capabilities/power-and-energy/',
				),
			),
		),
		array(
			'title'  => __( 'Custom Modular Solutions', 'streamlineconnect' ),
			'anchor' => 'custom_modular_solutions',
			'text'   => __( 'Not every requirement fits a standard configuration. Streamline can design and manufacture custom modular infrastructure around specific equipment, operational, environmental and site requirements. Our design, manufacturing and integration capabilities allow multiple systems and functions to be brought together within a single deployable solution.', 'streamlineconnect' ),
			'file'   => 'images/modular/custom-solar.jpg',
			'alt'    => __( 'A white Zero Emission Room with rooftop solar panels.', 'streamlineconnect' ),
			'links'  => array(
				array(
					'label' => __( 'Discuss a custom solution', 'streamlineconnect' ),
					'url'   => '/contact/?capability=modular-infrastructure',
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
			$url = slc_href( "modular_panel_{$n}_url_{$link_number}", $fallback );
			if ( ! slc_link_is_live( $url ) ) {
				continue;
			}
			$links[]  = array(
				'label' => $label,
				'url'   => $url,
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
		'modular_panel_1_image' => array( 'images/modular/cer-tower.jpg', 'Modular Infrastructure, communications room and tower' ),
		'modular_panel_2_image' => array( 'images/modular/panel-3.jpg', 'Modular Infrastructure, modular data centre' ),
		'modular_panel_3_image' => array( 'images/modular/facilities-pad.jpg', 'Modular Infrastructure, modular rooms on a gravel pad' ),
		'modular_panel_4_image' => array( 'images/modular/switchroom-frame.jpg', 'Modular Infrastructure, switchroom on a steel frame' ),
		'modular_panel_5_image' => array( 'images/modular/custom-solar.jpg', 'Modular Infrastructure, Zero Emission Room with rooftop solar' ),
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

/**
 * Whether a saved URL is still the previous path.
 *
 * @param string $saved Stored value.
 * @param string $path  Previous path.
 * @return bool
 */
function slc_modular_url_is( $saved, $path ) {
	$saved = function_exists( 'slc_copy_plain' ) ? slc_copy_plain( $saved ) : trim( wp_strip_all_tags( (string) $saved ) );
	$path  = trim( $path );
	if ( '' === $saved || '' === $path ) {
		return false;
	}

	return $saved === $path || ( strlen( $saved ) >= strlen( $path ) && substr( $saved, -strlen( $path ) ) === $path );
}

/**
 * Bring saved Modular Infrastructure copy and photographs in line with the current WIP frame.
 *
 * The five panels change order, so a photograph moves only when it is still the
 * previous theme file for that position. Runs once.
 */
function slc_apply_modular_wip_frame() {
	if ( '1' === get_option( 'slc_modular_wip_frame' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) ) {
		return;
	}

	$page = slc_modular_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$id = $page->ID;
	$copy = array(
		array( 'modular_standfirst', 'Streamline Connect designs and manufactures modular facilities for people, communications, computing and electrical infrastructure from our facility in Embleton, Western Australia. We integrate and test the required systems before dispatch, then transport, install and commission the modules on site. Where required, Streamline Connect can also deliver the supporting civil works and service connections, providing a complete end-to-end solution.', 'Streamline designs, manufactures and delivers modular infrastructure in Western Australia. By bringing design, manufacturing, integration, testing and site delivery together, we provide greater control from concept through to commissioning.' ),
		array( 'modular_jump_1', 'Modular facilities', 'Modular Solutions' ),
		array( 'modular_jump_2', 'Modular projects', 'Zero Emission Rooms' ),
		array( 'modular_jump_3', 'How we deliver', 'Manufacturing' ),
		array( 'modular_jump_4', 'Why Streamline', 'Modular Projects' ),
		array( 'modular_panel_1_title', 'Zero Emission Rooms', 'Communication Equipment Rooms' ),
		array( 'modular_panel_1_text', 'Zero Emission Rooms (ZERs) are self-powered, relocatable facilities designed for remote and operational environments. They can be configured as offices, crib rooms, meeting spaces, first aid rooms and other site facilities. Integrated solar, battery storage and intelligent power management can reduce or eliminate the need for permanent mains connections and diesel generators, making these quiet, cool and a comfortable working environment. When requirements change, the modular facilities can also be relocated and redeployed rather than left behind. Explore our dedicated Zero Emission Rooms website for configurations and options.', 'Streamline designs and manufactures Communication Equipment Rooms for critical communications and network equipment. Rooms can incorporate power distribution, cooling, fire detection and suppression, security, monitoring and communications systems, integrated and tested before deployment. From remote telecommunications sites to mining, rail and utility networks, each room can be configured around the equipment, site conditions and operational requirements of the project.' ),
		array( 'modular_panel_1_alt', 'A white Zero Emission Room with rooftop solar panels.', 'A green communications equipment room on a remote site.' ),
		array( 'modular_panel_1_link_1', 'Explore Zero Emission Rooms', 'Explore Communication Equipment Rooms' ),
		array( 'modular_panel_2_title', 'Communication Equipment Rooms', 'Modular Data Centres' ),
		array( 'modular_panel_2_text', 'Communication Equipment Rooms (CERs) house and protect critical fibre, radio, networks and communications equipment across mining, rail, telecommunications and remote infrastructure. Each CER is configured around the equipment and operational requirements, including racks, power, UPS, battery backup, cooling, fire protection, security, monitoring and cable management. Streamline Connect can manufacture and integrate the room off-site and also deliver the associated foundations, conduits, fibre and service connections required to any site.', 'Streamline manufactures Modular Data Centres for critical IT and data infrastructure, bringing structural, electrical, cooling, fire, security and monitoring systems together within a factory-integrated solution. Facilities can be configured around project-specific capacity, resilience and site requirements, with integration and Factory Acceptance Testing completed before shipment.' ),
		array( 'modular_panel_2_alt', 'Communication equipment racks inside a modular room.', 'A cutaway view of a modular data centre with server racks.' ),
		array( 'modular_panel_2_link_1', 'Explore Communication Equipment Rooms', 'Explore Modular Data Centres' ),
		array( 'modular_panel_3_title', 'Modular Data Centres', 'Modular Facilities' ),
		array( 'modular_panel_3_text', 'Streamline Connect\'s Modular Data Centres are designed around each customer\'s computing and operational requirements. From compact edge facilities to larger modular deployments, solutions can be configured to suit the required capacity, environment and level of resilience. Each facility integrates the required racks, power distribution, UPS and battery backup, cooling, fire protection, security, monitoring and network connectivity into a complete modular solution. Designed to be rugged, reliable and resilient, our modular data centres can support applications in metropolitan, regional and remote environments. Manufacturing, integration and Factory Acceptance Testing are completed at our West Australian facility before delivery, helping reduce site works and simplify final installation and commissioning.', 'Streamline designs and manufactures modular facilities for project and operational teams, including offices, crib rooms, ablutions, accommodation and customised solutions. Facilities can be supplied for connection to existing site services or configured as Zero Emission Rooms, incorporating solar generation, battery storage and intelligent power management for off-grid operation.' ),
		array( 'modular_panel_3_alt', 'A modular data centre on a prepared site.', 'A white Zero Emission Room with rooftop solar panels.' ),
		array( 'modular_panel_3_link_1', 'Explore Modular Data Centres', 'Explore Modular Facilities' ),
		array( 'modular_panel_4_title', 'Custom Modular Buildings', 'Switchrooms & Electrical Rooms' ),
		array( 'modular_panel_4_text', 'Streamline Connect designs and manufactures Custom Modular Buildings around the people, equipment and operational requirements they need to support. Solutions can be based on standard 10-, 20- or 40-foot formats, larger custom modules, or multiple connected modules where additional space or functionality is required. Applications can include grid-connected offices and amenities, control rooms, cable landing stations, workshops, specialist Defence facilities and other operational buildings. We consider layout, services, equipment access, maintainability, transport and site conditions from the outset, so the completed facility is designed for how and where it will actually be used.', 'Streamline designs and manufactures modular switchrooms and electrical rooms to house and protect critical power and electrical equipment. Electrical systems can be installed, integrated and tested within the facility before deployment, reducing site-based work and supporting more efficient installation and commissioning.' ),
		array( 'modular_panel_4_alt', 'A custom modular building on a remote site.', 'A switchroom beside solar panels on a remote site.' ),
		array( 'modular_panel_4_link_1', 'Discuss your custom modular building', 'Explore Switchrooms & Electrical Rooms' ),
		array( 'modular_panel_5_text', 'Switchrooms and Electrical Rooms provide a secure, controlled environment for the equipment used to receive, control and distribute electrical power across a site. Streamline Connect designs and manufactures these facilities around switchboards, motor control centres (MCCs), protection and control systems and associated electrical equipment. Each facility is configured around the equipment and operational requirements, including HVAC, fire protection, controls, cable management, access and maintenance clearances. Where required, Streamline Connect can also coordinate equipment integration, factory testing, delivery and installation, together with the supporting civil works and site service connections.', 'Not every requirement fits a standard configuration. Streamline can design and manufacture custom modular infrastructure around specific equipment, operational, environmental and site requirements. Our design, manufacturing and integration capabilities allow multiple systems and functions to be brought together within a single deployable solution.' ),
		array( 'modular_panel_5_title', 'Switchrooms & Electrical Rooms', 'Custom Modular Solutions' ),
		array( 'modular_panel_5_alt', 'A switchroom beside solar panels on a remote site.', 'Modular buildings on a remote mine site.' ),
		array( 'modular_panel_5_link_1', 'Discuss your switchroom requirements', 'Discuss a custom solution' ),
		array( 'modular_embleton_heading', 'Manufactured<br>at Embleton', 'Manufacturing' ),
		array( 'modular_embleton_text', 'Streamline Connect\'s modular facilities are manufactured, fitted out and integrated at our Embleton facility in Western Australia. From the outset, we consider the internal layout, equipment interfaces, services, access, transport and the connections required at the final site. Where Streamline Connect is delivering the broader package, site preparation and civil works can progress in parallel with off-site manufacturing, including foundations, conduits and service connections. This helps reduce work on site and allows the facility to arrive ready for installation and final connection. Factory inspections and testing allow systems, equipment and interfaces to be verified before dispatch. For technical facilities such as Communication Equipment Rooms and Modular Data Centres, Factory Acceptance Testing can be completed against the agreed requirements before delivery. Streamline Connect then coordinates transport, installation, site connections, testing and commissioning to bring the completed facility into operation.', 'Our modular infrastructure is manufactured, fitted out and integrated at our Embleton facility in Western Australia. Completing more work in a controlled environment improves quality, reduces site activity and allows systems to be tested before deployment.

Customers can inspect their solution and participate in Factory Acceptance Testing before shipment. Once tested, Streamline can coordinate transport, installation and commissioning at site where required.' ),
		array( 'modular_projects_intro', 'Explore modular facilities Streamline Connect has delivered for remote operations and critical infrastructure. See the customer requirement, the solution we developed, how it was manufactured and integrated, and how the completed facility was delivered and installed on site.', 'Explore the modular infrastructure Streamline has delivered for remote operations and critical infrastructure. See the customer requirement, the solution we developed, how it was manufactured and integrated, and how the completed facility was delivered and installed on site.' ),
	);
	foreach ( $copy as $row ) {
		slc_replace_saved_copy( $id, $row[0], $row[1], $row[2] );
	}

	$urls = array(
		'modular_panel_1_url_1' => array( '/products/facilities/#explore_our_facilities', '/products/data-rooms/#communication_equipment_rooms' ),
		'modular_panel_2_url_1' => array( '/products/data-rooms/#communication_equipment_rooms', '/products/data-rooms/#modular_data_centres' ),
		'modular_panel_3_url_1' => array( '/products/data-rooms/#modular_data_centres', '/products/facilities/#explore_our_facilities' ),
		'modular_panel_4_url_1' => array( '/contact/?capability=modular-infrastructure', '/capabilities/power-and-energy/' ),
		'modular_panel_5_url_1' => array( '/contact/?capability=power-and-energy', '/contact/?capability=modular-infrastructure' ),
	);
	foreach ( $urls as $key => $change ) {
		$saved = (string) get_post_meta( $id, $key, true );
		if ( slc_modular_url_is( $saved, $change[0] ) ) {
			update_field( $key, $change[1], $id );
		}
	}

	$previous = array(
		1 => slc_import_theme_asset( 'images/modular/panel-1.jpg', 'Modular Infrastructure, Zero Emission Room' ),
		2 => slc_import_theme_asset( 'images/modular/panel-2.png', 'Modular Infrastructure, communication equipment' ),
		3 => slc_import_theme_asset( 'images/modular/panel-3.jpg', 'Modular Infrastructure, modular data centre' ),
		4 => slc_import_theme_asset( 'images/modular/panel-4.jpg', 'Modular Infrastructure, custom modular building' ),
		5 => slc_import_theme_asset( 'images/modular/panel-5.jpg', 'Modular Infrastructure, switchroom and solar' ),
	);
	$current = array();
	$matched = true;
	foreach ( $previous as $index => $attachment ) {
		$current[ $index ] = (int) get_post_meta( $id, "modular_panel_{$index}_image", true );
		if ( ! $attachment || $current[ $index ] !== (int) $attachment ) {
			$matched = false;
		}
	}
	if ( $matched ) {
		$order = array( 1 => 2, 2 => 3, 3 => 1, 4 => 5, 5 => 4 );
		foreach ( $order as $destination => $source ) {
			update_field( "modular_panel_{$destination}_image", (int) $previous[ $source ], $id );
		}
	}

	$settings = function_exists( 'slc_settings_post_id' ) ? slc_settings_post_id() : 0;
	if ( $settings ) {
		$menu = (string) get_post_meta( $settings, 'menu_2_link_3_url', true );
		if ( false !== strpos( $menu, '#custom_modular_buildings' ) ) {
			update_field( 'menu_2_link_3_url', str_replace( '#custom_modular_buildings', '#custom_modular_solutions', $menu ), $settings );
		}
	}

	update_option( 'slc_modular_wip_frame', '1', false );
}

/**
 * Bring four accordion photographs in line with R07.
 *
 * Modular Data Centres stays on its cutaway. A photograph moves only when
 * that field still uses the previous theme file. Runs once.
 */
function slc_apply_modular_r07() {
	if ( '1' === get_option( 'slc_modular_r07' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) || ! function_exists( 'slc_replace_saved_image' ) ) {
		return;
	}

	$page = slc_modular_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$id = $page->ID;
	$copy = array(
		array( 'modular_panel_1_alt', 'A green communications equipment room on a remote site.', 'A white communications room with a lattice tower behind it.' ),
		array( 'modular_panel_3_alt', 'A white Zero Emission Room with rooftop solar panels.', 'Modular rooms with external stairs on a gravel pad.' ),
		array( 'modular_panel_4_alt', 'A switchroom beside solar panels on a remote site.', 'A modular switchroom raised on a steel frame.' ),
		array( 'modular_panel_5_alt', 'Modular buildings on a remote mine site.', 'A white Zero Emission Room with rooftop solar panels.' ),
	);
	foreach ( $copy as $row ) {
		slc_replace_saved_copy( $id, $row[0], $row[1], $row[2] );
	}

	slc_replace_saved_image( $id, 'modular_panel_1_image', 'images/modular/panel-2.png', 'images/modular/cer-tower.jpg', 'Modular Infrastructure, communications room and tower' );
	slc_replace_saved_image( $id, 'modular_panel_3_image', 'images/modular/panel-1.jpg', 'images/modular/facilities-pad.jpg', 'Modular Infrastructure, modular rooms on a gravel pad' );
	slc_replace_saved_image( $id, 'modular_panel_4_image', 'images/modular/panel-5.jpg', 'images/modular/switchroom-frame.jpg', 'Modular Infrastructure, switchroom on a steel frame' );
	slc_replace_saved_image( $id, 'modular_panel_5_image', 'images/modular/panel-4.jpg', 'images/modular/custom-solar.jpg', 'Modular Infrastructure, Zero Emission Room with rooftop solar' );

	update_option( 'slc_modular_r07', '1', false );
}

/**
 * Use Related projects for the Modular section heading.
 *
 * Replaces the heading only while it is still empty or still says
 * Modular projects. Runs once.
 */
function slc_apply_modular_projects_heading() {
	if ( '1' === get_option( 'slc_modular_projects_heading' ) || ! function_exists( 'slc_replace_saved_copy' ) ) {
		return;
	}

	$page = slc_modular_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	slc_replace_saved_copy( $page->ID, 'modular_projects_heading', array( '', 'Modular projects' ), 'Related projects' );
	update_option( 'slc_modular_projects_heading', '1', false );
}

/**
 * Match the projects heading to the Modular Projects hero link.
 *
 * Replaces the heading only while it still says Related projects or
 * Modular projects. Runs once.
 */
function slc_apply_modular_projects_nav() {
	if ( '1' === get_option( 'slc_modular_projects_nav' ) || ! function_exists( 'slc_replace_saved_copy' ) ) {
		return;
	}

	$page = slc_modular_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	slc_replace_saved_copy( $page->ID, 'modular_projects_heading', array( 'Related projects', 'Modular projects' ), 'Modular Projects' );
	update_option( 'slc_modular_projects_nav', '1', false );
}
