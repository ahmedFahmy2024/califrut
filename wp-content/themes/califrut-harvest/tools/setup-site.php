<?php
/**
 * One-off setup: activates this theme, fills the designed pages and creates the menus.
 *
 *   wp eval-file wp-content/themes/califrut-harvest/tools/setup-site.php
 *
 * Pages that were already set up by this script are left alone, so edits made in WP Admin are safe.
 *
 * @package CalifrutHarvest
 */

if ( PHP_SAPI !== 'cli' || ! defined( 'ABSPATH' ) || ! function_exists( 'califrut_get_product' ) ) {
	exit( 1 );
}
require_once ABSPATH . 'wp-admin/includes/image.php';

switch_theme( 'califrut-harvest' );
$cf_dir = WP_CONTENT_DIR . '/themes/califrut-harvest/assets/img/fruit/';

/* Page pictures go to the media library, so they can be replaced in the editor. */
$cf_media = static function ( $name, $alt ) use ( $cf_dir ) {
	$found = get_posts(
		array(
			'post_type'   => 'attachment',
			'post_status' => 'inherit',
			'name'        => 'califrut-' . $name,
			'numberposts' => 1,
		)
	);
	if ( $found ) {
		$id = $found[0]->ID;
	} else {
		$file = wp_upload_bits( 'califrut-' . $name . '.webp', null, file_get_contents( $cf_dir . $name . '.webp' ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( $file['error'] ) {
			WP_CLI::error( $file['error'] );
		}
		$id = wp_insert_attachment(
			array(
				'post_mime_type' => 'image/webp',
				'post_title'     => 'Califrut ' . $name,
				'post_name'      => 'califrut-' . $name,
				'post_status'    => 'inherit',
			),
			$file['file']
		);
		wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $file['file'] ) );
		update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	}
	return array( $id, wp_get_attachment_url( $id ), $alt );
};

/* Block markup helpers: group, heading, paragraph, buttons, image, section block. */
$g   = static function ( $class, $inner, $tag = 'div', $id = '' ) {
	$atts = 'div' === $tag ? array( 'className' => $class ) : array(
		'tagName'   => $tag,
		'className' => $class,
	);
	return '<!-- wp:group ' . wp_json_encode( $atts ) . ' -->' . "\n<{$tag}" . ( $id ? ' id="' . $id . '"' : '' ) . " class=\"wp-block-group {$class}\">" . implode( "\n\n", (array) $inner ) . "</{$tag}>\n<!-- /wp:group -->";
};
$h   = static function ( $text, $level = 2 ) {
	return '<!-- wp:heading' . ( 2 === $level ? '' : ' {"level":' . $level . '}' ) . " -->\n<h{$level} class=\"wp-block-heading\">{$text}</h{$level}>\n<!-- /wp:heading -->";
};
$p   = static function ( $text, $class = '' ) {
	return '<!-- wp:paragraph' . ( $class ? ' {"className":"' . $class . '"}' : '' ) . " -->\n<p" . ( $class ? ' class="' . $class . '"' : '' ) . ">{$text}</p>\n<!-- /wp:paragraph -->";
};
$b   = static function ( $buttons ) {
	$html = '';
	foreach ( $buttons as $button ) {
		$style = isset( $button[2] ) ? 'is-style-' . $button[2] : '';
		$html .= '<!-- wp:button' . ( $style ? ' {"className":"' . $style . '"}' : '' ) . " -->\n<div class=\"wp-block-button" . ( $style ? ' ' . $style : '' ) . '"><a class="wp-block-button__link wp-element-button" href="' . esc_url( home_url( $button[1] ) ) . "\">{$button[0]}</a></div>\n<!-- /wp:button -->";
	}
	return "<!-- wp:buttons -->\n<div class=\"wp-block-buttons\">{$html}</div>\n<!-- /wp:buttons -->";
};
$img = static function ( $media, $class = '' ) {
	$atts = array(
		'id'              => $media[0],
		'sizeSlug'        => 'full',
		'linkDestination' => 'none',
	) + ( $class ? array( 'className' => $class ) : array() );
	return '<!-- wp:image ' . wp_json_encode( $atts ) . " -->\n<figure class=\"wp-block-image size-full" . ( $class ? ' ' . $class : '' ) . '"><img src="' . esc_url( $media[1] ) . '" alt="' . esc_attr( $media[2] ) . '" class="wp-image-' . $media[0] . "\"/></figure>\n<!-- /wp:image -->";
};
$x   = static function ( $name ) {
	return '<!-- wp:califrut-harvest/' . $name . ' /-->';
};

