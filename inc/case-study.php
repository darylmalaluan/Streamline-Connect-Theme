<?php
/**
 * Project case study template, fields, and the Western Turner sample page.
 *
 * Copy defaults follow the Streamline Connect case study template. Approved
 * project details replace those prompts in the field editor.
 *
 * @package StreamlineConnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'slc_register_project_type', 5 );
add_action( 'init', 'slc_grant_project_caps', 15 );
add_filter( 'register_taxonomy_args', 'slc_project_category_capabilities', 10, 2 );
add_action( 'init', 'slc_flush_project_rewrites', 99 );
add_action( 'acf/init', 'slc_register_project_taxonomy', 5 );
add_action( 'acf/init', 'slc_register_capability_taxonomy', 5 );
add_action( 'init', 'slc_seed_project_categories', 20 );
add_action( 'init', 'slc_seed_capabilities', 20 );
add_action( 'init', 'slc_move_categories_to_industry', 25 );
add_action( 'init', 'slc_migrate_project_posts', 30 );
add_action( 'acf/init', 'slc_seed_project_detail_images', 40 );
add_action( 'template_redirect', 'slc_redirect_legacy_project_url' );
add_action( 'template_redirect', 'slc_limit_project_editor_pages', 1 );
add_action( 'admin_bar_menu', 'slc_trim_project_editor_toolbar', 99999 );
add_action( 'pre_get_posts', 'slc_limit_project_editor_media_query' );
add_filter( 'ajax_query_attachments_args', 'slc_limit_project_editor_media_ajax' );
add_filter( 'wp_count_attachments', 'slc_project_editor_attachment_counts', 10, 2 );
add_filter( 'media_library_months_with_files', 'slc_project_editor_media_months' );
add_filter( 'rest_attachment_query', 'slc_limit_project_editor_rest_media' );
add_action( 'admin_init', 'slc_block_project_editor_attachment_screen' );
add_action( 'wp_ajax_get_attachment', 'slc_block_project_editor_foreign_attachment', 0 );
add_filter( 'map_meta_cap', 'slc_project_editor_attachment_caps', 10, 4 );
add_filter( 'manage_project_posts_columns', 'slc_project_featured_column' );
add_action( 'manage_project_posts_custom_column', 'slc_project_featured_column_content', 10, 2 );
add_action( 'admin_enqueue_scripts', 'slc_project_featured_assets' );
add_action( 'admin_post_slc_toggle_project_featured', 'slc_toggle_project_featured' );
add_action( 'wp_ajax_slc_toggle_project_featured', 'slc_toggle_project_featured' );

/**
 * The header and footer stay visible, except on the under-construction page.
 *
 * @return bool
 */
function slc_project_chrome_hidden() {
	return function_exists( 'slc_is_under_construction_page' ) && slc_is_under_construction_page();
}

/**
 * Temporary. The shared enquiry band is visible with the header and footer.
 * Set this back to true to hide the band again.
 *
 * @return bool
 */
function slc_project_enquiry_hidden() {
	return false;
}

/**
 * A Project Editor who is not also an administrator.
 *
 * @return bool
 */
function slc_is_project_editor_user() {
	if ( ! is_user_logged_in() || current_user_can( 'manage_options' ) ) {
		return false;
	}

	$user = wp_get_current_user();
	return in_array( 'project_editor', (array) $user->roles, true );
}

/**
 * Keep a Project Editor off the homepage and the Projects listing.
 */
function slc_limit_project_editor_pages() {
	if ( is_admin() || wp_doing_ajax() || ! slc_is_project_editor_user() ) {
		return;
	}

	$projects = function_exists( 'slc_is_projects_page' ) && slc_is_projects_page();
	if ( ! is_front_page() && ! $projects ) {
		return;
	}

	wp_safe_redirect( admin_url( 'edit.php?post_type=project' ) );
	exit;
}

/**
 * Keep a Project Editor inside Projects from the top bar.
 *
 * The Streamline logo keeps its name. Visit Site, search, and New are removed.
 *
 * @param WP_Admin_Bar $bar Admin bar.
 */
function slc_trim_project_editor_toolbar( $bar ) {
	if ( ! slc_is_project_editor_user() ) {
		return;
	}

	$bar->remove_node( 'view-site' );
	$bar->remove_node( 'search' );
	$bar->remove_node( 'command-palette' );
	$bar->remove_node( 'new-content' );
}

/**
 * User ids for Project Editor accounts. Administrator accounts are left out.
 *
 * @return int[]
 */
function slc_project_editor_media_author_ids() {
	static $ids = null;
	if ( null !== $ids ) {
		return $ids;
	}

	$ids   = array();
	$users = get_users(
		array(
			'role'   => 'project_editor',
			'fields' => array( 'ID' ),
		)
	);
	foreach ( $users as $user ) {
		if ( user_can( $user->ID, 'manage_options' ) ) {
			continue;
		}
		$ids[] = (int) $user->ID;
	}

	return $ids;
}

/**
 * Whether this file was uploaded by a Project Editor account.
 *
 * @param WP_Post $post Attachment.
 * @return bool
 */
function slc_project_editor_uploaded_attachment( $post ) {
	return in_array( (int) $post->post_author, slc_project_editor_media_author_ids(), true );
}

/**
 * Let a Project Editor open and delete files uploaded by that role.
 *
 * @param string[] $caps    Required capabilities.
 * @param string   $cap     Capability being checked.
 * @param int      $user_id User id.
 * @param mixed[]  $args    Extra arguments, starting with the attachment id.
 * @return string[]
 */
function slc_project_editor_attachment_caps( $caps, $cap, $user_id, $args ) {
	if ( ! in_array( $cap, array( 'edit_post', 'delete_post', 'read_post' ), true ) || empty( $args[0] ) ) {
		return $caps;
	}

	$post = get_post( $args[0] );
	if ( ! $post || 'attachment' !== $post->post_type ) {
		return $caps;
	}

	$user = get_userdata( $user_id );
	if ( ! $user || ! in_array( 'project_editor', (array) $user->roles, true ) || user_can( $user, 'manage_options' ) ) {
		return $caps;
	}

	if ( ! slc_project_editor_uploaded_attachment( $post ) ) {
		return array( 'do_not_allow' );
	}

	return array( 'upload_files' );
}

/**
 * Media library lists show files uploaded by the Project Editor role.
 *
 * @param WP_Query $query Attachment query.
 */
function slc_limit_project_editor_media_query( $query ) {
	if ( ! is_admin() || ! slc_is_project_editor_user() ) {
		return;
	}

	$types = (array) $query->get( 'post_type' );
	if ( ! in_array( 'attachment', $types, true ) ) {
		return;
	}

	if ( $query->get( 'p' ) || $query->get( 'attachment_id' ) ) {
		return;
	}

	$ids = slc_project_editor_media_author_ids();
	$query->set( 'author', '' );
	$query->set( 'author__in', $ids ? $ids : array( 0 ) );
}

/**
 * The media picker uses the same author limit.
 *
 * @param array<string, mixed> $query Attachment query args.
 * @return array<string, mixed>
 */
function slc_limit_project_editor_media_ajax( $query ) {
	if ( ! slc_is_project_editor_user() ) {
		return $query;
	}

	$ids = slc_project_editor_media_author_ids();
	unset( $query['author'] );
	$query['author__in'] = $ids ? $ids : array( 0 );

	return $query;
}

/**
 * Attachment counts follow the files this role can see.
 *
 * @param stdClass        $counts    Counts by mime type.
 * @param string|string[] $mime_type Mime filter.
 * @return stdClass
 */
