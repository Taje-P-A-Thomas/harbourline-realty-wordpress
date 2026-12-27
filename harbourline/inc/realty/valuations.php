<?php
/**
 * Home valuations for sellers and landlords, matched to the agent for the area.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Home valuations (for sellers and landlords) ---------- */

/** The agent who covers an area, for valuation requests. */
function harb_agent_for_area( $area ) {
	foreach ( get_posts(
		array(
			'post_type'   => 'harb_agent',
			'numberposts' => -1,
			'orderby'     => 'menu_order',
			'order'       => 'ASC',
		)
	) as $a ) {
		$areas = array_map( 'trim', explode( ',', (string) cw_meta( $a->ID, 'areas' ) ) );
		if ( in_array( $area, $areas, true ) ) {
			return $a;
		}
	}
	return null;
}

cw_register_form(
	'valuation',
	array(
		'post_type' => 'harb_lead',
		'label'     => 'Valuations',
		'singular'  => 'Valuation request',
		'icon'      => 'dashicons-chart-line',
		'statuses'  => array(
			'new'    => 'New',
			'booked' => 'Visit booked',
			'valued' => 'Valued',
			'listed' => 'Listed with us',
			'closed' => 'Closed',
		),
		'columns'   => array( 'area', 'purpose', 'timeframe', 'phone' ),
		'fields'    => array(
			'purpose'   => array(
				'label'    => 'Purpose',
				'type'     => 'select',
				'required' => true,
				'options'  => array(
					'sell' => 'Sell',
					'let'  => 'Rent out',
				),
				'error'    => 'Are you selling or renting out?',
			),
			'address'   => array(
				'label'    => 'Street and neighbourhood',
				'required' => true,
				'error'    => 'Which property should we value?',
			),
			'area'      => array(
				'label'    => 'Area',
				'type'     => 'select',
				'required' => true,
				'error'    => 'Please choose the area.',
			),
			'ptype'     => array(
				'label' => 'Type',
				'type'  => 'select',
			),
			'beds'      => array(
				'label' => 'Bedrooms',
				'type'  => 'number',
			),
			'timeframe' => array(
				'label'   => 'When',
				'type'    => 'select',
				'options' => array(
					'now'     => 'As soon as possible',
					'3m'      => 'In the next 3 months',
					'6m'      => 'In 3 to 6 months',
					'curious' => 'Just curious for now',
				),
			),
			'name'      => array(
				'label'    => 'Name',
				'required' => true,
				'error'    => 'Please tell us your name.',
			),
			'email'     => array(
				'label'    => 'Email',
				'type'     => 'email',
				'required' => true,
				'error'    => 'We need an email to send the valuation.',
			),
			'phone'     => array(
				'label'    => 'Phone',
				'required' => true,
				'error'    => 'Please add a phone number.',
			),
			'notes'     => array(
				'label' => 'Notes',
				'type'  => 'textarea',
			),
			'agent'     => array(
				'label' => 'Agent',
				'type'  => 'computed',
			),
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
	)
);

cw_block(
	'valuation',
	array(
		'title'  => 'Valuation request form',
		'icon'   => 'chart',
		'render' => function () {
			$areas = harb_term_options( 'harb_area', 'Choose an area' );
			$types = harb_term_options( 'harb_type', 'Choose a type' );
			unset( $types['land'] );
			$html  = '<form class="cw-form harb-val" data-cw-form="valuation" novalidate>';
			$html .= '<fieldset class="cw-f cw-f--full harb-seg harb-seg--wide" data-field="purpose"><legend class="screen-reader-text">Selling or renting out?</legend><label><input type="radio" name="purpose" value="sell" checked><span>I want to sell</span></label><label><input type="radio" name="purpose" value="let"><span>I want to rent it out</span></label><span class="cw-f__error" role="alert"></span></fieldset>';
			$html .= cw_input(
				'address',
				'Street and neighbourhood',
				array(
					'required'     => true,
					'width'        => 'full',
					'placeholder'  => 'For example, 12 Paddington Terrace, Kingston 6',
					'autocomplete' => 'street-address',
				)
			);
			$html .= cw_input(
				'area',
				'Area',
				array(
					'type'     => 'select',
					'required' => true,
					'options'  => $areas,
				)
			);
			$html .= cw_input(
				'ptype',
				'Type of home',
				array(
					'type'    => 'select',
					'options' => $types,
				)
			);
			$html .= cw_input(
				'beds',
				'Bedrooms',
				array(
					'type'  => 'number',
					'attrs' => 'min="0" max="12"',
				)
			);
			$html .= cw_input(
				'timeframe',
				'When are you thinking?',
				array(
					'type'    => 'select',
					'options' => array(
						'now'     => 'As soon as possible',
						'3m'      => 'In the next 3 months',
						'6m'      => 'In 3 to 6 months',
						'curious' => 'Just curious for now',
					),
				)
			);
			$html .= cw_input(
				'name',
				'Your name',
				array(
					'required'     => true,
					'autocomplete' => 'name',
					'width'        => 'full',
				)
			);
			$html .= cw_input(
				'email',
				'Email',
				array(
					'type'         => 'email',
					'required'     => true,
					'autocomplete' => 'email',
				)
			);
			$html .= cw_input(
				'phone',
				'Phone',
				array(
					'type'         => 'tel',
					'required'     => true,
					'autocomplete' => 'tel',
				)
			);
			$html .= cw_input(
				'notes',
				'Anything else?',
				array(
					'type'        => 'textarea',
					'width'       => 'full',
					'placeholder' => 'Recent upgrades, tenants in place, best time to call',
				)
			);
			$html .= cw_form_traps();
			$html .= '<div class="cw-form__foot"><button class="cw-btn" type="submit">Request my free valuation</button><p class="cw-form__fine">No obligation. We\'ll only use your details to arrange the valuation.</p></div>';
			$html .= '<p class="cw-form__status" aria-live="polite"></p></form>';
			return '<div class="cw-form-wrap">' . $html . '</div>';
		},
	)
);
