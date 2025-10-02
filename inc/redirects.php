<?php
/**
 * Handles user redirects.
 *
 * @package dude-geoip-redirect
 */

namespace Dude_GeoIP_Redirect;

defined( 'ABSPATH' ) || exit;

function handle_redirects() {
  if ( is_admin() ) {
    return; // Don't redirect in admin area
  }

  $current_blog_id = get_current_blog_id();

  // Check if user has manually chosen the site
  if ( isset( $_GET['set_region'] ) && in_array( $_GET['set_region'], [ 'eu', 'us' ], true ) ) {
    $set_region = $_GET['set_region']; // phpcs:ignore

    // Set the redirected cookie to prevent the user from being redirected back the first time
    setcookie( 'redirected', '1', time() + ( 86400 * 30 ), '/', '', is_ssl(), true );

    // Redirect to appropriate site
    if ( 'us' === $set_region ) {
        wp_redirect( get_home_url( get_multisite_id() ) ); // US site
    } else {
        wp_redirect( get_home_url( get_mainsite_id() ) ); // EU site
    }
    exit;
  }

  if ( isset( $_COOKIE['redirected'] ) ) {
    show_location_toast( get_detected_region(), $current_blog_id, get_mainsite_id(), get_multisite_id() );
  }

  // No cookie preference - use geographic redirect
  if ( ! isset( $_COOKIE['redirected'] ) ) {
    if ( 'eu' === get_detected_region() && $current_blog_id !== get_mainsite_id() ) {
      wp_redirect( get_home_url( get_mainsite_id() ) );
      setcookie( 'redirected', '1', time() + ( 86400 * 30 ), '/', '', is_ssl(), true );
      exit;
    }

    // If user is anywhere else than EU, redirect to multisite
    if ( 'eu' !== get_detected_region() && $current_blog_id !== get_multisite_id() ) {
      wp_redirect( get_home_url( get_multisite_id() ) );
      setcookie( 'redirected', '1', time() + ( 86400 * 30 ), '/', '', is_ssl(), true );
      exit;
    }
  }
}