function slc_project_editor_attachment_counts( $counts, $mime_type ) {
	if ( ! slc_is_project_editor_user() ) {
		return $counts;
	}

	global $wpdb;

	$ids        = slc_project_editor_media_author_ids();
	$author_sql = $ids ? 'AND post_author IN (' . implode( ',', array_map( 'intval', $ids ) ) . ')' : 'AND 1=0';
	$and        = wp_post_mime_type_where( $mime_type );
	$rows       = $wpdb->get_results( "SELECT post_mime_type, COUNT(*) AS num_posts FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_status != 'trash' {$and} {$author_sql} GROUP BY post_mime_type", ARRAY_A );
	$fresh      = array();
	foreach ( (array) $rows as $row ) {
		$fresh[ $row['post_mime_type'] ] = $row['num_posts'];
	}
	$fresh['trash'] = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_type = 'attachment' AND post_status = 'trash' {$and} {$author_sql}" );

	return (object) $fresh;
}

/**
 * Month filter lists only months with Project Editor uploads.
 *
 * @param stdClass[]|null $months Default month list.
 * @return stdClass[]|null
 */
function slc_project_editor_media_months( $months ) {
	if ( ! slc_is_project_editor_user() ) {
		return $months;
	}

	global $wpdb;

	$ids = slc_project_editor_media_author_ids();
	if ( ! $ids ) {
		return array();
	}

	$in = implode( ',', array_map( 'intval', $ids ) );

	return $wpdb->get_results(
		"SELECT DISTINCT YEAR( post_date ) AS year, MONTH( post_date ) AS month
		FROM {$wpdb->posts}
		WHERE post_type = 'attachment' AND post_author IN ({$in})
		ORDER BY post_date DESC"
	);
}

/**
 * REST media queries use the same author limit.
 *
 * @param array<string, mixed> $args Query args.
 * @return array<string, mixed>
 */
function slc_limit_project_editor_rest_media( $args ) {
	if ( ! slc_is_project_editor_user() ) {
		return $args;
	}

	$ids = slc_project_editor_media_author_ids();
	unset( $args['author'] );
	$args['author__in'] = $ids ? $ids : array( 0 );

	return $args;
}

/**
 * Send a Project Editor away from a file uploaded by someone else.
 */
function slc_block_project_editor_attachment_screen() {
	if ( wp_doing_ajax() || ! slc_is_project_editor_user() ) {
		return;
	}

	global $pagenow;
	if ( ! in_array( $pagenow, array( 'post.php', 'upload.php' ), true ) ) {
		return;
	}

	$id = isset( $_GET['post'] ) ? absint( wp_unslash( $_GET['post'] ) ) : 0;
	if ( ! $id && isset( $_GET['item'] ) ) {
		$id = absint( wp_unslash( $_GET['item'] ) );
	}
	if ( ! $id ) {
		return;
	}

	$post = get_post( $id );
	if ( ! $post || 'attachment' !== $post->post_type || slc_project_editor_uploaded_attachment( $post ) ) {
		return;
	}

	wp_safe_redirect( admin_url( 'upload.php' ) );
	exit;
}

/**
 * The attachment modal cannot open a file uploaded outside this role.
 */
function slc_block_project_editor_foreign_attachment() {
	if ( ! slc_is_project_editor_user() ) {
		return;
	}

	$id   = isset( $_REQUEST['id'] ) ? absint( wp_unslash( $_REQUEST['id'] ) ) : 0;
	$post = $id ? get_post( $id ) : null;
	if ( $post && 'attachment' === $post->post_type && slc_project_editor_uploaded_attachment( $post ) ) {
		return;
	}

	wp_send_json_error();
}

/**
 * Projects can be added, edited, and deleted from the admin.
 * Singles live at /project/name/ so they do not collide with the Projects page or Industries.
 */
function slc_register_project_type() {
	register_post_type(
		'project',
		array(
			'labels'              => array(
				'name'               => __( 'Projects', 'streamlineconnect' ),
				'singular_name'      => __( 'Project', 'streamlineconnect' ),
				'menu_name'          => __( 'Projects', 'streamlineconnect' ),
				'add_new'            => __( 'Add New', 'streamlineconnect' ),
				'add_new_item'       => __( 'Add New Project', 'streamlineconnect' ),
				'edit_item'          => __( 'Edit Project', 'streamlineconnect' ),
				'new_item'           => __( 'New Project', 'streamlineconnect' ),
				'view_item'          => __( 'View Project', 'streamlineconnect' ),
				'search_items'       => __( 'Search Projects', 'streamlineconnect' ),
				'not_found'          => __( 'No projects found.', 'streamlineconnect' ),
				'not_found_in_trash' => __( 'No projects found in Trash.', 'streamlineconnect' ),
				'all_items'          => __( 'All Projects', 'streamlineconnect' ),
			),
			'public'              => true,
			'show_ui'             => true,
			'show_in_menu'        => true,
			'show_in_rest'        => false,
			'menu_position'       => 21,
			'menu_icon'           => 'dashicons-portfolio',
			'capability_type'     => array( 'project', 'projects' ),
			'map_meta_cap'        => true,
			'hierarchical'        => false,
			'supports'            => array( 'title' ),
			'has_archive'         => false,
			'rewrite'             => array(
				'slug'       => 'project',
				'with_front' => false,
			),
			'query_var'           => true,
			'exclude_from_search' => false,
			'publicly_queryable'  => true,
		)
	);
}

/**
 * Let a Project Editor manage Industry and Capability without opening Posts or Pages.
 *
 * @param array<string, mixed> $args     Taxonomy arguments.
 * @param string               $taxonomy Taxonomy name.
 * @return array<string, mixed>
 */
function slc_project_category_capabilities( $args, $taxonomy ) {
	if ( ! in_array( $taxonomy, array( 'industry', 'project_category', 'capability' ), true ) ) {
		return $args;
	}

	$args['capabilities'] = array(
		'manage_terms' => 'edit_projects',
		'edit_terms'   => 'edit_projects',
		'delete_terms' => 'edit_projects',
		'assign_terms' => 'edit_projects',
	);

	return $args;
}

/**
 * Primitive capabilities for the project type.
 *
 * @return string[]
 */
function slc_project_capabilities() {
	$type = get_post_type_object( 'project' );
	if ( ! $type || empty( $type->cap ) ) {
		return array();
	}

	$caps = array();
	foreach ( (array) $type->cap as $key => $cap ) {
		if ( in_array( $key, array( 'edit_post', 'read_post', 'delete_post' ), true ) ) {
			continue;
		}
		$caps[] = (string) $cap;
	}

	return array_values( array_unique( $caps ) );
}

/**
 * Keep administrators on Projects, and give the Project Editor role only those permissions.
 */
function slc_grant_project_caps() {
	$caps = slc_project_capabilities();
	if ( ! $caps ) {
		return;
	}

	$admin = get_role( 'administrator' );
	if ( $admin ) {
		foreach ( $caps as $cap ) {
			if ( ! $admin->has_cap( $cap ) ) {
				$admin->add_cap( $cap );
			}
		}
	}

	if ( is_user_logged_in() ) {
		wp_get_current_user()->get_role_caps();
	}

	if ( '1' === get_option( 'slc_project_editor_caps' ) ) {
		return;
	}

	$editor = get_role( 'project_editor' );
	if ( ! $editor ) {
		return;
	}

	foreach ( array_keys( $editor->capabilities ) as $cap ) {
		$editor->remove_cap( $cap );
	}

	foreach ( array_merge( array( 'read', 'upload_files' ), $caps ) as $cap ) {
		$editor->add_cap( $cap );
	}

	update_option( 'slc_project_editor_caps', '1', false );

	if ( is_user_logged_in() ) {
		wp_get_current_user()->get_role_caps();
	}
}

