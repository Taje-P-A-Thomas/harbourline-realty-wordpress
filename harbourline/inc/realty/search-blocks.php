<?php
/**
 * The search blocks: the search form with filters, the listings grid, featured homes and areas.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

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
	$terms = get_terms(
		array(
			'taxonomy'   => $tax,
			'hide_empty' => false,
			'orderby'    => 'term_id',
		)
	);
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
cw_block(
	'search',
	array(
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
			$html .= harb_select(
				'beds',
				'Bedrooms',
				array(
					'' => 'Any',
					1  => '1+',
					2  => '2+',
					3  => '3+',
					4  => '4+',
				),
				''
			);
			$html .= '<button class="cw-btn harb-search__go" type="submit">' . cw_icon( 'search', 18 ) . '<span>Search</span></button>';
			return $html . '</div></form>';
		},
	)
);

/* The full listings page: filters across the top, cards and the island map side by side. */
cw_block(
	'listings',
	array(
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
			$html .= '<form class="harb-filters" method="get" action="' . esc_url( get_permalink() ? get_permalink() : home_url( '/properties/' ) ) . '" data-harb-filters data-steps="' . harb_steps_attr() . '" aria-label="Search properties">';
			$html .= '<div class="harb-seg harb-seg--sm" role="radiogroup" aria-label="Buy or rent">';
			foreach ( array(
				''     => 'All',
				'sale' => 'Buy',
				'rent' => 'Rent',
			) as $v => $l ) {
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
			$html .= harb_select(
				'beds',
				'Beds',
				array(
					'' => 'Any',
					1  => '1+',
					2  => '2+',
					3  => '3+',
					4  => '4+',
					5  => '5+',
				),
				$f['beds'] ? $f['beds'] : ''
			);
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
	)
);

/* A row of listings for the home page and property pages. */
cw_block(
	'featured',
	array(
		'title'         => 'Listing row',
		'icon'          => 'grid',
		'align'         => array( 'wide', 'full' ),
		'default_align' => 'wide',
		'context'       => true,
		'controls'      => array(
			'show'    => array(
				'type'    => 'select',
				'label'   => 'Show',
				'default' => 'featured',
				'options' => array(
					'featured' => 'Featured',
					'newest'   => 'Newest',
					'sale'     => 'For sale',
					'rent'     => 'For rent',
					'similar'  => 'Similar to this property',
					'agent'    => 'This agent\'s listings',
				),
			),
			'count'   => array(
				'type'    => 'range',
				'label'   => 'How many',
				'default' => 3,
				'min'     => 2,
				'max'     => 9,
			),
			'heading' => array(
				'type'    => 'text',
				'label'   => 'Heading (optional)',
				'default' => '',
			),
		),
		'render'        => function ( $a, $content, $block ) {
			$count = max( 1, (int) $a['count'] );
			$link  = home_url( '/properties/' );
			$id    = cw_block_post_id( $block );
			switch ( $a['show'] ) {
				case 'similar':
					$st    = cw_meta( $id, 'status', 'sale' );
					$area  = cw_term_slugs( $id, 'harb_area' );
					$posts = harb_query(
						array(
							'status' => $st,
							'area'   => $area ? $area[0] : '',
						)
					);
					$more  = harb_query( array( 'status' => $st ) );
					$posts = array_merge( $posts, $more );
					$seen  = array( $id => true );
					$posts = array_filter(
						$posts,
						function ( $p ) use ( &$seen ) {
							if ( isset( $seen[ $p->ID ] ) || harb_is_closed( $p->ID ) ) {
								return false;
							}
							$seen[ $p->ID ] = true;
							return true;
						}
					);
					$link = add_query_arg( 'status', $st, $link );
					break;
				case 'agent':
					$posts = array_filter(
						harb_query( array() ),
						function ( $p ) use ( $id ) {
							return (int) cw_meta( $p->ID, 'agent' ) === (int) $id;
						}
					);
					break;
				case 'sale':
				case 'rent':
					$posts = harb_query( array( 'status' => $a['show'] ) );
					$link  = add_query_arg( 'status', $a['show'], $link );
					break;
				default:
					$posts = array_filter(
						harb_query( array( 'sort' => 'newest' === $a['show'] ? 'newest' : 'featured' ) ),
						function ( $p ) {
							return ! harb_is_closed( $p->ID );
						}
					);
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
	)
);

/* Area tiles with how many homes each has. */
add_action(
	'harb_area_edit_form_fields',
	function ( $term ) {
		echo '<tr class="form-field"><th>Tile image ID</th><td><input name="harb_image" value="' . esc_attr( get_term_meta( $term->term_id, 'harb_image', true ) ) . '"><p class="description">Media Library ID of the picture used on the home page tile.</p></td></tr>';
	}
);
add_action(
	'edited_harb_area',
	function ( $term_id ) {
		if ( isset( $_POST['harb_image'] ) && current_user_can( 'manage_categories' ) ) { // phpcs:ignore WordPress.Security.NonceVerification
			update_term_meta( $term_id, 'harb_image', absint( $_POST['harb_image'] ) ); // phpcs:ignore WordPress.Security.NonceVerification
		}
	}
);
cw_block(
	'areas',
	array(
		'title'         => 'Area tiles',
		'icon'          => 'pin',
		'align'         => array( 'wide', 'full' ),
		'default_align' => 'wide',
		'render'        => function () {
			$terms = get_terms(
				array(
					'taxonomy'   => 'harb_area',
					'hide_empty' => true,
					'orderby'    => 'term_id',
				)
			);
			if ( ! $terms || is_wp_error( $terms ) ) {
				return '<div class="cw-empty">Add areas to your listings to show them here.</div>';
			}
			$html = '<div class="harb-areas">';
			foreach ( $terms as $i => $t ) {
				$img   = (int) get_term_meta( $t->term_id, 'harb_image', true );
				$html .= '<a class="harb-area reveal reveal-d' . ( $i % 4 ) . '" href="' . esc_url( get_term_link( $t ) ) . '">' . ( $img ? wp_get_attachment_image(
					$img,
					'medium_large',
					false,
					array(
						'loading' => 'lazy',
						'alt'     => '',
					)
				) : '' ) . '<span class="harb-area__text"><strong>' . esc_html( $t->name ) . '</strong><em>' . esc_html( sprintf( /* translators: %d: number of homes. */ _n( '%d home', '%d homes', $t->count, 'default' ), $t->count ) ) . '</em></span>' . cw_icon( 'arrow', 20 ) . '</a>';
			}
			return $html . '</div>';
		},
	)
);
