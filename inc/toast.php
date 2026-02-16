<?php
/**
 * Toast PHP.
 *
 * @package dude-geoip-redirect
 */

namespace Dude_GeoIP_Redirect;

defined( 'ABSPATH' ) || exit;

function show_location_toast( $region, $current_blog_id, $mainsite_id, $multisite_id ) {
  $should_show = false;

if ( 'us' === $region && $current_blog_id === $mainsite_id ) {
  add_action( 'wp_footer', __NAMESPACE__ . '\render_us_toast' );
  $should_show = true;
}

if ( 'eu' === $region && $current_blog_id !== $mainsite_id ) {
  add_action( 'wp_footer', __NAMESPACE__ . '\render_eu_toast' );
  $should_show = true;
}

if ( $should_show ) {
  enqueue_toast_assets();
}
} // end show_location_toast

function enqueue_toast_assets() {
  wp_enqueue_style(
    'dude-geoip-toast',
    plugin_dir_url( dirname( __FILE__ ) ) . 'css/style.css',
    [],
    get_plugin_version()
  );

  wp_enqueue_script(
    'dude-geoip-toast',
    plugin_dir_url( dirname( __FILE__ ) ) . 'js/toast.js',
    [],
    get_plugin_version(),
    true
  );
} // end enqueue_toast_assets

function render_us_toast() {
  ?>
  <div id="geoip-toast" class="geoip-toast">
    <div class="geoip-toast-content">
      <span class="geoip-toast-message">
        You're viewing the EU site. <a href="<?php echo esc_url( get_corresponding_url( get_multisite_id() ) ); ?>" class="geoip-toast-link">Switch to the Global site</a>
      </span>
      <button class="geoip-toast-dismiss" aria-label="Dismiss notification">×</button>
    </div>
  </div>
  <?php
} // end render_us_toast

function render_eu_toast() {
  ?>
  <div id="geoip-toast" class="geoip-toast">
    <div class="geoip-toast-content">
      <span class="geoip-toast-message">
        You're viewing the Global site. <a href="<?php echo esc_url( get_corresponding_url( get_mainsite_id() ) ); ?>" class="geoip-toast-link">Switch to the EU site</a>
      </span>
      <button class="geoip-toast-dismiss" aria-label="Dismiss notification">×</button>
    </div>
  </div>
  <?php
} // end render_eu_toast
