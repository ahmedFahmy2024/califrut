<?php
/**
 * Califrut Harvest theme setup.
 *
 * @package CalifrutHarvest
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/inc/data.php';
require_once __DIR__ . '/inc/blocks.php';
require_once __DIR__ . '/inc/product-sheet.php';

add_action(
	'after_setup_theme',
	static function () {
		add_theme_support( 'title-tag' );
		add_theme_support( 'post-thumbnails' );
		add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
		add_theme_support( 'disable-layout-styles' ); // Section layout lives in site.css.
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/site.css' );
		add_post_type_support( 'page', 'excerpt' );            // Meta description.
		register_nav_menus(
			array(
				'primary' => 'Main menu',
				'footer'  => 'Footer, company links',
			)
		);
	}
);

add_action(
	'init',
	static function () {
		// One-line introduction used in the fruit selector and at the top of the product page.
		add_post_type_support( 'califrut_product', 'excerpt' );
		register_block_style( 'core/button', array( 'name' => 'lime', 'label' => 'Lime' ) );
		register_block_style( 'core/button', array( 'name' => 'line', 'label' => 'Outline on green' ) );
	},
	20
);

/**
 * URL of a theme file with a cache-busting version.
 *
 * @param string $path Path inside the theme.
 * @return string
 */
function califrut_harvest_version( $path ) {
	return (string) filemtime( get_theme_file_path( $path ) );
}

add_action(
	'wp_enqueue_scripts',
	static function () {
		wp_enqueue_style( 'califrut-harvest', get_theme_file_uri( 'assets/css/site.css' ), array( 'wp-block-library' ), califrut_harvest_version( 'assets/css/site.css' ) );
		wp_enqueue_script(
			'califrut-harvest',
			get_theme_file_uri( 'assets/js/site.js' ),
			array(),
			califrut_harvest_version( 'assets/js/site.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
);

// The plugin's own stylesheet belongs to the previous design. Its data, form and script are kept.
add_action(
	'enqueue_block_assets',
	static function () {
		wp_dequeue_style( 'califrut-products' );
	},
	99
);

add_action(
	'wp_head',
	static function () {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_theme_file_uri( 'assets/fonts/bricolage-grotesque.woff2' ) ) );
		echo '<meta name="theme-color" content="#0f2b14">' . "\n";
		if ( ! has_site_icon() ) {
			printf( '<link rel="icon" href="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/img/logo.webp' ) ) );
		}
		if ( ! is_singular() ) {
			return;
		}
		$post = get_queried_object();
		$text = $post->post_excerpt ? $post->post_excerpt : ( 'califrut_product' === $post->post_type ? wp_trim_words( $post->post_content, 26, '...' ) : '' );
		$text = wp_strip_all_tags( $text );
		if ( '' !== $text ) {
			printf( '<meta name="description" content="%1$s">' . "\n" . '<meta property="og:description" content="%1$s">' . "\n", esc_attr( $text ) );
		}
		printf( '<meta property="og:title" content="%s">' . "\n" . '<meta property="og:url" content="%s">' . "\n", esc_attr( wp_get_document_title() ), esc_url( get_permalink( $post ) ) );
	},
	2
);

// Mark the current page in the menus. Product pages belong to Products.
add_filter(
	'nav_menu_link_attributes',
	static function ( $atts, $item ) {
		if ( is_singular( 'califrut_product' ) && untrailingslashit( $item->url ) === untrailingslashit( home_url( '/products/' ) ) ) {
			$atts['aria-current'] = 'true';
		}
		return $atts;
	},
	10,
	2
);

// Missing client facts are a note for editors, not something a buyer should read.
add_filter(
	'render_block_califrut/quote-form',
	static function ( $html ) {
		if ( current_user_can( 'edit_pages' ) ) {
			return $html;
		}
		$privacy = get_privacy_policy_url();
		$html    = preg_replace( '#<p class="field-hint form-privacy">.*?</p>#s', $privacy ? '<p class="field-hint form-privacy"><a href="' . esc_url( $privacy ) . '">How we handle your details</a></p>' : '', $html );
		return preg_replace( '#\s*<span class="client-marker">.*?</span>#s', '', $html );
	}
);

add_action(
	'admin_notices',
	static function () {
		if ( ! function_exists( 'califrut_get_products' ) ) {
			echo '<div class="notice notice-error"><p>The Califrut Harvest theme needs the <strong>Califrut Products</strong> plugin. Activate it under Plugins.</p></div>';
		}
	}
);
