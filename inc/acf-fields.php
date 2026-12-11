<?php
/**
 * Home field group. Each text and image has its own class and id fields.
 *
 * @package StreamlineConnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'acf/init', 'slc_register_fields' );
add_filter( 'acf/fields/wysiwyg/toolbars', 'slc_wysiwyg_toolbars' );

/**
 * @param array<string, array<int, string[]>> $toolbars Toolbars.
 * @return array<string, array<int, string[]>>
 */
function slc_wysiwyg_toolbars( $toolbars ) {
	$toolbars['Inline'] = array(
		1 => array( 'italic', 'bold', 'link', 'unlink', 'removeformat' ),
	);

	return $toolbars;
}

/**
 * Import the field group when the definition changes.
 */
function slc_register_fields() {
	if ( ! function_exists( 'acf_import_field_group' ) || ! function_exists( 'acf_get_field_group' ) ) {
		return;
	}

	$version  = '75';
	$existing = acf_get_field_group( 'group_slc_front_page' );
	$settings = acf_get_field_group( 'group_slc_theme_settings' );
	$case     = acf_get_field_group( 'group_slc_case_study' );
	$about    = acf_get_field_group( 'group_slc_about' );
	$caps     = acf_get_field_group( 'group_slc_capabilities' );
	$story    = acf_get_field_group( 'group_slc_story' );
	$comms    = acf_get_field_group( 'group_slc_communications' );
	$facility = acf_get_field_group( 'group_slc_facilities' );
	$rooms    = acf_get_field_group( 'group_slc_data_rooms' );
	$modular  = acf_get_field_group( 'group_slc_modular' );
	$leaders  = acf_get_field_group( 'group_slc_leadership' );
	$contact  = acf_get_field_group( 'group_slc_contact' );
	$power    = acf_get_field_group( 'group_slc_power' );
	$privacy  = acf_get_field_group( 'group_slc_privacy' );
	$terms    = acf_get_field_group( 'group_slc_terms' );
	$projects = acf_get_field_group( 'group_slc_projects' );
	$global   = acf_get_field_group( 'group_slc_global_sections' );
	$taxonomy  = function_exists( 'acf_get_taxonomy' ) ? acf_get_taxonomy( 'taxonomy_slc_project_category' ) : array();
	$taxonomy  = is_array( $taxonomy ) ? $taxonomy : array();
	$locations = acf_get_field_group( 'group_slc_locations' );
	$deliver   = acf_get_field_group( 'group_slc_deliver' );
	if ( get_option( 'slc_field_group_version' ) === $version && ! empty( $existing['ID'] ) && ! empty( $settings['ID'] ) && ! empty( $case['ID'] ) && ! empty( $about['ID'] ) && ! empty( $caps['ID'] ) && ! empty( $story['ID'] ) && ! empty( $comms['ID'] ) && ! empty( $facility['ID'] ) && ! empty( $rooms['ID'] ) && ! empty( $modular['ID'] ) && ! empty( $leaders['ID'] ) && ! empty( $contact['ID'] ) && ! empty( $power['ID'] ) && ! empty( $privacy['ID'] ) && ! empty( $terms['ID'] ) && ! empty( $projects['ID'] ) && ! empty( $global['ID'] ) && ! empty( $taxonomy['ID'] ) && ! empty( $locations['ID'] ) && ! empty( $deliver['ID'] ) ) {
		return;
	}

	$group = slc_front_page_field_group();
	if ( ! empty( $existing['ID'] ) ) {
		$group['ID'] = (int) $existing['ID'];
	}
	slc_import_field_group( $group );

	$theme = slc_theme_settings_field_group();
	if ( ! empty( $settings['ID'] ) ) {
		$theme['ID'] = (int) $settings['ID'];
	}
	slc_import_field_group( $theme );

	$case_group = slc_case_study_field_group();
	if ( ! empty( $case['ID'] ) ) {
		$case_group['ID'] = (int) $case['ID'];
	}
	slc_import_field_group( $case_group );

	$about_group = slc_about_field_group();
	if ( ! empty( $about['ID'] ) ) {
		$about_group['ID'] = (int) $about['ID'];
	}
	slc_import_field_group( $about_group );

	$capabilities_group = slc_capabilities_field_group();
	if ( ! empty( $caps['ID'] ) ) {
		$capabilities_group['ID'] = (int) $caps['ID'];
	}
	slc_import_field_group( $capabilities_group );

	$story_group = slc_story_field_group();
	if ( ! empty( $story['ID'] ) ) {
		$story_group['ID'] = (int) $story['ID'];
	}
	slc_import_field_group( $story_group );

	$comms_group = slc_communications_field_group();
	if ( ! empty( $comms['ID'] ) ) {
		$comms_group['ID'] = (int) $comms['ID'];
	}
	slc_import_field_group( $comms_group );

	$facility_group = slc_facilities_field_group();
	if ( ! empty( $facility['ID'] ) ) {
		$facility_group['ID'] = (int) $facility['ID'];
	}
	slc_import_field_group( $facility_group );

	$data_rooms_group = slc_data_rooms_field_group();
	if ( ! empty( $rooms['ID'] ) ) {
		$data_rooms_group['ID'] = (int) $rooms['ID'];
	}
	slc_import_field_group( $data_rooms_group );

	$modular_group = slc_modular_field_group();
	if ( ! empty( $modular['ID'] ) ) {
		$modular_group['ID'] = (int) $modular['ID'];
	}
	slc_import_field_group( $modular_group );

	$leadership_group = slc_leadership_field_group();
	if ( ! empty( $leaders['ID'] ) ) {
		$leadership_group['ID'] = (int) $leaders['ID'];
	}
	slc_import_field_group( $leadership_group );

	$contact_group = slc_contact_field_group();
	if ( ! empty( $contact['ID'] ) ) {
		$contact_group['ID'] = (int) $contact['ID'];
	}
	slc_import_field_group( $contact_group );

	$power_group = slc_power_field_group();
	if ( ! empty( $power['ID'] ) ) {
		$power_group['ID'] = (int) $power['ID'];
	}
	slc_import_field_group( $power_group );

	$privacy_group = slc_privacy_field_group();
	if ( ! empty( $privacy['ID'] ) ) {
		$privacy_group['ID'] = (int) $privacy['ID'];
	}
	slc_import_field_group( $privacy_group );

	$terms_group = slc_terms_field_group();
	if ( ! empty( $terms['ID'] ) ) {
		$terms_group['ID'] = (int) $terms['ID'];
	}
	slc_import_field_group( $terms_group );

	$projects_group = slc_projects_field_group();
	if ( ! empty( $projects['ID'] ) ) {
		$projects_group['ID'] = (int) $projects['ID'];
	}
	slc_import_field_group( $projects_group );

	$global_group = slc_global_sections_field_group();
	if ( ! empty( $global['ID'] ) ) {
		$global_group['ID'] = (int) $global['ID'];
	}
	slc_import_field_group( $global_group );

	$locations_group = slc_locations_field_group();
	if ( ! empty( $locations['ID'] ) ) {
		$locations_group['ID'] = (int) $locations['ID'];
	}
	slc_import_field_group( $locations_group );

	$deliver_group = slc_deliver_field_group();
	if ( ! empty( $deliver['ID'] ) ) {
		$deliver_group['ID'] = (int) $deliver['ID'];
	}
	slc_import_field_group( $deliver_group );

	update_option( 'slc_field_group_version', $version, false );
}

/**
 * Import a field group and drop tabs that are no longer in its definition.
 *
 * @param array<string, mixed> $group Field group.
 */
function slc_import_field_group( $group ) {
	$imported = acf_import_field_group( $group );
	$group_id = is_array( $imported ) && ! empty( $imported['ID'] ) ? (int) $imported['ID'] : (int) ( $group['ID'] ?? 0 );
	if ( ! $group_id || empty( $group['fields'] ) || ! is_array( $group['fields'] ) ) {
		return;
	}

	$keep = array();
	foreach ( $group['fields'] as $field ) {
		if ( ! empty( $field['key'] ) ) {
			$keep[ $field['key'] ] = true;
		}
	}

	$posts = get_posts(
		array(
			'post_type'      => 'acf-field',
			'post_parent'    => $group_id,
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'orderby'        => 'ID',
			'order'          => 'ASC',
		)
	);

	$seen = array();
	foreach ( $posts as $post ) {
		$key = (string) $post->post_name;
		if ( isset( $keep[ $key ] ) && ! isset( $seen[ $key ] ) ) {
			$seen[ $key ] = true;
			continue;
		}
		if ( function_exists( 'acf_delete_field' ) ) {
			acf_delete_field( $post->ID );
		}
	}
}

/**
 * @return array<string, mixed>
 */
