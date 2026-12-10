<?php
/**
 * Our Story page fields and the copy from the WIP Our Story frame.
 *
 * @package StreamlineConnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'slc_prepare_story_page', 25 );
add_action( 'acf/init', 'slc_seed_story_images', 40 );
add_action( 'acf/init', 'slc_apply_story_wip_frame', 43 );
add_action( 'acf/init', 'slc_apply_story_r07', 44 );
add_action( 'acf/init', 'slc_apply_story_explore_r07', 45 );
add_action( 'acf/init', 'slc_apply_story_photos_r07', 46 );

/**
 * The Our Story page, which sits under About.
 *
 * @return WP_Post|null
 */
function slc_story_page_post() {
	$page = get_page_by_path( 'about/our-story' );
	if ( $page instanceof WP_Post ) {
		return $page;
	}

	$page = get_page_by_path( 'our-story' );
	return $page instanceof WP_Post ? $page : null;
}

/**
 * Whether a page is Our Story.
 *
 * @param int $post_id Page id. Defaults to the queried page.
 * @return bool
 */
function slc_is_story_page( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_queried_object_id();
	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return false;
	}

	if ( 'page-our-story.php' === get_page_template_slug( $post_id ) ) {
		return true;
	}

	return 'our-story' === get_post_field( 'post_name', $post_id );
}

/**
 * Use the Our Story template so its fields appear in the editor.
 */
function slc_prepare_story_page() {
	$page = slc_story_page_post();
	if ( ! $page instanceof WP_Post || 'page-our-story.php' === get_page_template_slug( $page->ID ) ) {
		return;
	}

	update_post_meta( $page->ID, '_wp_page_template', 'page-our-story.php' );
}

/**
 * Our Story fields, in page order.
 *
 * @return array<int, array<string, string>>
 */
function slc_story_field_catalog() {
	$items = array();
	$add   = function ( $type, $name, $label, $default = '', $toolbar = 'basic', $instructions = '' ) use ( &$items ) {
		$items[] = array(
			'type'         => $type,
			'name'         => $name,
			'label'        => $label,
			'default'      => $default,
			'toolbar'      => $toolbar,
			'plain'        => true,
			'scope'        => 'story',
			'instructions' => $instructions,
		);
	};

	$add( 'tab', '', 'Story hero' );
	$add( 'image', 'story_hero_image', 'Photograph', '', 'basic', 'Crew photograph behind the headline.' );
	$add( 'text', 'story_hero_alt', 'Photograph description', 'The Streamline crew gathered in front of Zero Emission Rooms.' );
	$add( 'text', 'story_breadcrumb_home', 'Breadcrumb home', 'Home' );
	$add( 'text', 'story_breadcrumb_parent', 'Breadcrumb parent', 'About' );
	$add( 'text', 'story_breadcrumb_current', 'Breadcrumb current', 'Our Story' );
	$add( 'wysiwyg', 'story_heading', 'Heading', 'Our Story', 'inline' );
	$add( 'wysiwyg', 'story_standfirst', 'Standfirst', 'Streamline Connect was established in 2018 with a clear ambition: to build a broader infrastructure business capable of delivering the communications networks and critical infrastructure required by modern industry.' );

	$add( 'tab', '', 'Story cards' );
	foreach ( slc_story_card_defaults() as $index => $card ) {
		$n = $index + 1;
		$add( 'image', "story_card_{$n}_image", "Photograph {$n}" );
		$add( 'text', "story_card_{$n}_alt", "Photograph {$n} description", $card['alt'] );
		$add( 'text', "story_card_{$n}_kicker", "Row {$n} label", $card['kicker'] );
		$add( 'wysiwyg', "story_card_{$n}_title", "Row {$n} title", $card['title'], 'inline' );
		if ( '' !== $card['lead'] ) {
			$add( 'wysiwyg', "story_card_{$n}_lead", "Row {$n} lead", $card['lead'], 'inline' );
		}
		$add( 'wysiwyg', "story_card_{$n}_text", "Row {$n} text", $card['text'] );
	}

	$add( 'tab', '', 'Story links' );
	$add( 'wysiwyg', 'story_links_heading', 'Heading', 'Explore Streamline', 'inline' );
	foreach ( slc_story_link_defaults() as $index => $card ) {
		$n = $index + 1;
		$add( 'image', "story_link_{$n}_image", $card['kicker'] . ' photograph' );
		$add( 'text', "story_link_{$n}_alt", $card['kicker'] . ' photograph description', $card['alt'] );
		$add( 'text', "story_link_{$n}_kicker", $card['kicker'] . ' label', $card['kicker'] );
		$add( 'wysiwyg', "story_link_{$n}_text", $card['kicker'] . ' title', $card['title'], 'inline' );
		$add( 'text', "story_link_{$n}_label", $card['kicker'] . ' link label', $card['link'] );
		$add( 'text', "story_link_{$n}_url", $card['kicker'] . ' link', $card['url'], 'basic', 'Path or full URL.' );
	}

	$add( 'tab', '', 'Story enquiry' );
	$add( 'wysiwyg', 'story_enquiry_heading', 'Heading', 'Discuss your project', 'inline' );
	$add( 'wysiwyg', 'story_enquiry_body', 'Body', 'Tell us what you’re planning, where the site is and the programme you’re working to.' );
	$add( 'text', 'story_enquiry_label', 'Button', 'Discuss your project' );

	return $items;
}

