<?php
/**
 * Approved home-page content and shared destinations.
 *
 * @package StreamlineConnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Build a site URL, keeping a #fragment intact.
 *
 * @param string $path Path beginning with /.
 */
function slc_url( $path = '/' ) {
	$fragment = '';
	$hash     = strpos( $path, '#' );

	if ( false !== $hash ) {
		$fragment = substr( $path, $hash );
		$path     = substr( $path, 0, $hash );
	}

	$path = trim( $path, '/' );

	if ( '' === $path ) {
		return home_url( '/' ) . $fragment;
	}

	return home_url( user_trailingslashit( $path ) ) . $fragment;
}

/**
 * Every "Discuss your project" control uses this destination.
 */
function slc_discuss_url() {
	return slc_href( 'discuss_url', slc_url( '/contact/' ) );
}

/**
 * Visible label for one Discuss control.
 *
 * @param string $field    Label field.
 * @param string $fallback Theme label.
 * @return string
 */
function slc_discuss_label( $field, $fallback = 'Discuss your project' ) {
	return slc_plain( $field, $fallback );
}

/**
 * Overlay numbered text fields onto a list of rows.
 *
 * @param array<int, array<string, mixed>> $rows      Theme rows.
 * @param string                            $prefix    Field prefix.
 * @param string[]                          $text_keys String keys.
 * @param string[]                          $url_keys  URL keys.
 * @return array<int, array<string, mixed>>
 */
function slc_bind_list( $rows, $prefix, $text_keys, $url_keys = array() ) {
	foreach ( $rows as $index => &$row ) {
		$n = $index + 1;
		foreach ( $text_keys as $key ) {
			$field                   = $prefix . '_' . $n . '_' . $key;
			$row[ $key . '_field' ]  = $field;
			if ( isset( $row[ $key ] ) && is_string( $row[ $key ] ) ) {
				$row[ $key ] = slc_plain( $field, $row[ $key ] );
			}
		}
		foreach ( $url_keys as $key ) {
			$field                  = $prefix . '_' . $n . '_' . $key;
			$row[ $key . '_field' ] = $field;
			$row[ $key ]            = slc_href( $field, $row[ $key ] );
		}
	}
	unset( $row );

	return $rows;
}

/**
 * Theme file URL under assets/.
 *
 * @param string $path Path relative to assets/.
 */
function slc_asset( $path ) {
	return get_theme_file_uri( 'assets/' . ltrim( $path, '/' ) );
}

/**
 * Print a decorative icon from the design file.
 *
 * @param string $file Icon filename.
 */
function slc_icon( $file, $class = '' ) {
	printf(
		'<img class="%1$s" src="%2$s" alt="" decoding="async" />',
		esc_attr( trim( 'icon ' . $class ) ),
		esc_url( slc_asset( 'icons/' . $file ) )
	);
}

/**
 * Primary navigation. Capabilities, Products, and About open a panel.
 */
function slc_nav_items() {
	$items = array(
		array(
			'label'   => __( 'Capabilities', 'streamlineconnect' ),
			'field'   => 'nav_capabilities_label',
			'url'     => slc_url( '/capabilities/' ),
			'root'    => 'capabilities',
			'panel'   => 'capabilities',
			'chevron' => true,
		),
		array(
			'label'   => __( 'Products', 'streamlineconnect' ),
			'field'   => 'nav_products_label',
			'url'     => slc_url( '/products/' ),
			'root'    => 'products',
			'panel'   => 'products',
			'chevron' => true,
		),
		array(
			'label'   => __( 'Projects', 'streamlineconnect' ),
			'field'   => 'nav_projects_label',
			'url'     => slc_url( '/projects/' ),
			'root'    => 'projects',
			'menu'    => false,
			'chevron' => true,
		),
		array(
			'label'   => __( 'About', 'streamlineconnect' ),
			'field'   => 'nav_about_label',
			'url'     => slc_url( '/about/' ),
			'root'    => 'about',
			'panel'   => 'about',
			'chevron' => true,
		),
		array(
			'label'   => __( 'Contact', 'streamlineconnect' ),
			'field'   => 'nav_contact_label',
			'url'     => slc_url( '/contact/' ),
			'root'    => 'contact',
			'menu'    => false,
			'chevron' => false,
		),
	);

	foreach ( $items as &$item ) {
		$item['label'] = slc_plain( $item['field'], $item['label'] );
	}
	unset( $item );

	return $items;
}

/**
 * Whether the current view belongs to a primary menu item.
 *
 * Child pages keep their parent item active. A project case study keeps Projects active.
 *
 * @param string $root Top-level page slug for the menu item.
 * @return bool
 */
function slc_nav_is_current( $root ) {
	if ( 'projects' === $root && ( is_singular( 'project' ) || is_tax( 'industry' ) || is_tax( 'capability' ) || is_tax( 'project_category' ) ) ) {
		return true;
	}

	if ( ! is_page() ) {
		return false;
	}

	$page_id = (int) get_queried_object_id();
	while ( $page_id ) {
		$page = get_post( $page_id );
		if ( ! $page instanceof WP_Post ) {
			return false;
		}
		if ( $page->post_name === $root && 0 === (int) $page->post_parent ) {
			return true;
		}
		$page_id = (int) $page->post_parent;
	}

	return false;
}

/**
 * Capabilities menu, using the page taxonomy rather than the Latin stand-ins.
 */
function slc_capability_menu() {
	return array(
		'id'        => 'capabilities_menu',
		'prefix'    => 'menu',
		'title'     => __( 'Capabilities', 'streamlineconnect' ),
		'intro'     => __( 'Integrated infrastructure from design through to delivery.', 'streamlineconnect' ),
		'all_label' => __( 'All capabilities', 'streamlineconnect' ),
		'all_url'   => slc_url( '/capabilities/' ),
		'sections'  => array(),
		'columns'   => array(
			array(
				'key'     => '1',
				'title'   => __( 'Communications Infrastructure', 'streamlineconnect' ),
				'url'     => slc_url( '/capabilities/communications-infrastructure/' ),
				'summary' => __( 'Connecting critical operations', 'streamlineconnect' ),
				'links'   => array(
					array(
						'label' => __( 'Fibre Optic Cable', 'streamlineconnect' ),
						'url'   => slc_url( '/capabilities/communications-infrastructure/#fibre_networks' ),
					),
					array(
						'label' => __( 'Wireless Networks', 'streamlineconnect' ),
						'url'   => slc_url( '/capabilities/communications-infrastructure/#wireless_infrastructure' ),
					),
					array(
						'label' => __( 'Critical Communications', 'streamlineconnect' ),
						'url'   => slc_url( '/capabilities/communications-infrastructure/' ),
					),
					array(
						'label' => __( 'Communications Facilities', 'streamlineconnect' ),
						'url'   => slc_url( '/capabilities/communications-infrastructure/#communications_facilities' ),
					),
				),
			),
			array(
				'key'     => '3',
				'title'   => __( 'Power & Energy', 'streamlineconnect' ),
				'url'     => slc_url( '/capabilities/power-and-energy/' ),
				'summary' => __( 'Reliable power for critical infrastructure', 'streamlineconnect' ),
				'links'   => array(
					array(
						'label' => __( 'Electrical Infrastructure', 'streamlineconnect' ),
						'url'   => slc_url( '/capabilities/power-and-energy/#electrical_infrastructure' ),
					),
					array(
						'label' => __( 'Renewable & Hybrid Energy', 'streamlineconnect' ),
						'url'   => slc_url( '/capabilities/power-and-energy/' ),
					),
					array(
						'label' => __( 'Remote Power', 'streamlineconnect' ),
						'url'   => slc_url( '/capabilities/power-and-energy/#remote_power' ),
					),
					array(
						'label' => __( 'Battery Energy Storage', 'streamlineconnect' ),
						'url'   => slc_url( '/capabilities/power-and-energy/' ),
					),
				),
			),
			array(
				'key'     => '2',
				'title'   => __( 'Modular Infrastructure', 'streamlineconnect' ),
				'url'     => slc_url( '/capabilities/modular-infrastructure/' ),
				'summary' => __( 'Factory-built infrastructure, ready for deployment', 'streamlineconnect' ),
				'links'   => array(
					array(
						'label' => __( 'Data Rooms', 'streamlineconnect' ),
						'url'   => slc_url( '/products/data-rooms/' ),
					),
					array(
						'label' => __( 'Site Facilities', 'streamlineconnect' ),
						'url'   => slc_url( '/products/facilities/' ),
					),
					array(
						'label' => __( 'Custom Modular Solutions', 'streamlineconnect' ),
						'url'   => slc_url( '/capabilities/modular-infrastructure/#custom_modular_solutions' ),
					),
					array(
						'label' => __( 'Zero Emission Rooms', 'streamlineconnect' ),
						'url'   => slc_url( '/capabilities/modular-infrastructure/#zero_emission_rooms' ),
					),
				),
			),
		),
	);
}

