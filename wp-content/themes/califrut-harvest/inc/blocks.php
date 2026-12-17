<?php
/**
 * Server-rendered sections, available in the editor under "Califrut sections".
 *
 * @package CalifrutHarvest
 */

defined( 'ABSPATH' ) || exit;

const CALIFRUT_HARVEST_CHECK = '<svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.6" role="img" aria-label="Available"><path d="m3 10.5 4.5 4.5L17 5"/></svg>';
const CALIFRUT_HARVEST_PLUS  = '<svg viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M9 2v14M2 9h14"/></svg>';

add_filter(
	'block_categories_all',
	static function ( $categories ) {
		array_unshift(
			$categories,
			array(
				'slug'  => 'califrut-sections',
				'title' => 'Califrut sections',
			)
		);
		return $categories;
	}
);

add_action(
	'init',
	static function () {
		$blocks = array(
			'catalogue'     => array( 'Product catalogue', 'Searchable cards for every published product.', array( 'heading' => 'Product catalogue' ) ),
			'fruit-stage'   => array( 'Fruit selector', 'Large colored panel that changes with the chosen fruit.', array() ),
			'browse-cuts'   => array( 'Browse by cut', 'Tabs that list every form by cut.', array() ),
			'harvest'       => array( 'Harvest calendar', 'Twelve-month calendar from the product data.', array() ),
			'pack-sizes'    => array( 'Pack sizes table', 'Pack sizes listed for each fruit.', array() ),
			'pack-lineup'   => array( 'Pack pictures', 'The five strawberry packs side by side.', array() ),
			'product-list'  => array( 'Product list', 'One row per product with its harvest and sheet.', array() ),
			'fruit-table'   => array( 'Fruit row', 'The row of fruit under a green page heading.', array() ),
			'fruit-pieces'  => array( 'Loose pieces', 'Frozen pieces that move around the home page heading.', array() ),
			'contact-facts' => array( 'Contact details', 'Details from Settings > Califrut Contact.', array() ),
		);
		foreach ( $blocks as $name => $block ) {
			$attributes = array();
			foreach ( $block[2] as $key => $default ) {
				$attributes[ $key ] = array(
					'type'    => 'string',
					'default' => $default,
				);
			}
			register_block_type(
				'califrut-harvest/' . $name,
				array(
					'api_version'     => 3,
					'title'           => $block[0],
					'description'     => $block[1],
					'category'        => 'califrut-sections',
					'icon'            => 'carrot',
					'attributes'      => $attributes,
					'supports'        => array(
						'html'         => false,
						'autoRegister' => true, // PHP-only block: the editor previews it through the server.
					),
					'render_callback' => static function ( $atts ) use ( $name ) {
						return call_user_func( 'califrut_harvest_render_' . str_replace( '-', '_', $name ), (array) $atts );
					},
				)
			);
		}
	}
);

/**
 * Join names for a sentence.
 *
 * @param string[] $items Items.
 * @return string
 */
function califrut_harvest_join( $items ) {
	$last = array_pop( $items );
	return $items ? implode( ', ', $items ) . ' and ' . $last : (string) $last;
}

/**
 * Catalogue cards with search.
 *
 * @param array<string, string> $atts Attributes.
 * @return string
 */
function califrut_harvest_render_catalogue( $atts ) {
	$cards = '';
	foreach ( califrut_harvest_fruits() as $fruit ) {
		$names  = wp_list_pluck( $fruit['forms'], 'name' );
		$short  = preg_replace( '/ arils$/', '', $names );
		$search = strtolower( remove_accents( $fruit['full'] . ' ' . $fruit['product']['varieties'] . ' ' . implode( ' ', $names ) ) );
		$cards .= sprintf(
			'<article class="card" data-s="%1$s"><figure><img loading="lazy" src="%2$s" alt="%3$s"></figure><small>%4$s / %5$s</small><h3>%6$s</h3><p>%7$s.</p><a class="lk" href="%8$s" aria-label="View product: %3$s">View product</a><a class="plus" href="%9$s" aria-label="Request a quote for %3$s">%10$s</a></article>',
			esc_attr( $search ),
			esc_url( $fruit['card'] ),
			esc_attr( $fruit['full'] ),
			esc_html( sprintf( '%02d', $fruit['product']['number'] ) ),
			esc_html( $fruit['kind'] ),
			esc_html( ucfirst( mb_strtolower( $fruit['title'] ) ) ),
			esc_html( ucfirst( mb_strtolower( califrut_harvest_join( $short ) ) ) ),
			esc_url( $fruit['url'] ),
			esc_url( califrut_quote_url( array( 'product' => $fruit['slug'] ) ) ),
			CALIFRUT_HARVEST_PLUS
		);
	}
	return '<div class="w cat" data-catalogue><div class="head"><h2>' . esc_html( $atts['heading'] ?? 'Product catalogue' ) . '</h2><input class="srch" type="search" aria-label="Search fruit or cut" placeholder="Search fruit or cut"></div><div class="cards">' . $cards
		. '<div class="card ask"><div><h3>Need a custom cut?</h3><p>Tell us the size and caliber. Custom cutting is subject to confirmation.</p></div><a class="btn l" href="' . esc_url( home_url( '/request-a-quote/' ) ) . '">Request a quote</a></div></div><p class="none" role="status" hidden>No matching fruit. Try mango or slices.</p></div>';
}

