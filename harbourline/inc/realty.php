<?php
/**
 * The agency: property listings with live search and an island map, saved homes,
 * property pages with a mortgage calculator and viewing requests that avoid double bookings,
 * agents, home valuations, market insights and listing details for search engines.
 *
 * The code lives in inc/realty/, one file per part, loaded below in this order.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require CW_DIR . '/inc/realty/listings.php';
require CW_DIR . '/inc/realty/search.php';
require CW_DIR . '/inc/realty/search-blocks.php';
require CW_DIR . '/inc/realty/property.php';
require CW_DIR . '/inc/realty/valuations.php';
require CW_DIR . '/inc/realty/agents-and-insights.php';