/**
 * Products menu. Data Rooms and Facilities stay under Products.
 *
 * @return array<string, mixed>
 */
function slc_products_menu() {
	$zer = slc_url( '/capabilities/modular-infrastructure/#zero_emission_rooms' );

	return array(
		'id'        => 'products_menu',
		'prefix'    => 'menu_products',
		'title'     => __( 'Products', 'streamlineconnect' ),
		'intro'     => __( 'Factory-built infrastructure designed for deployment in demanding environments.', 'streamlineconnect' ),
		'all_label' => __( 'All products', 'streamlineconnect' ),
		'all_url'   => slc_url( '/products/' ),
		'sections'  => array(),
		'columns'   => array(
			array(
				'key'     => '1',
				'title'   => __( 'Data Rooms', 'streamlineconnect' ),
				'url'     => slc_url( '/products/data-rooms/' ),
				'summary' => __( 'Purpose-built environments for critical communications and IT infrastructure.', 'streamlineconnect' ),
				'links'   => array(
					array(
						'label' => __( 'Communication Equipment Rooms', 'streamlineconnect' ),
						'url'   => slc_url( '/products/data-rooms/#communication_equipment_rooms' ),
					),
					array(
						'label' => __( 'Modular Data Centres', 'streamlineconnect' ),
						'url'   => slc_url( '/products/data-rooms/#modular_data_centres' ),
					),
					array(
						'label' => __( 'Fibre Regeneration Rooms', 'streamlineconnect' ),
						'url'   => slc_url( '/products/data-rooms/#fibre_regeneration_rooms' ),
					),
					array(
						'label' => __( 'Skids', 'streamlineconnect' ),
						'url'   => slc_url( '/products/data-rooms/#skids' ),
					),
				),
			),
			array(
				'key'     => '2',
				'title'   => __( 'Facilities', 'streamlineconnect' ),
				'url'     => slc_url( '/products/facilities/' ),
				'summary' => __( 'Modular facilities designed around people, operations and site requirements.', 'streamlineconnect' ),
				'links'   => array(
					array(
						'label' => __( 'Zero Emission Rooms', 'streamlineconnect' ),
						'url'   => $zer,
					),
					array(
						'label' => __( 'Offices & Crib Rooms', 'streamlineconnect' ),
						'url'   => slc_url( '/products/facilities/#site_offices' ),
					),
					array(
						'label' => __( 'Ablutions & Amenities', 'streamlineconnect' ),
						'url'   => slc_url( '/products/facilities/#ablution_facilities' ),
					),
					array(
						'label' => __( 'Accommodation', 'streamlineconnect' ),
						'url'   => slc_url( '/products/facilities/' ),
					),
					array(
						'label' => __( 'Custom Facilities', 'streamlineconnect' ),
						'url'   => slc_url( '/products/facilities/#custom_facilities' ),
					),
				),
			),
		),
		'feature'   => array(
			'title' => __( 'Zero Emission Rooms', 'streamlineconnect' ),
			'text'  => __( 'Off-grid facilities without dependence on diesel generation.', 'streamlineconnect' ),
			'url'   => $zer,
			'file'  => 'images/products/menu-zer.png',
			'alt'   => __( 'A white Zero Emission Room with a green ZER mark.', 'streamlineconnect' ),
		),
	);
}

/**
 * Use the cut-out Zero Emission Room in the Products menu.
 *
 * Swaps the saved photograph only while it still points at the rooftop photograph.
 * Runs once.
 */
