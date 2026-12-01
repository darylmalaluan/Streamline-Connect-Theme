<?php
/**
 * Products index page.
 *
 * @package StreamlineConnect
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'init', 'slc_prepare_products_page', 25 );

/**
 * Whether a page is the Products index, not Data Rooms or Facilities.
 *
 * @param int $post_id Page id. Defaults to the queried page.
 * @return bool
 */
function slc_is_products_page( $post_id = 0 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_queried_object_id();
	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return false;
	}

	if ( 'page-products.php' === get_page_template_slug( $post_id ) ) {
		return true;
	}

	return 'products' === get_post_field( 'post_name', $post_id ) && ! wp_get_post_parent_id( $post_id );
}

/**
 * Use the Products template so the index replaces the placeholder page.
 */
function slc_prepare_products_page() {
	$page = get_page_by_path( 'products' );
	if ( ! $page instanceof WP_Post || 'page-products.php' === get_page_template_slug( $page->ID ) ) {
		return;
	}

	update_post_meta( $page->ID, '_wp_page_template', 'page-products.php' );
}
