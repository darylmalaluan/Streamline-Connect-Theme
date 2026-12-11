<?php
/**
 * How We Deliver page fields and the copy from the WIP frame.
 *
 * @package StreamlineConnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'slc_prepare_deliver_page', 1 );
add_action( 'acf/init', 'slc_seed_deliver_images', 40 );
add_action( 'acf/init', 'slc_seed_deliver_equipped', 41 );
add_action( 'acf/init', 'slc_point_deliver_links', 46 );

/**
 * The How We Deliver page, which sits under About.
 *
 * @return WP_Post|null
 */
function slc_deliver_page_post() {
	$page = get_page_by_path( 'about/how-we-deliver' );
	if ( $page instanceof WP_Post ) {
		return $page;
	}

	$page = get_page_by_path( 'how-we-deliver' );
	return $page instanceof WP_Post ? $page : null;
}

/**
 * Whether a page is How We Deliver.
 *
 * @param int $post_id Page id. Defaults to the queried page.
 * @return bool
 */
function slc_is_deliver_page( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_queried_object_id();
	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return false;
	}

	if ( 'page-how-we-deliver.php' === get_page_template_slug( $post_id ) ) {
		return true;
	}

	return 'how-we-deliver' === get_post_field( 'post_name', $post_id );
}

/**
 * Publish How We Deliver under About.
 *
 * A previously trashed page is restored. The retire routine stays switched off,
 * so this published page is left in place.
 */
