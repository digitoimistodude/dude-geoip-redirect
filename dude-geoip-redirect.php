<?php
/**
 * Plugin Name: Dude GeoIP Redirect
 * Plugin URI: https://www.dude.fi
 * Description: Redirects users based on their geographic location using IP address detection.
 * Version: 1.5.4
 * Author: Digitoimisto Dude Oy
 * Author URI: https://github.com/digitoimistodude/dude-geoip-redirect
 * Text Domain: dude-geoip-redirect
 * Domain Path: /languages
 * Requires at least: 6.8.0
 * Requires PHP: 8.3
 * Network: true
 *
 * @package dude-geoip-redirect
 */

namespace Dude_GeoIP_Redirect;

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
  exit;
}

define( 'DUDE_GEOIP_REDIRECT_VERSION', '1.5.4' );

/**
 * Check if multisite is enabled before loading the plugin.
 *
 * @return void
 */
function maybe_load_plugin() {
  if ( ! is_multisite() ) {
    add_action( 'admin_notices', __NAMESPACE__ . '\multisite_required_notice' );
    return;
  }

  // Load plugin files
  include plugin_dir_path( __FILE__ ) . '/inc/helpers.php';
  include plugin_dir_path( __FILE__ ) . '/inc/redirects.php';
  include plugin_dir_path( __FILE__ ) . '/inc/toast.php';
  include plugin_dir_path( __FILE__ ) . '/inc/rest.php';

  // Initialize redirect handling
  add_action( 'template_redirect', __NAMESPACE__ . '\handle_redirects' );
}

/**
 * Display admin notice when multisite is not enabled.
 *
 * @return void
 */
function multisite_required_notice() {
  ?>
  <div class="notice notice-error">
    <p><strong>Dude GeoIP Redirect:</strong> <?php esc_html_e( 'This plugin requires WordPress Multisite to be enabled.', 'dude-geoip-redirect' ); ?></p>
  </div>
  <?php
}

// Initialize plugin after WordPress is loaded
add_action( 'plugins_loaded', __NAMESPACE__ . '\maybe_load_plugin' );
