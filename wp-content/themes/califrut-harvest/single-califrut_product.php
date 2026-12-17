<?php
/**
 * Product page. Every fact is edited in WP Admin > Products.
 *
 * @package CalifrutHarvest
 */

get_header();
the_post();

$cf_fruits = califrut_harvest_fruits();
$cf        = $cf_fruits[ get_post_field( 'post_name' ) ] ?? null;
if ( ! $cf ) { // A preview of a draft: show what there is.
	echo '<div class="w prose"><h1>' . esc_html( get_the_title() ) . '</h1>';
	the_content();
	echo '</div>';
	get_footer();
	return;
}
$cf_p     = $cf['product'];
$cf_low   = mb_strtolower( $cf['title'] );
$cf_arils = (bool) preg_match( '/Arils$/i', $cf['title'] );
$cf_quote = califrut_quote_url( array( 'product' => $cf['slug'] ) );
$cf_sheet = califrut_harvest_sheet_url( $cf_p['id'] );
$cf_note  = static function ( $key ) use ( $cf_p ) {
	return '' !== $cf_p[ $key ] && current_user_can( 'edit_pages' ) ? ' ' . califrut_marker( $cf_p[ $key ] ) : '';
};

$cf_facts = array( 'Origin' => califrut_text( $cf_p['origin'] ) );

$cf_facts[ $cf_p['varieties_label'] ? $cf_p['varieties_label'] : 'Varieties' ] = califrut_text( $cf_p['varieties'] );

$cf_facts['Ingredients'] = califrut_text( $cf_p['ingredients'] );
if ( $cf_p['sizes'] ) {
	$cf_rows = '';
	foreach ( $cf_p['sizes'] as $cf_size ) {
		$cf_rows .= '<li>' . califrut_text( $cf_size[0] . ': ' . ( $cf_size[1] ?? '' ) ) . '</li>';
	}
	$cf_facts['Sizes'] = '<ul>' . $cf_rows . '</ul>';
}
$cf_plain = array();
foreach ( $cf_p['options'] as $cf_option ) {
	$cf_parts = array_map( 'trim', explode( ':', $cf_option, 2 ) );
	if ( isset( $cf_parts[1] ) ) {
		$cf_facts[ $cf_parts[0] ] = califrut_text( ucfirst( $cf_parts[1] ) );
	} else {
		$cf_plain[] = califrut_text( $cf_option );
	}
}
if ( $cf_plain ) {
	$cf_facts['Good to know'] = implode( '<br>', $cf_plain );
}
if ( '' !== $cf_p['storage'] ) {
	$cf_facts['Storage'] = nl2br( califrut_text( $cf_p['storage'] ) );
}
$cf_bar = '';
foreach ( $cf['months'] as $cf_i => $cf_kind ) {
	$cf_bar .= '<li class="' . ( $cf_kind ? ( 'main' === $cf_kind ? 'm' : 'm x' ) : '' ) . '">' . CALIFRUT_MONTHS[ $cf_i ] . '</li>';
}
$cf_facts['Harvest'] = califrut_text( $cf_p['season'] ) . $cf_note( 'season_note' ) . '<ul class="yr" style="--c:' . esc_attr( $cf['color'] ) . '" aria-hidden="true">' . $cf_bar . '</ul>';

