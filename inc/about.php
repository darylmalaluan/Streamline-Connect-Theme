<?php
/**
 * About page fields and the copy from the WIP About frame.
 *
 * @package StreamlineConnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'slc_prepare_about_page', 25 );
add_action( 'acf/init', 'slc_seed_about_images', 40 );
add_action( 'acf/init', 'slc_apply_about_wip_frame', 43 );

/**
 * Whether a page is the About page, not one of its children.
 *
 * @param int $post_id Page id. Defaults to the queried page.
 * @return bool
 */
function slc_is_about_page( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_queried_object_id();
	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return false;
	}

	if ( 'page-about.php' === get_page_template_slug( $post_id ) ) {
		return true;
	}

	return 'about' === get_post_field( 'post_name', $post_id ) && ! wp_get_post_parent_id( $post_id );
}

/**
 * Use the About template so its fields appear in the editor.
 */
function slc_prepare_about_page() {
	$page = get_page_by_path( 'about' );
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	if ( 'page-about.php' === get_page_template_slug( $page->ID ) ) {
		return;
	}

	update_post_meta( $page->ID, '_wp_page_template', 'page-about.php' );
}

/**
 * About fields, in page order. Class and id fields stay off; the page uses the shared theme classes.
 *
 * @return array<int, array<string, string>>
 */
function slc_about_field_catalog() {
	$items = array();
	$add   = function ( $type, $name, $label, $default = '', $toolbar = 'basic', $instructions = '' ) use ( &$items ) {
		$items[] = array(
			'type'         => $type,
			'name'         => $name,
			'label'        => $label,
			'default'      => $default,
			'toolbar'      => $toolbar,
			'plain'        => true,
			'scope'        => 'about',
			'instructions' => $instructions,
		);
	};

	$add( 'tab', '', 'Hero' );
	$add( 'image', 'about_hero_image', 'Photograph', '', 'basic', 'Construction scene. Shown behind the headline.' );
	$add( 'text', 'about_hero_alt', 'Photograph description', 'Operator in a tracked machine beside a truck on a construction site at dusk.' );
	$add( 'text', 'about_breadcrumb_home', 'Breadcrumb home', 'Home' );
	$add( 'text', 'about_breadcrumb_current', 'Breadcrumb current', 'About' );
	$add( 'wysiwyg', 'about_heading', 'Heading', 'About Streamline', 'inline' );
	$add( 'wysiwyg', 'about_standfirst', 'Standfirst', 'Streamline Connect is an Australian infrastructure company delivering communications, power and modular infrastructure across metropolitan, regional and remote Australia. We bring together design, construction, manufacturing and integration capability within one organisation.' );
	$add( 'text', 'about_jump_label', 'Jump panel label', 'On this page' );
	$add( 'text', 'about_jump_1', 'Jump link 1', 'Explore Streamline' );
	$add( 'text', 'about_jump_2', 'Jump link 2', 'The people behind the work' );

	$add( 'tab', '', 'Quote' );
	$add( 'wysiwyg', 'about_quote', 'Quote', 'Good work speaks for itself.', 'inline' );
	$add( 'wysiwyg', 'about_quote_body', 'Supporting line', 'We focus on delivering what we promise, doing the work well and building relationships that last beyond the project.' );

	$add( 'tab', '', 'People' );
	$add( 'wysiwyg', 'about_people_heading', 'Heading', 'The people behind the work', 'inline' );
	$add( 'wysiwyg', 'about_people_body', 'Body', "Our capability comes from the people who deliver the work. Across construction, electrical, communications, manufacturing and project delivery, our teams bring practical experience to the projects we undertake.\n\nWe want good people to build long-term careers at Streamline, developing their expertise, taking on greater responsibility and helping us build the capability we need for the future." );
	foreach ( slc_about_people_defaults() as $index => $person ) {
		$n = $index + 1;
		$add( 'image', "about_people_{$n}_image", "Photograph {$n}" );
		$add( 'text', "about_people_{$n}_alt", "Photograph {$n} description", $person['alt'] );
	}

	$add( 'tab', '', 'Explore' );
	$add( 'wysiwyg', 'about_explore_heading', 'Heading', 'Explore Streamline', 'inline' );
	foreach ( slc_about_explore_defaults() as $index => $card ) {
		$n = $index + 1;
		$add( 'image', "about_explore_{$n}_image", $card['kicker'] . ' photograph' );
		$add( 'text', "about_explore_{$n}_alt", $card['kicker'] . ' photograph description', $card['alt'] );
		$add( 'text', "about_explore_{$n}_kicker", $card['kicker'] . ' label', $card['kicker'] );
		$add( 'wysiwyg', "about_explore_{$n}_title", $card['kicker'] . ' title', $card['title'], 'inline' );
		$add( 'wysiwyg', "about_explore_{$n}_text", $card['kicker'] . ' description', $card['text'] );
		$add( 'text', "about_explore_{$n}_link", $card['kicker'] . ' link label', $card['link'] );
		$add( 'text', "about_explore_{$n}_url", $card['kicker'] . ' link', $card['url'], 'basic', 'Path or full URL.' );
	}

	$add( 'tab', '', 'About enquiry' );
	$add( 'wysiwyg', 'about_enquiry_heading', 'Heading', 'Discuss your project', 'inline' );

	return $items;
}

