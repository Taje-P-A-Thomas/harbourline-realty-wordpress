<?php
/**
 * One property: its page, the mortgage calculator and viewing requests
 * that only offer free times inside office hours.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- One property ---------- */

cw_block(
	'property',
	array(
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
				$html .= '<figure class="harb-gallery__slide' . ( 0 === $n ? ' is-on' : '' ) . '">' . wp_get_attachment_image(
					$img,
					'large',
					false,
					array(
						'data-full' => wp_get_attachment_image_url( $img, 'full' ),
						'loading'   => $n ? 'lazy' : 'eager',
						'sizes'     => '(max-width: 900px) 100vw, 66vw',
					)
				) . '</figure>';
			}
			if ( count( $imgs ) > 1 ) {
				$html .= '<button type="button" class="harb-gallery__nav harb-gallery__nav--prev" data-harb-step="-1" aria-label="Previous photo">' . cw_icon( 'arrow', 20 ) . '</button><button type="button" class="harb-gallery__nav" data-harb-step="1" aria-label="Next photo">' . cw_icon( 'arrow', 20 ) . '</button>';
				$html .= '<span class="harb-gallery__count" aria-live="polite"><span data-harb-n>1</span> / ' . count( $imgs ) . '</span>';
			}
			$html .= '</div>';
			if ( count( $imgs ) > 1 ) {
				$html .= '<div class="harb-gallery__thumbs">';
				foreach ( $imgs as $n => $img ) {
					$html .= '<button type="button" class="harb-thumb' . ( 0 === $n ? ' is-on' : '' ) . '" data-harb-thumb="' . (int) $n . '" aria-label="Photo ' . ( $n + 1 ) . '">' . wp_get_attachment_image(
						$img,
						'thumbnail',
						false,
						array(
							'alt'     => '',
							'loading' => 'lazy',
						)
					) . '</button>';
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
	)
);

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
cw_block(
	'calculator',
	array(
		'title'    => 'Mortgage calculator',
		'icon'     => 'chart',
		'controls' => array(
			'price' => array(
				'type'    => 'number',
				'label'   => 'Starting price',
				'default' => 450000,
			),
		),
		'render'   => function ( $a ) {
			return harb_calculator_html( $a['price'] );
		},
	)
);

/* ---------- Viewings ---------- */

/** Viewing times for a date: weekdays 9 to 4:30, Saturday mornings, no Sundays. */
function harb_slots_for( $date ) {
	$dow = (int) gmdate( 'w', strtotime( $date . ' 12:00:00' ) );
	$all = array(
		'09:00' => '9:00 AM',
		'10:30' => '10:30 AM',
		'12:00' => '12:00 PM',
		'13:30' => '1:30 PM',
		'15:00' => '3:00 PM',
		'16:30' => '4:30 PM',
	);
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
	$ids   = get_posts(
		array(
			'post_type'   => 'harb_view',
			'numberposts' => -1,
			'fields'      => 'ids',
			'meta_query'  => array(
				array(
					'key'   => '_cw_property',
					'value' => (int) $property,
				),
				array(
					'key'   => '_cw_date',
					'value' => $date,
				),
			),
		)
	);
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
	$html    .= cw_input(
		'date',
		'Day',
		array(
			'type'     => 'date',
			'required' => true,
			'attrs'    => 'min="' . esc_attr( $tomorrow ) . '" max="' . esc_attr( $last ) . '" data-harb-date',
		)
	);
	$html    .= cw_input(
		'time',
		'Time',
		array(
			'type'     => 'select',
			'required' => true,
			'options'  => array( '' => 'Choose a day first' ),
			'attrs'    => 'data-harb-time',
		)
	);
	$html    .= cw_input(
		'name',
		'Your name',
		array(
			'required'     => true,
			'autocomplete' => 'name',
			'width'        => 'full',
		)
	);
	$html    .= cw_input(
		'email',
		'Email',
		array(
			'type'         => 'email',
			'required'     => true,
			'autocomplete' => 'email',
		)
	);
	$html    .= cw_input(
		'phone',
		'Phone',
		array(
			'type'         => 'tel',
			'required'     => true,
			'autocomplete' => 'tel',
		)
	);
	if ( ! harb_is_rent( $id ) ) {
		$html .= cw_input(
			'finance',
			'How will you buy?',
			array(
				'type'    => 'select',
				'width'   => 'full',
				'options' => array(
					''          => 'Choose one',
					'cash'      => 'Cash',
					'approved'  => 'Mortgage, already approved',
					'exploring' => 'Mortgage, still looking into it',
					'overseas'  => 'Buying from overseas',
				),
			)
		);
	}
	$html .= cw_input(
		'message',
		'Anything we should know?',
		array(
			'type'        => 'textarea',
			'width'       => 'full',
			'placeholder' => 'Questions about the home, or a better time to call',
		)
	);
	$html .= cw_form_traps();
	$html .= '<div class="cw-form__foot"><button class="cw-btn" type="submit">Request viewing</button></div>';
	$html .= '<p class="cw-form__status" aria-live="polite"></p></form>';
	return $html;
}

cw_register_form(
	'viewing',
	array(
		'post_type' => 'harb_view',
		'label'     => 'Viewings',
		'singular'  => 'Viewing',
		'icon'      => 'dashicons-calendar-alt',
		'statuses'  => array(
			'new'       => 'Requested',
			'confirmed' => 'Confirmed',
			'done'      => 'Viewed',
			'cancelled' => 'Cancelled',
		),
		'columns'   => array( 'listing', 'date', 'time', 'phone' ),
		'fields'    => array(
			'property' => array(
				'label'    => 'Property ID',
				'type'     => 'number',
				'required' => true,
				'error'    => 'Please choose a property.',
			),
			'listing'  => array(
				'label' => 'Property',
				'type'  => 'computed',
			),
			'date'     => array(
				'label'    => 'Date',
				'type'     => 'date',
				'required' => true,
				'error'    => 'Please choose a day.',
			),
			'time'     => array(
				'label'    => 'Time',
				'type'     => 'select',
				'required' => true,
				'error'    => 'Please choose a time.',
			),
			'name'     => array(
				'label'    => 'Name',
				'required' => true,
				'error'    => 'Please tell us your name.',
			),
			'email'    => array(
				'label'    => 'Email',
				'type'     => 'email',
				'required' => true,
				'error'    => 'We need an email to confirm the viewing.',
			),
			'phone'    => array(
				'label'    => 'Phone',
				'required' => true,
				'error'    => 'Please add a phone number.',
			),
			'finance'  => array(
				'label'   => 'Buying with',
				'type'    => 'select',
				'options' => array(
					''          => '',
					'cash'      => 'Cash',
					'approved'  => 'Mortgage, approved',
					'exploring' => 'Mortgage, exploring',
					'overseas'  => 'From overseas',
				),
			),
			'message'  => array(
				'label' => 'Message',
				'type'  => 'textarea',
			),
			'agent'    => array(
				'label' => 'Agent',
				'type'  => 'computed',
			),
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
	)
);
