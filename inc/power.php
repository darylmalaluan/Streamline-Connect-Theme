<?php
/**
 * Power and Energy page fields and the WIP frame copy.
 *
 * @package StreamlineConnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'slc_prepare_power_page', 25 );
add_action( 'acf/init', 'slc_seed_power_images', 40 );
add_action( 'acf/init', 'slc_apply_power_wip_frame', 43 );
add_action( 'acf/init', 'slc_apply_power_r07', 44 );
add_action( 'acf/init', 'slc_apply_power_projects_heading', 45 );

/**
 * The Power and Energy page, under Capabilities.
 *
 * @return WP_Post|null
 */
function slc_power_page_post() {
	$page = get_page_by_path( 'capabilities/power-and-energy' );
	if ( $page instanceof WP_Post ) {
		return $page;
	}

	$page = get_page_by_path( 'power-and-energy' );
	return $page instanceof WP_Post ? $page : null;
}

/**
 * Whether a page is Power and Energy.
 *
 * @param int $post_id Page id. Defaults to the queried page.
 * @return bool
 */
function slc_is_power_page( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_queried_object_id();
	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return false;
	}

	if ( 'page-power.php' === get_page_template_slug( $post_id ) ) {
		return true;
	}

	return 'power-and-energy' === get_post_field( 'post_name', $post_id );
}

/**
 * Use the Power and Energy template so its fields appear in the editor.
 */
function slc_prepare_power_page() {
	$page = slc_power_page_post();
	if ( ! $page instanceof WP_Post || 'page-power.php' === get_page_template_slug( $page->ID ) ) {
		return;
	}

	update_post_meta( $page->ID, '_wp_page_template', 'page-power.php' );
}

/**
 * Service rows, in the order drawn on the frame.
 *
 * @return array<int, array<string, mixed>>
 */
function slc_power_service_defaults() {
	return array(
		array(
			'number' => 1,
			'anchor' => 'electrical_infrastructure',
			'kicker' => __( '01 Electrical Infrastructure', 'streamlineconnect' ),
			'title'  => __( 'Electrical infrastructure for critical operations', 'streamlineconnect' ),
			'text'   => '<p>' . __( 'Streamline delivers electrical infrastructure for communications networks, industrial facilities and operational sites, including low-voltage distribution, equipment connections and supporting civil works.', 'streamlineconnect' ) . '</p><p>' . __( 'Our capability also extends to the design, manufacture and integration of modular switchrooms and electrical rooms, bringing electrical equipment, distribution and supporting systems together within factory-built facilities that can be tested before deployment.', 'streamlineconnect' ) . '</p>',
			'file'   => 'images/power/cable-room.jpg',
			'alt'    => __( 'Cable trays, switchgear and cooling plant inside an electrical room.', 'streamlineconnect' ),
			'links'  => array(
				array(
					'label' => __( 'Discuss your electrical requirements', 'streamlineconnect' ),
					'url'   => '/contact/?capability=power-and-energy',
				),
			),
		),
		array(
			'number' => 2,
			'anchor' => 'remote_power',
			'kicker' => __( '02 Remote & Hybrid Power', 'streamlineconnect' ),
			'title'  => __( 'Reliable power beyond the grid', 'streamlineconnect' ),
			'text'   => '<p>' . __( 'Streamline delivers solar, battery and hybrid power systems for remote infrastructure and operational sites.', 'streamlineconnect' ) . '</p><p>' . __( 'Systems are developed around the required electrical loads, availability, site conditions and maintenance requirements. Depending on the application, solutions can incorporate renewable generation, battery storage, backup generation and monitoring systems to provide reliable power where conventional grid supply is unavailable or unsuitable.', 'streamlineconnect' ) . '</p>',
			'file'   => 'images/power/remote-array.jpg',
			'alt'    => __( 'A solar array and lattice tower on red ground.', 'streamlineconnect' ),
			'links'  => array(
				array(
					'label' => __( 'Discuss your power requirements', 'streamlineconnect' ),
					'url'   => '/contact/?capability=power-and-energy',
				),
			),
		),
		array(
			'number'  => 4,
			'anchor'  => 'zero_emission_rooms',
			'feature' => true,
			'kicker'  => __( '03 Zero Emission Rooms', 'streamlineconnect' ),
			'title'   => __( 'Off-grid facilities without dependence on diesel generation.', 'streamlineconnect' ),
			'text'    => '<p>' . __( 'Streamline’s Zero Emission Rooms combine modular facilities with solar generation, battery storage and intelligent power management to support remote operations without permanent mains power or a separate diesel generator.', 'streamlineconnect' ) . '</p><p>' . __( 'From individual offices and amenities to larger multi-building site compounds, ZER solutions can be configured to suit different workforce sizes and operational requirements. Developed originally for our own remote operations, ZER brings together Streamline’s power and modular manufacturing capabilities in a practical off-grid solution.', 'streamlineconnect' ) . '</p>',
			'file'    => 'images/power/zer-compound.jpg',
			'alt'     => __( 'A row of Zero Emission Rooms on a gravel pad.', 'streamlineconnect' ),
			'links'  => array(
				array(
					'label' => __( 'Explore Zero Emission Rooms', 'streamlineconnect' ),
					'url'   => '/products/facilities/#explore_our_facilities',
				),
			),
		),
	);
}

