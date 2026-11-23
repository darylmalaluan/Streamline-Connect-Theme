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
	$add( 'text', 'modular_hero_alt', 'Photograph description', 'A row of white modular rooms with air conditioners.' );
	$add( 'text', 'modular_breadcrumb_home', 'Breadcrumb home', 'Home' );
	$add( 'text', 'modular_breadcrumb_parent', 'Breadcrumb parent', 'Capabilities' );
	$add( 'text', 'modular_breadcrumb_current', 'Breadcrumb current', 'Modular Infrastructure' );
	$add( 'wysiwyg', 'modular_heading', 'Heading', 'Modular Data Rooms with the groundwork covered', 'inline' );
	$add( 'wysiwyg', 'modular_standfirst', 'Standfirst', 'Communication Equipment Rooms (CERs) and Modular Data Centres (MDCs) house critical communications and IT equipment. Their power, cooling and protection systems must meet the equipment’s requirements, while foundations and site connections need to be ready when the room arrives.

Streamline brings these requirements into the project from the start. We manufacture both room types at Embleton, Western Australia, with our own civil, electrical and communications crews available to undertake the supporting site infrastructure. The people preparing the destination understand what the room needs, and the manufacturing team knows what awaits it on site.' );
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
	$add( 'wysiwyg', 'modular_embleton_text', 'Text', 'Before fabrication, our factory and site teams work through the module\'s layout, equipment requirements and connections at its destination. On combined projects, civil construction can progress while manufacturing continues at Embleton, with foundations and service connections prepared for the facility being produced.

Factory inspections and testing provide an opportunity to investigate issues before dispatch. For Data Rooms, this includes Factory Acceptance Testing against the agreed requirements. Our teams coordinate transport and installation around site readiness, with final connections and commissioning completed at the destination.' );
	$add( 'text', 'modular_embleton_link', 'Link label', 'See how we manufacture and deliver' );
	$add( 'text', 'modular_embleton_url', 'Link', '#how_we_deliver', 'basic', 'Path or full URL.' );

	$add( 'tab', '', 'Modular projects' );
	$add( 'wysiwyg', 'modular_projects_heading', 'Heading', 'Modular projects', 'inline' );
	$add( 'wysiwyg', 'modular_projects_intro', 'Intro', 'See how Streamline applies its modular manufacturing and construction capability on projects, from factory fit-out to installation and site connections.' );
	$add( 'image', 'modular_project_image', 'Photograph' );
	$add( 'text', 'modular_project_alt', 'Photograph description', 'Zero Emission Rooms lined along a red-dirt track at sunset.' );
	$add( 'text', 'modular_project_title', 'Title', 'Rio Tinto rail operations' );
	$add( 'wysiwyg', 'modular_project_summary', 'Summary', 'ZER supplied 20-foot office configurations to support rail operations, providing relocatable infrastructure that meets the changing requirements of regional rail environments.' );
	$add( 'text', 'modular_project_chip_1', 'Chip 1', 'Facilities' );
	$add( 'text', 'modular_project_chip_2', 'Chip 2', 'Power' );
	$add( 'text', 'modular_project_sector', 'Sector', 'Mining and resources' );
	$add( 'text', 'modular_project_client', 'Client', 'Mining operator' );
	$add( 'text', 'modular_project_location', 'Location', 'Pilbara, WA' );
	$add( 'text', 'modular_projects_bar', 'Section button', 'Explore our projects' );
	$add( 'text', 'modular_projects_url', 'Section button link', '/projects/', 'basic', 'Path or full URL.' );

	$add( 'tab', '', 'Modular enquiry' );
	$add( 'wysiwyg', 'modular_enquiry_heading', 'Heading', 'Discuss your<br>Data Room project', 'inline' );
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
			'text'   => __( 'Our Zero Emission Rooms (ZERs) provide offices, crib rooms, meeting spaces, first aid rooms and other facilities for remote and operational sites. Integrated solar generation, battery storage and intelligent power management can reduce or remove the need for permanent mains connections and diesel generators. The rooms can be configured around the space, amenities and power requirements of site teams. Our dedicated Zero Emission Rooms website provides more information about the available configurations and options.', 'streamlineconnect' ),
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
			'text'   => __( 'Communication Equipment Rooms (CERs) house the fibre, radios, switches, routers and communications racks that keep networks operating across mines, railways, telecommunications networks and remote sites. Each room is configured with the power, backup, cooling and protective systems its equipment requires.

Streamline\'s communications experience informs how we plan cable entries, equipment positions and servicing access. On combined projects, our civil and technical crews can also deliver foundations, conduits and network connections, coordinating the room with the infrastructure around it.', 'streamlineconnect' ),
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
			'text'   => __( 'Modular Data Centres provide a controlled environment for servers and critical computing equipment, manufactured and fitted out before delivery. The intended IT load shapes the rack layout, power distribution, UPS and battery backup, and cooling requirements. Fire protection, security, monitoring and network connectivity are specified for the facility\'s operating requirements.

At Embleton, clients can inspect their room and witness Factory Acceptance Testing before dispatch. The people who assembled it can investigate and resolve issues identified during testing, with final connections and commissioning completed after installation.', 'streamlineconnect' ),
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
			'text'   => __( 'Some projects require a different layout, size or configuration from a standard 10-, 20- or 40-foot module. Streamline designs Custom Modular Buildings around the equipment, people and operating conditions they need to accommodate.

These can include grid-connected offices and amenities, control rooms, cable landing stations, workshops and specialist Defence facilities. Larger projects may require multiple connected modules. We work through the space, services, access and transport requirements before manufacture, so the finished building is configured for its intended use and destination.', 'streamlineconnect' ),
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
			'text'   => __( 'Switchrooms and Electrical Rooms house the equipment used to receive, control and distribute electrical power across a site. Streamline designs these facilities around switchboards, motor control centres (MCCs), protection and control systems and associated electrical equipment.

Cooling, fire protection, controls and cable management are specified according to the equipment\'s requirements, with space for inspection and servicing considered during design. On combined projects, our electrical and civil crews can also undertake the supporting infrastructure and coordinate the room\'s installation and site connections.', 'streamlineconnect' ),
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
		'modular_hero_image'    => array( 'images/facilities/hero.jpg', 'Modular Infrastructure hero, modular rooms' ),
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