/**
 * Fruit selector. The first fruit is in the HTML; the script swaps in the others.
 *
 * @return string
 */
function califrut_harvest_render_fruit_stage() {
	$list = array();
	$rail = '';
	foreach ( califrut_harvest_fruits() as $fruit ) {
		$list[] = array(
			'id'        => $fruit['slug'],
			'name'      => $fruit['name'],
			'full'      => $fruit['full'],
			'line'      => $fruit['line'],
			'harvest'   => 'Harvest: ' . $fruit['harvest'] . '.',
			'varieties' => 'Varieties: ' . rtrim( $fruit['product']['varieties'], '.' ) . '.',
			'bg'        => $fruit['bg'],
			'k'         => $fruit['k'],
			'img'       => $fruit['img'],
			'url'       => $fruit['url'],
			'more'      => 'See ' . $fruit['more'],
		);
		$rail  .= sprintf( '<button type="button" data-id="%s" aria-pressed="%s"><img src="%s" alt="">%s</button>', esc_attr( $fruit['slug'] ), 1 === count( $list ) ? 'true' : 'false', esc_url( $fruit['img'] ), esc_html( $fruit['name'] ) );
	}
	if ( ! $list ) {
		return '';
	}
	$first = $list[0];
	return sprintf(
		'<section class="fs split" data-stage aria-label="Fruit selector" style="--bg:%1$s;--k:%2$s"><div class="stg"><h2 class="big" style="font-size:min(13vw,200px)">%3$s</h2><img class="shot" src="%4$s" alt="%5$s"><div class="say sa"><p class="ln">%6$s</p><p class="hv">%7$s</p></div><div class="say sb"><p class="vr">%8$s</p><a class="btn" href="%9$s">%10$s</a></div></div><div class="rail" role="group" aria-label="Choose a fruit">%11$s</div><script type="application/json">%12$s</script></section>',
		esc_attr( $first['bg'] ),
		esc_attr( $first['k'] ),
		esc_html( $first['name'] ),
		esc_url( $first['img'] ),
		esc_attr( $first['full'] ),
		esc_html( $first['line'] ),
		esc_html( $first['harvest'] ),
		esc_html( $first['varieties'] ),
		esc_url( $first['url'] ),
		esc_html( $first['more'] ),
		$rail,
		wp_json_encode( $list, JSON_HEX_TAG | JSON_HEX_AMP )
	);
}

/**
 * Every form, grouped by cut.
 *
 * @return string
 */
