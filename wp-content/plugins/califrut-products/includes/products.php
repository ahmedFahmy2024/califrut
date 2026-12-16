<?php
/**
 * Product data: the meta schema, the one-time seed and the read API used by every block.
 *
 * @package CalifrutProducts
 */

defined( 'ABSPATH' ) || exit;

const CALIFRUT_MONTHS      = array( 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec' );
const CALIFRUT_OTHER_CUT   = 'Other or not sure (describe in the notes)';
const CALIFRUT_CUSTOM_PACK = 'Custom packaging / Private label';

/**
 * Product meta fields. Each is stored as `_califrut_<key>`.
 *
 * Types: text, textarea, lines (array of strings) or rows (array of arrays).
 *
 * @return array<string, array<string, string>>
 */
function califrut_product_fields() {
	return array(
		'origin'          => array(
			'label' => 'Country of origin',
			'type'  => 'text',
		),
		'varieties_label' => array(
			'label' => 'Varieties heading',
			'type'  => 'text',
		),
		'varieties'       => array(
			'label' => 'Varieties',
			'type'  => 'textarea',
		),
		'ingredients'     => array(
			'label' => 'Ingredients',
			'type'  => 'textarea',
		),
		'season'          => array(
			'label' => 'Production season',
			'type'  => 'textarea',
		),
		'season_short'    => array(
			'label' => 'Season label on cards',
			'type'  => 'text',
		),
		'months'          => array(
			'label' => 'Harvest calendar, January to December',
			'type'  => 'text',
			'help'  => 'Twelve characters: P peak, M main, E extended, S secondary, - none.',
		),
		'forms_summary'   => array(
			'label' => 'Forms, short list for cards',
			'type'  => 'text',
		),
		'forms_intro'     => array(
			'label' => 'Forms introduction',
			'type'  => 'textarea',
		),
		'forms'           => array(
			'label' => 'Forms and sizes',
			'type'  => 'rows',
			'help'  => 'One per line: Name | Size | image file or URL',
		),
		'sizes'           => array(
			'label' => 'Sizes and calibers',
			'type'  => 'rows',
			'help'  => 'One per line: Form | Size',
		),
		'options'         => array(
			'label' => 'Product options and notes',
			'type'  => 'lines',
			'help'  => 'One per line.',
		),
		'packaging'       => array(
			'label' => 'Packaging',
			'type'  => 'rows',
			'help'  => 'One per line: Label | Use | code=container, code=container. Codes: 400g, 500g, 1kg, 2.5kg, 5kg, 10kg, 20kg, 25kg, custom.',
		),
		'storage'         => array(
			'label' => 'Storage, shelf life, Brix and HS code',
			'type'  => 'textarea',
			'help'  => 'Empty shows a [NEEDS CLIENT] marker on the product page.',
		),
		'season_note'     => array(
			'label' => 'Open question: season',
			'type'  => 'text',
			'help'  => 'Shown as [NEEDS CLIENT: ...]. Clear it once answered.',
		),
		'forms_note'      => array(
			'label' => 'Open question: forms',
			'type'  => 'text',
		),
		'packaging_note'  => array(
			'label' => 'Open question: packaging',
			'type'  => 'text',
		),
		'image'           => array(
			'label' => 'Temporary illustration file',
			'type'  => 'text',
			'help'  => 'Used only until a featured image (a real photograph) is set.',
		),
	);
}

/**
 * Create the seven products if they do not exist yet. Existing products are never overwritten.
 */
function califrut_seed_products() {
	$catalog = require CALIFRUT_PRODUCTS_DIR . 'includes/catalog.php';
	foreach ( $catalog as $slug => $data ) {
		$existing = get_posts(
			array(
				'post_type'   => 'califrut_product',
				'name'        => $slug,
				'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future' ),
				'numberposts' => 1,
				'fields'      => 'ids',
			)
		);
		if ( $existing ) {
			continue;
		}
		$meta = array();
		foreach ( array_keys( califrut_product_fields() ) as $key ) {
			if ( isset( $data[ $key ] ) ) {
				$meta[ '_califrut_' . $key ] = wp_slash( $data[ $key ] );
			}
		}
		wp_insert_post(
			array(
				'post_type'    => 'califrut_product',
				'post_status'  => 'publish',
				'post_name'    => $slug,
				'post_title'   => wp_slash( $data['title'] ),
				'post_content' => wp_slash( $data['description'] ),
				'menu_order'   => $data['number'],
				'meta_input'   => $meta,
			)
		);
	}
}

/**
 * All published products in catalogue order, keyed by slug.
 *
 * @return array<string, array<string, mixed>>
 */