/**
 * Restore /project/name/ when the saved rewrite rules predate the project type.
 */
function slc_flush_project_rewrites() {
	$rules = get_option( 'rewrite_rules' );
	if ( is_array( $rules ) && isset( $rules['project/([^/]+)(?:/([0-9]+))?/?$'] ) ) {
		return;
	}

	flush_rewrite_rules( false );
}

/**
 * Industry taxonomy for projects. Hierarchical, like post categories.
 * The project editor assigns terms through the Industry field.
 *
 * @return array<string, mixed>
 */
function slc_project_category_taxonomy() {
	return array(
		'key'                    => 'taxonomy_slc_project_category',
		'title'                  => 'Industry',
		'menu_order'             => 0,
		'active'                 => true,
		'taxonomy'               => 'industry',
		'object_type'            => array( 'project' ),
		'advanced_configuration' => 1,
		'labels'                 => array(
			'name'                       => 'Industries',
			'singular_name'              => 'Industry',
			'menu_name'                  => 'Industry',
			'all_items'                  => 'All Industries',
			'edit_item'                  => 'Edit Industry',
			'view_item'                  => 'View Industry',
			'update_item'                => 'Update Industry',
			'add_new_item'               => 'Add New Industry',
			'new_item_name'              => 'New Industry Name',
			'parent_item'                => 'Parent Industry',
			'parent_item_colon'          => 'Parent Industry:',
			'search_items'               => 'Search Industries',
			'not_found'                  => 'No industries found.',
			'no_terms'                   => 'No industries',
			'filter_by_item'             => 'Filter by industry',
			'back_to_items'              => '← Go to industries',
		),
		'description'            => '',
		'public'                 => true,
		'publicly_queryable'     => true,
		'hierarchical'           => true,
		'show_ui'                => true,
		'show_in_menu'           => true,
		'show_in_nav_menus'      => true,
		'show_in_rest'           => false,
		'show_admin_column'      => true,
		'meta_box'               => 'disabled',
		'rewrite'                => array(
			'permalink_rewrite'    => 'custom_permalink',
			'slug'                 => 'industry',
			'with_front'           => false,
			'rewrite_hierarchical' => true,
		),
		'query_var'              => 'taxonomy_key',
	);
}

/**
 * Import the project category taxonomy before ACF registers taxonomies.
 */
function slc_register_project_taxonomy() {
	if ( ! function_exists( 'acf_import_taxonomy' ) || ! function_exists( 'acf_get_taxonomy' ) ) {
		return;
	}

	$existing = acf_get_taxonomy( 'taxonomy_slc_project_category' );
	$existing = is_array( $existing ) ? $existing : array();
	if ( '1' === get_option( 'slc_industry_taxonomy' ) && ! empty( $existing['ID'] ) && 'industry' === ( $existing['taxonomy'] ?? '' ) ) {
		return;
	}

	$taxonomy = slc_project_category_taxonomy();
	if ( ! empty( $existing['ID'] ) ) {
		$taxonomy['ID'] = (int) $existing['ID'];
	}
	acf_import_taxonomy( $taxonomy );
}

/**
 * Move Project Category terms onto Industry. Term ids stay, so project assignments stay.
 */
function slc_move_categories_to_industry() {
	if ( '1' === get_option( 'slc_industry_taxonomy' ) || ! taxonomy_exists( 'industry' ) ) {
		return;
	}

	global $wpdb;
	$wpdb->update(
		$wpdb->term_taxonomy,
		array( 'taxonomy' => 'industry' ),
		array( 'taxonomy' => 'project_category' ),
		array( '%s' ),
		array( '%s' )
	);

	$terms = get_terms(
		array(
			'taxonomy'   => 'industry',
			'hide_empty' => false,
		)
	);
	if ( is_array( $terms ) ) {
		foreach ( $terms as $term ) {
			if ( $term instanceof WP_Term ) {
				clean_term_cache( $term->term_id, 'industry' );
			}
		}
	}

	update_option( 'slc_industry_taxonomy', '1', false );
	flush_rewrite_rules( false );
}

/**
 * Starter categories from the case study industry list, added once.
 */
function slc_seed_project_categories() {
	if ( '1' === get_option( 'slc_project_categories_seeded' ) || ! taxonomy_exists( 'industry' ) ) {
		return;
	}

	$names = array( 'Government', 'Energy', 'Telecommunications', 'Resources', 'Infrastructure' );
	foreach ( $names as $name ) {
		if ( ! term_exists( $name, 'industry' ) ) {
			wp_insert_term( $name, 'industry' );
		}
	}

	update_option( 'slc_project_categories_seeded', '1', false );
	flush_rewrite_rules( false );
}

/**
 * Capability taxonomy for projects. Hierarchical, like Industry.
 *
 * @return array<string, mixed>
 */
function slc_capability_taxonomy() {
	return array(
		'key'                    => 'taxonomy_slc_capability',
		'title'                  => 'Capability',
		'menu_order'             => 1,
		'active'                 => true,
		'taxonomy'               => 'capability',
		'object_type'            => array( 'project' ),
		'advanced_configuration' => 1,
		'labels'                 => array(
			'name'                       => 'Capabilities',
			'singular_name'              => 'Capability',
			'menu_name'                  => 'Capability',
			'all_items'                  => 'All Capabilities',
			'edit_item'                  => 'Edit Capability',
			'view_item'                  => 'View Capability',
			'update_item'                => 'Update Capability',
			'add_new_item'               => 'Add New Capability',
			'new_item_name'              => 'New Capability Name',
			'parent_item'                => 'Parent Capability',
			'parent_item_colon'          => 'Parent Capability:',
			'search_items'               => 'Search Capabilities',
			'not_found'                  => 'No capabilities found.',
			'no_terms'                   => 'No capabilities',
			'filter_by_item'             => 'Filter by capability',
			'back_to_items'              => '← Go to capabilities',
		),
		'description'            => '',
		'public'                 => true,
		'publicly_queryable'     => true,
		'hierarchical'           => true,
		'show_ui'                => true,
		'show_in_menu'           => true,
		'show_in_nav_menus'      => true,
		'show_in_rest'           => false,
		'show_admin_column'      => true,
		'meta_box'               => 'disabled',
		'rewrite'                => array(
			'permalink_rewrite'    => 'custom_permalink',
			'slug'                 => 'capability',
			'with_front'           => false,
			'rewrite_hierarchical' => true,
		),
		'query_var'              => 'taxonomy_key',
	);
}

/**
 * Import the Capability taxonomy before ACF registers taxonomies.
 */
function slc_register_capability_taxonomy() {
	if ( ! function_exists( 'acf_import_taxonomy' ) || ! function_exists( 'acf_get_taxonomy' ) ) {
		return;
	}

	$existing = acf_get_taxonomy( 'taxonomy_slc_capability' );
	$existing = is_array( $existing ) ? $existing : array();
	if ( ! empty( $existing['ID'] ) && 'capability' === ( $existing['taxonomy'] ?? '' ) ) {
		return;
	}

	$taxonomy = slc_capability_taxonomy();
	if ( ! empty( $existing['ID'] ) ) {
		$taxonomy['ID'] = (int) $existing['ID'];
	}
	acf_import_taxonomy( $taxonomy );
}

/**
 * The capabilities, in menu order.
 *
 * @return string[]
 */
function slc_capability_names() {
	return array( 'Communications Infrastructure', 'Power & Energy', 'Modular Infrastructure', 'Data Rooms' );
}

