<?php
/**
 * Projects listing page. Cards come from published projects.
 *
 * @package StreamlineConnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'slc_prepare_projects_page', 25 );
add_action( 'acf/init', 'slc_seed_projects_image', 40 );
add_action( 'acf/init', 'slc_apply_projects_wip_frame', 43 );

/**
 * The Projects page.
 *
 * @return WP_Post|null
 */
function slc_projects_page_post() {
	$page = get_page_by_path( 'projects' );
	return $page instanceof WP_Post ? $page : null;
}

/**
 * Whether a page is the Projects listing.
 *
 * @param int $post_id Page id. Defaults to the queried page.
 * @return bool
 */
function slc_is_projects_page( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_queried_object_id();
	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return false;
	}

	if ( 'page-projects.php' === get_page_template_slug( $post_id ) ) {
		return true;
	}

	return 'projects' === get_post_field( 'post_name', $post_id ) && ! wp_get_post_parent_id( $post_id );
}

/**
 * Use the Projects template so its fields appear in the editor.
 */
function slc_prepare_projects_page() {
	$page = slc_projects_page_post();
	if ( ! $page instanceof WP_Post || 'page-projects.php' === get_page_template_slug( $page->ID ) ) {
		return;
	}

	update_post_meta( $page->ID, '_wp_page_template', 'page-projects.php' );
}

/**
 * Listing copy, in page order.
 *
 * @return array<int, array<string, string>>
 */
function slc_projects_field_catalog() {
	$items = array();
	$add   = function ( $type, $name, $label, $default = '', $toolbar = 'basic', $instructions = '' ) use ( &$items ) {
		$items[] = array(
			'type'         => $type,
			'name'         => $name,
			'label'        => $label,
			'default'      => $default,
			'toolbar'      => $toolbar,
			'plain'        => true,
			'scope'        => 'projects',
			'instructions' => $instructions,
		);
	};

	$add( 'tab', '', 'Listing hero' );
	$add( 'text', 'projects_breadcrumb_home', 'Breadcrumb home', 'Home' );
	$add( 'text', 'projects_breadcrumb_current', 'Breadcrumb current', 'Projects' );
	$add( 'text', 'projects_heading', 'Heading', 'Projects' );
	$add( 'wysiwyg', 'projects_intro', 'Introduction', 'Explore projects across communications, power and modular infrastructure, from metropolitan and regional sites to some of Australia’s most remote operating environments.' );
	$add( 'image', 'projects_hero_image', 'Photograph' );
	$add( 'text', 'projects_hero_alt', 'Photograph description', 'Modular buildings, a solar array, and a communications tower on red outback ground.' );

	$add( 'tab', '', 'Listing cards' );
	$add( 'text', 'projects_list_heading', 'Heading', 'Our Projects' );
	$add( 'text', 'projects_filter_all', 'All projects filter', 'All projects' );
	$add( 'text', 'projects_filter_communications', 'Communications filter', 'Communications infrastructure' );
	$add( 'text', 'projects_filter_power', 'Power filter', 'Power and energy' );
	$add( 'text', 'projects_filter_modular', 'Modular filter', 'Modular infrastructure' );
	$add( 'text', 'projects_filter_data', 'Data rooms filter', 'Data rooms' );
	$add( 'text', 'projects_client_label', 'Client label', 'Client' );
	$add( 'text', 'projects_region_label', 'Region label', 'Region' );
	$add( 'text', 'projects_view_label', 'View label', 'View project' );

	$add( 'tab', '', 'Listing enquiry' );
	$add( 'wysiwyg', 'projects_enquiry_body', 'Body', 'Whether your scope is already defined or you need help developing the solution, talk to us about what you’re looking to deliver.' );

	return $items;
}

/**
 * A saved project value, ignoring the case study prompts.
 *
 * @param int    $post_id Project id.
 * @param string $key     Field name.
 * @return string
 */
function slc_project_card_text( $post_id, $key ) {
	if ( ! function_exists( 'get_field' ) ) {
		return '';
	}

	$value = get_field( $key, $post_id );
	if ( ! is_string( $value ) ) {
		return '';
	}

	$value = trim( wp_strip_all_tags( $value ) );
	return $value;
}

/**
 * One listing card for each published project.
 *
 * @return array<int, array<string, mixed>>
 */
