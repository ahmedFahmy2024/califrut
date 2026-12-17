<?php
/**
 * Page not found.
 *
 * @package CalifrutHarvest
 */

get_header();
?>
<section class="nf"><div><img src="<?php echo esc_url( califrut_harvest_img( 'strawberries' ) ); ?>" alt=""><h1>Page not found</h1><p>The link may be old or mistyped.</p><a class="btn" href="<?php echo esc_url( home_url( '/products/' ) ); ?>">See the range</a></div></section>
<?php
get_footer();