/**
 * Carousel cards, in order. Two are visible at a time on desktop.
 *
 * @return array<int, array<string, string>>
 */
function slc_story_card_defaults() {
	return array(
		array(
			'kicker' => __( '01 Our roots', 'streamlineconnect' ),
			'title'  => __( 'Built on strong foundations', 'streamlineconnect' ),
			'lead'   => '',
			'text'   => __( "Streamline Connect was created following the acquisition of assets and members of the experienced team from Streamline Underground Services, a Western Australian business whose origins date back to 1996.\n\nOver more than two decades, Streamline Underground developed extensive experience delivering fibre optic and underground infrastructure across regional and remote Australia. That experience in construction and telecommunications provided the foundation for what came next.", 'streamlineconnect' ),
			'file'   => 'images/our-story/fibre.jpg',
			'alt'    => __( 'Two crew members laying cable with a trencher on red earth.', 'streamlineconnect' ),
		),
		array(
			'kicker' => __( '02 Our ambition', 'streamlineconnect' ),
			'title'  => __( 'A broader vision<br>for communications', 'streamlineconnect' ),
			'lead'   => __( 'Streamline Connect set out to build on that legacy.', 'streamlineconnect' ),
			'text'   => __( 'The name reflected a broader ambition. While fibre optic infrastructure remained a core capability, Streamline Connect was established to participate across the wider communications infrastructure sector, including carrier and private wireless networks, LTE and microwave systems, and the critical infrastructure required to support them.', 'streamlineconnect' ),
			'file'        => 'images/our-story/ambition-reels.jpg',
			'alt'         => __( 'A dozer laying cable from large reels, with a tower and an excavator behind it.', 'streamlineconnect' ),
			'photo_class' => 'story-row-photo--lower',
		),
		array(
			'kicker' => __( '03 Our growth', 'streamlineconnect' ),
			'title'  => __( 'As our customers’ needs<br>evolved, so did we', 'streamlineconnect' ),
			'lead'   => '',
			'text'   => __( "Communications infrastructure increasingly relied on integrated power systems, modular facilities and supporting technologies. In response, Streamline invested in new capability, manufacturing facilities and multidisciplinary expertise, building on its construction foundations so the business could take responsibility for broader infrastructure outcomes.\n\nThis evolution also led to the development of Zero Emission Rooms (ZER), bringing together our modular manufacturing and renewable energy capabilities to provide practical off-grid facilities for remote operations.", 'streamlineconnect' ),
			'file'   => 'images/our-story/manufacture.png',
			'alt'    => __( 'Welder kneeling inside a modular room.', 'streamlineconnect' ),
		),
		array(
			'kicker' => __( '04 Today', 'streamlineconnect' ),
			'title'  => __( 'Streamline today', 'streamlineconnect' ),
			'lead'   => '',
			'text'   => __( "Today, Streamline Connect designs and constructs critical communications and power infrastructure and delivers modular infrastructure solutions across Australia and beyond.\n\nBacked by dedicated manufacturing and infrastructure integration capability, we can support clients from concept and design through construction, manufacture, installation and commissioning, or deliver a defined scope where the solution has already been developed.\n\nWhile the business has evolved significantly, its foundations remain unchanged: practical problem solving, safe delivery and strong customer relationships.", 'streamlineconnect' ),
			'file'   => 'images/our-story/today-shed.jpg',
			'alt'    => __( 'Modular rooms outside the Streamline workshop.', 'streamlineconnect' ),
		),
	);
}

/**
 * Navy link cards under the carousel.
 *
 * @return array<int, array<string, string>>
 */
