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
  return 'us'; // Mock for dev, replace with following in prod:
  // $country = $_SERVER['COUNTRY_CODE'] ?? 'UNKNOWN';
  // $region  = $_SERVER['REGION_SITE']  ?? 'UNKNOWN';
}
