<?php
/**
 * Capabilities page fields and the copy from the WIP Capabilities frame.
 *
 * @package StreamlineConnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'slc_prepare_capabilities_page', 25 );
add_action( 'acf/init', 'slc_seed_capabilities_images', 40 );
add_action( 'acf/init', 'slc_apply_capabilities_wip_frame', 43 );
add_action( 'acf/init', 'slc_seed_capabilities_equipped_image', 44 );

/**
 * Whether a page is the Capabilities page, not one of its children.
 *
 * @param int $post_id Page id. Defaults to the queried page.
 * @return bool
 */
function slc_is_capabilities_page( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_queried_object_id();
	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return false;
	}

	if ( 'page-capabilities.php' === get_page_template_slug( $post_id ) ) {
		return true;
	}

	return 'capabilities' === get_post_field( 'post_name', $post_id ) && ! wp_get_post_parent_id( $post_id );
}

/**
 * Use the Capabilities template so its fields appear in the editor.
 */
function slc_prepare_capabilities_page() {
	$page = get_page_by_path( 'capabilities' );
	if ( ! $page instanceof WP_Post || 'page-capabilities.php' === get_page_template_slug( $page->ID ) ) {
		return;
	}

	update_post_meta( $page->ID, '_wp_page_template', 'page-capabilities.php' );
}

/**
 * Capabilities fields, in page order.
 *
 * @return array<int, array<string, string>>
 */
function slc_capabilities_field_catalog() {
	$items = array();
	$add   = function ( $type, $name, $label, $default = '', $toolbar = 'basic', $instructions = '' ) use ( &$items ) {
		$items[] = array(
			'type'         => $type,
			'name'         => $name,
			'label'        => $label,
			'default'      => $default,
			'toolbar'      => $toolbar,
			'plain'        => true,
			'scope'        => 'capabilities',
			'instructions' => $instructions,
		);
	};

	$add( 'tab', '', 'Page hero' );
	$add( 'image', 'capabilities_hero_image', 'Photograph', '', 'basic', 'Construction plant behind the headline.' );
	$add( 'text', 'capabilities_hero_alt', 'Photograph description', 'Cable reel and bulldozer on a red-earth construction site.' );
	$add( 'text', 'capabilities_breadcrumb_home', 'Breadcrumb home', 'Home' );
	$add( 'text', 'capabilities_breadcrumb_current', 'Breadcrumb current', 'Capabilities' );
	$add( 'wysiwyg', 'capabilities_page_heading', 'Heading', 'Capabilities', 'inline' );
	$add( 'wysiwyg', 'capabilities_standfirst', 'Standfirst', 'Streamline brings together communications, power and modular infrastructure capability within one team. From design and construction through to manufacturing and commissioning, we provide a single point of accountability throughout delivery.' );
	$add( 'text', 'capabilities_jump_label', 'Jump panel label', 'Jump to a capability' );
	$add( 'text', 'capabilities_jump_1', 'Jump link 1', 'Communications infrastructure' );
	$add( 'text', 'capabilities_jump_2', 'Jump link 2', 'Power and energy' );
	$add( 'text', 'capabilities_jump_3', 'Jump link 3', 'Modular infrastructure' );

	$add( 'tab', '', 'Capability cards' );
	foreach ( slc_capabilities_card_defaults() as $index => $card ) {
		$n = $index + 1;
		$add( 'image', "capabilities_card_{$n}_image", $card['title'] . ' photograph' );
		$add( 'text', "capabilities_card_{$n}_alt", $card['title'] . ' photograph description', $card['alt'] );
		$add( 'wysiwyg', "capabilities_card_{$n}_title", $card['title'] . ' title', $card['heading'], 'inline' );
		$add( 'wysiwyg', "capabilities_card_{$n}_text", $card['title'] . ' description', $card['text'] );
		$add( 'text', "capabilities_card_{$n}_link", $card['title'] . ' link label', $card['link'] );
		$add( 'text', "capabilities_card_{$n}_url", $card['title'] . ' link', $card['url'], 'basic', 'Path or full URL.' );
	}

	$add( 'tab', '', 'Equipped to deliver' );
	$add( 'wysiwyg', 'capabilities_equipped_heading', 'Heading', 'Equipped to deliver,<br>wherever the work<br>takes us', 'inline' );
	$add( 'wysiwyg', 'capabilities_equipped_body', 'Body', 'Streamline has the people, specialist plant and experience to mobilise and deliver infrastructure across metropolitan, regional and remote Australia. From major operating sites to some of the country’s most isolated locations, we understand the planning, logistics and practical challenges involved in getting people, equipment and materials where they’re needed.' );
	$add( 'image', 'capabilities_equipped_image', 'Photograph', '', 'basic', 'Road train of containers and cable reels.' );
	$add( 'text', 'capabilities_equipped_alt', 'Photograph description', 'A Streamline road train carrying containers and cable reels on a red dirt road, with two workers standing nearby.' );

	$add( 'tab', '', 'Closing enquiry' );
	$add( 'wysiwyg', 'capabilities_enquiry_heading', 'Heading', 'Tell us about your project', 'inline' );
	$add( 'wysiwyg', 'capabilities_enquiry_body', 'Body', 'Tell us what you’re planning, and we’ll discuss which parts Streamline can deliver and how they fit the rest of the project.' );
	$add( 'text', 'capabilities_enquiry_label', 'Button', 'Discuss your project' );

	return $items;
}

