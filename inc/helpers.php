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
const COOKIE_NAME = 'dude_geoip_redirected';

function get_plugin_version() {
  return '0.1.0';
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
 * Get the list of EU country codes.
 *
 * @return array Array of ISO 3166-1 alpha-2 country codes.
 */
function get_eu_countries() {
  $eu_countries = [
    'AT', 'BE', 'BG', 'HR', 'CY', 'CZ', 'DK', 'EE', 'FI', 'FR',
    'DE', 'GR', 'HU', 'IE', 'IT', 'LV', 'LT', 'LU', 'MT', 'NL',
    'PL', 'PT', 'RO', 'SK', 'SI', 'ES', 'SE',
  ];

  return apply_filters( 'dude_geoip_eu_countries', $eu_countries );
} // end get_eu_countries

/**
 * Detect the user's region based on IP geolocation.
 *
 * Detection order:
 * 1. Development mode mock
 * 2. Cloudflare CF-IPCountry header
 * 3. Server GeoIP module (REGION_SITE)
 *
 * @return string 'eu', 'us', or 'unknown' if detection fails.
 */
function get_detected_region() {
  // DEVELOPMENT MOCK (since Cloudflare or GeoIP module isnt configured in dev):
  if ( 'development' === getenv( 'WP_ENV' ) ) {
    return apply_filters( 'dude_geoip_dev_region', 'us' );
  }

  // PRODUCTION: Try Cloudflare first, fallback to server GeoIP
  $cloudflare_country_header = isset( $_SERVER['HTTP_CF_IPCOUNTRY'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_CF_IPCOUNTRY'] ) ) : ''; // phpcs:ignore

  if ( ! empty( $cloudflare_country_header ) ) {
    $eu_countries = get_eu_countries();
    $region = in_array( $cloudflare_country_header, $eu_countries, true ) ? 'eu' : 'us';
    return $region;
  }

  // Fallback to server-level GeoIP
  $server_region = isset( $_SERVER['REGION_SITE'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REGION_SITE'] ) ) : ''; // phpcs:ignore

  if ( empty( $server_region ) || 'UNKNOWN' === strtoupper( $server_region ) ) {
    return 'unknown';
  }

  // Normalize server region to our format
  $server_region = strtolower( $server_region );
  if ( in_array( $server_region, [ 'eu', 'us' ], true ) ) {
    return $server_region;
  }

  return 'unknown';
}
