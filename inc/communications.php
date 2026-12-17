<?php
/**
 * Communications and Infrastructure page fields and the WIP frame copy.
 *
 * @package StreamlineConnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'slc_prepare_communications_page', 25 );
add_action( 'acf/init', 'slc_seed_communications_images', 40 );
add_action( 'acf/init', 'slc_seed_communications_panels', 41 );
add_action( 'acf/init', 'slc_apply_communications_wip_frame', 43 );
add_action( 'acf/init', 'slc_apply_communications_r07', 44 );
add_action( 'acf/init', 'slc_apply_communications_facilities', 45 );

/**
 * The Communications page, under Capabilities.
 *
 * @return WP_Post|null
 */
function slc_communications_page_post() {
	$page = get_page_by_path( 'capabilities/communications-infrastructure' );
	if ( $page instanceof WP_Post ) {
		return $page;
	}

	$page = get_page_by_path( 'communications-infrastructure' );
	return $page instanceof WP_Post ? $page : null;
}

/**
 * Whether a page is Communications and Infrastructure.
 *
 * @param int $post_id Page id. Defaults to the queried page.
 * @return bool
 */
function slc_is_communications_page( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_queried_object_id();
	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return false;
	}

	if ( 'page-communications.php' === get_page_template_slug( $post_id ) ) {
		return true;
	}

	return 'communications-infrastructure' === get_post_field( 'post_name', $post_id );
}

/**
 * Use the Communications template so its fields appear in the editor.
 */
function slc_prepare_communications_page() {
	$page = slc_communications_page_post();
	if ( ! $page instanceof WP_Post || 'page-communications.php' === get_page_template_slug( $page->ID ) ) {
		return;
	}

	update_post_meta( $page->ID, '_wp_page_template', 'page-communications.php' );
}

/**
 * Communications fields, in page order. How we deliver and Why Streamline stay the shared home sections.
 *
 * @return array<int, array<string, string>>
 */
