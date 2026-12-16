<?php
/**
 * Califrut theme setup.
 *
 * @package Califrut
 */

defined( 'ABSPATH' ) || exit;

const CALIFRUT_FONTS = 'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600&family=IBM+Plex+Mono:wght@400;500&family=Lato:wght@400;700;900&display=swap';

add_action(
	'after_setup_theme',
	static function () {
		add_editor_style( array( CALIFRUT_FONTS, 'assets/css/theme.css' ) );
		add_post_type_support( 'page', 'excerpt' ); // Used as the meta description.
		remove_theme_support( 'core-block-patterns' );
	}
);

add_action(
	'init',
	static function () {
		register_block_pattern_category( 'califrut', array( 'label' => 'Califrut' ) );
		foreach ( array(
			'secondary'    => 'Secondary',
			'on-dark'      => 'Lime, for dark surfaces',
			'outline-dark' => 'Outline, for dark surfaces',
		) as $name => $label ) {
			register_block_style(
				'core/button',
				array(
					'name'  => $name,
					'label' => $label,
				)
			);
		}
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		$css = 'assets/css/theme.css';
		$js  = 'assets/js/theme.js';
		wp_enqueue_style( 'califrut-fonts', CALIFRUT_FONTS, array(), null ); // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion
		// After the plugin's stylesheet, so the theme's tokens win over its fallbacks.
		wp_enqueue_style( 'califrut', get_theme_file_uri( $css ), array(), filemtime( get_theme_file_path( $css ) ) );
		wp_enqueue_script(
			'califrut',
			get_theme_file_uri( $js ),
			array(),
			filemtime( get_theme_file_path( $js ) ),
			array(
				'strategy'  => 'defer',
				'in_footer' => true,
			)
		);
	}
);

add_filter(
	'wp_resource_hints',
	static function ( $urls, $relation ) {
		if ( 'preconnect' === $relation ) {
			$urls[] = array(
				'href'        => 'https://fonts.gstatic.com',
				'crossorigin' => 'anonymous',
			);
		}
		return $urls;
	},
	10,
	2
);

// Lets the mobile menu start closed only when the script that opens it can run.
add_action(
	'wp_head',
	static function () {
		echo "<script>document.documentElement.classList.add('js')</script>\n";
	},
	1
);

// Meta description: the page excerpt, or the start of a product description.
add_action(
	'wp_head',
	static function () {
		if ( ! is_singular() ) {
			return;
		}
		$post = get_queried_object();
		$text = $post->post_excerpt ? $post->post_excerpt : ( 'califrut_product' === $post->post_type ? wp_trim_words( $post->post_content, 26, '...' ) : '' );
		if ( '' !== $text ) {
			echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $text ) ) . '">' . "\n";
		}
	}
);

// Mark the current page in the menu. Menu links are plain URLs, so WordPress cannot match them itself.
add_filter(
	'render_block_core/navigation-link',
	static function ( $html, $block ) {
		$url = (string) ( $block['attrs']['url'] ?? '' );
		if ( false !== strpos( $url, '#' ) ) {
			return $html;
		}
		$link    = untrailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) );
		$current = untrailingslashit( (string) wp_parse_url( add_query_arg( array() ), PHP_URL_PATH ) );
		if ( '' === $link || 0 !== strpos( $current . '/', $link . '/' ) ) {
			return $html;
		}
		$tags = new WP_HTML_Tag_Processor( $html );
		if ( $tags->next_tag( 'a' ) ) {
			$tags->set_attribute( 'aria-current', $link === $current ? 'page' : 'true' );
		}
		return $tags->get_updated_html();
	},
	10,
	2
);
