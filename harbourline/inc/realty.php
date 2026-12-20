<?php
/**
 * The agency: property listings with live search and an island map, saved homes,
 * property pages with a mortgage calculator and viewing requests that avoid double bookings,
 * agents, home valuations, market insights and listing details for search engines.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Listings and agents ---------- */

add_action( 'init', function () {
	register_post_type( 'harb_property', array(
		'labels'        => array( 'name' => 'Properties', 'singular_name' => 'Property', 'add_new_item' => 'Add a property', 'edit_item' => 'Edit property', 'all_items' => 'All properties', 'menu_name' => 'Properties', 'view_item' => 'View property' ),
		'public'        => true,
		'show_in_rest'  => true,
		'has_archive'   => false,
		'rewrite'       => array( 'slug' => 'property', 'with_front' => false ),
		'menu_icon'     => 'dashicons-admin-home',
		'menu_position' => 5,
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
	) );
	register_post_type( 'harb_agent', array(
		'labels'        => array( 'name' => 'Agents', 'singular_name' => 'Agent', 'add_new_item' => 'Add an agent', 'edit_item' => 'Edit agent', 'all_items' => 'All agents', 'menu_name' => 'Agents' ),
		'public'        => true,
		'show_in_rest'  => true,
		'has_archive'   => false,
		'rewrite'       => array( 'slug' => 'agent', 'with_front' => false ),
		'menu_icon'     => 'dashicons-businessperson',
		'menu_position' => 6,
		'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
	) );
	register_taxonomy( 'harb_type', 'harb_property', array(
		'labels'            => array( 'name' => 'Property types', 'singular_name' => 'Property type', 'menu_name' => 'Types' ),
		'hierarchical'      => true,
		'public'            => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'type' ),
	) );
	register_taxonomy( 'harb_area', 'harb_property', array(
		'labels'            => array( 'name' => 'Areas', 'singular_name' => 'Area', 'menu_name' => 'Areas' ),
		'hierarchical'      => true,
		'public'            => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'rewrite'           => array( 'slug' => 'area' ),
	) );
} );

/* Type and area links open the search with that filter on. */
add_filter( 'term_link', function ( $url, $term ) {
	if ( 'harb_type' === $term->taxonomy ) {
		return add_query_arg( 'type', $term->slug, home_url( '/properties/' ) );
	}
	if ( 'harb_area' === $term->taxonomy ) {
		return add_query_arg( 'area', $term->slug, home_url( '/properties/' ) );
	}
	return $url;
}, 10, 2 );

function harb_statuses() {
	return array( 'sale' => 'For sale', 'rent' => 'For rent' );
}
function harb_labels() {
	return array( 'new' => 'New listing', 'reduced' => 'Price reduced', 'offer' => 'Under offer', 'sold' => 'Sold', 'let' => 'Let agreed' );
}
function harb_features() {
	return array(
		'pool'      => 'Pool',
		'sea'       => 'Sea view',
		'gated'     => 'Gated community',
		'furnished' => 'Furnished',
		'solar'     => 'Solar power',
		'generator' => 'Backup generator',
		'water'     => 'Water tank',
		'garden'    => 'Garden',
		'ac'        => 'Air conditioning',
		'pets'      => 'Pet friendly',
	);
}

cw_field_box( 'harb_property', 'Listing details', array(
	'status'   => array( 'label' => 'Listing', 'type' => 'select', 'options' => harb_statuses() ),
	'price'    => array( 'label' => 'Price (per month for rentals)', 'type' => 'number', 'step' => 1 ),
	'label'    => array( 'label' => 'Label', 'type' => 'select', 'options' => array( '' => 'None' ) + harb_labels() ),
	'featured' => array( 'label' => 'Feature on the home page', 'type' => 'toggle' ),
	'ref'      => array( 'label' => 'Reference', 'type' => 'text', 'placeholder' => 'HL-1024' ),
	'address'  => array( 'label' => 'Neighbourhood and town', 'type' => 'text', 'placeholder' => 'Cherry Gardens, Kingston 8' ),
	'beds'     => array( 'label' => 'Bedrooms', 'type' => 'number' ),
	'baths'    => array( 'label' => 'Bathrooms', 'type' => 'number', 'step' => 0.5 ),
	'size'     => array( 'label' => 'Floor area (sq ft)', 'type' => 'number' ),
	'lot'      => array( 'label' => 'Lot size', 'type' => 'text', 'placeholder' => '0.5 acre' ),
	'year'     => array( 'label' => 'Year built', 'type' => 'number' ),
	'parking'  => array( 'label' => 'Parking spaces', 'type' => 'number' ),
	'features' => array( 'label' => 'Features', 'type' => 'checkboxes', 'options' => harb_features() ),
	'lat'      => array( 'label' => 'Latitude', 'type' => 'text', 'help' => 'For the map, for example 18.0179' ),
	'lng'      => array( 'label' => 'Longitude', 'type' => 'text', 'help' => 'For the map, for example -76.8099' ),
	'agent'    => array( 'label' => 'Listing agent', 'type' => 'post', 'post_type' => 'harb_agent' ),
	'gallery'  => array( 'label' => 'Photos', 'type' => 'gallery' ),
) );

cw_field_box( 'harb_agent', 'Agent details', array(
	'role'      => array( 'label' => 'Role', 'type' => 'text', 'placeholder' => 'Sales agent' ),
	'phone'     => array( 'label' => 'Phone', 'type' => 'text' ),
	'email'     => array( 'label' => 'Email', 'type' => 'text' ),
	'areas'     => array( 'label' => 'Areas covered (for valuation requests)', 'type' => 'text', 'help' => 'Area slugs, comma separated, for example kingston, portland' ),
	'languages' => array( 'label' => 'Languages', 'type' => 'text', 'placeholder' => 'English, Patois' ),
	'since'     => array( 'label' => 'With the agency since', 'type' => 'number' ),
) );

function harb_price( $id ) {
	return (float) cw_meta( $id, 'price', 0 );
}
function harb_is_rent( $id ) {
	return 'rent' === cw_meta( $id, 'status', 'sale' );
}
function harb_is_closed( $id ) {
	return in_array( cw_meta( $id, 'label' ), array( 'sold', 'let' ), true );
}
function harb_price_html( $id ) {
	$html = '<span class="harb-price">' . esc_html( cw_money( harb_price( $id ) ) );
	if ( harb_is_rent( $id ) ) {
		$html .= '<small> /month</small>';
	}
	return $html . '</span>';
}
function harb_feature_keys( $id ) {
	return array_values( array_filter( explode( ',', (string) cw_meta( $id, 'features' ) ) ) );
}
function harb_ref( $id ) {
	return cw_meta( $id, 'ref', 'HL-' . ( 1000 + $id ) );
}
/** A short line of facts: "4 beds · 4.5 baths · 4,200 sq ft". */
function harb_facts( $id, $icons = true ) {
	$out   = array();
	$beds  = (int) cw_meta( $id, 'beds' );
	$baths = (float) cw_meta( $id, 'baths' );
	$size  = (int) cw_meta( $id, 'size' );
	if ( $beds ) {
		$out[] = ( $icons ? cw_icon( 'bed', 17 ) : '' ) . '<span><strong>' . $beds . '</strong> ' . _n( 'bed', 'beds', $beds, 'default' ) . '</span>';
	}
	if ( $baths ) {
		$out[] = ( $icons ? cw_icon( 'bath', 17 ) : '' ) . '<span><strong>' . esc_html( rtrim( rtrim( number_format( $baths, 1 ), '0' ), '.' ) ) . '</strong> ' . ( 1.0 === $baths ? 'bath' : 'baths' ) . '</span>';
	}
	if ( $size ) {
		$out[] = ( $icons ? cw_icon( 'area', 17 ) : '' ) . '<span><strong>' . esc_html( number_format_i18n( $size ) ) . '</strong> sq ft</span>';
	} elseif ( cw_meta( $id, 'lot' ) ) {
		$out[] = ( $icons ? cw_icon( 'area', 17 ) : '' ) . '<span><strong>' . esc_html( cw_meta( $id, 'lot' ) ) . '</strong></span>';
	}
	return $out ? '<ul class="harb-facts"><li>' . implode( '</li><li>', $out ) . '</li></ul>' : '';
}