function slc_story_link_defaults() {
	return array(
		array(
			'kicker' => __( 'Leadership', 'streamlineconnect' ),
			'title'  => __( 'Meet the people leading<br>Streamline today', 'streamlineconnect' ),
			'link'   => __( 'Meet our leadership team', 'streamlineconnect' ),
			'url'    => '/about/leadership/',
			'file'   => 'images/our-story/explore-leaders.jpg',
			'alt'    => __( 'Two Streamline leaders beside a service vehicle in the workshop.', 'streamlineconnect' ),
		),
		array(
			'kicker' => __( 'How We Deliver', 'streamlineconnect' ),
			'title'  => __( 'See how our capabilities come together<br>in project delivery', 'streamlineconnect' ),
			'link'   => __( 'See how we deliver', 'streamlineconnect' ),
			'url'    => '/about/how-we-deliver/',
			'file'   => 'images/our-story/explore-cable.png',
			'alt'    => __( 'A crew member pulling cable from a reel on a work site.', 'streamlineconnect' ),
		),
	);
}

/**
 * Carousel cards with saved copy.
 *
 * @return array<int, array<string, string>>
 */
function slc_story_cards() {
	$rows = slc_story_card_defaults();
	foreach ( $rows as $index => &$row ) {
		$n            = $index + 1;
		$row['image']  = "story_card_{$n}_image";
		$row['alt']    = slc_plain( "story_card_{$n}_alt", $row['alt'] );
		$row['kicker'] = slc_plain( "story_card_{$n}_kicker", $row['kicker'] );
		$row['title']  = slc_inline( "story_card_{$n}_title", $row['title'] );
		$row['lead']   = '' === $row['lead'] ? '' : slc_inline( "story_card_{$n}_lead", $row['lead'] );
		$row['text']   = slc_rich( "story_card_{$n}_text", $row['text'] );
	}
	unset( $row );

	return $rows;
}

/**
 * Link cards with saved copy.
 *
 * @return array<int, array<string, string>>
 */
function slc_story_links() {
	$rows = slc_story_link_defaults();
	foreach ( $rows as $index => &$row ) {
		$n           = $index + 1;
		$row['image']  = "story_link_{$n}_image";
		$row['alt']    = slc_plain( "story_link_{$n}_alt", $row['alt'] );
		$row['kicker'] = slc_plain( "story_link_{$n}_kicker", $row['kicker'] );
		$row['title']  = slc_inline( "story_link_{$n}_text", $row['title'] );
		$row['link']   = slc_plain( "story_link_{$n}_label", $row['link'] );
		$row['url']    = slc_href( "story_link_{$n}_url", slc_url( $row['url'] ) );
	}
	unset( $row );

	return $rows;
}

/**
 * Put the Figma photographs into the Our Story image fields when those fields are empty.
 */
