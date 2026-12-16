<?php
/**
 * Quote requests: validation, storage and the confirmation redirect.
 *
 * The form posts back to its own page, so it works without JavaScript. A valid request is saved
 * as a private `califrut_quote` post. No email is sent; requests are read in WP Admin.
 *
 * @package CalifrutProducts
 */

defined( 'ABSPATH' ) || exit;

const CALIFRUT_QUANTITIES = array(
	'Unsure at this time',
	'1-5 MT',
	'5-15 MT',
	'1 x 20ft reefer container',
	'1 x 40ft reefer container',
	'Multiple containers / annual contract',
);

const CALIFRUT_MAX_EXTRAS       = 6;
const CALIFRUT_QUOTES_PER_QUARTER_HOUR = 20;

/**
 * Error wording, shared by the server and the browser.
 *
 * @return array<string, string>
 */
function califrut_quote_messages() {
	return array(
		'product'  => 'Please choose a product.',
		'cut'      => 'Please choose the form or cut you need.',
		'pack'     => 'Please choose a packaging option.',
		'quantity' => 'Please choose a quantity, or "Unsure at this time".',
		'country'  => 'Please enter your destination country or port.',
		'company'  => 'Please enter your company name.',
		'name'     => 'Please enter your name.',
		'email'    => 'Please enter a valid email address, such as buyer@company.com.',
		'form'     => 'Please correct the highlighted fields, then submit again.',
		'expired'  => 'This page was open for too long, so the request was not sent. Your answers are still here. Please submit again.',
		'busy'     => 'Too many requests were sent from this connection. Please wait a few minutes, then submit again.',
		'failed'   => 'Your request could not be saved. Please submit again in a moment.',
	);
}

/**
 * Form state for the current page view: submitted values, errors and any confirmation.
 *
 * @param array<string, mixed>|null $set New state, when handling a submission.
 * @return array{values: array<string, mixed>, errors: array<string, string>}
 */
function califrut_quote_state( $set = null ) {
	static $state = array(
		'values' => array(),
		'errors' => array(),
	);
	if ( null !== $set ) {
		$state = $set;
	}
	return $state;
}

/**
 * Read and sanitize the submitted fields.
 *
 * @return array<string, mixed>
 */
