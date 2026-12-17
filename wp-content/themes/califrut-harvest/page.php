<?php
/**
 * Pages. Designed pages are built from full-width section groups; anything else is plain text.
 *
 * @package CalifrutHarvest
 */

get_header();
while ( have_posts() ) {
	the_post();
	if ( false !== strpos( get_the_content(), '"tagName":"section"' ) ) {
		the_content();
	} else {
		echo '<div class="w prose"><h1>' . esc_html( get_the_title() ) . '</h1>';
		the_content();
		echo '</div>';
	}
}
get_footer();