function califrut_harvest_render_browse_cuts() {
	$groups = array_fill_keys( array( 'Whole', 'Halves', 'Quarters', 'Slices', 'Diced', 'Chunks', 'Arils', 'Pulp and purée' ), '' );
	foreach ( califrut_harvest_fruits() as $fruit ) {
		foreach ( $fruit['forms'] as $form ) {
			$groups[ $form['group'] ] .= sprintf(
				'<a href="%s#cuts"><img loading="lazy" src="%s" alt=""><h3>%s</h3><span>%s</span></a>',
				esc_url( $fruit['url'] ),
				esc_url( $form['img'] ),
				esc_html( 'Arils' === $form['group'] ? $form['name'] : $fruit['name'] . ', ' . mb_strtolower( $form['name'] ) ),
				califrut_text( $form['spec'] )
			);
		}
	}
	$groups = array_filter( $groups );
	$open   = isset( $groups['Halves'] ) ? 'Halves' : (string) key( $groups );
	$tabs   = '';
	$panels = '';
	foreach ( array_keys( $groups ) as $i => $group ) {
		$on      = $group === $open;
		$tabs   .= sprintf( '<button type="button" role="tab" id="cut-%1$d" aria-controls="cut-panel-%1$d" aria-selected="%2$s" tabindex="%3$d">%4$s</button>', $i, $on ? 'true' : 'false', $on ? 0 : -1, esc_html( $group ) );
		$panels .= sprintf( '<div class="panel" role="tabpanel" id="cut-panel-%1$d" aria-labelledby="cut-%1$d" tabindex="0"%2$s>%3$s</div>', $i, $on ? '' : ' hidden', $groups[ $group ] );
	}
	return '<div data-bycut><div class="tabs" role="tablist" aria-label="Cut">' . $tabs . '</div>' . $panels . '</div>';
}

/**
 * Harvest calendar.
 *
 * @return string
 */
function califrut_harvest_render_harvest() {
	$names = array( 'January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December' );
	$words = array(
		'main'   => 'Main harvest',
		'ext'    => 'Extended harvest',
		'second' => 'Second crop',
	);
	$head  = '';
	$rows  = '';
	foreach ( $names as $i => $name ) {
		$head .= sprintf( '<th scope="col"><button type="button" data-m="%d" aria-label="%s" aria-pressed="false">%s<span class="r">%s</span></button></th>', $i + 1, $name, $name[0], substr( $name, 1, 2 ) );
	}
	foreach ( califrut_harvest_fruits() as $fruit ) {
		$cells = '';
		foreach ( $fruit['months'] as $i => $kind ) {
			$class  = trim( ( 'main' === $kind ? '' : 'e ' ) . ( 0 === $i || ! $fruit['months'][ $i - 1 ] ? 's ' : '' ) . ( 11 === $i || ! $fruit['months'][ $i + 1 ] ? 'z' : '' ) );
			$cells .= '<td data-m="' . ( $i + 1 ) . '">' . ( $kind ? '<i class="' . $class . '"></i><span class="sr">' . $words[ $kind ] . '</span>' : '' ) . '</td>';
		}
		$rows .= sprintf( '<tr data-name="%s" style="--c:%s"><th scope="row"><div><img loading="lazy" src="%s" alt="">%s</div></th>%s</tr>', esc_attr( mb_strtolower( $fruit['name'] ) ), esc_attr( $fruit['color'] ), esc_url( $fruit['img'] ), esc_html( $fruit['name'] ), $cells );
	}
	return '<div data-calendar><table class="cal"><caption class="sr">Harvest months by fruit</caption><thead><tr><th scope="col"><span class="sr">Fruit</span></th>' . $head . '</tr></thead><tbody>' . $rows . '</tbody></table><div class="key"><p aria-live="polite"></p><p><span>Main harvest</span><span>Extended or second crop</span></p></div></div>';
}

/**
 * Pack sizes by fruit.
 *
 * @return string
 */
function califrut_harvest_render_pack_sizes() {
	$html = '<div class="scroll" tabindex="0" role="region" aria-label="Pack sizes by fruit"><table class="mt"><thead><tr><th scope="col">Fruit</th>';
	foreach ( CALIFRUT_HARVEST_PACKS as $code ) {
		$html .= '<th scope="col">' . esc_html( califrut_harvest_pack_label( $code ) ) . '</th>';
	}
	$html .= '</tr></thead><tbody>';
	foreach ( califrut_harvest_fruits() as $fruit ) {
		$html .= '<tr><th scope="row">' . esc_html( $fruit['name'] ) . '</th>';
		foreach ( CALIFRUT_HARVEST_PACKS as $code ) {
			$html .= '<td>' . ( in_array( $code, $fruit['packs'], true ) ? CALIFRUT_HARVEST_CHECK : '<span class="sr">Not listed</span>' ) . '</td>';
		}
		$html .= '</tr>';
	}
	return $html . '</tbody></table></div>';
}

/**
 * Pack pictures, from the client's strawberry packaging sheet.
 *
 * @return string
 */