/**
 * Fallback photographs and descriptions for the nine-image band, in reading order.
 *
 * @return array<int, array<string, string>>
 */
function slc_about_people_defaults() {
	return array(
		array(
			'file' => 'images/about/people-1.png',
			'alt'  => __( 'Three people at the doorway of a white container.', 'streamlineconnect' ),
		),
		array(
			'file' => 'images/about/people-2.png',
			'alt'  => __( 'A worker looking up at overhead pipework.', 'streamlineconnect' ),
		),
		array(
			'file' => 'images/about/people-incident.jpg',
			'alt'  => __( 'A crew in front of an Incident Management container.', 'streamlineconnect' ),
		),
		array(
			'file' => 'images/about/people-tower.jpg',
			'alt'  => __( 'A crew member looking up at a communications tower and crane.', 'streamlineconnect' ),
		),
		array(
			'file' => 'images/about/people-plant.jpg',
			'alt'  => __( 'Three crew members beside a truck and an excavator.', 'streamlineconnect' ),
		),
		array(
			'file' => 'images/about/people-6.png',
			'alt'  => __( 'People and a tower structure on a site.', 'streamlineconnect' ),
		),
		array(
			'file' => 'images/about/people-7.png',
			'alt'  => __( 'Two people working at a mast with dishes.', 'streamlineconnect' ),
		),
		array(
			'file' => 'images/about/people-8.png',
			'alt'  => __( 'A crew on a prepared site.', 'streamlineconnect' ),
		),
		array(
			'file' => 'images/about/people-9.png',
			'alt'  => __( 'A crew beside an excavator on red earth.', 'streamlineconnect' ),
		),
	);
}

/**
 * Explore cards. Destinations are the pages already in the site map.
 *
 * @return array<int, array<string, string>>
 */
function slc_about_explore_defaults() {
	return array(
		array(
			'kicker' => __( 'Our Story', 'streamlineconnect' ),
			'title'  => __( 'How Streamline has evolved', 'streamlineconnect' ),
			'text'   => __( 'Streamline Connect was established with a clear ambition to build a broader communications infrastructure business. See how that vision has evolved into the business we are today.', 'streamlineconnect' ),
			'link'   => __( 'Read our story', 'streamlineconnect' ),
			'url'    => '/about/our-story/',
			'file'   => 'images/about/explore-1.jpg',
			'alt'    => __( 'Streamline ute parked in open country at sunset.', 'streamlineconnect' ),
		),
		array(
			'kicker' => __( 'Leadership', 'streamlineconnect' ),
			'title'  => __( 'Experienced leadership with deep roots in the business', 'streamlineconnect' ),
			'text'   => __( 'Streamline remains founder-led, supported by a leadership team with experience across construction, communications, power, manufacturing and project delivery.', 'streamlineconnect' ),
			'link'   => __( 'Meet our leadership team', 'streamlineconnect' ),
			'url'    => '/about/leadership/',
			'file'   => 'images/about/explore-2.jpg',
			'alt'    => __( 'Two people walking a site track toward a tower.', 'streamlineconnect' ),
		),
		array(
			'kicker' => __( 'How We Deliver', 'streamlineconnect' ),
			'title'  => __( 'From planning through<br>to delivery', 'streamlineconnect' ),
			'text'   => __( 'See how we bring together design, construction, manufacturing, installation and commissioning, with the flexibility to deliver a defined scope or help develop the solution.', 'streamlineconnect' ),
			'link'   => __( 'See how we deliver', 'streamlineconnect' ),
			'url'    => '/home/#how_we_deliver',
			'file'   => 'images/about/explore-3.png',
			'alt'    => __( 'Crew handling a cable reel from a truck.', 'streamlineconnect' ),
		),
	);
}

/**
 * Hero jump links.
 *
 * @return array<int, array<string, string>>
 */
function slc_about_jumps() {
	$rows = array(
		array(
			'field' => 'about_jump_1',
			'label' => __( 'Explore Streamline', 'streamlineconnect' ),
			'url'   => '#explore_streamline',
		),
		array(
			'field' => 'about_jump_2',
			'label' => __( 'The people behind the work', 'streamlineconnect' ),
			'url'   => '#the_people_behind_the_work',
		),
	);

	foreach ( $rows as &$row ) {
		$row['label'] = slc_plain( $row['field'], $row['label'] );
	}
	unset( $row );

	return $rows;
}