/**
 * The three capability cards, in the order drawn.
 *
 * @return array<int, array<string, string>>
 */
function slc_capabilities_card_defaults() {
	return array(
		array(
			'title'   => __( 'Communications infrastructure', 'streamlineconnect' ),
			'jump'    => __( 'Communications infrastructure', 'streamlineconnect' ),
			'heading' => 'Communications<br>infrastructure',
			'text'    => __( 'Fibre, wireless and critical communications networks for telecommunications carriers, government, mining and industrial operations.', 'streamlineconnect' ),
			'link'    => __( 'Explore communications infrastructure', 'streamlineconnect' ),
			'url'     => '/capabilities/communications-infrastructure/',
			'file'    => 'images/capabilities/communications.jpg',
			'alt'     => __( 'Crane raising a communications mast on a remote site.', 'streamlineconnect' ),
			'anchor'  => 'communications_infrastructure',
		),
		array(
			'title'   => __( 'Power & energy', 'streamlineconnect' ),
			'jump'    => __( 'Power and energy', 'streamlineconnect' ),
			'heading' => 'Power &<br>energy',
			'text'    => __( 'Electrical infrastructure, solar, battery and hybrid power, and monitoring and control for operating sites and remote locations.', 'streamlineconnect' ),
			'link'    => __( 'Explore power and energy', 'streamlineconnect' ),
			'url'     => '/capabilities/power-and-energy/',
			'file'    => 'images/capabilities/power.png',
			'alt'     => __( 'Solar array in front of an equipment container and a communications tower.', 'streamlineconnect' ),
			'anchor'  => 'power_and_energy',
		),
		array(
			'title'   => __( 'Modular infrastructure', 'streamlineconnect' ),
			'jump'    => __( 'Modular infrastructure', 'streamlineconnect' ),
			'heading' => 'Modular<br>infrastructure',
			'text'    => __( 'Data Rooms and site Facilities, designed and manufactured in Western Australia.', 'streamlineconnect' ),
			'link'    => __( 'Explore modular infrastructure', 'streamlineconnect' ),
			'url'     => '/capabilities/modular-infrastructure/',
			'file'    => 'images/capabilities/modular.jpg',
			'alt'     => __( 'White Zero Emission Rooms on a prepared pad at dusk.', 'streamlineconnect' ),
			'anchor'  => 'modular_infrastructure',
		),
	);
}

/**
 * Hero links, in card order. Each one opens that capability page.
 *
 * @return array<int, array<string, string>>
 */
function slc_capabilities_jumps() {
	$rows = array();
	foreach ( slc_capabilities_card_defaults() as $index => $card ) {
		$n      = $index + 1;
		$rows[] = array(
			'label' => slc_plain( "capabilities_jump_{$n}", $card['jump'] ),
			'url'   => slc_href( "capabilities_card_{$n}_url", slc_url( $card['url'] ) ),
		);
	}

	return $rows;
}

/**
 * Capability cards with saved copy and links.
 *
 * @return array<int, array<string, string>>
 */