/* Sections used on more than one page. */
$cf_steps = '';
foreach ( array(
	'Select' => 'Fruit is chosen at optimal ripeness for color, flavor and texture.',
	'Clean'  => 'It is sorted and washed, then peeled or pitted where the product calls for it.',
	'Cut'    => 'Halves, quarters, slices, dice or chunks, to the size you need.',
	'Freeze' => 'IQF cuts are frozen piece by piece, so they stay separate in the bag.',
	'Pack'   => 'From 400 g retail bags to 25 kg industrial packs.',
) as $cf_step => $cf_text ) {
	$cf_steps .= "<!-- wp:list-item -->\n<li><strong>{$cf_step}</strong> {$cf_text}</li>\n<!-- /wp:list-item -->";
}
$cf_steps = "<!-- wp:list {\"ordered\":true} -->\n<ol class=\"wp-block-list\">{$cf_steps}</ol>\n<!-- /wp:list -->";

$cf_titled = static function ( $class, $id, $title, $text, $block, $level = 2 ) use ( $g, $h, $p, $x ) {
	return $g( $class, $g( 'w', array( $g( 'head', array( $h( $title, $level ), $p( $text ) ) ), $x( $block ) ) ), 'section', $id );
};
$cf_make   = $g( 'make', $g( 'w', array( $g( 'make-text', array( $h( 'From ripe fruit to free-flowing pieces' ), $cf_steps ) ), $img( $cf_media( 'apricot', 'Frozen apricots, whole and halved' ) ) ) ), 'section', 'prepared' );
$cf_cuts   = static function ( $class ) use ( $cf_titled ) {
	return $cf_titled( $class, 'by-cut', 'Start with the cut', 'Sizes are indicative. Custom cuts are available on request, subject to confirmation.', 'browse-cuts' );
};
$cf_cal    = $cf_titled( 'sec flush', 'harvest', 'Plan around the harvest', 'Pick a month to see what is being harvested. Outside these months, supply of most fruits depends on stock.', 'harvest' );
$cf_size   = $cf_titled( 'sec pale', 'sizes', 'Pack sizes by fruit', 'Other packaging types and sizes follow your requirements, subject to confirmation.', 'pack-sizes' );
$cf_line   = static function ( $class, $title, $level ) use ( $cf_titled ) {
	return $cf_titled( 'line ' . $class, 'packaging', $title, 'Available sizes vary by fruit. Shown here: IQF strawberries.', 'pack-lineup', $level );
};
$cf_end    = static function ( $title, $text ) use ( $g, $h, $p, $b ) {
	return $g( 'end', $g( 'w', array( $g( 'end-text', array( $h( $title ), $p( $text ) ) ), $b( array( array( 'Request a quote', '/request-a-quote/', 'lime' ) ) ) ) ), 'section' );
};
$cf_form   = '<!-- wp:califrut/quote-form /-->';

