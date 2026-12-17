<?php
/**
 * Optional downloadable sheet per product. The button appears once a file is chosen.
 *
 * @package CalifrutHarvest
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sheet URL for a product, or an empty string.
 *
 * @param int $product_id Product ID.
 * @return string
 */
function califrut_harvest_sheet_url( $product_id ) {
	$id = (int) get_post_meta( $product_id, '_califrut_harvest_sheet', true );
	return $id ? (string) wp_get_attachment_url( $id ) : '';
}

add_action(
	'add_meta_boxes_califrut_product',
	static function () {
		wp_enqueue_media();
		add_meta_box( 'califrut-sheet', 'Product sheet (PDF)', 'califrut_harvest_sheet_box', 'califrut_product', 'side' );
	}
);

/**
 * Sheet box.
 *
 * @param WP_Post $post Product.
 */
function califrut_harvest_sheet_box( $post ) {
	$id = (int) get_post_meta( $post->ID, '_califrut_harvest_sheet', true );
	wp_nonce_field( 'califrut_sheet_' . $post->ID, 'califrut_sheet_nonce' );
	?>
	<p id="cf-sheet-name"><?php echo esc_html( $id ? wp_basename( (string) get_attached_file( $id ) ) : 'No file. The download button is hidden.' ); ?></p>
	<input type="hidden" id="cf-sheet" name="califrut_sheet" value="<?php echo esc_attr( $id ? $id : '' ); ?>">
	<button type="button" class="button" id="cf-sheet-pick">Choose PDF</button>
	<button type="button" class="button-link" id="cf-sheet-clear">Remove</button>
	<script>
	( function () {
		const input = document.getElementById( 'cf-sheet' ), name = document.getElementById( 'cf-sheet-name' );
		document.getElementById( 'cf-sheet-pick' ).onclick = function () {
			const frame = wp.media( { title: 'Product sheet', library: { type: 'application/pdf' }, multiple: false } );
			frame.on( 'select', function () {
				const file = frame.state().get( 'selection' ).first().toJSON();
				input.value = file.id;
				name.textContent = file.filename + ' (save the product to publish it)';
			} );
			frame.open();
		};
		document.getElementById( 'cf-sheet-clear' ).onclick = function () {
			input.value = '';
			name.textContent = 'No file. The download button is hidden.';
		};
	}() );
	</script>
	<?php
}

add_action(
	'save_post_califrut_product',
	static function ( $post_id ) {
		$nonce = isset( $_POST['califrut_sheet_nonce'] ) ? sanitize_key( wp_unslash( $_POST['califrut_sheet_nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'califrut_sheet_' . $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$id = isset( $_POST['califrut_sheet'] ) ? absint( $_POST['califrut_sheet'] ) : 0;
		if ( $id && 'application/pdf' === get_post_mime_type( $id ) ) {
			update_post_meta( $post_id, '_califrut_harvest_sheet', $id );
		} else {
			delete_post_meta( $post_id, '_califrut_harvest_sheet' );
		}
	}
);
