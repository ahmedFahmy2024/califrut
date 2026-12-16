<?php
/**
 * Dynamic blocks, each with a matching shortcode, plus the shared assets.
 *
 * @package CalifrutProducts
 */

defined( 'ABSPATH' ) || exit;

/**
 * Block definitions: name => title, description, renderer and string attributes.
 *
 * @return array<string, array<string, mixed>>
 */
function califrut_blocks() {
	return array(
		'product-grid'       => array(
			'title'       => 'Califrut product grid',
			'description' => 'Cards for every published product.',
			'render'      => 'califrut_render_product_grid',
			'attributes'  => array(),
		),
		'product-detail'     => array(
			'title'       => 'Califrut product detail',
			'description' => 'The full product page. Leave the slug empty to use the current product.',
			'render'      => 'califrut_render_product_detail',
			'attributes'  => array( 'product' => '' ),
		),
		'harvest-calendar'   => array(
			'title'       => 'Califrut harvest calendar',
			'description' => 'Twelve-month Egyptian harvest calendar for every product.',
			'render'      => 'califrut_render_harvest_calendar',
			'attributes'  => array(),
		),
		'packaging-selector' => array(
			'title'       => 'Califrut packaging selector',
			'description' => 'Interactive pack sizes with a quote link.',
			'render'      => 'califrut_render_packaging_selector',
			'attributes'  => array(),
		),
		'packaging-matrix'   => array(
			'title'       => 'Califrut pack sizes by fruit',
			'description' => 'Table of the pack sizes listed for each product.',
			'render'      => 'califrut_render_packaging_matrix',
			'attributes'  => array(),
		),
		'quote-form'         => array(
			'title'       => 'Califrut quote form',
			'description' => 'Request a Quote form. Requests are saved under Quote Requests.',
			'render'      => 'califrut_render_quote_form',
			'attributes'  => array(),
		),
		'contact-details'    => array(
			'title'       => 'Califrut contact details',
			'description' => 'Contact facts from Settings > Califrut Contact.',
			'render'      => 'califrut_render_contact_details',
			'attributes'  => array(
				'fields'  => 'email,phone,whatsapp,address',
				'display' => 'list',
			),
		),
	);
}

add_action(
	'init',
	static function () {
		wp_register_style( 'califrut-products', CALIFRUT_PRODUCTS_URL . 'assets/blocks.css', array(), filemtime( CALIFRUT_PRODUCTS_DIR . 'assets/blocks.css' ) );
		wp_register_script(
			'califrut-products',
			CALIFRUT_PRODUCTS_URL . 'assets/blocks.js',
			array(),
			filemtime( CALIFRUT_PRODUCTS_DIR . 'assets/blocks.js' ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);

		foreach ( califrut_blocks() as $name => $block ) {
			$attributes = array();
			foreach ( $block['attributes'] as $key => $default ) {
				$attributes[ $key ] = array(
					'type'    => 'string',
					'default' => $default,
				);
			}
			$render = static function ( $atts ) use ( $block ) {
				wp_enqueue_script( 'califrut-products' );
				return call_user_func( $block['render'], shortcode_atts( $block['attributes'], (array) $atts ) );
			};
			register_block_type(
				'califrut/' . $name,
				array(
					'api_version'     => 3,
					'title'           => $block['title'],
					'description'     => $block['description'],
					'category'        => 'widgets',
					'icon'            => 'carrot',
					'attributes'      => $attributes,
					'supports'        => array(
						'html'         => false,
						'autoRegister' => true, // PHP-only block: the editor previews it through the server.
					),
					'render_callback' => $render,
				)
			);
			add_shortcode( 'califrut_' . str_replace( '-', '_', $name ), $render );
		}
	}
);

// Front end and the editor canvas.
add_action(
	'enqueue_block_assets',
	static function () {
		wp_enqueue_style( 'califrut-products' );
	}
);