function califrut_get_products() {
	static $products = null;
	if ( null !== $products ) {
		return $products;
	}
	$products = array();
	$posts    = get_posts(
		array(
			'post_type'   => 'califrut_product',
			'post_status' => 'publish',
			'numberposts' => -1,
			'orderby'     => 'menu_order',
			'order'       => 'ASC',
		)
	);
	foreach ( $posts as $post ) {
		$product = array(
			'id'          => $post->ID,
			'slug'        => $post->post_name,
			'name'        => $post->post_title,
			'number'      => $post->menu_order,
			'url'         => get_permalink( $post ),
			'description' => $post->post_content,
		);
		foreach ( califrut_product_fields() as $key => $field ) {
			$value           = get_post_meta( $post->ID, '_califrut_' . $key, true );
			$is_list         = in_array( $field['type'], array( 'rows', 'lines' ), true );
			$product[ $key ] = $is_list ? ( is_array( $value ) ? $value : array() ) : (string) $value;
		}
		$product['months']            = str_pad( substr( $product['months'], 0, 12 ), 12, '-' );
		$products[ $product['slug'] ] = $product;
	}
	return $products;
}

/**
 * One product by slug.
 *
 * @param string $slug Product slug.
 * @return array<string, mixed>|null
 */
function califrut_get_product( $slug ) {
	$products = califrut_get_products();
	return $products[ $slug ] ?? null;
}

/**
 * Products in harvest order, starting from December so the calendar reads as a diagonal.
 *
 * @return array<string, array<string, mixed>>
 */
function califrut_get_products_by_harvest() {
	$products = califrut_get_products();
	$start    = static function ( $product ) {
		for ( $i = 0; $i < 12; $i++ ) {
			if ( in_array( $product['months'][ ( $i + 11 ) % 12 ], array( 'P', 'M' ), true ) ) {
				return $i;
			}
		}
		return 12;
	};
	uasort(
		$products,
		static function ( $a, $b ) use ( $start ) {
			return $start( $a ) <=> $start( $b );
		}
	);
	return $products;
}

/**
 * The label used for a form in the quote form, for example "IQF Mango Slices (Indicative thickness: 4-6 mm)".
 *
 * @param array<int, string> $form Form row.
 * @return string
 */
function califrut_cut_label( $form ) {
	return $form[0] . ( empty( $form[1] ) ? '' : ' (' . $form[1] . ')' );
}

/**
 * Labels a buyer can pick as "form or cut" for a product.
 *
 * @param array<string, mixed> $product Product data.
 * @return string[]
 */
function califrut_product_cuts( $product ) {
	$cuts = array_map( 'califrut_cut_label', $product['forms'] );
	// Calibrated arils are listed as a size on the sheet, but buyers order them like a cut.
	foreach ( $product['sizes'] as $size ) {
		if ( 0 === stripos( $size[0], 'Calibrated' ) ) {
			$cuts[] = califrut_cut_label( $size );
		}
	}
	$cuts[] = CALIFRUT_OTHER_CUT;
	return $cuts;
}

/**
 * Packaging a buyer can pick for a product.
 *
 * @param array<string, mixed> $product Product data.
 * @return array<int, array{label: string, codes: string[]}>
 */
function califrut_product_packs( $product ) {
	$packs = array();
	// Shown on the strawberry packaging sheet but not on the product sheet, so offered with its caveat.
	if ( false !== strpos( $product['packaging_note'], '400 g / 500 g' ) ) {
		$packs[] = array(
			'label' => '400 g / 500 g bags (optional retail sizes, to be confirmed)',
			'codes' => array( '400g', '500g' ),
		);
	}
	foreach ( $product['packaging'] as $row ) {
		$codes = array_map( 'strval', array_keys( $row[2] ?? array() ) );
		if ( ! in_array( 'custom', $codes, true ) ) {
			$packs[] = array(
				'label' => $row[0],
				'codes' => $codes,
			);
		}
	}
	$packs[] = array(
		'label' => CALIFRUT_CUSTOM_PACK,
		'codes' => array( 'custom' ),
	);
	return $packs;
}

/**
 * Quote page URL, with optional preselection.
 *
 * @param array<string, string> $args product, cut, pack or extra.
 * @return string
 */
function califrut_quote_url( $args = array() ) {
	return add_query_arg( array_map( 'rawurlencode', $args ), home_url( '/request-a-quote/' ) );
}

/**
 * Image URL for a catalogue illustration: a bundled file name or a full URL.
 *
 * @param string $file File name or URL.
 * @return string
 */
function califrut_image_url( $file ) {
	if ( '' === $file ) {
		return '';
	}
	return preg_match( '#^https?://#', $file ) ? $file : CALIFRUT_PRODUCTS_URL . 'assets/img/' . $file;
}
