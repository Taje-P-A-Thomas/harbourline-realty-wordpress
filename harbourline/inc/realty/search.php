<?php
/**
 * Property cards, searching (server side, with shareable links) and the island map.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Cards and searching ---------- */

function harb_card( $p, $i = 0, $extra = '' ) {
	$id     = $p->ID;
	$url    = get_permalink( $id );
	$labels = harb_labels();
	$label  = cw_meta( $id, 'label' );
	$area   = cw_term_names( $id, 'harb_area' );
	$photos = count( cw_gallery_ids( $id ) );
	$html   = '<article class="harb-card reveal reveal-d' . ( $i % 3 ) . ( harb_is_closed( $id ) ? ' is-closed' : '' ) . ' ' . esc_attr( $extra ) . '" data-id="' . (int) $id . '">';
	$html  .= '<div class="harb-card__media"><a href="' . esc_url( $url ) . '" tabindex="-1" aria-hidden="true">' . cw_post_image( $id, 'medium_large', array( 'sizes' => '(max-width: 700px) 100vw, 33vw' ) ) . '</a>';
	$html  .= '<div class="harb-card__tags"><span class="harb-tag harb-tag--' . esc_attr( cw_meta( $id, 'status', 'sale' ) ) . '">' . esc_html( harb_statuses()[ cw_meta( $id, 'status', 'sale' ) ] ) . '</span>' . ( $label && isset( $labels[ $label ] ) ? '<span class="harb-tag harb-tag--' . esc_attr( $label ) . '">' . esc_html( $labels[ $label ] ) . '</span>' : '' ) . '</div>';
	$html  .= '<button type="button" class="harb-save" data-harb-save="' . (int) $id . '" aria-pressed="false" aria-label="' . esc_attr( 'Save ' . $p->post_title ) . '">' . cw_icon( 'heart', 20 ) . '</button>';
	$html  .= $photos > 1 ? '<span class="harb-card__count">' . cw_icon( 'grid', 14 ) . ' ' . (int) $photos . '</span>' : '';
	$html  .= '</div><div class="harb-card__body">';
	$html  .= '<p class="harb-card__price">' . harb_price_html( $id ) . '</p>';
	$html  .= '<h3 class="harb-card__title"><a href="' . esc_url( $url ) . '">' . esc_html( $p->post_title ) . '</a></h3>';
	$html  .= '<p class="harb-card__where">' . cw_icon( 'pin', 15 ) . esc_html( cw_meta( $id, 'address', $area ? $area[0] : '' ) ) . '</p>';
	$html  .= harb_facts( $id );
	return $html . '</div></article>';
}

function harb_sorts() {
	return array(
		'featured'   => 'Recommended',
		'newest'     => 'Newest',
		'price-asc'  => 'Price: low to high',
		'price-desc' => 'Price: high to low',
		'size'       => 'Largest first',
	);
}

/** Price steps for each kind of listing, used in the search menus. */
function harb_price_steps() {
	return array(
		'sale' => array( 150000, 250000, 350000, 500000, 750000, 1000000, 1500000 ),
		'rent' => array( 1000, 1500, 2000, 2500, 3000, 4000, 5000 ),
	);
}
function harb_short_money( $n ) {
	$sym = cw_biz( 'currency_symbol' );
	if ( $n >= 1000000 ) {
		return $sym . rtrim( rtrim( number_format( $n / 1000000, 2 ), '0' ), '.' ) . 'M';
	}
	if ( $n >= 10000 ) {
		return $sym . number_format( $n / 1000 ) . 'k';
	}
	return $sym . number_format_i18n( $n );
}

function harb_filters_from( $src ) {
	$g    = function ( $k ) use ( $src ) {
		return isset( $src[ $k ] ) ? wp_unslash( $src[ $k ] ) : '';
	};
	$sort = sanitize_key( $g( 'sort' ) );
	$st   = sanitize_key( $g( 'status' ) );
	$feat = $g( 'features' );
	$feat = is_array( $feat ) ? $feat : array_filter( explode( ',', (string) $feat ) );
	return array(
		'status'   => isset( harb_statuses()[ $st ] ) ? $st : '',
		'area'     => sanitize_title( $g( 'area' ) ),
		'type'     => sanitize_title( $g( 'type' ) ),
		'min'      => max( 0, (int) $g( 'min' ) ),
		'max'      => max( 0, (int) $g( 'max' ) ),
		'beds'     => max( 0, min( 6, (int) $g( 'beds' ) ) ),
		'features' => array_values( array_intersect( array_map( 'sanitize_key', $feat ), array_keys( harb_features() ) ) ),
		'sort'     => isset( harb_sorts()[ $sort ] ) ? $sort : 'featured',
	);
}