function slc_project_listing_cards() {
	$cards = array();

	foreach ( slc_project_posts() as $project ) {
		$image_id = function_exists( 'slc_attachment_id' ) ? slc_attachment_id( get_field( 'case_feature_image', $project->ID ) ) : 0;
		$image    = ( $image_id && function_exists( 'slc_attachment_exists' ) && slc_attachment_exists( $image_id ) ) ? $image_id : 0;
		$alt      = function_exists( 'slc_project_public_text' ) ? slc_project_public_text( $project->ID, 'case_feature_alt' ) : '';
		if ( '' === $alt && $image ) {
			$alt = trim( (string) get_post_meta( $image, '_wp_attachment_image_alt', true ) );
		}
		if ( '' === $alt ) {
			$alt = get_the_title( $project );
		}

		$client = slc_project_card_text( $project->ID, 'case_client' );
		$region = slc_project_card_text( $project->ID, 'case_location' );
		$labels = array();
		$keys   = array();
		if ( function_exists( 'slc_project_capability_names' ) ) {
			foreach ( slc_project_capability_names( $project->ID ) as $name ) {
				$key = slc_project_filter_key( $name );
				if ( 'data room' === $key ) {
					$key = 'data rooms';
				}
				if ( '' === $key ) {
					continue;
				}
				$keys[]   = $key;
				$labels[] = slc_project_filter_label( $name );
			}
		}

		$cards[] = array(
			'id'         => $project->ID,
			'url'        => get_permalink( $project ),
			'title'      => get_the_title( $project ),
			'capability' => implode( ' / ', $labels ),
			'filters'    => array_values( array_unique( $keys ) ),
			'client'     => '' !== $client ? $client : __( 'Company name', 'streamlineconnect' ),
			'region'     => '' !== $region ? $region : __( 'Project location', 'streamlineconnect' ),
			'image'      => $image,
			'alt'        => $alt,
		);
	}

	return $cards;
}

/**
 * Put the listing photograph into the hero field when that field is empty.
 */
function slc_seed_projects_image() {
	if ( '1' === get_option( 'slc_projects_image_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$page = slc_projects_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$current = get_field( 'projects_hero_image', $page->ID );
	if ( function_exists( 'slc_attachment_exists' ) && slc_attachment_exists( slc_attachment_id( $current ) ) ) {
		update_option( 'slc_projects_image_seeded', '1', false );
		return;
	}

	$id = slc_import_theme_asset( 'images/projects/hero-outback.jpg', 'Projects hero, outback modular and communications site' );
	if ( $id && update_field( 'projects_hero_image', $id, $page->ID ) ) {
		update_option( 'slc_projects_image_seeded', '1', false );
	}
}

/**
 * Filter requested in the projects URL, or all projects.
 *
 * @return string
 */
function slc_requested_project_filter() {
	$raw = filter_input( INPUT_GET, 'project-filter', FILTER_UNSAFE_RAW );
	if ( ! is_string( $raw ) || '' === $raw ) {
		return 'all';
	}

	$key = strtolower( sanitize_text_field( wp_unslash( $raw ) ) );
	$key = trim( (string) preg_replace( '/[^a-z0-9]+/', ' ', $key ) );
	$filters = slc_project_filters();

	return isset( $filters[ $key ] ) ? $key : 'all';
}

/**
 * Filter chips for the projects listing.
 *
 * @return array<string, array<int, string>>
 */
function slc_project_filters() {
	return array(
		'all'                           => array( 'projects_filter_all', 'All projects' ),
		'communications infrastructure' => array( 'projects_filter_communications', 'Communications infrastructure' ),
		'power and energy'              => array( 'projects_filter_power', 'Power and energy' ),
		'modular infrastructure'        => array( 'projects_filter_modular', 'Modular infrastructure' ),
		'data rooms'                    => array( 'projects_filter_data', 'Data rooms' ),
	);
}

/**
 * A capability name reduced to the filter it belongs to.
 *
 * @param string $name Capability name.
 * @return string
 */
function slc_project_filter_key( $name ) {
	$key = html_entity_decode( (string) $name, ENT_QUOTES, 'UTF-8' );
	$key = str_replace( '&', 'and', $key );
	$key = strtolower( $key );
	$key = preg_replace( '/[^a-z0-9]+/', ' ', $key );

	return trim( (string) $key );
}

/**
 * The capability tag shown on a project card.
 *
 * @param string $name Capability name.
 * @return string
 */
function slc_project_filter_label( $name ) {
	$key    = slc_project_filter_key( $name );
	$labels = array(
		'communications infrastructure' => 'Communications infrastructure',
		'power and energy'              => 'Power and energy',
		'modular infrastructure'        => 'Modular infrastructure',
		'data rooms'                    => 'Data rooms',
		'data room'                     => 'Data rooms',
	);

	return isset( $labels[ $key ] ) ? $labels[ $key ] : $name;
}

/**
 * Bring saved Projects listing copy in line with the current WIP frame.
 *
 * The hero photograph stays. Runs once.
 */
function slc_apply_projects_wip_frame() {
	if ( '1' === get_option( 'slc_projects_wip_frame' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) ) {
		return;
	}

	$page = slc_projects_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	slc_replace_saved_copy( $page->ID, 'projects_intro', 'From communications networks to power systems and modular facilities, see Streamline\'s experience on actual projects. These case studies cover the challenges clients faced, the work our teams undertook and what they delivered.', 'Explore projects across communications, power and modular infrastructure, from metropolitan and regional sites to some of Australia’s most remote operating environments.' );
	slc_replace_saved_copy( $page->ID, 'projects_list_heading', 'Project case studies', 'Our Projects' );

	update_option( 'slc_projects_wip_frame', '1', false );
}