function slc_collect_fields( $scope ) {
	$fields = array();
	foreach ( slc_field_catalog() as $item ) {
		if ( $scope !== $item['scope'] ) {
			continue;
		}
		if ( 'tab' === $item['type'] ) {
			$fields[] = array(
				'key'   => 'field_slc_tab_' . sanitize_key( $item['label'] ),
				'label' => $item['label'],
				'type'  => 'tab',
			);
			if ( 'Not shown on the page' !== $item['label'] && 'case' !== $scope && 'projects' !== $scope && ! ( 'home' === $scope && 'Projects' === $item['label'] ) ) {
				$slug     = sanitize_key( $item['scope'] . '_' . $item['label'] );
				$fields[] = array(
					'key'       => 'field_slc_preview_' . $slug,
					'label'     => 'Section Screenshot',
					'name'      => 'preview_' . $slug,
					'type'      => 'message',
					'message'   => 'Preview',
					'new_lines' => '',
					'esc_html'  => 0,
					'wrapper'   => array( 'class' => 'slc-global-preview' ),
				);
			}
			continue;
		}

		if ( 'case' === $scope && slc_project_label_is_fixed( $item['name'] ) ) {
			continue;
		}

		$key   = 'field_slc_' . $item['name'];
		$notes = isset( $item['instructions'] ) ? trim( (string) $item['instructions'] ) : '';
		if ( 'image' === $item['type'] ) {
			$field = array(
				'key'           => $key,
				'label'         => $item['label'],
				'name'          => $item['name'],
				'type'          => 'image',
				'return_format' => 'id',
				'preview_size'  => 'medium',
				'library'       => 'all',
				'mime_types'    => 'jpg, jpeg, png, svg, webp',
			);
			if ( '' !== $notes ) {
				$field['instructions'] = $notes;
			}
			$fields[] = $field;
		} elseif ( 'wysiwyg' === $item['type'] ) {
			$format = 'inline' === $item['toolbar'] ? 'Use italic for emphasis. The Text tab accepts HTML.' : 'Format the copy here, or use the Text tab for HTML.';
			$fields[] = array(
				'key'           => $key,
				'label'         => $item['label'],
				'name'          => $item['name'],
				'type'          => 'wysiwyg',
				'default_value' => $item['default'],
				'tabs'          => 'all',
				'toolbar'       => $item['toolbar'],
				'media_upload'  => 0,
				'instructions'  => '' !== $notes ? $format . ' ' . $notes : $format,
			);
		} elseif ( 'taxonomy' === $item['type'] ) {
			$field = array(
				'key'           => $key,
				'label'         => $item['label'],
				'name'          => $item['name'],
				'type'          => 'taxonomy',
				'taxonomy'      => ! empty( $item['taxonomy'] ) ? $item['taxonomy'] : 'industry',
				'field_type'    => 'checkbox',
				'add_term'      => 1,
				'save_terms'    => 1,
				'load_terms'    => 1,
				'return_format' => 'object',
				'multiple'      => 0,
				'allow_null'    => 1,
			);
			if ( '' !== $notes ) {
				$field['instructions'] = $notes;
			}
			$fields[] = $field;
		} elseif ( 'file' === $item['type'] ) {
			$field = array(
				'key'           => $key,
				'label'         => $item['label'],
				'name'          => $item['name'],
				'type'          => 'file',
				'return_format' => 'id',
				'library'       => 'all',
				'mime_types'    => 'pdf',
			);
			if ( '' !== $notes ) {
				$field['instructions'] = $notes;
			}
			$fields[] = $field;
		} elseif ( 'true_false' === $item['type'] ) {
			$field = array(
				'key'           => $key,
				'label'         => $item['label'],
				'name'          => $item['name'],
				'type'          => 'true_false',
				'ui'            => 0,
				'default_value' => 0,
			);
			if ( '' !== $notes ) {
				$field['instructions'] = $notes;
			}
			$fields[] = $field;
		} elseif ( 'message' === $item['type'] ) {
			$fields[] = array(
				'key'       => $key,
				'label'     => $item['label'],
				'name'      => $item['name'],
				'type'      => 'message',
				'message'   => $item['default'],
				'new_lines' => '',
				'esc_html'  => 0,
			);
		} else {
			$field = array(
				'key'           => $key,
				'label'         => $item['label'],
				'name'          => $item['name'],
				'type'          => 'text',
				'default_value' => $item['default'],
			);
			if ( '' !== $notes ) {
				$field['instructions'] = $notes;
			}
			$fields[] = $field;
		}
	}

	return $fields;
}

/**
 * Label copy on a project is fixed. The PDF button label stays editable.
 *
 * @param string $name Field name.
 * @return bool
 */
function slc_project_label_is_fixed( $name ) {
	if ( 'case_pdf_label' === $name ) {
		return false;
	}

	return 'case_kicker' === $name || ( is_string( $name ) && 0 === strpos( $name, 'case_' ) && '_label' === substr( $name, -6 ) );
}

/**
 * Home page fields. Header and footer live in Theme settings.
 *
 * @return array<string, mixed>
 */
function slc_front_page_field_group() {
	return array(
		'key'                   => 'group_slc_front_page',
		'title'                 => 'Home',
		'fields'                => slc_collect_fields( 'home' ),
		'location'              => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-home.php',
				),
			),
		),
		'hide_on_screen'        => array( 'the_content', 'excerpt', 'discussion', 'comments', 'revisions', 'slug', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
		'position'              => 'acf_after_title',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * Header, menu, enquiry band, and footer. Shared by every page.
 *
 * @return array<string, mixed>
 */
function slc_theme_settings_field_group() {
	return array(
		'key'                   => 'group_slc_theme_settings',
		'title'                 => 'Header and footer',
		'fields'                => slc_collect_fields( 'theme' ),
		'location'              => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'slc_settings',
				),
			),
		),
		'position'              => 'normal',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * Optional class and id companions. Not added to field groups at the moment.
 *
 * @param string $key   Field key prefix.
 * @param string $name  Content field name.
 * @param string $label Content label.
 * @return array<int, array<string, mixed>>
 */
function slc_class_id_fields( $key, $name, $label ) {
	$class = array(
		'key'          => $key . '_class',
		'label'        => $label . ' class',
		'name'         => $name . '_class',
		'type'         => 'text',
		'instructions' => 'Optional extra classes, separated by spaces. Use hyphens, such as pull-quote.',
		'wrapper'      => array( 'width' => '50' ),
	);
	$id    = array(
		'key'          => $key . '_id',
		'label'        => $label . ' id',
		'name'         => $name . '_id',
		'type'         => 'text',
		'instructions' => 'Optional. One id. Use underscores, such as pull_quote.',
		'wrapper'      => array( 'width' => '50' ),
	);

	return array( $class, $id );
}

/**
 * Every home text and image, in page order.
 *
 * @return array<int, array<string, string>>
 */