/**
 * Service rows with saved copy.
 *
 * @return array<int, array<string, mixed>>
 */
function slc_power_services() {
	$rows = slc_power_service_defaults();
	foreach ( $rows as &$row ) {
		$n             = $row['number'];
		$row['image']  = "power_service_{$n}_image";
		$row['alt']    = slc_plain( "power_service_{$n}_alt", $row['alt'] );
		$row['kicker'] = slc_plain( "power_service_{$n}_kicker", $row['kicker'] );
		$row['title']  = slc_inline( "power_service_{$n}_title", $row['title'] );
		$row['text']   = slc_rich( "power_service_{$n}_text", $row['text'] );
		foreach ( $row['links'] as $link_index => &$link ) {
			$link_number    = $link_index + 1;
			$link['label']  = slc_plain( "power_service_{$n}_link_{$link_number}", $link['label'] );
			$link['url']    = slc_href( "power_service_{$n}_link_{$link_number}_url", slc_url( $link['url'] ) );
			if ( ! slc_link_is_live( $link['url'] ) ) {
				unset( $row['links'][ $link_index ] );
			}
		}
		unset( $link );
		$row['links'] = array_values( $row['links'] );
	}
	unset( $row );

	return $rows;
}

/**
 * Hero jump links.
 *
 * @return array<int, array<string, string>>
 */
function slc_power_jumps() {
	$rows = array(
		array(
			'field' => 'power_jump_1',
			'label' => __( 'Power Solutions', 'streamlineconnect' ),
			'url'   => '#power_solutions',
		),
		array(
			'field' => 'power_jump_2',
			'label' => __( 'Power Projects', 'streamlineconnect' ),
			'url'   => '#related_projects',
		),
		array(
			'field' => 'power_jump_3',
			'label' => __( 'How we deliver', 'streamlineconnect' ),
			'url'   => '#how_we_deliver',
		),
		array(
			'field' => 'power_jump_4',
			'label' => __( 'Why Streamline', 'streamlineconnect' ),
			'url'   => '#why_streamline',
		),
	);

	foreach ( $rows as &$row ) {
		$row['label'] = slc_plain( $row['field'], $row['label'] );
	}
	unset( $row );

	return $rows;
}

/**
 * Power and Energy fields, in page order.
 *
 * @return array<int, array<string, string>>
 */
