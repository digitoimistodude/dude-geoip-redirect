<?php
/**
 * Helper functions for the plugin.
 *
 * @package dude-geoip-redirect
 */

namespace Dude_GeoIP_Redirect;

defined( 'ABSPATH' ) || exit;

function get_plugin_version() {
  return '0.1.0';
}

function get_mainsite_id() {
  return 1; // EU site
} // end get_mainsite_id

function get_multisite_id() {
  return 2; // US site
} // end get_multisite_id

function get_detected_region() {
  // DEVELOPMENT MOCK (since Cloudflare or GeoIP module isnt configured in dev):
  if ( 'development' === getenv( 'WP_ENV' ) ) {
    return 'us';
  }

  // PRODUCTION: Try Cloudflare first, fallback to to server GeoIP
  $cloudflare_country_header = $_SERVER['HTTP_CF_IPCOUNTRY'] ?? ''; // phpcs:ignore

  if ( ! empty( $cloudflare_country_header ) ) {
    var_dump( 'Cloudflare reading the region' );
    // Cloudflare detected country - use it
    $eu_countries = [
      'AT', 'BE', 'BG', 'HR', 'CY', 'CZ', 'DK', 'EE', 'FI', 'FR', // phpcs:ignore
      'DE', 'GR', 'HU', 'IE', 'IT', 'LV', 'LT', 'LU', 'MT', 'NL', // phpcs:ignore
      'PL', 'PT', 'RO', 'SK', 'SI', 'ES', 'SE'                    // phpcs:ignore
    ];
    $region = in_array( $cloudflare_country_header, $eu_countries ) ? 'eu' : 'us';
    var_dump( $region );
    return $region;
  }

  // Fallback to server-level GeoIP
  $region  = $_SERVER['REGION_SITE']  ?? 'UNKNOWN'; // phpcs:ignore
  var_dump( 'GeoIP module reading the region' );
  var_dump( $region );
  return $region;
}
