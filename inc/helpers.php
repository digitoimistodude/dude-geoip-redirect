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
  return '1.5.3';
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

/**
 * Get the corresponding post URL on the target site.
 *
 * Uses _sync_source_post_id meta from the content sync plugin
 * to resolve the matching post across sites. Falls back to
 * the target site home URL if no match is found.
 *
 * @param int $target_site_id The site ID to find the corresponding post on.
 * @return string Permalink of the corresponding post, or the target site home URL.
 */
function get_corresponding_url( $target_site_id ) {
  $current_site_id = get_current_blog_id();
  $mainsite_id = get_mainsite_id();
  $current_post_id = get_queried_object_id();

  // If not viewing a singular post/page, return the target site home URL
  if ( ! is_singular() || ! $current_post_id ) {
    return get_home_url( $target_site_id );
  }

  // On EU site (main), switch to Global to find the post on Global site
  // that has _sync_source_post_id meta.
  if ( $current_site_id === $mainsite_id ) {
    $post_type = get_post_type( $current_post_id ) ?: 'any';
    switch_to_blog( $target_site_id );

    $query = new \WP_Query( [
      'post_type'      => $post_type,
      'post_status'    => 'publish',
      'meta_key'       => '_sync_source_post_id',
      'meta_value'     => $current_post_id,
      'posts_per_page' => 1,
      'fields'         => 'ids',
    ] );

    $url = ! empty( $query->posts ) ? get_permalink( reset( $query->posts ) ) : home_url();
    restore_current_blog();
    return $url;
  }

  // On Global site, read _sync_source_post_id from current post,
  // switch to main site and get the permalink.
  $source_post_id = get_post_meta( $current_post_id, '_sync_source_post_id', true );

  if ( $source_post_id ) {
    switch_to_blog( $target_site_id );
    $url = get_permalink( $source_post_id );
    restore_current_blog();

    // Verify the permalink
    if ( $url ) {
      return $url;
    }
  }

  // Fallback
  return get_home_url( $target_site_id );
}
