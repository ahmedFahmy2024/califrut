<?php
/**
 * Posts, archives and search results.
 *
 * @package CalifrutHarvest
 */

get_header();
echo '<div class="w prose">';
if ( ! is_singular() ) {
	echo '<h1>' . esc_html( is_search() ? 'Search results' : ( is_home() ? 'News' : wp_strip_all_tags( get_the_archive_title() ) ) ) . '</h1>';
}
if ( ! have_posts() ) {
	echo '<p>Nothing found.</p>';
}
while ( have_posts() ) {
	the_post();
	if ( is_singular() ) {
		echo '<h1>' . esc_html( get_the_title() ) . '</h1>';
		the_content();
	} else {
		echo '<article><h2><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h2>';
		the_excerpt();
		echo '</article>';
	}
}
the_posts_pagination();
echo '</div>';
get_footer();
