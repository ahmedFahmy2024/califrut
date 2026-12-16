<?php
/**
 * Title: Footer
 * Slug: califrut/footer
 * Categories: califrut
 * Inserter: no
 *
 * @package Califrut
 */

$califrut_products = function_exists( 'califrut_get_products' ) ? califrut_get_products() : array();
?>
<!-- wp:group {"className":"container footer-inner","layout":{"type":"default"}} -->
<div class="wp-block-group container footer-inner"><!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:html -->
<div class="logo-badge"><img class="logo-clean" src="<?php echo esc_url( get_theme_file_uri( 'assets/img/califrut-logo.jpg' ) ); ?>" width="1383" height="1137" alt="Califrut, Quality Food Products" loading="lazy"></div>
<!-- /wp:html -->

<!-- wp:paragraph -->
<p>Califrut Egypt for Food Industry supplies Egyptian frozen fruit to international importers, distributors and food manufacturers.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Products</h2>
<!-- /wp:heading -->

<!-- wp:html -->
<ul>
<?php foreach ( $califrut_products as $califrut_product ) : ?>
<li><a href="<?php echo esc_url( $califrut_product['url'] ); ?>"><?php echo esc_html( $califrut_product['name'] ); ?></a></li>
<?php endforeach; ?>
</ul>
<!-- /wp:html --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Company</h2>
<!-- /wp:heading -->

<!-- wp:list -->
<ul class="wp-block-list"><!-- wp:list-item -->
<li><a href="/packaging-and-private-label/">Packaging and private label</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="/#harvest-calendar">Harvest calendar</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="/about/">About</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="/contact/">Contact</a></li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li><a href="/request-a-quote/">Request a quote</a></li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:group -->

<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"><!-- wp:heading -->
<h2 class="wp-block-heading">Export contact</h2>
<!-- /wp:heading -->

<!-- wp:califrut/contact-details {"fields":"email,phone,whatsapp,address,certifications"} /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"footer-bottom","layout":{"type":"default"}} -->
<div class="wp-block-group footer-bottom"><!-- wp:group {"className":"container","layout":{"type":"default"}} -->
<div class="wp-block-group container"><!-- wp:paragraph -->
<p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> Califrut Egypt for Food Industry</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph -->
<p>Quality Food Products</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