/* Slug => title, meta description, sections. */
$cf_pages = array(
	'home'                        => array(
		'Home',
		'IQF and frozen Egyptian fruit for importers, distributors and food manufacturers.',
		array(
			$g(
				'pcs',
				array(
					$x( 'fruit-pieces' ),
					$g(
						'txt',
						array(
							$h( 'Egyptian fruit, every piece frozen on its own', 1 ),
							$p( 'Individually quick frozen cuts stay separate, so you can pour, weigh and portion them straight from the freezer.' ),
							$b( array( array( 'Request a quote', '/request-a-quote/', 'lime' ), array( 'See the range', '/products/', 'line' ) ) ),
						)
					),
				),
				'section'
			),
			$g( 'sec', $x( 'catalogue' ), 'section', 'products' ),
			$x( 'fruit-stage' ),
			$cf_cuts( 'sec' ),
			$cf_make,
			$cf_line( 'b', 'Packed for retail, foodservice and industry', 2 ),
			$g( 'w pl', array( $p( '<strong>Your brand on the pack.</strong> Private label is available on request, with packaging type, size and branding to your requirements, subject to confirmation.' ), $b( array( array( 'See packaging options', '/packaging-and-private-label/' ) ) ) ) ),
			$g( 'sec pale quote', $g( 'w', array( $g( 'quote-text', array( $h( 'Tell us what you need' ), $p( 'Choose a fruit, cut and pack size, and add your quantity and destination.' ), $img( $cf_media( 'pomegranate', '' ) ) ) ), $cf_form ) ), 'section', 'quote' ),
		),
	),
	'products'                    => array(
		'Products',
		'Seven Egyptian frozen fruits in 51 cuts, grades and forms. Search by fruit or browse by cut.',
		array(
			$g( 'hero', array( $g( 'w', array( $h( 'Seven fruits, 51 ways to buy them', 1 ), $g( 'hero-text', $p( 'Whole fruit, halves, slices, dice, arils, pulp and purée. 100% fruit, with no added sugar, preservatives or artificial colors.' ) ) ) ), $x( 'fruit-table' ) ), 'section' ),
			$g( 'sec', $x( 'catalogue' ), 'section' ),
			$cf_cuts( 'sec flush' ),
			$cf_end( 'Looking for another size?', 'Custom cuts and calibers are available on request, subject to confirmation.' ),
		),
	),
	'catalogue'                   => array(
		'Catalogue',
		'Every Califrut product with its harvest months and the pack sizes it comes in.',
		array(
			$g( 'ph', $g( 'w', array( $h( 'Catalogue and harvest calendar', 1 ), $p( 'Open a fruit for its cuts and specifications, see when it is harvested and check which pack sizes it comes in.' ) ) ), 'section' ),
			$g( 'sec', $g( 'w', array( $h( 'Our products' ), $x( 'product-list' ) ) ), 'section' ),
			$cf_cal,
			$cf_size,
			$cf_end( 'Ready for prices?', 'Send the fruit, cut, pack size, quantity and destination.' ),
		),
	),
	'packaging-and-private-label' => array(
		'Packaging',
		'Retail bags, foodservice bags, export cartons and industrial packs from 400 g to 25 kg, with private label on request.',
		array(
			$cf_line( 'g', 'From the freezer aisle to the factory floor', 1 ),
			$g(
				'sec near',
				$g(
					'w',
					$g(
						'label lab2',
						array(
							$g( 'label-text', array( $h( 'Egyptian frozen fruit for your brand' ), $p( 'Private label is available on request. Tell us the packaging type, size and branding you have in mind, and we will confirm what is possible.' ), $b( array( array( 'Ask about private label', '/request-a-quote/' ) ) ) ) ),
							$g( 'shotp', array( $img( $cf_media( 'pack-1kg', 'Califrut IQF strawberries, 1 kg bag' ), 'bag' ), $img( $cf_media( 'strawberries', '' ), 'pile' ) ) ),
						)
					)
				),
				'section',
				'private-label'
			),
			$cf_size,
			$cf_end( 'Need a different pack?', 'Custom packaging follows your requirements, subject to confirmation.' ),
		),
	),
	'about'                       => array(
		'About',
		'Califrut Egypt for Food Industry supplies frozen Egyptian fruit to importers, distributors and food manufacturers.',
		array(
			$g( 'abh', $g( 'w', array( $g( 'abh-text', array( $h( 'We freeze Egyptian fruit at its ripest', 1 ), $p( 'Califrut Egypt for Food Industry supplies frozen fruit to importers, distributors and food manufacturers.' ) ) ), $img( $cf_media( 'figs-green', 'Frozen green figs, whole and halved' ) ) ) ), 'section' ),
			$g( 'sec', $g( 'w intro', array( $h( 'Grown in Egypt, cut to your specification' ), $g( 'intro-text', array( $p( 'We work with seven Egyptian fruits: strawberries, mango, guava, pomegranate, peach, apricot and figs. Each is selected at optimal ripeness, then prepared in the cut and size the customer asks for.' ), $p( 'Every product is 100% fruit, with no added sugar, preservatives or artificial colors.' ) ) ) ) ), 'section' ),
			$cf_make,
			$g(
				'sec',
				$g(
					'w',
					array(
						$h( 'Who we supply' ),
						$g(
							'who',
							array(
								$g( 'who-row', array( $h( 'Importers', 3 ), $p( '10 kg export cartons and larger bulk formats, with supply planned around the Egyptian harvest and available stock.' ) ) ),
								$g( 'who-row', array( $h( 'Distributors', 3 ), $p( 'Retail bags from 400 g and foodservice bags of 1 kg and 2.5 kg, under the Califrut name or your own private label.' ) ) ),
								$g( 'who-row', array( $h( 'Food manufacturers', 3 ), $p( 'Diced, sliced and chunked fruit to specification, guava and fig pulp, mango, guava and fig purée, and industrial packs up to 25 kg.' ) ) ),
							)
						),
					)
				),
				'section'
			),
			$cf_cal,
			$cf_end( 'Let us know what you are looking for', 'Send the fruit, cut, pack size, quantity and destination.' ),
		),
	),
	'contact'                     => array(
		'Contact',
		'Contact Califrut about Egyptian frozen fruit, packaging and private label.',
		array(
			$g( 'ph', $g( 'w', array( $h( 'Talk to us about frozen fruit', 1 ), $p( 'Ask about a product, a custom cut, packaging or private label. For prices, send a quote request.' ) ) ), 'section' ),
			$g( 'sec facts', $g( 'w', $x( 'contact-facts' ) ), 'section' ),
			$cf_end( 'Need a price?', 'Send the fruit, cut, pack size, quantity and destination.' ),
		),
	),
	'request-a-quote'             => array(
		'Request a Quote',
		'Request a quote for Egyptian frozen fruit: choose the product, cut and pack size, and tell us your quantity and destination.',
		array(
			$g( 'sec pale ct', $g( 'w', array( $g( 'ct-text', array( $h( 'Request a quote', 1 ), $p( 'Tell us the fruit, cut, pack size, quantity and destination, and we will prepare a quote.', 'lead' ), $x( 'contact-facts' ) ) ), $cf_form ) ), 'section' ),
		),
	),
);

