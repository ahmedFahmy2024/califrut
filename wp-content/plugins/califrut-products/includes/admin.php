<?php
/**
 * WP Admin screens: the product facts box and the read-only quote request view.
 *
 * @package CalifrutProducts
 */

defined( 'ABSPATH' ) || exit;

/**
 * Turn a stored row into one editable line: "a | b | code=type, code=type".
 *
 * @param mixed $row Row from meta.
 * @return string
 */
function califrut_row_to_line( $row ) {
	$cells = array();
	foreach ( (array) $row as $cell ) {
		if ( is_array( $cell ) ) {
			$pairs = array();
			foreach ( $cell as $code => $type ) {
				$pairs[] = $code . '=' . $type;
			}
			$cell = implode( ', ', $pairs );
		}
		$cells[] = $cell;
	}
	return implode( ' | ', $cells );
}

/**
 * Parse an edited line back into a row.
 *
 * @param string $line  Edited line.
 * @param string $field Field key.
 * @return array<int, mixed>
 */
function califrut_line_to_row( $line, $field ) {
	$cells = array_map( 'trim', explode( '|', $line ) );
	if ( 'packaging' === $field ) {
		$codes = array();
		foreach ( array_filter( array_map( 'trim', explode( ',', $cells[2] ?? '' ) ) ) as $pair ) {
			$parts                      = array_map( 'trim', explode( '=', $pair, 2 ) );
			$codes[ (string) $parts[0] ] = $parts[1] ?? 'Listed';
		}
		return array( $cells[0], $cells[1] ?? '', $codes );
	}
	return array_pad( $cells, 'forms' === $field ? 3 : 2, '' );
}

add_action(
	'add_meta_boxes',
	static function () {
		add_meta_box( 'califrut-product', 'Product facts', 'califrut_product_box', 'califrut_product', 'normal', 'high' );
		add_meta_box( 'califrut-quote', 'Request details', 'califrut_quote_box', 'califrut_quote', 'normal', 'high' );
		remove_meta_box( 'slugdiv', 'califrut_quote', 'normal' );
	}
);

/**
 * Product facts box.
 *
 * @param WP_Post $post Product.
 */
function califrut_product_box( $post ) {
	wp_nonce_field( 'califrut_product_' . $post->ID, 'califrut_product_nonce' );
	echo '<p>Keep qualifiers such as "indicative" and "subject to availability". The order on the site follows the Order field.</p><table class="form-table" role="presentation">';
	foreach ( califrut_product_fields() as $key => $field ) {
		$value = get_post_meta( $post->ID, '_califrut_' . $key, true );
		$id    = 'califrut-' . $key;
		if ( 'rows' === $field['type'] ) {
			$value = implode( "\n", array_map( 'califrut_row_to_line', is_array( $value ) ? $value : array() ) );
		} elseif ( 'lines' === $field['type'] ) {
			$value = implode( "\n", is_array( $value ) ? $value : array() );
		}
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';
		if ( 'text' === $field['type'] ) {
			echo '<input class="large-text" type="text" id="' . esc_attr( $id ) . '" name="califrut[' . esc_attr( $key ) . ']" value="' . esc_attr( $value ) . '">';
		} else {
			$rows = 'textarea' === $field['type'] ? 2 : max( 3, substr_count( $value, "\n" ) + 2 );
			echo '<textarea class="large-text" rows="' . (int) $rows . '" id="' . esc_attr( $id ) . '" name="califrut[' . esc_attr( $key ) . ']">' . esc_textarea( $value ) . '</textarea>';
		}
		if ( ! empty( $field['help'] ) ) {
			echo '<p class="description">' . esc_html( $field['help'] ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</table>';
}

add_action(
	'save_post_califrut_product',
	static function ( $post_id ) {
		$nonce = isset( $_POST['califrut_product_nonce'] ) ? sanitize_key( wp_unslash( $_POST['califrut_product_nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'califrut_product_' . $post_id ) || ! current_user_can( 'edit_post', $post_id ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) ) {
			return;
		}
		$input = isset( $_POST['califrut'] ) && is_array( $_POST['califrut'] ) ? wp_unslash( $_POST['califrut'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		foreach ( califrut_product_fields() as $key => $field ) {
			if ( ! isset( $input[ $key ] ) || ! is_string( $input[ $key ] ) ) {
				continue;
			}
			$value = 'text' === $field['type'] ? sanitize_text_field( $input[ $key ] ) : sanitize_textarea_field( $input[ $key ] );
			if ( in_array( $field['type'], array( 'rows', 'lines' ), true ) ) {
				$lines = array_values( array_filter( array_map( 'trim', explode( "\n", $value ) ), 'strlen' ) );
				$value = 'lines' === $field['type'] ? $lines : array_map(
					static function ( $line ) use ( $key ) {
						return califrut_line_to_row( $line, $key );
					},
					$lines
				);
			}
			if ( 'months' === $key ) {
				$value = substr( str_pad( preg_replace( '/[^PMES-]/', '-', strtoupper( $value ) ), 12, '-' ), 0, 12 );
			}
			update_post_meta( $post_id, '_califrut_' . $key, wp_slash( $value ) );
		}
	}
);

/**
 * Read-only request details.
 *
 * @param WP_Post $post Quote request.
 */
function califrut_quote_box( $post ) {
	$rows = array(
		'product'  => 'Product',
		'cut'      => 'Form or cut',
		'pack'     => 'Packaging',
		'quantity' => 'Quantity',
		'extras'   => 'Extra fruits',
		'country'  => 'Destination country / port',
		'company'  => 'Company',
		'name'     => 'Contact name',
		'email'    => 'Email',
		'phone'    => 'Phone / WhatsApp',
		'notes'    => 'Notes',
	);
	echo '<table class="widefat striped"><tbody>';
	echo '<tr><th scope="row" style="width:220px">Reference</th><td>' . esc_html( califrut_quote_reference( $post->ID ) ) . '</td></tr>';
	echo '<tr><th scope="row">Received</th><td>' . esc_html( get_the_date( 'j F Y, H:i', $post ) ) . '</td></tr>';
	foreach ( $rows as $key => $label ) {
		$value = (string) get_post_meta( $post->ID, '_califrut_quote_' . $key, true );
		$html  = '' === $value ? '&mdash;' : nl2br( esc_html( $value ) );
		if ( 'email' === $key && '' !== $value ) {
			$html = '<a href="' . esc_url( 'mailto:' . $value ) . '">' . $html . '</a>';
		}
		echo '<tr><th scope="row">' . esc_html( $label ) . '</th><td>' . $html . '</td></tr>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above.
	}
	echo '</tbody></table>';
}

add_filter(
	'manage_califrut_quote_posts_columns',
	static function () {
		return array(
			'cb'        => '<input type="checkbox">',
			'title'     => 'Request',
			'reference' => 'Reference',
			'quantity'  => 'Quantity',
			'country'   => 'Destination',
			'email'     => 'Contact',
			'date'      => 'Received',
		);
	}
);

add_action(
	'manage_califrut_quote_posts_custom_column',
	static function ( $column, $post_id ) {
		if ( 'reference' === $column ) {
			echo esc_html( califrut_quote_reference( $post_id ) );
		} elseif ( 'email' === $column ) {
			echo esc_html( get_post_meta( $post_id, '_califrut_quote_name', true ) ) . '<br>' . esc_html( get_post_meta( $post_id, '_califrut_quote_email', true ) );
		} elseif ( in_array( $column, array( 'quantity', 'country' ), true ) ) {
			echo esc_html( get_post_meta( $post_id, '_califrut_quote_' . $column, true ) );
		}
	},
	10,
	2
);
