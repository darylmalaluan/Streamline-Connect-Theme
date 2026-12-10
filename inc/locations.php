<?php
/**
 * Locations page fields and the copy from the WIP Locations frame.
 *
 * @package StreamlineConnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'slc_prepare_locations_page', 1 );
add_action( 'acf/init', 'slc_seed_locations_image', 40 );

/**
 * The Locations page, which sits under Contact.
 *
 * @return WP_Post|null
 */
function slc_locations_page_post() {
	$page = get_page_by_path( 'contact/locations' );
	if ( $page instanceof WP_Post ) {
		return $page;
	}

	$page = get_page_by_path( 'locations' );
	return $page instanceof WP_Post ? $page : null;
}

/**
 * Whether a page is Locations.
 *
 * @param int $post_id Page id. Defaults to the queried page.
 * @return bool
 */
function slc_is_locations_page( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_queried_object_id();
	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return false;
	}

	if ( 'page-locations.php' === get_page_template_slug( $post_id ) ) {
		return true;
	}

	return 'locations' === get_post_field( 'post_name', $post_id );
}

/**
 * Publish Locations under Contact and use its template.
 *
 * The sitemap seeder no longer runs, so this assigns the template on its own.
 */
function slc_prepare_locations_page() {
	$contact = get_page_by_path( 'contact' );
	$parent  = $contact instanceof WP_Post ? (int) $contact->ID : 0;
	$page    = slc_locations_page_post();

	if ( ! $page instanceof WP_Post ) {
		$created = slc_ensure_page( 'Locations', 'locations', '', $parent );
		$page    = $created ? get_post( $created ) : null;
	}

	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$update = array( 'ID' => $page->ID );
	if ( 'publish' !== $page->post_status ) {
		$update['post_status'] = 'publish';
	}
	if ( $parent && (int) $page->post_parent !== $parent ) {
		$update['post_parent'] = $parent;
	}
	if ( 'Locations' !== $page->post_title ) {
		$update['post_title'] = 'Locations';
	}
	if ( 'locations' !== $page->post_name ) {
		$update['post_name'] = 'locations';
	}
	if ( count( $update ) > 1 ) {
		wp_update_post( $update );
	}

	if ( 'page-locations.php' !== get_page_template_slug( $page->ID ) ) {
		update_post_meta( $page->ID, '_wp_page_template', 'page-locations.php' );
	}

	if ( class_exists( 'WPSEO_Meta' ) && '' === (string) get_post_meta( $page->ID, '_yoast_wpseo_title', true ) ) {
		WPSEO_Meta::set_value( 'title', 'Locations in Western Australia | Streamline Connect', $page->ID );
		WPSEO_Meta::set_value( 'metadesc', 'Find Streamline Connect’s head office in Rivervale, manufacturing facility in Embleton and plant maintenance yard in High Wycombe, Western Australia.', $page->ID );
	}
}

/**
 * The three location cards, in frame order.
 *
 * @return array<int, array<string, string>>
 */
function slc_location_card_defaults() {
	return array(
		array(
			'title' => __( 'Head office', 'streamlineconnect' ),
			'place' => '10 Belmont Avenue<br>Rivervale WA 6103',
			'text'  => '',
			'phone' => '(08) 9303 9039',
			'email' => 'admin@streamlineconnect.com.au',
			'link'  => __( 'Get directions', 'streamlineconnect' ),
			'url'   => 'https://www.google.com/maps/search/?api=1&query=10+Belmont+Avenue%2C+Rivervale+WA+6103',
		),
		array(
			'title' => __( 'Manufacturing facility', 'streamlineconnect' ),
			'place' => __( 'Embleton, Western Australia', 'streamlineconnect' ),
			'text'  => __( "Streamline manufactures and tests modular Data Rooms and Facilities at Embleton.\n\nClients can inspect their Data Room and witness Factory Acceptance Testing before dispatch, with the people who assembled it available to discuss findings and resolve issues.", 'streamlineconnect' ),
			'phone' => '',
			'email' => '',
			'link'  => __( 'See how we manufacture and deliver', 'streamlineconnect' ),
			'url'   => '/about/how-we-deliver/',
		),
		array(
			'title' => __( 'Plant maintenance yard', 'streamlineconnect' ),
			'place' => __( 'High Wycombe, Western Australia', 'streamlineconnect' ),
			'text'  => __( 'Our High Wycombe yard supports the maintenance of the specialist construction plant used by Streamline’s civil crews.', 'streamlineconnect' ),
			'phone' => '',
			'email' => '',
			'link'  => '',
			'url'   => '',
		),
	);
}

