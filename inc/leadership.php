<?php
/**
 * Leadership page fields and the copy from the WIP Leadership frame.
 *
 * @package StreamlineConnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'slc_prepare_leadership_page', 25 );
add_action( 'acf/init', 'slc_seed_leadership_images', 40 );
add_action( 'acf/init', 'slc_apply_leadership_wip_frame', 43 );
add_action( 'acf/init', 'slc_apply_leadership_hero_frame', 48 );
add_action( 'acf/init', 'slc_apply_leadership_r07', 49 );

/**
 * The Leadership page, under About.
 *
 * @return WP_Post|null
 */
function slc_leadership_page_post() {
	$page = get_page_by_path( 'about/leadership' );
	if ( $page instanceof WP_Post ) {
		return $page;
	}

	$page = get_page_by_path( 'leadership' );
	return $page instanceof WP_Post ? $page : null;
}

/**
 * Whether a page is Leadership.
 *
 * @param int $post_id Page id. Defaults to the queried page.
 * @return bool
 */
function slc_is_leadership_page( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_queried_object_id();
	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return false;
	}

	if ( 'page-leadership.php' === get_page_template_slug( $post_id ) ) {
		return true;
	}

	return 'leadership' === get_post_field( 'post_name', $post_id );
}

/**
 * Use the Leadership template so its fields appear in the editor.
 */
function slc_prepare_leadership_page() {
	$page = slc_leadership_page_post();
	if ( ! $page instanceof WP_Post || 'page-leadership.php' === get_page_template_slug( $page->ID ) ) {
		return;
	}

	update_post_meta( $page->ID, '_wp_page_template', 'page-leadership.php' );
}

/**
 * Leadership fields, in page order.
 *
 * @return array<int, array<string, string>>
 */
function slc_leadership_field_catalog() {
	$items = array();
	$add   = function ( $type, $name, $label, $default = '', $toolbar = 'basic', $instructions = '' ) use ( &$items ) {
		$items[] = array(
			'type'         => $type,
			'name'         => $name,
			'label'        => $label,
			'default'      => $default,
			'toolbar'      => $toolbar,
			'plain'        => true,
			'scope'        => 'leadership',
			'instructions' => $instructions,
		);
	};

	$add( 'tab', '', 'Leadership hero' );
	$add( 'image', 'leadership_hero_image', 'Photograph', '', 'basic', 'Photograph behind the headline.' );
	$add( 'text', 'leadership_hero_alt', 'Photograph description', 'The Streamline crew gathered around a site ute.' );
	$add( 'text', 'leadership_breadcrumb_home', 'Breadcrumb home', 'Home' );
	$add( 'text', 'leadership_breadcrumb_parent', 'Breadcrumb parent', 'About' );
	$add( 'text', 'leadership_breadcrumb_current', 'Breadcrumb current', 'Leadership' );
	$add( 'wysiwyg', 'leadership_heading', 'Heading', 'Leadership', 'inline' );
	$add( 'wysiwyg', 'leadership_standfirst', 'Standfirst', 'Streamline remains founder-led, supported by an experienced leadership team drawn from across construction, communications, power, manufacturing and project delivery. Their combined experience reflects the breadth of the business we have become.' );

	$add( 'tab', '', 'Leadership team' );
	$add( 'wysiwyg', 'leadership_group_1_heading', 'Directors heading', 'Directors', 'inline' );
	$add( 'wysiwyg', 'leadership_group_2_heading', 'Senior Management heading', 'Senior Management', 'inline' );
	$add( 'wysiwyg', 'leadership_group_2_intro', 'Senior Management introduction', 'Our senior management team leads the operational and functional areas of the business, bringing specialist experience across project delivery, construction, manufacturing and corporate operations.' );
	$add( 'wysiwyg', 'leadership_group_3_heading', 'Business Development heading', 'Business Development & Sales', 'inline' );
	$add( 'wysiwyg', 'leadership_group_3_intro', 'Business Development introduction', 'Our business development and sales team works with clients to understand upcoming requirements, connect them with the right capability and support opportunities from early engagement through to project development.' );
	foreach ( slc_leadership_person_defaults() as $index => $person ) {
		$n = $index + 1;
		$add( 'image', "leadership_person_{$n}_image", $person['name'] . ' photograph' );
		$add( 'text', "leadership_person_{$n}_alt", $person['name'] . ' photograph description', $person['alt'] );
		$add( 'text', "leadership_person_{$n}_name", $person['name'] . ' name', $person['name'] );
		$add( 'text', "leadership_person_{$n}_role", $person['name'] . ' role', $person['role'] );
		$add( 'wysiwyg', "leadership_person_{$n}_summary", $person['name'] . ' card summary', $person['summary'] );
		$add( 'wysiwyg', "leadership_person_{$n}_bio", $person['name'] . ' biography', $person['bio'] );
	}

	$add( 'tab', '', 'Leadership explore' );
	$add( 'wysiwyg', 'leadership_explore_heading', 'Heading', 'Explore Streamline', 'inline' );
	foreach ( slc_leadership_link_defaults() as $index => $card ) {
		$n = $index + 1;
		$add( 'image', "leadership_link_{$n}_image", $card['kicker'] . ' photograph' );
		$add( 'text', "leadership_link_{$n}_alt", $card['kicker'] . ' photograph description', $card['alt'] );
		$add( 'text', "leadership_link_{$n}_kicker", $card['kicker'] . ' label', $card['kicker'] );
		$add( 'wysiwyg', "leadership_link_{$n}_text", $card['kicker'] . ' title', $card['title'], 'inline' );
		$add( 'text', "leadership_link_{$n}_label", $card['kicker'] . ' link label', $card['link'] );
		$add( 'text', "leadership_link_{$n}_url", $card['kicker'] . ' link', $card['url'], 'basic', 'Path or full URL.' );
	}

	$add( 'tab', '', 'Leadership enquiry' );
	$add( 'wysiwyg', 'leadership_enquiry_heading', 'Heading', 'Discuss your project', 'inline' );
	$add( 'wysiwyg', 'leadership_enquiry_body', 'Body', 'Tell us what you’re planning, where the site is and the programme you’re working on.' );
	$add( 'text', 'leadership_enquiry_label', 'Button', 'Discuss your project' );

	return $items;
}