function slc_field_catalog() {
	$items = array();
	$add   = function ( $type, $name, $label, $default = '', $toolbar = 'basic', $plain = false, $scope = 'home', $instructions = '' ) use ( &$items ) {
		$items[] = array(
			'type'         => $type,
			'name'         => $name,
			'label'        => $label,
			'default'      => $default,
			'toolbar'      => $toolbar,
			'plain'        => $plain,
			'scope'        => $scope,
			'instructions' => $instructions,
		);
	};

	$add( 'tab', '', 'Header', '', 'basic', false, 'theme' );
	$add( 'image', 'header_logo', 'Logo', '', 'basic', false, 'theme' );
	foreach ( slc_nav_items() as $item ) {
		$add( 'text', $item['field'], $item['label'], $item['label'], 'basic', false, 'theme' );
	}
	$add( 'text', 'discuss_menu_label', 'Menu button', 'Discuss your project', 'basic', false, 'theme' );
	$add( 'text', 'discuss_header_label', 'Header button', 'Discuss your project', 'basic', false, 'theme' );
	$add( 'text', 'discuss_url', 'Discuss your project link', '/contact/', 'basic', true, 'theme' );

	$add( 'tab', '', 'Capabilities Menu', '', 'basic', false, 'theme' );
	$add( 'text', 'menu_title', 'Title', 'Capabilities', 'basic', false, 'theme' );
	$menu = slc_capability_menu();
	$add( 'wysiwyg', 'menu_intro', 'Intro', $menu['intro'], 'basic', false, 'theme' );
	$add( 'text', 'menu_all_label', 'All capabilities label', 'All capabilities', 'basic', false, 'theme' );
	foreach ( $menu['columns'] as $index => $column ) {
		$n = isset( $column['key'] ) ? $column['key'] : (string) ( $index + 1 );
		$add( 'text', "menu_{$n}_title", $column['title'], $column['title'], 'basic', false, 'theme' );
		$add( 'wysiwyg', "menu_{$n}_summary", $column['title'] . ' summary', $column['summary'], 'basic', false, 'theme' );
		foreach ( $column['links'] as $link_index => $link ) {
			$add( 'text', 'menu_' . $n . '_link_' . ( $link_index + 1 ), $link['label'], $link['label'], 'basic', false, 'theme' );
			$add( 'text', 'menu_' . $n . '_link_' . ( $link_index + 1 ) . '_url', $link['label'] . ' link', '', 'basic', true, 'theme' );
		}
	}

	$add( 'tab', '', 'Products Menu', '', 'basic', false, 'theme' );
	$products_menu = slc_products_menu();
	$add( 'text', 'menu_products_title', 'Title', $products_menu['title'], 'basic', false, 'theme' );
	$add( 'wysiwyg', 'menu_products_intro', 'Intro', $products_menu['intro'], 'basic', false, 'theme' );
	$add( 'text', 'menu_products_all_label', 'All products label', $products_menu['all_label'], 'basic', false, 'theme' );
	foreach ( $products_menu['columns'] as $index => $column ) {
		$n = isset( $column['key'] ) ? $column['key'] : (string) ( $index + 1 );
		$add( 'text', "menu_products_{$n}_title", $column['title'], $column['title'], 'basic', false, 'theme' );
		$add( 'wysiwyg', "menu_products_{$n}_summary", $column['title'] . ' summary', $column['summary'], 'basic', false, 'theme' );
		foreach ( $column['links'] as $link_index => $link ) {
			$add( 'text', 'menu_products_' . $n . '_link_' . ( $link_index + 1 ), $link['label'], $link['label'], 'basic', false, 'theme' );
			$add( 'text', 'menu_products_' . $n . '_link_' . ( $link_index + 1 ) . '_url', $link['label'] . ' link', '', 'basic', true, 'theme' );
		}
	}
	$add( 'image', 'menu_products_feature_image', 'Featured photograph', '', 'basic', false, 'theme', 'Zero Emission Rooms photograph in the Products menu.' );
	$add( 'text', 'menu_products_feature_alt', 'Featured photograph description', $products_menu['feature']['alt'], 'basic', false, 'theme' );
	$add( 'text', 'menu_products_feature_title', 'Featured title', $products_menu['feature']['title'], 'basic', false, 'theme' );
	$add( 'wysiwyg', 'menu_products_feature_text', 'Featured text', $products_menu['feature']['text'], 'basic', false, 'theme' );
	$add( 'text', 'menu_products_feature_url', 'Featured link', '', 'basic', true, 'theme' );

	$add( 'tab', '', 'About menu', '', 'basic', false, 'theme' );
	$about_menu = slc_about_menu();
	$add( 'text', 'menu_about_title', 'Title', $about_menu['title'], 'basic', false, 'theme' );
	$add( 'wysiwyg', 'menu_about_intro', 'Intro', $about_menu['intro'], 'basic', false, 'theme' );
	$add( 'text', 'menu_about_all_label', 'All about label', $about_menu['all_label'], 'basic', false, 'theme' );
	foreach ( $about_menu['sections'] as $section_index => $section ) {
		$add( 'text', 'menu_about_section_' . ( $section_index + 1 ), $section['label'], $section['label'], 'basic', false, 'theme' );
		$add( 'text', 'menu_about_section_' . ( $section_index + 1 ) . '_url', $section['label'] . ' link', '', 'basic', true, 'theme' );
	}
	foreach ( $about_menu['columns'] as $index => $column ) {
		$n = $index + 1;
		$add( 'text', "menu_about_{$n}_title", $column['title'], $column['title'], 'basic', false, 'theme' );
		$add( 'wysiwyg', "menu_about_{$n}_summary", $column['title'] . ' summary', $column['summary'], 'basic', false, 'theme' );
		foreach ( $column['links'] as $link_index => $link ) {
			$add( 'text', 'menu_about_' . $n . '_link_' . ( $link_index + 1 ), $link['label'], $link['label'], 'basic', false, 'theme' );
			$add( 'text', 'menu_about_' . $n . '_link_' . ( $link_index + 1 ) . '_url', $link['label'] . ' link', '', 'basic', true, 'theme' );
		}
	}

	$add( 'tab', '', 'Hero' );
	$add( 'wysiwyg', 'hero_heading', 'Heading', 'Critical Infrastructure.<br>Designed and Delivered.', 'inline' );
	$add( 'wysiwyg', 'hero_body', 'Body', 'Streamline Connect combines design, manufacturing and construction capability to deliver communications, power and modular infrastructure from concept through to commissioning.' );
	$add( 'image', 'hero_image', 'Photograph 1' );
	$add( 'text', 'hero_image_alt', 'Photograph 1 description', 'Two technicians on a lift working at the top of a communications tower.' );
	$add( 'image', 'hero_image_2', 'Photograph 2' );
	$add( 'text', 'hero_image_2_alt', 'Photograph 2 description', 'Zero Emission Rooms outside the Streamline shed, with an Ora Banda Mining module beside them.' );
	$add( 'image', 'hero_image_3', 'Photograph 3' );
	$add( 'text', 'hero_image_3_alt', 'Photograph 3 description', 'A Streamline MAN truck carrying a modular room on a red-dirt site.' );
	$add( 'image', 'hero_image_4', 'Photograph 4' );
	$add( 'text', 'hero_image_4_alt', 'Photograph 4 description', 'A Streamline ute parked beside a cabinet being installed on a suburban street.' );
	$add( 'image', 'hero_image_5', 'Photograph 5' );
	$add( 'text', 'hero_image_5_alt', 'Photograph 5 description', 'Cable trays, air conditioning and switchboards inside an equipment room.' );
	$add( 'text', 'hero_jump_label', 'Jump panel label', 'On this page' );
	foreach ( slc_jumps() as $jump ) {
		$add( 'text', $jump['field'], $jump['label'], $jump['label'] );
	}
	$add( 'text', 'discuss_hero_label', 'Hero button', 'Discuss your project' );

	$add( 'tab', '', 'What we deliver' );
	$add( 'wysiwyg', 'capabilities_heading', 'Heading', 'What we deliver', 'inline' );
	foreach ( slc_capabilities() as $card ) {
		$add( 'image', $card['image_field'], $card['title'] . ' photo' );
		$add( 'text', $card['alt_field'], $card['title'] . ' photo description', $card['alt'] );
		$add( 'text', $card['title_field'], $card['title'], $card['title'] );
		$add( 'wysiwyg', $card['text_field'], $card['title'] . ' description', $card['text'] );
		$add( 'text', $card['link_field'], $card['title'] . ' link label', $card['link'] );
		$add( 'text', str_replace( '_title', '_url', $card['title_field'] ), $card['title'] . ' link', '', 'basic', true );
	}

	$add( 'tab', '', 'Where we deliver' );
	$add( 'wysiwyg', 'sectors_heading', 'Heading', 'Where we deliver', 'inline' );
	foreach ( slc_sectors() as $sector ) {
		$add( 'text', $sector['title_field'], $sector['title'], $sector['title'] );
		$add( 'text', $sector['text_field'], $sector['title'] . ' description', $sector['text'] );
		$add( 'text', str_replace( '_title', '_url', $sector['title_field'] ), $sector['title'] . ' link', '', 'basic', true );
	}

	$add( 'tab', '', 'Why Streamline', '', 'basic', false, 'global' );
	$add( 'wysiwyg', 'why_heading', 'Heading', 'Why Streamline', 'inline', false, 'global' );
	foreach ( slc_reasons() as $reason ) {
		$add( 'text', $reason['index_field'], $reason['title'] . ' number', $reason['index'], 'basic', false, 'global' );
		$add( 'text', $reason['title_field'], $reason['title'], $reason['title'], 'basic', false, 'global' );
		$add( 'wysiwyg', $reason['text_field'], $reason['title'] . ' body', $reason['text'], 'basic', false, 'global' );
	}
	foreach ( slc_stats() as $stat ) {
		$add( 'text', $stat['prefix_field'], $stat['label'] . ' prefix', $stat['prefix'], 'basic', false, 'global' );
		$add( 'text', $stat['figure_field'], $stat['label'] . ' figure', $stat['figure'], 'basic', false, 'global' );
		$add( 'text', $stat['suffix_field'], $stat['label'] . ' suffix', $stat['suffix'], 'basic', false, 'global' );
		$add( 'text', $stat['label_field'], $stat['label'], $stat['label'], 'basic', false, 'global' );
	}

	$add( 'tab', '', 'How we deliver', '', 'basic', false, 'global' );
	$add( 'wysiwyg', 'delivery_heading', 'Heading', 'How We Deliver', 'inline', false, 'global' );
	$add( 'wysiwyg', 'delivery_intro', 'Intro', 'From design to support, engage us for a single stage or the whole project. We’ll work with you to find the most effective way to deliver it.', 'basic', false, 'global' );
	foreach ( slc_stages() as $stage ) {
		$add( 'text', $stage['index_field'], $stage['title'] . ' number', $stage['index'], 'basic', false, 'global' );
		$add( 'text', $stage['title_field'], $stage['title'], $stage['title'], 'basic', false, 'global' );
		$add( 'wysiwyg', $stage['text_field'], $stage['title'] . ' body', $stage['text'], 'basic', false, 'global' );
	}
	$add( 'text', 'discuss_delivery_label', 'Section button', 'Discuss your project', 'basic', false, 'global' );

	$add( 'tab', '', 'Projects' );
	$add( 'wysiwyg', 'projects_heading', 'Heading', 'Related projects', 'inline' );
	$add( 'wysiwyg', 'projects_intro', 'Intro', 'Clients keep our teams on between scopes and talk to us early about their next project.' );
	$add( 'text', 'projects_link_label', 'Section button', 'Explore our projects.' );

	$add( 'tab', '', 'Clients' );
	$add( 'wysiwyg', 'clients_heading', 'Heading', 'Trusted by operators, accredited to deliver', 'inline' );
	$add( 'wysiwyg', 'clients_intro', 'Intro', '', 'basic' ); /* HOME-FIGMA-UPDATE: optional; Figma Latin is not the fallback */
	$add( 'text', 'clients_label', 'Logo label', 'Selected clients' );
	foreach ( slc_clients() as $client ) {
		$add( 'image', $client['field'], $client['name'] . ' logo' );
		$add( 'text', str_replace( '_image', '_name', $client['field'] ), $client['name'] . ' name', $client['name'] );
	}

	$add( 'tab', '', 'Built here' );
	$add( 'wysiwyg', 'built_heading', 'Heading', 'Built here.<br>Delivered with confidence.', 'inline' );
	$add( 'wysiwyg', 'built_body', 'Body', 'We manufacture, integrate and test modular critical infrastructure before it leaves our facility. Customers can inspect their products and participate in Factory Acceptance Testing, providing confidence that the solution is ready for deployment before it ships to site.' );
	$add( 'text', 'built_link_label', 'Link label', 'See how we manufacture and deliver.' );
	$add( 'text', 'built_link_url', 'Link', '/about/how-we-deliver/', 'basic', true );
	$add( 'image', 'built_image', 'Photograph' );
	$add( 'text', 'built_image_alt', 'Photograph description', 'Fabrication bay at the Embleton factory, with a welder at work.' );
	foreach ( slc_products() as $product ) {
		$add( 'text', $product['title_field'], $product['title'], $product['title'] );
		$add( 'text', $product['text_field'], $product['title'] . ' description', $product['text'] );
		$add( 'text', str_replace( '_title', '_url', $product['title_field'] ), $product['title'] . ' link', '', 'basic', true );
	}

	$add( 'tab', '', 'Enquiry', '', 'basic', false, 'theme' );
	$add( 'wysiwyg', 'enquiry_heading', 'Heading', 'Tell us about your project', 'inline', false, 'theme' );
	$add( 'wysiwyg', 'enquiry_body', 'Body', "Tell us what you're planning, where the site is and the programme you're working on.", 'basic', false, 'theme' );
	$add( 'text', 'discuss_enquiry_label', 'Button', 'Discuss your project', 'basic', false, 'theme' );

	$add( 'tab', '', 'Footer', '', 'basic', false, 'theme' );
	$add( 'image', 'footer_logo', 'Logo', '', 'basic', false, 'theme' );
	$add( 'text', 'accreditations_label', 'Accreditations label', 'Accreditations & licences', 'basic', false, 'theme' );
	$add( 'image', 'iso_9001', 'ISO 9001 mark', '', 'basic', false, 'theme' );
	$add( 'image', 'iso_45001', 'ISO 45001 mark', '', 'basic', false, 'theme' );
	$add( 'image', 'iso_14001', 'ISO 14001 mark', '', 'basic', false, 'theme' );
	$add( 'text', 'footer_email', 'Email', 'hello@streamlineconnect.com.au', 'basic', false, 'theme' );
	$add( 'text', 'footer_phone', 'Phone', '(08) 9303 9039', 'basic', false, 'theme', 'Head office number shown in the footer.' );
	$add( 'text', 'footer_licence', 'Contractor licence', 'Electrical Contractors License', 'basic', false, 'theme' );
	$add( 'text', 'footer_licence_number', 'Licence number', 'EC014858', 'basic', false, 'theme' );
	$add( 'text', 'footer_location', 'Location', 'Perth, Western Australia', 'basic', false, 'theme' );
	$add( 'text', 'footer_copyright', 'Copyright', '© 2026 Streamline Connect Pty Ltd', 'basic', false, 'theme' );
	$add( 'text', 'legal_privacy', 'Privacy label', 'Privacy', 'basic', false, 'theme' ); /* HOME-FIGMA-UPDATE */
	$add( 'text', 'legal_terms', 'Terms label', 'Terms', 'basic', false, 'theme' );
	$add( 'text', 'legal_accessibility', 'Accessibility label', 'Accessibility', 'basic', false, 'theme' );
	$add( 'text', 'legal_top', 'Back to top label', 'Back to top ↑', 'basic', false, 'theme' );

	if ( function_exists( 'slc_case_field_catalog' ) ) {
		$items = array_merge( $items, slc_case_field_catalog() );
	}

	if ( function_exists( 'slc_about_field_catalog' ) ) {
		$items = array_merge( $items, slc_about_field_catalog() );
	}

	if ( function_exists( 'slc_capabilities_field_catalog' ) ) {
		$items = array_merge( $items, slc_capabilities_field_catalog() );
	}

	if ( function_exists( 'slc_story_field_catalog' ) ) {
		$items = array_merge( $items, slc_story_field_catalog() );
	}

	if ( function_exists( 'slc_communications_field_catalog' ) ) {
		$items = array_merge( $items, slc_communications_field_catalog() );
	}

	if ( function_exists( 'slc_facilities_field_catalog' ) ) {
		$items = array_merge( $items, slc_facilities_field_catalog() );
	}

	if ( function_exists( 'slc_data_rooms_field_catalog' ) ) {
		$items = array_merge( $items, slc_data_rooms_field_catalog() );
	}

	if ( function_exists( 'slc_modular_field_catalog' ) ) {
		$items = array_merge( $items, slc_modular_field_catalog() );
	}

	if ( function_exists( 'slc_leadership_field_catalog' ) ) {
		$items = array_merge( $items, slc_leadership_field_catalog() );
	}

	if ( function_exists( 'slc_contact_field_catalog' ) ) {
		$items = array_merge( $items, slc_contact_field_catalog() );
	}

	if ( function_exists( 'slc_power_field_catalog' ) ) {
		$items = array_merge( $items, slc_power_field_catalog() );
	}

	if ( function_exists( 'slc_privacy_field_catalog' ) ) {
		$items = array_merge( $items, slc_privacy_field_catalog() );
	}

	if ( function_exists( 'slc_terms_field_catalog' ) ) {
		$items = array_merge( $items, slc_terms_field_catalog() );
	}

	if ( function_exists( 'slc_projects_field_catalog' ) ) {
		$items = array_merge( $items, slc_projects_field_catalog() );
	}

	if ( function_exists( 'slc_locations_field_catalog' ) ) {
		$items = array_merge( $items, slc_locations_field_catalog() );
	}

	if ( function_exists( 'slc_deliver_field_catalog' ) ) {
		$items = array_merge( $items, slc_deliver_field_catalog() );
	}

	return $items;
}