/**
 * Add the capabilities once, and keep a typed value when it matches one.
 */
function slc_seed_capabilities() {
	if ( ! taxonomy_exists( 'capability' ) ) {
		return;
	}

	global $wpdb;
	$renamed = $wpdb->update(
		$wpdb->terms,
		array( 'name' => 'Power & Energy' ),
		array( 'name' => 'Power &amp; Energy' ),
		array( '%s' ),
		array( '%s' )
	);
	if ( $renamed ) {
		$power = get_term_by( 'name', 'Power & Energy', 'capability' );
		if ( $power instanceof WP_Term ) {
			clean_term_cache( $power->term_id, 'capability' );
		}
	}

	foreach ( slc_capability_names() as $name ) {
		if ( ! term_exists( $name, 'capability' ) ) {
			wp_insert_term( $name, 'capability' );
		}
	}

	if ( '1' === get_option( 'slc_capability_terms' ) ) {
		return;
	}

	$projects = get_posts(
		array(
			'post_type'      => 'project',
			'post_status'    => 'any',
			'posts_per_page' => -1,
		)
	);
	foreach ( $projects as $project ) {
		$saved = get_post_meta( $project->ID, 'case_capability', true );
		if ( ! is_string( $saved ) || '' === trim( $saved ) || is_numeric( $saved ) ) {
			continue;
		}
		$match = '';
		$plain = strtolower( trim( wp_strip_all_tags( $saved ) ) );
		foreach ( slc_capability_names() as $name ) {
			if ( strtolower( $name ) === $plain || false !== strpos( $plain, strtolower( strtok( $name, ' ' ) ) ) ) {
				$match = $name;
				break;
			}
		}
		if ( '' === $match ) {
			continue;
		}
		$term = get_term_by( 'name', $match, 'capability' );
		if ( $term instanceof WP_Term ) {
			wp_set_object_terms( $project->ID, array( (int) $term->term_id ), 'capability', false );
		}
		delete_post_meta( $project->ID, 'case_capability' );
		delete_post_meta( $project->ID, '_case_capability' );
	}

	update_option( 'slc_capability_terms', '1', false );
	flush_rewrite_rules( false );
}

/**
 * Capabilities assigned to a project, in the taxonomy order.
 *
 * @param int $post_id Project id.
 * @return string[]
 */
function slc_project_capability_names( $post_id ) {
	if ( ! taxonomy_exists( 'capability' ) ) {
		return array();
	}

	$terms = get_the_terms( (int) $post_id, 'capability' );
	if ( ! is_array( $terms ) ) {
		return array();
	}

	$have = array();
	foreach ( $terms as $term ) {
		if ( $term instanceof WP_Term ) {
			$have[] = $term->name;
		}
	}

	$names = array();
	foreach ( slc_capability_names() as $name ) {
		if ( in_array( $name, $have, true ) ) {
			$names[] = $name;
		}
	}
	foreach ( $have as $name ) {
		if ( ! in_array( $name, $names, true ) ) {
			$names[] = $name;
		}
	}

	return $names;
}

/**
 * Categories assigned to a project.
 *
 * @param int $post_id Project id.
 * @return WP_Term[]
 */
function slc_project_categories( $post_id ) {
	if ( ! taxonomy_exists( 'industry' ) ) {
		return array();
	}

	$terms = get_the_terms( (int) $post_id, 'industry' );
	if ( ! is_array( $terms ) ) {
		return array();
	}

	return $terms;
}

/**
 * Whether a project is marked featured.
 *
 * @param int $post_id Project id.
 * @return bool
 */
function slc_project_is_featured( $post_id ) {
	return '1' === (string) get_post_meta( (int) $post_id, 'case_featured', true );
}

/**
 * Saved project copy, with the editor prompts left out.
 *
 * @param int    $post_id Project id.
 * @param string $key     Field name.
 * @return string
 */
function slc_project_public_text( $post_id, $key ) {
	if ( ! function_exists( 'get_field' ) ) {
		return '';
	}

	$value = get_field( $key, $post_id );
	if ( ! is_string( $value ) ) {
		return '';
	}

	$text = trim( wp_strip_all_tags( $value ) );
	if ( '' === $text ) {
		return '';
	}

	$prompts = array(
		'company name',
		'project location',
		'lorem ipsum',
		'briefly explain who the client is',
	);
	$check = strtolower( $text );
	foreach ( $prompts as $prompt ) {
		if ( 0 === strpos( $check, $prompt ) ) {
			return '';
		}
	}

	return $text;
}

/**
 * Comparable capability label. Ampersands and encoded names match.
 *
 * @param string $name Capability name.
 * @return string
 */
function slc_featured_capability_key( $name ) {
	$key = html_entity_decode( (string) $name, ENT_QUOTES, 'UTF-8' );
	$key = str_replace( '&', 'and', $key );
	$key = strtolower( $key );
	$key = preg_replace( '/[^a-z0-9]+/', ' ', $key );

	return trim( (string) $key );
}

/**
 * Capability term used to limit a Related projects section.
 *
 * @param string $capability Capability name.
 * @return WP_Term|null
 */
function slc_featured_capability_term( $capability ) {
	if ( ! is_string( $capability ) || '' === trim( $capability ) || ! taxonomy_exists( 'capability' ) ) {
		return null;
	}

	$name = trim( $capability );
	$term = get_term_by( 'slug', sanitize_title( $name ), 'capability' );
	if ( $term instanceof WP_Term ) {
		return $term;
	}

	$wanted = slc_featured_capability_key( $name );
	$terms  = get_terms(
		array(
			'taxonomy'   => 'capability',
			'hide_empty' => false,
		)
	);
	if ( ! is_array( $terms ) ) {
		return null;
	}
	foreach ( $terms as $candidate ) {
		if ( $candidate instanceof WP_Term && slc_featured_capability_key( $candidate->name ) === $wanted ) {
			return $candidate;
		}
	}

	return null;
}

/**
 * Published projects marked featured, newest first.
 *
 * An empty capability keeps every featured project. A named capability
 * keeps featured projects ticked with that Capability.
 *
 * @param string $capability Capability name. Empty skips the filter.
 * @return array<int, array<string, mixed>>
 */