$cf_ids = array();
foreach ( $cf_pages as $cf_slug => $cf_page ) {
	$cf_post = get_page_by_path( $cf_slug );
	if ( $cf_post && get_post_meta( $cf_post->ID, '_califrut_harvest_page', true ) ) {
		$cf_ids[ $cf_slug ] = $cf_post->ID;
		WP_CLI::log( "kept    /{$cf_slug}/" );
		continue;
	}
	if ( $cf_post ) {
		delete_post_meta( $cf_post->ID, '_wp_page_template' ); // Named a template of the previous theme.
	}
	$cf_id = wp_insert_post(
		wp_slash(
			array(
				'ID'             => $cf_post ? $cf_post->ID : 0,
				'post_type'      => 'page',
				'post_status'    => 'publish',
				'post_name'      => $cf_slug,
				'post_title'     => $cf_page[0],
				'post_excerpt'   => $cf_page[1],
				'post_content'   => implode( "\n\n", $cf_page[2] ),
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			)
		),
		true
	);
	if ( is_wp_error( $cf_id ) ) {
		WP_CLI::error( $cf_slug . ': ' . $cf_id->get_error_message() );
	}
	update_post_meta( $cf_id, '_califrut_harvest_page', 1 );
	$cf_ids[ $cf_slug ] = $cf_id;
	WP_CLI::log( "written /{$cf_slug}/" );
}

/* One-line product introductions, only where none has been written. */
foreach ( array(
	'iqf-strawberries'      => 'Natural red color, sweet flavor and distinctive aroma, with pieces that stay individually separated.',
	'iqf-mango'             => 'Naturally sweet, with a vibrant golden color and rich tropical aroma.',
	'frozen-guava'          => 'Sweet, aromatic fruit with white, pink or red flesh, as IQF cuts, pulp and purée.',
	'iqf-pomegranate-arils' => 'Separated arils with a juicy texture and distinctive sweet-tart flavor, graded by color and size.',
	'iqf-peach'             => 'Washed, peeled, pitted and cut to specification, with a sweet flavor and juicy texture.',
	'iqf-apricot'           => 'Golden-orange fruit with a distinctive sweet-tart flavor, sorted, washed and pitted.',
	'frozen-figs'           => 'Naturally sweet figs with a distinctive aroma, whole or cut, and as pulp or purée.',
) as $cf_slug => $cf_text ) {
	$cf_product = califrut_get_product( $cf_slug );
	if ( $cf_product && '' === get_post_field( 'post_excerpt', $cf_product['id'] ) ) {
		wp_update_post(
			wp_slash(
				array(
					'ID'           => $cf_product['id'],
					'post_excerpt' => $cf_text,
				)
			)
		);
	}
}

/* Menus. */
$cf_locations = array();
foreach ( array(
	'primary' => array( 'Califrut main', array( 'home', 'products', 'catalogue', 'packaging-and-private-label', 'about', 'contact' ) ),
	'footer'  => array( 'Califrut footer', array( 'catalogue', 'packaging-and-private-label', 'about', 'contact' ) ),
) as $cf_location => $cf_menu ) {
	$cf_object = wp_get_nav_menu_object( $cf_menu[0] );
	if ( $cf_object ) {
		$cf_locations[ $cf_location ] = $cf_object->term_id;
		continue;
	}
	$cf_menu_id = wp_create_nav_menu( $cf_menu[0] );
	foreach ( $cf_menu[1] as $cf_order => $cf_slug ) {
		wp_update_nav_menu_item(
			$cf_menu_id,
			0,
			array(
				'menu-item-object-id' => $cf_ids[ $cf_slug ],
				'menu-item-object'    => 'page',
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
				'menu-item-position'  => $cf_order + 1,
			)
		);
	}
	$cf_locations[ $cf_location ] = $cf_menu_id;
}
set_theme_mod( 'nav_menu_locations', $cf_locations );
update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $cf_ids['home'] );
flush_rewrite_rules();
WP_CLI::success( 'Theme: ' . get_option( 'stylesheet' ) . ', products: ' . count( califrut_get_products() ) );