/* Admin list: photo, price and listing type at a glance. */
add_filter( 'manage_harb_property_posts_columns', function ( $c ) {
	$out = array();
	foreach ( $c as $k => $v ) {
		if ( 'title' === $k ) {
			$out['harb_thumb'] = '';
		}
		$out[ $k ] = $v;
		if ( 'title' === $k ) {
			$out['harb_price']  = 'Price';
			$out['harb_status'] = 'Listing';
		}
	}
	return $out;
}, 20 );
add_action( 'manage_harb_property_posts_custom_column', function ( $col, $id ) {
	if ( 'harb_thumb' === $col ) {
		echo get_the_post_thumbnail( $id, array( 48, 48 ), array( 'style' => 'border-radius:4px;width:48px;height:48px;object-fit:cover' ) ); // phpcs:ignore
	} elseif ( 'harb_price' === $col ) {
		echo wp_kses_post( harb_price_html( $id ) );
	} elseif ( 'harb_status' === $col ) {
		$l = harb_labels();
		echo esc_html( harb_statuses()[ cw_meta( $id, 'status', 'sale' ) ] . ( cw_meta( $id, 'label' ) ? ' · ' . $l[ cw_meta( $id, 'label' ) ] : '' ) );
	}
}, 10, 2 );
add_action( 'admin_head', function () {
	echo '<style>.column-harb_thumb{width:56px}</style>';
} );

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
	return array( 'featured' => 'Recommended', 'newest' => 'Newest', 'price-asc' => 'Price: low to high', 'price-desc' => 'Price: high to low', 'size' => 'Largest first' );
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
	$args = array( 'post_type' => 'harb_property', 'numberposts' => -1, 'post_status' => 'publish' );
	$tax  = array();
	if ( $f['area'] ) {
		$tax[] = array( 'taxonomy' => 'harb_area', 'field' => 'slug', 'terms' => $f['area'] );
	}
	if ( $f['type'] ) {
		$tax[] = array( 'taxonomy' => 'harb_type', 'field' => 'slug', 'terms' => $f['type'] );
	}
	if ( $tax ) {
		$args['tax_query'] = $tax;
	}
	$posts = array_values( array_filter( get_posts( $args ), function ( $p ) use ( $f ) {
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
	} ) );
	usort( $posts, function ( $a, $b ) use ( $f ) {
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
				return strcmp( $b->post_date, $a->post_date ) ?: ( $b->ID <=> $a->ID );
			default:
				return ( (int) cw_meta( $b->ID, 'featured' ) <=> (int) cw_meta( $a->ID, 'featured' ) ) ?: strcmp( $b->post_date, $a->post_date );
		}
	} );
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
			'id'    => $p->ID,
			'lat'   => $lat,
			'lng'   => $lng,
			'title' => $p->post_title,
			'price' => harb_short_money( harb_price( $p->ID ) ) . ( harb_is_rent( $p->ID ) ? '/mo' : '' ),
			'url'   => get_permalink( $p->ID ),
			'img'   => get_the_post_thumbnail_url( $p->ID, 'medium' ),
			'where' => cw_meta( $p->ID, 'address' ),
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

function harb_map_html( $posts, $class = '' ) {
	$data = array( 'coast' => harb_coast(), 'places' => harb_places(), 'pins' => harb_pins( $posts ) );
	return '<div class="harb-map ' . esc_attr( $class ) . '" data-harb-map="' . esc_attr( wp_json_encode( $data ) ) . '"><div class="harb-map__stage" role="img" aria-label="Map of Jamaica showing the listings"></div><div class="harb-map__tools"><button type="button" class="harb-map__btn" data-harb-zoom="in" aria-label="Zoom in">' . cw_icon( 'plus', 18 ) . '</button><button type="button" class="harb-map__btn" data-harb-zoom="out" aria-label="Zoom out">' . cw_icon( 'minus', 18 ) . '</button><button type="button" class="harb-map__btn harb-map__btn--text" data-harb-zoom="reset">Whole island</button></div><div class="harb-map__pop" data-harb-pop hidden></div></div>';
}

/* ---------- Search in the browser ---------- */

add_action( 'rest_api_init', function () {
	register_rest_route( 'harb/v1', '/listings', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function ( WP_REST_Request $r ) {
			$f     = harb_filters_from( $r->get_params() );
			$posts = harb_query( $f );
			return array( 'count' => count( $posts ), 'label' => harb_count_label( count( $posts ), $f ), 'html' => harb_grid_html( $posts ), 'pins' => harb_pins( $posts ) );
		},
	) );
	register_rest_route( 'harb/v1', '/saved', array(
		'methods'             => 'GET',
		'permission_callback' => '__return_true',
		'callback'            => function ( WP_REST_Request $r ) {
			$ids   = array_slice( array_filter( array_map( 'absint', explode( ',', (string) $r->get_param( 'ids' ) ) ) ), 0, 50 );
			$posts = $ids ? get_posts( array( 'post_type' => 'harb_property', 'post__in' => $ids, 'orderby' => 'post__in', 'numberposts' => 50 ) ) : array();
			$html  = '';
			foreach ( $posts as $i => $p ) {
				$html .= harb_card( $p, $i );
			}
			return array( 'ids' => wp_list_pluck( $posts, 'ID' ), 'html' => $html );
		},
	) );
	register_rest_route( 'harb/v1', '/slots', array(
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
				$out[] = array( 'time' => $t, 'label' => $label, 'free' => ! in_array( $t, $taken, true ) );
			}
			return array( 'date' => $date, 'slots' => $out, 'note' => $note );
		},
	) );
} );

/* ---------- Blocks: searching ---------- */

function harb_select( $name, $label, $options, $value, $attrs = '' ) {
	$html = '<label class="harb-sel"><span>' . esc_html( $label ) . '</span><select name="' . esc_attr( $name ) . '" ' . $attrs . '>';
	foreach ( $options as $v => $l ) {
		$html .= '<option value="' . esc_attr( $v ) . '"' . selected( (string) $value, (string) $v, false ) . '>' . esc_html( $l ) . '</option>';
	}
	return $html . '</select></label>';
}
function harb_term_options( $tax, $any ) {
	$opts  = array( '' => $any );
	$terms = get_terms( array( 'taxonomy' => $tax, 'hide_empty' => false, 'orderby' => 'term_id' ) );
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $t ) {
			$opts[ $t->slug ] = $t->name;
		}
	}
	return $opts;
}
function harb_price_options( $status, $any ) {
	$opts = array( '' => $any );
	foreach ( harb_price_steps()[ $status ? $status : 'sale' ] as $v ) {
		$opts[ $v ] = harb_short_money( $v ) . ( 'rent' === $status ? '/mo' : '' );
	}
	return $opts;
}
function harb_steps_attr() {
	$out = array();
	foreach ( harb_price_steps() as $k => $steps ) {
		foreach ( $steps as $v ) {
			$out[ $k ][] = array( $v, harb_short_money( $v ) . ( 'rent' === $k ? '/mo' : '' ) );
		}
	}
	return esc_attr( wp_json_encode( $out ) );
}

/* The search card on the home page. */
cw_block( 'search', array(
	'title'       => 'Property search',
	'description' => 'Buy or rent, area, type, price and bedrooms. Opens the properties page with those filters.',
	'icon'        => 'search',
	'render'      => function () {
		$html  = '<form class="harb-search" method="get" action="' . esc_url( home_url( '/properties/' ) ) . '" data-harb-search data-steps="' . harb_steps_attr() . '">';
		$html .= '<div class="harb-seg" role="radiogroup" aria-label="Buy or rent"><label><input type="radio" name="status" value="sale" checked><span>Buy</span></label><label><input type="radio" name="status" value="rent"><span>Rent</span></label></div>';
		$html .= '<div class="harb-search__fields">';
		$html .= harb_select( 'area', 'Where', harb_term_options( 'harb_area', 'Anywhere in Jamaica' ), '' );
		$html .= harb_select( 'type', 'Type', harb_term_options( 'harb_type', 'Any type' ), '' );
		$html .= harb_select( 'max', 'Max price', harb_price_options( 'sale', 'No limit' ), '', 'data-harb-price' );
		$html .= harb_select( 'beds', 'Bedrooms', array( '' => 'Any', 1 => '1+', 2 => '2+', 3 => '3+', 4 => '4+' ), '' );
		$html .= '<button class="cw-btn harb-search__go" type="submit">' . cw_icon( 'search', 18 ) . '<span>Search</span></button>';
		return $html . '</div></form>';
	},
) );