/** Listings matching the search. */
function harb_query( $f ) {
	$f    = wp_parse_args( $f, harb_filters_from( array() ) );
	$args = array(
		'post_type'   => 'harb_property',
		'numberposts' => -1,
		'post_status' => 'publish',
	);
	$tax  = array();
	if ( $f['area'] ) {
		$tax[] = array(
			'taxonomy' => 'harb_area',
			'field'    => 'slug',
			'terms'    => $f['area'],
		);
	}
	if ( $f['type'] ) {
		$tax[] = array(
			'taxonomy' => 'harb_type',
			'field'    => 'slug',
			'terms'    => $f['type'],
		);
	}
	if ( $tax ) {
		$args['tax_query'] = $tax;
	}
	$posts = array_values(
		array_filter(
			get_posts( $args ),
			function ( $p ) use ( $f ) {
				$id = $p->ID;
				if ( $f['status'] && cw_meta( $id, 'status', 'sale' ) !== $f['status'] ) {
					return false;
				}
				if ( $f['status'] && $f['min'] && harb_price( $id ) < $f['min'] ) {
					return false;
				}
				if ( $f['status'] && $f['max'] && harb_price( $id ) > $f['max'] ) {
					return false;
				}
				if ( $f['beds'] && (int) cw_meta( $id, 'beds' ) < $f['beds'] ) {
					return false;
				}
				if ( $f['features'] && array_diff( $f['features'], harb_feature_keys( $id ) ) ) {
					return false;
				}
				return true;
			}
		)
	);
	usort(
		$posts,
		function ( $a, $b ) use ( $f ) {
		// Sold and let homes always go to the end.
			$c = (int) harb_is_closed( $a->ID ) <=> (int) harb_is_closed( $b->ID );
			if ( $c ) {
				return $c;
			}
			switch ( $f['sort'] ) {
				case 'price-asc':
					return harb_price( $a->ID ) <=> harb_price( $b->ID );
				case 'price-desc':
					return harb_price( $b->ID ) <=> harb_price( $a->ID );
				case 'size':
					return (int) cw_meta( $b->ID, 'size' ) <=> (int) cw_meta( $a->ID, 'size' );
				case 'newest':
					$order = strcmp( $b->post_date, $a->post_date );
					return $order ? $order : ( $b->ID <=> $a->ID );
				default:
					$order = (int) cw_meta( $b->ID, 'featured' ) <=> (int) cw_meta( $a->ID, 'featured' );
					return $order ? $order : strcmp( $b->post_date, $a->post_date );
			}
		}
	);
	return $posts;
}

function harb_count_label( $n, $f = array() ) {
	$what = ! empty( $f['status'] ) ? ( 'rent' === $f['status'] ? _n( 'home to rent', 'homes to rent', $n, 'default' ) : _n( 'property for sale', 'properties for sale', $n, 'default' ) ) : _n( 'property', 'properties', $n, 'default' );
	return sprintf( '%d %s', $n, $what );
}

function harb_grid_html( $posts ) {
	if ( ! $posts ) {
		return '<div class="harb-none">' . cw_icon( 'search', 28 ) . '<p><strong>No homes match that search yet.</strong></p><p>Try a wider area or price, or ask us to look for you: new homes come in every week.</p><button type="button" class="cw-btn cw-btn--ghost" data-harb-reset>Clear filters</button></div>';
	}
	$html = '';
	foreach ( $posts as $i => $p ) {
		$html .= harb_card( $p, $i );
	}
	return $html;
}

/** Map pins for a set of listings. */
function harb_pins( $posts ) {
	$pins = array();
	foreach ( $posts as $p ) {
		$lat = (float) cw_meta( $p->ID, 'lat' );
		$lng = (float) cw_meta( $p->ID, 'lng' );
		if ( ! $lat || ! $lng ) {
			continue;
		}
		$pins[] = array(
			'id'     => $p->ID,
			'lat'    => $lat,
			'lng'    => $lng,
			'title'  => $p->post_title,
			'price'  => harb_short_money( harb_price( $p->ID ) ) . ( harb_is_rent( $p->ID ) ? '/mo' : '' ),
			'url'    => get_permalink( $p->ID ),
			'img'    => get_the_post_thumbnail_url( $p->ID, 'medium' ),
			'where'  => cw_meta( $p->ID, 'address' ),
			'closed' => harb_is_closed( $p->ID ),
		);
	}
	return $pins;
}

/**
 * Jamaica's coastline (simplified), as longitude and latitude, for the listings map.
 * Drawn in the browser as SVG, so the map needs no outside map service.
 */
