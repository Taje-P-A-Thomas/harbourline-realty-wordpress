<?php
/**
 * Harbourline Realty: concept real estate theme by Tajé Thomas.
 * Shared engine in inc/core (forms, settings, blocks, setup); listings, search and viewings in inc/realty.php.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
define( 'CW_VER', '1.1.0' );
define( 'CW_PFX', 'harb' );
define( 'CW_NAME', 'Harbourline Realty' );
define( 'CW_DIR', get_template_directory() );
define( 'CW_URI', get_template_directory_uri() );
define( 'CW_CHECK_PAGE', 'agents' );
define( 'CW_THEME_COLOR', '#0f2a3f' );

require CW_DIR . '/inc/core.php';
require CW_DIR . '/inc/realty.php';
require CW_DIR . '/inc/content.php';