/* The full listings page: filters across the top, cards and the island map side by side. */
cw_block( 'listings', array(
	'title'         => 'Property listings with search and map',
	'description'   => 'Every listing with live filters, sorting and a map of Jamaica.',
	'icon'          => 'home',
	'align'         => array( 'wide', 'full' ),
	'default_align' => 'full',
	'render'        => function () {
		$f     = harb_filters_from( $_GET ); // phpcs:ignore WordPress.Security.NonceVerification
		$posts = harb_query( $f );
		$feat  = harb_features();

		$html  = '<div class="harb-listings" data-harb-listings>';
		$html .= '<form class="harb-filters" method="get" action="' . esc_url( get_permalink() ?: home_url( '/properties/' ) ) . '" data-harb-filters data-steps="' . harb_steps_attr() . '" aria-label="Search properties">';
		$html .= '<div class="harb-seg harb-seg--sm" role="radiogroup" aria-label="Buy or rent">';
		foreach ( array( '' => 'All', 'sale' => 'Buy', 'rent' => 'Rent' ) as $v => $l ) {
			$html .= '<label><input type="radio" name="status" value="' . esc_attr( $v ) . '"' . checked( $v, $f['status'], false ) . '><span>' . esc_html( $l ) . '</span></label>';
		}
		$html .= '</div>';
		$html .= harb_select( 'area', 'Area', harb_term_options( 'harb_area', 'All of Jamaica' ), $f['area'] );
		$html .= harb_select( 'type', 'Type', harb_term_options( 'harb_type', 'Any type' ), $f['type'] );
		$disabled = $f['status'] ? '' : ' disabled';
		$html .= '<div class="harb-filters__price" data-harb-price-wrap' . ( $f['status'] ? '' : ' title="Choose Buy or Rent to set a price"' ) . '>';
		$html .= harb_select( 'min', 'Min price', harb_price_options( $f['status'], 'No min' ), $f['min'], 'data-harb-price' . $disabled );
		$html .= harb_select( 'max', 'Max price', harb_price_options( $f['status'], 'No max' ), $f['max'], 'data-harb-price' . $disabled );
		$html .= '</div>';
		$html .= harb_select( 'beds', 'Beds', array( '' => 'Any', 1 => '1+', 2 => '2+', 3 => '3+', 4 => '4+', 5 => '5+' ), $f['beds'] ? $f['beds'] : '' );
		$n_feat = count( $f['features'] );
		$html .= '<details class="harb-more"' . ( $n_feat ? ' open' : '' ) . '><summary>' . cw_icon( 'filter', 17 ) . ' More<span class="harb-more__n" data-harb-feat-count' . ( $n_feat ? '' : ' hidden' ) . '>' . (int) $n_feat . '</span></summary><div class="harb-more__panel"><p class="harb-more__title">Must have</p>';
		foreach ( $feat as $k => $l ) {
			$html .= '<label class="harb-check"><input type="checkbox" name="features[]" value="' . esc_attr( $k ) . '"' . checked( in_array( $k, $f['features'], true ), true, false ) . '> ' . esc_html( $l ) . '</label>';
		}
		$html .= '</div></details>';
		$html .= '<noscript><button class="cw-btn" type="submit">Search</button></noscript>';
		$html .= '<button type="button" class="harb-filters__reset" data-harb-reset>Reset</button>';
		$html .= '</form>';

		$html .= '<div class="harb-listings__bar"><p class="harb-listings__count" data-harb-count aria-live="polite">' . esc_html( harb_count_label( count( $posts ), $f ) ) . '</p>';
		$html .= '<div class="harb-listings__tools"><label class="harb-sort"><span>Sort</span><select data-harb-sort aria-label="Sort listings">';
		foreach ( harb_sorts() as $k => $l ) {
			$html .= '<option value="' . esc_attr( $k ) . '"' . selected( $k, $f['sort'], false ) . '>' . esc_html( $l ) . '</option>';
		}
		$html .= '</select></label><button type="button" class="harb-view-btn" data-harb-view aria-pressed="false">' . cw_icon( 'pin', 17 ) . '<span>Map</span></button></div></div>';

		$html .= '<div class="harb-listings__split"><div class="harb-grid" data-harb-grid>' . harb_grid_html( $posts ) . '</div>';
		$html .= '<aside class="harb-listings__map" aria-label="Map">' . harb_map_html( $posts ) . '</aside></div>';
		return $html . '</div>';
	},
) );

/* A row of listings for the home page and property pages. */
cw_block( 'featured', array(
	'title'         => 'Listing row',
	'icon'          => 'grid',
	'align'         => array( 'wide', 'full' ),
	'default_align' => 'wide',
	'context'       => true,
	'controls'      => array(
		'show'    => array( 'type' => 'select', 'label' => 'Show', 'default' => 'featured', 'options' => array( 'featured' => 'Featured', 'newest' => 'Newest', 'sale' => 'For sale', 'rent' => 'For rent', 'similar' => 'Similar to this property', 'agent' => 'This agent\'s listings' ) ),
		'count'   => array( 'type' => 'range', 'label' => 'How many', 'default' => 3, 'min' => 2, 'max' => 9 ),
		'heading' => array( 'type' => 'text', 'label' => 'Heading (optional)', 'default' => '' ),
	),
	'render'        => function ( $a, $content, $block ) {
		$count = max( 1, (int) $a['count'] );
		$link  = home_url( '/properties/' );
		$id    = cw_block_post_id( $block );
		switch ( $a['show'] ) {
			case 'similar':
				$st    = cw_meta( $id, 'status', 'sale' );
				$area  = cw_term_slugs( $id, 'harb_area' );
				$posts = harb_query( array( 'status' => $st, 'area' => $area ? $area[0] : '' ) );
				$more  = harb_query( array( 'status' => $st ) );
				$posts = array_merge( $posts, $more );
				$seen  = array( $id => true );
				$posts = array_filter( $posts, function ( $p ) use ( &$seen ) {
					if ( isset( $seen[ $p->ID ] ) || harb_is_closed( $p->ID ) ) {
						return false;
					}
					$seen[ $p->ID ] = true;
					return true;
				} );
				$link = add_query_arg( 'status', $st, $link );
				break;
			case 'agent':
				$posts = array_filter( harb_query( array() ), function ( $p ) use ( $id ) {
					return (int) cw_meta( $p->ID, 'agent' ) === (int) $id;
				} );
				break;
			case 'sale':
			case 'rent':
				$posts = harb_query( array( 'status' => $a['show'] ) );
				$link  = add_query_arg( 'status', $a['show'], $link );
				break;
			default:
				$posts = array_filter( harb_query( array( 'sort' => 'newest' === $a['show'] ? 'newest' : 'featured' ) ), function ( $p ) {
					return ! harb_is_closed( $p->ID );
				} );
		}
		$posts = array_slice( array_values( $posts ), 0, $count );
		if ( ! $posts ) {
			return 'agent' === $a['show'] ? '<p class="cw-empty">No listings right now.</p>' : '<div class="cw-empty">Add properties in the dashboard and they will appear here.</div>';
		}
		$html = '<div class="harb-row">';
		if ( ! empty( $a['heading'] ) ) {
			$html .= '<div class="harb-row__head"><h2 class="harb-row__title">' . esc_html( $a['heading'] ) . '</h2><a class="link-arrow" href="' . esc_url( $link ) . '">View all</a></div>';
		}
		$html .= '<div class="harb-grid harb-grid--row">';
		foreach ( $posts as $i => $p ) {
			$html .= harb_card( $p, $i );
		}
		return $html . '</div></div>';
	},
) );

