<?php
/**
 * Wijaya Abadi Modern theme bootstrap.
 *
 * @package WijayaAbadiModern
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WAM_THEME_VERSION', '1.1.0' );
define( 'WAM_THEME_DIR', get_template_directory() );
define( 'WAM_THEME_URI', get_template_directory_uri() );

require_once WAM_THEME_DIR . '/inc/theme-setup.php';
require_once WAM_THEME_DIR . '/inc/customizer.php';
require_once WAM_THEME_DIR . '/inc/custom-post-types.php';
require_once WAM_THEME_DIR . '/inc/api-catalog.php';
require_once WAM_THEME_DIR . '/inc/seo.php';
require_once WAM_THEME_DIR . '/inc/whatsapp.php';
