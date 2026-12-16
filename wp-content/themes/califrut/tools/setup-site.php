<?php
/**
 * One-off site setup: activates the theme and plugin, creates the pages and flushes permalinks.
 *
 * Run from the WordPress root:  php wp-content/themes/califrut/tools/setup-site.php
 * Safe to run again: existing pages are left alone.
 *
 * @package Califrut
 */

if ( PHP_SAPI !== 'cli' ) {
	exit;
}

require dirname( __DIR__, 4 ) . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';

$califrut_result = activate_plugin( 'califrut-products/califrut-products.php' );
if ( is_wp_error( $califrut_result ) ) {
	fwrite( STDERR, $califrut_result->get_error_message() . "\n" ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	exit( 1 );
}
switch_theme( 'califrut' );

$califrut_pages = array(
	'home'                        => array( 'Home', 'page-home', 'Egyptian IQF frozen fruit for importers, distributors and food manufacturers: strawberries, mango, guava, pomegranate arils, peach, apricot and figs.' ),
	'products'                    => array( 'Products', 'page-products', 'Seven Egyptian frozen fruits with varieties, seasons, forms, sizes and packaging.' ),
	'packaging-and-private-label' => array( 'Packaging and Private Label', 'page-packaging', 'Pack sizes by fruit, from retail bags to bulk export cartons, with private label solutions upon request.' ),
	'about'                       => array( 'About', 'page-about', 'Califrut Egypt for Food Industry supplies Egyptian frozen fruit to importers, distributors and food manufacturers.' ),
	'contact'                     => array( 'Contact', 'page-contact', 'Contact the Califrut export desk, or request a quote for Egyptian frozen fruit.' ),
	'request-a-quote'             => array( 'Request a Quote', 'page-quote', 'Request a quote for Egyptian frozen fruit: choose the product, form or cut, packaging, quantity and destination.' ),
);

$califrut_ids = array();
foreach ( $califrut_pages as $califrut_slug => $califrut_page ) {
	$califrut_existing = get_page_by_path( $califrut_slug );
	if ( $califrut_existing ) {
		$califrut_ids[ $califrut_slug ] = $califrut_existing->ID;
		echo "kept    /{$califrut_slug}/\n"; // phpcs:ignore WordPress.Security.EscapeOutput
		continue;
	}
	$califrut_ids[ $califrut_slug ] = wp_insert_post(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'post_name'      => $califrut_slug,
			'post_title'     => $califrut_page[0],
			'post_excerpt'   => $califrut_page[2],
			'post_content'   => '<!-- wp:pattern {"slug":"califrut/' . $califrut_page[1] . '"} /-->',
			'comment_status' => 'closed',
			'ping_status'    => 'closed',
			'meta_input'     => array( '_wp_page_template' => 'page-sections' ),
		)
	);
	echo "created /{$califrut_slug}/\n"; // phpcs:ignore WordPress.Security.EscapeOutput
}

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $califrut_ids['home'] );
update_option( 'blogname', 'Califrut' );
update_option( 'blogdescription', 'Quality Food Products' );
if ( ! get_option( 'permalink_structure' ) ) {
	update_option( 'permalink_structure', '/%postname%/' );
}

califrut_register_post_types();
flush_rewrite_rules();
echo 'Products: ' . count( califrut_get_products() ) . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput
