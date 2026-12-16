<?php
/**
 * Markup for every block. Component class names follow design/califrut-design-system.html.
 *
 * @package CalifrutProducts
 */

defined( 'ABSPATH' ) || exit;

/**
 * Typographic clean-up for display only: "15-25 mm" to "15–25 mm", "10 x 10" to "10 × 10".
 *
 * @param string $text Plain text.
 * @return string Escaped HTML.
 */
function califrut_text( $text ) {
	$text = preg_replace( '/(\d)\s*-\s*(\d)/', '$1–$2', $text );
	$text = preg_replace( '/(\d) x (?=\d)/', '$1 × ', $text );
	$text = str_replace( ' - ', ' – ', $text );
	return esc_html( $text );
}

/**
 * The product picture: the real featured image once set, otherwise the temporary illustration.
 *
 * @param array<string, mixed> $product Product data.
 * @param string               $loading Loading attribute.
 * @return array{html: string, temporary: bool}
 */
function califrut_product_picture( $product, $loading = 'lazy' ) {
	if ( has_post_thumbnail( $product['id'] ) ) {
		return array(
			'html'      => get_the_post_thumbnail( $product['id'], 'large', array( 'loading' => $loading ) ),
			'temporary' => false,
		);
	}
	return array(
		'html'      => califrut_image_tag( $product['image'], 'Temporary illustration of ' . $product['name'], $loading ),
		'temporary' => true,
	);
}

/**
 * An image tag with intrinsic dimensions, so nothing shifts while it loads.
 *
 * @param string $file    File in assets/img, or a URL.
 * @param string $alt     Alternative text.
 * @param string $loading Loading attribute.
 * @return string
 */
function califrut_image_tag( $file, $alt, $loading = 'lazy' ) {
	$url = califrut_image_url( $file );
	if ( '' === $url ) {
		return '';
	}
	$path = CALIFRUT_PRODUCTS_DIR . 'assets/img/' . basename( $file );
	$size = is_readable( $path ) ? wp_getimagesize( $path ) : false;
	return sprintf(
		'<img src="%s" alt="%s"%s loading="%s" decoding="async">',
		esc_url( $url ),
		esc_attr( $alt ),
		$size ? ' width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"' : '',
		esc_attr( $loading )
	);
}

/**
 * Product catalogue grid.
 *
 * @return string
 */
function califrut_render_product_grid() {
	$temporary = false;
	ob_start();
	echo '<div class="cf-catalogue"><ul class="product-grid">';
	foreach ( califrut_get_products() as $product ) {
		$picture   = califrut_product_picture( $product );
		$temporary = $temporary || $picture['temporary'];
		?>
		<li class="product-card" data-months="<?php echo esc_attr( $product['months'] ); ?>">
			<div class="product-media">
				<span class="product-badge"><span class="product-badge-label">Harvest ·</span> <?php echo esc_html( $product['season_short'] ); ?></span>
				<?php echo $picture['html']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<div class="product-body">
				<h3 class="product-title"><?php echo esc_html( $product['name'] ); ?></h3>
				<ul class="product-meta">
					<li><strong><?php echo esc_html( $product['varieties_label'] ); ?>:</strong> <?php echo califrut_text( $product['varieties'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
					<li><strong>Forms (<?php echo count( $product['forms'] ); ?>):</strong> <?php echo esc_html( $product['forms_summary'] ); ?></li>
					<li><strong>Season:</strong> <?php echo califrut_text( $product['season'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></li>
				</ul>
				<div class="product-foot">
					<a class="btn btn--secondary btn--sm" href="<?php echo esc_url( $product['url'] ); ?>">View <?php echo esc_html( $product['name'] ); ?></a>
					<a class="btn btn--primary btn--sm" href="<?php echo esc_url( califrut_quote_url( array( 'product' => $product['slug'] ) ) ); ?>">Quote<span class="sr-only"> <?php echo esc_html( $product['name'] ); ?></span></a>
				</div>
			</div>
		</li>
		<?php
	}
	?>
		<li class="product-card product-card--mixed">
			<h3 class="product-title">Need more than one fruit?</h3>
			<p>Add extra fruits to a single quote request and tell us the cut and pack you want for each.</p>
			<a class="btn btn--on-dark" href="<?php echo esc_url( califrut_quote_url() ); ?>">Start a mixed request</a>
		</li>
	</ul>
	<?php if ( $temporary ) : ?>
		<p class="cf-note">Temporary illustrations from the product sheets. They do not show actual Califrut stock. <?php echo califrut_marker( 'real Califrut photography' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
	<?php endif; ?>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Wording for a calendar code.
 *
 * @param string $code P, M, E, S or -.
 * @return array{class: string, label: string, symbol: string, full: string}
 */
function califrut_harvest_code( $code ) {
	$codes = array(
		'P' => array( 'peak', 'PEAK', '★', 'Peak harvest' ),
		'M' => array( 'main', 'MAIN', '●', 'Main harvest' ),
		'E' => array( 'ext', 'EXT', '○', 'Extended harvest' ),
		'S' => array( 'ext', 'SEC', '○', 'Secondary harvest' ),
		'-' => array( 'off', '–', '–', 'No harvest' ),
	);
	$found = $codes[ $code ] ?? $codes['-'];
	return array(
		'class'  => 'cal-cell--' . $found[0],
		'label'  => $found[1],
		'symbol' => $found[2],
		'full'   => $found[3],
	);
}

/**
 * Twelve compact month chips for one product.
 *
 * @param array<string, mixed> $product Product data.
 * @return string
 */
function califrut_month_chips( $product ) {
	$html = '<ul class="cal-mobile-months">';
	foreach ( CALIFRUT_MONTHS as $i => $month ) {
		$code  = califrut_harvest_code( $product['months'][ $i ] );
		$html .= sprintf(
			'<li class="cal-m-chip %s" data-month="%d"><span aria-hidden="true">%s</span><small aria-hidden="true">%s</small><span class="sr-only">%s: %s</span></li>',
			$code['class'],
			$i,
			$month,
			$code['symbol'],
			$month,
			$code['full']
		);
	}
	return $html . '</ul>';
}

/**
 * Colour key shared by the calendar and the product page.
 *
 * @return string
 */
function califrut_calendar_legend() {
	return '<ul class="calendar-legend" aria-label="Calendar key">
		<li class="legend-item"><i class="legend-dot cal-cell--peak"></i> Peak (★)</li>
		<li class="legend-item"><i class="legend-dot cal-cell--main"></i> Main (●)</li>
		<li class="legend-item"><i class="legend-dot cal-cell--ext"></i> Extended / secondary (○)</li>
		<li class="legend-item"><i class="legend-dot legend-dot--now"></i> Current month</li>
	</ul>';
}

/**
 * Twelve-month harvest calendar. The script marks the current month from the visitor's date, so a
 * cached page is never out of date. Without JavaScript the full calendar still shows.
 *
 * @return string
 */
function califrut_render_harvest_calendar() {
	$products   = califrut_get_products_by_harvest();
	$year_round = array();
	$unsure     = array();
	foreach ( $products as $product ) {
		if ( false !== stripos( $product['season'], 'Year-round supply' ) ) {
			$year_round[] = $product['name'];
		} elseif ( '' !== $product['season_note'] ) {
			$unsure[] = $product['name'];
		}
	}
	ob_start();
	?>
	<div class="calendar-shell" data-cf-calendar data-quote-url="<?php echo esc_url( califrut_quote_url() ); ?>">
		<div class="calendar-top">
			<p class="calendar-intro">Bars show fresh harvest and packing windows in Egypt.</p>
			<p class="in-season-pills" data-cf-pills hidden></p>
		</div>
		<div class="calendar-toolbar">
			<div class="filter-group" role="group" aria-label="Filter the harvest calendar" data-cf-filters hidden>
				<button type="button" class="filter-chip" data-filter="all" aria-pressed="true">All <?php echo count( $products ); ?> fruits</button>
				<button type="button" class="filter-chip" data-filter="now" aria-pressed="false">In harvest now</button>
				<button type="button" class="filter-chip" data-filter="ws" aria-pressed="false">Winter–Spring (Dec–May)</button>
				<button type="button" class="filter-chip" data-filter="sa" aria-pressed="false">Summer–Autumn (Jun–Nov)</button>
			</div>
			<?php echo califrut_calendar_legend(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>

		<table class="cal-table-desktop">
			<caption class="sr-only">Twelve-month Egyptian harvest calendar by fruit</caption>
			<thead>
				<tr>
					<th scope="col">Fruit</th>
					<?php foreach ( CALIFRUT_MONTHS as $i => $month ) : ?>
						<th scope="col" data-month="<?php echo (int) $i; ?>"><?php echo esc_html( $month ); ?></th>
					<?php endforeach; ?>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $products as $product ) : ?>
					<tr data-slug="<?php echo esc_attr( $product['slug'] ); ?>" data-name="<?php echo esc_attr( $product['name'] ); ?>" data-months="<?php echo esc_attr( $product['months'] ); ?>">
						<th scope="row"><a href="<?php echo esc_url( $product['url'] ); ?>"><?php echo esc_html( $product['name'] ); ?></a></th>
						<?php
						foreach ( CALIFRUT_MONTHS as $i => $month ) {
							$code = califrut_harvest_code( $product['months'][ $i ] );
							printf(
								'<td><span class="cal-cell %s" data-month="%d"><span aria-hidden="true">%s</span><span class="sr-only">%s</span></span></td>',
								esc_attr( $code['class'] ),
								(int) $i,
								esc_html( $code['label'] ),
								esc_html( $code['full'] )
							);
						}
						?>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<div class="cal-mobile-list">
			<?php foreach ( $products as $product ) : ?>
				<div class="cal-mobile-card" data-months="<?php echo esc_attr( $product['months'] ); ?>">
					<div class="cal-mobile-head">
						<a href="<?php echo esc_url( $product['url'] ); ?>"><?php echo esc_html( $product['name'] ); ?></a>
						<span><?php echo esc_html( $product['season_short'] ); ?></span>
					</div>
					<?php echo califrut_month_chips( $product ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="cal-foot">
			<p>
				<strong>Frozen stock:</strong> <?php echo esc_html( wp_sprintf( '%l', $year_round ) ); ?> are supplied year-round, subject to stock availability.
				<?php
				if ( $unsure ) {
					echo califrut_marker( 'confirm year-round frozen stock for ' . wp_sprintf( '%l', $unsure ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				}
				?>
			</p>
			<a class="btn btn--primary btn--sm" data-cf-season-cta href="<?php echo esc_url( califrut_quote_url() ); ?>">Request an offer for in-season lots</a>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Small drawing for a pack format, sized in proportion to its weight.
 *
 * @param string $kind bag-s, bag-m, bag-l, carton, sack or label.
 * @return string
 */
function califrut_pack_icon( $kind ) {
	$bag = static function ( $w, $h ) {
		return sprintf(
			'<svg width="%1$d" height="%2$d" viewBox="0 0 %1$d %2$d" aria-hidden="true"><rect x="3" y="3" width="%3$d" height="%4$d" rx="5" fill="#fff" stroke="#1e4d33" stroke-width="2"/><rect x="9" y="%5$d" width="%6$d" height="%7$d" rx="2" fill="#d6e5da"/><circle cx="%8$d" cy="%9$d" r="%10$d" fill="#c72838" opacity=".85"/></svg>',
			$w,
			$h,
			$w - 6,
			$h - 6,
			(int) ( $h * .22 ),
			$w - 18,
			(int) ( $h * .16 ),
			(int) ( $w / 2 ),
			(int) ( $h * .64 ),
			(int) ( $w * .19 )
		);
	};
	switch ( $kind ) {
		case 'bag-s':
			return $bag( 38, 48 );
		case 'bag-m':
			return $bag( 46, 60 );
		case 'bag-l':
			return $bag( 54, 70 );
		case 'bag-xl':
			return $bag( 62, 78 );
		case 'carton':
			return '<svg width="86" height="66" viewBox="0 0 86 66" aria-hidden="true"><rect x="4" y="10" width="78" height="52" rx="4" fill="#d9b98b" stroke="#8a683a" stroke-width="2"/><line x1="4" y1="24" x2="82" y2="24" stroke="#8a683a" stroke-width="1.5"/><rect x="24" y="32" width="38" height="18" rx="2" fill="#1e4d33"/></svg>';
		case 'sack':
			return '<svg width="68" height="84" viewBox="0 0 68 84" aria-hidden="true"><rect x="6" y="4" width="56" height="76" rx="10" fill="#eef1ef" stroke="#4b5b51" stroke-width="2"/><rect x="14" y="26" width="40" height="18" rx="2" fill="#1e4d33"/></svg>';
		default:
			return '<svg width="64" height="72" viewBox="0 0 64 72" aria-hidden="true"><rect x="4" y="4" width="56" height="64" rx="8" fill="#fff" stroke="#2c6d07" stroke-width="2" stroke-dasharray="5 4"/><text x="32" y="35" text-anchor="middle" font-size="11" font-weight="700" fill="#1e4d33">YOUR</text><text x="32" y="48" text-anchor="middle" font-size="11" font-weight="700" fill="#1e4d33">BRAND</text></svg>';
	}
}

/**
 * Names of the products that list any of the given pack codes.
 *
 * @param string[] $codes Pack codes.
 * @return string[]
 */
function califrut_products_with_pack( $codes ) {
	$names = array();
	foreach ( califrut_get_products() as $product ) {
		foreach ( $product['packaging'] as $row ) {
			if ( array_intersect( $codes, array_map( 'strval', array_keys( $row[2] ?? array() ) ) ) ) {
				$names[] = $product['name'];
				break;
			}
		}
	}
	return $names;
}

/**
 * Interactive packaging selector.
 *
 * @return string
 */
function califrut_render_packaging_selector() {
	$options = array(
		array( '400 g / 500 g', 'Retail', 'bag-s', array( '400g', '500g' ), '400g', 'Retail freezer packs.', 'pack-400-500g.webp', 'confirm 400 g / 500 g strawberry retail bags' ),
		array( '1 kg bag', 'Retail / foodservice', 'bag-m', array( '1kg' ), '1kg', 'Retail and foodservice bag.', 'pack-1kg.webp', '' ),
		array( '2.5 kg bag', 'Foodservice', 'bag-l', array( '2.5kg' ), '2.5kg', 'Foodservice bag.', 'pack-2-5kg.webp', '' ),
		array( '5 kg bag', 'Commercial', 'bag-xl', array( '5kg' ), '5kg', 'Commercial packaging.', '', '' ),
		array( '10 kg carton', 'Bulk export', 'carton', array( '10kg' ), '10kg', 'Bulk export carton. Strawberry cartons have a food-grade PE inner liner.', 'pack-10kg.webp', 'confirm the inner liner for the other fruits' ),
		array( '20 kg / 25 kg', 'Industrial bulk', 'sack', array( '20kg', '25kg' ), '25kg', 'Industrial bulk packaging. Strawberries come in 25 kg bags; most other fruits list 20 kg and 25 kg cartons. Mango is subject to availability.', 'pack-25kg-sack.webp', '' ),
		array( 'Private label', 'Your brand', 'label', array( 'custom' ), 'custom', 'Private label solutions are available upon request. Packaging types, sizes and branding follow customer requirements, subject to confirmation.', '', 'private label minimums, lead times and artwork requirements' ),
	);
	$active  = 4;
	$total   = count( califrut_get_products() );

	ob_start();
	?>
	<div class="pack-board" data-cf-packs>
		<div class="pack-grid" role="group" aria-label="Choose a pack format">
			<?php foreach ( $options as $i => $option ) : ?>
				<button type="button" class="pack-option" aria-pressed="<?php echo $active === $i ? 'true' : 'false'; ?>" aria-controls="cf-pack-panel-<?php echo (int) $i; ?>">
					<?php echo califrut_pack_icon( $option[2] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="pack-wt"><?php echo esc_html( $option[0] ); ?></span>
					<span class="pack-tier"><?php echo esc_html( $option[1] ); ?></span>
				</button>
			<?php endforeach; ?>
		</div>
		<div aria-live="polite">
			<?php
			foreach ( $options as $i => $option ) :
				$names = califrut_products_with_pack( $option[3] );
				if ( 'custom' === $option[4] || count( $names ) === $total ) {
					$listed = 'Available for all ' . $total . ' fruits' . ( 'custom' === $option[4] ? ' upon request.' : '.' );
				} else {
					$listed = 'Listed for ' . wp_sprintf( '%l', $names ) . '.';
				}
				?>
				<div class="pack-detail" id="cf-pack-panel-<?php echo (int) $i; ?>"<?php echo $active === $i ? '' : ' hidden'; ?>>
					<?php if ( $option[6] ) : ?>
						<figure class="pack-photo">
							<?php echo califrut_image_tag( $option[6], 'Temporary mockup of the ' . $option[0] . ' strawberry pack' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<figcaption>Temporary mockup</figcaption>
						</figure>
					<?php endif; ?>
					<div class="pack-detail-text">
						<h3><?php echo esc_html( $option[0] . ' · ' . $option[1] ); ?></h3>
						<p><?php echo esc_html( $option[5] ); ?></p>
						<p><strong><?php echo esc_html( $listed ); ?></strong></p>
						<?php
						if ( $option[7] ) {
							echo '<p>' . califrut_marker( $option[7] ) . '</p>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						}
						?>
					</div>
					<a class="btn btn--primary btn--sm" href="<?php echo esc_url( califrut_quote_url( array( 'pack' => $option[4] ) ) ); ?>">Quote <?php echo esc_html( 'custom' === $option[4] ? 'private label' : $option[0] ); ?></a>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Pack sizes by fruit: a table on wide screens, a list per fruit on phones.
 *
 * @return string
 */
function califrut_render_packaging_matrix() {
	$columns  = array(
		'400g'   => '400 g',
		'500g'   => '500 g',
		'1kg'    => '1 kg',
		'2.5kg'  => '2.5 kg',
		'5kg'    => '5 kg',
		'10kg'   => '10 kg',
		'20kg'   => '20 kg',
		'25kg'   => '25 kg',
		'custom' => 'Custom',
	);
	$products = califrut_get_products();
	ob_start();
	?>
	<div class="pack-matrix">
		<table class="spec-table pack-matrix-table">
			<caption class="sr-only">Pack sizes listed for each fruit</caption>
			<thead>
				<tr>
					<th scope="col">Fruit</th>
					<?php foreach ( $columns as $label ) : ?>
						<th scope="col"><?php echo esc_html( $label ); ?></th>
					<?php endforeach; ?>
				</tr>
			</thead>
			<tbody>
				<?php
				foreach ( $products as $product ) {
					$types = array();
					foreach ( $product['packaging'] as $row ) {
						$types += (array) ( $row[2] ?? array() );
					}
					$to_confirm = false !== strpos( $product['packaging_note'], '400 g / 500 g' );
					echo '<tr><th scope="row"><a href="' . esc_url( $product['url'] ) . '">' . esc_html( $product['name'] ) . '</a></th>';
					foreach ( array_keys( $columns ) as $code ) {
						$type = $types[ $code ] ?? '';
						if ( '' !== $type ) {
							echo '<td class="is-listed">' . esc_html( $type ) . '</td>';
						} elseif ( $to_confirm && in_array( $code, array( '400g', '500g' ), true ) ) {
							echo '<td class="is-open">To confirm</td>';
						} elseif ( 'custom' === $code ) {
							echo '<td>Ask us</td>';
						} else {
							echo '<td><span aria-hidden="true">–</span><span class="sr-only">Not listed</span></td>';
						}
					}
					echo '</tr>';
				}
				?>
			</tbody>
		</table>
		<ul class="pack-matrix-list">
			<?php foreach ( $products as $product ) : ?>
				<li>
					<h3><a href="<?php echo esc_url( $product['url'] ); ?>"><?php echo esc_html( $product['name'] ); ?></a></h3>
					<ul>
						<?php
						foreach ( $product['packaging'] as $row ) {
							echo '<li><strong>' . esc_html( $row[0] ) . '</strong> ' . esc_html( $row[1] ) . '</li>';
						}
						if ( '' !== $product['packaging_note'] ) {
							echo '<li>' . califrut_marker( $product['packaging_note'] ) . '</li>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						}
						?>
					</ul>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Full product page.
 *
 * @param array<string, string> $atts Block attributes.
 * @return string
 */
function califrut_render_product_detail( $atts ) {
	$slug    = $atts['product'] ? sanitize_title( $atts['product'] ) : (string) get_post_field( 'post_name', get_the_ID() );
	$product = califrut_get_product( $slug );
	if ( ! $product ) {
		return '';
	}
	$name    = $product['name'];
	$quote   = califrut_quote_url( array( 'product' => $slug ) );
	$picture = califrut_product_picture( $product, 'eager' );
	$facts   = array(
		'Country of Origin'         => califrut_text( $product['origin'] ),
		$product['varieties_label'] => califrut_text( $product['varieties'] ),
		'Ingredients'               => califrut_text( $product['ingredients'] ),
		'Production Season'         => califrut_text( $product['season'] ) . ( $product['season_note'] ? ' ' . califrut_marker( $product['season_note'] ) : '' ),
	);

	ob_start();
	// Every dynamic value below is escaped by califrut_text(), califrut_marker() or an esc_*() call.
	// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped
	?>
	<article class="product-page">
		<nav class="breadcrumb" aria-label="Breadcrumb">
			<ol>
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
				<li><a href="<?php echo esc_url( home_url( '/products/' ) ); ?>">Products</a></li>
				<li aria-current="page"><?php echo esc_html( $name ); ?></li>
			</ol>
		</nav>

		<div class="pdp-top">
			<figure class="pdp-visual">
				<?php echo $picture['html']; ?>
				<?php if ( $picture['temporary'] ) : ?>
					<figcaption>Temporary illustration. It does not show actual Califrut stock. <?php echo califrut_marker( 'real Califrut photography' ); ?></figcaption>
				<?php endif; ?>
			</figure>
			<div>
				<h1 class="pdp-title"><?php echo esc_html( $name ); ?></h1>
				<div class="pdp-description"><?php echo wp_kses_post( wpautop( $product['description'] ) ); ?></div>
				<dl class="quick-facts">
					<?php foreach ( $facts as $label => $value ) : ?>
						<div class="quick-fact"><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo $value; ?></dd></div>
					<?php endforeach; ?>
				</dl>
				<div class="btn-row">
					<a class="btn btn--primary" href="<?php echo esc_url( $quote ); ?>">Request a quote for <?php echo esc_html( $name ); ?></a>
					<a class="btn btn--secondary" href="#packaging">See packaging</a>
				</div>
			</div>
		</div>

		<section class="pdp-subblock" aria-labelledby="forms">
			<h2 id="forms">Available forms &amp; sizes</h2>
			<p class="pdp-intro"><?php echo califrut_text( $product['forms_intro'] ); ?> Choose one to start a quote with it.</p>
			<div data-cf-cuts>
				<div class="cuts-grid">
					<?php
					foreach ( $product['forms'] as $i => $form ) :
						$label = califrut_cut_label( $form );
						$url   = califrut_quote_url(
							array(
								'product' => $slug,
								'cut'     => $label,
							)
						);
						?>
						<button type="button" class="cut-card" aria-pressed="<?php echo 0 === $i ? 'true' : 'false'; ?>" data-url="<?php echo esc_url( $url ); ?>">
							<span class="cut-thumb"><?php echo califrut_image_tag( $form[2] ?? '', '' ); ?></span>
							<span class="cut-name"><?php echo esc_html( $form[0] ); ?></span>
							<span class="cut-size"><?php echo califrut_text( $form[1] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
				<div class="cut-bar">
					<p aria-live="polite">Selected: <strong data-cf-cut-name><?php echo esc_html( $product['forms'][0][0] ?? '' ); ?></strong></p>
					<a class="btn btn--primary btn--sm" data-cf-cut-link href="<?php echo esc_url( $quote ); ?>">Quote this form</a>
				</div>
			</div>
			<?php
			if ( $product['forms_note'] ) {
				echo '<p>' . califrut_marker( $product['forms_note'] ) . '</p>';
			}
			?>
			<?php if ( $product['options'] ) : ?>
				<div class="pdp-options">
					<h3>Options and notes</h3>
					<ul>
						<?php foreach ( $product['options'] as $option ) : ?>
							<li><?php echo califrut_text( $option ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
		</section>

		<section class="pdp-subblock" aria-labelledby="specification">
			<h2 id="specification">Commercial specification</h2>
			<div class="spec-table-wrap">
				<table class="spec-table">
					<caption class="sr-only"><?php echo esc_html( $name ); ?> commercial specification</caption>
					<tbody>
						<tr><th scope="row">Product</th><td><?php echo esc_html( $name ); ?></td></tr>
						<?php foreach ( $facts as $label => $value ) : ?>
							<tr><th scope="row"><?php echo esc_html( $label ); ?></th><td><?php echo $value; ?></td></tr>
						<?php endforeach; ?>
						<tr>
							<th scope="row">Sizes &amp; calibers</th>
							<td>
								<ul class="spec-list">
									<?php foreach ( $product['sizes'] ? $product['sizes'] : $product['forms'] as $row ) : ?>
										<li><strong><?php echo esc_html( $row[0] ); ?>:</strong> <?php echo califrut_text( $row[1] ); ?></li>
									<?php endforeach; ?>
								</ul>
							</td>
						</tr>
						<tr><th scope="row">Private label</th><td>Private label solutions are available upon request.</td></tr>
						<tr>
							<th scope="row">Storage, shelf life, Brix &amp; HS code</th>
							<td><?php echo $product['storage'] ? nl2br( califrut_text( $product['storage'] ) ) : califrut_marker( 'storage temperature, shelf life, Brix range and HS code' ); ?></td>
						</tr>
					</tbody>
				</table>
			</div>
		</section>

		<section class="pdp-subblock" aria-labelledby="packaging">
			<h2 id="packaging">Packaging options</h2>
			<p class="pdp-intro">Packaging types and sizes are available according to customer requirements.</p>
			<div class="spec-table-wrap">
				<table class="spec-table">
					<caption class="sr-only"><?php echo esc_html( $name ); ?> packaging options</caption>
					<tbody>
						<?php foreach ( $product['packaging'] as $row ) : ?>
							<tr><th scope="row"><?php echo esc_html( $row[0] ); ?></th><td><?php echo califrut_text( $row[1] ); ?></td></tr>
						<?php endforeach; ?>
						<?php if ( $product['packaging_note'] ) : ?>
							<tr><th scope="row">Optional retail sizes</th><td><?php echo califrut_marker( $product['packaging_note'] ); ?></td></tr>
						<?php endif; ?>
					</tbody>
				</table>
			</div>
			<p><a href="<?php echo esc_url( home_url( '/packaging-and-private-label/' ) ); ?>">Compare pack sizes across all fruits</a></p>
		</section>

		<section class="pdp-subblock" aria-labelledby="harvest" data-cf-calendar>
			<h2 id="harvest">Harvest window</h2>
			<p class="pdp-intro"><?php echo califrut_text( $product['season'] ); ?></p>
			<div class="pdp-months"><?php echo califrut_month_chips( $product ); ?></div>
			<?php echo califrut_calendar_legend(); ?>
		</section>

		<section class="pdp-cta" aria-labelledby="pdp-cta-title">
			<h2 id="pdp-cta-title">Get an offer for <?php echo esc_html( $name ); ?></h2>
			<p>Tell us the form, pack, quantity and destination. <?php echo esc_html( $name ); ?> will already be selected in the form.</p>
			<a class="btn btn--on-dark" href="<?php echo esc_url( $quote ); ?>">Request a quote</a>
		</section>
	</article>
	<?php
	// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
	return (string) ob_get_clean();
}

/**
 * Contact facts.
 *
 * @param array<string, string> $atts Block attributes.
 * @return string
 */
function califrut_render_contact_details( $atts ) {
	$fields = califrut_contact_fields();
	$keys   = array_intersect( array_map( 'trim', explode( ',', $atts['fields'] ) ), array_keys( $fields ) );
	$html   = '';
	foreach ( $keys as $key ) {
		$html .= 'list' === $atts['display']
			? '<div><dt>' . esc_html( $fields[ $key ]['label'] ) . '</dt><dd>' . califrut_contact_value( $key ) . '</dd></div>'
			: '<span>' . califrut_contact_value( $key ) . '</span>';
	}
	return 'list' === $atts['display']
		? '<dl class="cf-contact">' . $html . '</dl>'
		: '<p class="cf-contact-inline">' . $html . '</p>';
}

/**
 * One quote form field with its label, hint and error.
 *
 * @param string               $key      Field key.
 * @param string               $label    Visible label.
 * @param string               $control  Control HTML containing %s where shared attributes go.
 * @param array<string,string> $errors   Current errors.
 * @param string               $hint     Optional hint.
 * @param bool                 $required Whether the field is required.
 * @return string
 */
function califrut_quote_field( $key, $label, $control, $errors, $hint = '', $required = true ) {
	$error       = $errors[ $key ] ?? '';
	$describedby = trim( ( $hint ? 'cf-' . $key . '-hint ' : '' ) . ( $error ? 'cf-' . $key . '-error' : '' ) );
	$attributes  = sprintf(
		'id="cf-%1$s" name="cf_%1$s"%2$s%3$s%4$s',
		esc_attr( $key ),
		$required ? ' required' : '',
		$error ? ' aria-invalid="true"' : '',
		$describedby ? ' aria-describedby="' . esc_attr( $describedby ) . '"' : ''
	);
	return sprintf(
		'<div class="field%s" data-field="%s"><label for="cf-%s">%s%s</label>%s%s%s</div>',
		$error ? ' field--error' : '',
		esc_attr( $key ),
		esc_attr( $key ),
		esc_html( $label ),
		$required ? ' <span aria-hidden="true">*</span>' : ' <span class="field-optional">(optional)</span>',
		str_replace( '%s', $attributes, $control ),
		$hint ? '<span class="field-hint" id="cf-' . esc_attr( $key ) . '-hint">' . esc_html( $hint ) . '</span>' : '',
		$required ? '<span class="field-err" id="cf-' . esc_attr( $key ) . '-error"' . ( $error ? '' : ' hidden' ) . '>' . esc_html( $error ) . '</span>' : ''
	);
}

/**
 * Option tags.
 *
 * @param string[] $labels   Labels, also used as values.
 * @param string   $selected Selected value.
 * @return string
 */
function califrut_options( $labels, $selected ) {
	$html = '';
	foreach ( $labels as $label ) {
		$html .= '<option value="' . esc_attr( $label ) . '"' . selected( $label, $selected, false ) . '>' . califrut_text( $label ) . '</option>';
	}
	return $html;
}

/**
 * One extra-fruit row.
 *
 * @param int|string $index  Row number, or a placeholder in the template.
 * @param string     $slug   Selected product.
 * @param string     $detail Cut and packaging text.
 * @return string
 */
function califrut_extra_row( $index, $slug = '', $detail = '' ) {
	$options = '<option value="">Choose a fruit</option>';
	foreach ( califrut_get_products() as $product ) {
		$options .= '<option value="' . esc_attr( $product['slug'] ) . '"' . selected( $product['slug'], $slug, false ) . '>' . esc_html( $product['name'] ) . '</option>';
	}
	return sprintf(
		'<fieldset class="extra-fruit-row"><legend class="sr-only">Extra fruit %1$s</legend>
			<div class="field"><label for="cf-extra-%1$s">Extra fruit</label><select id="cf-extra-%1$s" name="cf_extra_product[]">%2$s</select></div>
			<div class="field"><label for="cf-extra-detail-%1$s">Cut and packaging</label><input type="text" id="cf-extra-detail-%1$s" name="cf_extra_detail[]" maxlength="200" value="%3$s" placeholder="e.g. 15 × 15 mm dices, 10 kg cartons"></div>
			<button type="button" class="btn btn--ghost btn--sm" data-remove-extra>Remove<span class="sr-only"> extra fruit %1$s</span></button>
		</fieldset>',
		esc_attr( (string) $index ),
		$options,
		esc_attr( $detail )
	);
}

/**
 * Request a Quote form, or the confirmation after a successful submission.
 *
 * @return string
 */
function califrut_render_quote_form() {
	$done = califrut_quote_confirmation();
	if ( $done ) {
		return califrut_render_quote_confirmation( $done );
	}

	$products = califrut_get_products();
	$state    = califrut_quote_state();
	$errors   = $state['errors'];
	$values   = $state['values'];
	$wanted   = '';

	if ( ! $values ) {
		// Fresh form: preselect from the link the buyer followed.
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		$get     = static function ( $key ) {
			return isset( $_GET[ $key ] ) && is_string( $_GET[ $key ] ) ? sanitize_text_field( wp_unslash( $_GET[ $key ] ) ) : '';
		};
		$product = $products[ $get( 'product' ) ] ?? null;
		$wanted  = $get( 'pack' );
		$extras  = array();
		foreach ( array_slice( array_filter( explode( ',', $get( 'extra' ) ) ), 0, CALIFRUT_MAX_EXTRAS ) as $slug ) {
			if ( isset( $products[ $slug ] ) ) {
				$extras[] = array(
					'product' => $slug,
					'detail'  => '',
				);
			}
		}
		$values = array(
			'product'  => $product['slug'] ?? '',
			'cut'      => $get( 'cut' ),
			'pack'     => '',
			'quantity' => 'Unsure at this time',
			'extras'   => $extras,
		);
		// phpcs:enable WordPress.Security.NonceVerification.Recommended
		if ( $product ) {
			$cuts = califrut_product_cuts( $product );
			if ( ! in_array( $values['cut'], $cuts, true ) ) {
				$values['cut'] = $cuts[0];
			}
			$default = '';
			foreach ( califrut_product_packs( $product ) as $pack ) {
				if ( '' !== $wanted && in_array( $wanted, $pack['codes'], true ) ) {
					$values['pack'] = $pack['label'];
				}
				if ( in_array( '10kg', $pack['codes'], true ) ) {
					$default = $pack['label'];
				}
			}
			$values['pack'] = $values['pack'] ? $values['pack'] : $default;
		}
	}
	$values += array_fill_keys( array( 'country', 'company', 'name', 'email', 'phone', 'notes' ), '' );
	$current = $products[ $values['product'] ] ?? null;

	$product_options = '<option value="">Choose a product</option>';
	$cut_options     = '<option value="">Choose a form or cut</option>';
	$pack_options    = '<option value="">Choose packaging</option>';
	$data            = array();
	foreach ( $products as $slug => $product ) {
		$cuts             = califrut_product_cuts( $product );
		$packs            = califrut_product_packs( $product );
		$data[ $slug ]    = array(
			'cuts'  => $cuts,
			'packs' => $packs,
		);
		$product_options .= '<option value="' . esc_attr( $slug ) . '"' . selected( $slug, $values['product'], false ) . '>' . esc_html( $product['name'] ) . '</option>';
		// Grouped by product so the form works without JavaScript; the script narrows the lists.
		if ( ! $current || $errors ) {
			$is_current    = $slug === $values['product'];
			$cut_options  .= '<optgroup label="' . esc_attr( $product['name'] ) . '">' . califrut_options( $cuts, $is_current ? $values['cut'] : '' ) . '</optgroup>';
			$pack_options .= '<optgroup label="' . esc_attr( $product['name'] ) . '">' . califrut_options( wp_list_pluck( $packs, 'label' ), $is_current ? $values['pack'] : '' ) . '</optgroup>';
		}
	}
	if ( $current && ! $errors ) {
		$cut_options  .= califrut_options( califrut_product_cuts( $current ), $values['cut'] );
		$pack_options .= califrut_options( wp_list_pluck( califrut_product_packs( $current ), 'label' ), $values['pack'] );
	}

	$input = static function ( $key, $type, $extra ) use ( $values ) {
		return '<input type="' . $type . '" %s value="' . esc_attr( str_replace( '%', '&#37;', $values[ $key ] ) ) . '" ' . $extra . '>';
	};

	ob_start();
	// Every dynamic value below is escaped where it is built.
	// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped
	?>
	<form class="form-card" id="quote-form" method="post" action="<?php echo esc_url( get_permalink() . '#quote-form' ); ?>" data-cf-quote data-pack="<?php echo esc_attr( $wanted ); ?>">
		<p class="form-status is-error" data-cf-status role="alert" tabindex="-1"<?php echo $errors ? '' : ' hidden'; ?>><?php echo esc_html( $errors['form'] ?? '' ); ?></p>
		<p class="field-hint form-key">Fields marked <span aria-hidden="true">*</span><span class="sr-only">with an asterisk</span> are required.</p>

		<div class="form-row-2">
			<?php
			echo califrut_quote_field( 'product', 'Product', '<select %s>' . $product_options . '</select>', $errors );
			echo califrut_quote_field( 'cut', 'Form or cut', '<select %s>' . $cut_options . '</select>', $errors );
			echo califrut_quote_field( 'pack', 'Packaging', '<select %s>' . $pack_options . '</select>', $errors );
			echo califrut_quote_field( 'quantity', 'Estimated quantity', '<select %s>' . califrut_options( CALIFRUT_QUANTITIES, $values['quantity'] ) . '</select>', $errors );
			?>
		</div>

		<div class="extra-fruits" data-cf-extras data-max="<?php echo (int) CALIFRUT_MAX_EXTRAS; ?>">
			<div data-cf-extra-list>
				<?php
				foreach ( $values['extras'] as $i => $extra ) {
					echo califrut_extra_row( $i + 1, $extra['product'], $extra['detail'] );
				}
				?>
			</div>
			<button type="button" class="btn btn--secondary btn--sm" data-add-extra hidden>+ Add another fruit to this quote</button>
			<template><?php echo califrut_extra_row( '__N__' ); ?></template>
		</div>

		<div class="form-row-2">
			<?php
			echo califrut_quote_field( 'country', 'Destination country / port', $input( 'country', 'text', 'maxlength="200" autocomplete="country-name" placeholder="e.g. Germany, Hamburg"' ), $errors );
			echo califrut_quote_field( 'company', 'Company name', $input( 'company', 'text', 'maxlength="200" autocomplete="organization"' ), $errors );
			echo califrut_quote_field( 'name', 'Your name', $input( 'name', 'text', 'maxlength="200" autocomplete="name"' ), $errors );
			echo califrut_quote_field( 'email', 'Work email', $input( 'email', 'email', 'maxlength="200" autocomplete="email" placeholder="buyer@company.com"' ), $errors );
			echo califrut_quote_field( 'phone', 'Phone or WhatsApp', $input( 'phone', 'tel', 'maxlength="60" autocomplete="tel"' ), $errors, 'Include the country code.', false );
			?>
		</div>
		<?php echo califrut_quote_field( 'notes', 'Specifications or private label notes', '<textarea %s rows="4" maxlength="2000" placeholder="Target caliber, palletization, delivery window or private label details">' . str_replace( '%', '&#37;', esc_textarea( $values['notes'] ) ) . '</textarea>', $errors, '', false ); ?>

		<div class="cf-trap" aria-hidden="true">
			<label for="cf-website">Leave this field empty</label>
			<input type="text" id="cf-website" name="cf_website" tabindex="-1" autocomplete="off">
		</div>
		<?php wp_nonce_field( 'califrut_quote', 'cf_quote_nonce', false ); ?>
		<button type="submit" class="btn btn--primary">Submit quote request</button>
		<p class="field-hint form-privacy">How we handle your details: <?php echo califrut_marker( 'privacy policy' ); ?></p>
		<script type="application/json" data-cf-quote-data><?php echo wp_json_encode( array( 'products' => $data, 'messages' => califrut_quote_messages() ), JSON_HEX_TAG | JSON_HEX_AMP ); ?></script>
	</form>
	<?php
	// phpcs:enable WordPress.Security.EscapeOutput.OutputNotEscaped
	return (string) ob_get_clean();
}

/**
 * Confirmation panel.
 *
 * @param array<string, mixed> $done Details saved with the confirmation token.
 * @return string
 */
function califrut_render_quote_confirmation( $done ) {
	$rows = array(
		'Reference'    => $done['reference'],
		'Product'      => $done['product'],
		'Form or cut'  => $done['cut'],
		'Packaging'    => $done['pack'],
		'Quantity'     => $done['quantity'],
		'Extra fruits' => implode( ', ', $done['extras'] ),
	);
	$html = '';
	foreach ( array_filter( $rows ) as $label => $value ) {
		$html .= '<div><dt>' . esc_html( $label ) . '</dt><dd>' . califrut_text( $value ) . '</dd></div>';
	}
	return '<div class="form-card quote-done" id="quote-form" role="status" tabindex="-1" data-cf-done>
		<h2>Your quote request was received</h2>
		<p>Keep the reference below for your records. We will reply to the email address you gave. ' . califrut_marker( 'response time' ) . '</p>
		<dl class="cf-contact">' . $html . '</dl>
		<a class="btn btn--secondary" href="' . esc_url( home_url( '/products/' ) ) . '">Back to products</a>
	</div>';
}