function slc_capabilities_cards() {
	$rows = slc_capabilities_card_defaults();
	foreach ( $rows as $index => &$row ) {
		$n              = $index + 1;
		$row['number']  = (string) $n;
		$row['image']   = "capabilities_card_{$n}_image";
		$row['alt']   = slc_plain( "capabilities_card_{$n}_alt", $row['alt'] );
		$row['link']  = slc_plain( "capabilities_card_{$n}_link", $row['link'] );
		$row['url']   = slc_href( "capabilities_card_{$n}_url", slc_url( $row['url'] ) );
		$row['text']  = slc_rich( "capabilities_card_{$n}_text", $row['text'] );
	}
	unset( $row );

	return $rows;
}

/**
 * Put the Figma photographs into the Capabilities image fields when those fields are empty.
 */
function slc_seed_capabilities_images() {
	if ( '1' === get_option( 'slc_capabilities_images_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$page = get_page_by_path( 'capabilities' );
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$assets = array(
		'capabilities_hero_image'    => array( 'images/capabilities/hero.png', 'Capabilities hero, cable reel and bulldozer' ),
		'capabilities_card_1_image'  => array( 'images/capabilities/communications.jpg', 'Capabilities, communications mast install' ),
		'capabilities_card_2_image'  => array( 'images/capabilities/power.png', 'Capabilities, solar array and tower' ),
		'capabilities_card_3_image'  => array( 'images/capabilities/modular.jpg', 'Capabilities, Zero Emission Rooms' ),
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
		update_option( 'slc_capabilities_images_seeded', '1', false );
	}
}

/**
 * Point the saved Capabilities photographs at the current WIP frame.
 *
 * Card two was Modular and card three was Power. The frame puts Power
 * second and Modular third, and replaces the Communications and Modular
 * photographs with the ones already used on Home. Runs once.
 */
function slc_apply_capabilities_wip_frame() {
	if ( '1' === get_option( 'slc_capabilities_wip_frame' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$page = get_page_by_path( 'capabilities' );
	if ( ! $page instanceof WP_Post || 0 !== (int) $page->post_parent ) {
		return;
	}

	$old_comms = (int) slc_import_theme_asset( 'images/capabilities/communications.png', 'Capabilities, communications tower' );
	$comms     = (int) slc_import_theme_asset( 'images/capabilities/communications.jpg', 'Capabilities, communications mast install' );
	$old_mod   = (int) slc_import_theme_asset( 'images/capabilities/modular.png', 'Capabilities, modular equipment room' );
	$modular   = (int) slc_import_theme_asset( 'images/capabilities/modular.jpg', 'Capabilities, Zero Emission Rooms' );
	$power     = (int) slc_import_theme_asset( 'images/capabilities/power.png', 'Capabilities, solar array and tower' );
	if ( ! $comms || ! $modular || ! $power ) {
		return;
	}

	$id    = $page->ID;
	$ready = true;
	$card1 = (int) get_post_meta( $id, 'capabilities_card_1_image', true );
	$card2 = (int) get_post_meta( $id, 'capabilities_card_2_image', true );
	$card3 = (int) get_post_meta( $id, 'capabilities_card_3_image', true );

	if ( $old_comms && $card1 === $old_comms && ! update_field( 'capabilities_card_1_image', $comms, $id ) ) {
		$ready = false;
	}
	if ( $old_mod && $power && $card2 === $old_mod && $card3 === $power ) {
		if ( ! update_field( 'capabilities_card_2_image', $power, $id ) || ! update_field( 'capabilities_card_3_image', $modular, $id ) ) {
			$ready = false;
		}
	}

	if ( $ready ) {
		update_option( 'slc_capabilities_wip_frame', '1', false );
	}
}

/**
 * Put the Equipped to deliver photograph into its field when that field is empty.
 * Runs once. Leaves the earlier Capabilities photographs where they are.
 */
function slc_seed_capabilities_equipped_image() {
	if ( '1' === get_option( 'slc_capabilities_equipped_image' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$page = get_page_by_path( 'capabilities' );
	if ( ! $page instanceof WP_Post || 0 !== (int) $page->post_parent ) {
		return;
	}

	$current = get_field( 'capabilities_equipped_image', $page->ID );
	if ( function_exists( 'slc_attachment_exists' ) && slc_attachment_exists( slc_attachment_id( $current ) ) ) {
		update_option( 'slc_capabilities_equipped_image', '1', false );
		return;
	}

	$id = slc_import_theme_asset( 'images/capabilities/equipped.jpg', 'Capabilities, road train of containers and cable reels' );
	if ( $id && update_field( 'capabilities_equipped_image', $id, $page->ID ) ) {
		update_option( 'slc_capabilities_equipped_image', '1', false );
	}
}