function slc_apply_products_menu_photo() {
	if ( '1' === get_option( 'slc_products_menu_photo' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_import_theme_asset' ) ) {
		return;
	}

	$settings = function_exists( 'slc_settings_post_id' ) ? slc_settings_post_id() : 0;
	if ( ! $settings ) {
		return;
	}

	$previous = (int) slc_import_theme_asset( 'images/modular/panel-1.jpg', 'Modular Infrastructure, Zero Emission Room' );
	$current  = (int) get_post_meta( $settings, 'menu_products_feature_image', true );
	if ( $previous && $current === $previous ) {
		$next = (int) slc_import_theme_asset( 'images/products/menu-zer.png', 'Products menu, Zero Emission Room' );
		if ( $next ) {
			update_field( 'menu_products_feature_image', $next, $settings );
		}
	}

	if ( function_exists( 'slc_replace_saved_copy' ) ) {
		slc_replace_saved_copy(
			$settings,
			'menu_products_feature_alt',
			'A white Zero Emission Room with rooftop solar panels.',
			'A white Zero Emission Room with a green ZER mark.'
		);
	}

	update_option( 'slc_products_menu_photo', '1', false );
}
add_action( 'acf/init', 'slc_apply_products_menu_photo', 45 );

/**
 * About menu. Columns are the pages under About, and each link is a section on that page.
 */
function slc_about_menu() {
	return array(
		'id'        => 'about_menu',
		'prefix'    => 'menu_about',
		'title'     => __( 'About', 'streamlineconnect' ),
		'intro'     => __( 'Streamline Connect is a Western Australian contractor delivering communications networks, power systems and modular infrastructure across Australia.', 'streamlineconnect' ),
		'all_label' => __( 'All about', 'streamlineconnect' ),
		'all_url'   => slc_url( '/about/' ),
		'sections'  => array(
			array(
				'label' => __( 'Explore Streamline', 'streamlineconnect' ),
				'url'   => slc_url( '/about/#explore_streamline' ),
			),
			array(
				'label' => __( 'Our people. Our capability.', 'streamlineconnect' ),
				'url'   => slc_url( '/about/#the_people_behind_the_work' ),
			),
		),
		'columns'   => array(
			array(
				'title'   => __( 'Our Story', 'streamlineconnect' ),
				'url'     => slc_url( '/about/our-story/' ),
				'summary' => __( 'Trace Streamline Connect’s development from its telecommunications heritage to its establishment in 2018 and expansion into power and modular manufacturing.', 'streamlineconnect' ),
				'links'   => array(
					array(
						'label' => __( 'Meet our leadership team', 'streamlineconnect' ),
						'url'   => slc_url( '/about/leadership/' ),
					),
					array(
						'label' => __( 'Explore our capabilities', 'streamlineconnect' ),
						'url'   => slc_url( '/capabilities/' ),
					),
				),
			),
			array(
				'title'   => __( 'Leadership', 'streamlineconnect' ),
				'url'     => slc_url( '/about/leadership/' ),
				'summary' => __( 'Our leaders work directly with clients and project teams, taking responsibility for the commitments we make and the work we deliver.', 'streamlineconnect' ),
				'links'   => array(
					array(
						'label' => __( 'Team capabilities', 'streamlineconnect' ),
						'url'   => slc_url( '/about/leadership/#directors' ),
					),
				),
			),
			array(
				'title'   => __( 'How We Deliver', 'streamlineconnect' ),
				'url'     => slc_url( '/about/how-we-deliver/' ),
				'summary' => __( 'See how we bring together design, construction, manufacturing, installation and commissioning, with the flexibility to deliver a defined scope or help develop the solution.', 'streamlineconnect' ),
				'links'   => array(
					array(
						'label' => __( 'See how we deliver', 'streamlineconnect' ),
						'url'   => slc_url( '/about/how-we-deliver/' ),
					),
				),
			),
		),
	);
}

/**
 * Menu panels keyed by the navigation item that opens them.
 *
 * @return array<string, array<string, mixed>>
 */
function slc_nav_menus() {
	return array(
		'capabilities' => slc_capability_menu(),
		'products'     => slc_products_menu(),
		'about'        => slc_about_menu(),
	);
}

/**
 * The About menu column is back. Point its saved link at the page, not the old section name.
 */
function slc_point_about_menu_deliver() {
	if ( '1' === get_option( 'slc_about_menu_deliver' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) ) {
		return;
	}

	$settings = function_exists( 'slc_settings_post_id' ) ? slc_settings_post_id() : 0;
	if ( ! $settings ) {
		return;
	}

	slc_replace_saved_copy( $settings, 'menu_about_3_title', 'How we deliver', 'How We Deliver' );
	slc_replace_saved_copy( $settings, 'menu_about_3_link_1', 'The delivery model', 'See how we deliver' );
	update_option( 'slc_about_menu_deliver', '1', false );
}
add_action( 'acf/init', 'slc_point_about_menu_deliver', 47 );

/**
 * Point Team capabilities at the Directors section.
 *
 * Replaces a saved link only while it still uses the missing heading. Runs once.
 */
function slc_point_about_menu_team() {
	if ( '1' === get_option( 'slc_about_menu_team' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$settings = function_exists( 'slc_settings_post_id' ) ? slc_settings_post_id() : 0;
	if ( ! $settings ) {
		return;
	}

	$menu = (string) get_post_meta( $settings, 'menu_about_2_link_1_url', true );
	if ( false !== strpos( $menu, '#leadership_team_heading' ) ) {
		update_field( 'menu_about_2_link_1_url', str_replace( '#leadership_team_heading', '#directors', $menu ), $settings );
	}

	update_option( 'slc_about_menu_team', '1', false );
}
add_action( 'acf/init', 'slc_point_about_menu_team', 48 );

/**
 * One mega menu panel. A static panel stays in the page flow on the Products index.
 *
 * @param array<string, mixed> $menu Menu definition.
 */
function slc_render_mega_menu( $menu ) {
	$prefix = $menu['prefix'];
	$class  = 'mega' . ( empty( $menu['static'] ) ? '' : ' mega--static' );
	?>
	<div class="<?php echo esc_attr( $class ); ?>"<?php echo empty( $menu['static'] ) ? ' id="' . esc_attr( $menu['id'] ) . '" hidden' : ''; ?>>
		<div class="mega-intro">
			<p<?php echo slc_attr_html( $prefix . '_title', 'mega-title' ); ?>><?php echo slc_inline( $prefix . '_title', $menu['title'] ); ?></p>
			<div<?php echo slc_attr_html( $prefix . '_intro' ); ?>><?php echo slc_rich( $prefix . '_intro', $menu['intro'] ); ?></div>
			<?php if ( slc_link_is_live( $menu['all_url'] ) ) : ?>
				<a<?php echo slc_attr_html( $prefix . '_all_label', 'mega-all' ); ?> href="<?php echo esc_url( $menu['all_url'] ); ?>"><?php echo esc_html( slc_plain( $prefix . '_all_label', $menu['all_label'] ) ); ?><?php slc_icon( 'arrow-link.svg' ); ?></a>
			<?php endif; ?>
			<?php if ( ! empty( $menu['sections'] ) ) : ?>
				<ul class="mega-list">
					<?php foreach ( $menu['sections'] as $section_index => $section ) : ?>
						<?php
						$section_field = $prefix . '_section_' . ( $section_index + 1 );
						$section_url   = slc_href( $section_field . '_url', $section['url'] );
						if ( ! slc_link_is_live( $section_url ) ) {
							continue;
						}
						?>
						<li><a<?php echo slc_attr_html( $section_field ); ?> href="<?php echo esc_url( $section_url ); ?>"><span aria-hidden="true">›</span><?php echo esc_html( slc_plain( $section_field, $section['label'] ) ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
		<?php foreach ( $menu['columns'] as $column_index => $column ) : ?>
			<?php
			$column_key = isset( $column['key'] ) ? $column['key'] : (string) ( $column_index + 1 );
			$column_url = slc_href( $prefix . '_' . $column_key . '_url', $column['url'] );
			if ( ! slc_link_is_live( $column_url ) ) {
				continue;
			}
			$column_links = array();
			foreach ( $column['links'] as $link_index => $link ) {
				$link_field = $prefix . '_' . $column_key . '_link_' . ( $link_index + 1 );
				$link_url   = slc_href( $link_field . '_url', $link['url'] );
				if ( ! slc_link_is_live( $link_url ) ) {
					continue;
				}
				$column_links[] = array(
					'field' => $link_field,
					'url'   => $link_url,
					'label' => $link['label'],
				);
			}
			?>
			<div class="mega-col">
				<a<?php echo slc_attr_html( $prefix . '_' . $column_key . '_title', 'mega-heading' ); ?> href="<?php echo esc_url( $column_url ); ?>"><?php echo esc_html( slc_plain( $prefix . '_' . $column_key . '_title', $column['title'] ) ); ?></a>
				<div<?php echo slc_attr_html( $prefix . '_' . $column_key . '_summary' ); ?>><?php echo slc_rich( $prefix . '_' . $column_key . '_summary', $column['summary'] ); ?></div>
				<?php if ( $column_links ) : ?>
					<ul class="mega-list">
						<?php foreach ( $column_links as $link ) : ?>
							<li><a<?php echo slc_attr_html( $link['field'] ); ?> href="<?php echo esc_url( $link['url'] ); ?>"><span aria-hidden="true">›</span><?php echo esc_html( slc_plain( $link['field'], $link['label'] ) ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		<?php endforeach; ?>
		<?php if ( ! empty( $menu['feature'] ) && slc_link_is_live( slc_href( $menu['prefix'] . '_feature_url', $menu['feature']['url'] ) ) ) : ?>
			<?php
			$feature        = $menu['feature'];
			$feature_prefix = $prefix . '_feature';
			?>
			<a class="mega-feature" href="<?php echo esc_url( slc_href( $feature_prefix . '_url', $feature['url'] ) ); ?>">
				<span class="mega-feature-media">
					<?php
					echo slc_picture(
						array(
							'field'  => $feature_prefix . '_image',
							'file'   => $feature['file'],
							'width'  => 468,
							'height' => 200,
							'alt'    => slc_plain( $feature_prefix . '_alt', $feature['alt'] ),
							'class'  => 'mega-feature-photo',
						)
					);
					?>
				</span>
				<span<?php echo slc_attr_html( $feature_prefix . '_title', 'mega-heading' ); ?>><?php echo esc_html( slc_plain( $feature_prefix . '_title', $feature['title'] ) ); ?></span>
				<div<?php echo slc_attr_html( $feature_prefix . '_text', 'mega-feature-text' ); ?>><?php echo slc_rich( $feature_prefix . '_text', $feature['text'] ); ?></div>
			</a>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * Hero jump links.
 */
function slc_jumps() {
	$rows = array(
		array(
			'label' => __( 'What we deliver', 'streamlineconnect' ),
			'field' => 'jump_2_label',
			'url'   => '#what_we_deliver',
		),
		array(
			'label' => __( 'Where we deliver', 'streamlineconnect' ),
			'field' => 'jump_1_label',
			'url'   => '#where_we_deliver',
		),
		array(
			'label' => __( 'Why Streamline', 'streamlineconnect' ),
			'field' => 'jump_3_label',
			'url'   => '#why_streamline',
		),
		array(
			'label' => __( 'How we deliver', 'streamlineconnect' ),
			'field' => 'jump_4_label',
			'url'   => '#how_we_deliver',
		),
		array(
			'label' => __( 'Related projects', 'streamlineconnect' ),
			'field' => 'jump_5_label',
			'url'   => '#related_projects',
		),
	);

	foreach ( $rows as &$row ) {
		$row['label'] = slc_plain( $row['field'], $row['label'] );
	}
	unset( $row );

	return $rows;
}

/**
 * Industry rows. Destinations are the anchors named on the Home frame.
 */
function slc_sectors() {
	$rows = array(
		array(
			'id'    => 'mining',
			'title' => __( 'Mining and resources', 'streamlineconnect' ),
			'text'  => __( 'Communications and supporting infrastructure for remote projects and operating mine sites.', 'streamlineconnect' ),
			'url'   => slc_url( '/projects/industries/#mining' ),
		),
		array(
			'id'    => 'telco',
			'title' => __( 'Telecommunications', 'streamlineconnect' ),
			'text'  => __( 'Fibre and wireless construction for carriers and private network operators.', 'streamlineconnect' ),
			'url'   => slc_url( '/projects/industries/#telco' ),
		),
		array(
			'id'    => 'energy',
			'title' => __( 'Energy and utilities', 'streamlineconnect' ),
			'text'  => __( 'Communications and power infrastructure supporting utility assets and energy developments.', 'streamlineconnect' ),
			'url'   => slc_url( '/projects/industries/#energy' ),
		),
		array(
			'id'    => 'rail',
			'title' => __( 'Rail and transport', 'streamlineconnect' ),
			'text'  => __( 'Network construction and upgrades around live rail operations.', 'streamlineconnect' ),
			'url'   => slc_url( '/projects/industries/#rail' ),
		),
		array(
			'id'    => 'government',
			'title' => __( 'Government', 'streamlineconnect' ),
			'text'  => __( 'Communications, power and modular facilities for government projects and operations.', 'streamlineconnect' ),
			'url'   => slc_url( '/projects/industries/#government' ),
		),
	);

	foreach ( $rows as $index => &$row ) {
		$n                 = $index + 1;
		$row['title_field'] = "sector_{$n}_title";
		$row['text_field']  = "sector_{$n}_text";
		$row['title']       = slc_plain( $row['title_field'], $row['title'] );
		$row['text']        = slc_plain( $row['text_field'], $row['text'] );
		$row['url']         = slc_href( "sector_{$n}_url", $row['url'] );
	}
	unset( $row );

	return $rows;
}

/**
 * Capability overlay cards, in the Home frame order.
 *
 * @return array<int, array<string, string>>
 */
function slc_capability_defaults() {
	return array(
		array(
			'title' => __( 'Communications infrastructure', 'streamlineconnect' ),
			'text'  => __( 'Fibre, wireless and critical communications networks for telecommunications carriers, government, mining and industrial operations.', 'streamlineconnect' ),
			'link'  => __( 'Explore communications infrastructure', 'streamlineconnect' ),
			'url'   => slc_url( '/capabilities/communications-infrastructure/' ),
			'image' => 'images/capabilities/communications.jpg',
			'alt'   => __( 'Crane raising a communications mast on a remote site.', 'streamlineconnect' ),
		),
		array(
			'title' => __( 'Power & energy', 'streamlineconnect' ),
			'text'  => __( 'Electrical infrastructure, solar, battery and hybrid power, and monitoring and control for operating sites and remote locations.', 'streamlineconnect' ),
			'link'  => __( 'Explore power and energy', 'streamlineconnect' ),
			'url'   => slc_url( '/capabilities/power-and-energy/' ),
			'image' => 'images/capabilities/power.png',
			'alt'   => __( 'Solar array in front of an equipment container and a communications tower.', 'streamlineconnect' ),
		),
		array(
			'title' => __( 'Modular infrastructure', 'streamlineconnect' ),
			'text'  => __( 'Data Rooms and site Facilities, designed and manufactured in Western Australia.', 'streamlineconnect' ),
			'link'  => __( 'Explore modular infrastructure', 'streamlineconnect' ),
			'url'   => slc_url( '/capabilities/modular-infrastructure/' ),
			'image' => 'images/capabilities/modular.jpg',
			'alt'   => __( 'White Zero Emission Rooms on a prepared pad at dusk.', 'streamlineconnect' ),
		),
	);
}

/**
 * Break an overlay title before its last word, matching the card in the Home frame.
 *
 * @param string $title Card title.
 * @return string
 */
function slc_overlay_heading( $title ) {
	$words = preg_split( '/\s+/', trim( wp_strip_all_tags( $title ) ) );
	if ( ! is_array( $words ) || count( $words ) < 2 ) {
		return esc_html( $title );
	}

	$last = (string) array_pop( $words );

	return esc_html( implode( ' ', $words ) ) . '<br>' . esc_html( $last );
}

/**
 * Capability cards.
 */
function slc_capabilities() {
	$rows = slc_capability_defaults();

	foreach ( $rows as $index => &$row ) {
		$n                  = $index + 1;
		$row['title_field'] = "capability_{$n}_title";
		$row['text_field']  = "capability_{$n}_text";
		$row['link_field']  = "capability_{$n}_link";
		$row['alt_field']   = "capability_{$n}_alt";
		$row['image_field'] = "capability_{$n}_image";
		$row['title']       = slc_plain( $row['title_field'], $row['title'] );
		$row['text']        = slc_plain( $row['text_field'], $row['text'] );
		$row['link']        = slc_plain( $row['link_field'], $row['link'] );
		$row['alt']         = slc_plain( $row['alt_field'], $row['alt'] );
		$row['url']         = slc_href( "capability_{$n}_url", $row['url'] );
	}
	unset( $row );

	return $rows;
}

/**
 * Overlay capability cards. The home page draws this list twice.
 *
 * @param bool $identify Keep saved ids on the first list. The repeat omits them.
 */
function slc_the_capability_overlays( $identify = true ) {
	echo '<ul class="deliver-cards">';
	foreach ( slc_capabilities() as $card_index => $card ) {
		$title_attrs = slc_content_attrs( $card['title_field'] );
		$text_attrs  = slc_content_attrs( $card['text_field'] );
		$link_attrs  = slc_content_attrs( $card['link_field'] );
		$title_class = trim( $title_attrs['class'] );
		$text_class  = trim( 'deliver-card-text ' . $text_attrs['class'] );
		$link_class  = trim( 'text-link text-link--light ' . $link_attrs['class'] );
		?>
		<li data-reveal style="--i:<?php echo esc_attr( (string) ( $card_index + 1 ) ); ?>">
			<a class="deliver-card" href="<?php echo esc_url( $card['url'] ); ?>">
				<?php
				echo slc_picture(
					array(
						'field'      => $card['image_field'],
						'file'       => $card['image'],
						'width'      => 880,
						'height'     => 1164,
						'alt'        => $card['alt'],
						'class'      => 'deliver-card-photo',
						'attr_field' => $identify ? $card['image_field'] : '',
					)
				);
				?>
				<h3<?php echo '' !== $title_class ? ' class="' . esc_attr( $title_class ) . '"' : ''; ?><?php echo $identify && '' !== $title_attrs['id'] ? ' id="' . esc_attr( $title_attrs['id'] ) . '"' : ''; ?>><?php echo slc_overlay_heading( $card['title'] ); ?></h3>
				<div class="<?php echo esc_attr( $text_class ); ?>"<?php echo $identify && '' !== $text_attrs['id'] ? ' id="' . esc_attr( $text_attrs['id'] ) . '"' : ''; ?>><?php echo slc_rich( $card['text_field'], $card['text'] ); ?></div>
				<span class="<?php echo esc_attr( $link_class ); ?>"<?php echo $identify && '' !== $link_attrs['id'] ? ' id="' . esc_attr( $link_attrs['id'] ) . '"' : ''; ?>><?php echo esc_html( $card['link'] ); ?><?php slc_icon( 'arrow-light.svg' ); ?></span>
			</a>
		</li>
		<?php
	}
	echo '</ul>';
}

/**
 * Why Streamline tiles.
 */
function slc_reasons() {
	return slc_bind_list(
		array(
		array(
			'index' => '01',
			'icon'  => 'why-in-house.svg',
			'title' => __( 'In-House Capability', 'streamlineconnect' ),
			'text'  => __( 'Our own people deliver most of our work, from design and manufacturing to construction and commissioning. That means we control quality and timing at every stage.', 'streamlineconnect' ),
		),
		array(
			'index' => '02',
			'icon'  => 'why-together.svg',
			'title' => __( 'Communications and Power Together', 'streamlineconnect' ),
			'text'  => __( 'Communications, power and modular infrastructure come from one business, so the connections between them are designed and resolved once, not negotiated between separate contractors on site.', 'streamlineconnect' ),
		),
		array(
			'index' => '03',
			'icon'  => 'why-operations.svg',
			'title' => __( 'Working Around Your Operations', 'streamlineconnect' ),
			'text'  => __( 'Mining companies, rail operators and telecommunications carriers trust us on their operating sites and live networks, often in remote locations where access is limited and every shutdown or cutover must be carefully planned and executed.', 'streamlineconnect' ),
		),
		array(
			'index' => '04',
			'icon'  => 'why-built.svg',
			'title' => __( 'Built Here', 'streamlineconnect' ),
			'text'  => __( 'We manufacture our modular rooms at Embleton in Western Australia for use on remote infrastructure projects and operating sites across the country and overseas.', 'streamlineconnect' ),
		),
		array(
			'index' => '05',
			'icon'  => 'why-certified.svg',
			'title' => __( 'Certified Safety & Quality', 'streamlineconnect' ),
			'text'  => __( 'Our ISO 9001, ISO 45001 and ISO 14001 certified systems guide how we plan, build and test, so work on high-risk sites is delivered safely and right the first time.', 'streamlineconnect' ),
		),
		array(
			'index' => '06',
			'icon'  => 'why-experience.svg',
			'title' => __( 'Experience Built In', 'streamlineconnect' ),
			'text'  => __( 'We’ve spent decades installing, upgrading and maintaining critical infrastructure. That experience shapes every design, so what we build is easier to install, operate and maintain for the long term.', 'streamlineconnect' ),
		),
		),
		'reason',
		array( 'index', 'title', 'text' )
	);
}

/**
 * Stat strip. Figures follow the Home – Desktop frame (WIP).
 * HOME-FIGMA-UPDATE: prefix and new approved figures; the label sits under the number.
 */
function slc_stats() {
	return slc_bind_list(
		array(
		array(
			'prefix' => __( 'Since', 'streamlineconnect' ),
			'figure' => '1996',
			'suffix' => '',
			'label'  => __( 'Telecommunications heritage through Streamline Underground Services', 'streamlineconnect' ),
		),
		array(
			'prefix' => '',
			'figure' => '900',
			'suffix' => __( 'km', 'streamlineconnect' ),
			'label'  => __( "Fibre installed by Streamline's own crews for Telstra InfraCo's Project Aura", 'streamlineconnect' ),
		),
		array(
			'prefix' => '',
			'figure' => '10',
			'suffix' => '',
			'label'  => __( "Communication Equipment Rooms in production during Streamline's 2026 factory relocation", 'streamlineconnect' ),
		),
		array(
			'prefix' => '',
			'figure' => '3',
			'suffix' => '',
			'label'  => __( 'Core capability areas: Communications Infrastructure, Power & Energy, and Modular Infrastructure.', 'streamlineconnect' ),
		),
		array(
			'prefix' => '',
			'figure' => '< 20',
			'suffix' => __( 'min', 'streamlineconnect' ),
			'label'  => __( 'Zero Emission Room deployment on a Pilbara mining project', 'streamlineconnect' ),
		),
		),
		'stat',
		array( 'prefix', 'label', 'figure', 'suffix' )
	);
}

/**
 * Delivery stages. Cards are content, not links.
 * HOME-FIGMA-UPDATE: stage body copy shortened to the current Home – Desktop texts.
 */
function slc_stages() {
	return slc_bind_list(
		array(
		array(
			'index'    => '01',
			'title'    => __( 'Design', 'streamlineconnect' ),
			'parallel' => false,
			'text'     => __( 'We engineer each solution around your site conditions, operating requirements and long-term maintenance.', 'streamlineconnect' ),
		),
		array(
			'index'    => '02',
			'title'    => __( 'Site construction', 'streamlineconnect' ),
			'parallel' => false,
			'text'     => __( 'Our crews deliver the bulk earthworks, civil works and site construction that prepare your site.', 'streamlineconnect' ),
		),
		array(
			'index'    => '03',
			'title'    => __( 'Manufacture and test', 'streamlineconnect' ),
			'parallel' => false,
			'text'     => __( 'We fabricate, fit out and test modular rooms and facilities at our Embleton facility before they leave.', 'streamlineconnect' ),
		),
		array(
			'index'    => '04',
			'title'    => __( 'Install', 'streamlineconnect' ),
			'parallel' => false,
			'text'     => __( 'We transport and install networks, equipment and modular facilities, working around your operations.', 'streamlineconnect' ),
		),
		array(
			'index'    => '05',
			'title'    => __( 'Integrate and commission', 'streamlineconnect' ),
			'parallel' => false,
			'text'     => __( 'We connect everything into your communications, power and operational systems, then commission it.', 'streamlineconnect' ),
		),
		array(
			'index'    => '06',
			'title'    => __( 'Support', 'streamlineconnect' ),
			'parallel' => false,
			'text'     => __( 'We maintain, upgrade and support your infrastructure long after handover.', 'streamlineconnect' ),
		),
		),
		'stage',
		array( 'index', 'title', 'text' )
	);
}

/**
 * Client marks, in the order drawn on Home.
 */
function slc_clients() {
	$rows = array(
		array(
			'name'   => 'BHP',
			'file'   => 'images/clients/bhp.svg',
			'width'  => 93,
			'height' => 35,
		),
		array(
			'name'   => 'Fortescue',
			'file'   => 'images/clients/fortescue.svg',
			'width'  => 128,
			'height' => 39,
		),
		array(
			'name'   => 'Rio Tinto',
			'file'   => 'images/clients/rio-tinto.svg',
			'width'  => 148,
			'height' => 30,
		),
		array(
			'name'   => 'Roy Hill',
			'file'   => 'images/clients/roy-hill.png',
			'width'  => 64,
			'height' => 68,
			'class'  => 'logo-roy-hill',
		),
		array(
			'name'   => 'Ok Tedi Mining',
			'file'   => 'images/clients/ok-tedi.png',
			'width'  => 501,
			'height' => 163,
		),
		array(
			'name'   => 'Telstra',
			'file'   => 'images/clients/telstra.svg',
			'width'  => 45,
			'height' => 52,
		),
		array(
			'name'   => 'Optus',
			'file'   => 'images/clients/optus.png',
			'width'  => 142,
			'height' => 28,
		),
		array(
			'name'   => 'Vodafone',
			'file'   => 'images/clients/vodafone.svg',
			'width'  => 42,
			'height' => 42,
		),
		array(
			'name'   => 'Vocus',
			'file'   => 'images/clients/vocus.svg',
			'width'  => 128,
			'height' => 29,
		),
		array(
			'name'   => 'nbn',
			'file'   => 'images/clients/nbn.svg',
			'width'  => 122,
			'height' => 49,
		),
		array(
			'name'   => 'Ventia',
			'file'   => 'images/clients/ventia.svg',
			'width'  => 130,
			'height' => 38,
		),
		array(
			'name'   => 'UGL',
			'file'   => 'images/clients/ugl.svg',
			'width'  => 118,
			'height' => 29,
		),
		array(
			'name'   => 'Service Stream',
			'file'   => 'images/clients/service-stream.svg',
			'width'  => 148,
			'height' => 39,
		),
		array(
			'name'   => 'Fulton Hogan',
			'file'   => 'images/clients/fulton-hogan.svg',
			'width'  => 176,
			'height' => 26,
		),
		array(
			'name'   => 'Nokia',
			'file'   => 'images/clients/nokia.svg',
			'width'  => 145,
			'height' => 25,
		),
		array(
			'name'   => 'Government of Western Australia',
			'file'   => 'images/clients/wa-government.svg',
			'width'  => 135,
			'height' => 42,
		),
		array(
			'name'   => 'Western Power',
			'file'   => 'images/clients/western-power.svg',
			'width'  => 124,
			'height' => 40,
		),
		array(
			'name'   => 'ElectraNet',
			'file'   => 'images/clients/electranet.png',
			'width'  => 176,
			'height' => 35,
		),
		array(
			'name'   => 'Water Corporation',
			'file'   => 'images/clients/water-corporation.svg',
			'width'  => 112,
			'height' => 38,
		),
		array(
			'name'   => 'Public Transport Authority',
			'file'   => 'images/clients/pta.svg',
			'width'  => 108,
			'height' => 42,
		),
	);

	foreach ( $rows as $index => &$row ) {
		$n               = $index + 1;
		$row['field']   = "client_{$n}_image";
		$row['name']    = slc_plain( "client_{$n}_name", $row['name'] );
	}
	unset( $row );

	return $rows;
}

/**
 * Built here product links.
 */
function slc_products() {
	$rows = array(
		array(
			'title' => __( 'Communication Equipment Rooms', 'streamlineconnect' ),
			'text'  => __( 'Secure, integrated rooms for critical communications and network equipment.', 'streamlineconnect' ),
			'url'   => slc_url( '/products/data-rooms/#communication_equipment_rooms' ),
		),
		array(
			'title' => __( 'Modular Data Centres', 'streamlineconnect' ),
			'text'  => __( 'Scalable, integrated facilities for critical IT and data equipment.', 'streamlineconnect' ),
			'url'   => slc_url( '/products/data-rooms/#modular_data_centres' ),
		),
		array(
			'title' => __( 'Project and operational facilities', 'streamlineconnect' ),
			'text'  => __( 'Off-grid and grid-connected facilities for people and operations.', 'streamlineconnect' ),
			'url'   => slc_url( '/products/facilities/#explore_our_facilities' ),
		),
	);

	foreach ( $rows as $index => &$row ) {
		$n                  = $index + 1;
		$row['title_field'] = "product_{$n}_title";
		$row['text_field']  = "product_{$n}_text";
		$row['title']       = slc_plain( $row['title_field'], $row['title'] );
		$row['text']        = slc_plain( $row['text_field'], $row['text'] );
		$row['url']         = slc_href( "product_{$n}_url", $row['url'] );
	}
	unset( $row );

	return $rows;
}

/**
 * Footer columns. HOME-FIGMA-UPDATE: Company list follows the WIP footer; Projects is in the header.
 */
function slc_footer_columns() {
	$source = array(
		array(
			'heading' => __( 'Capabilities', 'streamlineconnect' ),
			'links'   => array(
				array(
					'label' => __( 'Communications', 'streamlineconnect' ),
					'url'   => slc_url( '/capabilities/communications-infrastructure/' ),
				),
				array(
					'label' => __( 'Modular', 'streamlineconnect' ),
					'url'   => slc_url( '/capabilities/modular-infrastructure/' ),
				),
				array(
					'label' => __( 'Power & Energy', 'streamlineconnect' ),
					'url'   => slc_url( '/capabilities/power-and-energy/' ),
				),
			),
		),
		array(
			'heading' => __( 'Products', 'streamlineconnect' ),
			'links'   => array(
				array(
					'label' => __( 'Data Rooms', 'streamlineconnect' ),
					'url'   => slc_url( '/products/data-rooms/' ),
				),
				array(
					'label' => __( 'Facilities', 'streamlineconnect' ),
					'url'   => slc_url( '/products/facilities/' ),
				),
			),
		),
		array(
			'heading' => __( 'Company', 'streamlineconnect' ),
			'links'   => array(
				array(
					'label' => __( 'About', 'streamlineconnect' ),
					'url'   => slc_url( '/about/' ),
				),
				array(
					'label' => __( 'How we deliver', 'streamlineconnect' ),
					'url'   => slc_url( '/about/how-we-deliver/' ),
				),
				array(
					'label' => __( 'Industries', 'streamlineconnect' ),
					'url'   => slc_url( '/projects/industries/' ),
				),
			),
		),
	);

	$columns = array();
	foreach ( $source as $column ) {
		$links = array();
		foreach ( $column['links'] as $link ) {
			if ( slc_link_is_live( $link['url'] ) ) {
				$links[] = $link;
			}
		}
		if ( $links ) {
			$column['links'] = $links;
			$columns[]       = $column;
		}
	}

	return $columns;
}

/**
 * Home hero photographs, in the WIP carousel order.
 *
 * @return array<int, array<string, int|string>>
 */
function slc_home_hero_slides() {
	return array(
		array(
			'field'  => 'hero_image',
			'file'   => 'images/home/hero-01.jpg',
			'width'  => 2400,
			'height' => 1600,
			'alt'    => slc_plain( 'hero_image_alt', __( 'Two technicians on a lift working at the top of a communications tower.', 'streamlineconnect' ) ),
		),
		array(
			'field'  => 'hero_image_2',
			'file'   => 'images/home/hero-02.jpg',
			'width'  => 2000,
			'height' => 1500,
			'alt'    => slc_plain( 'hero_image_2_alt', __( 'Zero Emission Rooms outside the Streamline shed, with an Ora Banda Mining module beside them.', 'streamlineconnect' ) ),
		),
		array(
			'field'  => 'hero_image_3',
			'file'   => 'images/home/hero-03.jpg',
			'width'  => 2400,
			'height' => 1800,
			'alt'    => slc_plain( 'hero_image_3_alt', __( 'A Streamline MAN truck carrying a modular room on a red-dirt site.', 'streamlineconnect' ) ),
		),
		array(
			'field'  => 'hero_image_4',
			'file'   => 'images/home/hero-04.jpg',
			'width'  => 1814,
			'height' => 858,
			'alt'    => slc_plain( 'hero_image_4_alt', __( 'A Streamline ute parked beside a cabinet being installed on a suburban street.', 'streamlineconnect' ) ),
		),
		array(
			'field'  => 'hero_image_5',
			'file'   => 'images/home/hero-05.jpg',
			'width'  => 2400,
			'height' => 1800,
			'alt'    => slc_plain( 'hero_image_5_alt', __( 'Cable trays, air conditioning and switchboards inside an equipment room.', 'streamlineconnect' ) ),
		),
	);
}

add_action( 'acf/init', 'slc_seed_home_images', 40 );
add_action( 'acf/init', 'slc_migrate_home_overlays', 41 );
add_action( 'acf/init', 'slc_apply_home_wip_frame', 42 );
add_action( 'acf/init', 'slc_apply_home_hero_carousel', 48 );
add_action( 'acf/init', 'slc_apply_home_projects_heading', 49 );

/**
 * Point the saved Home hero at the first carousel photograph.
 *
 * Runs once. A custom photograph or description is left as saved.
 */
function slc_apply_home_hero_carousel() {
	if ( '1' === get_option( 'slc_home_hero_carousel' ) || ! function_exists( 'slc_import_theme_asset' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) ) {
		return;
	}

	$home = function_exists( 'slc_home_page_id' ) ? slc_home_page_id() : 0;
	if ( ! $home || ! is_readable( get_theme_file_path( 'assets/images/home/hero-01.jpg' ) ) ) {
		return;
	}

	$current  = (int) get_post_meta( $home, 'hero_image', true );
	$asset    = $current ? (string) get_post_meta( $current, '_slc_theme_asset', true ) : '';
	$previous = array( 'images/home/hero.jpg', 'images/home/hero-frame.jpg' );
	if ( ! $current || in_array( $asset, $previous, true ) ) {
		$replacement = (int) slc_import_theme_asset( 'images/home/hero-01.jpg', 'Home hero, technicians on a communications tower' );
		if ( ! $replacement || ! update_field( 'hero_image', $replacement, $home ) ) {
			return;
		}
	}
	slc_replace_saved_copy(
		$home,
		'hero_image_alt',
		array(
			'',
			'Tracked trencher laying cable beside a reel and site containers.',
			'A tracked trencher laying cable on a red-dirt site, with a Triton container beside the trench.',
		),
		'Two technicians on a lift working at the top of a communications tower.'
	);
	update_option( 'slc_home_hero_carousel', '1', false );
}

/**
 * Match the Home projects heading to its hero link.
 *
 * Drops a trailing full stop only while the heading still says
 * Related projects. Runs once.
 */
function slc_apply_home_projects_heading() {
	if ( '1' === get_option( 'slc_home_projects_heading' ) || ! function_exists( 'slc_replace_saved_copy' ) || ! function_exists( 'slc_home_page_id' ) ) {
		return;
	}

	$home = slc_home_page_id();
	if ( ! $home ) {
		return;
	}

	slc_replace_saved_copy( $home, 'projects_heading', 'Related projects.', 'Related projects' );
	update_option( 'slc_home_projects_heading', '1', false );
}

/**
 * Assign the Home frame photographs to the homepage image fields.
 */
function slc_seed_home_images() {
	if ( '1' === get_option( 'slc_home_images_seeded' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$front = (int) get_option( 'page_on_front' );
	if ( ! $front ) {
		return;
	}

	$assets = array(
		'hero_image'         => array( 'images/home/hero-frame.jpg', 'Home hero, tracked trencher laying cable' ),
		'capability_1_image' => array( 'images/capabilities/communications.png', 'Home, communications tower' ),
		'capability_2_image' => array( 'images/capabilities/modular.png', 'Home, modular equipment room' ),
		'capability_3_image' => array( 'images/capabilities/power.png', 'Home, solar array and tower' ),
		'project_1_image'    => array( 'images/home/project-regional.jpg', 'Home, regional communications tower' ),
		'project_2_image'    => array( 'images/home/project-edge.jpg', 'Home, fabrication sparks' ),
		'built_image'        => array( 'images/home/built-here.png', 'Home, fabrication bay welder' ),
	);

	$ready = true;
	foreach ( $assets as $field => $asset ) {
		$id = slc_import_theme_asset( $asset[0], $asset[1] );
		if ( ! $id || ! update_field( $field, $id, $front ) ) {
			$ready = false;
		}
	}

	if ( $ready ) {
		update_option( 'slc_home_images_seeded', '1', false );
	}
}

/**
 * Move the saved Home cards into the updated frame order and copy.
 *
 * Runs once. Custom text that no longer matches the previous defaults is left as saved.
 */
function slc_migrate_home_overlays() {
	if ( '1' === get_option( 'slc_home_overlay_r05' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$front = (int) get_option( 'page_on_front' );
	if ( ! $front ) {
		return;
	}

	$title_2 = (string) get_post_meta( $front, 'capability_2_title', true );
	$title_3 = (string) get_post_meta( $front, 'capability_3_title', true );
	if ( 'Power and energy' === $title_2 && 'Modular infrastructure' === $title_3 ) {
		$meta = get_post_meta( $front );
		foreach ( array_keys( $meta ) as $key ) {
			if ( 0 !== strpos( $key, 'capability_2_' ) ) {
				continue;
			}
			$other = 'capability_3_' . substr( $key, strlen( 'capability_2_' ) );
			$left  = get_post_meta( $front, $key, true );
			$right = get_post_meta( $front, $other, true );
			update_post_meta( $front, $key, $right );
			update_post_meta( $front, $other, $left );
		}
	}

	$replacements = array(
		'capabilities_heading' => array(
			'What we deliver.',
			'What we deliver',
		),
		'capability_1_text'    => array(
			'Fibre, wireless and critical communications, including the civil construction and technical installation that support them.',
			'Our teams deliver fibre networks, wireless infrastructure and critical communications for mine sites, rail corridors and public safety. Take a fibre route from ground preparation through installation, testing and commissioning with Streamline.',
		),
		'capability_2_text'    => array(
			'Data Rooms for communications and IT equipment, and Facilities for project crews, designed and manufactured by Streamline.',
			'Specify a Data Room around the communications or IT equipment you need to house and the services available on site. We manufacture Communication Equipment Rooms and Modular Data Centres.',
		),
		'capability_3_text'    => array(
			'Electrical installations and upgrades, with renewable, hybrid and stand-alone power systems for networks and facilities.',
			'Upgrade your electrical supply or power a remote site. Our electricians install low-voltage systems and solar, battery or hybrid supplies. Monitoring and control give your operators system status and performance information to plan inspections and servicing.',
		),
		'capability_1_link'    => array(
			'Explore communications infrastructure.',
			'Explore communications infrastructure',
		),
		'capability_2_link'    => array(
			'Explore modular infrastructure.',
			'Explore modular infrastructure',
		),
		'capability_3_link'    => array(
			'Explore power and energy.',
			'Explore power and energy',
		),
		'capability_1_alt'     => array(
			'Lattice communications tower with antennas against a cloudy sky.',
			'Communications tower seen through tree branches against a blue sky.',
		),
		'capability_2_alt'     => array(
			'Welder working inside a fabricated modular room.',
			'Green modular equipment room on a prepared pad, with a crane beside it.',
		),
		'capability_3_alt'     => array(
			'Solar array beside a communications tower and equipment container.',
			'Solar array in front of an equipment container and a communications tower.',
		),
	);

	foreach ( $replacements as $key => $pair ) {
		$current = trim( wp_strip_all_tags( (string) get_post_meta( $front, $key, true ) ) );
		if ( '' === $current || $current === $pair[0] ) {
			update_post_meta( $front, $key, $pair[1] );
		}
	}

	$photos = array(
		'capability_1_image' => array( 'images/capabilities/communications.png', 'Home, communications tower' ),
		'capability_2_image' => array( 'images/capabilities/modular.png', 'Home, modular equipment room' ),
		'capability_3_image' => array( 'images/capabilities/power.png', 'Home, solar array and tower' ),
	);
	$ready  = true;
	foreach ( $photos as $field => $asset ) {
		$id = slc_import_theme_asset( $asset[0], $asset[1] );
		if ( ! $id || ! update_field( $field, $id, $front ) ) {
			$ready = false;
		}
	}

	if ( $ready ) {
		update_option( 'slc_home_overlay_r05', '1', false );
	}
}

/**
 * Bring the saved Home page in line with the current WIP Home frame.
 *
 * Card two and card three trade places, the Power title gains its ampersand,
 * the Communications and Modular photographs are replaced, and the client
 * names follow the new logo row. Runs once.
 */
function slc_apply_home_wip_frame() {
	if ( '1' === get_option( 'slc_home_wip_frame' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$home = function_exists( 'slc_home_page_id' ) ? slc_home_page_id() : 0;
	if ( ! $home ) {
		return;
	}

	$title_2 = trim( wp_strip_all_tags( (string) get_post_meta( $home, 'capability_2_title', true ) ) );
	$title_3 = trim( wp_strip_all_tags( (string) get_post_meta( $home, 'capability_3_title', true ) ) );
	if ( 'Modular infrastructure' === $title_2 && 'Power and energy' === $title_3 ) {
		$meta = get_post_meta( $home );
		foreach ( array_keys( $meta ) as $key ) {
			if ( 0 !== strpos( (string) $key, 'capability_2_' ) ) {
				continue;
			}
			$other = 'capability_3_' . substr( (string) $key, strlen( 'capability_2_' ) );
			$left  = get_post_meta( $home, $key, true );
			$right = get_post_meta( $home, $other, true );
			update_post_meta( $home, $key, $right );
			update_post_meta( $home, $other, $left );
		}
		update_post_meta( $home, 'capability_2_title', 'Power & energy' );
	}

	$alts = array(
		'capability_1_alt' => array(
			'Communications tower seen through tree branches against a blue sky.',
			'Crane raising a communications mast on a remote site.',
		),
		'capability_3_alt' => array(
			'Green modular equipment room on a prepared pad, with a crane beside it.',
			'White Zero Emission Rooms on a prepared pad at dusk.',
		),
	);
	foreach ( $alts as $key => $pair ) {
		$current = trim( wp_strip_all_tags( (string) get_post_meta( $home, $key, true ) ) );
		if ( '' === $current || $current === $pair[0] ) {
			update_post_meta( $home, $key, $pair[1] );
		}
	}

	$ready  = true;
	$photos = array();
	if ( 'Communications infrastructure' === trim( wp_strip_all_tags( (string) get_post_meta( $home, 'capability_1_title', true ) ) ) ) {
		$photos['capability_1_image'] = array( 'images/capabilities/communications.jpg', 'Home, communications mast install' );
	}
	if ( 'Modular infrastructure' === trim( wp_strip_all_tags( (string) get_post_meta( $home, 'capability_3_title', true ) ) ) ) {
		$photos['capability_3_image'] = array( 'images/capabilities/modular.jpg', 'Home, Zero Emission Rooms' );
	}
	foreach ( $photos as $field => $asset ) {
		$id = slc_import_theme_asset( $asset[0], $asset[1] );
		if ( ! $id || ! update_field( $field, $id, $home ) ) {
			$ready = false;
		}
	}

	$previous = array( 'BHP', 'Rio Tinto', 'Fortescue', 'Telstra', 'South32', 'Roy Hill', 'Chevron', 'Fulton Hogan', 'Ventia', 'Optus', 'nbn', 'ElectraNet', 'Service Stream', 'Nokia', 'Kent' );
	$stored   = array();
	for ( $n = 1; $n <= 15; $n++ ) {
		$stored[] = (string) get_post_meta( $home, "client_{$n}_name", true );
	}
	if ( $stored === $previous ) {
		$names = array(
			'BHP',
			'Fortescue',
			'Rio Tinto',
			'Roy Hill',
			'Ok Tedi Mining',
			'Telstra',
			'Optus',
			'Vodafone',
			'Vocus',
			'nbn',
			'Ventia',
			'UGL',
			'Service Stream',
			'Fulton Hogan',
			'Nokia',
			'Government of Western Australia',
			'Western Power',
			'ElectraNet',
			'Water Corporation',
			'Public Transport Authority',
		);
		foreach ( $names as $index => $name ) {
			update_post_meta( $home, 'client_' . ( $index + 1 ) . '_name', $name );
		}
	}

	if ( $ready && count( $photos ) === 2 ) {
		update_option( 'slc_home_wip_frame', '1', false );
	}
}
