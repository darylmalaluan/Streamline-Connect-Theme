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
add_action( 'acf/init', 'slc_apply_wip_photos', 47 );
add_action( 'acf/init', 'slc_apply_about_r07', 48 );
add_action( 'acf/init', 'slc_apply_about_explore_photos', 49 );
add_action( 'acf/init', 'slc_apply_about_explore_truck', 50 );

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
	$add( 'text', 'about_jump_2', 'Jump link 2', 'Our people. Our capability.' );

	$add( 'tab', '', 'Quote' );
	$add( 'wysiwyg', 'about_quote', 'Quote', 'Good work speaks for itself.', 'inline' );
	$add( 'wysiwyg', 'about_quote_body', 'Supporting line', 'We focus on delivering what we promise, doing the work well and building relationships that last beyond the project.' );

	$add( 'tab', '', 'People' );
	$add( 'wysiwyg', 'about_people_heading', 'Heading', 'Our people. Our capability.', 'inline' );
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
 * Fallback photographs for the twelve-photo bento, in reading order.
 *
 * Span is the desktop column count. Ratio follows the photograph.
 *
 * @return array<int, array<string, int|string>>
 */
function slc_about_people_defaults() {
	return array(
		array(
			'file'   => 'images/about/bento-01.jpg',
			'alt'    => __( 'Three crew members beside a truck and an excavator.', 'streamlineconnect' ),
			'width'  => 1600,
			'height' => 2133,
			'span'   => '3',
			'ratio'  => '3-4',
		),
		array(
			'file'   => 'images/about/bento-02.jpg',
			'alt'    => __( 'The Streamline crew lined up in front of the workshop and Zero Emission Rooms.', 'streamlineconnect' ),
			'width'  => 1600,
			'height' => 1200,
			'span'   => '6',
			'ratio'  => '4-3',
		),
		array(
			'file'   => 'images/about/bento-03.jpg',
			'alt'    => __( 'A bearded Streamline technician looking up at a tower and a crane.', 'streamlineconnect' ),
			'width'  => 1600,
			'height' => 2133,
			'span'   => '3',
			'ratio'  => '3-4',
		),
		array(
			'file'   => 'images/about/bento-04.jpg',
			'alt'    => __( 'The Streamline crew in front of an Incident Management room.', 'streamlineconnect' ),
			'width'  => 1600,
			'height' => 1200,
			'span'   => '4',
			'ratio'  => '4-3',
		),
		array(
			'file'   => 'images/about/bento-05.jpg',
			'alt'    => __( 'A technician working on a tower.', 'streamlineconnect' ),
			'width'  => 1600,
			'height' => 1600,
			'span'   => '3',
			'ratio'  => '1',
		),
		array(
			'file'   => 'images/about/bento-06.jpg',
			'alt'    => __( 'The Crew of the Month.', 'streamlineconnect' ),
			'width'  => 1522,
			'height' => 781,
			'span'   => '5',
			'ratio'  => 'wide',
		),
		array(
			'file'   => 'images/about/bento-07-container.jpg',
			'alt'    => __( 'Two technicians beside a container.', 'streamlineconnect' ),
			'width'  => 562,
			'height' => 848,
			'span'   => '2',
			'ratio'  => '9-16',
		),
		array(
			'file'   => 'images/about/bento-08.jpg',
			'alt'    => __( 'Three people at a container doorway.', 'streamlineconnect' ),
			'width'  => 1200,
			'height' => 896,
			'span'   => '4',
			'ratio'  => '4-3',
		),
		array(
			'file'   => 'images/about/bento-09-briefing.jpg',
			'alt'    => __( 'A crew briefing beside a Streamline ute.', 'streamlineconnect' ),
			'width'  => 1784,
			'height' => 848,
			'span'   => '6',
			'ratio'  => '16-9',
		),
		array(
			'file'   => 'images/about/bento-10-dusk.jpg',
			'alt'    => __( 'The Streamline crew gathered at dusk in front of Zero Emission Rooms.', 'streamlineconnect' ),
			'width'  => 1174,
			'height' => 848,
			'span'   => '4',
			'ratio'  => '4-3',
		),
		array(
			'file'   => 'images/about/bento-11.jpg',
			'alt'    => __( 'A technician working under pipework.', 'streamlineconnect' ),
			'width'  => 1200,
			'height' => 896,
			'span'   => '4',
			'ratio'  => '4-3',
		),
		array(
			'file'   => 'images/about/bento-12.jpg',
			'alt'    => __( 'A construction site.', 'streamlineconnect' ),
			'width'  => 1200,
			'height' => 896,
			'span'   => '4',
			'ratio'  => '4-3',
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
			'file'   => 'images/about/explore-plough.jpg',
			'alt'    => __( 'A cable plough and excavators working beside a communications tower.', 'streamlineconnect' ),
		),
		array(
			'kicker' => __( 'Leadership', 'streamlineconnect' ),
			'title'  => __( 'Experienced leadership with deep roots in the business', 'streamlineconnect' ),
			'text'   => __( 'Streamline remains founder-led, supported by a leadership team with experience across construction, communications, power, manufacturing and project delivery.', 'streamlineconnect' ),
			'link'   => __( 'Meet our leadership team', 'streamlineconnect' ),
			'url'    => '/about/leadership/',
			'file'   => 'images/about/explore-leaders.jpg',
			'alt'    => __( 'Tony Farrell and Nick Jenkins in the Streamline workshop.', 'streamlineconnect' ),
		),
		array(
			'kicker' => __( 'How We Deliver', 'streamlineconnect' ),
			'title'  => __( 'From planning through<br>to delivery', 'streamlineconnect' ),
			'text'   => __( 'See how we bring together design, construction, manufacturing, installation and commissioning, with the flexibility to deliver a defined scope or help develop the solution.', 'streamlineconnect' ),
			'link'   => __( 'See how we deliver', 'streamlineconnect' ),
			'url'    => '/about/how-we-deliver/',
			'file'   => 'images/about/explore-truck.jpg',
			'alt'    => __( 'A Streamline MAN truck carrying a communications room on red dirt.', 'streamlineconnect' ),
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
			'label' => __( 'Our people. Our capability.', 'streamlineconnect' ),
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
 * Twelve photographs in reading order.
 *
 * @return array<int, array<string, int|string>>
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
			'width'  => (int) $shot['width'],
			'height' => (int) $shot['height'],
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
		'about_people_1_image'   => array( 'images/about/bento-01.jpg', 'About, crew beside a truck and an excavator' ),
		'about_people_2_image'   => array( 'images/about/bento-02.jpg', 'About, crew at the workshop' ),
		'about_people_3_image'   => array( 'images/about/bento-03.jpg', 'About, technician in a hard hat' ),
		'about_people_4_image'   => array( 'images/about/bento-04.jpg', 'About, crew at the Incident Management room' ),
		'about_people_5_image'   => array( 'images/about/bento-05.jpg', 'About, technician on a tower' ),
		'about_people_6_image'   => array( 'images/about/bento-06.jpg', 'About, Crew of the Month' ),
		'about_people_7_image'   => array( 'images/about/bento-07-container.jpg', 'About, two technicians beside a container' ),
		'about_people_8_image'   => array( 'images/about/bento-08.jpg', 'About, three people at a container doorway' ),
		'about_people_9_image'   => array( 'images/about/bento-09-briefing.jpg', 'About, crew briefing beside a ute' ),
		'about_people_10_image'  => array( 'images/about/bento-10-dusk.jpg', 'About, crew gathered at dusk' ),
		'about_people_11_image'  => array( 'images/about/bento-11.jpg', 'About, technician under pipework' ),
		'about_people_12_image'  => array( 'images/about/bento-12.jpg', 'About, construction site' ),
		'about_explore_1_image'  => array( 'images/about/explore-plough.jpg', 'About, cable plough beside a communications tower' ),
		'about_explore_2_image'  => array( 'images/about/explore-leaders.jpg', 'About, Tony Farrell and Nick Jenkins' ),
		'about_explore_3_image'  => array( 'images/about/explore-truck.jpg', 'About, MAN truck carrying a communications room' ),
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

/**
 * Bring the Home hero, About bento, and story heroes in line with the WIP notes.
 *
 * A saved photograph changes only when that field is empty or still points at
 * the previous theme file. Runs once. Data Rooms and Comms Rooms are untouched.
 */
function slc_apply_wip_photos() {
	if ( '1' === get_option( 'slc_wip_photo_pass' ) || ! function_exists( 'slc_replace_saved_image' ) || ! function_exists( 'slc_replace_saved_copy' ) ) {
		return;
	}

	$files = array(
		'images/home/hero-frame.jpg',
		'images/about/proximity-team.jpg',
	);
	foreach ( slc_about_people_defaults() as $person ) {
		$files[] = $person['file'];
	}
	foreach ( $files as $file ) {
		if ( ! is_readable( get_theme_file_path( 'assets/' . $file ) ) ) {
			return;
		}
	}

	$home       = function_exists( 'slc_home_page_id' ) ? slc_home_page_id() : 0;
	$about      = get_page_by_path( 'about' );
	$story      = function_exists( 'slc_story_page_post' ) ? slc_story_page_post() : null;
	$leadership = function_exists( 'slc_leadership_page_post' ) ? slc_leadership_page_post() : null;
	if ( ! $home || ! $about instanceof WP_Post || wp_get_post_parent_id( $about->ID ) || ! $story instanceof WP_Post || ! $leadership instanceof WP_Post ) {
		return;
	}

	$hero_alt = 'A tracked trencher laying cable on a red-dirt site, with a Triton container beside the trench.';
	slc_replace_saved_image( $home, 'hero_image', array( '', 'images/home/hero.jpg' ), 'images/home/hero-frame.jpg', 'Home hero, tracked trencher laying cable' );
	slc_replace_saved_copy( $home, 'hero_image_alt', 'Tracked trencher laying cable beside a reel and site containers.', $hero_alt );

	$people = array(
		1  => array( array( '', 'images/about/people-1.png' ), 'images/about/bento-01.jpg', 'About, crew beside a truck and an excavator', array( 'Three people at the doorway of a white container.' ), 'Three crew members beside a truck and an excavator.' ),
		2  => array( array( '', 'images/about/people-2.png' ), 'images/about/bento-02.jpg', 'About, crew at the workshop', array( 'A worker looking up at overhead pipework.' ), 'The Streamline crew lined up in front of the workshop and Zero Emission Rooms.' ),
		3  => array( array( '', 'images/about/people-3.png', 'images/about/people-incident.jpg' ), 'images/about/bento-03.jpg', 'About, technician looking up at a tower', array( 'A worker inside an equipment cabinet.', 'A crew in front of an Incident Management container.' ), 'A bearded Streamline technician looking up at a tower and a crane.' ),
		4  => array( array( '', 'images/about/people-4.png', 'images/about/people-tower.jpg' ), 'images/about/bento-04.jpg', 'About, crew at the Incident Management room', array( 'A worker on a steel structure.', 'A crew member looking up at a communications tower and crane.' ), 'The Streamline crew in front of an Incident Management room.' ),
		5  => array( array( '', 'images/about/people-5.png', 'images/about/people-plant.jpg' ), 'images/about/bento-05.jpg', 'About, technician on a tower', array( 'Welding, with sparks.', 'Three crew members beside a truck and an excavator.' ), 'A technician working on a tower.' ),
		6  => array( array( '', 'images/about/people-6.png' ), 'images/about/bento-06.jpg', 'About, Crew of the Month', array( 'People and a tower structure on a site.' ), 'The Crew of the Month.' ),
		7  => array( array( '', 'images/about/people-7.png' ), 'images/about/bento-07.jpg', 'About, crew member on a steel structure', array( 'Two people working at a mast with dishes.' ), 'A crew member on a steel structure.' ),
		8  => array( array( '', 'images/about/people-8.png' ), 'images/about/bento-08.jpg', 'About, three people at a container doorway', array( 'A crew on a prepared site.' ), 'Three people at a container doorway.' ),
		9  => array( array( '', 'images/about/people-9.png' ), 'images/about/bento-09.jpg', 'About, technicians at a communications tower', array( 'A crew beside an excavator on red earth.' ), 'Technicians working at a communications tower.' ),
		10 => array( array( '' ), 'images/about/bento-10.jpg', 'About, excavator on a work site', array(), 'An excavator on a work site.' ),
		11 => array( array( '' ), 'images/about/bento-11.jpg', 'About, technician under pipework', array(), 'A technician working under pipework.' ),
		12 => array( array( '' ), 'images/about/bento-12.jpg', 'About, construction site', array(), 'A construction site.' ),
	);
	foreach ( $people as $number => $asset ) {
		slc_replace_saved_image( $about->ID, "about_people_{$number}_image", $asset[0], $asset[1], $asset[2] );
		if ( $asset[3] ) {
			slc_replace_saved_copy( $about->ID, "about_people_{$number}_alt", $asset[3], $asset[4] );
		}
	}

	$team_alt = 'The Streamline crew in front of an Incident Management room.';
	slc_replace_saved_image( $story->ID, 'story_hero_image', array( '', 'images/our-story/hero.png' ), 'images/about/proximity-team.jpg', 'Our Story hero, crew at the Incident Management room' );
	slc_replace_saved_copy( $story->ID, 'story_hero_alt', 'Streamline crew lined up in front of modular rooms.', $team_alt );
	slc_replace_saved_image( $leadership->ID, 'leadership_hero_image', array( '', 'images/about/proximity-team.jpg' ), 'images/our-story/roots.jpg', 'Leadership hero, people walking a site' );
	slc_replace_saved_copy( $leadership->ID, 'leadership_hero_alt', 'The Streamline crew in front of an Incident Management room.', 'Two people walking a rocky site toward a tower and a crane.' );

	update_option( 'slc_wip_photo_pass', '1', false );
}

/**
 * Bring the people heading and three bento photographs in line with R07.
 *
 * The heading and the on-page jump change only while they still say
 * “The people behind the work”. A photograph moves only when that field
 * still uses the previous theme file. The section anchor stays. Runs once.
 */
function slc_apply_about_r07() {
	if ( '1' === get_option( 'slc_about_r07' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) || ! function_exists( 'slc_replace_saved_image' ) ) {
		return;
	}

	$page = get_page_by_path( 'about' );
	if ( ! $page instanceof WP_Post || wp_get_post_parent_id( $page->ID ) ) {
		return;
	}

	$id = $page->ID;
	$copy = array(
		array( 'about_people_heading', 'The people behind the work', 'Our people. Our capability.' ),
		array( 'about_jump_2', 'The people behind the work', 'Our people. Our capability.' ),
		array( 'about_people_7_alt', 'A crew member on a steel structure.', 'Two technicians beside a container.' ),
		array( 'about_people_9_alt', 'Technicians working at a communications tower.', 'A crew briefing beside a Streamline ute.' ),
		array( 'about_people_10_alt', 'An excavator on a work site.', 'The Streamline crew gathered at dusk in front of Zero Emission Rooms.' ),
	);
	foreach ( $copy as $row ) {
		slc_replace_saved_copy( $id, $row[0], $row[1], $row[2] );
	}

	slc_replace_saved_image( $id, 'about_people_7_image', 'images/about/bento-07.jpg', 'images/about/bento-07-container.jpg', 'About, two technicians beside a container' );
	slc_replace_saved_image( $id, 'about_people_9_image', 'images/about/bento-09.jpg', 'images/about/bento-09-briefing.jpg', 'About, crew briefing beside a ute' );
	slc_replace_saved_image( $id, 'about_people_10_image', 'images/about/bento-10.jpg', 'images/about/bento-10-dusk.jpg', 'About, crew gathered at dusk' );

	$settings = function_exists( 'slc_settings_post_id' ) ? slc_settings_post_id() : 0;
	if ( $settings ) {
		slc_replace_saved_copy( $settings, 'menu_about_section_2', 'The people behind the work', 'Our people. Our capability.' );
	}

	update_option( 'slc_about_r07', '1', false );
}

/**
 * Put Tony's explore photographs on the About cards.
 *
 * A photograph moves only when that field is empty or still uses the
 * previous theme file. The older files stay, because other pages matched
 * them. Runs once.
 */
function slc_apply_about_explore_photos() {
	if ( '1' === get_option( 'slc_about_explore_photos' ) || ! function_exists( 'slc_replace_saved_image' ) || ! function_exists( 'slc_replace_saved_copy' ) || ! function_exists( 'slc_import_theme_asset' ) ) {
		return;
	}

	$files = array(
		'images/about/explore-plough.jpg',
		'images/about/explore-leaders.jpg',
	);
	foreach ( $files as $file ) {
		if ( ! is_readable( get_theme_file_path( 'assets/' . $file ) ) ) {
			return;
		}
	}

	$page = get_page_by_path( 'about' );
	if ( ! $page instanceof WP_Post || wp_get_post_parent_id( $page->ID ) ) {
		return;
	}

	$id = $page->ID;
	slc_replace_saved_image( $id, 'about_explore_1_image', array( '', 'images/about/explore-1.jpg' ), 'images/about/explore-plough.jpg', 'About, cable plough beside a communications tower' );
	slc_replace_saved_image( $id, 'about_explore_2_image', array( '', 'images/about/explore-2.jpg' ), 'images/about/explore-leaders.jpg', 'About, Tony Farrell and Nick Jenkins' );
	slc_replace_saved_copy( $id, 'about_explore_1_alt', 'Streamline ute parked in open country at sunset.', 'A cable plough and excavators working beside a communications tower.' );
	slc_replace_saved_copy( $id, 'about_explore_2_alt', 'Two people walking a site track toward a tower.', 'Tony Farrell and Nick Jenkins in the Streamline workshop.' );

	if ( function_exists( 'slc_generate_theme_image_meta' ) ) {
		slc_generate_theme_image_meta( (int) slc_import_theme_asset( 'images/about/explore-plough.jpg', 'About, cable plough beside a communications tower' ) );
		slc_generate_theme_image_meta( (int) slc_import_theme_asset( 'images/about/explore-leaders.jpg', 'About, Tony Farrell and Nick Jenkins' ) );
	}

	update_option( 'slc_about_explore_photos', '1', false );
}

/**
 * Put the MAN truck on the About How We Deliver card.
 *
 * The photograph moves only when that field is empty or still uses
 * explore-3.png. That file stays, because Our Story and Leadership matched it.
 * Runs once.
 */
function slc_apply_about_explore_truck() {
	if ( '1' === get_option( 'slc_about_explore_truck' ) || ! function_exists( 'slc_replace_saved_image' ) || ! function_exists( 'slc_replace_saved_copy' ) || ! function_exists( 'slc_import_theme_asset' ) ) {
		return;
	}

	$file = 'images/about/explore-truck.jpg';
	if ( ! is_readable( get_theme_file_path( 'assets/' . $file ) ) ) {
		return;
	}

	$page = get_page_by_path( 'about' );
	if ( ! $page instanceof WP_Post || wp_get_post_parent_id( $page->ID ) ) {
		return;
	}

	slc_replace_saved_image( $page->ID, 'about_explore_3_image', array( '', 'images/about/explore-3.png' ), $file, 'About, MAN truck carrying a communications room' );
	slc_replace_saved_copy( $page->ID, 'about_explore_3_alt', 'Crew handling a cable reel from a truck.', 'A Streamline MAN truck carrying a communications room on red dirt.' );

	if ( function_exists( 'slc_generate_theme_image_meta' ) ) {
		slc_generate_theme_image_meta( (int) slc_import_theme_asset( $file, 'About, MAN truck carrying a communications room' ) );
	}

	update_option( 'slc_about_explore_truck', '1', false );
}