function slc_prepare_deliver_page() {
	$about  = get_page_by_path( 'about' );
	$parent = $about instanceof WP_Post ? (int) $about->ID : 0;
	$page   = slc_deliver_page_post();

	if ( ! $page instanceof WP_Post ) {
		global $wpdb;
		$trashed = (int) $wpdb->get_var( "SELECT ID FROM {$wpdb->posts} WHERE post_type = 'page' AND post_status = 'trash' AND post_name LIKE 'how-we-deliver%' ORDER BY ID DESC LIMIT 1" );
		if ( $trashed ) {
			wp_untrash_post( $trashed );
			$page = get_post( $trashed );
		}
	}

	if ( ! $page instanceof WP_Post ) {
		$created = slc_ensure_page( 'How We Deliver', 'how-we-deliver', '', $parent );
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
	if ( 'How We Deliver' !== $page->post_title ) {
		$update['post_title'] = 'How We Deliver';
	}
	if ( 'how-we-deliver' !== $page->post_name ) {
		$update['post_name'] = 'how-we-deliver';
	}
	if ( count( $update ) > 1 ) {
		wp_update_post( $update );
	}

	if ( 'page-how-we-deliver.php' !== get_page_template_slug( $page->ID ) ) {
		update_post_meta( $page->ID, '_wp_page_template', 'page-how-we-deliver.php' );
	}

	if ( class_exists( 'WPSEO_Meta' ) && '' === (string) get_post_meta( $page->ID, '_yoast_wpseo_title', true ) ) {
		WPSEO_Meta::set_value( 'title', 'How We Deliver | Streamline Connect', $page->ID );
		WPSEO_Meta::set_value( 'metadesc', 'Streamline involves the people responsible for delivery in planning the work, and remains your single point of accountability from design through to support.', $page->ID );
	}
}

/**
 * The six delivery stages, in frame order.
 *
 * @return array<int, array<string, string>>
 */
function slc_deliver_stage_defaults() {
	return array(
		array(
			'index' => '01',
			'title' => __( 'Design', 'streamlineconnect' ),
			'text'  => __( 'We work with you from concept through to detailed design. Our engineers review site conditions, operating requirements, cable routes, equipment access and maintenance requirements with the construction and installation teams, addressing practical constraints before work begins on site.', 'streamlineconnect' ),
			'file'  => 'images/deliver/design.jpg',
			'alt'   => __( 'Three crew members in high-visibility clothing at the doorway of a white modular room.', 'streamlineconnect' ),
			'icon'  => 'stage-design.svg',
		),
		array(
			'index' => '02',
			'title' => __( 'Site construction', 'streamlineconnect' ),
			'text'  => __( 'Our crews prepare the ground through bulk earthworks, trenching, foundations, pads and access. They also install cable and conduit, deliver site services and reinstate disturbed ground, coordinating the civil works with the electrical and communications installations that follow.', 'streamlineconnect' ),
			'file'  => 'images/deliver/site.jpg',
			'alt'   => __( 'A crew installing conduit in a trench beside a Komatsu excavator.', 'streamlineconnect' ),
			'icon'  => 'stage-site.svg',
		),
		array(
			'index' => '03',
			'title' => __( 'Manufacture and test', 'streamlineconnect' ),
			'text'  => __( 'Our factory team at our Embleton facility fabricates and assembles modular rooms, completes the electrical and equipment fit-out, and integrates the systems specified for the project. Factory Acceptance Testing checks how a Data Room’s power, cooling and controls operate together before dispatch.', 'streamlineconnect' ),
			'file'  => 'images/deliver/manufacture.jpg',
			'alt'   => __( 'Cable trays, cooling units and switchgear inside a modular data room.', 'streamlineconnect' ),
			'icon'  => 'stage-manufacture.svg',
		),
		array(
			'index' => '04',
			'title' => __( 'Install', 'streamlineconnect' ),
			'text'  => __( 'Our teams coordinate the transport and installation of networks, equipment and modular facilities. On operating sites, electrical works and fibre cutovers are planned around existing services to minimise disruption.', 'streamlineconnect' ),
			'file'  => 'images/deliver/install.jpg',
			'alt'   => __( 'Technicians on a lift working at a communications tower.', 'streamlineconnect' ),
			'icon'  => 'stage-install.svg',
		),
		array(
			'index' => '05',
			'title' => __( 'Integrate and commission', 'streamlineconnect' ),
			'text'  => __( 'We connect the installed infrastructure to your communications, power and operational systems. Our teams test the connections and verify the operation of the completed installation, including environmental controls and monitoring where specified, before handover.', 'streamlineconnect' ),
			'file'  => 'images/deliver/integrate.jpg',
			'alt'   => __( 'Two technicians beside antennas on a communications tower.', 'streamlineconnect' ),
			'icon'  => 'stage-integrate.svg',
		),
		array(
			'index' => '06',
			'title' => __( 'Support', 'streamlineconnect' ),
			'text'  => __( 'Our teams provide maintenance, repairs and upgrades after handover. As your requirements change, you continue working with people familiar with the infrastructure and the conditions under which it was installed.', 'streamlineconnect' ),
			'file'  => 'images/deliver/support.jpg',
			'alt'   => __( 'A crew member in high-visibility clothing working among pipes on a remote site.', 'streamlineconnect' ),
			'icon'  => 'stage-support.svg',
		),
	);
}

/**
 * Delivery stages with saved copy.
 *
 * @return array<int, array<string, string>>
 */
function slc_deliver_stages() {
	$rows = slc_deliver_stage_defaults();
	foreach ( $rows as $index => &$row ) {
		$n            = $index + 1;
		$row['image'] = "deliver_stage_{$n}_image";
		$row['alt']   = slc_plain( "deliver_stage_{$n}_alt", $row['alt'] );
		$row['index'] = slc_plain( "deliver_stage_{$n}_index", $row['index'] );
		$row['title'] = slc_plain( "deliver_stage_{$n}_title", $row['title'] );
		$row['text']  = slc_rich( "deliver_stage_{$n}_text", $row['text'] );
	}
	unset( $row );

	return $rows;
}

/**
 * How We Deliver fields, in page order.
 *
 * @return array<int, array<string, string>>
 */
function slc_deliver_field_catalog() {
	$items = array();
	$add   = function ( $type, $name, $label, $default = '', $toolbar = 'basic', $instructions = '' ) use ( &$items ) {
		$items[] = array(
			'type'         => $type,
			'name'         => $name,
			'label'        => $label,
			'default'      => $default,
			'toolbar'      => $toolbar,
			'plain'        => true,
			'scope'        => 'deliver',
			'instructions' => $instructions,
		);
	};

	$add( 'tab', '', 'Deliver hero' );
	$add( 'image', 'deliver_hero_image', 'Photograph', '', 'basic', 'Truck photograph behind the headline.' );
	$add( 'text', 'deliver_hero_alt', 'Photograph description', 'A Streamline MAN truck carrying a modular room.' );
	$add( 'text', 'deliver_breadcrumb_home', 'Breadcrumb home', 'Home' );
	$add( 'text', 'deliver_breadcrumb_parent', 'Breadcrumb parent', 'About' );
	$add( 'text', 'deliver_breadcrumb_current', 'Breadcrumb current', 'How We Deliver' );
	$add( 'wysiwyg', 'deliver_heading', 'Heading', 'How We Deliver', 'inline' );
	$add( 'wysiwyg', 'deliver_standfirst', 'Standfirst', 'Whether you engage us for a single stage or the whole project, Streamline involves the people responsible for delivery in planning the work. Our own crews undertake the core stages, supported by trusted contractors under our management where required. We remain your single point of accountability. On projects involving both site construction and manufacturing, these activities proceed in parallel.' );

	$add( 'tab', '', 'Deliver stages' );
	foreach ( slc_deliver_stage_defaults() as $index => $stage ) {
		$n = $index + 1;
		$add( 'image', "deliver_stage_{$n}_image", "Photograph {$n}" );
		$add( 'text', "deliver_stage_{$n}_alt", "Photograph {$n} description", $stage['alt'] );
		$add( 'text', "deliver_stage_{$n}_index", "Stage {$n} number", $stage['index'] );
		$add( 'text', "deliver_stage_{$n}_title", "Stage {$n} title", $stage['title'] );
		$add( 'wysiwyg', "deliver_stage_{$n}_text", "Stage {$n} text", $stage['text'] );
	}

	$add( 'tab', '', 'Equipped to deliver' );
	$add( 'wysiwyg', 'deliver_equipped_heading', 'Heading', 'Equipped to deliver,<br>wherever the work<br>takes us', 'inline' );
	$add( 'wysiwyg', 'deliver_equipped_body', 'Body', 'Streamline has the people, specialist plant and experience to mobilise and deliver infrastructure across metropolitan, regional and remote Australia. From major operating sites to some of the country’s most isolated locations, we understand the planning, logistics and practical challenges involved in getting people, equipment and materials where they’re needed.' );
	$add( 'image', 'deliver_equipped_image', 'Photograph', '', 'basic', 'Road train of containers and cable reels.' );
	$add( 'text', 'deliver_equipped_alt', 'Photograph description', 'A Streamline road train carrying containers and cable reels on a red dirt road, with two workers standing nearby.' );

	$add( 'tab', '', 'Deliver enquiry' );
	$add( 'wysiwyg', 'deliver_enquiry_heading', 'Heading', 'Discuss your project', 'inline' );
	$add( 'wysiwyg', 'deliver_enquiry_body', 'Body', 'Tell us what you’re planning, where the site is and the programme you’re working on.' );
	$add( 'text', 'deliver_enquiry_label', 'Button', 'Discuss your project' );

	return $items;
}

/**
 * Put the frame photographs into empty image fields.
 */
function slc_seed_deliver_images() {
	if ( '1' === get_option( 'slc_deliver_images_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$page = slc_deliver_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$assets = array(
		'deliver_hero_image'     => array( 'images/deliver/hero.jpg', 'How We Deliver hero, Streamline truck' ),
		'deliver_stage_1_image'  => array( 'images/deliver/design.jpg', 'How We Deliver, design' ),
		'deliver_stage_2_image'  => array( 'images/deliver/site.jpg', 'How We Deliver, site construction' ),
		'deliver_stage_3_image'  => array( 'images/deliver/manufacture.jpg', 'How We Deliver, manufacture and test' ),
		'deliver_stage_4_image'  => array( 'images/deliver/install.jpg', 'How We Deliver, install' ),
		'deliver_stage_5_image'  => array( 'images/deliver/integrate.jpg', 'How We Deliver, integrate and commission' ),
		'deliver_stage_6_image'  => array( 'images/deliver/support.jpg', 'How We Deliver, support' ),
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
			continue;
		}
		slc_generate_theme_image_meta( $id );
	}

	if ( $ready ) {
		update_option( 'slc_deliver_images_seeded', '1', false );
	}
}

/**
 * Put the Equipped to deliver photograph into its field when that field is empty.
 *
 * Uses the same road-train file as Capabilities. Runs once.
 */
function slc_seed_deliver_equipped() {
	if ( '1' === get_option( 'slc_deliver_equipped' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$page = slc_deliver_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$current = get_field( 'deliver_equipped_image', $page->ID );
	if ( function_exists( 'slc_attachment_exists' ) && slc_attachment_exists( slc_attachment_id( $current ) ) ) {
		update_option( 'slc_deliver_equipped', '1', false );
		return;
	}

	$id = slc_import_theme_asset( 'images/capabilities/equipped.jpg', 'How We Deliver, road train of containers and cable reels' );
	if ( ! $id || ! update_field( 'deliver_equipped_image', $id, $page->ID ) ) {
		return;
	}

	if ( function_exists( 'slc_generate_theme_image_meta' ) ) {
		slc_generate_theme_image_meta( $id );
	}

	update_option( 'slc_deliver_equipped', '1', false );
}

/**
 * Point saved “see how we deliver” links at this page when they still use the Home anchor.
 */
function slc_point_deliver_links() {
	if ( '1' === get_option( 'slc_deliver_links' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$targets = array();
	$about   = get_page_by_path( 'about' );
	if ( $about instanceof WP_Post ) {
		$targets[] = array( $about->ID, 'about_explore_3_url' );
	}
	if ( function_exists( 'slc_story_page_post' ) ) {
		$story = slc_story_page_post();
		if ( $story instanceof WP_Post ) {
			$targets[] = array( $story->ID, 'story_link_2_url' );
		}
	}
	$leadership = get_page_by_path( 'about/leadership' );
	if ( $leadership instanceof WP_Post ) {
		$targets[] = array( $leadership->ID, 'leadership_link_2_url' );
	}
	$comms = get_page_by_path( 'capabilities/communications-infrastructure' );
	if ( $comms instanceof WP_Post ) {
		$targets[] = array( $comms->ID, 'comms_remote_url' );
	}
	$modular = get_page_by_path( 'capabilities/modular-infrastructure' );
	if ( $modular instanceof WP_Post ) {
		$targets[] = array( $modular->ID, 'modular_embleton_url' );
	}
	$home = (int) get_option( 'page_on_front' );
	if ( $home ) {
		$targets[] = array( $home, 'built_link_url' );
	}

	if ( ! $targets ) {
		return;
	}

	foreach ( $targets as $target ) {
		$value = (string) get_post_meta( $target[0], $target[1], true );
		if ( '' === $value || false !== strpos( $value, '/about/how-we-deliver' ) ) {
			continue;
		}
		if ( false === strpos( $value, 'how_we_deliver' ) && false === strpos( $value, 'how-we-deliver' ) && false === strpos( $value, 'factory_manufacturing' ) ) {
			continue;
		}
		update_field( $target[1], '/about/how-we-deliver/', $target[0] );
	}

	update_option( 'slc_deliver_links', '1', false );
}
