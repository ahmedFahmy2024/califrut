<?php
/**
 * Company contact facts, entered once in Settings and shown everywhere.
 *
 * Until a field is filled in, every place that uses it shows a [NEEDS CLIENT: ...] marker.
 *
 * @package CalifrutProducts
 */

defined( 'ABSPATH' ) || exit;

/**
 * Contact fields: label for visitors, and the wording of the missing-fact marker.
 *
 * @return array<string, array{label: string, needs: string}>
 */
function califrut_contact_fields() {
	return array(
		'email'          => array(
			'label' => 'Export email',
			'needs' => 'export email',
		),
		'phone'          => array(
			'label' => 'Phone',
			'needs' => 'phone number',
		),
		'whatsapp'       => array(
			'label' => 'WhatsApp',
			'needs' => 'WhatsApp number',
		),
		'address'        => array(
			'label' => 'Office / factory address',
			'needs' => 'factory / office address',
		),
		'hours'          => array(
			'label' => 'Export desk hours',
			'needs' => 'working hours',
		),
		'response'       => array(
			'label' => 'Response time',
			'needs' => 'response time',
		),
		'certifications' => array(
			'label' => 'Active certifications',
			'needs' => 'active certifications',
		),
	);
}

/**
 * A visible marker for a fact the client has not supplied.
 *
 * @param string $text What is missing.
 * @return string
 */
function califrut_marker( $text ) {
	return '<span class="client-marker">[NEEDS CLIENT: ' . esc_html( $text ) . ']</span>';
}

/**
 * One contact value as HTML, or its marker when empty.
 *
 * @param string $key Field key.
 * @return string
 */
function califrut_contact_value( $key ) {
	$fields = califrut_contact_fields();
	$values = (array) get_option( 'califrut_contact', array() );
	$value  = trim( (string) ( $values[ $key ] ?? '' ) );
	if ( '' === $value ) {
		return califrut_marker( $fields[ $key ]['needs'] );
	}
	$digits = preg_replace( '/[^0-9]/', '', $value );
	switch ( $key ) {
		case 'email':
			return '<a href="' . esc_url( 'mailto:' . $value ) . '">' . esc_html( $value ) . '</a>';
		case 'phone':
			return '<a href="' . esc_url( 'tel:+' . $digits ) . '">' . esc_html( $value ) . '</a>';
		case 'whatsapp':
			return '<a href="' . esc_url( 'https://wa.me/' . $digits ) . '">' . esc_html( $value ) . '</a>';
		default:
			return nl2br( esc_html( $value ) );
	}
}

add_action(
	'admin_init',
	static function () {
		register_setting(
			'califrut_contact',
			'califrut_contact',
			array(
				'type'              => 'array',
				'default'           => array(),
				'sanitize_callback' => static function ( $input ) {
					$clean = array();
					foreach ( array_keys( califrut_contact_fields() ) as $key ) {
						$value         = is_array( $input ) ? (string) ( $input[ $key ] ?? '' ) : '';
						$clean[ $key ] = 'email' === $key ? sanitize_email( $value ) : sanitize_textarea_field( $value );
					}
					return $clean;
				},
			)
		);
	}
);

add_action(
	'admin_menu',
	static function () {
		add_options_page( 'Califrut contact details', 'Califrut Contact', 'manage_options', 'califrut-contact', 'califrut_contact_page' );
	}
);

/**
 * Settings screen.
 */
function califrut_contact_page() {
	$values = (array) get_option( 'califrut_contact', array() );
	?>
	<div class="wrap">
		<h1>Califrut contact details</h1>
		<p>These appear in the header, footer, Contact and Request a Quote pages. An empty field shows a <code>[NEEDS CLIENT]</code> marker to visitors. Include the country code in phone numbers.</p>
		<form method="post" action="options.php">
			<?php settings_fields( 'califrut_contact' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( califrut_contact_fields() as $key => $field ) : ?>
					<tr>
						<th scope="row"><label for="cf-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th>
						<td><textarea class="regular-text" rows="<?php echo 'address' === $key ? 3 : 1; ?>" id="cf-<?php echo esc_attr( $key ); ?>" name="califrut_contact[<?php echo esc_attr( $key ); ?>]"><?php echo esc_textarea( $values[ $key ] ?? '' ); ?></textarea></td>
					</tr>
				<?php endforeach; ?>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
