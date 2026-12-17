<?php
/**
 * Site header.
 *
 * @package CalifrutHarvest
 */

?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#main">Skip to content</a>
<div class="top"><div class="w"><span>Califrut Egypt for Food Industry</span><span><?php echo implode( ' &nbsp; ', array_filter( array( califrut_harvest_contact( 'phone' ), califrut_harvest_contact( 'email' ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the plugin. ?></span></div></div>
<header><div class="w"><a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="Califrut home"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo.webp' ) ); ?>" width="521" height="460" alt="Califrut, Quality Food Products"></a>
<button type="button" data-menu aria-expanded="false" aria-controls="nav">Menu</button>
<nav id="nav" aria-label="Main">
<?php
wp_nav_menu(
	array(
		'theme_location' => 'primary',
		'container'      => false,
		'depth'          => 1,
		'fallback_cb'    => false,
	)
);
?>
<a class="btn" href="<?php echo esc_url( home_url( '/request-a-quote/' ) ); ?>"<?php echo is_page( 'request-a-quote' ) ? ' aria-current="page"' : ''; ?>>Request a quote</a></nav></div></header>
<main id="main">