/**
 * Location cards with saved copy.
 *
 * @return array<int, array<string, string>>
 */
function slc_location_cards() {
	$rows = slc_location_card_defaults();
	foreach ( $rows as $index => &$row ) {
		$n            = $index + 1;
		$row['title'] = slc_plain( "locations_card_{$n}_title", $row['title'] );
		$row['place'] = slc_rich( "locations_card_{$n}_place", $row['place'] );
		$row['text']  = '' !== $row['text'] ? slc_rich( "locations_card_{$n}_text", $row['text'] ) : '';
		$row['phone'] = slc_plain( "locations_card_{$n}_phone", $row['phone'] );
		$row['email'] = slc_plain( "locations_card_{$n}_email", $row['email'] );
		$row['link']  = slc_plain( "locations_card_{$n}_link", $row['link'] );
		$fallback     = $row['url'];
		if ( '' !== $fallback && 0 !== strpos( $fallback, 'http' ) && '#' !== substr( $fallback, 0, 1 ) ) {
			$fallback = slc_url( $fallback );
		}
		$row['url'] = '' !== $row['url'] ? slc_href( "locations_card_{$n}_url", $fallback ) : '';
	}
	unset( $row );

	return $rows;
}

/**
 * Locations fields, in page order.
 *
 * @return array<int, array<string, string>>
 */
function slc_locations_field_catalog() {
	$items = array();
	$add   = function ( $type, $name, $label, $default = '', $toolbar = 'basic', $instructions = '' ) use ( &$items ) {
		$items[] = array(
			'type'         => $type,
			'name'         => $name,
			'label'        => $label,
			'default'      => $default,
			'toolbar'      => $toolbar,
			'plain'        => true,
			'scope'        => 'locations',
			'instructions' => $instructions,
		);
	};

	$add( 'tab', '', 'Locations hero' );
	$add( 'image', 'locations_hero_image', 'Photograph', '', 'basic', 'Yard photograph behind the headline.' );
	$add( 'text', 'locations_hero_alt', 'Photograph description', 'A Streamline ute parked among white modular rooms, with a crew member walking through the yard.' );
	$add( 'text', 'locations_breadcrumb_home', 'Breadcrumb home', 'Home' );
	$add( 'text', 'locations_breadcrumb_parent', 'Breadcrumb parent', 'Contact' );
	$add( 'text', 'locations_breadcrumb_current', 'Breadcrumb current', 'Locations' );
	$add( 'wysiwyg', 'locations_heading', 'Heading', 'Locations', 'inline' );
	$add( 'wysiwyg', 'locations_standfirst', 'Standfirst', 'Streamline’s projects across Australia are supported by three Perth locations, each serving a different part of our business.' );

	$add( 'tab', '', 'Location cards' );
	foreach ( slc_location_card_defaults() as $index => $card ) {
		$n = $index + 1;
		$add( 'text', "locations_card_{$n}_title", "Card {$n} title", $card['title'] );
		$add( 'wysiwyg', "locations_card_{$n}_place", "Card {$n} place", $card['place'], 'inline' );
		if ( '' !== $card['phone'] || 1 === $n ) {
			$add( 'text', "locations_card_{$n}_phone", "Card {$n} phone", $card['phone'] );
			$add( 'text', "locations_card_{$n}_email", "Card {$n} email", $card['email'] );
		}
		if ( '' !== $card['text'] ) {
			$add( 'wysiwyg', "locations_card_{$n}_text", "Card {$n} text", $card['text'] );
		}
		if ( '' !== $card['link'] || 1 === $n ) {
			$add( 'text', "locations_card_{$n}_link", "Card {$n} link label", $card['link'] );
			$add( 'text', "locations_card_{$n}_url", "Card {$n} link", $card['url'], 'basic', 'Path or full URL.' );
		}
	}

	return $items;
}

/**
 * Put the yard photograph into the hero field when that field is empty.
 */
function slc_seed_locations_image() {
	if ( '1' === get_option( 'slc_locations_image_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$page = slc_locations_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$current = get_field( 'locations_hero_image', $page->ID );
	if ( function_exists( 'slc_attachment_exists' ) && slc_attachment_exists( slc_attachment_id( $current ) ) ) {
		update_option( 'slc_locations_image_seeded', '1', false );
		return;
	}

	$id = slc_import_theme_asset( 'images/locations/hero.jpg', 'Locations hero, Streamline yard' );
	if ( ! $id || ! update_field( 'locations_hero_image', $id, $page->ID ) ) {
		return;
	}

	slc_generate_theme_image_meta( $id );
	update_option( 'slc_locations_image_seeded', '1', false );
}