/**
 * Project case study fields. Shown when editing a Project.
 *
 * @return array<string, mixed>
 */
function slc_case_study_field_group() {
	return array(
		'key'                   => 'group_slc_case_study',
		'title'                 => 'Project',
		'fields'                => slc_collect_fields( 'case' ),
		'location'              => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'project',
				),
			),
		),
		'hide_on_screen'        => array( 'the_content', 'excerpt', 'discussion', 'comments', 'revisions', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
		'position'              => 'acf_after_title',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * About page fields. Shown on the About template.
 *
 * @return array<string, mixed>
 */
function slc_about_field_group() {
	return array(
		'key'                   => 'group_slc_about',
		'title'                 => 'About',
		'fields'                => slc_collect_fields( 'about' ),
		'location'              => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-about.php',
				),
			),
		),
		'hide_on_screen'        => array( 'the_content', 'excerpt', 'discussion', 'comments', 'revisions', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
		'position'              => 'acf_after_title',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * Capabilities page fields.
 *
 * @return array<string, mixed>
 */
function slc_capabilities_field_group() {
	return array(
		'key'                   => 'group_slc_capabilities',
		'title'                 => 'Capabilities',
		'fields'                => slc_collect_fields( 'capabilities' ),
		'location'              => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-capabilities.php',
				),
			),
		),
		'hide_on_screen'        => array( 'the_content', 'excerpt', 'discussion', 'comments', 'revisions', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
		'position'              => 'acf_after_title',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * Our Story page fields.
 *
 * @return array<string, mixed>
 */
function slc_story_field_group() {
	return array(
		'key'                   => 'group_slc_story',
		'title'                 => 'Our Story',
		'fields'                => slc_collect_fields( 'story' ),
		'location'              => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-our-story.php',
				),
			),
		),
		'hide_on_screen'        => array( 'the_content', 'excerpt', 'discussion', 'comments', 'revisions', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
		'position'              => 'acf_after_title',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * Locations page fields.
 *
 * @return array<string, mixed>
 */
function slc_locations_field_group() {
	return array(
		'key'                   => 'group_slc_locations',
		'title'                 => 'Locations',
		'fields'                => slc_collect_fields( 'locations' ),
		'location'              => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-locations.php',
				),
			),
		),
		'hide_on_screen'        => array( 'the_content', 'excerpt', 'discussion', 'comments', 'revisions', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
		'position'              => 'acf_after_title',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * How We Deliver page fields.
 *
 * @return array<string, mixed>
 */
function slc_deliver_field_group() {
	return array(
		'key'                   => 'group_slc_deliver',
		'title'                 => 'How We Deliver',
		'fields'                => slc_collect_fields( 'deliver' ),
		'location'              => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-how-we-deliver.php',
				),
			),
		),
		'hide_on_screen'        => array( 'the_content', 'excerpt', 'discussion', 'comments', 'revisions', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
		'position'              => 'acf_after_title',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * Communications and Infrastructure page fields.
 *
 * @return array<string, mixed>
 */
function slc_communications_field_group() {
	return array(
		'key'                   => 'group_slc_communications',
		'title'                 => 'Communications',
		'fields'                => slc_collect_fields( 'communications' ),
		'location'              => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-communications.php',
				),
			),
		),
		'hide_on_screen'        => array( 'the_content', 'excerpt', 'discussion', 'comments', 'revisions', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
		'position'              => 'acf_after_title',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * Facilities page fields.
 *
 * @return array<string, mixed>
 */
function slc_facilities_field_group() {
	return array(
		'key'                   => 'group_slc_facilities',
		'title'                 => 'Facilities',
		'fields'                => slc_collect_fields( 'facilities' ),
		'location'              => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-facilities.php',
				),
			),
		),
		'hide_on_screen'        => array( 'the_content', 'excerpt', 'discussion', 'comments', 'revisions', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
		'position'              => 'acf_after_title',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * Data Rooms page fields.
 *
 * @return array<string, mixed>
 */
function slc_data_rooms_field_group() {
	return array(
		'key'                   => 'group_slc_data_rooms',
		'title'                 => 'Data Rooms',
		'fields'                => slc_collect_fields( 'dataroom' ),
		'location'              => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-data-rooms.php',
				),
			),
		),
		'hide_on_screen'        => array( 'the_content', 'excerpt', 'discussion', 'comments', 'revisions', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
		'position'              => 'acf_after_title',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * Modular Infrastructure page fields.
 *
 * @return array<string, mixed>
 */
function slc_modular_field_group() {
	return array(
		'key'                   => 'group_slc_modular',
		'title'                 => 'Modular Infrastructure',
		'fields'                => slc_collect_fields( 'modular' ),
		'location'              => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-modular.php',
				),
			),
		),
		'hide_on_screen'        => array( 'the_content', 'excerpt', 'discussion', 'comments', 'revisions', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
		'position'              => 'acf_after_title',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * Leadership page fields.
 *
 * @return array<string, mixed>
 */
function slc_leadership_field_group() {
	return array(
		'key'                   => 'group_slc_leadership',
		'title'                 => 'Leadership',
		'fields'                => slc_collect_fields( 'leadership' ),
		'location'              => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-leadership.php',
				),
			),
		),
		'hide_on_screen'        => array( 'the_content', 'excerpt', 'discussion', 'comments', 'revisions', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
		'position'              => 'acf_after_title',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * Contact page fields.
 *
 * @return array<string, mixed>
 */
function slc_contact_field_group() {
	return array(
		'key'                   => 'group_slc_contact',
		'title'                 => 'Contact',
		'fields'                => slc_collect_fields( 'contact' ),
		'location'              => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-contact.php',
				),
			),
		),
		'hide_on_screen'        => array( 'the_content', 'excerpt', 'discussion', 'comments', 'revisions', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
		'position'              => 'acf_after_title',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * Power and Energy page fields.
 *
 * @return array<string, mixed>
 */
function slc_power_field_group() {
	return array(
		'key'                   => 'group_slc_power',
		'title'                 => 'Power and Energy',
		'fields'                => slc_collect_fields( 'power' ),
		'location'              => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-power.php',
				),
			),
		),
		'hide_on_screen'        => array( 'the_content', 'excerpt', 'discussion', 'comments', 'revisions', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
		'position'              => 'acf_after_title',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * Privacy Policy page fields.
 *
 * @return array<string, mixed>
 */
function slc_privacy_field_group() {
	return array(
		'key'                   => 'group_slc_privacy',
		'title'                 => 'Privacy Policy',
		'fields'                => slc_collect_fields( 'privacy' ),
		'location'              => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-privacy-policy.php',
				),
			),
		),
		'hide_on_screen'        => array( 'the_content', 'excerpt', 'discussion', 'comments', 'revisions', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
		'position'              => 'acf_after_title',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * Legal Terms and Company Policies fields.
 *
 * @return array<string, mixed>
 */
function slc_terms_field_group() {
	return array(
		'key'                   => 'group_slc_terms',
		'title'                 => 'Legal Terms and Company Policies',
		'fields'                => slc_collect_fields( 'terms' ),
		'location'              => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-terms.php',
				),
			),
		),
		'hide_on_screen'        => array( 'the_content', 'excerpt', 'discussion', 'comments', 'revisions', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
		'position'              => 'acf_after_title',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * Projects listing page fields.
 *
 * @return array<string, mixed>
 */
function slc_projects_field_group() {
	return array(
		'key'                   => 'group_slc_projects',
		'title'                 => 'Projects',
		'fields'                => slc_collect_fields( 'projects' ),
		'location'              => array(
			array(
				array(
					'param'    => 'page_template',
					'operator' => '==',
					'value'    => 'page-projects.php',
				),
			),
		),
		'hide_on_screen'        => array( 'the_content', 'excerpt', 'discussion', 'comments', 'revisions', 'author', 'format', 'featured_image', 'categories', 'tags', 'send-trackbacks' ),
		'position'              => 'acf_after_title',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}

/**
 * How We Deliver and Why Streamline. Shared by every page that shows them.
 *
 * @return array<string, mixed>
 */
function slc_global_sections_field_group() {
	return array(
		'key'                   => 'group_slc_global_sections',
		'title'                 => 'Global Sections',
		'fields'                => slc_collect_fields( 'global' ),
		'location'              => array(
			array(
				array(
					'param'    => 'post_type',
					'operator' => '==',
					'value'    => 'slc_settings',
				),
			),
		),
		'position'              => 'normal',
		'style'                 => 'default',
		'label_placement'       => 'top',
		'instruction_placement' => 'label',
		'active'                => true,
	);
}
add_action( 'init', 'slc_register_settings_type' );
add_action( 'admin_menu', 'slc_theme_settings_menu' );
add_action( 'admin_menu', 'slc_global_sections_menu' );
add_action( 'load-toplevel_page_slc-theme-settings', 'slc_theme_settings_form_head' );
add_action( 'load-toplevel_page_slc-global-sections', 'slc_theme_settings_form_head' );
add_action( 'acf/init', 'slc_seed_theme_logos', 30 );
add_action( 'acf/init', 'slc_seed_client_logos', 31 );
add_action( 'acf/init', 'slc_seed_hero_slides', 32 );
add_action( 'admin_head', 'slc_section_preview_css' );
add_filter( 'acf/prepare_field/type=message', 'slc_section_preview_field' );
add_filter( 'upload_mimes', 'slc_allow_svg_upload' );
add_filter( 'wp_check_filetype_and_ext', 'slc_allow_svg_filetype', 10, 4 );

/**
 * Private post that stores the shared header and footer fields.
 */
function slc_register_settings_type() {
	register_post_type(
		'slc_settings',
		array(
			'labels'  => array( 'name' => 'Theme settings' ),
			'public'  => false,
			'show_ui' => false,
			'supports'=> array( 'title' ),
		)
	);
}

/**
 * The single settings record.
 *
 * @return int
 */
function slc_settings_post_id() {
	$id = (int) get_option( 'slc_theme_settings_id' );
	if ( $id && 'slc_settings' === get_post_type( $id ) ) {
		return $id;
	}

	$id = wp_insert_post(
		array(
			'post_type'   => 'slc_settings',
			'post_status' => 'publish',
			'post_title'  => 'Theme settings',
		)
	);
	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}

	update_option( 'slc_theme_settings_id', (int) $id, false );
	return (int) $id;
}

/**
 * Header, menu, enquiry, and footer fields are read from Theme settings.
 *
 * @param string $key Field name.
 * @return bool
 */
function slc_is_theme_setting( $key ) {
	$key = preg_replace( '/_(class|id)$/', '', (string) $key );
	$exact = array(
		'header_logo',
		'discuss_menu_label',
		'discuss_header_label',
		'discuss_url',
		'footer_logo',
		'accreditations_label',
		'iso_9001',
		'iso_45001',
		'iso_14001',
		'footer_email',
		'footer_phone',
		'footer_licence',
		'footer_licence_number',
		'footer_location',
		'footer_copyright',
		'legal_privacy',
		'legal_terms',
		'legal_accessibility',
		'legal_top',
		'enquiry_heading',
		'enquiry_body',
		'discuss_enquiry_label',
	);

	if ( in_array( $key, $exact, true ) ) {
		return true;
	}

	return 0 === strpos( $key, 'nav_' ) || 0 === strpos( $key, 'menu_' );
}

/**
 * Plain text of a saved menu value.
 *
 * @param mixed $value Stored meta.
 * @return string
 */
function slc_menu_plain_value( $value ) {
	return trim( html_entity_decode( wp_strip_all_tags( (string) $value ), ENT_QUOTES, 'UTF-8' ) );
}

/**
 * Replace a Theme Settings menu value when it is still the previous copy.
 *
 * @param int    $post_id Settings post.
 * @param string $key     Field name.
 * @param string $old     Previous copy. Empty allows a blank field to be filled.
 * @param string $new     Replacement copy.
 */
function slc_replace_menu_value( $post_id, $key, $old, $new ) {
	$plain = slc_menu_plain_value( get_post_meta( $post_id, $key, true ) );
	if ( '' === $old ) {
		if ( '' !== $plain ) {
			return;
		}
	} elseif ( $plain !== $old ) {
		return;
	}

	if ( function_exists( 'update_field' ) ) {
		update_field( $key, $new, $post_id );
		return;
	}

	update_post_meta( $post_id, $key, $new );
}

/**
 * Bring the saved Capabilities menu in line with the reordered panels.
 */
function slc_refresh_capability_menu_copy() {
	if ( '2' === get_option( 'slc_capability_menu_copy' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$post_id = slc_settings_post_id();
	if ( ! $post_id ) {
		return;
	}

	$replacements = array(
		array( 'menu_intro', 'Streamline Connect delivers communications networks, power systems and modular facilities using its own crews, specialist plant and manufacturing capability.', 'Integrated infrastructure from design through to delivery.' ),
		array( 'menu_1_title', 'Communications', 'Communications Infrastructure' ),
		array( 'menu_1_summary', 'Fibre, wireless and critical communications, including the civil construction and technical installation that support them.', 'Connecting critical operations' ),
		array( 'menu_1_link_1', 'Fibre Networks', 'Fibre Optic Cable' ),
		array( 'menu_1_link_2', 'Wireless Infrastructure', 'Wireless Networks' ),
		array( 'menu_2_title', 'Modular', 'Modular Infrastructure' ),
		array( 'menu_2_summary', 'Data Rooms for communications and IT equipment, and Facilities for project crews, designed and manufactured by Streamline.', 'Factory-built infrastructure, ready for deployment' ),
		array( 'menu_2_link_2', 'Facilities', 'Site Facilities' ),
		array( 'menu_2_link_3', '', 'Custom Modular Solutions' ),
		array( 'menu_2_link_4', '', 'Zero Emission Rooms' ),
		array( 'menu_3_summary', 'Electrical installations and upgrades, with renewable, hybrid and stand-alone power systems for networks and facilities.', 'Reliable power for critical infrastructure' ),
		array( 'menu_3_link_1', 'Electrical infrastructure', 'Electrical Infrastructure' ),
		array( 'menu_3_link_2', 'Remote power', 'Renewable & Hybrid Energy' ),
		array( 'menu_3_link_3', 'Zero Emission Rooms', 'Remote Power' ),
		array( 'menu_3_link_4', '', 'Battery Energy Storage' ),
	);

	foreach ( $replacements as $replacement ) {
		slc_replace_menu_value( $post_id, $replacement[0], $replacement[1], $replacement[2] );
	}

	update_option( 'slc_capability_menu_copy', '2', false );
}
add_action( 'acf/init', 'slc_refresh_capability_menu_copy', 60 );

/**
 * Comparable plain text for a saved copy check.
 *
 * @param mixed $value Stored or previous copy.
 * @return string
 */
function slc_copy_plain( $value ) {
	$text = html_entity_decode( wp_strip_all_tags( (string) $value ), ENT_QUOTES, 'UTF-8' );
	$text = str_replace( array( '’', '‘' ), "'", $text );
	$text = preg_replace( '/\s+/u', ' ', $text );

	return trim( (string) $text );
}

/**
 * Replace saved copy when it is still the previous wording, or still empty.
 *
 * @param int             $post_id  Post that stores the field.
 * @param string          $key      Field name.
 * @param string|string[] $previous Previous copy. An empty string also fills a blank field.
 * @param string          $next     Replacement copy.
 */
function slc_replace_saved_copy( $post_id, $key, $previous, $next ) {
	if ( ! $post_id || ! function_exists( 'update_field' ) ) {
		return;
	}

	$plain   = slc_copy_plain( get_post_meta( $post_id, $key, true ) );
	$matched = false;
	foreach ( (array) $previous as $old ) {
		if ( slc_copy_plain( $old ) === $plain ) {
			$matched = true;
			break;
		}
	}
	if ( ! $matched ) {
		return;
	}

	update_field( $key, $next, $post_id );
}

/**
 * Replace a saved image when it is empty or still one of the previous theme files.
 *
 * @param int             $post_id  Post that stores the field.
 * @param string          $key      Image field name.
 * @param string|string[] $previous Previous theme paths. An empty string also fills a blank field.
 * @param string          $next     New theme path under assets/.
 * @param string          $title    Attachment title.
 */
function slc_replace_saved_image( $post_id, $key, $previous, $next, $title ) {
	if ( ! $post_id || ! function_exists( 'update_field' ) || ! function_exists( 'slc_import_theme_asset' ) ) {
		return;
	}

	$replacement = (int) slc_import_theme_asset( $next, $title );
	if ( ! $replacement ) {
		return;
	}

	$current = (int) get_post_meta( $post_id, $key, true );
	if ( $current === $replacement ) {
		return;
	}

	$matched = false;
	foreach ( (array) $previous as $old ) {
		if ( '' === $old && ! $current ) {
			$matched = true;
			break;
		}
		$before = '' !== $old ? (int) slc_import_theme_asset( $old, $title ) : 0;
		if ( $before && $current === $before ) {
			$matched = true;
			break;
		}
		if ( '' !== $old && $current && (string) get_post_meta( $current, '_slc_theme_asset', true ) === $old ) {
			$matched = true;
			break;
		}
	}

	if ( $matched ) {
		update_field( $key, $replacement, $post_id );
	}
}

/**
 * Bring each orange enquiry band in line with the current WIP frames.
 *
 * Runs once. Replaces a field only while it still has the previous sentence.
 */
function slc_apply_enquiry_band() {
	if ( '1' === get_option( 'slc_enquiry_band_copy' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) ) {
		return;
	}

	$settings = function_exists( 'slc_settings_post_id' ) ? slc_settings_post_id() : 0;
	$pages    = array(
		'about'      => get_page_by_path( 'about' ),
		'projects'   => function_exists( 'slc_projects_page_post' ) ? slc_projects_page_post() : null,
		'comms'      => function_exists( 'slc_communications_page_post' ) ? slc_communications_page_post() : null,
		'facilities' => function_exists( 'slc_facilities_page_post' ) ? slc_facilities_page_post() : null,
		'modular'    => function_exists( 'slc_modular_page_post' ) ? slc_modular_page_post() : null,
		'power'      => function_exists( 'slc_power_page_post' ) ? slc_power_page_post() : null,
		'story'      => function_exists( 'slc_story_page_post' ) ? slc_story_page_post() : null,
		'leadership' => function_exists( 'slc_leadership_page_post' ) ? slc_leadership_page_post() : null,
	);
	foreach ( $pages as $page ) {
		if ( ! $page instanceof WP_Post ) {
			return;
		}
	}
	if ( ! $settings ) {
		return;
	}

	$facility_heading = 'Discuss your facility<br>requirements';
	$facility_body    = 'Tell us what you need, how many people it needs to support and where it will be used. We’ll help determine the right facility, configuration and power solution for your site.';
	$comms_body       = 'Tell us what you’re planning, where it needs to be delivered and the operational requirements of the network. We’ll work with you to define a practical approach to design, construction, integration and commissioning.';
	$power_body       = 'Whether you have a defined scope or need help developing the right solution, tell us what needs to be delivered and where. We can work to your requirements or help develop a practical power solution for the site.';
	$projects_body    = 'Whether your scope is already defined or you need help developing the solution, talk to us about what you’re looking to deliver.';

	slc_replace_saved_copy( $settings, 'discuss_enquiry_label', 'Discuss your project.', 'Discuss your project' );
	slc_replace_saved_copy( $pages['about']->ID, 'about_enquiry_heading', '', 'Discuss your project' );
	slc_replace_saved_copy( $pages['projects']->ID, 'projects_enquiry_body', '', $projects_body );
	slc_replace_saved_copy(
		$pages['comms']->ID,
		'comms_enquiry_body',
		'Tell us about the network you’re planning, the site and the programme you’re working on. We’ll establish Streamline’s scope and the steps needed to get the work underway.',
		$comms_body
	);
	slc_replace_saved_copy( $pages['facilities']->ID, 'facility_enquiry_heading', array( 'Discuss your<br>facilities project', 'Discuss your facilities project' ), $facility_heading );
	slc_replace_saved_copy(
		$pages['facilities']->ID,
		'facility_enquiry_body',
		'Tell us which facilities your team needs, how many people they’ll serve and where they’ll be used. We’ll discuss suitable configurations, power options and any supporting infrastructure required.',
		$facility_body
	);
	slc_replace_saved_copy( $pages['facilities']->ID, 'facility_enquiry_label', 'Discuss your project', 'Discuss your requirements' );
	slc_replace_saved_copy( $pages['modular']->ID, 'modular_enquiry_heading', 'Tell us about your project', $facility_heading );
	slc_replace_saved_copy(
		$pages['modular']->ID,
		'modular_enquiry_body',
		'Tell us what infrastructure you’re planning, where the room will operate and what services are already available. We’ll work through the manufacturing requirements and any site works needed for installation.',
		$facility_body
	);
	slc_replace_saved_copy( $pages['modular']->ID, 'modular_enquiry_label', 'Discuss your project', 'Discuss your requirements' );
	slc_replace_saved_copy( $pages['power']->ID, 'power_enquiry_body', 'Tell us what needs powering, where it will operate and which services are already available.', $power_body );
	slc_replace_saved_copy( $pages['power']->ID, 'power_enquiry_label', 'Discuss your project.', 'Discuss your project' );
	slc_replace_saved_copy( $pages['story']->ID, 'story_enquiry_label', 'Discuss your project.', 'Discuss your project' );
	slc_replace_saved_copy( $pages['leadership']->ID, 'leadership_enquiry_label', 'Discuss your project.', 'Discuss your project' );

	update_option( 'slc_enquiry_band_copy', '1', false );
}
add_action( 'acf/init', 'slc_apply_enquiry_band', 30 );

/**
 * Bring saved page copy in line with the current WIP text.
 */
function slc_refresh_wip_text() {
	if ( '1' === get_option( 'slc_wip_text_copy' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$front = (int) get_option( 'page_on_front' );
	$global = function_exists( 'slc_global_sections_post_id' ) ? slc_global_sections_post_id() : 0;
	$settings = function_exists( 'slc_settings_post_id' ) ? slc_settings_post_id() : 0;
	$modular = function_exists( 'slc_modular_page_post' ) ? slc_modular_page_post() : null;
	$modular_id = $modular instanceof WP_Post ? (int) $modular->ID : 0;
	$leadership = function_exists( 'slc_leadership_page_post' ) ? slc_leadership_page_post() : null;
	$leadership_id = $leadership instanceof WP_Post ? (int) $leadership->ID : 0;
	if ( ! $front || ! $global ) {
		return;
	}

	$home = array(
		array( 'hero_heading', array( 'A more direct way to deliver critical infrastructure', 'A more direct way to deliver critical infrastructure!' ), 'Critical Infrastructure.<br>Designed and Delivered.' ),
		array( 'hero_body', 'Streamline Connect delivers communications networks, power systems and modular facilities using its own crews, specialist plant and manufacturing capability. You deal directly with people who understand the work on site and can make decisions about how it gets done.', 'Streamline Connect combines design, manufacturing and construction capability to deliver communications, power and modular infrastructure from concept through to commissioning.' ),
		array( 'capability_1_text', 'Our teams deliver fibre networks, wireless infrastructure and critical communications for mine sites, rail corridors and public safety. Take a fibre route from ground preparation through installation, testing and commissioning with Streamline.', 'Fibre, wireless and critical communications networks for telecommunications carriers, government, mining and industrial operations.' ),
		array( 'capability_2_text', 'Specify a Data Room around the communications or IT equipment you need to house and the services available on site. We manufacture Communication Equipment Rooms and Modular Data Centres.', 'Data Rooms and site Facilities, designed and manufactured in Western Australia.' ),
		array( 'capability_3_text', 'Upgrade your electrical supply or power a remote site. Our electricians install low-voltage systems and solar, battery or hybrid supplies. Monitoring and control give your operators system status and performance information to plan inspections and servicing.', 'Electrical infrastructure, solar, battery and hybrid power, and monitoring and control for operating sites and remote locations.' ),
		array( 'sector_5_text', 'Communications, power and modular facilities for government projects.', 'Communications, power and modular facilities for government projects and operations.' ),
		array( 'built_body', 'At our Embleton factory in Western Australia, you can inspect your Data Room and witness Factory Acceptance Testing. The people who assembled it are on hand to investigate and resolve issues before dispatch. Our site crews can prepare the foundations and connections while the factory team completes your room.', 'We manufacture, integrate and test modular critical infrastructure before it leaves our facility. Customers can inspect their products and participate in Factory Acceptance Testing, providing confidence that the solution is ready for deployment before it ships to site.' ),
		array( 'product_1_text', 'House your fibre, wireless and private LTE equipment.', 'Secure, integrated rooms for critical communications and network equipment.' ),
		array( 'product_2_text', 'A modular facility for servers and other IT equipment.', 'Scalable, integrated facilities for critical IT and data equipment.' ),
		array( 'product_3_text', 'Offices and amenities for site teams, with off-grid Zero Emission Rooms and grid-connected options.', 'Off-grid and grid-connected facilities for people and operations.' ),
	);
	foreach ( $home as $row ) {
		slc_replace_saved_copy( $front, $row[0], $row[1], $row[2] );
	}

	$reasons = array(
		array( 'reason_1_title', 'One Accountable Team', 'In-House Capability' ),
		array( 'reason_1_text', 'Our electricians and civil crews work together when changes affect power connections and cable routes. You can agree those changes with one team responsible for the result.', 'Our own people deliver most of our work, from design and manufacturing to construction and commissioning. That means we control quality and timing at every stage.' ),
		array( 'reason_2_title', 'Self-Performed Delivery', 'Communications and Power Together' ),
		array( 'reason_2_text', "Our crews use Streamline's cable ploughs, rock saws and directional drills. Owning that plant lets us schedule it around your construction programme.", 'Communications, power and modular infrastructure come from one business, so the connections between them are designed and resolved once, not negotiated between separate contractors on site.' ),
		array( 'reason_3_title', 'Telecommunications Heritage', 'Working Around Your Operations' ),
		array( 'reason_3_text', 'Our fibre and underground construction roots go back to Streamline Underground Services in 1996.', 'Mining companies, rail operators and telecommunications carriers trust us on their operating sites and live networks, often in remote locations where access is limited and every shutdown or cutover must be carefully planned and executed.' ),
		array( 'reason_4_text', 'We manufacture our modular rooms at Embleton in Western Australia for use on remote infrastructure projects and operating sites across the country.', 'We manufacture our modular rooms at Embleton in Western Australia for use on remote infrastructure projects and operating sites across the country and overseas.' ),
		array( 'reason_5_title', 'Proven in Remote and Live Environments', 'Certified Safety & Quality' ),
		array( 'reason_5_text', 'Our crews have delivered communications infrastructure on live mine sites, along rail corridors and across telecommunications networks.', 'Our ISO 9001, ISO 45001 and ISO 14001 certified systems guide how we plan, build and test, so work on high-risk sites is delivered safely and right the first time.' ),
		array( 'reason_6_title', 'Built to Perform', 'Experience Built In' ),
		array( 'reason_6_text', 'We draw on what our installers have learned on site to plan cable entries and leave technicians room to access equipment for maintenance.', "We've spent decades installing, upgrading and maintaining critical infrastructure. That experience shapes every design, so what we build is easier to install, operate and maintain for the long term." ),
		array( 'delivery_intro', "Streamline can deliver a defined construction or installation package, or take on a project from design through to support. We'll agree which stages you need us to deliver, with site construction and manufacturing planned in parallel on combined projects.", "From design to support, engage us for a single stage or the whole project. We'll work with you to find the most effective way to deliver it." ),
		array( 'stage_1_text', 'Engineering and design tailored to site conditions, operational requirements and long-term maintenance.', 'We engineer each solution around your site conditions, operating requirements and long-term maintenance.' ),
		array( 'stage_2_text', 'Bulk earthworks, civil works and site construction through to a completed site.', 'Our crews deliver the bulk earthworks, civil works and site construction that prepare your site.' ),
		array( 'stage_3_text', 'Fabrication, fit-out and Factory Acceptance Testing of modular products at our Embleton facility.', 'We fabricate, fit out and test modular rooms and facilities at our Embleton facility before they leave.' ),
		array( 'stage_4_text', 'Logistics and installation of networks, equipment and modular facilities.', 'We transport and install networks, equipment and modular facilities, working around your operations.' ),
		array( 'stage_5_text', "Connection into the client's communications, power and operational systems, then commissioning.", 'We connect everything into your communications, power and operational systems, then commission it.' ),
		array( 'stage_6_text', 'Ongoing maintenance, upgrades and operational support.', 'We maintain, upgrade and support your infrastructure long after handover.' ),
	);
	foreach ( $reasons as $row ) {
		slc_replace_saved_copy( $global, $row[0], $row[1], $row[2] );
	}

	if ( $modular_id ) {
		$modular_rows = array(
			array( 'modular_standfirst', 'Streamline designs and manufactures modular facilities for people, communications, computing and electrical infrastructure at Embleton, Western Australia. We integrate and test the specified systems before dispatch, transport and install the modules on site, and can undertake the supporting civil and service connections.', 'Streamline Connect designs and manufactures modular facilities for people, communications, computing and electrical infrastructure from our facility in Embleton, Western Australia. We integrate and test the required systems before dispatch, then transport, install and commission the modules on site. Where required, Streamline Connect can also deliver the supporting civil works and service connections, providing a complete end-to-end solution.' ),
			array( 'modular_panel_1_text', 'Our Zero Emission Rooms (ZERs) provide offices, crib rooms, meeting spaces, first aid rooms and other facilities for remote and operational sites. Integrated solar generation, battery storage and intelligent power management can reduce or remove the need for permanent mains connections and diesel generators. The rooms can be configured around the space, amenities and power requirements of site teams. Our dedicated Zero Emission Rooms website provides more information about the available configurations and options.', 'Zero Emission Rooms (ZERs) are self-powered, relocatable facilities designed for remote and operational environments. They can be configured as offices, crib rooms, meeting spaces, first aid rooms and other site facilities. Integrated solar, battery storage and intelligent power management can reduce or eliminate the need for permanent mains connections and diesel generators, making these quiet, cool and a comfortable working environment. When requirements change, the modular facilities can also be relocated and redeployed rather than left behind. Explore our dedicated Zero Emission Rooms website for configurations and options.' ),
			array( 'modular_panel_2_text', "Communication Equipment Rooms (CERs) house the fibre, radios, switches, routers and communications racks that keep networks operating across mines, railways, telecommunications networks and remote sites. Each room is configured with the power, backup, cooling and protective systems its equipment requires. Streamline's communications experience informs how we plan cable entries, equipment positions and servicing access. On combined projects, our civil and technical crews can also deliver foundations, conduits and network connections, coordinating the room with the infrastructure around it.", 'Communication Equipment Rooms (CERs) house and protect critical fibre, radio, networks and communications equipment across mining, rail, telecommunications and remote infrastructure. Each CER is configured around the equipment and operational requirements, including racks, power, UPS, battery backup, cooling, fire protection, security, monitoring and cable management. Streamline Connect can manufacture and integrate the room off-site and also deliver the associated foundations, conduits, fibre and service connections required to any site.' ),
			array( 'modular_panel_3_text', "Modular Data Centres provide a controlled environment for servers and critical computing equipment, manufactured and fitted out before delivery. The intended IT load shapes the rack layout, power distribution, UPS and battery backup, and cooling requirements. Fire protection, security, monitoring and network connectivity are specified for the facility's operating requirements. At Embleton, clients can inspect their room and witness Factory Acceptance Testing before dispatch. The people who assembled it can investigate and resolve issues identified during testing, with final connections and commissioning completed after installation.", "Streamline Connect's Modular Data Centres are designed around each customer's computing and operational requirements. From compact edge facilities to larger modular deployments, solutions can be configured to suit the required capacity, environment and level of resilience. Each facility integrates the required racks, power distribution, UPS and battery backup, cooling, fire protection, security, monitoring and network connectivity into a complete modular solution. Designed to be rugged, reliable and resilient, our modular data centres can support applications in metropolitan, regional and remote environments. Manufacturing, integration and Factory Acceptance Testing are completed at our West Australian facility before delivery, helping reduce site works and simplify final installation and commissioning." ),
			array( 'modular_panel_4_text', 'Some projects require a different layout, size or configuration from a standard 10-, 20- or 40-foot module. Streamline designs Custom Modular Buildings around the equipment, people and operating conditions they need to accommodate. These can include grid-connected offices and amenities, control rooms, cable landing stations, workshops and specialist Defence facilities. Larger projects may require multiple connected modules. We work through the space, services, access and transport requirements before manufacture, so the finished building is configured for its intended use and destination.', 'Streamline Connect designs and manufactures Custom Modular Buildings around the people, equipment and operational requirements they need to support. Solutions can be based on standard 10-, 20- or 40-foot formats, larger custom modules, or multiple connected modules where additional space or functionality is required. Applications can include grid-connected offices and amenities, control rooms, cable landing stations, workshops, specialist Defence facilities and other operational buildings. We consider layout, services, equipment access, maintainability, transport and site conditions from the outset, so the completed facility is designed for how and where it will actually be used.' ),
			array( 'modular_panel_5_text', "Switchrooms and Electrical Rooms house the equipment used to receive, control and distribute electrical power across a site. Streamline designs these facilities around switchboards, motor control centres (MCCs), protection and control systems and associated electrical equipment. Cooling, fire protection, controls and cable management are specified according to the equipment's requirements, with space for inspection and servicing considered during design. On combined projects, our electrical and civil crews can also undertake the supporting infrastructure and coordinate the room's installation and site connections.", 'Switchrooms and Electrical Rooms provide a secure, controlled environment for the equipment used to receive, control and distribute electrical power across a site. Streamline Connect designs and manufactures these facilities around switchboards, motor control centres (MCCs), protection and control systems and associated electrical equipment. Each facility is configured around the equipment and operational requirements, including HVAC, fire protection, controls, cable management, access and maintenance clearances. Where required, Streamline Connect can also coordinate equipment integration, factory testing, delivery and installation, together with the supporting civil works and site service connections.' ),
			array( 'modular_embleton_text', "Before fabrication, our factory and site teams work through the module's layout, equipment requirements and connections at its destination. On combined projects, civil construction can progress while manufacturing continues at Embleton, with foundations and service connections prepared for the facility being produced. Factory inspections and testing provide an opportunity to investigate issues before dispatch. For Data Rooms, this includes Factory Acceptance Testing against the agreed requirements. Our teams coordinate transport and installation around site readiness, with final connections and commissioning completed at the destination.", "Streamline Connect's modular facilities are manufactured, fitted out and integrated at our Embleton facility in Western Australia. From the outset, we consider the internal layout, equipment interfaces, services, access, transport and the connections required at the final site. Where Streamline Connect is delivering the broader package, site preparation and civil works can progress in parallel with off-site manufacturing, including foundations, conduits and service connections. This helps reduce work on site and allows the facility to arrive ready for installation and final connection. Factory inspections and testing allow systems, equipment and interfaces to be verified before dispatch. For technical facilities such as Communication Equipment Rooms and Modular Data Centres, Factory Acceptance Testing can be completed against the agreed requirements before delivery. Streamline Connect then coordinates transport, installation, site connections, testing and commissioning to bring the completed facility into operation." ),
			array( 'modular_projects_intro', 'Explore the facilities Streamline has supplied for remote operations and critical infrastructure. See the requirements behind each project, what the manufacturing team delivered and how the finished facility was installed.', 'Explore modular facilities Streamline Connect has delivered for remote operations and critical infrastructure. See the customer requirement, the solution we developed, how it was manufactured and integrated, and how the completed facility was delivered and installed on site.' ),
			array( 'modular_projects_bar', 'View our projects.', 'Explore our projects.' ),
		);
		foreach ( $modular_rows as $row ) {
			slc_replace_saved_copy( $modular_id, $row[0], $row[1], $row[2] );
		}
	}

	if ( $leadership_id ) {
		$people = array(
			array( 'leadership_person_1_bio', 'meeting project requirements on site.', 'from mobilising crews and equipment to meeting on-site project requirements.' ),
			array( 'leadership_person_3_bio', 'among the disciplines he has coordinated.', 'including construction, technical installation, and commissioning.' ),
			array( 'leadership_person_4_bio', 'requirements that must be considered when planning, installing and commissioning', 'requirements to consider when planning, installing, and commissioning' ),
			array( 'leadership_person_7_bio', 'on-premise deployments', 'on-premises deployments' ),
		);
		foreach ( $people as $row ) {
			$current = (string) get_post_meta( $leadership_id, $row[0], true );
			$plain = slc_copy_plain( $current );
			if ( false === strpos( $plain, slc_copy_plain( $row[1] ) ) ) {
				continue;
			}
			update_field( $row[0], str_replace( $row[1], $row[2], $current ), $leadership_id );
		}
		slc_replace_saved_copy( $leadership_id, 'leadership_person_5_name', 'Graeme', 'Graeme Homer' );
		slc_replace_saved_copy( $leadership_id, 'leadership_person_5_role', '', 'Head of Modules' );
		slc_replace_saved_copy( $leadership_id, 'leadership_person_5_bio', '[Full name, title and biography pending]', "Graeme Homer has 20 years' experience across construction, electrical and communications operations and project management. He holds Project Management Professional (PMP) certification, a Certificate III in Electrotechnology, has completed the WAE200 Electrical Contractors Course and is accredited in photovoltaic and battery storage system design and installation. As Head of Modules, he oversees Streamline's modular manufacturing operations, including production, engineering and design coordination, procurement, commercial management, safety and quality. He also manages resources, client engagement and project delivery from concept through manufacture, testing and site handover." );
		slc_replace_saved_copy( $leadership_id, 'leadership_person_6_name', 'Antoinette', 'Antoinette Hinchley' );
		slc_replace_saved_copy( $leadership_id, 'leadership_person_6_role', '', 'Finance Manager' );
		slc_replace_saved_copy( $leadership_id, 'leadership_person_6_bio', '[Full name, title and biography pending]', "Antoinette Hinchley is a Chartered Accountant and Streamline's Finance Manager. She oversees the company's financial management and compliance, leading the finance team across budgeting, forecasting and financial reporting. Her responsibilities also include transactional records and payroll, alongside working with auditors and regulatory bodies. She oversees the financial processes that support Streamline's day-to-day operations and its reporting and compliance obligations." );
	}

	if ( $settings ) {
		slc_replace_saved_copy( $settings, 'footer_phone', '', '(08) 9303 9039' );
		slc_replace_saved_copy( $settings, 'footer_licence', '', 'Electrical Contractors License' );
		slc_replace_saved_copy( $settings, 'footer_licence_number', '', 'EC014858' );
	}

	update_option( 'slc_wip_text_copy', '1', false );
}
add_action( 'acf/init', 'slc_refresh_wip_text', 70 );

/**
 * Show the head office number in the footer.
 *
 * The saved number is replaced only while it is still the placeholder.
 * An empty field keeps using the theme fallback. Runs once.
 */
function slc_apply_footer_phone() {
	if ( '1' === get_option( 'slc_footer_phone_office' ) || ! function_exists( 'update_field' ) || ! function_exists( 'slc_replace_saved_copy' ) || ! function_exists( 'slc_settings_post_id' ) ) {
		return;
	}

	$settings = slc_settings_post_id();
	if ( ! $settings ) {
		return;
	}

	slc_replace_saved_copy( $settings, 'footer_phone', '+61 8 0000 0000', '(08) 9303 9039' );
	update_option( 'slc_footer_phone_office', '1', false );
}
add_action( 'acf/init', 'slc_apply_footer_phone', 71 );

/**
 * How We Deliver and Why Streamline are read from Global Sections.
 *
 * @param string $key Field name.
 * @return bool
 */
function slc_is_global_section( $key ) {
	$key = preg_replace( '/_(class|id)$/', '', (string) $key );

	if ( in_array( $key, array( 'why_heading', 'delivery_heading', 'delivery_intro', 'discuss_delivery_label' ), true ) ) {
		return true;
	}

	return 1 === preg_match( '/^(reason|stat|stage)_\d+_/', $key );
}

/**
 * The record that stores How We Deliver and Why Streamline.
 *
 * @return int
 */
function slc_global_sections_post_id() {
	$id = (int) get_option( 'slc_global_sections_id' );
	if ( $id && 'slc_settings' === get_post_type( $id ) ) {
		return $id;
	}

	$id = wp_insert_post(
		array(
			'post_type'   => 'slc_settings',
			'post_status' => 'publish',
			'post_title'  => 'Global sections',
		)
	);
	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}

	update_option( 'slc_global_sections_id', (int) $id, false );
	return (int) $id;
}

/**
 * Show the section reference pictures on every edit screen.
 */
function slc_section_preview_css() {
	echo '<style>.slc-global-preview .acf-label{margin-bottom:8px}.slc-global-preview .acf-label label{font-weight:600}.slc-global-preview img{display:block;width:100%;max-width:720px;height:auto;border:1px solid #d9dee5;background:#fff}</style>';
}

/**
 * Static picture at the top of a section tab.
 *
 * @param array<string, mixed> $field Field settings.
 * @return array<string, mixed>
 */
function slc_section_preview_field( $field ) {
	if ( empty( $field['key'] ) || 0 !== strpos( $field['key'], 'field_slc_preview_' ) ) {
		return $field;
	}

	$slug = substr( $field['key'], strlen( 'field_slc_preview_' ) );
	$path = get_theme_file_path( 'assets/images/admin/' . $slug . '.png' );
	if ( ! is_readable( $path ) ) {
		$field['message'] = '<p>' . esc_html__( 'Section screenshot is not available yet.', 'streamlineconnect' ) . '</p>';
		return $field;
	}

	$url = add_query_arg( 'v', (string) filemtime( $path ), get_theme_file_uri( 'assets/images/admin/' . $slug . '.png' ) );
	$field['label']   = __( 'Section Screenshot', 'streamlineconnect' );
	$field['message'] = '<img src="' . esc_url( $url ) . '" alt="' . esc_attr__( 'Section screenshot', 'streamlineconnect' ) . '">';

	return $field;
}

add_action( 'acf/init', 'slc_seed_global_sections', 50 );

/**
 * Field names edited under Global Sections.
 *
 * @return string[]
 */
function slc_global_section_fields() {
	$keys = array( 'why_heading', 'delivery_heading', 'delivery_intro', 'discuss_delivery_label' );
	foreach ( array( 'reason', 'stage' ) as $prefix ) {
		for ( $n = 1; $n <= 6; $n++ ) {
			foreach ( array( 'index', 'title', 'text' ) as $part ) {
				$keys[] = "{$prefix}_{$n}_{$part}";
			}
		}
	}
	for ( $n = 1; $n <= 5; $n++ ) {
		foreach ( array( 'prefix', 'figure', 'suffix', 'label' ) as $part ) {
			$keys[] = "stat_{$n}_{$part}";
		}
	}

	return $keys;
}

/**
 * Carry the Home copies of these blocks into Global Sections once.
 */
function slc_seed_global_sections() {
	if ( '1' === get_option( 'slc_global_sections_copied' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$global = slc_global_sections_post_id();
	$front  = (int) get_option( 'page_on_front' );
	if ( ! $global || ! $front ) {
		return;
	}

	foreach ( slc_global_section_fields() as $key ) {
		$current = get_post_meta( $global, $key, true );
		if ( is_string( $current ) && '' !== trim( wp_strip_all_tags( $current ) ) ) {
			continue;
		}
		$saved = get_post_meta( $front, $key, true );
		if ( ! is_string( $saved ) || '' === trim( wp_strip_all_tags( $saved ) ) ) {
			continue;
		}
		update_field( $key, $saved, $global );
	}

	update_option( 'slc_global_sections_copied', '1', false );
}

/**
 * Dashboard → Global Sections.
 */
function slc_global_sections_menu() {
	add_menu_page(
		__( 'Global Sections', 'streamlineconnect' ),
		__( 'Global Sections', 'streamlineconnect' ),
		'edit_theme_options',
		'slc-global-sections',
		'slc_render_global_sections',
		'dashicons-layout',
		58
	);
}

/**
 * How We Deliver and Why Streamline editor.
 */
function slc_render_global_sections() {
	if ( ! function_exists( 'acf_form' ) ) {
		echo '<div class="wrap"><h1>' . esc_html__( 'Global Sections', 'streamlineconnect' ) . '</h1><p>' . esc_html__( 'Advanced Custom Fields needs to be active.', 'streamlineconnect' ) . '</p></div>';
		return;
	}

	echo '<div class="wrap">';
	echo '<h1>' . esc_html__( 'Global Sections', 'streamlineconnect' ) . '</h1>';
	echo '<p>' . esc_html__( 'How We Deliver and Why Streamline are shared by every page that shows them. Each tab starts with a reference picture of that section. The picture does not change when you save.', 'streamlineconnect' ) . '</p>';
	acf_form(
		array(
			'post_id'         => slc_global_sections_post_id(),
			'field_groups'    => array( 'group_slc_global_sections' ),
			'submit_value'    => __( 'Save global sections', 'streamlineconnect' ),
			'updated_message' => __( 'Global sections saved.', 'streamlineconnect' ),
		)
	);
	echo '</div>';
}

/**
 * @param array<string, string> $mimes Mime types.
 * @return array<string, string>
 */
function slc_allow_svg_upload( $mimes ) {
	$mimes['svg'] = 'image/svg+xml';
	return $mimes;
}

/**
 * @param array<string, string> $data     File data.
 * @param string                $file     File path.
 * @param string                $filename File name.
 * @param array<string, string> $mimes    Mime types.
 * @return array<string, string>
 */
function slc_allow_svg_filetype( $data, $file, $filename, $mimes ) {
	unset( $file, $mimes );
	if ( 'svg' === strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) ) ) {
		$data['ext']  = 'svg';
		$data['type'] = 'image/svg+xml';
	}
	return $data;
}

/**
 * Copy a theme asset into the media library once.
 *
 * @param string $relative Path under assets/.
 * @param string $title    Attachment title.
 * @return int
 */
function slc_import_theme_asset( $relative, $title ) {
	$found = get_posts(
		array(
			'post_type'      => 'attachment',
			'post_status'    => 'inherit',
			'posts_per_page' => 1,
			'meta_key'       => '_slc_theme_asset',
			'meta_value'     => $relative,
			'fields'         => 'ids',
		)
	);
	if ( $found ) {
		return (int) $found[0];
	}

	$path = get_theme_file_path( 'assets/' . ltrim( $relative, '/' ) );
	if ( ! is_readable( $path ) ) {
		return 0;
	}

	$uploaded = wp_upload_bits( basename( $path ), null, file_get_contents( $path ) );
	if ( ! empty( $uploaded['error'] ) ) {
		return 0;
	}

	$filetype = wp_check_filetype( basename( $path ), null );
	$id       = wp_insert_attachment(
		array(
			'post_mime_type' => $filetype['type'] ? $filetype['type'] : 'image/svg+xml',
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$uploaded['file']
	);
	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}

	update_post_meta( $id, '_slc_theme_asset', $relative );
	return (int) $id;
}

/**
 * Put the shared theme images into their fields when those fields are empty.
 */
function slc_seed_theme_logos() {
	if ( ! function_exists( 'update_field' ) ) {
		return;
	}

	$settings = slc_settings_post_id();
	if ( ! $settings ) {
		return;
	}

	$assets = array(
		'header_logo'                 => array( 'images/logo.svg', 'Streamline Connect logo' ),
		'footer_logo'                 => array( 'images/logo-footer.svg', 'Streamline Connect footer logo' ),
		'iso_9001'                    => array( 'images/iso-9001.png', 'ISO 9001 mark' ),
		'iso_45001'                   => array( 'images/iso-45001.png', 'ISO 45001 mark' ),
		'iso_14001'                   => array( 'images/iso-14001.png', 'ISO 14001 mark' ),
		'menu_products_feature_image' => array( 'images/products/menu-zer.png', 'Products menu, Zero Emission Room' ),
	);

	foreach ( $assets as $field => $asset ) {
		$current = get_field( $field, $settings );
		if ( slc_attachment_exists( slc_attachment_id( $current ) ) ) {
			continue;
		}
		$id = slc_import_theme_asset( $asset[0], $asset[1] );
		if ( $id ) {
			update_field( $field, $id, $settings );
		}
	}
}

/**
 * Put each Home client mark into its logo field when that field is empty.
 */
function slc_seed_client_logos() {
	if ( ! function_exists( 'update_field' ) || ! function_exists( 'slc_clients' ) || ! function_exists( 'slc_home_page_id' ) ) {
		return;
	}

	$home = slc_home_page_id();
	if ( ! $home ) {
		return;
	}

	foreach ( slc_clients() as $client ) {
		$current = get_field( $client['field'], $home );
		if ( slc_attachment_exists( slc_attachment_id( $current ) ) ) {
			continue;
		}
		$id = slc_import_theme_asset( $client['file'], $client['name'] . ' logo' );
		if ( $id ) {
			update_field( $client['field'], $id, $home );
		}
	}
}

/**
 * Put each later Home hero photograph into its own field when that field is empty.
 */
function slc_seed_hero_slides() {
	if ( ! function_exists( 'update_field' ) || ! function_exists( 'slc_home_page_id' ) ) {
		return;
	}

	$home = slc_home_page_id();
	if ( ! $home ) {
		return;
	}

	$slides = array(
		'hero_image_2' => array( 'images/home/hero-02.jpg', 'Home hero, Zero Emission Rooms outside the shed' ),
		'hero_image_3' => array( 'images/home/hero-03.jpg', 'Home hero, MAN truck carrying a modular room' ),
		'hero_image_4' => array( 'images/home/hero-04.jpg', 'Home hero, ute beside a street cabinet' ),
		'hero_image_5' => array( 'images/home/hero-05.jpg', 'Home hero, inside an equipment room' ),
	);

	foreach ( $slides as $field => $asset ) {
		$current = get_field( $field, $home );
		if ( slc_attachment_exists( slc_attachment_id( $current ) ) ) {
			continue;
		}
		$id = slc_import_theme_asset( $asset[0], $asset[1] );
		if ( $id ) {
			update_field( $field, $id, $home );
		}
	}
}

/**
 * Dashboard menu, directly above Global Sections.
 */
function slc_theme_settings_menu() {
	add_menu_page(
		__( 'Theme settings', 'streamlineconnect' ),
		__( 'Theme settings', 'streamlineconnect' ),
		'edit_theme_options',
		'slc-theme-settings',
		'slc_render_theme_settings',
		'dashicons-admin-customizer',
		57
	);
}

/**
 * ACF has to prepare the form before the page is printed.
 */
function slc_theme_settings_form_head() {
	if ( function_exists( 'acf_form_head' ) ) {
		acf_form_head();
	}
}

/**
 * Header and footer editor.
 */
function slc_render_theme_settings() {
	if ( ! function_exists( 'acf_form' ) ) {
		echo '<div class="wrap"><h1>' . esc_html__( 'Theme settings', 'streamlineconnect' ) . '</h1><p>' . esc_html__( 'Advanced Custom Fields needs to be active.', 'streamlineconnect' ) . '</p></div>';
		return;
	}

	$settings = slc_settings_post_id();
	echo '<div class="wrap">';
	echo '<h1>' . esc_html__( 'Theme settings', 'streamlineconnect' ) . '</h1>';
	echo '<p>' . esc_html__( 'The header and footer are shared by every page.', 'streamlineconnect' ) . '</p>';
	acf_form(
		array(
			'post_id'         => $settings,
			'field_groups'    => array( 'group_slc_theme_settings' ),
			'submit_value'    => __( 'Save theme settings', 'streamlineconnect' ),
			'updated_message' => __( 'Theme settings saved.', 'streamlineconnect' ),
		)
	);
	echo '</div>';
}
