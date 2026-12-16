<?php
/**
 * Plugin Name:       Califrut Products
 * Description:       Product catalogue, harvest calendar, packaging data and quote requests for Califrut. Kept separate from the theme so the data survives a redesign.
 * Version:           1.0.0
 * Requires at least: 7.0
 * Requires PHP:      7.4
 * Author:            Califrut
 * Text Domain:       califrut-products
 *
 * @package CalifrutProducts
 */

defined( 'ABSPATH' ) || exit;

define( 'CALIFRUT_PRODUCTS_VERSION', '1.0.0' );
define( 'CALIFRUT_PRODUCTS_DIR', plugin_dir_path( __FILE__ ) );
define( 'CALIFRUT_PRODUCTS_URL', plugin_dir_url( __FILE__ ) );

require_once CALIFRUT_PRODUCTS_DIR . 'includes/post-types.php';
require_once CALIFRUT_PRODUCTS_DIR . 'includes/products.php';
require_once CALIFRUT_PRODUCTS_DIR . 'includes/contact.php';
require_once CALIFRUT_PRODUCTS_DIR . 'includes/quotes.php';
require_once CALIFRUT_PRODUCTS_DIR . 'includes/render.php';
require_once CALIFRUT_PRODUCTS_DIR . 'includes/blocks.php';

if ( is_admin() ) {
	require_once CALIFRUT_PRODUCTS_DIR . 'includes/admin.php';
}

register_activation_hook(
	__FILE__,
	static function () {
		califrut_register_post_types();
		califrut_seed_products();
		flush_rewrite_rules();
	}
);

register_deactivation_hook( __FILE__, 'flush_rewrite_rules' );