/**
 * Nine photographs in reading order.
 *
 * @return array<int, array<string, string>>
 */
function slc_about_people() {
	$rows = slc_about_people_defaults();
	foreach ( $rows as $index => &$row ) {
		$n             = $index + 1;
		$row['field']  = "about_people_{$n}_image";
		$row['alt']    = slc_plain( "about_people_{$n}_alt", $row['alt'] );
	}
	unset( $row );

	return $rows;
}

/**
 * Explore cards with saved titles, copy, and links.
 *
 * @return array<int, array<string, string>>
 */
function slc_about_explore() {
	$rows = slc_about_explore_defaults();
	foreach ( $rows as $index => &$row ) {
		$n               = $index + 1;
		$row['image']    = "about_explore_{$n}_image";
		$row['kicker']   = slc_plain( "about_explore_{$n}_kicker", $row['kicker'] );
		$row['title']    = slc_inline( "about_explore_{$n}_title", $row['title'] );
		$row['link']     = slc_plain( "about_explore_{$n}_link", $row['link'] );
		$row['alt']      = slc_plain( "about_explore_{$n}_alt", $row['alt'] );
		$row['url']      = slc_href( "about_explore_{$n}_url", slc_url( $row['url'] ) );
		$row['text']     = slc_rich( "about_explore_{$n}_text", $row['text'] );
	}
	unset( $row );

	return $rows;
}

/**
 * One people-band photograph.
 *
 * @param array<string, string> $shot Photograph row.
 * @return string
 */
function slc_about_shot( $shot ) {
	return slc_picture(
		array(
			'field'  => $shot['field'],
			'file'   => $shot['file'],
			'width'  => 900,
			'height' => 600,
			'alt'    => $shot['alt'],
		)
	);
}

/**
 * Put the Figma photographs into the About image fields when those fields are empty.
 */
