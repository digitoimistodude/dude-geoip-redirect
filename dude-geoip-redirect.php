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

define( 'DUDE_GEOIP_REDIRECT_VERSION', '0.1.0' );

/**
 * Note: Run somewhere else if Rank Math for example breaks if this is ran too early?
 */
add_action( 'template_redirect', function () {
  if ( is_admin() ) {
    return; // Don't redirect in admin area
  }

  $current_blog_id = get_current_blog_id();
  $mainsite_id = 1;   // EU site
  $multisite_id = 2;  // US site

  $country = 'FI'; // Mock for dev
  $region = 'us';  // Mock for dev

  // Check if user has manually chosen the site
  if ( isset( $_GET['set_region'] ) && in_array( $_GET['set_region'], [ 'eu', 'us' ] ) ) {
    $region = $_GET['set_region']; // phpcs:ignore

    // Set cookie for 30 days
    setcookie( 'geo_preferred_region', $region, time() + ( 86400 * 30 ), '/' );

    // Redirect to appropriate site
    if ( 'us' === $region ) {
        wp_redirect( get_home_url( $multisite_id ) ); // US site
    } else {
        wp_redirect( get_home_url( $mainsite_id ) ); // EU site
    }
    exit;
  }

  // Check if user has a saved preference
  if ( isset( $_COOKIE['geo_preferred_region'] ) ) {
    $preferred_region = $_COOKIE['geo_preferred_region']; // phpcs:ignore

    // Redirect based on saved preference
    if ( 'us' === $preferred_region && $current_blog_id !== $multisite_id ) {
      wp_redirect( get_home_url( $multisite_id ) );
      exit;
    }

    if ( 'eu' === $preferred_region && $current_blog_id !== $mainsite_id ) {
      wp_redirect( get_home_url( $mainsite_id ) );
      exit;
    }

    // User is already on their preferred site
    return;
  }

  // No cookie preference - use geographic redirect
  if ( 'eu' === $region && $current_blog_id !== $mainsite_id ) {
    wp_redirect( get_home_url( $mainsite_id ) );
    exit;
  }

  // If user is anywhere else than EU, redirect to multisite
  if ( 'eu' !== $region && $current_blog_id === $mainsite_id ) {
    wp_redirect( get_home_url( $multisite_id ) );
    exit;
  }
});