function slc_featured_projects( $capability = '' ) {
	$args = array(
		'post_type'      => 'project',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'meta_key'       => 'case_featured',
		'meta_value'     => '1',
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	if ( is_string( $capability ) && '' !== trim( $capability ) ) {
		$term = slc_featured_capability_term( $capability );
		if ( ! $term instanceof WP_Term ) {
			return array();
		}
		$args['tax_query'] = array(
			array(
				'taxonomy' => 'capability',
				'field'    => 'term_id',
				'terms'    => array( (int) $term->term_id ),
			),
		);
	}

	$posts = get_posts( $args );

	$rows = array();
	foreach ( $posts as $project ) {
		if ( ! $project instanceof WP_Post ) {
			continue;
		}

		$image = 0;
		foreach ( array( 'case_feature_image', 'case_image_1' ) as $field ) {
			$attachment = function_exists( 'slc_attachment_id' ) ? slc_attachment_id( get_field( $field, $project->ID ) ) : 0;
			if ( $attachment && function_exists( 'slc_attachment_exists' ) && slc_attachment_exists( $attachment ) ) {
				$image = $attachment;
				break;
			}
		}

		$alt = $image ? trim( (string) get_post_meta( $image, '_wp_attachment_image_alt', true ) ) : '';
		if ( '' === $alt ) {
			$alt = slc_project_public_text( $project->ID, 'case_feature_alt' );
		}
		if ( '' === $alt ) {
			$alt = get_the_title( $project );
		}

		$industries = array();
		foreach ( slc_project_categories( $project->ID ) as $term ) {
			if ( $term instanceof WP_Term ) {
				$industries[] = $term->name;
			}
		}

		$summary = slc_project_public_text( $project->ID, 'case_background' );
		if ( '' !== $summary ) {
			$summary = wp_trim_words( $summary, 28, '…' );
		}

		$pdf_id = function_exists( 'slc_attachment_id' ) ? slc_attachment_id( get_field( 'case_pdf', $project->ID ) ) : 0;
		$pdf    = '';
		if ( $pdf_id && function_exists( 'slc_attachment_exists' ) && slc_attachment_exists( $pdf_id ) && 'application/pdf' === get_post_mime_type( $pdf_id ) ) {
			$url = wp_get_attachment_url( $pdf_id );
			$pdf = is_string( $url ) ? $url : '';
		}
		$pdf_label = slc_project_public_text( $project->ID, 'case_pdf_label' );
		if ( '' === $pdf_label ) {
			$pdf_label = __( 'Download project PDF', 'streamlineconnect' );
		}

		$rows[] = array(
			'url'       => get_permalink( $project ),
			'title'     => get_the_title( $project ),
			'summary'   => $summary,
			'chips'     => slc_project_capability_names( $project->ID ),
			'sector'    => implode( ' / ', $industries ),
			'client'    => slc_project_public_text( $project->ID, 'case_client' ),
			'location'  => slc_project_public_text( $project->ID, 'case_location' ),
			'image'     => $image,
			'alt'       => $alt,
			'pdf'       => $pdf,
			'pdf_label' => $pdf_label,
		);
	}

	return $rows;
}

/**
 * Related-project rows for the pages that share that section.
 *
 * @param bool   $reveal     Add the scroll reveal.
 * @param string $capability Limit to this Capability. Empty keeps every featured project.
 */
function slc_the_featured_projects( $reveal = false, $capability = '' ) {
	$projects = slc_featured_projects( $capability );
	if ( ! $projects ) {
		$reveal_attr = $reveal ? ' data-reveal style="--i:2"' : '';
		// Shown when this page has no featured projects for its capability.
		?>
		<p class="project-notice" role="status"<?php echo $reveal_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>><?php esc_html_e( 'No projects available.', 'streamlineconnect' ); ?></p>
		<?php
		return;
	}

	foreach ( $projects as $project_index => $project ) {
		$reveal_attr = $reveal ? ' data-reveal style="--i:' . esc_attr( (string) ( $project_index + 2 ) ) . '"' : '';
		?>
		<article class="project"<?php echo $reveal_attr; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			<?php if ( $project['image'] ) : ?>
				<?php echo wp_get_attachment_image( $project['image'], 'large', false, array( 'alt' => $project['alt'] ) ); ?>
			<?php else : ?>
				<div class="project-photo" aria-hidden="true"></div>
			<?php endif; ?>
			<div class="project-copy">
				<h3><a href="<?php echo esc_url( $project['url'] ); ?>"><?php echo esc_html( $project['title'] ); ?></a></h3>
				<?php if ( '' !== $project['summary'] ) : ?>
					<div class="project-summary"><p><?php echo esc_html( $project['summary'] ); ?></p></div>
				<?php endif; ?>
				<?php if ( $project['chips'] ) : ?>
					<ul class="chips">
						<?php foreach ( $project['chips'] as $chip ) : ?>
							<li><?php echo esc_html( $chip ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
			<div class="project-spec">
				<dl>
					<?php if ( '' !== $project['sector'] ) : ?>
						<div><dt><?php esc_html_e( 'Sector', 'streamlineconnect' ); ?></dt><dd><?php echo esc_html( $project['sector'] ); ?></dd></div>
					<?php endif; ?>
					<?php if ( '' !== $project['client'] ) : ?>
						<div><dt><?php esc_html_e( 'Client', 'streamlineconnect' ); ?></dt><dd><?php echo esc_html( $project['client'] ); ?></dd></div>
					<?php endif; ?>
					<?php if ( '' !== $project['location'] ) : ?>
						<div><dt><?php esc_html_e( 'Location', 'streamlineconnect' ); ?></dt><dd><?php echo esc_html( $project['location'] ); ?></dd></div>
					<?php endif; ?>
				</dl>
				<?php if ( '' !== $project['pdf'] ) : ?>
					<a class="text-link" href="<?php echo esc_url( $project['pdf'] ); ?>" download><?php echo esc_html( $project['pdf_label'] ); ?><?php slc_icon( 'arrow-link.svg' ); ?></a>
				<?php endif; ?>
			</div>
		</article>
		<?php
	}
}

/**
 * Save the featured flag for a project.
 *
 * @param int  $post_id  Project id.
 * @param bool $featured Featured state.
 * @return bool
 */
function slc_set_project_featured( $post_id, $featured ) {
	$post_id = (int) $post_id;
	if ( ! $post_id || 'project' !== get_post_type( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return false;
	}

	$value = $featured ? 1 : 0;
	if ( function_exists( 'update_field' ) ) {
		update_field( 'field_slc_case_featured', $value, $post_id );
	} else {
		update_post_meta( $post_id, 'case_featured', (string) $value );
	}

	return true;
}

/**
 * Put Set to Featured between Capability and Date.
 *
 * @param string[] $columns List columns.
 * @return string[]
 */
function slc_project_featured_column( $columns ) {
	$label = __( 'Set to Featured', 'streamlineconnect' );
	$next  = array();
	foreach ( $columns as $key => $column ) {
		if ( 'date' === $key ) {
			$next['featured'] = $label;
		}
		$next[ $key ] = $column;
	}
	if ( ! isset( $next['featured'] ) ) {
		$next['featured'] = $label;
	}

	return $next;
}

/**
 * Star control for one project row.
 *
 * @param string $column  Column key.
 * @param int    $post_id Project id.
 */
function slc_project_featured_column_content( $column, $post_id ) {
	if ( 'featured' !== $column ) {
		return;
	}

	$featured = slc_project_is_featured( $post_id );
	$icon     = $featured ? 'dashicons-star-filled' : 'dashicons-star-empty';
	$label    = $featured
		? __( 'Remove from featured projects', 'streamlineconnect' )
		: __( 'Mark as a featured project', 'streamlineconnect' );

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		echo '<span class="slc-feature-toggle' . ( $featured ? ' is-featured' : '' ) . '" aria-hidden="true"><span class="dashicons ' . esc_attr( $icon ) . '"></span></span>';
		echo '<span class="screen-reader-text">' . esc_html( $featured ? __( 'Featured', 'streamlineconnect' ) : __( 'Not featured', 'streamlineconnect' ) ) . '</span>';
		return;
	}

	$url = wp_nonce_url(
		admin_url( 'admin-post.php?action=slc_toggle_project_featured&post=' . (int) $post_id ),
		'slc_feature_' . (int) $post_id
	);
	echo '<a class="slc-feature-toggle' . ( $featured ? ' is-featured' : '' ) . '" href="' . esc_url( $url ) . '" data-post="' . (int) $post_id . '" data-nonce="' . esc_attr( wp_create_nonce( 'slc_feature_' . (int) $post_id ) ) . '" aria-pressed="' . ( $featured ? 'true' : 'false' ) . '" aria-label="' . esc_attr( $label ) . '">';
	echo '<span class="dashicons ' . esc_attr( $icon ) . '" aria-hidden="true"></span>';
	echo '</a>';
}

/**
 * Styles and the click handler for the featured star.
 *
 * @param string $hook Current admin page.
 */
function slc_project_featured_assets( $hook ) {
	if ( 'edit.php' !== $hook ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'project' !== $screen->post_type ) {
		return;
	}

	$css = '.fixed .column-featured,.column-featured{width:11em;text-align:center;padding-left:1em;padding-right:1em;}'
		. '.column-featured .slc-feature-toggle{display:inline-flex;align-items:center;justify-content:center;width:20px;height:20px;vertical-align:middle;}'
		. '.column-featured .dashicons{width:20px;height:20px;font-size:20px;}'
		. 'a.slc-feature-toggle{display:inline-flex;color:#c3c4c7;text-decoration:none;}'
		. 'a.slc-feature-toggle.is-featured{color:#dba617;}'
		. 'a.slc-feature-toggle:hover,a.slc-feature-toggle:focus{color:#1d2327;}'
		. 'a.slc-feature-toggle.is-featured:hover,a.slc-feature-toggle.is-featured:focus{color:#b3870c;}';
	wp_register_style( 'slc-project-featured', false, array(), '1' );
	wp_enqueue_style( 'slc-project-featured' );
	wp_add_inline_style( 'slc-project-featured', $css );

	$js = <<<'JS'
document.addEventListener('click', function (event) {
	var link = event.target.closest('.slc-feature-toggle');
	if (!link || !link.getAttribute('data-post')) {
		return;
	}
	event.preventDefault();
	var body = new FormData();
	body.append('action', 'slc_toggle_project_featured');
	body.append('post', link.getAttribute('data-post'));
	body.append('_wpnonce', link.getAttribute('data-nonce'));
	link.setAttribute('aria-busy', 'true');
	fetch(ajaxurl, { method: 'POST', credentials: 'same-origin', body: body })
		.then(function (response) { return response.json(); })
		.then(function (payload) {
			var featured = !!(payload && payload.success && payload.data && payload.data.featured);
			var icon = link.querySelector('.dashicons');
			link.classList.toggle('is-featured', featured);
			link.setAttribute('aria-pressed', featured ? 'true' : 'false');
			link.setAttribute('aria-label', featured ? 'Remove from featured projects' : 'Mark as a featured project');
			if (icon) {
				icon.classList.toggle('dashicons-star-filled', featured);
				icon.classList.toggle('dashicons-star-empty', !featured);
			}
		})
		.finally(function () {
			link.removeAttribute('aria-busy');
		});
});
JS;
	wp_register_script( 'slc-project-featured', false, array(), '1', true );
	wp_enqueue_script( 'slc-project-featured' );
	wp_add_inline_script( 'slc-project-featured', $js );
}

/**
 * Turn a project's featured flag on or off from the list.
 */
function slc_toggle_project_featured() {
	$post_id = isset( $_REQUEST['post'] ) ? absint( wp_unslash( $_REQUEST['post'] ) ) : 0;
	check_admin_referer( 'slc_feature_' . $post_id );

	$featured = ! slc_project_is_featured( $post_id );
	$saved    = slc_set_project_featured( $post_id, $featured );
	if ( wp_doing_ajax() ) {
		if ( ! $saved ) {
			wp_send_json_error();
		}
		wp_send_json_success(
			array(
				'featured' => slc_project_is_featured( $post_id ),
			)
		);
	}

	wp_safe_redirect( wp_get_referer() ? wp_get_referer() : admin_url( 'edit.php?post_type=project' ) );
	exit;
}

/**
 * Whether the current view is a project case study.
 *
 * @param int $post_id Project id. Defaults to the queried post.
 * @return bool
 */
function slc_is_case_study( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_queried_object_id();
	return $post_id && 'project' === get_post_type( $post_id );
}

/**
 * Project fields, in the order of the project page.
 *
 * @return array<int, array<string, string>>
 */
function slc_case_field_catalog() {
	$items = array();
	$add   = function ( $type, $name, $label, $default = '', $toolbar = 'basic', $instructions = '' ) use ( &$items ) {
		$items[] = array(
			'type'         => $type,
			'name'         => $name,
			'label'        => $label,
			'default'      => $default,
			'toolbar'      => $toolbar,
			'plain'        => true,
			'scope'        => 'case',
			'instructions' => $instructions,
			'taxonomy'     => 'case_capability' === $name ? 'capability' : 'industry',
		);
	};

	$add( 'tab', '', 'Project hero' );
	$add( 'true_false', 'case_featured', 'Featured project', '', 'basic', 'Tick this to mark the project as featured.' );
	$add( 'text', 'case_client_label', 'Client label', 'Client' );
	$add( 'text', 'case_client', 'Client', 'Company name', 'basic', 'Approved client name.' );
	$add( 'taxonomy', 'case_capability', 'Capability', '', 'basic', 'Select the capability for this project. Manage the list under Projects → Capability.' );
	$add( 'text', 'case_industry_label', 'Industry label', 'Industry' );
	$add( 'taxonomy', 'case_category', 'Industry', '', 'basic', 'Select the industry for this project. Add a new industry here, or manage the list under Projects → Industry.' );
	$add( 'text', 'case_location', 'Region', 'Project location', 'basic', 'Shown as Region on the project detail page.' );
	$add( 'text', 'case_status', 'Status', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit.', 'basic', 'Shown on the project detail page.' );

	$add( 'tab', '', 'Project image' );
	$add( 'image', 'case_feature_image', 'Feature photograph', '', 'basic', 'Large photograph under the title on the project detail page.' );
	$add( 'text', 'case_feature_alt', 'Feature photograph description', 'Lorem ipsum dolor sit amet.' );

	$add( 'tab', '', 'Overview' );
	$add( 'wysiwyg', 'case_background', 'Body', 'Briefly explain who the client is, the operating context and what the client needed to achieve.', 'basic', 'Target: approximately 150 words. Replace this prompt with approved case study content.' );
	$add( 'file', 'case_pdf', 'Project PDF', '', 'basic', 'Upload a PDF for this project. Only PDF files are accepted.' );
	$add( 'text', 'case_pdf_label', 'PDF link label', 'Lorem ipsum dolor sit amet.' );

	$add( 'tab', '', 'Gallery' );
	foreach ( array( 1, 2, 3 ) as $image_number ) {
		$add( 'image', 'case_image_' . $image_number, 'Image ' . $image_number, '', 'basic', 'Approved project photograph.' );
		$add( 'text', 'case_image_' . $image_number . '_alt', 'Image ' . $image_number . ' description', 'Project image ' . $image_number );
	}

	return $items;
}

/**
 * Snapshot rows: label, then value.
 *
 * @return array<int, array<string, string>>
 */
function slc_case_snapshot() {
	$rows = array(
		array(
			'label_field' => 'case_industry_label',
			'label'       => __( 'Industry', 'streamlineconnect' ),
			'value_field' => '',
			'value'       => '',
			'terms'       => true,
		),
		array(
			'label_field' => 'case_client_label',
			'label'       => __( 'Client', 'streamlineconnect' ),
			'value_field' => 'case_client',
			'value'       => __( 'Company name', 'streamlineconnect' ),
		),
		array(
			'label_field' => 'case_project_label',
			'label'       => __( 'Project', 'streamlineconnect' ),
			'value_field' => 'case_project',
			'value'       => __( 'Project name and reference', 'streamlineconnect' ),
		),
		array(
			'label_field' => 'case_location_label',
			'label'       => __( 'Location', 'streamlineconnect' ),
			'value_field' => 'case_location',
			'value'       => __( 'Project location', 'streamlineconnect' ),
		),
	);

	foreach ( $rows as &$row ) {
		$row['label'] = slc_plain( $row['label_field'], $row['label'] );
		if ( ! empty( $row['terms'] ) ) {
			$row['terms'] = slc_project_categories( get_the_ID() ? get_the_ID() : get_queried_object_id() );
			continue;
		}
		$row['value'] = slc_plain( $row['value_field'], $row['value'] );
	}
	unset( $row );

	return $rows;
}

/**
 * Three project photographs. Empty slots keep the template prompt.
 *
 * @return array<int, array<string, string>>
 */
function slc_case_images() {
	$rows = array();

	foreach ( array( 1, 2, 3 ) as $image_number ) {
		$rows[] = array(
			'field'       => 'case_image_' . $image_number,
			'alt'         => slc_plain( 'case_image_' . $image_number . '_alt', __( 'Project image', 'streamlineconnect' ) . ' ' . $image_number ),
			'placeholder' => __( 'Insert image', 'streamlineconnect' ) . ' ' . $image_number,
		);
	}

	return $rows;
}

/**
 * Photographs from the WIP project detail page, in page order.
 */
function slc_seed_project_detail_images() {
	if ( '1' === get_option( 'slc_project_detail_images' ) || ! function_exists( 'update_field' ) ) {
		return;
	}

	$projects = function_exists( 'slc_project_posts' ) ? slc_project_posts() : array();
	if ( ! $projects ) {
		return;
	}

	$assets = array(
		'case_feature_image' => array(
			'images/projects/detail-feature.jpg',
			'Three white modular rooms at a mine site',
			'Three white modular rooms on concrete pads at a mine site, with a processing plant behind them.',
		),
		'case_image_1'       => array(
			'images/projects/detail-gallery-1.jpg',
			'Aisle inside a modular data room',
			'Aisle inside a modular data room, with server racks on one side and cooling cabinets on the other.',
		),
		'case_image_2'       => array(
			'images/projects/detail-gallery-2.jpg',
			'Crane lowering a modular room onto a steel frame',
			'A crane lowering a white modular room onto a steel frame at a red-dirt site.',
		),
		'case_image_3'       => array(
			'images/projects/detail-gallery-3.jpg',
			'Cooling units and access steps on a modular room',
			'Cooling units, cable entries, and access steps on the side of a white modular room.',
		),
	);

	$ready = true;
	foreach ( $projects as $project ) {
		foreach ( $assets as $field => $asset ) {
			$id = slc_import_theme_asset( $asset[0], $asset[1] );
			if ( ! $id ) {
				$ready = false;
				continue;
			}
			if ( ! get_post_meta( $id, '_wp_attachment_metadata', true ) ) {
				require_once ABSPATH . 'wp-admin/includes/image.php';
				$file = get_attached_file( $id );
				if ( is_string( $file ) && '' !== $file ) {
					$meta = wp_generate_attachment_metadata( $id, $file );
					if ( $meta ) {
						wp_update_attachment_metadata( $id, $meta );
					}
				}
			}
			update_post_meta( $id, '_wp_attachment_image_alt', $asset[2] );
			update_field( $field, $id, $project->ID );
			$alt_field = 'case_feature_image' === $field ? 'case_feature_alt' : $field . '_alt';
			update_field( $alt_field, $asset[2], $project->ID );
			$saved = function_exists( 'slc_attachment_id' ) ? slc_attachment_id( get_field( $field, $project->ID ) ) : 0;
			if ( (int) $saved !== (int) $id || $asset[2] !== (string) get_field( $alt_field, $project->ID ) ) {
				$ready = false;
			}
		}
	}

	if ( $ready ) {
		update_option( 'slc_project_detail_images', '1', false );
	}
}

/**
 * Narrative sections between the images and the quotes.
 *
 * @return array<int, array<string, mixed>>
 */
function slc_case_sections() {
	$rows = array(
		array(
			'anchor'        => 'background',
			'heading_field' => 'case_background_heading',
			'heading'       => __( 'Background', 'streamlineconnect' ),
			'body_field'    => 'case_background',
			'body'          => __( 'Briefly explain who the client is, the operating context and what the client needed to achieve.', 'streamlineconnect' ),
			'grey'          => true,
			'detail'        => false,
		),
		array(
			'anchor'        => 'the_challenge',
			'heading_field' => 'case_challenge_heading',
			'heading'       => __( 'The challenge', 'streamlineconnect' ),
			'body_field'    => 'case_challenge',
			'body'          => __( 'Describe the delivery challenge, constraints, risks and why Streamline Connect was selected or suited to assist.', 'streamlineconnect' ),
			'grey'          => false,
			'detail'        => false,
		),
		array(
			'anchor'        => 'the_solution',
			'heading_field' => 'case_solution_heading',
			'heading'       => __( 'The solution', 'streamlineconnect' ),
			'body_field'    => 'case_solution',
			'body'          => __( 'Explain what Streamline Connect designed, supplied, manufactured, constructed, installed, tested or commissioned.', 'streamlineconnect' ),
			'grey'          => true,
			'detail'        => true,
		),
		array(
			'anchor'        => 'outcomes',
			'heading_field' => 'case_outcomes_heading',
			'heading'       => __( 'Outcomes', 'streamlineconnect' ),
			'body_field'    => 'case_outcomes',
			'body'          => __( 'State measurable or verifiable results: safety, programme, operational reliability, reduced risk, improved connectivity or client value.', 'streamlineconnect' ),
			'grey'          => false,
			'detail'        => false,
		),
	);

	foreach ( $rows as &$row ) {
		$row['heading'] = slc_plain( $row['heading_field'], $row['heading'] );
	}
	unset( $row );

	return $rows;
}

/**
 * Solution detail rows.
 *
 * @return array<int, array<string, string>>
 */
function slc_case_details() {
	$rows = array(
		array(
			'label_field' => 'case_programme_label',
			'label'       => __( 'Programme', 'streamlineconnect' ),
			'body_field'  => 'case_programme',
			'body'        => __( 'What delivery timeframe or key milestones applied?', 'streamlineconnect' ),
		),
		array(
			'label_field' => 'case_package_label',
			'label'       => __( 'Delivery package', 'streamlineconnect' ),
			'body_field'  => 'case_package',
			'body'        => __( 'What package was tailored for the client?', 'streamlineconnect' ),
		),
		array(
			'label_field' => 'case_technical_label',
			'label'       => __( 'Technical highlight', 'streamlineconnect' ),
			'body_field'  => 'case_technical',
			'body'        => __( 'What technical achievement, innovation or difficult interface can be evidenced?', 'streamlineconnect' ),
		),
		array(
			'label_field' => 'case_scope_label',
			'label'       => __( 'Scope boundaries', 'streamlineconnect' ),
			'body_field'  => 'case_scope',
			'body'        => __( 'What was delivered by Streamline Connect and what remained by others?', 'streamlineconnect' ),
		),
	);

	foreach ( $rows as &$row ) {
		$row['label'] = slc_plain( $row['label_field'], $row['label'] );
	}
	unset( $row );

	return $rows;
}

/**
 * Client and Streamline Connect quotations.
 *
 * @return array<int, array<string, string>>
 */
function slc_case_voices() {
	$quote = __( 'Insert an approved quote of up to approximately 60 words.', 'streamlineconnect' );
	$rows  = array(
		array(
			'label_field'         => 'case_client_quote_label',
			'label'               => __( 'Client quote', 'streamlineconnect' ),
			'quote_field'         => 'case_client_quote',
			'quote'               => $quote,
			'name_field'          => 'case_client_name',
			'name'                => __( 'Name', 'streamlineconnect' ),
			'position_field'      => 'case_client_position',
			'position'            => __( 'Position', 'streamlineconnect' ),
			'organisation_field'  => 'case_client_organisation',
			'organisation'        => __( 'Organisation', 'streamlineconnect' ),
		),
		array(
			'label_field'         => 'case_streamline_quote_label',
			'label'               => __( 'Streamline Connect quote', 'streamlineconnect' ),
			'quote_field'         => 'case_streamline_quote',
			'quote'               => $quote,
			'name_field'          => 'case_streamline_name',
			'name'                => __( 'Name', 'streamlineconnect' ),
			'position_field'      => 'case_streamline_position',
			'position'            => __( 'Position', 'streamlineconnect' ),
			'organisation_field'  => 'case_streamline_organisation',
			'organisation'        => __( 'Organisation', 'streamlineconnect' ),
		),
	);

	foreach ( $rows as &$row ) {
		$row['label']        = slc_plain( $row['label_field'], $row['label'] );
		$row['name']         = slc_plain( $row['name_field'], $row['name'] );
		$row['position']     = slc_plain( $row['position_field'], $row['position'] );
		$row['organisation'] = slc_plain( $row['organisation_field'], $row['organisation'] );
	}
	unset( $row );

	return $rows;
}

/**
 * Uploaded project PDF, when the file is still in the media library.
 *
 * @return array{url: string, name: string}|null
 */
function slc_case_pdf() {
	$attachment = slc_attachment_id( slc_raw( 'case_pdf' ) );
	if ( ! $attachment || ! slc_attachment_exists( $attachment ) || 'application/pdf' !== get_post_mime_type( $attachment ) ) {
		return null;
	}

	$url  = wp_get_attachment_url( $attachment );
	$file = get_attached_file( $attachment );
	if ( ! is_string( $url ) || '' === $url || ! is_string( $file ) || '' === $file ) {
		return null;
	}

	return array(
		'url'  => $url,
		'name' => basename( $file ),
	);
}

/**
 * Photograph, or the template prompt when the image field is empty.
 *
 * @param array<string, string> $image Image row from slc_case_images().
 * @return string
 */
function slc_case_figure( $image ) {
	$attachment = slc_attachment_id( slc_raw( $image['field'] ) );
	if ( $attachment && slc_attachment_exists( $attachment ) ) {
		return slc_picture(
			array(
				'field'   => $image['field'],
				'width'   => 1600,
				'height'  => 1067,
				'alt'     => $image['alt'],
				'attr_field' => $image['field'],
			)
		);
	}

	return sprintf(
		'<p%s>%s</p>',
		slc_attr_html( $image['field'], 'case-placeholder' ),
		esc_html( $image['placeholder'] )
	);
}

/**
 * Published projects, by title.
 *
 * @return WP_Post[]
 */
function slc_project_posts() {
	return get_posts(
		array(
			'post_type'      => 'project',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'title',
			'order'          => 'ASC',
		)
	);
}

/**
 * A project with this slug, including drafts and trash.
 *
 * @param string $slug Post name.
 * @return WP_Post|null
 */
function slc_project_by_slug( $slug ) {
	$posts = get_posts(
		array(
			'post_type'      => 'project',
			'name'           => $slug,
			'post_status'    => array( 'publish', 'draft', 'pending', 'private', 'trash' ),
			'posts_per_page' => 1,
		)
	);

	return isset( $posts[0] ) && $posts[0] instanceof WP_Post ? $posts[0] : null;
}

/**
 * Turn the Western Turner page into a project, once.
 */
function slc_migrate_project_posts() {
	if ( '1' === get_option( 'slc_project_cpt' ) ) {
		return;
	}

	$page = get_page_by_path( 'projects/western-turner' );
	if ( ! $page instanceof WP_Post ) {
		$stored = (int) get_option( 'slc_western_turner_id' );
		if ( $stored && 'page' === get_post_type( $stored ) ) {
			$page = get_post( $stored );
		}
	}

	$project = slc_project_by_slug( 'western-turner' );
	if ( ! $project instanceof WP_Post ) {
		$created = wp_insert_post(
			array(
				'post_type'   => 'project',
				'post_status' => 'publish',
				'post_title'  => $page instanceof WP_Post ? $page->post_title : 'Western Turner',
				'post_name'   => 'western-turner',
				'post_author' => $page instanceof WP_Post ? (int) $page->post_author : 0,
			),
			true
		);
		if ( is_wp_error( $created ) || ! $created ) {
			return;
		}
		$project = get_post( (int) $created );
	}

	if ( ! $project instanceof WP_Post ) {
		return;
	}

	if ( $page instanceof WP_Post ) {
		slc_copy_project_meta( (int) $page->ID, (int) $project->ID );
		wp_delete_post( (int) $page->ID, true );
	} elseif ( function_exists( 'update_field' ) ) {
		$current = get_field( 'case_project', $project->ID );
		if ( ! is_string( $current ) || '' === trim( wp_strip_all_tags( $current ) ) ) {
			update_field( 'case_project', 'Western Turner', $project->ID );
		}
	}

	slc_strip_project_page_link();
	update_option( 'slc_western_turner_id', (int) $project->ID, false );
	update_option( 'slc_project_cpt', '1', false );
	flush_rewrite_rules( false );
}

/**
 * Copy case study values onto the project. Class and id meta stay behind.
 *
 * @param int $from Source post id.
 * @param int $to   Project id.
 */
function slc_copy_project_meta( $from, $to ) {
	$all = get_post_meta( $from );
	if ( ! is_array( $all ) ) {
		return;
	}

	foreach ( $all as $key => $values ) {
		if ( ! is_string( $key ) || ! is_array( $values ) ) {
			continue;
		}
		if ( in_array( $key, array( '_wp_page_template', '_edit_lock', '_edit_last' ), true ) ) {
			continue;
		}
		if ( preg_match( '/_(class|id)$/', ltrim( $key, '_' ) ) ) {
			continue;
		}
		foreach ( $values as $value ) {
			if ( ! get_post_meta( $to, $key, true ) ) {
				add_post_meta( $to, $key, $value );
			}
		}
	}
}

/**
 * The Projects page lists projects itself, so the old sample link is removed.
 */
function slc_strip_project_page_link() {
	$projects = get_page_by_path( 'projects' );
	if ( ! $projects instanceof WP_Post ) {
		return;
	}

	$content = (string) $projects->post_content;
	$updated = preg_replace( '#<p>\s*<a[^>]*western-turner[^>]*>.*?</a>\s*</p>#i', '', $content );
	if ( ! is_string( $updated ) || $updated === $content ) {
		return;
	}

	wp_update_post(
		array(
			'ID'           => $projects->ID,
			'post_content' => $updated,
		)
	);
}

/**
 * Send the old page address to the project.
 */
function slc_redirect_legacy_project_url() {
	if ( ! is_404() ) {
		return;
	}

	$request = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';
	$path    = trim( (string) wp_parse_url( $request, PHP_URL_PATH ), '/' );
	$home    = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( '' !== $home && 0 === strpos( $path, $home . '/' ) ) {
		$path = substr( $path, strlen( $home ) + 1 );
	}

	if ( preg_match( '#^project-category/(.+?)/?$#', $path, $legacy ) ) {
		wp_safe_redirect( home_url( user_trailingslashit( 'industry/' . $legacy[1] ) ), 301 );
		exit;
	}

	if ( ! preg_match( '#^projects/([^/]+)/?$#', $path, $matches ) || 'industries' === $matches[1] ) {
		return;
	}

	$project = slc_project_by_slug( $matches[1] );
	if ( ! $project instanceof WP_Post || 'publish' !== $project->post_status ) {
		return;
	}

	wp_safe_redirect( get_permalink( $project ), 301 );
	exit;
}