function slc_seed_about_images() {
	if ( '1' === get_option( 'slc_about_images_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$page = get_page_by_path( 'about' );
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$assets = array(
		'about_hero_image'       => array( 'images/about/hero.jpg', 'About hero, construction site at dusk' ),
		'about_proximity_image'  => array( 'images/about/proximity.png', 'About, crew in front of modular containers' ),
		'about_people_1_image'   => array( 'images/about/people-1.png', 'About people 1' ),
		'about_people_2_image'   => array( 'images/about/people-2.png', 'About people 2' ),
		'about_people_3_image'   => array( 'images/about/people-incident.jpg', 'About, crew at the Incident Management container' ),
		'about_people_4_image'   => array( 'images/about/people-tower.jpg', 'About, crew member at a communications tower' ),
		'about_people_5_image'   => array( 'images/about/people-plant.jpg', 'About, crew beside a truck and excavator' ),
		'about_people_6_image'   => array( 'images/about/people-6.png', 'About people 6' ),
		'about_people_7_image'   => array( 'images/about/people-7.png', 'About people 7' ),
		'about_people_8_image'   => array( 'images/about/people-8.png', 'About people 8' ),
		'about_people_9_image'   => array( 'images/about/people-9.png', 'About people 9' ),
		'about_explore_1_image'  => array( 'images/about/explore-1.jpg', 'About, how Streamline has grown' ),
		'about_explore_2_image'  => array( 'images/about/explore-2.jpg', 'About, leadership' ),
		'about_explore_3_image'  => array( 'images/about/explore-3.png', 'About, how we deliver' ),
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
		update_option( 'slc_about_images_seeded', '1', false );
	}
}

/**
 * Bring saved About copy and photographs in line with the current WIP frame.
 *
 * Proximity to the work leaves. A people photograph changes only when that
 * field still points at the previous theme file. Runs once.
 */
function slc_apply_about_wip_frame() {
	if ( '1' === get_option( 'slc_about_wip_frame' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) ) {
		return;
	}

	$page = get_page_by_path( 'about' );
	if ( ! $page instanceof WP_Post || wp_get_post_parent_id( $page->ID ) ) {
		return;
	}

	$id   = $page->ID;
	$copy = array(
		array( 'about_standfirst', 'Streamline Connect delivers communications networks, power systems and modular infrastructure across Australia, including remote sites and live mine and rail operations. Our Belmont head office, Embleton manufacturing facility and High Wycombe plant maintenance yard are based in Western Australia.', 'Streamline Connect is an Australian infrastructure company delivering communications, power and modular infrastructure across metropolitan, regional and remote Australia. We bring together design, construction, manufacturing and integration capability within one organisation.' ),
		array( 'about_jump_1', 'Proximity to the work', 'Explore Streamline' ),
		array( 'about_jump_2', 'Our people', 'The people behind the work' ),
		array( 'about_quote', 'Our founders, Tony Farrell and Nick Jenkins, wanted the freedom to make decisions and do the job right. We still expect the people making commitments to understand what the work will require on site.', 'Good work speaks for itself.' ),
		array( 'about_people_heading', 'Our people', 'The people behind the work' ),
		array( 'about_people_body', 'Our site teams include civil crews, electricians and communications technicians. We want our people to have a future here, with opportunities to lead projects and develop teams of their own.', "Our capability comes from the people who deliver the work. Across construction, electrical, communications, manufacturing and project delivery, our teams bring practical experience to the projects we undertake.\n\nWe want good people to build long-term careers at Streamline, developing their expertise, taking on greater responsibility and helping us build the capability we need for the future." ),
		array( 'about_explore_1_title', 'How Streamline has grown', 'How Streamline has evolved' ),
		array( 'about_explore_1_text', 'Trace Streamline Connect’s development from its telecommunications heritage to its establishment in 2018 and expansion into power and modular manufacturing.', 'Streamline Connect was established with a clear ambition to build a broader communications infrastructure business. See how that vision has evolved into the business we are today.' ),
		array( 'about_explore_2_title', 'Leadership', 'Experienced leadership with deep roots in the business' ),
		array( 'about_explore_2_text', 'Our leaders work directly with clients and project teams, taking responsibility for the commitments we make and the work we deliver.', 'Streamline remains founder-led, supported by a leadership team with experience across construction, communications, power, manufacturing and project delivery.' ),
		array( 'about_explore_3_title', 'How we deliver', 'From planning through<br>to delivery' ),
		array( 'about_explore_3_text', 'We work from design through to commissioning, with support continuing after handover. Our own crews and technical teams handle the core work, with construction and manufacturing planned together when a project needs both.', 'See how we bring together design, construction, manufacturing, installation and commissioning, with the flexibility to deliver a defined scope or help develop the solution.' ),
		array( 'about_people_3_alt', 'A worker inside an equipment cabinet.', 'A crew in front of an Incident Management container.' ),
		array( 'about_people_4_alt', 'A worker on a steel structure.', 'A crew member looking up at a communications tower and crane.' ),
		array( 'about_people_5_alt', 'Welding, with sparks.', 'Three crew members beside a truck and an excavator.' ),
	);
	foreach ( $copy as $row ) {
		slc_replace_saved_copy( $id, $row[0], $row[1], $row[2] );
	}

	$replacements = array(
		3 => array( 'images/about/people-3.png', 'images/about/people-incident.jpg', 'About, crew at the Incident Management container' ),
		4 => array( 'images/about/people-4.png', 'images/about/people-tower.jpg', 'About, crew member at a communications tower' ),
		5 => array( 'images/about/people-5.png', 'images/about/people-plant.jpg', 'About, crew beside a truck and excavator' ),
	);
	foreach ( $replacements as $number => $asset ) {
		$previous = (int) slc_import_theme_asset( $asset[0], 'About people ' . $number );
		$next     = (int) slc_import_theme_asset( $asset[1], $asset[2] );
		$current  = (int) get_post_meta( $id, "about_people_{$number}_image", true );
		if ( $previous && $next && $current === $previous ) {
			update_field( "about_people_{$number}_image", $next, $id );
		}
	}

	$settings = function_exists( 'slc_settings_post_id' ) ? slc_settings_post_id() : 0;
	if ( $settings ) {
		slc_replace_saved_copy( $settings, 'menu_about_section_1', 'Proximity to the work', 'Explore Streamline' );
		slc_replace_saved_copy( $settings, 'menu_about_section_2', 'Our people', 'The people behind the work' );
		$fragments = array(
			'menu_about_section_1_url' => array( '#proximity_to_the_work', '#explore_streamline' ),
			'menu_about_section_2_url' => array( '#our_people', '#the_people_behind_the_work' ),
		);
		foreach ( $fragments as $key => $swap ) {
			$menu = (string) get_post_meta( $settings, $key, true );
			if ( false !== strpos( $menu, $swap[0] ) ) {
				update_field( $key, str_replace( $swap[0], $swap[1], $menu ), $settings );
			}
		}
	}

	if ( function_exists( 'acf_get_field' ) && function_exists( 'acf_delete_field' ) ) {
		foreach ( array( 'about_jump_3', 'about_proximity_heading', 'about_proximity_body', 'about_proximity_image', 'about_proximity_alt' ) as $name ) {
			$field = acf_get_field( $name );
			if ( is_array( $field ) && ! empty( $field['ID'] ) ) {
				acf_delete_field( $field['ID'] );
			}
		}
	}

	update_option( 'slc_about_wip_frame', '1', false );
}