function slc_communications_field_catalog() {
	$items = array();
	$add   = function ( $type, $name, $label, $default = '', $toolbar = 'basic', $instructions = '' ) use ( &$items ) {
		$items[] = array(
			'type'         => $type,
			'name'         => $name,
			'label'        => $label,
			'default'      => $default,
			'toolbar'      => $toolbar,
			'plain'        => true,
			'scope'        => 'communications',
			'instructions' => $instructions,
		);
	};

	$add( 'tab', '', 'Comms hero' );
	$add( 'image', 'comms_hero_image', 'Photograph', '', 'basic', 'Site photograph behind the headline.' );
	$add( 'text', 'comms_hero_alt', 'Photograph description', 'Communications tower and crane on an industrial site.' );
	$add( 'text', 'comms_breadcrumb_home', 'Breadcrumb home', 'Home' );
	$add( 'text', 'comms_breadcrumb_parent', 'Breadcrumb parent', 'Capabilities' );
	$add( 'text', 'comms_breadcrumb_current', 'Breadcrumb current', 'Communications' );
	$add( 'wysiwyg', 'comms_heading', 'Heading', 'One team for the<br>site and the network', 'inline' );
	$add( 'wysiwyg', 'comms_standfirst', 'Standfirst', 'Streamline designs and constructs the infrastructure that keeps critical communications networks connected and powered. From fibre and wireless infrastructure through to network equipment, electrical systems and commissioning, our teams bring together the site and network capability needed to put communications into service.' );
	$add( 'text', 'comms_jump_label', 'Jump panel label', 'On this page' );
	foreach ( slc_communications_jump_defaults() as $index => $jump ) {
		$add( 'text', 'comms_jump_' . ( $index + 1 ), 'Jump link ' . ( $index + 1 ), $jump['label'] );
	}

	$add( 'tab', '', 'Comms services' );
	$add( 'wysiwyg', 'comms_services_heading', 'Heading', 'Communications<br>infrastructure solutions', 'inline' );
	$add( 'wysiwyg', 'comms_services_intro', 'Intro', 'Across mine sites, rail corridors, utility networks and industrial facilities, dependable communications support operational continuity, worker safety and remote operations. Your groundworks are planned with the technicians who will install and commission the network, so cable routes, foundations and site connections are prepared for the equipment arriving on site.' );
	foreach ( slc_communications_service_defaults() as $index => $service ) {
		$n = $index + 1;
		$add( 'image', "comms_service_{$n}_image", $service['title'] . ' photograph' );
		$add( 'text', "comms_service_{$n}_alt", $service['title'] . ' photograph description', $service['alt'] );
		$add( 'wysiwyg', "comms_service_{$n}_title", $service['title'] . ' title', $service['title'], 'inline' );
		$add( 'wysiwyg', "comms_service_{$n}_text", $service['title'] . ' text', $service['text'] );
		$add( 'text', "comms_service_{$n}_link", $service['title'] . ' link label', $service['link'] );
	}
	$add( 'text', 'comms_services_bar', 'Section button', 'Discuss your project' );

	$add( 'tab', '', 'Comms remote' );
	$add( 'image', 'comms_remote_image', 'Photograph', '', 'basic', 'Ute and trailer at a river crossing.' );
	$add( 'text', 'comms_remote_alt', 'Photograph description', 'A Streamline ute and trailer at a river crossing.' );
	$add( 'wysiwyg', 'comms_remote_heading', 'Heading', 'Built for remote<br>and operational<br>environments', 'inline' );
	$add( 'wysiwyg', 'comms_remote_body', 'Body', 'Streamline delivers infrastructure across metropolitan, regional and remote Australia, from capital cities and regional centres to traditional communities and some of the country\'s most remote operating environments.

Our extensive remote experience means we understand the additional challenges that distance, access, logistics and limited local resources can bring. Wherever the project is located, we bring the people, equipment and practical delivery experience needed to work safely and effectively in the conditions on the ground.' );
	$add( 'text', 'comms_remote_link', 'Link label', 'See how we deliver' );
	$add( 'text', 'comms_remote_url', 'Link', '/about/how-we-deliver/', 'basic', 'Path or full URL.' );

	$add( 'tab', '', 'Comms enquiry' );
	$add( 'wysiwyg', 'comms_enquiry_heading', 'Heading', 'Discuss your communications project', 'inline' );
	$add( 'wysiwyg', 'comms_enquiry_body', 'Body', 'Tell us what you’re planning, where it needs to be delivered and the operational requirements of the network. We’ll work with you to define a practical approach to design, construction, integration and commissioning.' );
	$add( 'text', 'comms_enquiry_label', 'Button', 'Discuss your project' );

	return $items;
}

/**
 * Hero jump links, in the order drawn.
 *
 * @return array<int, array<string, string>>
 */
function slc_communications_jump_defaults() {
	return array(
		array(
			'label' => __( 'Communications Solutions', 'streamlineconnect' ),
			'url'   => '#solutions',
		),
		array(
			'label' => __( 'Communications Projects', 'streamlineconnect' ),
			'url'   => add_query_arg( 'project-filter', 'communications-infrastructure', slc_url( '/projects/' ) ) . '#project_case_studies',
		),
		array(
			'label' => __( 'How We Deliver', 'streamlineconnect' ),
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
function slc_communications_jumps() {
	$rows = slc_communications_jump_defaults();
	foreach ( $rows as $index => &$row ) {
		$row['label'] = slc_plain( 'comms_jump_' . ( $index + 1 ), $row['label'] );
	}
	unset( $row );

	return $rows;
}

/**
 * The five service rows.
 *
 * @return array<int, array<string, string>>
 */
function slc_communications_service_defaults() {
	return array(
		array(
			'title'  => __( 'Fibre Networks', 'streamlineconnect' ),
			'anchor' => 'fibre_networks',
			'text'   => __( 'Streamline constructs fibre optic infrastructure supporting telecommunications, mining, rail, utilities and other critical networks. Our capability extends from civil and underground works through to cable installation, jointing, testing and commissioning.', 'streamlineconnect' ),
			'link'   => __( 'Discuss your fibre network project', 'streamlineconnect' ),
			'file'   => 'images/communications/fibre-dozer.jpg',
			'alt'    => __( 'A dozer laying cable from large reels, with trees and power lines behind it.', 'streamlineconnect' ),
		),
		array(
			'title'  => __( 'Wireless Infrastructure', 'streamlineconnect' ),
			'anchor' => 'wireless_infrastructure',
			'text'   => __( 'Streamline delivers wireless infrastructure for mobile, private LTE, microwave and radio networks. Our capability includes towers and masts, foundations, site infrastructure, equipment installation and electrical and backup power systems designed around network requirements.', 'streamlineconnect' ),
			'link'   => __( 'Discuss your wireless project', 'streamlineconnect' ),
			'file'   => 'images/communications/wireless-truck.jpg',
			'alt'    => __( 'A Streamline truck parked beside a lattice tower on red ground.', 'streamlineconnect' ),
		),
		array(
			'title'  => __( 'Communications Power', 'streamlineconnect' ),
			'anchor' => 'communications_power',
			'text'   => __( 'Reliable communications depend on reliable power. Streamline delivers electrical and backup power systems for communications infrastructure, with redundancy designed around the operational criticality and availability requirements of the network.

Solutions can incorporate mains supply, DC systems, UPS, battery storage, standby generation and renewable or hybrid power where required.', 'streamlineconnect' ),
			'link'   => __( 'Discuss your communications power project', 'streamlineconnect' ),
			'file'   => 'images/communications/power.jpg',
			'alt'    => __( 'A solar array beside a communications container and tower.', 'streamlineconnect' ),
		),
		array(
			'title'  => __( 'Network Installation & Integration', 'streamlineconnect' ),
			'anchor' => 'network_installation_and_integration',
			'text'   => __( 'Streamline installs, integrates and commissions communications equipment across new and existing networks. Our teams bring together radio, transmission, networking and supporting infrastructure to deliver complete operational systems.', 'streamlineconnect' ),
			'link'   => __( 'Discuss your network installation project', 'streamlineconnect' ),
			'file'   => 'images/communications/installation.jpg',
			'alt'    => __( 'Communications equipment racks and overhead cable trays.', 'streamlineconnect' ),
		),
		array(
			'title'  => __( 'Communications Facilities', 'streamlineconnect' ),
			'anchor' => 'communications_facilities',
			'text'   => __( 'Streamline delivers Communication Equipment Rooms, shelters, network hubs and other facilities that house and support critical communications equipment. Facilities can incorporate power, cooling, fire, security and monitoring systems, integrated and tested before deployment.', 'streamlineconnect' ),
			'link'   => __( 'Discuss your communications facility project', 'streamlineconnect' ),
			'file'   => 'images/communications/facilities-room.jpg',
			'alt'    => __( 'A green communications equipment room on a remote site.', 'streamlineconnect' ),
		),
	);
}

/**
 * Service rows with saved copy.
 *
 * @return array<int, array<string, string>>
 */
function slc_communications_services() {
	$rows = slc_communications_service_defaults();
	foreach ( $rows as $index => &$row ) {
		$n            = $index + 1;
		$row['number'] = str_pad( (string) $n, 2, '0', STR_PAD_LEFT );
		$row['image'] = "comms_service_{$n}_image";
		$row['alt']   = slc_plain( "comms_service_{$n}_alt", $row['alt'] );
		$row['title'] = slc_plain( "comms_service_{$n}_title", $row['title'] );
		$row['text']  = slc_rich( "comms_service_{$n}_text", $row['text'] );
		$row['links'] = array(
			array(
				'label' => slc_plain( "comms_service_{$n}_link", $row['link'] ),
				'url'   => slc_discuss_url(),
			),
		);
	}
	unset( $row );

	return $rows;
}

/**
 * Put the Figma photographs into the Communications image fields when those fields are empty.
 */
function slc_seed_communications_images() {
	if ( '1' === get_option( 'slc_communications_images_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$page = slc_communications_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$assets = array(
		'comms_hero_image'        => array( 'images/communications/hero.jpg', 'Communications hero, tower and crane' ),
		'comms_service_1_image'   => array( 'images/communications/fibre-dozer.jpg', 'Communications, fibre dozer and cable reels' ),
		'comms_service_2_image'   => array( 'images/communications/wireless-truck.jpg', 'Communications, truck and lattice tower' ),
		'comms_service_3_image'   => array( 'images/communications/power.jpg', 'Communications, solar power' ),
		'comms_service_4_image'   => array( 'images/communications/installation.jpg', 'Communications, equipment racks' ),
		'comms_service_5_image'   => array( 'images/communications/facilities-room.jpg', 'Communications, equipment room' ),
		'comms_remote_image'      => array( 'images/communications/remote-river.png', 'Communications, ute and trailer at a river crossing' ),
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
		update_option( 'slc_communications_images_seeded', '1', false );
	}
}

/**
 * Point the four service photographs at the vertical-panel frames once.
 */
function slc_seed_communications_panels() {
	if ( '1' === get_option( 'slc_communications_panels_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$page = slc_communications_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$assets = array(
		'comms_service_1_image' => array( 'images/communications/fibre-dozer.jpg', 'Communications, fibre dozer and cable reels' ),
		'comms_service_2_image' => array( 'images/communications/wireless-truck.jpg', 'Communications, truck and lattice tower' ),
		'comms_service_3_image' => array( 'images/communications/power.jpg', 'Communications, solar power' ),
		'comms_service_4_image' => array( 'images/communications/installation.jpg', 'Communications, equipment racks' ),
		'comms_service_5_image' => array( 'images/communications/facilities-room.jpg', 'Communications, equipment room' ),
	);

	$ready = true;
	foreach ( $assets as $field => $asset ) {
		$id = slc_import_theme_asset( $asset[0], $asset[1] );
		if ( ! $id || ! update_field( $field, $id, $page->ID ) ) {
			$ready = false;
		}
	}

	if ( $ready ) {
		update_option( 'slc_communications_panels_seeded', '1', false );
	}
}

/**
 * Bring saved Communications copy and photographs in line with the current WIP frame.
 *
 * Critical communications leaves, and the equipment room moves to the fifth panel.
 * A photograph moves only when that position still uses the previous theme file.
 * Runs once.
 */
function slc_apply_communications_wip_frame() {
	if ( '1' === get_option( 'slc_communications_wip_frame' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) ) {
		return;
	}

	$page = slc_communications_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$id   = $page->ID;
	$copy = array(
		array(
			'comms_standfirst',
			'Streamline has invested in the crews, specialist plant and technicians that put communications networks into service. We construct fibre routes and wireless sites, install equipment, and test and commission.',
			'Streamline designs and constructs the infrastructure that keeps critical communications networks connected and powered. From fibre and wireless infrastructure through to network equipment, electrical systems and commissioning, our teams bring together the site and network capability needed to put communications into service.',
		),
		array( 'comms_jump_1', 'Solutions', 'Communications Solutions' ),
		array( 'comms_jump_2', 'How we deliver', 'Communications Projects' ),
		array( 'comms_jump_3', 'Why Streamline', 'How We Deliver' ),
		array( 'comms_service_1_title', 'Fibre networks', 'Fibre Networks' ),
		array(
			'comms_service_1_text',
			'Long-haul fibre installation has been central to Streamline\'s business for years. Our cable ploughs, rock saws and directional drills give crews practical options as terrain and route conditions change. On remote routes, access to different work areas and the logistics of moving plant also influence the construction approach. We install the fibre and provide OTDR and power meter testing through commissioning. Our work covers backbone routes, local access networks, expansions, upgrades and remediation, including networks serving mining, utility and industrial operations.',
			'Streamline constructs fibre optic infrastructure supporting telecommunications, mining, rail, utilities and other critical networks. Our capability extends from civil and underground works through to cable installation, jointing, testing and commissioning.',
		),
		array( 'comms_service_2_title', 'Wireless infrastructure', 'Wireless Infrastructure' ),
		array(
			'comms_service_2_text',
			'We deliver site preparation, foundations, access tracks, fibre lead-ins and AC power, along with rigging and technical installation. Our technicians commission private LTE, microwave, radio and other wireless systems, and provide fault finding, optimisation and network upgrades for industrial and operational networks. On remote deployments, our civil and technical teams plan site access alongside foundations, fibre lead-ins and power connections, accounting for how technicians will reach equipment for inspection and servicing.',
			'Streamline delivers wireless infrastructure for mobile, private LTE, microwave and radio networks. Our capability includes towers and masts, foundations, site infrastructure, equipment installation and the supporting services required to bring wireless sites into operation.',
		),
		array( 'comms_service_3_title', 'Critical communications', 'Communications Power' ),
		array(
			'comms_service_3_text',
			'An interruption can affect work across a mine, rail corridor or utility site, including contact with crews in remote areas. Our teams have installed communications infrastructure on live mine sites and rail corridors, working around existing services and restricted access. We deliver mine and rail communications, public safety systems and operational network upgrades, with access planned for the technicians who will inspect and maintain the equipment after handover.',
			'Reliable communications depend on reliable power. Streamline delivers electrical and backup power systems for communications infrastructure, with redundancy designed around the operational criticality and availability requirements of the network. Solutions can incorporate mains supply, DC systems, UPS, battery storage, standby generation and renewable or hybrid power where required.',
		),
		array( 'comms_service_3_link', 'Discuss your critical communications project', 'Discuss your communications power project' ),
		array( 'comms_service_3_alt', 'A service vehicle on a mine site at sunrise, with a tower behind it.', 'A solar array beside a communications container and tower.' ),
		array( 'comms_service_4_title', 'Communications facilities', 'Network Installation & Integration' ),
		array(
			'comms_service_4_text',
			'We also manufacture the rooms that house communications and network equipment. At Embleton, we fabricate and fit out Communication Equipment Rooms and Modular Data Centres, including their power, cooling, security and monitoring systems. We also design and manufacture equipment shelters and remote communications facilities. On combined projects, our civil and communications teams deliver the supporting site works and network connections.',
			'Streamline installs, integrates and commissions communications equipment across new and existing networks. Our teams bring together radio, transmission, networking and supporting infrastructure to deliver complete operational systems.',
		),
		array( 'comms_service_4_link', 'Discuss your communications facility project', 'Discuss your network installation project' ),
		array( 'comms_service_4_alt', 'A green modular equipment room on a concrete pad.', 'Communications equipment racks and overhead cable trays.' ),
		array(
			'comms_remote_body',
			'On mine sites and rail corridors, our crews account for difficult ground, restricted access and existing services when selecting plant and construction methods. Where site conditions require a change, clients deal directly with the people directing the work about its effect on access, equipment and programme. When requirements change, clients can speak directly with experienced people who understand the site and can explain what needs to happen next.',
			'Streamline delivers infrastructure across metropolitan, regional and remote Australia, from capital cities and regional centres to traditional communities and some of the country\'s most remote operating environments. Our extensive remote experience means we understand the additional challenges that distance, access, logistics and limited local resources can bring. Wherever the project is located, we bring the people, equipment and practical delivery experience needed to work safely and effectively in the conditions on the ground.',
		),
		array( 'comms_remote_link', 'Explore our capability', 'See how we deliver' ),
	);
	foreach ( $copy as $row ) {
		slc_replace_saved_copy( $id, $row[0], $row[1], $row[2] );
	}

	$remote = (string) get_post_meta( $id, 'comms_remote_url', true );
	if ( '/capabilities/' === $remote || '/capabilities' === untrailingslashit( $remote ) || ( '' !== $remote && substr( untrailingslashit( $remote ), -13 ) === '/capabilities' ) ) {
		update_field( 'comms_remote_url', '/about/how-we-deliver/', $id );
	}

	$sunrise = (int) slc_import_theme_asset( 'images/communications/panel-3.jpg', 'Communications, mine site at sunrise' );
	$room    = (int) slc_import_theme_asset( 'images/communications/panel-4.png', 'Communications, equipment room' );
	$power   = (int) slc_import_theme_asset( 'images/communications/power.jpg', 'Communications, solar power' );
	$racks   = (int) slc_import_theme_asset( 'images/communications/installation.jpg', 'Communications, equipment racks' );
	$panel_3 = (int) get_post_meta( $id, 'comms_service_3_image', true );
	$panel_4 = (int) get_post_meta( $id, 'comms_service_4_image', true );
	$panel_5 = (int) get_post_meta( $id, 'comms_service_5_image', true );

	if ( $sunrise && $power && $panel_3 === $sunrise ) {
		update_field( 'comms_service_3_image', $power, $id );
	}
	if ( $room && $racks && $panel_4 === $room ) {
		if ( ! $panel_5 ) {
			update_field( 'comms_service_5_image', $room, $id );
		}
		update_field( 'comms_service_4_image', $racks, $id );
	}

	$settings = function_exists( 'slc_settings_post_id' ) ? slc_settings_post_id() : 0;
	if ( $settings ) {
		$menu = (string) get_post_meta( $settings, 'menu_1_link_3_url', true );
		if ( false !== strpos( $menu, '#critical_communications' ) ) {
			update_field( 'menu_1_link_3_url', str_replace( '#critical_communications', '', $menu ), $settings );
		}
	}

	update_option( 'slc_communications_wip_frame', '1', false );
}

/**
 * Bring the fibre, wireless and remote photographs in line with R07.
 *
 * Wireless copy changes only while it still ends with the previous sentence.
 * A photograph moves only when that field still uses the previous theme file.
 * Runs once.
 */
function slc_apply_communications_r07() {
	if ( '1' === get_option( 'slc_communications_r07' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) || ! function_exists( 'slc_replace_saved_image' ) ) {
		return;
	}

	$page = slc_communications_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$id = $page->ID;
	$copy = array(
		array(
			'comms_service_2_text',
			'Streamline delivers wireless infrastructure for mobile, private LTE, microwave and radio networks. Our capability includes towers and masts, foundations, site infrastructure, equipment installation and the supporting services required to bring wireless sites into operation.',
			'Streamline delivers wireless infrastructure for mobile, private LTE, microwave and radio networks. Our capability includes towers and masts, foundations, site infrastructure, equipment installation and electrical and backup power systems designed around network requirements.',
		),
		array( 'comms_service_1_alt', 'Tracked machine laying cable from a large reel on red earth.', 'A dozer laying cable from large reels, with trees and power lines behind it.' ),
		array( 'comms_service_2_alt', 'Two people in high-visibility clothing working at a mast with antennas.', 'A Streamline truck parked beside a lattice tower on red ground.' ),
		array( 'comms_remote_alt', 'Excavator with a rock breaker working on a remote site.', 'A Streamline ute and trailer at a river crossing.' ),
	);
	foreach ( $copy as $row ) {
		slc_replace_saved_copy( $id, $row[0], $row[1], $row[2] );
	}

	slc_replace_saved_image( $id, 'comms_service_1_image', 'images/communications/panel-1.png', 'images/communications/fibre-dozer.jpg', 'Communications, fibre dozer and cable reels' );
	slc_replace_saved_image( $id, 'comms_service_2_image', 'images/communications/panel-2.png', 'images/communications/wireless-truck.jpg', 'Communications, truck and lattice tower' );
	slc_replace_saved_image( $id, 'comms_remote_image', 'images/communications/remote.jpg', 'images/communications/remote-river.png', 'Communications, ute and trailer at a river crossing' );

	update_option( 'slc_communications_r07', '1', false );
}

/**
 * Remove the SKHD and BHP marks from the Communications Facilities photograph.
 *
 * The photograph moves only when that field is empty or still uses the
 * previous theme file. panel-4.png stays so the earlier pass can still match it.
 * Runs once.
 */
function slc_apply_communications_facilities() {
	if ( '1' === get_option( 'slc_communications_facilities' ) || ! function_exists( 'slc_replace_saved_image' ) || ! function_exists( 'slc_import_theme_asset' ) ) {
		return;
	}

	$file = 'images/communications/facilities-room.jpg';
	if ( ! is_readable( get_theme_file_path( 'assets/' . $file ) ) ) {
		return;
	}

	$page = function_exists( 'slc_communications_page_post' ) ? slc_communications_page_post() : null;
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	slc_replace_saved_image(
		$page->ID,
		'comms_service_5_image',
		array( '', 'images/communications/panel-4.png', 'images/communications/facilities.png' ),
		$file,
		'Communications, equipment room'
	);

	if ( function_exists( 'slc_generate_theme_image_meta' ) ) {
		slc_generate_theme_image_meta( (int) slc_import_theme_asset( $file, 'Communications, equipment room' ) );
	}

	update_option( 'slc_communications_facilities', '1', false );
}
