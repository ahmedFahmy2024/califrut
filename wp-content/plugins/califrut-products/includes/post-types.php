<?php
/**
 * Post types: the public product catalogue and the private quote requests.
 *
 * @package CalifrutProducts
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register both post types.
 */
function califrut_register_post_types() {
	register_post_type(
		'califrut_product',
		array(
			'labels'        => array(
				'name'          => 'Products',
				'singular_name' => 'Product',
				'add_new_item'  => 'Add Product',
				'edit_item'     => 'Edit Product',
				'all_items'     => 'All Products',
			),
			'public'        => true,
			'has_archive'   => false, // The /products/ page is a normal, editable page.
			'rewrite'       => array(
				'slug'       => 'products',
				'with_front' => false,
			),
			'menu_icon'     => 'dashicons-carrot',
			'menu_position' => 20,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			// Product facts are edited in a structured meta box, so the classic screen is used.
			'show_in_rest'  => false,
		)
	);

	// Buyer contact details: never public, never in REST, editors and administrators only.
	$capability = 'edit_others_posts';
	register_post_type(
		'califrut_quote',
		array(
			'labels'              => array(
				'name'               => 'Quote Requests',
				'singular_name'      => 'Quote Request',
				'edit_item'          => 'Quote Request',
				'all_items'          => 'All Quote Requests',
				'search_items'       => 'Search Quote Requests',
				'not_found'          => 'No quote requests yet.',
				'not_found_in_trash' => 'No quote requests in the trash.',
			),
			'public'              => false,
			'show_ui'             => true,
			'show_in_rest'        => false,
			'exclude_from_search' => true,
			'publicly_queryable'  => false,
			'has_archive'         => false,
			'rewrite'             => false,
			'query_var'           => false,
			'menu_icon'           => 'dashicons-email-alt',
			'menu_position'       => 21,
			'supports'            => array( 'title' ),
			'map_meta_cap'        => false,
			'capabilities'        => array(
				'edit_post'          => $capability,
				'read_post'          => $capability,
				'delete_post'        => $capability,
				'edit_posts'         => $capability,
				'edit_others_posts'  => $capability,
				'delete_posts'       => $capability,
				'publish_posts'      => $capability,
				'read_private_posts' => $capability,
				'create_posts'       => 'do_not_allow',
			),
		)
	);
}
add_action( 'init', 'califrut_register_post_types' );