function califrut_harvest_render_pack_lineup() {
	$packs = array(
		'pack-400'   => array( '400 g and 500 g bags', 'Retail freezer packs' ),
		'pack-1kg'   => array( '1 kg bag', 'Retail and foodservice' ),
		'pack-2-5kg' => array( '2.5 kg bag', 'Foodservice and commercial use' ),
		'pack-10kg'  => array( '10 kg carton', 'Bulk export, food-grade PE inner liner' ),
		'pack-25kg'  => array( '25 kg woven PP sack', 'Industrial bulk packaging' ),
	);
	$html  = '';
	foreach ( $packs as $img => $pack ) {
		$html .= sprintf( '<figure><img loading="lazy" src="%1$s" alt="Califrut IQF strawberries, %2$s"><figcaption><b>%2$s</b><span>%3$s</span></figcaption></figure>', esc_url( califrut_harvest_img( $img ) ), esc_html( $pack[0] ), esc_html( $pack[1] ) );
	}
	return '<div class="pks" tabindex="0" role="region" aria-label="Pack sizes">' . $html . '</div>';
}

/**
 * One row per product: the sheet when there is one, otherwise the product page.
 *
 * @return string
 */
function califrut_harvest_render_product_list() {
	$html = '';
	foreach ( califrut_harvest_fruits() as $fruit ) {
		$sheet  = califrut_harvest_sheet_url( $fruit['product']['id'] );
		$button = $sheet
			? sprintf( '<a class="btn" href="%s" download aria-label="%s">Sheet, PDF</a>', esc_url( $sheet ), esc_attr( 'Sheet, PDF: ' . $fruit['full'] ) )
			: sprintf( '<a class="btn" href="%s" aria-label="%s">View product</a>', esc_url( $fruit['url'] ), esc_attr( 'View product: ' . $fruit['full'] ) );
		$html  .= sprintf(
			'<li><img src="%s" alt="" loading="lazy"><h3><a href="%s">%s</a></h3><p>%s. Harvest: %s.</p>%s</li>',
			esc_url( $fruit['img'] ),
			esc_url( $fruit['url'] ),
			esc_html( $fruit['full'] ),
			esc_html( $fruit['more'] ),
			esc_html( $fruit['harvest'] ),
			$button
		);
	}
	return '<ul class="sh">' . $html . '</ul>';
}

/**
 * Row of fruit under a page heading: left, width and bottom in percent, then the picture.
 *
 * @return string
 */
function califrut_harvest_render_fruit_table() {
	$html = '';
	foreach ( array(
		array( 13, 19, 8, 'mango' ),
		array( 37, 20, 9, 'apricot-whole' ),
		array( 66, 11.5, 10, 'guava' ),
		array( -3, 24, 3, 'figs' ),
		array( 74, 28, 3, 'peach' ),
		array( 46, 30, 1, 'pomegranate' ),
		array( 20, 26, 0, 'strawberries' ),
	) as $i => $fruit ) {
		$html .= sprintf( '<img style="--l:%s%%;--s:%s%%;--b:%s%%;--i:%d" src="%s" alt="">', $fruit[0], $fruit[1], $fruit[2], $i, esc_url( califrut_harvest_img( $fruit[3] ) ) );
	}
	return '<div class="table" role="img" aria-label="Figs, mango, strawberries, apricots, pomegranate, guava and peaches side by side">' . $html . '</div>';
}

/**
 * Container for the loose pieces, filled by the script.
 *
 * @return string
 */
function califrut_harvest_render_fruit_pieces() {
	return '<div class="pieces" aria-hidden="true" data-dir="' . esc_url( get_theme_file_uri( 'assets/img/pieces/' ) ) . '"></div>';
}

/**
 * Contact details that have been filled in.
 *
 * @return string
 */
function califrut_harvest_render_contact_facts() {
	$html = '';
	foreach ( array(
		'phone'    => 'Phone',
		'whatsapp' => 'WhatsApp',
		'email'    => 'Email',
		'address'  => 'Address',
		'hours'    => 'Hours',
		'response' => 'Response',
	) as $key => $label ) {
		$value = califrut_harvest_contact( $key );
		$html .= $value ? '<div><dt>' . esc_html( $label ) . '</dt><dd>' . $value . '</dd></div>' : '';
	}
	return $html ? '<dl class="dl">' . $html . '</dl>' : '';
}
