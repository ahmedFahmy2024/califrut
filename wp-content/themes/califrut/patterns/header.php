<?php
/**
 * Title: Header
 * Slug: califrut/header
 * Categories: califrut
 * Inserter: no
 *
 * @package Califrut
 */

?>
<!-- wp:group {"className":"utility-bar","layout":{"type":"default"}} -->
<div class="wp-block-group utility-bar"><!-- wp:group {"className":"container","layout":{"type":"default"}} -->
<div class="wp-block-group container"><!-- wp:paragraph -->
<p>Califrut Egypt for Food Industry</p>
<!-- /wp:paragraph -->

<!-- wp:califrut/contact-details {"fields":"email,phone","display":"inline"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"container site-header","layout":{"type":"default"}} -->
<div class="wp-block-group container site-header"><!-- wp:html -->
<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="brand-lockup" aria-label="Califrut home"><img class="logo-clean" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/califrut-logo.jpg' ) ); ?>" width="1383" height="1137" alt=""><span><span class="brand-lockup-name">Califrut</span><span class="brand-lockup-tag">Quality Food Products</span></span></a>
<button type="button" class="menu-toggle" aria-expanded="false" aria-controls="site-menu"><span class="menu-toggle-icon" aria-hidden="true"></span>Menu</button>
<!-- /wp:html -->

<!-- wp:group {"anchor":"site-menu","className":"site-menu","layout":{"type":"default"}} -->
<div id="site-menu" class="wp-block-group site-menu"><!-- wp:navigation {"overlayMenu":"never","className":"site-nav","ariaLabel":"Main"} -->
<!-- wp:navigation-link {"label":"Products","url":"/products/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Packaging","url":"/packaging-and-private-label/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Seasons","url":"/#harvest-calendar","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"About","url":"/about/","kind":"custom"} /-->
<!-- wp:navigation-link {"label":"Contact","url":"/contact/","kind":"custom"} /-->
<!-- /wp:navigation -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/request-a-quote/">Request a quote</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
