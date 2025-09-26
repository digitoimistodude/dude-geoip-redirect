<?php
/**
 * Plugin Name: Dude GeoIP Redirect
 * Plugin URI: https://www.dude.fi
 * Description: Redirects users based on their geographic location using IP address detection.
 * Version 0.1.0
 * Author: Digitoimisto Dude Oy
 * Author URI: https://github.com/digitoimistodude/dude-geoip-redirect
 * Text Domain: dude-geoip-redirect
 * Domain Path: /languages
 *
 * @package dude-geoip-redirect
 */

add_action( 'init', function () {
  if ( is_admin() ) {
    return; // Don't redirect in admin area
  }

  // $country = $_SERVER['COUNTRY_CODE'] ?? 'UNKNOWN';
  // $region  = $_SERVER['REGION_SITE']  ?? 'UNKNOWN';
  // echo "Country: $country\n";
  // echo "Region: $region\n";

  $country = 'FI';
  $region = 'us';

  $current_blog_id = get_current_blog_id();
  $mainsite_id = 1;   // EU site
  $multisite_id = 2;  // US site

  var_dump( $country );
  var_dump( $region );
  var_dump( $current_blog_id );

  // If user has already been redirected manually or previously, skip
  if ( isset( $_COOKIE['geo_preferred_region'] ) ) {
    return;
  }

  // If user is in EU region, redirect to mainsite
  if ( 'eu' === $region && $current_blog_id !== 1 ) {
    setcookie( 'geo_preferred_region', 'eu', time() + 30 * 24 * 60 * 60, '/' );
    wp_redirect( get_home_url( $mainsite_id ) );
    exit;
  }

  // If user is anywhere else than EU, redirect to multisite
  if ( 'eu' !== $region && $current_blog_id === 1 ) {
    setcookie( 'geo_preferred_region', 'us', time() + 30 * 24 * 60 * 60, '/' );
    wp_redirect( get_home_url( $multisite_id ) );
    exit;
  }
} );

// Notification if user is on the "wrong side"
add_action( 'wp_footer', function () {
  if ( is_admin() ) {
    return;
  }

  if ( isset( $_COOKIE['geo_preferred_region'] ) ) {
    $preferred_region = $_COOKIE['geo_preferred_region'];
    $current_blog_id = get_current_blog_id();
    $current_region = ( $current_blog_id === 1 ) ? 'eu' : 'us';

    // Show confirmation dialog if user is on the "wrong" site
    if ( $preferred_region !== $current_region ) {
      echo '<script>
        if (confirm("You are from ' . strtoupper( $preferred_region ) . ' but entering the ' . strtoupper( $current_region ) . ' site now.\\n\\nDo you want to go to your preferred ' . strtoupper( $preferred_region ) . ' site?")) {
          window.location.href = "' . get_home_url( $preferred_region === 'eu' ? 1 : 2 ) . '";
        }
      </script>';
    }
  }
});
