<?php
/**
 * Presentation data for the products. Facts come from the Califrut Products plugin; only colors
 * and cut-out pictures are set here.
 *
 * @package CalifrutHarvest
 */

defined( 'ABSPATH' ) || exit;

const CALIFRUT_HARVEST_PACKS = array( '400g', '500g', '1kg', '2.5kg', '5kg', '10kg', '20kg', '25kg' );

/**
 * Stage background, text color, calendar color, and cut-outs for the stage and the card.
 *
 * @param string $slug   Product slug.
 * @param int    $number Product number, used to pick colors for products added later.
 * @return string[]
 */
function califrut_harvest_look( $slug, $number ) {
	$looks = array(
		'iqf-strawberries'      => array( '#ffa3b5', '#5a0014', '#d21f34', 'strawberries', 'strawberries' ),
		'iqf-mango'             => array( '#1d4fc4', '#ffe27a', '#f2a20c', 'mango-fingers', 'mango-dices' ),
		'frozen-guava'          => array( '#1f6b45', '#f2f6b4', '#a9b52b', 'guava', 'guava' ),
		'iqf-pomegranate-arils' => array( '#f7c9ba', '#5c0a1e', '#8e1230', 'pomegranate', 'pomegranate' ),
		'iqf-peach'             => array( '#6a1b4d', '#ffd3a6', '#f07f3c', 'peach', 'peach' ),
		'iqf-apricot'           => array( '#113f3b', '#ffc98a', '#e8820e', 'apricot', 'apricot-halves' ),
		'frozen-figs'           => array( '#cbdc6c', '#3a1238', '#5b2a4f', 'figs', 'figs' ),
	);
	if ( isset( $looks[ $slug ] ) ) {
		return $looks[ $slug ];
	}
	$spare = array_values( $looks )[ abs( $number ) % count( $looks ) ];
	return array( $spare[0], $spare[1], $spare[2], '', '' );
}

/**
 * Theme image URL.
 *
 * @param string $name File name without extension, inside assets/img/fruit.
 * @return string
 */
function califrut_harvest_img( $name ) {
	return get_theme_file_uri( 'assets/img/fruit/' . $name . '.webp' );
}

/**
 * "IQF Strawberry Halves" to "Halves": the form name without the product it belongs to.
 *
 * @param string $form Form name.
 * @param string $name Product name.
 * @return string
 */
function califrut_harvest_form_name( $form, $name ) {
	$words = array( 'IQF', 'Frozen' );
	foreach ( explode( ' ', preg_replace( '/\b(IQF|Frozen|Arils)\b/i', '', $name ) ) as $word ) {
		if ( '' !== $word ) {
			$words[] = preg_quote( preg_replace( '/(ies|y|s)$/i', '', $word ), '/' ) . '\w*';
		}
	}
	$short = trim( preg_replace( '/\s+/', ' ', preg_replace( '/\b(' . implode( '|', $words ) . ')(?!\w)/iu', '', $form ) ) );
	return '' === $short ? $form : ucfirst( mb_strtolower( $short ) );
}

/**
 * The cut group a form is listed under.
 *
 * @param string $name Short form name.
 * @return string
 */
function califrut_harvest_cut_group( $name ) {
	$groups = array(
		'Arils'          => '/aril/i',
		'Pulp and purée' => '/pulp|pur[ée]e/iu',
		'Halves'         => '/hal(f|ves)/i',
		'Quarters'       => '/quarter/i',
		'Slices'         => '/slice|finger/i',
		'Diced'          => '/dice|chopped/i',
		'Chunks'         => '/chunk|crumble|piece/i',
	);
	foreach ( $groups as $group => $pattern ) {
		if ( preg_match( $pattern, $name ) ) {
			return $group;
		}
	}
	return 'Whole';
}

/**
 * Month numbers as text: "December to May".
 *
 * @param int[] $months Month indexes, 0 to 11.
 * @return string
 */