function slc_power_field_catalog() {
	$items = array();
	$add   = function ( $type, $name, $label, $default = '', $toolbar = 'basic', $instructions = '' ) use ( &$items ) {
		$items[] = array(
			'type'         => $type,
			'name'         => $name,
			'label'        => $label,
			'default'      => $default,
			'toolbar'      => $toolbar,
			'plain'        => true,
			'scope'        => 'power',
			'instructions' => $instructions,
		);
	};

	$add( 'tab', '', 'Power hero' );
	$add( 'image', 'power_hero_image', 'Photograph', '', 'basic', 'Solar array behind the headline.' );
	$add( 'text', 'power_hero_alt', 'Photograph description', 'Solar array beside a communications tower and equipment building.' );
	$add( 'text', 'power_breadcrumb_home', 'Breadcrumb home', 'Home' );
	$add( 'text', 'power_breadcrumb_parent', 'Breadcrumb parent', 'Capabilities' );
	$add( 'text', 'power_breadcrumb_current', 'Breadcrumb current', 'Power & Energy' );
	$add( 'wysiwyg', 'power_heading', 'Heading', 'Power infrastructure<br>for critical operations', 'inline' );
	$add( 'wysiwyg', 'power_standfirst', 'Standfirst', 'Streamline delivers electrical, renewable, hybrid and stand-alone power systems for communications infrastructure, modular facilities and operational sites. Our teams bring together electrical, civil and manufacturing capability to deliver practical systems designed around site conditions, reliability requirements and long-term operation.' );
	$add( 'text', 'power_jump_label', 'Jump panel label', 'On this page' );
	foreach ( slc_power_jumps() as $jump ) {
		$add( 'text', $jump['field'], $jump['label'], $jump['label'] );
	}
	$add( 'text', 'power_hero_button', 'Hero button', 'Discuss your power project' );

	$add( 'tab', '', 'Power services' );
	$add( 'wysiwyg', 'power_services_intro', 'Intro', 'From grid-connected electrical infrastructure to remote solar, battery and hybrid systems, Streamline delivers power solutions matched to the operating requirements of the site.' );
	foreach ( slc_power_service_defaults() as $service ) {
		$n = $service['number'];
		$add( 'image', "power_service_{$n}_image", "Photograph {$n}" );
		$add( 'text', "power_service_{$n}_alt", "Photograph {$n} description", $service['alt'] );
		$add( 'text', "power_service_{$n}_kicker", "Service {$n} label", $service['kicker'] );
		$add( 'wysiwyg', "power_service_{$n}_title", "Service {$n} title", $service['title'], 'inline' );
		$add( 'wysiwyg', "power_service_{$n}_text", "Service {$n} body", $service['text'] );
		foreach ( $service['links'] as $link_index => $link ) {
			$link_number = $link_index + 1;
			$add( 'text', "power_service_{$n}_link_{$link_number}", "Service {$n} link {$link_number}", $link['label'] );
			$add( 'text', "power_service_{$n}_link_{$link_number}_url", "Service {$n} link {$link_number} URL", $link['url'], 'basic', 'Path or full URL.' );
		}
	}

	$add( 'tab', '', 'Power project' );
	$add( 'wysiwyg', 'power_projects_heading', 'Heading', 'Power Projects', 'inline' );
	$add( 'wysiwyg', 'power_projects_intro', 'Intro', 'Explore Streamline’s electrical, renewable energy and remote power projects. See how our teams install power systems around the equipment, site services and operating conditions they need to support.' );
	$add( 'image', 'power_project_image', 'Photograph' );
	$add( 'text', 'power_project_alt', 'Photograph description', 'Zero Emission Rooms at a remote site in warm evening light.' );
	$add( 'text', 'power_project_title', 'Title', 'Rio Tinto rail operations' );
	$add( 'wysiwyg', 'power_project_summary', 'Summary', 'ZER supplied 20-foot office configurations to support rail operations, providing relocatable infrastructure that meets the changing requirements of regional rail environments.' );
	$add( 'text', 'power_project_chip_1', 'Chip 1', 'Facilities' );
	$add( 'text', 'power_project_chip_2', 'Chip 2', 'Power' );
	$add( 'text', 'power_project_sector', 'Sector', 'Mining and resources' );
	$add( 'text', 'power_project_client', 'Client', 'Mining operator' );
	$add( 'text', 'power_project_location', 'Location', 'Pilbara, WA' );
	$add( 'text', 'power_projects_bar', 'Section button', 'View our projects' );
	$add( 'text', 'power_projects_url', 'Section button link', '/projects/', 'basic', 'Path or full URL.' );

	$add( 'tab', '', 'Power enquiry' );
	$add( 'wysiwyg', 'power_enquiry_heading', 'Heading', 'Discuss your power project', 'inline' );
	$add( 'wysiwyg', 'power_enquiry_body', 'Body', 'Whether you have a defined scope or need help developing the right solution, tell us what needs to be delivered and where. We can work to your requirements or help develop a practical power solution for the site.' );
	$add( 'text', 'power_enquiry_label', 'Button', 'Discuss your project' );

	return $items;
}