/* Area tiles with how many homes each has. */
add_action( 'harb_area_edit_form_fields', function ( $term ) {
	echo '<tr class="form-field"><th>Tile image ID</th><td><input name="harb_image" value="' . esc_attr( get_term_meta( $term->term_id, 'harb_image', true ) ) . '"><p class="description">Media Library ID of the picture used on the home page tile.</p></td></tr>';
} );
add_action( 'edited_harb_area', function ( $term_id ) {
	if ( isset( $_POST['harb_image'] ) && current_user_can( 'manage_categories' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
		update_term_meta( $term_id, 'harb_image', absint( $_POST['harb_image'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
	}
} );
cw_block( 'areas', array(
	'title'         => 'Area tiles',
	'icon'          => 'pin',
	'align'         => array( 'wide', 'full' ),
	'default_align' => 'wide',
	'render'        => function () {
		$terms = get_terms( array( 'taxonomy' => 'harb_area', 'hide_empty' => true, 'orderby' => 'term_id' ) );
		if ( ! $terms || is_wp_error( $terms ) ) {
			return '<div class="cw-empty">Add areas to your listings to show them here.</div>';
		}
		$html = '<div class="harb-areas">';
		foreach ( $terms as $i => $t ) {
			$img   = (int) get_term_meta( $t->term_id, 'harb_image', true );
			$html .= '<a class="harb-area reveal reveal-d' . ( $i % 4 ) . '" href="' . esc_url( get_term_link( $t ) ) . '">' . ( $img ? wp_get_attachment_image( $img, 'medium_large', false, array( 'loading' => 'lazy', 'alt' => '' ) ) : '' ) . '<span class="harb-area__text"><strong>' . esc_html( $t->name ) . '</strong><em>' . esc_html( sprintf( _n( '%d home', '%d homes', $t->count, 'default' ), $t->count ) ) . '</em></span>' . cw_icon( 'arrow', 20 ) . '</a>';
		}
		return $html . '</div>';
	},
) );

/* ---------- One property ---------- */

cw_block( 'property', array(
	'title'         => 'Property details',
	'description'   => 'Gallery, price, facts, features, map, mortgage calculator and the viewing form for the property on screen.',
	'icon'          => 'home',
	'context'       => true,
	'align'         => array( 'wide' ),
	'default_align' => 'wide',
	'render'        => function ( $a, $content, $block ) {
		$id = cw_block_post_id( $block );
		$p  = get_post( $id );
		if ( ! $p || 'harb_property' !== $p->post_type ) {
			return '<div class="cw-empty">This block shows the property on a property page.</div>';
		}
		$imgs   = cw_gallery_ids( $id );
		$labels = harb_labels();
		$label  = cw_meta( $id, 'label' );
		$rent   = harb_is_rent( $id );
		$agent  = (int) cw_meta( $id, 'agent' );
		$types  = cw_term_names( $id, 'harb_type' );

		// Gallery: a large photo with arrows, and the rest as a strip. Click any photo to view it full screen.
		$html  = '<div class="harb-prop" data-harb-prop="' . (int) $id . '">';
		$html .= '<div class="harb-gallery" data-harb-gallery>';
		$html .= '<div class="harb-gallery__main" data-cw-lightbox>';
		foreach ( $imgs as $n => $img ) {
			$html .= '<figure class="harb-gallery__slide' . ( 0 === $n ? ' is-on' : '' ) . '">' . wp_get_attachment_image( $img, 'large', false, array( 'data-full' => wp_get_attachment_image_url( $img, 'full' ), 'loading' => $n ? 'lazy' : 'eager', 'sizes' => '(max-width: 900px) 100vw, 66vw' ) ) . '</figure>';
		}
		if ( count( $imgs ) > 1 ) {
			$html .= '<button type="button" class="harb-gallery__nav harb-gallery__nav--prev" data-harb-step="-1" aria-label="Previous photo">' . cw_icon( 'arrow', 20 ) . '</button><button type="button" class="harb-gallery__nav" data-harb-step="1" aria-label="Next photo">' . cw_icon( 'arrow', 20 ) . '</button>';
			$html .= '<span class="harb-gallery__count" aria-live="polite"><span data-harb-n>1</span> / ' . count( $imgs ) . '</span>';
		}
		$html .= '</div>';
		if ( count( $imgs ) > 1 ) {
			$html .= '<div class="harb-gallery__thumbs">';
			foreach ( $imgs as $n => $img ) {
				$html .= '<button type="button" class="harb-thumb' . ( 0 === $n ? ' is-on' : '' ) . '" data-harb-thumb="' . (int) $n . '" aria-label="Photo ' . ( $n + 1 ) . '">' . wp_get_attachment_image( $img, 'thumbnail', false, array( 'alt' => '', 'loading' => 'lazy' ) ) . '</button>';
			}
			$html .= '</div>';
		}
		$html .= '</div>';

		// Headline.
		$html .= '<div class="harb-prop__head">';
		$html .= '<div class="harb-prop__tags"><span class="harb-tag harb-tag--' . esc_attr( cw_meta( $id, 'status', 'sale' ) ) . '">' . esc_html( harb_statuses()[ cw_meta( $id, 'status', 'sale' ) ] ) . '</span>' . ( $label ? '<span class="harb-tag harb-tag--' . esc_attr( $label ) . '">' . esc_html( $labels[ $label ] ) . '</span>' : '' ) . ( $types ? '<span class="harb-tag harb-tag--plain">' . esc_html( $types[0] ) . '</span>' : '' ) . '</div>';
		$html .= '<h1 class="harb-prop__title">' . esc_html( $p->post_title ) . '</h1>';
		$html .= '<p class="harb-prop__where">' . cw_icon( 'pin', 18 ) . esc_html( cw_meta( $id, 'address' ) ) . '</p>';
		$html .= '<div class="harb-prop__price">' . harb_price_html( $id ) . '<span class="harb-prop__ref">Ref. ' . esc_html( harb_ref( $id ) ) . '</span></div>';
		$html .= '<div class="harb-prop__actions"><button type="button" class="harb-save harb-save--text" data-harb-save="' . (int) $id . '" aria-pressed="false">' . cw_icon( 'heart', 18 ) . '<span data-harb-save-label>Save</span></button><button type="button" class="harb-share" data-harb-share>' . cw_icon( 'arrow', 18 ) . '<span>Share</span></button></div>';
		$html .= '</div>';

		// Key facts.
		$facts = array(
			array( 'bed', 'Bedrooms', cw_meta( $id, 'beds' ) ),
			array( 'bath', 'Bathrooms', cw_meta( $id, 'baths' ) ),
			array( 'area', 'Floor area', cw_meta( $id, 'size' ) ? number_format_i18n( (int) cw_meta( $id, 'size' ) ) . ' sq ft' : '' ),
			array( 'leaf', 'Lot', cw_meta( $id, 'lot' ) ),
			array( 'car', 'Parking', cw_meta( $id, 'parking' ) ),
			array( 'calendar', 'Built', cw_meta( $id, 'year' ) ),
		);
		$html .= '<dl class="harb-keyfacts">';
		foreach ( $facts as $fct ) {
			if ( '' !== (string) $fct[2] && '0' !== (string) $fct[2] ) {
				$html .= '<div>' . cw_icon( $fct[0], 22 ) . '<dt>' . esc_html( $fct[1] ) . '</dt><dd>' . esc_html( $fct[2] ) . '</dd></div>';
			}
		}
		$html .= '</dl>';

		$html .= '<div class="harb-prop__cols"><div class="harb-prop__main">';
		$html .= '<section class="harb-prop__sec"><h2>About this home</h2>' . apply_filters( 'the_content', $p->post_content ) . '</section>';
		$feats = harb_feature_keys( $id );
		if ( $feats ) {
			$all   = harb_features();
			$html .= '<section class="harb-prop__sec"><h2>Features</h2><ul class="harb-feats">';
			foreach ( $feats as $k ) {
				$html .= isset( $all[ $k ] ) ? '<li>' . cw_icon( 'check', 18 ) . esc_html( $all[ $k ] ) . '</li>' : '';
			}
			$html .= '</ul></section>';
		}
		$html .= '<section class="harb-prop__sec"><h2>Location</h2><p class="harb-prop__loc">' . esc_html( cw_meta( $id, 'address' ) ) . '. The exact address is shared when you book a viewing.</p>' . harb_map_html( array( $p ), 'harb-map--single' ) . '</section>';
		if ( $rent ) {
			$price = harb_price( $id );
			$html .= '<section class="harb-prop__sec"><h2>Moving-in costs</h2><dl class="harb-movein"><div><dt>First month\'s rent</dt><dd>' . esc_html( cw_money( $price ) ) . '</dd></div><div><dt>Security deposit (one month)</dt><dd>' . esc_html( cw_money( $price ) ) . '</dd></div><div class="is-total"><dt>Due before you move in</dt><dd>' . esc_html( cw_money( $price * 2 ) ) . '</dd></div></dl><p class="harb-note">The deposit is returned at the end of the lease, less any agreed repairs. Leases are usually for twelve months.</p></section>';
		} elseif ( ! harb_is_closed( $id ) ) {
			$html .= '<section class="harb-prop__sec" id="calculator"><h2>What it could cost each month</h2>' . harb_calculator_html( harb_price( $id ) ) . '</section>';
		}
		$html .= '</div>';

		// Side: agent and viewing request.
		$html .= '<aside class="harb-prop__side"><div class="harb-contact">';
		if ( $agent && get_post( $agent ) ) {
			$html .= '<div class="harb-contact__agent">' . cw_post_image( $agent, 'thumbnail', array( 'class' => 'harb-avatar' ) ) . '<div><p class="harb-contact__name"><a href="' . esc_url( get_permalink( $agent ) ) . '">' . esc_html( get_the_title( $agent ) ) . '</a></p><p class="harb-contact__role">' . esc_html( cw_meta( $agent, 'role' ) ) . '</p></div></div>';
			$html .= '<div class="harb-contact__links"><a class="cw-btn cw-btn--ghost" href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', cw_meta( $agent, 'phone' ) ) ) . '">' . cw_icon( 'phone', 17 ) . ' Call</a>' . ( cw_biz( 'whatsapp' ) ? '<a class="cw-btn cw-btn--ghost" href="' . esc_url( 'https://wa.me/' . cw_biz( 'whatsapp' ) . '?text=' . rawurlencode( 'Hi, I\'m asking about ' . $p->post_title . ' (' . harb_ref( $id ) . ')' ) ) . '">' . cw_icon( 'whatsapp', 17 ) . ' WhatsApp</a>' : '' ) . '</div>';
		}
		if ( harb_is_closed( $id ) ) {
			$html .= '<p class="harb-contact__closed">This home is ' . esc_html( strtolower( $labels[ $label ] ) ) . '. Tell us what you\'re looking for and we\'ll let you know when something similar comes up.</p><a class="cw-btn" href="' . esc_url( home_url( '/properties/' ) ) . '">See similar homes</a>';
		} else {
			$html .= harb_viewing_form( $id );
		}
		$html .= '</div></aside></div></div>';
		return $html;
	},
) );

/* ---------- Mortgage calculator ---------- */

function harb_calculator_html( $price = 450000 ) {
	$price = max( 10000, (float) $price );
	$html  = '<div class="harb-calc" data-harb-calc data-currency="' . esc_attr( cw_biz( 'currency_symbol' ) ) . '">';
	$html .= '<div class="harb-calc__inputs">';
	$html .= '<label class="harb-calc__f"><span>Home price</span><input type="number" min="10000" step="5000" value="' . esc_attr( $price ) . '" name="price" inputmode="numeric"></label>';
	$html .= '<label class="harb-calc__f harb-calc__f--range"><span>Deposit <output data-out="deposit">15%</output></span><input type="range" min="5" max="50" step="1" value="15" name="deposit"></label>';
	$html .= '<label class="harb-calc__f harb-calc__f--range"><span>Interest rate <output data-out="rate">7.5%</output></span><input type="range" min="4" max="14" step="0.25" value="7.5" name="rate"></label>';
	$html .= '<label class="harb-calc__f"><span>Repay over</span><select name="years">';
	foreach ( array( 10, 15, 20, 25, 30 ) as $y ) {
		$html .= '<option value="' . $y . '"' . selected( 25, $y, false ) . '>' . $y . ' years</option>';
	}
	$html .= '</select></label></div>';
	$html .= '<div class="harb-calc__out"><svg class="harb-calc__ring" viewBox="0 0 120 120" aria-hidden="true"><circle cx="60" cy="60" r="50" class="harb-calc__track"/><circle cx="60" cy="60" r="50" class="harb-calc__loan" data-ring="loan"/></svg>';
	$html .= '<div class="harb-calc__big"><span>Monthly payment</span><strong data-out="monthly">–</strong></div>';
	$html .= '<dl class="harb-calc__list"><div><dt><i class="dot dot--loan"></i>Borrowing</dt><dd data-out="loan">–</dd></div><div><dt><i class="dot dot--int"></i>Total interest</dt><dd data-out="interest">–</dd></div><div><dt>Deposit to save</dt><dd data-out="depamt">–</dd></div></dl></div>';
	$html .= '<p class="harb-note">An estimate for planning only, not a mortgage offer. Lenders set the rate and deposit; we can introduce you to one.</p>';
	return $html . '</div>';
}
cw_block( 'calculator', array(
	'title'    => 'Mortgage calculator',
	'icon'     => 'chart',
	'controls' => array( 'price' => array( 'type' => 'number', 'label' => 'Starting price', 'default' => 450000 ) ),
	'render'   => function ( $a ) {
		return harb_calculator_html( $a['price'] );
	},
) );

/* ---------- Viewings ---------- */

/** Viewing times for a date: weekdays 9 to 4:30, Saturday mornings, no Sundays. */
function harb_slots_for( $date ) {
	$dow  = (int) gmdate( 'w', strtotime( $date . ' 12:00:00' ) );
	$all  = array( '09:00' => '9:00 AM', '10:30' => '10:30 AM', '12:00' => '12:00 PM', '13:30' => '1:30 PM', '15:00' => '3:00 PM', '16:30' => '4:30 PM' );
	if ( 0 === $dow ) {
		return array();
	}
	if ( 6 === $dow ) {
		return array_slice( $all, 0, 3, true );
	}
	return $all;
}
function harb_date_problem( $date ) {
	$today = cw_today();
	$t     = strtotime( $date . ' 12:00:00' );
	if ( $date <= $today ) {
		return 'Please choose a day from tomorrow onwards.';
	}
	if ( $t > strtotime( $today . ' 12:00:00' ) + 60 * DAY_IN_SECONDS ) {
		return 'We book viewings up to 60 days ahead.';
	}
	if ( ! harb_slots_for( $date ) ) {
		return 'We don\'t hold viewings on Sundays. Please choose another day.';
	}
	return '';
}
/** Times already booked for one property on one day. */
function harb_taken_slots( $property, $date ) {
	$ids = get_posts( array(
		'post_type'   => 'harb_view',
		'numberposts' => -1,
		'fields'      => 'ids',
		'meta_query'  => array(
			array( 'key' => '_cw_property', 'value' => (int) $property ),
			array( 'key' => '_cw_date', 'value' => $date ),
		),
	) );
	$taken = array();
	foreach ( $ids as $vid ) {
		if ( 'cancelled' !== cw_entry( $vid, 'status' ) ) {
			$taken[] = cw_entry( $vid, 'time' );
		}
	}
	return $taken;
}

function harb_viewing_form( $id ) {
	$tomorrow = gmdate( 'Y-m-d', strtotime( cw_today() . ' +1 day' ) );
	$last     = gmdate( 'Y-m-d', strtotime( cw_today() . ' +60 days' ) );
	$html     = '<form class="cw-form harb-view-form" data-cw-form="viewing" data-harb-viewing novalidate>';
	$html    .= '<h2 class="harb-contact__title">Book a viewing</h2><p class="harb-contact__sub">Pick a time and we\'ll confirm by email within a working day.</p>';
	$html    .= '<input type="hidden" name="property" value="' . (int) $id . '">';
	$html    .= cw_input( 'date', 'Day', array( 'type' => 'date', 'required' => true, 'attrs' => 'min="' . esc_attr( $tomorrow ) . '" max="' . esc_attr( $last ) . '" data-harb-date' ) );
	$html    .= cw_input( 'time', 'Time', array( 'type' => 'select', 'required' => true, 'options' => array( '' => 'Choose a day first' ), 'attrs' => 'data-harb-time' ) );
	$html    .= cw_input( 'name', 'Your name', array( 'required' => true, 'autocomplete' => 'name', 'width' => 'full' ) );
	$html    .= cw_input( 'email', 'Email', array( 'type' => 'email', 'required' => true, 'autocomplete' => 'email' ) );
	$html    .= cw_input( 'phone', 'Phone', array( 'type' => 'tel', 'required' => true, 'autocomplete' => 'tel' ) );
	if ( ! harb_is_rent( $id ) ) {
		$html .= cw_input( 'finance', 'How will you buy?', array( 'type' => 'select', 'width' => 'full', 'options' => array( '' => 'Choose one', 'cash' => 'Cash', 'approved' => 'Mortgage, already approved', 'exploring' => 'Mortgage, still looking into it', 'overseas' => 'Buying from overseas' ) ) );
	}
	$html .= cw_input( 'message', 'Anything we should know?', array( 'type' => 'textarea', 'width' => 'full', 'placeholder' => 'Questions about the home, or a better time to call' ) );
	$html .= cw_form_traps();
	$html .= '<div class="cw-form__foot"><button class="cw-btn" type="submit">Request viewing</button></div>';
	$html .= '<p class="cw-form__status" aria-live="polite"></p></form>';
	return $html;
}

cw_register_form( 'viewing', array(
	'post_type' => 'harb_view',
	'label'     => 'Viewings',
	'singular'  => 'Viewing',
	'icon'      => 'dashicons-calendar-alt',
	'statuses'  => array( 'new' => 'Requested', 'confirmed' => 'Confirmed', 'done' => 'Viewed', 'cancelled' => 'Cancelled' ),
	'columns'   => array( 'listing', 'date', 'time', 'phone' ),
	'fields'    => array(
		'property' => array( 'label' => 'Property ID', 'type' => 'number', 'required' => true, 'error' => 'Please choose a property.' ),
		'listing'  => array( 'label' => 'Property', 'type' => 'computed' ),
		'date'     => array( 'label' => 'Date', 'type' => 'date', 'required' => true, 'error' => 'Please choose a day.' ),
		'time'     => array( 'label' => 'Time', 'type' => 'select', 'required' => true, 'error' => 'Please choose a time.' ),
		'name'     => array( 'label' => 'Name', 'required' => true, 'error' => 'Please tell us your name.' ),
		'email'    => array( 'label' => 'Email', 'type' => 'email', 'required' => true, 'error' => 'We need an email to confirm the viewing.' ),
		'phone'    => array( 'label' => 'Phone', 'required' => true, 'error' => 'Please add a phone number.' ),
		'finance'  => array( 'label' => 'Buying with', 'type' => 'select', 'options' => array( '' => '', 'cash' => 'Cash', 'approved' => 'Mortgage, approved', 'exploring' => 'Mortgage, exploring', 'overseas' => 'From overseas' ) ),
		'message'  => array( 'label' => 'Message', 'type' => 'textarea' ),
		'agent'    => array( 'label' => 'Agent', 'type' => 'computed' ),
	),
	'validate'  => function ( $d ) {
		$p = get_post( (int) $d['property'] );
		if ( ! $p || 'harb_property' !== $p->post_type || 'publish' !== $p->post_status ) {
			return new WP_Error( 'harb_prop', 'That property is no longer listed.', array( 'fields' => array() ) );
		}
		if ( harb_is_closed( $p->ID ) ) {
			return new WP_Error( 'harb_closed', 'This home is no longer available to view.', array( 'fields' => array() ) );
		}
		$problem = harb_date_problem( $d['date'] );
		if ( $problem ) {
			return new WP_Error( 'harb_date', $problem, array( 'fields' => array( 'date' => $problem ) ) );
		}
		$slots = harb_slots_for( $d['date'] );
		if ( ! isset( $slots[ $d['time'] ] ) ) {
			return new WP_Error( 'harb_time', 'Please choose one of the times shown.', array( 'fields' => array( 'time' => 'Please choose one of the times shown.' ) ) );
		}
		if ( in_array( $d['time'], harb_taken_slots( $p->ID, $d['date'] ), true ) ) {
			return new WP_Error( 'harb_taken', 'Someone has just booked that time. Please choose another.', array( 'fields' => array( 'time' => 'Just booked by someone else.' ) ) );
		}
		$d['property'] = $p->ID;
		$d['listing']  = $p->post_title . ' (' . harb_ref( $p->ID ) . ')';
		$agent         = (int) cw_meta( $p->ID, 'agent' );
		$d['agent']    = $agent ? get_the_title( $agent ) : '';
		$d['_when']    = wp_date( 'l j F', strtotime( $d['date'] . ' 12:00:00' ) ) . ' at ' . $slots[ $d['time'] ];
		$d['_summary'] = 'Viewing: ' . $d['listing'] . "\nWhen: " . $d['_when'] . ( $d['agent'] ? "\nAgent: " . $d['agent'] : '' );
		return $d;
	},
	'title'     => function ( $d ) {
		return $d['date'] . ' ' . $d['time'] . ' · ' . $d['listing'] . ' · ' . $d['name'];
	},
	'confirm'   => function ( $d ) {
		return "Hi {$d['name']},\n\nThanks for asking to view {$d['listing']} on {$d['_when']}. " . ( $d['agent'] ? $d['agent'] . ' will' : 'We will' ) . " confirm the time with you within one working day and send the exact address.\n\nNeed to change it? Just reply to this email.\n\n" . cw_biz( 'name' ) . "\n" . cw_biz( 'phone' );
	},
	'success'   => function ( $d ) {
		return 'Thanks, ' . $d['name'] . '! We\'ve pencilled in ' . $d['_when'] . ' for ' . $d['listing'] . '. ' . ( $d['agent'] ? $d['agent'] . ' will' : 'We\'ll' ) . ' confirm by email within one working day.';
	},
) );

/* ---------- Home valuations (for sellers and landlords) ---------- */

/** The agent who covers an area, for valuation requests. */
function harb_agent_for_area( $area ) {
	foreach ( get_posts( array( 'post_type' => 'harb_agent', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) ) as $a ) {
		$areas = array_map( 'trim', explode( ',', (string) cw_meta( $a->ID, 'areas' ) ) );
		if ( in_array( $area, $areas, true ) ) {
			return $a;
		}
	}
	return null;
}

cw_register_form( 'valuation', array(
	'post_type' => 'harb_lead',
	'label'     => 'Valuations',
	'singular'  => 'Valuation request',
	'icon'      => 'dashicons-chart-line',
	'statuses'  => array( 'new' => 'New', 'booked' => 'Visit booked', 'valued' => 'Valued', 'listed' => 'Listed with us', 'closed' => 'Closed' ),
	'columns'   => array( 'area', 'purpose', 'timeframe', 'phone' ),
	'fields'    => array(
		'purpose'   => array( 'label' => 'Purpose', 'type' => 'select', 'required' => true, 'options' => array( 'sell' => 'Sell', 'let' => 'Rent out' ), 'error' => 'Are you selling or renting out?' ),
		'address'   => array( 'label' => 'Street and neighbourhood', 'required' => true, 'error' => 'Which property should we value?' ),
		'area'      => array( 'label' => 'Area', 'type' => 'select', 'required' => true, 'error' => 'Please choose the area.' ),
		'ptype'     => array( 'label' => 'Type', 'type' => 'select' ),
		'beds'      => array( 'label' => 'Bedrooms', 'type' => 'number' ),
		'timeframe' => array( 'label' => 'When', 'type' => 'select', 'options' => array( 'now' => 'As soon as possible', '3m' => 'In the next 3 months', '6m' => 'In 3 to 6 months', 'curious' => 'Just curious for now' ) ),
		'name'      => array( 'label' => 'Name', 'required' => true, 'error' => 'Please tell us your name.' ),
		'email'     => array( 'label' => 'Email', 'type' => 'email', 'required' => true, 'error' => 'We need an email to send the valuation.' ),
		'phone'     => array( 'label' => 'Phone', 'required' => true, 'error' => 'Please add a phone number.' ),
		'notes'     => array( 'label' => 'Notes', 'type' => 'textarea' ),
		'agent'     => array( 'label' => 'Agent', 'type' => 'computed' ),
	),
	'validate'  => function ( $d ) {
		$area = get_term_by( 'slug', $d['area'], 'harb_area' );
		if ( ! $area ) {
			return new WP_Error( 'harb_area', 'Please choose the area.', array( 'fields' => array( 'area' => 'Please choose the area.' ) ) );
		}
		$d['area']  = $area->name;
		$agent      = harb_agent_for_area( $area->slug );
		$d['agent'] = $agent ? $agent->post_title : '';
		$d['_first'] = $agent ? strtok( $agent->post_title, ' ' ) : '';
		return $d;
	},
	'title'     => function ( $d ) {
		return ( 'let' === $d['purpose'] ? 'Rent out' : 'Sell' ) . ' · ' . $d['address'] . ', ' . $d['area'] . ' · ' . $d['name'];
	},
	'confirm'   => function ( $d ) {
		return "Hi {$d['name']},\n\nThank you for asking us to value {$d['address']}. " . ( $d['agent'] ? $d['agent'] . ', who looks after ' . $d['area'] . ' for us,' : 'One of our agents' ) . " will call you within one working day to arrange a visit. The valuation is free and there's no obligation to list with us.\n\n" . cw_biz( 'name' ) . "\n" . cw_biz( 'phone' );
	},
	'success'   => function ( $d ) {
		return $d['_first'] ? 'Thank you, ' . $d['name'] . '. ' . $d['_first'] . ', our ' . $d['area'] . ' specialist, will call you within one working day to arrange a free visit.' : 'Thank you, ' . $d['name'] . '. One of our agents will call you within one working day.';
	},
) );

cw_block( 'valuation', array(
	'title'  => 'Valuation request form',
	'icon'   => 'chart',
	'render' => function () {
		$areas = harb_term_options( 'harb_area', 'Choose an area' );
		$types = harb_term_options( 'harb_type', 'Choose a type' );
		unset( $types['land'] );
		$html  = '<form class="cw-form harb-val" data-cw-form="valuation" novalidate>';
		$html .= '<fieldset class="cw-f cw-f--full harb-seg harb-seg--wide" data-field="purpose"><legend class="screen-reader-text">Selling or renting out?</legend><label><input type="radio" name="purpose" value="sell" checked><span>I want to sell</span></label><label><input type="radio" name="purpose" value="let"><span>I want to rent it out</span></label><span class="cw-f__error" role="alert"></span></fieldset>';
		$html .= cw_input( 'address', 'Street and neighbourhood', array( 'required' => true, 'width' => 'full', 'placeholder' => 'For example, 12 Paddington Terrace, Kingston 6', 'autocomplete' => 'street-address' ) );
		$html .= cw_input( 'area', 'Area', array( 'type' => 'select', 'required' => true, 'options' => $areas ) );
		$html .= cw_input( 'ptype', 'Type of home', array( 'type' => 'select', 'options' => $types ) );
		$html .= cw_input( 'beds', 'Bedrooms', array( 'type' => 'number', 'attrs' => 'min="0" max="12"' ) );
		$html .= cw_input( 'timeframe', 'When are you thinking?', array( 'type' => 'select', 'options' => array( 'now' => 'As soon as possible', '3m' => 'In the next 3 months', '6m' => 'In 3 to 6 months', 'curious' => 'Just curious for now' ) ) );
		$html .= cw_input( 'name', 'Your name', array( 'required' => true, 'autocomplete' => 'name', 'width' => 'full' ) );
		$html .= cw_input( 'email', 'Email', array( 'type' => 'email', 'required' => true, 'autocomplete' => 'email' ) );
		$html .= cw_input( 'phone', 'Phone', array( 'type' => 'tel', 'required' => true, 'autocomplete' => 'tel' ) );
		$html .= cw_input( 'notes', 'Anything else?', array( 'type' => 'textarea', 'width' => 'full', 'placeholder' => 'Recent upgrades, tenants in place, best time to call' ) );
		$html .= cw_form_traps();
		$html .= '<div class="cw-form__foot"><button class="cw-btn" type="submit">Request my free valuation</button><p class="cw-form__fine">No obligation. We\'ll only use your details to arrange the valuation.</p></div>';
		$html .= '<p class="cw-form__status" aria-live="polite"></p></form>';
		return '<div class="cw-form-wrap">' . $html . '</div>';
	},
) );

/* ---------- Agents ---------- */

function harb_agent_listing_count( $agent_id ) {
	return count( array_filter( get_posts( array( 'post_type' => 'harb_property', 'numberposts' => -1, 'fields' => 'ids' ) ), function ( $id ) use ( $agent_id ) {
		return (int) cw_meta( $id, 'agent' ) === (int) $agent_id && ! harb_is_closed( $id );
	} ) );
}

cw_block( 'agents', array(
	'title'         => 'Agent cards',
	'icon'          => 'users',
	'align'         => array( 'wide', 'full' ),
	'default_align' => 'wide',
	'render'        => function () {
		$agents = get_posts( array( 'post_type' => 'harb_agent', 'numberposts' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
		if ( ! $agents ) {
			return '<div class="cw-empty">Add agents in the dashboard to show them here.</div>';
		}
		$html = '<div class="harb-agents">';
		foreach ( $agents as $i => $a ) {
			$n     = harb_agent_listing_count( $a->ID );
			$html .= '<article class="harb-agent reveal reveal-d' . ( $i % 4 ) . '"><a class="harb-agent__photo" href="' . esc_url( get_permalink( $a->ID ) ) . '" tabindex="-1" aria-hidden="true">' . cw_post_image( $a->ID, 'medium_large' ) . '</a>';
			$html .= '<div class="harb-agent__body"><h3><a href="' . esc_url( get_permalink( $a->ID ) ) . '">' . esc_html( $a->post_title ) . '</a></h3><p class="harb-agent__role">' . esc_html( cw_meta( $a->ID, 'role' ) ) . '</p>';
			$html .= '<p class="harb-agent__meta">' . esc_html( sprintf( _n( '%d active listing', '%d active listings', $n, 'default' ), $n ) ) . '</p>';
			$html .= '<p class="harb-agent__links"><a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', cw_meta( $a->ID, 'phone' ) ) ) . '" aria-label="' . esc_attr( 'Call ' . $a->post_title ) . '">' . cw_icon( 'phone', 17 ) . '</a><a href="mailto:' . esc_attr( cw_meta( $a->ID, 'email' ) ) . '" aria-label="' . esc_attr( 'Email ' . $a->post_title ) . '">' . cw_icon( 'mail', 17 ) . '</a><a class="link-arrow" href="' . esc_url( get_permalink( $a->ID ) ) . '">Profile</a></p></div></article>';
		}
		return $html . '</div>';
	},
) );

cw_block( 'agent', array(
	'title'   => 'Agent profile',
	'icon'    => 'users',
	'context' => true,
	'align'   => array( 'wide' ),
	'default_align' => 'wide',
	'render'  => function ( $a, $content, $block ) {
		$id = cw_block_post_id( $block );
		$p  = get_post( $id );
		if ( ! $p || 'harb_agent' !== $p->post_type ) {
			return '<div class="cw-empty">This block shows the agent on an agent page.</div>';
		}
		$n    = harb_agent_listing_count( $id );
		$html = '<div class="harb-profile"><div class="harb-profile__photo">' . cw_post_image( $id, 'large' ) . '</div><div class="harb-profile__body">';
		$html .= '<p class="eyebrow">' . esc_html( cw_meta( $id, 'role' ) ) . '</p><h1 class="harb-profile__name">' . esc_html( $p->post_title ) . '</h1>';
		$html .= $p->post_excerpt ? '<p class="harb-profile__lede">' . esc_html( $p->post_excerpt ) . '</p>' : '';
		$html .= '<dl class="harb-profile__facts"><div><dt>Active listings</dt><dd>' . (int) $n . '</dd></div>' . ( cw_meta( $id, 'since' ) ? '<div><dt>With us since</dt><dd>' . esc_html( cw_meta( $id, 'since' ) ) . '</dd></div>' : '' ) . ( cw_meta( $id, 'languages' ) ? '<div><dt>Speaks</dt><dd>' . esc_html( cw_meta( $id, 'languages' ) ) . '</dd></div>' : '' ) . '</dl>';
		$html .= apply_filters( 'the_content', $p->post_content );
		$html .= '<p class="harb-profile__links"><a class="cw-btn" href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', cw_meta( $id, 'phone' ) ) ) . '">' . cw_icon( 'phone', 17 ) . ' ' . esc_html( cw_meta( $id, 'phone' ) ) . '</a><a class="cw-btn cw-btn--ghost" href="mailto:' . esc_attr( cw_meta( $id, 'email' ) ) . '">' . cw_icon( 'mail', 17 ) . ' Email ' . esc_html( strtok( $p->post_title, ' ' ) ) . '</a></p>';
		return $html . '</div></div>';
	},
) );