/**
 * The seven leadership cards, in carousel order.
 *
 * @return array<int, array<string, string>>
 */
function slc_leadership_person_defaults() {
	$portrait = 'images/leadership/portrait.png';
	$alt      = __( 'Placeholder portrait in a Streamline polo.', 'streamlineconnect' );

	return array(
		array(
			'name'    => __( 'Tony Farrell', 'streamlineconnect' ),
			'role'    => __( 'Managing Director', 'streamlineconnect' ),
			'summary' => __( 'Tony co-founded Streamline Connect in 2018 and leads the strategy and direction of the business, drawing on broad experience across leadership, technology, manufacturing and infrastructure delivery.', 'streamlineconnect' ),
			'bio'     => __( 'Tony’s career spans military service, leadership development, project management, technology and infrastructure delivery in Australia and the United States. This varied experience has shaped a practical and commercial approach to building teams, developing capability and delivering for customers.

As a part-owner and director of an Australian manufacturing business, Tony was involved in relocating its operations to the United States, where he spent six years helping lead the business. After returning to Australia, Tony moved into communications infrastructure with Visionstream before co-founding Streamline Connect in 2018.

As Managing Director, Tony leads the strategy and direction of the business, including its expansion across communications, power and modular infrastructure and the continued development of Streamline’s construction and manufacturing capability.', 'streamlineconnect' ),
			'file' => $portrait,
			'alt'  => $alt,
			'more' => '1',
		),
		array(
			'name'    => __( 'Nick Jenkins', 'streamlineconnect' ),
			'role'    => __( 'Director', 'streamlineconnect' ),
			'summary' => __( 'Nick Jenkins co-founded Streamline Connect in 2018 and brings extensive experience across civil engineering, major construction and communications infrastructure. As Director, Nick Jenkins draws on a strong project delivery and operational background to support major client relationships, business development and the continued growth of Streamline.', 'streamlineconnect' ),
			'bio'     => __( 'Nick Jenkins is a civil engineer whose career has spanned design, major construction and communications infrastructure in Australia and the United Kingdom. After beginning his career in Western Australia, Nick Jenkins moved to the UK, where he worked on major demolition and construction projects, including at Canary Wharf.

On returning to Australia, Nick Jenkins joined Broad and worked across major construction projects in the Northern Territory and Pilbara before moving to Visionstream. There, Nick took on a national role as Operations Manager for Mining, responsible for communications infrastructure delivery across the resources sector.

As Director, Nick Jenkins brings deep construction and operational experience to client engagement, major opportunities and the continued development of the business.', 'streamlineconnect' ),
			'file' => $portrait,
			'alt'  => $alt,
			'more' => '1',
		),
		array(
			'name'    => __( 'Andrew Angelatos', 'streamlineconnect' ),
			'role'    => __( 'General Manager, Projects', 'streamlineconnect' ),
			'summary' => '',
			'bio'     => __( 'Andrew Angelatos has managed major infrastructure works, including cable landing stations for the North West Cable System at Darwin and Port Hedland and communications infrastructure for Rio Tinto’s Cape Lambert Port B project. His experience spans civil operations and project management, including construction, technical installation, and commissioning.

Andrew recently stepped into the role of General Manager, Projects, leading Streamline’s project managers and operational delivery teams. Alongside overseeing delivery, he is working to improve the systems and processes used across projects, supporting teams as the company takes on a growing range of work.', 'streamlineconnect' ),
			'file' => $portrait,
			'alt'  => $alt,
			'more' => '1',
		),
		array(
			'name'    => __( 'Elliot Metcalf', 'streamlineconnect' ),
			'role'    => __( 'Chief Technology Officer', 'streamlineconnect' ),
			'summary' => '',
			'bio'     => __( 'Elliot Metcalf has worked in telecommunications for two decades, progressing from technical installation into network deployment and project management. His career includes roles with Westcom Consulting, Huawei, Telstra, Vodafone and Aqura Technologies, giving him experience of mobile network infrastructure from the perspectives of technicians, carriers, vendors and contractors.

At Streamline, Elliot contributes that experience to the company’s technical leadership, particularly its wireless communications work. Having worked across both field installation and network project delivery, he understands the requirements to consider when planning, installing, and commissioning telecommunications infrastructure.', 'streamlineconnect' ),
			'file' => $portrait,
			'alt'  => $alt,
			'more' => '1',
		),
		array(
			'name' => __( 'Graeme Homer', 'streamlineconnect' ),
			'role' => __( 'Head of Modules', 'streamlineconnect' ),
			'summary' => '',
			'bio'     => __( 'Graeme Homer has 20 years’ experience across construction, electrical and communications operations and project management. He holds Project Management Professional (PMP) certification, a Certificate III in Electrotechnology, has completed the WAE200 Electrical Contractors Course and is accredited in photovoltaic and battery storage system design and installation.

As Head of Modules, he oversees Streamline’s modular manufacturing operations, including production, engineering and design coordination, procurement, commercial management, safety and quality. He also manages resources, client engagement and project delivery from concept through manufacture, testing and site handover.', 'streamlineconnect' ),
			'file' => $portrait,
			'alt'  => $alt,
			'more' => '1',
		),
		array(
			'name' => __( 'Antoinette Hinchley', 'streamlineconnect' ),
			'role' => __( 'Finance Manager', 'streamlineconnect' ),
			'summary' => '',
			'bio'     => __( 'Antoinette Hinchley is a Chartered Accountant and Streamline’s Finance Manager. She oversees the company’s financial management and compliance, leading the finance team across budgeting, forecasting and financial reporting.

Her responsibilities also include transactional records and payroll, alongside working with auditors and regulatory bodies. She oversees the financial processes that support Streamline’s day-to-day operations and its reporting and compliance obligations.', 'streamlineconnect' ),
			'file' => $portrait,
			'alt'  => $alt,
			'more' => '1',
		),
		array(
			'name'    => __( 'Anthony Auld', 'streamlineconnect' ),
			'role'    => __( 'Head of Strategic Growth', 'streamlineconnect' ),
			'summary' => '',
			'bio'     => __( 'Anthony Auld has more than 20 years of experience in IT, networking and data centre infrastructure across Asia-Pacific and Europe. At Rittal, he developed the data centre business and worked on modular and on-premises deployments. He subsequently spent several years at DXN, working with clients and technical teams on modular data centre opportunities across multiple industries.

Anthony joined Streamline in 2026 as Head of Strategic Growth. His work focuses on developing client relationships and commercial opportunities across the company’s infrastructure capabilities. He brings extensive experience of the technical and commercial requirements of modular data centre projects, particularly for clients in mining, telecommunications, defence and government.', 'streamlineconnect' ),
			'file' => $portrait,
			'alt'  => $alt,
			'more' => '1',
		),
	);
}

/**
 * Leadership cards with saved copy.
 *
 * @return array<int, array<string, string>>
 */
function slc_leadership_people() {
	$rows = slc_leadership_person_defaults();
	foreach ( $rows as $index => &$row ) {
		$n            = $index + 1;
		$row['image'] = "leadership_person_{$n}_image";
		$row['alt']   = slc_plain( "leadership_person_{$n}_alt", $row['alt'] );
		$row['name']    = slc_plain( "leadership_person_{$n}_name", $row['name'] );
		$row['role']    = slc_plain( "leadership_person_{$n}_role", $row['role'] );
		$row['summary'] = slc_rich( "leadership_person_{$n}_summary", $row['summary'] );
		$row['bio']     = slc_rich( "leadership_person_{$n}_bio", $row['bio'] );
	}
	unset( $row );

	return $rows;
}

/**
 * Put the Figma photographs into the Leadership image fields when those fields are empty.
 */
function slc_seed_leadership_images() {
	if ( '1' === get_option( 'slc_leadership_images_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$page = slc_leadership_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$assets = array(
		'leadership_hero_image'      => array( 'images/leadership/hero-ute.jpg', 'Leadership hero, crew around a site ute' ),
		'leadership_link_1_image'    => array( 'images/leadership/office.jpg', 'Leadership, headquarters' ),
		'leadership_link_2_image'    => array( 'images/our-story/explore-cable.png', 'Leadership, crew pulling cable' ),
	);
	foreach ( slc_leadership_person_defaults() as $index => $person ) {
		$assets[ 'leadership_person_' . ( $index + 1 ) . '_image' ] = array( $person['file'], $person['name'] . ' portrait' );
	}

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
		update_option( 'slc_leadership_images_seeded', '1', false );
	}
}

/**
 * The three leadership groups, in page order.
 *
 * @return array<int, array<string, mixed>>
 */
function slc_leadership_group_defaults() {
	return array(
		array(
			'id'      => 'directors',
			'heading' => __( 'Directors', 'streamlineconnect' ),
			'intro'   => '',
			'tone'    => '',
			'from'    => 0,
			'count'   => 2,
		),
		array(
			'id'      => 'senior_management',
			'heading' => __( 'Senior Management', 'streamlineconnect' ),
			'intro'   => __( 'Our senior management team leads the operational and functional areas of the business, bringing specialist experience across project delivery, construction, manufacturing and corporate operations.', 'streamlineconnect' ),
			'tone'    => 'section--grey',
			'from'    => 2,
			'count'   => 4,
		),
		array(
			'id'      => 'business_development_sales',
			'heading' => __( 'Business Development & Sales', 'streamlineconnect' ),
			'intro'   => __( 'Our business development and sales team works with clients to understand upcoming requirements, connect them with the right capability and support opportunities from early engagement through to project development.', 'streamlineconnect' ),
			'tone'    => '',
			'from'    => 6,
			'count'   => 1,
		),
	);
}

/**
 * Leadership groups with saved headings and their people.
 *
 * @return array<int, array<string, mixed>>
 */
function slc_leadership_groups() {
	$people = slc_leadership_people();
	$groups = slc_leadership_group_defaults();
	foreach ( $groups as $index => &$group ) {
		$n                 = $index + 1;
		$group['heading'] = slc_inline( "leadership_group_{$n}_heading", $group['heading'] );
		$group['intro']   = '' === $group['intro'] ? '' : slc_rich( "leadership_group_{$n}_intro", $group['intro'] );
		$group['people']  = array_slice( $people, $group['from'], $group['count'] );
	}
	unset( $group );

	return $groups;
}

/**
 * The two Explore Streamline cards.
 *
 * @return array<int, array<string, string>>
 */
function slc_leadership_link_defaults() {
	return array(
		array(
			'kicker' => __( 'Our Story', 'streamlineconnect' ),
			'title'  => __( 'How Streamline has evolved', 'streamlineconnect' ),
			'link'   => __( 'Read our story', 'streamlineconnect' ),
			'url'    => '/about/our-story/',
			'file'   => 'images/leadership/office.jpg',
			'alt'    => __( 'Streamline Connect headquarters, a glass and concrete building with the company name on the facade.', 'streamlineconnect' ),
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
 * Explore cards with saved copy.
 *
 * @return array<int, array<string, string>>
 */
function slc_leadership_links() {
	$rows = slc_leadership_link_defaults();
	foreach ( $rows as $index => &$row ) {
		$n             = $index + 1;
		$row['image']  = "leadership_link_{$n}_image";
		$row['alt']    = slc_plain( "leadership_link_{$n}_alt", $row['alt'] );
		$row['kicker'] = slc_plain( "leadership_link_{$n}_kicker", $row['kicker'] );
		$row['title']  = slc_inline( "leadership_link_{$n}_text", $row['title'] );
		$row['link']   = slc_plain( "leadership_link_{$n}_label", $row['link'] );
		$row['url']    = slc_href( "leadership_link_{$n}_url", slc_url( $row['url'] ) );
	}
	unset( $row );

	return $rows;
}

/**
 * Bring saved Leadership copy in line with the current WIP frame.
 *
 * Tony and Nick gain a short card summary and a new full biography. A photograph
 * is added only when that field is still empty. Runs once.
 */
function slc_apply_leadership_wip_frame() {
	if ( '1' === get_option( 'slc_leadership_wip_frame' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) ) {
		return;
	}

	$page = slc_leadership_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$id   = $page->ID;
	$copy = array(
		array( 'leadership_standfirst', 'Streamline’s leadership draws on experience in construction, telecommunications, electrical systems and modular manufacturing. Our directors and senior managers oversee projects and client relationships, working with supervisors and technical specialists who know the demands of delivery.', 'Streamline remains founder-led, supported by an experienced leadership team drawn from across construction, communications, power, manufacturing and project delivery. Their combined experience reflects the breadth of the business we have become.' ),
		array( 'leadership_person_1_summary', '', 'Tony co-founded Streamline Connect in 2018 and leads the strategy and direction of the business, drawing on broad experience across leadership, technology, manufacturing and infrastructure delivery.' ),
		array( 'leadership_person_1_bio', 'Tony Farrell’s career has centred on telecommunications and infrastructure construction, including major fibre and wireless projects across remote Australia. His experience combines an understanding of the commercial expectations of major infrastructure clients with the practical demands of managing construction, from mobilising crews and equipment to meeting on-site project requirements. Tony co-founded Streamline Connect with Nick Jenkins in 2018 and continues to set its direction as Managing Director. He remains involved in major client relationships and decisions about the company’s investment in people and equipment. As Streamline has grown, he has placed particular emphasis on developing its leadership and preserving the culture that established the business.', 'Tony’s career spans military service, leadership development, project management, technology and infrastructure delivery in Australia and the United States. This varied experience has shaped a practical and commercial approach to building teams, developing capability and delivering for customers.

As a part-owner and director of an Australian manufacturing business, Tony was involved in relocating its operations to the United States, where he spent six years helping lead the business. After returning to Australia, Tony moved into communications infrastructure with Visionstream before co-founding Streamline Connect in 2018.

As Managing Director, Tony leads the strategy and direction of the business, including its expansion across communications, power and modular infrastructure and the continued development of Streamline’s construction and manufacturing capability.' ),
		array( 'leadership_person_2_summary', '', 'Nick Jenkins co-founded Streamline Connect in 2018 and brings extensive experience across civil engineering, major construction and communications infrastructure. As Director, Nick Jenkins draws on a strong project delivery and operational background to support major client relationships, business development and the continued growth of Streamline.' ),
		array( 'leadership_person_2_bio', 'Nick Jenkins’s industry experience spans telecommunications, mining connectivity and modular infrastructure. He has spoken publicly about communications networks supporting autonomous mining operations and represented Streamline in a modular communications facility project with DXN in the Pilbara. His experience includes projects where reliable network connections, equipment protection and power requirements are essential to remote operations. Nick co-founded Streamline with Tony Farrell and remains involved in its communications and modular infrastructure work. This includes client discussions about Communication Equipment Rooms and Zero Emission Rooms, particularly where available power, network connections and site conditions influence the choice of facility.', 'Nick Jenkins is a civil engineer whose career has spanned design, major construction and communications infrastructure in Australia and the United Kingdom. After beginning his career in Western Australia, Nick Jenkins moved to the UK, where he worked on major demolition and construction projects, including at Canary Wharf.

On returning to Australia, Nick Jenkins joined Broad and worked across major construction projects in the Northern Territory and Pilbara before moving to Visionstream. There, Nick took on a national role as Operations Manager for Mining, responsible for communications infrastructure delivery across the resources sector.

As Director, Nick Jenkins brings deep construction and operational experience to client engagement, major opportunities and the continued development of the business.' ),
		array( 'leadership_person_5_bio', 'Graeme Homer has 20 years’ experience across construction, electrical and communications operations and project management. He holds Project Management Professional (PMP) certification, a Certificate III in Electrotechnology, has completed the WAE200 Electrical Contractors Course and is accredited in photovoltaic and battery storage system design and installation. As Head of Modules, he oversees Streamline’s modular manufacturing operations, including production, engineering and design coordination, procurement, commercial management, safety and quality. He also manages resources, client engagement and project delivery from concept through manufacture, testing and site handover.', 'Graeme Homer has 20 years’ experience across construction, electrical and communications operations and project management. He holds Project Management Professional (PMP) certification, a Certificate III in Electrotechnology, has completed the WAE200 Electrical Contractors Course and is accredited in photovoltaic and battery storage system design and installation.

As Head of Modules, he oversees Streamline’s modular manufacturing operations, including production, engineering and design coordination, procurement, commercial management, safety and quality. He also manages resources, client engagement and project delivery from concept through manufacture, testing and site handover.' ),
		array( 'leadership_person_6_bio', 'Antoinette Hinchley is a Chartered Accountant and Streamline’s Finance Manager. She oversees the company’s financial management and compliance, leading the finance team across budgeting, forecasting and financial reporting. Her responsibilities also include transactional records and payroll, alongside working with auditors and regulatory bodies. She oversees the financial processes that support Streamline’s day-to-day operations and its reporting and compliance obligations.', 'Antoinette Hinchley is a Chartered Accountant and Streamline’s Finance Manager. She oversees the company’s financial management and compliance, leading the finance team across budgeting, forecasting and financial reporting.

Her responsibilities also include transactional records and payroll, alongside working with auditors and regulatory bodies. She oversees the financial processes that support Streamline’s day-to-day operations and its reporting and compliance obligations.' ),
	);
	foreach ( $copy as $row ) {
		slc_replace_saved_copy( $id, $row[0], $row[1], $row[2] );
	}

	$fills = array(
		'leadership_link_1_image' => array( 'images/leadership/office.jpg', 'Leadership, headquarters' ),
		'leadership_link_2_image' => array( 'images/about/explore-3.png', 'Leadership, how we deliver' ),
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

	update_option( 'slc_leadership_wip_frame', '1', false );
}

/**
 * Put the WIP Leadership hero back on the two people walking the site.
 *
 * The earlier photo pass used the Incident Management crew. The frame shows
 * the walking photograph. Swaps only while the field still points at that crew.
 */
function slc_apply_leadership_hero_frame() {
	if ( '1' === get_option( 'slc_leadership_hero_frame' ) || ! function_exists( 'slc_replace_saved_image' ) || ! function_exists( 'slc_replace_saved_copy' ) ) {
		return;
	}

	$page = slc_leadership_page_post();
	if ( ! $page instanceof WP_Post || ! is_readable( get_theme_file_path( 'assets/images/our-story/roots.jpg' ) ) ) {
		return;
	}

	slc_replace_saved_image( $page->ID, 'leadership_hero_image', array( '', 'images/about/proximity-team.jpg' ), 'images/our-story/roots.jpg', 'Leadership hero, people walking a site' );
	slc_replace_saved_copy( $page->ID, 'leadership_hero_alt', 'The Streamline crew in front of an Incident Management room.', 'Two people walking a rocky site toward a tower and a crane.' );
	update_option( 'slc_leadership_hero_frame', '1', false );
}

/**
 * Bring the Leadership hero and Explore Streamline photograph in line with R07.
 *
 * The office card already matches. Portraits stay on the placeholder. A
 * photograph moves only when that field still uses the previous theme file.
 * Runs once.
 */
function slc_apply_leadership_r07() {
	if ( '1' === get_option( 'slc_leadership_r07' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) || ! function_exists( 'slc_replace_saved_image' ) ) {
		return;
	}

	$page = slc_leadership_page_post();
	if ( ! $page instanceof WP_Post ) {
		return;
	}

	$id = $page->ID;
	slc_replace_saved_copy( $id, 'leadership_hero_alt', 'Two people walking a rocky site toward a tower and a crane.', 'The Streamline crew gathered around a site ute.' );
	slc_replace_saved_copy( $id, 'leadership_link_2_alt', 'Crew handling a cable reel from a truck.', 'A crew member pulling cable from a reel on a work site.' );
	slc_replace_saved_image( $id, 'leadership_hero_image', 'images/our-story/roots.jpg', 'images/leadership/hero-ute.jpg', 'Leadership hero, crew around a site ute' );
	slc_replace_saved_image( $id, 'leadership_link_2_image', 'images/about/explore-3.png', 'images/our-story/explore-cable.png', 'Leadership, crew pulling cable' );

	update_option( 'slc_leadership_r07', '1', false );
}
