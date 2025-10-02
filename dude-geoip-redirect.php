<?php
/**
 * Plugin Name: Dude GeoIP Redirect
 * Plugin URI: https://www.dude.fi
 * Description: Redirects users based on their geographic location using IP address detection.
 * Version: 0.1.0
 * Author: Digitoimisto Dude Oy
 * Author URI: https://github.com/digitoimistodude/dude-geoip-redirect
 * Text Domain: dude-geoip-redirect
 * Domain Path: /languages
 *
 * @package dude-geoip-redirect
 */

namespace Dude_GeoIP_Redirect;

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

define( 'DUDE_GEOIP_REDIRECT_VERSION', '0.1.0' );

/**
 * Pure function files.
 */
include plugin_dir_path( __FILE__ ) . '/inc/helpers.php';

/**
 * Core functionality.
 */
include plugin_dir_path( __FILE__ ) . '/inc/redirects.php';
include plugin_dir_path( __FILE__ ) . '/inc/toast.php';

/**
 * Initialize the plugin.
 */
add_action( 'template_redirect', __NAMESPACE__ . '\handle_redirects' );

/**
 * Note: Run somewhere else if Rank Math for example breaks if this is ran too early?
 */
