<?php
/**
 * Agents, saved homes, market insights (the blog) and listing details for search engines.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Agents ---------- */

function harb_agent_listing_count( $agent_id ) {
	return count(
		array_filter(
			get_posts(
				array(
					'post_type'   => 'harb_property',
					'numberposts' => -1,
					'fields'      => 'ids',
				)
			),
			function ( $id ) use ( $agent_id ) {
				return (int) cw_meta( $id, 'agent' ) === (int) $agent_id && ! harb_is_closed( $id );
			}
		)
	);
}

cw_block(
	'agents',
	array(
		'title'         => 'Agent cards',
		'icon'          => 'users',
		'align'         => array( 'wide', 'full' ),
		'default_align' => 'wide',
		'render'        => function () {
			$agents = get_posts(
				array(
					'post_type'   => 'harb_agent',
					'numberposts' => -1,
					'orderby'     => 'menu_order',
					'order'       => 'ASC',
				)
			);
			if ( ! $agents ) {
				return '<div class="cw-empty">Add agents in the dashboard to show them here.</div>';
			}
			$html = '<div class="harb-agents">';
			foreach ( $agents as $i => $a ) {
				$n     = harb_agent_listing_count( $a->ID );
				$html .= '<article class="harb-agent reveal reveal-d' . ( $i % 4 ) . '"><a class="harb-agent__photo" href="' . esc_url( get_permalink( $a->ID ) ) . '" tabindex="-1" aria-hidden="true">' . cw_post_image( $a->ID, 'medium_large' ) . '</a>';
				$html .= '<div class="harb-agent__body"><h3><a href="' . esc_url( get_permalink( $a->ID ) ) . '">' . esc_html( $a->post_title ) . '</a></h3><p class="harb-agent__role">' . esc_html( cw_meta( $a->ID, 'role' ) ) . '</p>';
				$html .= '<p class="harb-agent__meta">' . esc_html( sprintf( /* translators: %d: number of listings. */ _n( '%d active listing', '%d active listings', $n, 'default' ), $n ) ) . '</p>';
				$html .= '<p class="harb-agent__links"><a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', cw_meta( $a->ID, 'phone' ) ) ) . '" aria-label="' . esc_attr( 'Call ' . $a->post_title ) . '">' . cw_icon( 'phone', 17 ) . '</a><a href="mailto:' . esc_attr( cw_meta( $a->ID, 'email' ) ) . '" aria-label="' . esc_attr( 'Email ' . $a->post_title ) . '">' . cw_icon( 'mail', 17 ) . '</a><a class="link-arrow" href="' . esc_url( get_permalink( $a->ID ) ) . '">Profile</a></p></div></article>';
			}
			return $html . '</div>';
		},
	)
);

