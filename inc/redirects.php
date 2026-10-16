<?php
/**
 * Handles user redirects.
 *
 * @package dude-geoip-redirect
 */

namespace Dude_GeoIP_Redirect;

defined( 'ABSPATH' ) || exit;

/**
 * Set the redirect preference cookie.
 *
 * @param string $value Cookie value.
 * @return void
 */
function set_redirect_cookie( $value = '1' ) {
  $expiry = apply_filters( 'dude_geoip_cookie_expiry', 30 ); // Days
  setcookie( COOKIE_NAME, $value, time() + ( 86400 * $expiry ), '/', '', is_ssl(), true );
}

/**
 * Check if the redirect cookie is set.
 *
 * @return bool True if cookie exists.
 */
function has_redirect_cookie() {
  return isset( $_COOKIE[ COOKIE_NAME ] ); // phpcs:ignore
}

/**
 * Handle geographic redirects for users.
 *
 * @return void
 */
function handle_redirects() {
  if ( is_admin() ) {
    return; // Don't redirect in admin area
  }

  // Don't redirect machine-readable files (robots.txt, llms.txt, .md page versions).
  // They are the same on both sites and the fallback would serve the homepage instead.
  $request_path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ) ?? ''; // phpcs:ignore

  if ( preg_match( '/\.(md|txt)$/i', $request_path ) ) {
    return;
  }

  $user_agent = $_SERVER['HTTP_USER_AGENT'] ?? ''; // phpcs:ignore

  $bots = [
    'googlebot',
    'bingbot',
    'facebookexternalhit',
    'twitterbot',
    'linkedinbot',
    'pinterest',
    'ahrefsbot',
    'gptbot',
    'semrushbot',
    'siteauditbot',
    // AI fetchers and search crawlers
    'claudebot',
    'claude-user',
    'claude-searchbot',
    'chatgpt-user',
    'oai-searchbot',
    'perplexitybot',
    'perplexity-user',
  ];

  foreach ( $bots as $bot ) {
    // $user_agent returns a string like this:
    // Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)
    if ( stripos( $user_agent, $bot ) !== false ) {
      return;
    }
  }

  $current_blog_id = get_current_blog_id();

  // Cookie must be set on the target site, cookies from cross-redirect responses
  // aren't reliably sent with the follow-up request.
  if ( isset( $_GET['_switch_region'] ) ) {
    set_redirect_cookie();
    wp_safe_redirect( remove_query_arg( '_switch_region' ) );
    exit;
  }

  // Check if user has manually chosen the site
  if ( isset( $_GET['set_region'] ) ) { // phpcs:ignore
    $set_region = sanitize_text_field( wp_unslash( $_GET['set_region'] ) ); // phpcs:ignore

    if ( in_array( $set_region, [ 'eu', 'us' ], true ) ) {
      // Set the redirected cookie to prevent the user from being redirected back
      set_redirect_cookie();

      // Redirect to appropriate site
      if ( 'us' === $set_region ) {
        wp_safe_redirect( get_corresponding_url( get_multisite_id() ) ); // US site
      } else {
        wp_safe_redirect( get_corresponding_url( get_mainsite_id() ) ); // EU site
      }
      exit;
    }
  }

  if ( has_redirect_cookie() ) {
    show_location_toast( get_detected_region(), $current_blog_id, get_mainsite_id(), get_multisite_id() );
    return; // Don't auto-redirect if user has a preference cookie
  }

  // No cookie preference - use geographic redirect
  $detected_region = get_detected_region();

  // If region is unknown, don't redirect - let user stay on current site
  if ( 'unknown' === $detected_region ) {
    return;
  }

  if ( 'eu' === $detected_region && $current_blog_id !== get_mainsite_id() ) {
    set_redirect_cookie();
    wp_safe_redirect( get_corresponding_url( get_mainsite_id() ) );
    exit;
  }

  // If user is anywhere else than EU, redirect to multisite
  if ( 'eu' !== $detected_region && $current_blog_id !== get_multisite_id() ) {
    set_redirect_cookie();
    wp_safe_redirect( get_corresponding_url( get_multisite_id() ) );
    exit;
  }
}