function califrut_quote_input() {
	// The nonce is checked by the caller, which still needs these values to refill the form.
	// phpcs:disable WordPress.Security.NonceVerification.Missing
	$text = static function ( $key, $max = 200 ) {
		$raw = isset( $_POST[ $key ] ) && is_string( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		return trim( mb_substr( sanitize_text_field( $raw ), 0, $max ) );
	};
	$list = static function ( $key ) {
		$raw = isset( $_POST[ $key ] ) && is_array( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		return array_map(
			static function ( $item ) {
				return is_string( $item ) ? trim( mb_substr( sanitize_text_field( $item ), 0, 200 ) ) : '';
			},
			array_slice( array_values( $raw ), 0, CALIFRUT_MAX_EXTRAS )
		);
	};

	$notes = isset( $_POST['cf_notes'] ) && is_string( $_POST['cf_notes'] ) ? wp_unslash( $_POST['cf_notes'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized

	$extra_products = $list( 'cf_extra_product' );
	$extra_details  = $list( 'cf_extra_detail' );
	$extras         = array();
	foreach ( $extra_products as $i => $slug ) {
		if ( califrut_get_product( $slug ) ) {
			$extras[] = array(
				'product' => $slug,
				'detail'  => $extra_details[ $i ] ?? '',
			);
		}
	}

	return array(
		'product'  => $text( 'cf_product' ),
		'cut'      => $text( 'cf_cut' ),
		'pack'     => $text( 'cf_pack' ),
		'quantity' => $text( 'cf_quantity' ),
		'country'  => $text( 'cf_country' ),
		'company'  => $text( 'cf_company' ),
		'name'     => $text( 'cf_name' ),
		'email'    => $text( 'cf_email' ),
		'phone'    => $text( 'cf_phone', 60 ),
		'notes'    => trim( mb_substr( sanitize_textarea_field( $notes ), 0, 2000 ) ),
		'extras'   => $extras,
	);
	// phpcs:enable WordPress.Security.NonceVerification.Missing
}

/**
 * Validate sanitized values.
 *
 * @param array<string, mixed> $values Sanitized values.
 * @return array<string, string> Field key => message.
 */
function califrut_quote_validate( $values ) {
	$messages = califrut_quote_messages();
	$errors   = array();
	$product  = califrut_get_product( $values['product'] );

	if ( ! $product ) {
		$errors['product'] = $messages['product'];
	} else {
		if ( ! in_array( $values['cut'], califrut_product_cuts( $product ), true ) ) {
			$errors['cut'] = $messages['cut'];
		}
		if ( ! in_array( $values['pack'], wp_list_pluck( califrut_product_packs( $product ), 'label' ), true ) ) {
			$errors['pack'] = $messages['pack'];
		}
	}
	if ( ! in_array( $values['quantity'], CALIFRUT_QUANTITIES, true ) ) {
		$errors['quantity'] = $messages['quantity'];
	}
	foreach ( array( 'country', 'company', 'name' ) as $key ) {
		if ( mb_strlen( $values[ $key ] ) < 2 ) {
			$errors[ $key ] = $messages[ $key ];
		}
	}
	if ( ! is_email( $values['email'] ) ) {
		$errors['email'] = $messages['email'];
	}
	return $errors;
}

/**
 * Save a validated request.
 *
 * @param array<string, mixed> $values Sanitized, valid values.
 * @return string Reference, or an empty string when saving failed.
 */
function califrut_quote_save( $values ) {
	$product = califrut_get_product( $values['product'] );
	$extras  = array();
	foreach ( $values['extras'] as $extra ) {
		$name     = califrut_get_product( $extra['product'] )['name'];
		$extras[] = '' === $extra['detail'] ? $name : $name . ' (' . $extra['detail'] . ')';
	}

	$meta = array(
		'product'  => $product['name'],
		'cut'      => $values['cut'],
		'pack'     => $values['pack'],
		'quantity' => $values['quantity'],
		'extras'   => implode( "\n", $extras ),
		'country'  => $values['country'],
		'company'  => $values['company'],
		'name'     => $values['name'],
		'email'    => $values['email'],
		'phone'    => $values['phone'],
		'notes'    => $values['notes'],
	);

	$meta_input = array();
	foreach ( $meta as $key => $value ) {
		$meta_input[ '_califrut_quote_' . $key ] = wp_slash( $value );
	}

	$id = wp_insert_post(
		array(
			'post_type'   => 'califrut_quote',
			'post_status' => 'publish', // The type itself is not public; see post-types.php.
			'post_title'  => wp_slash( $values['company'] . ' - ' . $product['name'] ),
			'meta_input'  => $meta_input,
		)
	);
	return $id && ! is_wp_error( $id ) ? califrut_quote_reference( $id ) : '';
}

/**
 * Human-readable reference for a saved request.
 *
 * @param int $id Post ID.
 * @return string
 */
function califrut_quote_reference( $id ) {
	return sprintf( 'CF-%05d', $id );
}

/**
 * Count a submission from this connection. Only a salted hash is kept, for fifteen minutes.
 *
 * @return bool Whether the connection is over the limit.
 */
function califrut_quote_is_throttled() {
	$ip    = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key   = 'califrut_q_' . substr( wp_hash( $ip ), 0, 20 );
	$count = (int) get_transient( $key );
	if ( $count >= CALIFRUT_QUOTES_PER_QUARTER_HOUR ) {
		return true;
	}
	set_transient( $key, $count + 1, 15 * MINUTE_IN_SECONDS );
	return false;
}

/**
 * Handle a submission: refill the form with errors, or save and redirect to the confirmation.
 */
function califrut_quote_handle() {
	if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! isset( $_POST['cf_quote_nonce'] ) ) {
		return;
	}
	nocache_headers();

	$page     = get_permalink( get_queried_object_id() );
	$page     = $page ? $page : home_url( '/request-a-quote/' );
	$messages = califrut_quote_messages();
	$values   = califrut_quote_input();

	$stop = static function ( $errors ) use ( $values ) {
		califrut_quote_state(
			array(
				'values' => $values,
				'errors' => $errors,
			)
		);
	};

	$nonce = is_string( $_POST['cf_quote_nonce'] ) ? sanitize_key( wp_unslash( $_POST['cf_quote_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'califrut_quote' ) ) {
		$stop( array( 'form' => $messages['expired'] ) );
		return;
	}

	$errors = califrut_quote_validate( $values );
	if ( $errors ) {
		$stop( array( 'form' => $messages['form'] ) + $errors );
		return;
	}

	// Hidden field that only bots fill in: show the form again without saving.
	if ( ! empty( $_POST['cf_website'] ) ) {
		$stop( array( 'form' => $messages['failed'] ) );
		return;
	}

	if ( califrut_quote_is_throttled() ) {
		$stop( array( 'form' => $messages['busy'] ) );
		return;
	}

	$reference = califrut_quote_save( $values );
	if ( '' === $reference ) {
		$stop( array( 'form' => $messages['failed'] ) );
		return;
	}

	// The confirmation is looked up by a random token, so the URL never carries buyer details.
	$token = wp_generate_password( 24, false );
	set_transient(
		'califrut_done_' . $token,
		array(
			'reference' => $reference,
			'product'   => califrut_get_product( $values['product'] )['name'],
			'cut'       => $values['cut'],
			'pack'      => $values['pack'],
			'quantity'  => $values['quantity'],
			'extras'    => array_map(
				static function ( $extra ) {
					return califrut_get_product( $extra['product'] )['name'];
				},
				$values['extras']
			),
		),
		HOUR_IN_SECONDS
	);
	wp_safe_redirect( add_query_arg( 'received', $token, $page ) . '#quote-form', 303 );
	exit;
}
add_action( 'template_redirect', 'califrut_quote_handle', 5 );

/**
 * Confirmation details for the current URL, if it carries a valid token.
 *
 * @return array<string, mixed>|null
 */
function califrut_quote_confirmation() {
	$token = isset( $_GET['received'] ) && is_string( $_GET['received'] ) ? sanitize_text_field( wp_unslash( $_GET['received'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! preg_match( '/^[A-Za-z0-9]{24}$/', $token ) ) {
		return null;
	}
	$done = get_transient( 'califrut_done_' . $token );
	return is_array( $done ) ? $done : null;
}
