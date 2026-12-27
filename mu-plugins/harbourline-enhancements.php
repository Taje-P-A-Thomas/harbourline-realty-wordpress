<?php
/**
 * Plugin Name: Harbourline Realty enhancements
 * Description: Stronger contrast on section labels and the footer note, and no footer social icons that lead nowhere. Built by Taje Thomas.
 * Version: 1.0.0
 * Author: Taje Thomas
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Footer social icons: the demo links point at the bare Instagram and Facebook home pages, so hide them until real profiles are set.
add_filter(
	'option_harb_biz',
	function ( $biz ) {
		if ( ! is_array( $biz ) ) {
			return $biz;
		}
		foreach ( array( 'instagram', 'facebook', 'tiktok' ) as $net ) {
			if ( ! empty( $biz[ $net ] ) && preg_match( '#^https?://(www\.)?(instagram|facebook|tiktok)\.com/?$#i', $biz[ $net ] ) ) {
				$biz[ $net ] = '';
			}
		}
		return $biz;
	}
);

// Section labels (gold on pale grey) and the footer concept note were too faint to read easily; darken the gold and drop the fade.
add_action(
	'wp_head',
	function () {
		echo '<style id="harbourline-enhancements">.eyebrow{color:#7a5c1f}.eyebrow--gold{color:var(--c-gold)}.section--navy .eyebrow,.page-hero--navy .eyebrow{color:var(--c-gold)}.cw-concept{opacity:1}</style>';
	},
	30
);