/**
 * Put the Power and Energy photographs into the image fields when those fields are empty.
 */
function slc_seed_power_images() {
	if ( '1' === get_option( 'slc_power_images_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$page = slc_power_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$assets = array(
		'power_hero_image'      => array( 'images/power/hero.jpg', 'Power and Energy hero, solar array and tower' ),
		'power_service_1_image' => array( 'images/power/cable-room.jpg', 'Power and Energy, cable room' ),
		'power_service_2_image' => array( 'images/power/remote-array.jpg', 'Power and Energy, solar array and tower' ),
		'power_service_4_image' => array( 'images/power/zer-compound.jpg', 'Power and Energy, Zero Emission Rooms on a gravel pad' ),
		'power_project_image'   => array( 'images/power/project.jpg', 'Power and Energy, remote Zero Emission Rooms' ),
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
		update_option( 'slc_power_images_seeded', '1', false );
	}
}

/**
 * Bring saved Power and Energy copy and photographs in line with the current WIP frame.
 *
 * Renewable and battery rows leave. A photograph changes only when that field
 * is still empty or still the previous theme file. Runs once.
 */
function slc_apply_power_wip_frame() {
	if ( '1' === get_option( 'slc_power_wip_frame' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) ) {
		return;
	}

	$page = slc_power_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$id   = $page->ID;
	$copy = array(
		array( 'power_heading', 'Power systems backed by construction and manufacturing', 'Power infrastructure<br>for critical operations' ),
		array( 'power_standfirst', 'Streamline installs and upgrades low-voltage, renewable, hybrid and stand-alone power systems, including monitoring and control. Our electrical and civil crews understand the groundworks, equipment connections and maintenance access required, allowing us to resolve site requirements before installation.', 'Streamline delivers electrical, renewable, hybrid and stand-alone power systems for communications infrastructure, modular facilities and operational sites. Our teams bring together electrical, civil and manufacturing capability to deliver practical systems designed around site conditions, reliability requirements and long-term operation.' ),
		array( 'power_jump_1', 'Related projects', 'Power Solutions' ),
		array( 'power_jump_2', 'How we deliver', 'Power Projects' ),
		array( 'power_jump_3', 'Why Streamline', 'How we deliver' ),
		array( 'power_service_1_title', 'Electrical work around the services you already use', 'Power infrastructure for your site and equipment' ),
		array( 'power_service_1_text', 'Your new supply is planned around the services you already use and the equipment you need to connect. Our electricians install and upgrade the low-voltage distribution supplying communications equipment and facilities, and modify existing site electrical installations.', 'We deliver electrical infrastructure for new and existing sites, including distribution, equipment connections and supporting civil works. Solutions are designed around the equipment being powered, existing site services and operational requirements.' ),
		array( 'power_service_1_alt', 'Cell tower and antennas.', 'Open switchboards in an electrical room.' ),
		array( 'power_service_2_title', 'Power designed for remote operation', 'Reliable power where the grid isn’t available' ),
		array( 'power_service_2_text', 'We plan your solar, battery or hybrid supply around the equipment it needs to power and the electricity already available at the site. Monitoring and control give your operators system status and performance information. Your maintenance team uses it to plan inspections and servicing before travelling to site.', 'We deliver solar, battery and hybrid power systems for remote infrastructure and operational sites. Systems are designed around load, required availability, site conditions and maintainability, with monitoring and control incorporated where required.' ),
		array( 'power_service_3_title', 'Electrical fit-out tested before deployment', 'Integrated power systems for modular infrastructure' ),
		array( 'power_service_3_text', 'We use the equipment load and cooling requirements to specify a Data Room’s power distribution and backup. At Embleton, we inspect and test the electrical fit-out before dispatch. Factory Acceptance Testing also checks how a Data Room’s power, cooling and controls operate together. Final connections to site power and networks are completed after installation, followed by integration and commissioning. Explore the power and backup options within our Data Rooms.', 'We integrate electrical distribution, backup power, monitoring and control within Communication Equipment Rooms, Modular Data Centres and other modular infrastructure. Systems can be installed and tested before deployment, reducing site work and simplifying final connection and commissioning.' ),
		array( 'power_service_3_link_1', 'Explore Communication Equipment Rooms.', 'Explore Communication Equipment Rooms' ),
		array( 'power_service_3_link_2', 'Explore Modular Data Centres.', 'Explore Modular Data Centres' ),
		array( 'power_service_4_title', 'Solar and battery power in Zero Emission Rooms', 'Off-grid power for Zero Emission Rooms' ),
		array( 'power_service_4_text', 'Our Zero Emission Rooms (ZER) give your crews offices and amenities with solar panels, battery storage and intelligent power management. ZER began with a requirement from our own remote crews. We developed and used the facilities on our own projects before offering them to other teams.', 'Zero Emission Rooms combine solar generation, battery storage and intelligent power management to support facilities without permanent mains power or a separate diesel generator. Developed originally for our own remote operations, ZER demonstrates how we integrate power and modular infrastructure into a complete solution.' ),
		array( 'power_service_4_link_1', 'Explore Zero Emission Rooms.', 'Explore Zero Emission Rooms' ),
		array( 'power_projects_bar', 'View our projects.', 'View our projects' ),
	);
	foreach ( $copy as $row ) {
		slc_replace_saved_copy( $id, $row[0], $row[1], $row[2] );
	}

	$tower = (int) slc_import_theme_asset( 'images/power/electrical.jpg', 'Power and Energy, cell tower and antennas' );
	$boards = (int) slc_import_theme_asset( 'images/power/switchboards.jpg', 'Power and Energy, switchboards' );
	$current = (int) get_post_meta( $id, 'power_service_1_image', true );
	if ( $tower && $boards && $current === $tower ) {
		update_field( 'power_service_1_image', $boards, $id );
	}

	$photos = array(
		2 => array( 'images/power/remote.jpg', 'Power and Energy, remote solar' ),
		3 => array( 'images/power/integrated.jpg', 'Power and Energy, integrated racks' ),
		4 => array( 'images/power/zer.jpg', 'Power and Energy, Zero Emission Rooms' ),
	);
	foreach ( $photos as $number => $asset ) {
		if ( (int) get_post_meta( $id, "power_service_{$number}_image", true ) ) {
			continue;
		}
		$attachment = (int) slc_import_theme_asset( $asset[0], $asset[1] );
		if ( $attachment ) {
			update_field( "power_service_{$number}_image", $attachment, $id );
		}
	}

	$settings = function_exists( 'slc_settings_post_id' ) ? slc_settings_post_id() : 0;
	if ( $settings ) {
		foreach ( array( 'menu_3_link_2_url' => '#renewable_and_hybrid_energy', 'menu_3_link_4_url' => '#battery_energy_storage' ) as $key => $fragment ) {
			$menu = (string) get_post_meta( $settings, $key, true );
			if ( false !== strpos( $menu, $fragment ) ) {
				update_field( $key, str_replace( $fragment, '', $menu ), $settings );
			}
		}
	}

	update_option( 'slc_power_wip_frame', '1', false );
}

/**
 * Bring the service cards in line with R07.
 *
 * The integrated-power card leaves the page. Photographs change only while
 * the field still points at the previous theme file. Runs once.
 */
function slc_apply_power_r07() {
	if ( '1' === get_option( 'slc_power_r07' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) || ! function_exists( 'slc_replace_saved_image' ) ) {
		return;
	}

	$page = slc_power_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$id = $page->ID;
	$copy = array(
		array( 'power_service_1_title', 'Power infrastructure for your site and equipment', 'Electrical infrastructure for critical operations' ),
		array( 'power_service_1_text', 'We deliver electrical infrastructure for new and existing sites, including distribution, equipment connections and supporting civil works. Solutions are designed around the equipment being powered, existing site services and operational requirements.', '<p>Streamline delivers electrical infrastructure for communications networks, industrial facilities and operational sites, including low-voltage distribution, equipment connections and supporting civil works.</p><p>Our capability also extends to the design, manufacture and integration of modular switchrooms and electrical rooms, bringing electrical equipment, distribution and supporting systems together within factory-built facilities that can be tested before deployment.</p>' ),
		array( 'power_service_1_alt', 'Open switchboards in an electrical room.', 'Cable trays, switchgear and cooling plant inside an electrical room.' ),
		array( 'power_service_2_title', 'Reliable power where the grid isn’t available', 'Reliable power beyond the grid' ),
		array( 'power_service_2_text', 'We deliver solar, battery and hybrid power systems for remote infrastructure and operational sites. Systems are designed around load, required availability, site conditions and maintainability, with monitoring and control incorporated where required.', '<p>Streamline delivers solar, battery and hybrid power systems for remote infrastructure and operational sites.</p><p>Systems are developed around the required electrical loads, availability, site conditions and maintenance requirements. Depending on the application, solutions can incorporate renewable generation, battery storage, backup generation and monitoring systems to provide reliable power where conventional grid supply is unavailable or unsuitable.</p>' ),
		array( 'power_service_2_link_1', 'Discuss your remote power project', 'Discuss your power requirements' ),
		array( 'power_service_4_kicker', '04 Zero Emission Rooms', '03 Zero Emission Rooms' ),
		array( 'power_service_4_title', 'Off-grid power for Zero Emission Rooms', 'Off-grid facilities without dependence on diesel generation.' ),
		array( 'power_service_4_text', 'Zero Emission Rooms combine solar generation, battery storage and intelligent power management to support facilities without permanent mains power or a separate diesel generator. Developed originally for our own remote operations, ZER demonstrates how we integrate power and modular infrastructure into a complete solution.', '<p>Streamline’s Zero Emission Rooms combine modular facilities with solar generation, battery storage and intelligent power management to support remote operations without permanent mains power or a separate diesel generator.</p><p>From individual offices and amenities to larger multi-building site compounds, ZER solutions can be configured to suit different workforce sizes and operational requirements. Developed originally for our own remote operations, ZER brings together Streamline’s power and modular manufacturing capabilities in a practical off-grid solution.</p>' ),
		array( 'power_service_4_alt', 'White Zero Emission Rooms with rooftop solar on red ground.', 'A row of Zero Emission Rooms on a gravel pad.' ),
	);
	foreach ( $copy as $row ) {
		slc_replace_saved_copy( $id, $row[0], $row[1], $row[2] );
	}

	slc_replace_saved_image( $id, 'power_service_1_image', 'images/power/switchboards.jpg', 'images/power/cable-room.jpg', 'Power and Energy, cable room' );
	slc_replace_saved_image( $id, 'power_service_2_image', 'images/power/remote.jpg', 'images/power/remote-array.jpg', 'Power and Energy, solar array and tower' );
	slc_replace_saved_image( $id, 'power_service_4_image', 'images/power/zer.jpg', 'images/power/zer-compound.jpg', 'Power and Energy, Zero Emission Rooms on a gravel pad' );

	update_option( 'slc_power_r07', '1', false );
}

/**
 * Match the Related projects heading to the hero link that jumps there.
 *
 * Replaces the heading only while it is still empty or still says
 * Related projects. Runs once.
 */
function slc_apply_power_projects_heading() {
	if ( '1' === get_option( 'slc_power_projects_heading' ) || ! function_exists( 'slc_replace_saved_copy' ) ) {
		return;
	}

	$page = slc_power_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	slc_replace_saved_copy( $page->ID, 'power_projects_heading', array( '', 'Related projects' ), 'Power Projects' );
	update_option( 'slc_power_projects_heading', '1', false );
}
