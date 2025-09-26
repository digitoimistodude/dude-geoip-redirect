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

$country = $_SERVER['COUNTRY_CODE'] ?? 'UNKNOWN';
$region  = $_SERVER['REGION_SITE']  ?? 'UNKNOWN';
echo "Country: $country\n";
echo "Region: $region\n";
