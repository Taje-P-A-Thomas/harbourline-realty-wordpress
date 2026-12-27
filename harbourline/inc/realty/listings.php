<?php
/**
 * Listings and agents: the property and agent content types, their fields,
 * areas and property types, and the helpers that read them.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Listings and agents ---------- */

add_action(
	'init',
	function () {
		register_post_type(
			'harb_property',
			array(
				'labels'        => array(
					'name'          => 'Properties',
					'singular_name' => 'Property',
					'add_new_item'  => 'Add a property',
					'edit_item'     => 'Edit property',
					'all_items'     => 'All properties',
					'menu_name'     => 'Properties',
					'view_item'     => 'View property',
				),
				'public'        => true,
				'show_in_rest'  => true,
				'has_archive'   => false,
				'rewrite'       => array(
					'slug'       => 'property',
					'with_front' => false,
				),
				'menu_icon'     => 'dashicons-admin-home',
				'menu_position' => 5,
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail' ),
			)
		);
		register_post_type(
			'harb_agent',
			array(
				'labels'        => array(
					'name'          => 'Agents',
					'singular_name' => 'Agent',
					'add_new_item'  => 'Add an agent',
					'edit_item'     => 'Edit agent',
					'all_items'     => 'All agents',
					'menu_name'     => 'Agents',
				),
				'public'        => true,
				'show_in_rest'  => true,
				'has_archive'   => false,
				'rewrite'       => array(
					'slug'       => 'agent',
					'with_front' => false,
				),
				'menu_icon'     => 'dashicons-businessperson',
				'menu_position' => 6,
				'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			)
		);
		register_taxonomy(
			'harb_type',
			'harb_property',
			array(
				'labels'            => array(
					'name'          => 'Property types',
					'singular_name' => 'Property type',
					'menu_name'     => 'Types',
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'type' ),
			)
		);
		register_taxonomy(
			'harb_area',
			'harb_property',
			array(
				'labels'            => array(
					'name'          => 'Areas',
					'singular_name' => 'Area',
					'menu_name'     => 'Areas',
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'area' ),
			)
		);
	}
);

/* Type and area links open the search with that filter on. */
add_filter(
	'term_link',
	function ( $url, $term ) {
		if ( 'harb_type' === $term->taxonomy ) {
			return add_query_arg( 'type', $term->slug, home_url( '/properties/' ) );
		}
		if ( 'harb_area' === $term->taxonomy ) {
			return add_query_arg( 'area', $term->slug, home_url( '/properties/' ) );
		}
		return $url;
	},
	10,
	2
);

function harb_statuses() {
	return array(
		'sale' => 'For sale',
		'rent' => 'For rent',
	);
}
function harb_labels() {
	return array(
		'new'     => 'New listing',
		'reduced' => 'Price reduced',
		'offer'   => 'Under offer',
		'sold'    => 'Sold',
		'let'     => 'Let agreed',
	);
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

cw_field_box(
	'harb_property',
	'Listing details',
	array(
		'status'   => array(
			'label'   => 'Listing',
			'type'    => 'select',
			'options' => harb_statuses(),
		),
		'price'    => array(
			'label' => 'Price (per month for rentals)',
			'type'  => 'number',
			'step'  => 1,
		),
		'label'    => array(
			'label'   => 'Label',
			'type'    => 'select',
			'options' => array( '' => 'None' ) + harb_labels(),
		),
		'featured' => array(
			'label' => 'Feature on the home page',
			'type'  => 'toggle',
		),
		'ref'      => array(
			'label'       => 'Reference',
			'type'        => 'text',
			'placeholder' => 'HL-1024',
		),
		'address'  => array(
			'label'       => 'Neighbourhood and town',
			'type'        => 'text',
			'placeholder' => 'Cherry Gardens, Kingston 8',
		),
		'beds'     => array(
			'label' => 'Bedrooms',
			'type'  => 'number',
		),
		'baths'    => array(
			'label' => 'Bathrooms',
			'type'  => 'number',
			'step'  => 0.5,
		),
		'size'     => array(
			'label' => 'Floor area (sq ft)',
			'type'  => 'number',
		),
		'lot'      => array(
			'label'       => 'Lot size',
			'type'        => 'text',
			'placeholder' => '0.5 acre',
		),
		'year'     => array(
			'label' => 'Year built',
			'type'  => 'number',
		),
		'parking'  => array(
			'label' => 'Parking spaces',
			'type'  => 'number',
		),
		'features' => array(
			'label'   => 'Features',
			'type'    => 'checkboxes',
			'options' => harb_features(),
		),
		'lat'      => array(
			'label' => 'Latitude',
			'type'  => 'text',
			'help'  => 'For the map, for example 18.0179',
		),
		'lng'      => array(
			'label' => 'Longitude',
			'type'  => 'text',
			'help'  => 'For the map, for example -76.8099',
		),
		'agent'    => array(
			'label'     => 'Listing agent',
			'type'      => 'post',
			'post_type' => 'harb_agent',
		),
		'gallery'  => array(
			'label' => 'Photos',
			'type'  => 'gallery',
		),
	)
);

cw_field_box(
	'harb_agent',
	'Agent details',
	array(
		'role'      => array(
			'label'       => 'Role',
			'type'        => 'text',
			'placeholder' => 'Sales agent',
		),
		'phone'     => array(
			'label' => 'Phone',
			'type'  => 'text',
		),
		'email'     => array(
			'label' => 'Email',
			'type'  => 'text',
		),
		'areas'     => array(
			'label' => 'Areas covered (for valuation requests)',
			'type'  => 'text',
			'help'  => 'Area slugs, comma separated, for example kingston, portland',
		),
		'languages' => array(
			'label'       => 'Languages',
			'type'        => 'text',
			'placeholder' => 'English, Patois',
		),
		'since'     => array(
			'label' => 'With the agency since',
			'type'  => 'number',
		),
	)
);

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
add_filter(
	'manage_harb_property_posts_columns',
	function ( $c ) {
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
	},
	20
);
add_action(
	'manage_harb_property_posts_custom_column',
	function ( $col, $id ) {
		if ( 'harb_thumb' === $col ) {
			echo get_the_post_thumbnail( $id, array( 48, 48 ), array( 'style' => 'border-radius:4px;width:48px;height:48px;object-fit:cover' ) ); // phpcs:ignore
		} elseif ( 'harb_price' === $col ) {
			echo wp_kses_post( harb_price_html( $id ) );
		} elseif ( 'harb_status' === $col ) {
			$l = harb_labels();
			echo esc_html( harb_statuses()[ cw_meta( $id, 'status', 'sale' ) ] . ( cw_meta( $id, 'label' ) ? ' · ' . $l[ cw_meta( $id, 'label' ) ] : '' ) );
		}
	},
	10,
	2
);
add_action(
	'admin_head',
	function () {
		echo '<style>.column-harb_thumb{width:56px}</style>';
	}
);