function harb_coast() {
	return array( array( -78.37, 18.27 ), array( -78.33, 18.36 ), array( -78.26, 18.45 ), array( -78.17, 18.46 ), array( -78.05, 18.45 ), array( -77.92, 18.52 ), array( -77.78, 18.52 ), array( -77.65, 18.50 ), array( -77.48, 18.47 ), array( -77.40, 18.47 ), array( -77.25, 18.45 ), array( -77.10, 18.41 ), array( -76.95, 18.40 ), array( -76.89, 18.37 ), array( -76.77, 18.29 ), array( -76.66, 18.23 ), array( -76.52, 18.19 ), array( -76.45, 18.18 ), array( -76.33, 18.08 ), array( -76.25, 18.02 ), array( -76.19, 17.93 ), array( -76.30, 17.88 ), array( -76.41, 17.87 ), array( -76.56, 17.87 ), array( -76.70, 17.93 ), array( -76.84, 17.93 ), array( -76.88, 17.95 ), array( -76.95, 17.86 ), array( -77.06, 17.83 ), array( -77.18, 17.72 ), array( -77.30, 17.80 ), array( -77.43, 17.84 ), array( -77.56, 17.86 ), array( -77.68, 17.85 ), array( -77.76, 17.88 ), array( -77.85, 18.02 ), array( -77.96, 18.07 ), array( -78.06, 18.12 ), array( -78.13, 18.20 ), array( -78.25, 18.21 ), array( -78.35, 18.24 ) );
}

/* Places named on the map. */
function harb_places() {
	return array( array( 'Kingston', -76.79, 17.99 ), array( 'Montego Bay', -77.92, 18.47 ), array( 'Ocho Rios', -77.10, 18.40 ), array( 'Mandeville', -77.50, 18.04 ), array( 'Port Antonio', -76.45, 18.17 ), array( 'Negril', -78.34, 18.29 ), array( 'Treasure Beach', -77.75, 17.89 ) );
}

function harb_map_html( $posts, $extra_class = '' ) {
	$data = array(
		'coast'  => harb_coast(),
		'places' => harb_places(),
		'pins'   => harb_pins( $posts ),
	);
	return '<div class="harb-map ' . esc_attr( $extra_class ) . '" data-harb-map="' . esc_attr( wp_json_encode( $data ) ) . '"><div class="harb-map__stage" role="img" aria-label="Map of Jamaica showing the listings"></div><div class="harb-map__tools"><button type="button" class="harb-map__btn" data-harb-zoom="in" aria-label="Zoom in">' . cw_icon( 'plus', 18 ) . '</button><button type="button" class="harb-map__btn" data-harb-zoom="out" aria-label="Zoom out">' . cw_icon( 'minus', 18 ) . '</button><button type="button" class="harb-map__btn harb-map__btn--text" data-harb-zoom="reset">Whole island</button></div><div class="harb-map__pop" data-harb-pop hidden></div></div>';
}

/* ---------- Search in the browser ---------- */

add_action(
	'rest_api_init',
	function () {
		register_rest_route(
			'harb/v1',
			'/listings',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => function ( WP_REST_Request $r ) {
					$f     = harb_filters_from( $r->get_params() );
					$posts = harb_query( $f );
					return array(
						'count' => count( $posts ),
						'label' => harb_count_label( count( $posts ), $f ),
						'html'  => harb_grid_html( $posts ),
						'pins'  => harb_pins( $posts ),
					);
				},
			)
		);
		register_rest_route(
			'harb/v1',
			'/saved',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => function ( WP_REST_Request $r ) {
					$ids   = array_slice( array_filter( array_map( 'absint', explode( ',', (string) $r->get_param( 'ids' ) ) ) ), 0, 50 );
					$posts = $ids ? get_posts(
						array(
							'post_type'   => 'harb_property',
							'post__in'    => $ids,
							'orderby'     => 'post__in',
							'numberposts' => 50,
						)
					) : array();
					$html  = '';
					foreach ( $posts as $i => $p ) {
						$html .= harb_card( $p, $i );
					}
					return array(
						'ids'  => wp_list_pluck( $posts, 'ID' ),
						'html' => $html,
					);
				},
			)
		);
		register_rest_route(
			'harb/v1',
			'/slots',
			array(
				'methods'             => 'GET',
				'permission_callback' => '__return_true',
				'callback'            => function ( WP_REST_Request $r ) {
					$pid  = absint( $r->get_param( 'property' ) );
					$date = (string) $r->get_param( 'date' );
					if ( ! $pid || ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
						return new WP_Error( 'harb_bad', 'Choose a property and a date.', array( 'status' => 400 ) );
					}
					$note  = harb_date_problem( $date );
					$open  = $note ? array() : harb_slots_for( $date );
					$taken = harb_taken_slots( $pid, $date );
					$out   = array();
					foreach ( $open as $t => $label ) {
						$out[] = array(
							'time'  => $t,
							'label' => $label,
							'free'  => ! in_array( $t, $taken, true ),
						);
					}
					return array(
						'date'  => $date,
						'slots' => $out,
						'note'  => $note,
					);
				},
			)
		);
	}
);
