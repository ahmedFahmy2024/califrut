<?php
/**
 * Site footer.
 *
 * @package CalifrutHarvest
 */

?>
</main>
<footer><div class="w"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/logo.webp' ) ); ?>" width="521" height="460" alt="Califrut home" loading="lazy"></a>
<div><h2>Products</h2><ul class="two">
<?php foreach ( califrut_harvest_fruits() as $califrut_fruit ) : ?>
<li><a href="<?php echo esc_url( $califrut_fruit['url'] ); ?>"><?php echo esc_html( $califrut_fruit['name'] ); ?></a></li>
<?php endforeach; ?>
</ul></div>
<div><h2>Company</h2>
<?php
wp_nav_menu(
	array(
		'theme_location' => 'footer',
		'container'      => false,
		'depth'          => 1,
		'fallback_cb'    => false,
	)
);
?>
</div>
<div><h2>Califrut Egypt for Food Industry</h2><p><?php echo implode( '<br>', array_filter( array_map( 'califrut_harvest_contact', array( 'address', 'phone', 'whatsapp', 'email' ) ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the plugin. ?></p></div></div></footer>
<?php wp_footer(); ?>
</body>
</html>