/* ---------- Saved homes ---------- */

cw_block( 'saved-link', array(
	'title'  => 'Saved homes link',
	'icon'   => 'heart',
	'render' => function () {
		return '<a class="harb-saved-link" href="' . esc_url( home_url( '/saved/' ) ) . '" aria-label="Saved homes">' . cw_icon( 'heart', 20 ) . '<span class="harb-saved-link__n" data-harb-saved-count hidden>0</span></a>';
	},
) );
cw_block( 'saved', array(
	'title'         => 'Saved homes',
	'icon'          => 'heart',
	'align'         => array( 'wide' ),
	'default_align' => 'wide',
	'render'        => function () {
		return '<div class="harb-saved" data-harb-saved><div class="harb-grid" data-harb-saved-grid></div><div class="harb-none" data-harb-saved-empty hidden>' . cw_icon( 'heart', 28 ) . '<p><strong>No saved homes yet.</strong></p><p>Tap the heart on any listing to keep it here. Your list stays on this device.</p><a class="cw-btn" href="' . esc_url( home_url( '/properties/' ) ) . '">Browse properties</a></div></div>';
	},
) );

/* ---------- Market insights (the blog) ---------- */

cw_block( 'insights', array(
	'title'         => 'Latest insights',
	'icon'          => 'chart',
	'align'         => array( 'wide', 'full' ),
	'default_align' => 'wide',
	'controls'      => array( 'count' => array( 'type' => 'range', 'label' => 'How many', 'default' => 3, 'min' => 1, 'max' => 12 ) ),
	'render'        => function ( $a ) {
		$posts = get_posts( array( 'numberposts' => max( 1, (int) $a['count'] ) ) );
		if ( ! $posts ) {
			return '<div class="cw-empty">Write a post and it will appear here.</div>';
		}
		$html = '<div class="harb-posts">';
		foreach ( $posts as $i => $p ) {
			$cats  = get_the_category( $p->ID );
			$mins  = max( 2, (int) round( str_word_count( wp_strip_all_tags( $p->post_content ) ) / 220 ) );
			$html .= '<article class="harb-post reveal reveal-d' . ( $i % 3 ) . '"><a class="harb-post__img" href="' . esc_url( get_permalink( $p->ID ) ) . '" tabindex="-1" aria-hidden="true">' . cw_post_image( $p->ID, 'medium_large' ) . '</a>';
			$html .= '<p class="harb-post__meta">' . ( $cats ? esc_html( $cats[0]->name ) . ' · ' : '' ) . esc_html( $mins . ' min read' ) . '</p><h3 class="harb-post__title"><a href="' . esc_url( get_permalink( $p->ID ) ) . '">' . esc_html( $p->post_title ) . '</a></h3><p class="harb-post__ex">' . esc_html( get_the_excerpt( $p ) ) . '</p></article>';
		}
		return $html . '</div>';
	},
) );

