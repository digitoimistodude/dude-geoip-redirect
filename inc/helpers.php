<?php
/**
 * Helper functions for the plugin.
 *
 * @package dude-geoip-redirect
 */

namespace Dude_GeoIP_Redirect;

defined( 'ABSPATH' ) || exit;

/**
 * Cookie name used for storing redirect preference.
 */
const COOKIE_NAME = 'geoip_redirected';

function get_plugin_version() {
  return '1.4.0';
}

/**
 * Get the main site ID (EU site).
 *
 * @return int Site ID for EU users.
 */
function get_mainsite_id() {
  return apply_filters( 'dude_geoip_mainsite_id', 1 );
} // end get_mainsite_id

/**
 * Get the multisite ID (US/non-EU site).
 *
 * @return int Site ID for non-EU users.
 */
function get_multisite_id() {
  return apply_filters( 'dude_geoip_multisite_id', 2 );
} // end get_multisite_id

/**
 * Detect the user's region based on IP geolocation.
 *
 * Detection order:
 * 1. Development mode mock
 * 2. Server GeoIP module (REGION_SITE)
 *
 * @return string 'eu', 'us', or 'unknown' if detection fails.
 */
function get_detected_region() {
  // DEVELOPMENT MOCK (since GeoIP module isn't configured in dev):
  if ( 'development' === getenv( 'WP_ENV' ) ) {
    return apply_filters( 'dude_geoip_dev_region', 'eu' );
  }

  // Server-level GeoIP (passed from Nginx via FastCGI)
  $server_region = isset( $_SERVER['REGION_SITE'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REGION_SITE'] ) ) : ''; // phpcs:ignore

  if ( empty( $server_region ) || 'unknown' === strtolower( $server_region ) ) {
    return 'unknown';
  }

  $server_region = strtolower( $server_region );
  if ( in_array( $server_region, [ 'eu', 'us' ], true ) ) {
    return $server_region;
  }

  return 'unknown';
}