cw_block(
	'agent',
	array(
		'title'         => 'Agent profile',
		'icon'          => 'users',
		'context'       => true,
		'align'         => array( 'wide' ),
		'default_align' => 'wide',
		'render'        => function ( $a, $content, $block ) {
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
	)
);

/* ---------- Saved homes ---------- */

cw_block(
	'saved-link',
	array(
		'title'  => 'Saved homes link',
		'icon'   => 'heart',
		'render' => function () {
			return '<a class="harb-saved-link" href="' . esc_url( home_url( '/saved/' ) ) . '" aria-label="Saved homes">' . cw_icon( 'heart', 20 ) . '<span class="harb-saved-link__n" data-harb-saved-count hidden>0</span></a>';
		},
	)
);
cw_block(
	'saved',
	array(
		'title'         => 'Saved homes',
		'icon'          => 'heart',
		'align'         => array( 'wide' ),
		'default_align' => 'wide',
		'render'        => function () {
			return '<div class="harb-saved" data-harb-saved><div class="harb-grid" data-harb-saved-grid></div><div class="harb-none" data-harb-saved-empty hidden>' . cw_icon( 'heart', 28 ) . '<p><strong>No saved homes yet.</strong></p><p>Tap the heart on any listing to keep it here. Your list stays on this device.</p><a class="cw-btn" href="' . esc_url( home_url( '/properties/' ) ) . '">Browse properties</a></div></div>';
		},
	)
);

/* ---------- Market insights (the blog) ---------- */

cw_block(
	'insights',
	array(
		'title'         => 'Latest insights',
		'icon'          => 'chart',
		'align'         => array( 'wide', 'full' ),
		'default_align' => 'wide',
		'controls'      => array(
			'count' => array(
				'type'    => 'range',
				'label'   => 'How many',
				'default' => 3,
				'min'     => 1,
				'max'     => 12,
			),
		),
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
	)
);

/* ---------- Search engines ---------- */

add_filter(
	'cw_og_image',
	function () {
		return cw_img( 'hero', 'large' );
	}
);

add_filter(
	'cw_schema',
	function ( $graph ) {
		$graph[] = cw_schema_business( 'RealEstateAgent' );
		if ( is_singular( 'harb_property' ) ) {
			$id    = get_the_ID();
			$types = cw_term_slugs( $id, 'harb_type' );
			$kind  = array(
				'apartment' => 'Apartment',
				'townhouse' => 'House',
				'house'     => 'SingleFamilyResidence',
				'villa'     => 'SingleFamilyResidence',
				'land'      => 'Place',
			);
			$about = array(
				'@type'   => $types && isset( $kind[ $types[0] ] ) ? $kind[ $types[0] ] : 'Accommodation',
				'name'    => get_the_title( $id ),
				'address' => array(
					'@type'           => 'PostalAddress',
					'addressLocality' => cw_meta( $id, 'address' ),
					'addressCountry'  => 'JM',
				),
			);
			if ( cw_meta( $id, 'beds' ) ) {
				$about['numberOfRooms']          = (int) cw_meta( $id, 'beds' );
				$about['numberOfBedrooms']       = (int) cw_meta( $id, 'beds' );
				$about['numberOfBathroomsTotal'] = (float) cw_meta( $id, 'baths' );
			}
			if ( cw_meta( $id, 'size' ) ) {
				$about['floorSize'] = array(
					'@type'    => 'QuantitativeValue',
					'value'    => (int) cw_meta( $id, 'size' ),
					'unitCode' => 'FTK',
				);
			}
			if ( cw_meta( $id, 'lat' ) ) {
				$about['geo'] = array(
					'@type'     => 'GeoCoordinates',
					'latitude'  => (float) cw_meta( $id, 'lat' ),
					'longitude' => (float) cw_meta( $id, 'lng' ),
				);
			}
			$offer = array(
				'@type'            => 'Offer',
				'price'            => (string) harb_price( $id ),
				'priceCurrency'    => cw_biz( 'currency_code' ),
				'availability'     => harb_is_closed( $id ) ? 'https://schema.org/SoldOut' : 'https://schema.org/InStock',
				'businessFunction' => harb_is_rent( $id ) ? 'http://purl.org/goodrelations/v1#LeaseOut' : 'http://purl.org/goodrelations/v1#Sell',
			);
			if ( harb_is_rent( $id ) ) {
				$offer['priceSpecification'] = array(
					'@type'         => 'UnitPriceSpecification',
					'price'         => harb_price( $id ),
					'priceCurrency' => cw_biz( 'currency_code' ),
					'unitCode'      => 'MON',
				);
			}
			$graph[] = array(
				'@type'       => 'RealEstateListing',
				'@id'         => get_permalink( $id ) . '#listing',
				'name'        => get_the_title( $id ),
				'description' => get_the_excerpt( $id ),
				'url'         => get_permalink( $id ),
				'image'       => array_values(
					array_filter(
						array_map(
							function ( $i ) {
								return wp_get_attachment_image_url( $i, 'large' );
							},
							cw_gallery_ids( $id )
						)
					)
				),
				'datePosted'  => get_the_date( 'c', $id ),
				'about'       => $about,
				'offers'      => $offer,
				'provider'    => array( '@id' => home_url( '/#business' ) ),
			);
		}
		if ( is_singular( 'harb_agent' ) ) {
			$id      = get_the_ID();
			$graph[] = array(
				'@type'     => 'Person',
				'name'      => get_the_title( $id ),
				'jobTitle'  => cw_meta( $id, 'role' ),
				'telephone' => cw_meta( $id, 'phone' ),
				'email'     => cw_meta( $id, 'email' ),
				'image'     => get_the_post_thumbnail_url( $id, 'large' ),
				'worksFor'  => array( '@id' => home_url( '/#business' ) ),
			);
		}
		return $graph;
	}
);

/* Button styles used by the patterns, so they show in the editor's Styles panel too. */
add_action(
	'init',
	function () {
		register_block_style(
			'core/button',
			array(
				'name'  => 'gold',
				'label' => 'Gold',
			)
		);
		register_block_style(
			'core/button',
			array(
				'name'  => 'outline-light',
				'label' => 'Outline on dark',
			)
		);
	}
);