function califrut_harvest_range( $months ) {
	$names = array( 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December' );
	if ( count( $months ) >= 12 ) {
		return 'all year';
	}
	$parts = array();
	foreach ( $months as $month ) {
		if ( in_array( ( $month + 11 ) % 12, $months, true ) ) {
			continue;
		}
		$last = $month;
		while ( in_array( ( $last + 1 ) % 12, $months, true ) ) {
			$last = ( $last + 1 ) % 12;
		}
		$parts[] = $names[ $month ] . ( $last === $month ? '' : ' to ' . $names[ $last ] );
	}
	return implode( ' and ', $parts );
}

/**
 * Harvest sentence built from the twelve-letter calendar code.
 *
 * @param string $code Twelve characters: P, M, E, S or -.
 * @return string
 */
function califrut_harvest_text( $code ) {
	$at    = static function ( $letters ) use ( $code ) {
		return array_values(
			array_filter(
				range( 0, 11 ),
				static function ( $i ) use ( $code, $letters ) {
					return false !== strpos( $letters, $code[ $i ] );
				}
			)
		);
	};
	$parts = array();
	if ( $at( 'PM' ) ) {
		$parts[] = califrut_harvest_range( $at( 'PM' ) );
	}
	if ( $at( 'P' ) && $at( 'M' ) ) {
		$parts[] = 'peak ' . califrut_harvest_range( $at( 'P' ) );
	}
	if ( $at( 'E' ) ) {
		$parts[] = 'extended ' . califrut_harvest_range( $at( 'PME' ) );
	}
	if ( $at( 'S' ) ) {
		$parts[] = 'second crop ' . califrut_harvest_range( $at( 'S' ) );
	}
	return ucfirst( implode( ', ', $parts ) );
}

/**
 * Every published product, ready for the templates.
 *
 * @return array<string, array<string, mixed>>
 */
function califrut_harvest_fruits() {
	static $fruits = null;
	if ( null !== $fruits ) {
		return $fruits;
	}
	$fruits = array();
	if ( ! function_exists( 'califrut_get_products' ) ) {
		return $fruits;
	}
	foreach ( califrut_get_products() as $slug => $product ) {
		$look    = califrut_harvest_look( $slug, (int) $product['number'] );
		$code    = $product['months'];
		$main    = false !== strpos( $code, 'P' ) ? 'P' : 'M';
		$months  = array();
		$packs   = array();
		$forms   = array();
		$photo   = get_the_post_thumbnail_url( $product['id'], 'large' );
		$spare   = $photo ? $photo : califrut_image_url( $product['image'] );
		$grouped = preg_replace( '/^(IQF|Frozen)\s+/i', '', $product['name'] );

		for ( $i = 0; $i < 12; $i++ ) {
			$months[ $i ] = '-' === $code[ $i ] ? '' : ( $main === $code[ $i ] ? 'main' : ( 'S' === $code[ $i ] ? 'second' : 'ext' ) );
		}
		foreach ( $product['packaging'] as $row ) {
			$packs = array_merge( $packs, array_map( 'strval', array_keys( $row[2] ?? array() ) ) );
		}
		foreach ( $product['forms'] as $form ) {
			$short   = califrut_harvest_form_name( $form[0], $product['name'] );
			$forms[] = array(
				'name'  => $short,
				'spec'  => $form[1] ?? '',
				'img'   => califrut_image_url( $form[2] ?? '' ),
				'group' => califrut_harvest_cut_group( $short ),
				'quote' => califrut_quote_url(
					array(
						'product' => $slug,
						'cut'     => califrut_cut_label( $form ),
					)
				),
			);
		}
		$fruits[ $slug ] = array(
			'product' => $product,
			'slug'    => $slug,
			'full'    => $product['name'],
			'title'   => $grouped, // "Pomegranate Arils".
			'name'    => preg_replace( '/\s+Arils$/i', '', $grouped ), // "Pomegranate".
			'kind'    => preg_match( '/^(IQF|Frozen)\b/i', $product['name'], $kind ) ? $kind[1] : 'Frozen',
			'line'    => get_post_field( 'post_excerpt', $product['id'] ) ? get_post_field( 'post_excerpt', $product['id'] ) : wp_trim_words( $product['description'], 18, '...' ),
			'harvest' => califrut_harvest_text( $code ),
			'months'  => $months,
			'packs'   => $packs,
			'forms'   => $forms,
			'more'    => count( $forms ) . ( preg_match( '/Arils$/i', $grouped ) ? ' grades' : ' forms' ),
			'url'     => $product['url'],
			'bg'      => $look[0],
			'k'       => $look[1],
			'color'   => $look[2],
			'img'     => $look[3] ? califrut_harvest_img( $look[3] ) : $spare,
			'card'    => $photo ? $photo : ( $look[4] ? califrut_harvest_img( $look[4] ) : $spare ),
		);
	}
	return $fruits;
}

/**
 * Pack code for display: "2.5kg" to "2.5 kg".
 *
 * @param string $code Pack code.
 * @return string
 */
function califrut_harvest_pack_label( $code ) {
	return preg_replace( '/(\d)(kg|g)$/', '$1 $2', $code );
}

/**
 * A contact fact as HTML. Empty for visitors until it is filled in; editors see what is missing.
 *
 * @param string $key Field key.
 * @return string
 */
function califrut_harvest_contact( $key ) {
	if ( ! function_exists( 'califrut_contact_value' ) ) {
		return '';
	}
	$values = (array) get_option( 'califrut_contact', array() );
	if ( '' === trim( (string) ( $values[ $key ] ?? '' ) ) && ! current_user_can( 'edit_pages' ) ) {
		return '';
	}
	return califrut_contact_value( $key );
}
