<?php
/**
 * REST endpoint for language toggle
 *
 * @package dude-geoip-redirect
 */

use function Dude_GeoIP_Redirect\set_redirect_cookie;

add_action( 'rest_api_init', function () {
  register_rest_route( 'dude-geoip/v1', '/set-region', [
    'methods'             => \WP_REST_Server::CREATABLE,
    'callback'            => __NAMESPACE__ . '\rest_set_region',
    'permission_callback' => '__return_true',
    'args'                => [
      'region' => [
        'required'          => true,
        'sanitize_callback' => 'sanitize_text_field',
        'validate_callback' => fn( $v ) => in_array( $v, [ 'eu', 'us' ], true ),
      ],
    ],
  ] );
} );

function rest_set_region( \WP_REST_Request $request ) {
  set_redirect_cookie();
  return new \WP_REST_Response( [ 'success' => true ], 200 );
}