// Values below are escaped where they are built.
// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped
?>
<section class="fs split pd" style="--bg:<?php echo esc_attr( $cf['bg'] ); ?>;--k:<?php echo esc_attr( $cf['k'] ); ?>;--n:<?php echo (int) mb_strlen( $cf['name'] ); ?>">
<div class="stg"><nav class="crumb" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/products/' ) ); ?>">Products</a> / <?php echo esc_html( $cf['full'] ); ?></nav>
<h1 class="big"><?php echo esc_html( $cf['name'] ); ?></h1>
<img class="shot" src="<?php echo esc_url( $cf['img'] ); ?>" alt="<?php echo esc_attr( $cf['full'] ); ?>" fetchpriority="high">
<div class="say sa"><p><?php echo esc_html( $cf['line'] ); ?></p><div class="acts"><a class="btn" href="<?php echo esc_url( $cf_quote ); ?>">Request a quote</a>
<?php if ( $cf_sheet ) : ?>
<a class="btn o" href="<?php echo esc_url( $cf_sheet ); ?>" download>Product sheet, PDF</a>
<?php else : ?>
<a class="btn o" href="#cuts">See <?php echo esc_html( $cf['more'] ); ?></a>
<?php endif; ?>
</div></div></div>
<nav class="rail" aria-label="All fruits">
<?php foreach ( $cf_fruits as $cf_other ) : ?>
<a href="<?php echo esc_url( $cf_other['url'] ); ?>"<?php echo $cf_other['slug'] === $cf['slug'] ? ' aria-current="page"' : ''; ?>><img src="<?php echo esc_url( $cf_other['img'] ); ?>" alt=""><?php echo esc_html( $cf_other['name'] ); ?></a>
<?php endforeach; ?>
</nav></section>

<section class="sec" id="cuts"><div class="w"><div class="head"><h2><?php echo $cf_arils ? 'Grades and colors' : 'Cuts and sizes'; ?></h2><p><?php echo califrut_text( $cf_p['forms_intro'] ) . $cf_note( 'forms_note' ); ?></p></div>
<ul class="fg">
<?php foreach ( $cf['forms'] as $cf_form ) : ?>
<li><img src="<?php echo esc_url( $cf_form['img'] ); ?>" alt="<?php echo esc_attr( $cf['name'] . ', ' . mb_strtolower( $cf_form['name'] ) ); ?>" loading="lazy"><h3><?php echo esc_html( $cf_form['name'] ); ?></h3><p><?php echo califrut_text( $cf_form['spec'] ); ?></p><a class="lk" href="<?php echo esc_url( $cf_form['quote'] ); ?>" aria-label="<?php echo esc_attr( 'Get a quote for ' . $cf_low . ', ' . mb_strtolower( $cf_form['name'] ) ); ?>">Get a quote</a></li>
<?php endforeach; ?>
</ul></div></section>

<section class="sec pale spec"><div class="w"><div><h2>About our <?php echo esc_html( $cf_low ); ?></h2><?php the_content(); ?></div>
<dl class="dl">
<?php foreach ( $cf_facts as $cf_label => $cf_value ) : ?>
<div><dt><?php echo esc_html( $cf_label ); ?></dt><dd><?php echo $cf_value; ?></dd></div>
<?php endforeach; ?>
</dl></div></section>

<section class="sec ps"><div class="w"><div><h2>Pack sizes</h2><dl class="dl">
<?php foreach ( $cf_p['packaging'] as $cf_pack ) : ?>
<div><dt><?php echo califrut_text( $cf_pack[0] ); ?></dt><dd><?php echo califrut_text( $cf_pack[1] ?? '' ); ?></dd></div>
<?php endforeach; ?>
</dl><?php echo $cf_note( 'packaging_note' ); ?></div>
<figure><?php if ( 'iqf-strawberries' === $cf['slug'] ) : ?>
<img src="<?php echo esc_url( califrut_harvest_img( 'pack-2-5kg' ) ); ?>" alt="Califrut IQF strawberries, 2.5 kg bag" loading="lazy">
<?php else : ?>
<img src="<?php echo esc_url( califrut_image_url( 'pack-carton-plain.webp' ) ); ?>" alt="Plain export carton" loading="lazy">
<?php endif; ?></figure></div></section>

<section class="end"><div class="w"><div><h2>Order <?php echo esc_html( $cf_low ); ?> for your market</h2><p>Send your cut, pack size, quantity and destination.</p></div><a class="btn l" href="<?php echo esc_url( $cf_quote ); ?>">Request a quote</a></div></section>
<?php
// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
get_footer();