/* ---------- Search engines ---------- */

add_filter( 'cw_og_image', function () {
	return cw_img( 'hero', 'large' );
} );

add_filter( 'cw_schema', function ( $graph ) {
	$graph[] = cw_schema_business( 'RealEstateAgent' );
	if ( is_singular( 'harb_property' ) ) {
		$id    = get_the_ID();
		$types = cw_term_slugs( $id, 'harb_type' );
		$kind  = array( 'apartment' => 'Apartment', 'townhouse' => 'House', 'house' => 'SingleFamilyResidence', 'villa' => 'SingleFamilyResidence', 'land' => 'Place' );
		$about = array(
			'@type'   => $types && isset( $kind[ $types[0] ] ) ? $kind[ $types[0] ] : 'Accommodation',
			'name'    => get_the_title( $id ),
			'address' => array( '@type' => 'PostalAddress', 'addressLocality' => cw_meta( $id, 'address' ), 'addressCountry' => 'JM' ),
		);
		if ( cw_meta( $id, 'beds' ) ) {
			$about['numberOfRooms']          = (int) cw_meta( $id, 'beds' );
			$about['numberOfBedrooms']       = (int) cw_meta( $id, 'beds' );
			$about['numberOfBathroomsTotal'] = (float) cw_meta( $id, 'baths' );
		}
		if ( cw_meta( $id, 'size' ) ) {
			$about['floorSize'] = array( '@type' => 'QuantitativeValue', 'value' => (int) cw_meta( $id, 'size' ), 'unitCode' => 'FTK' );
		}
		if ( cw_meta( $id, 'lat' ) ) {
			$about['geo'] = array( '@type' => 'GeoCoordinates', 'latitude' => (float) cw_meta( $id, 'lat' ), 'longitude' => (float) cw_meta( $id, 'lng' ) );
		}
		$offer = array(
			'@type'         => 'Offer',
			'price'         => (string) harb_price( $id ),
			'priceCurrency' => cw_biz( 'currency_code' ),
			'availability'  => harb_is_closed( $id ) ? 'https://schema.org/SoldOut' : 'https://schema.org/InStock',
			'businessFunction' => harb_is_rent( $id ) ? 'http://purl.org/goodrelations/v1#LeaseOut' : 'http://purl.org/goodrelations/v1#Sell',
		);
		if ( harb_is_rent( $id ) ) {
			$offer['priceSpecification'] = array( '@type' => 'UnitPriceSpecification', 'price' => harb_price( $id ), 'priceCurrency' => cw_biz( 'currency_code' ), 'unitCode' => 'MON' );
		}
		$graph[] = array(
			'@type'         => 'RealEstateListing',
			'@id'           => get_permalink( $id ) . '#listing',
			'name'          => get_the_title( $id ),
			'description'   => get_the_excerpt( $id ),
			'url'           => get_permalink( $id ),
			'image'         => array_values( array_filter( array_map( function ( $i ) {
				return wp_get_attachment_image_url( $i, 'large' );
			}, cw_gallery_ids( $id ) ) ) ),
			'datePosted'    => get_the_date( 'c', $id ),
			'about'         => $about,
			'offers'        => $offer,
			'provider'      => array( '@id' => home_url( '/#business' ) ),
		);
	}
	if ( is_singular( 'harb_agent' ) ) {
		$id      = get_the_ID();
		$graph[] = array(
			'@type'    => 'Person',
			'name'     => get_the_title( $id ),
			'jobTitle' => cw_meta( $id, 'role' ),
			'telephone' => cw_meta( $id, 'phone' ),
			'email'    => cw_meta( $id, 'email' ),
			'image'    => get_the_post_thumbnail_url( $id, 'large' ),
			'worksFor' => array( '@id' => home_url( '/#business' ) ),
		);
	}
	return $graph;
} );

/* Button styles used by the patterns, so they show in the editor's Styles panel too. */
add_action( 'init', function () {
	register_block_style( 'core/button', array( 'name' => 'gold', 'label' => 'Gold' ) );
	register_block_style( 'core/button', array( 'name' => 'outline-light', 'label' => 'Outline on dark' ) );
} );