function slc_seed_story_images() {
	if ( '1' === get_option( 'slc_story_images_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$page = slc_story_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$assets = array(
		'story_hero_image'    => array( 'images/our-story/hero-team.jpg', 'Our Story hero, crew in front of Zero Emission Rooms' ),
		'story_card_1_image'  => array( 'images/our-story/fibre.jpg', 'Our Story, underground fibre' ),
		'story_card_2_image'  => array( 'images/our-story/ambition-reels.jpg', 'Our Story, dozer laying cable' ),
		'story_card_3_image'  => array( 'images/our-story/manufacture.png', 'Our Story, manufacture' ),
		'story_card_4_image'  => array( 'images/our-story/today-shed.jpg', 'Our Story, workshop and modular rooms' ),
		'story_link_1_image'  => array( 'images/our-story/explore-leaders.jpg', 'Our Story, leaders in the workshop' ),
		'story_link_2_image'  => array( 'images/our-story/explore-cable.png', 'Our Story, crew pulling cable' ),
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
		update_option( 'slc_story_images_seeded', '1', false );
	}
}

/**
 * Bring saved Our Story copy and photographs in line with the current WIP frame.
 *
 * The carousel becomes four rows. A photograph changes only when that field
 * is still empty or still the previous theme file. Runs once.
 */
function slc_apply_story_wip_frame() {
	if ( '1' === get_option( 'slc_story_wip_frame' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) ) {
		return;
	}

	$page = slc_story_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$id   = $page->ID;
	$copy = array(
		array( 'story_standfirst', 'Tony Farrell and Nick Jenkins had seen how far project managers could be from the crews doing the work. A client needed an answer, but that answer might have to pass through several layers of contractors before it came back.', 'Streamline Connect was established in 2018 with a clear ambition: to build a broader infrastructure business capable of delivering the communications networks and critical infrastructure required by modern industry.' ),
		array( 'story_card_1_text', 'They wanted their own people and equipment behind every promise to a client, with fewer people standing between a decision and the work itself. In 2018, they backed themselves and started Streamline Connect. They had experience to draw on from the beginning. People from Streamline Underground Services joined the new business, which also acquired assets from the Western Australian company. Its roots in fibre and underground construction went back to 1996.', "Streamline Connect was created following the acquisition of assets and members of the experienced team from Streamline Underground Services, a Western Australian business whose origins date back to 1996.\n\nOver more than two decades, Streamline Underground developed extensive experience delivering fibre optic and underground infrastructure across regional and remote Australia. That experience in construction and telecommunications provided the foundation for what came next." ),
		array( 'story_card_1_alt', 'Two people walking a rocky site toward a tower and a crane.', 'Two crew members laying cable with a trencher on red earth.' ),
		array( 'story_card_2_text', 'Fibre remained central to our work as we expanded into wireless installation and commissioning for carriers and private network operators. Clients kept our teams engaged between scopes and spoke to us early about future projects. They knew Streamline by the standard of work we’d already delivered, and trusted us to take on more. To extend that responsibility to the power and monitoring systems supporting their networks, we invested in specialist plant and technical teams.', 'The name reflected a broader ambition. While fibre optic infrastructure remained a core capability, Streamline Connect was established to participate across the wider communications infrastructure sector, including carrier and private wireless networks, LTE and microwave systems, and the critical infrastructure required to support them.' ),
		array( 'story_card_2_alt', 'Tracked machine laying cable from a large reel on red earth.', 'Two people in high-visibility clothing working at a mast with antennas.' ),
		array( 'story_card_3_text', 'When clients began asking us to manufacture equipment rooms, we saw a chance to make the next installer’s job easier. We knew from working on site how the placement of a cable entry or the space left for maintenance could affect the work that followed. We could now plan those details from the start, drawing on what our teams had learned in the field. Today, we’re proud to manufacture and test Data Rooms at our Embleton factory.', 'Communications infrastructure increasingly relied on integrated power systems, modular facilities and supporting technologies. In response, Streamline invested in new capability, manufacturing facilities and multidisciplinary expertise, building on its construction foundations so the business could take responsibility for broader infrastructure outcomes.' ),
		array( 'story_link_1_text', 'Tony and Nick still lead Streamline, supported by a management team that understands what clients expect and what it takes to get the work done on site.', 'Meet the people leading<br>Streamline today' ),
		array( 'story_link_1_label', 'Meet our leadership team.', 'Meet our leadership team' ),
		array( 'story_link_2_text', 'Our clients first knew us for fibre. As they trusted us to take on more, we invested in the people and equipment to deliver power systems and modular infrastructure too.', 'See how our capabilities come together<br>in project delivery' ),
		array( 'story_link_2_label', 'Explore our capabilities.', 'See how we deliver' ),
	);
	foreach ( $copy as $row ) {
		slc_replace_saved_copy( $id, $row[0], $row[1], $row[2] );
	}

	$link_url = (string) get_post_meta( $id, 'story_link_2_url', true );
	if ( false !== strpos( $link_url, '/capabilities' ) && false === strpos( $link_url, 'how-we-deliver' ) ) {
		update_field( 'story_link_2_url', '/about/how-we-deliver/', $id );
	}

	$swaps = array(
		'story_card_1_image' => array( 'images/our-story/roots.jpg', 'images/our-story/fibre.jpg', 'Our Story, underground fibre' ),
		'story_card_2_image' => array( 'images/our-story/growth.png', 'images/communications/panel-2.png', 'Our Story, wireless mast' ),
	);
	foreach ( $swaps as $field => $asset ) {
		$previous = (int) slc_import_theme_asset( $asset[0], 'Our Story previous ' . $field );
		$next     = (int) slc_import_theme_asset( $asset[1], $asset[2] );
		$current  = (int) get_post_meta( $id, $field, true );
		if ( $previous && $next && $current === $previous ) {
			update_field( $field, $next, $id );
		}
	}

	$fills = array(
		'story_card_4_image' => array( 'images/modular/panel-4.jpg', 'Our Story, modular buildings' ),
		'story_link_1_image' => array( 'images/about/explore-2.jpg', 'Our Story, leadership' ),
		'story_link_2_image' => array( 'images/about/explore-3.png', 'Our Story, how we deliver' ),
	);
	foreach ( $fills as $field => $asset ) {
		if ( (int) get_post_meta( $id, $field, true ) ) {
			continue;
		}
		$attachment = (int) slc_import_theme_asset( $asset[0], $asset[1] );
		if ( $attachment ) {
			update_field( $field, $attachment, $id );
		}
	}

	if ( function_exists( 'acf_get_field' ) && function_exists( 'acf_delete_field' ) ) {
		foreach ( array( 'story_link_3_text', 'story_link_3_label', 'story_link_3_url' ) as $name ) {
			$field = acf_get_field( $name );
			if ( is_array( $field ) && ! empty( $field['ID'] ) ) {
				acf_delete_field( $field['ID'] );
			}
		}
	}

	update_option( 'slc_story_wip_frame', '1', false );
}

/**
 * Add the Zero Emission Rooms paragraph to the growth row.
 *
 * The welder photograph already matches R07. The paragraph is written only
 * while the row still has the previous single paragraph. Runs once.
 */
function slc_apply_story_r07() {
	if ( '1' === get_option( 'slc_story_r07' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) ) {
		return;
	}

	$page = slc_story_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	slc_replace_saved_copy(
		$page->ID,
		'story_card_3_text',
		'Communications infrastructure increasingly relied on integrated power systems, modular facilities and supporting technologies. In response, Streamline invested in new capability, manufacturing facilities and multidisciplinary expertise, building on its construction foundations so the business could take responsibility for broader infrastructure outcomes.',
		"Communications infrastructure increasingly relied on integrated power systems, modular facilities and supporting technologies. In response, Streamline invested in new capability, manufacturing facilities and multidisciplinary expertise, building on its construction foundations so the business could take responsibility for broader infrastructure outcomes.\n\nThis evolution also led to the development of Zero Emission Rooms (ZER), bringing together our modular manufacturing and renewable energy capabilities to provide practical off-grid facilities for remote operations."
	);

	update_option( 'slc_story_r07', '1', false );
}

/**
 * Bring the Explore Streamline photographs in line with R07.
 *
 * The card wording already matches. A photograph moves only when that field
 * still uses the previous theme file. Runs once.
 */
function slc_apply_story_explore_r07() {
	if ( '1' === get_option( 'slc_story_explore_r07' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) || ! function_exists( 'slc_replace_saved_image' ) ) {
		return;
	}

	$page = slc_story_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$id = $page->ID;
	slc_replace_saved_copy( $id, 'story_link_1_alt', 'Two people walking a site track toward a tower.', 'Two Streamline leaders beside a service vehicle in the workshop.' );
	slc_replace_saved_copy( $id, 'story_link_2_alt', 'Crew handling a cable reel from a truck.', 'A crew member pulling cable from a reel on a work site.' );
	slc_replace_saved_image( $id, 'story_link_1_image', 'images/about/explore-2.jpg', 'images/our-story/explore-leaders.jpg', 'Our Story, leaders in the workshop' );
	slc_replace_saved_image( $id, 'story_link_2_image', 'images/about/explore-3.png', 'images/our-story/explore-cable.png', 'Our Story, crew pulling cable' );

	update_option( 'slc_story_explore_r07', '1', false );
}

/**
 * Bring the hero and story-row photographs in line with R07.
 *
 * Roots and the welder already match, so those stay. A photograph moves only
 * when that field still uses the previous theme file. Runs once.
 */
function slc_apply_story_photos_r07() {
	if ( '1' === get_option( 'slc_story_photos_r07' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) || ! function_exists( 'slc_replace_saved_image' ) ) {
		return;
	}

	$page = slc_story_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$id = $page->ID;
	slc_replace_saved_copy( $id, 'story_hero_alt', 'The Streamline crew in front of an Incident Management room.', 'The Streamline crew gathered in front of Zero Emission Rooms.' );
	slc_replace_saved_copy( $id, 'story_card_2_alt', 'Two people in high-visibility clothing working at a mast with antennas.', 'A dozer laying cable from large reels, with a tower and an excavator behind it.' );
	slc_replace_saved_copy( $id, 'story_card_4_alt', 'Modular buildings on a remote mine site.', 'Modular rooms outside the Streamline workshop.' );
	slc_replace_saved_image( $id, 'story_hero_image', array( 'images/about/proximity-team.jpg', 'images/our-story/hero.png' ), 'images/our-story/hero-team.jpg', 'Our Story hero, crew in front of Zero Emission Rooms' );
	slc_replace_saved_image( $id, 'story_card_2_image', array( 'images/communications/panel-2.png', 'images/our-story/growth.png' ), 'images/our-story/ambition-reels.jpg', 'Our Story, dozer laying cable' );
	slc_replace_saved_image( $id, 'story_card_4_image', 'images/modular/panel-4.jpg', 'images/our-story/today-shed.jpg', 'Our Story, workshop and modular rooms' );

	update_option( 'slc_story_photos_r07', '1', false );
}
