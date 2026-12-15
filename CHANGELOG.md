# Changelog

### 1.6.0: 2026-12-15
* Add updates through Plugin Update Checker, Ref: DEV-3437

### 1.5.7: 2026-12-15
* Add release workflow for plugin zip, Ref: DEV-3435

### 1.5.6: 2026-12-15
* Add GPL-3.0 license file, Ref: UP-1017
* Remove REST endpoint from 1.5.4 changelog, Ref: UP-1017
* Update README to match current code, Ref: UP-1017

### 1.5.5: 2026-10-16
* Add AI fetchers to redirect exclusion list, Ref: UP-964
* Skip redirects for .md and .txt requests, Ref: UP-964
* Document skipped requests in README, Ref: UP-964

### 1.5.4: 2026-04-28
* Fix region toggle to set cookie on target site, resolving first-click redirect issue, Ref: UP-732

### 1.5.3: 2026-04-27
* Add siteauditbot to redirect exclusion list, which is semrush real user agent name Ref: UP-730

### 1.5.2: 2026-03-31
* Add semrushbot to redirect exclusion list

### 1.5.1: 2026-03-11
* Fix GeoIP redirect to preserve the user's intended page when redirecting between EU and global sites

### 1.5.0: 2026-02-16

* Add `get_corresponding_url()` helper to resolve matching posts across sites using `_sync_source_post_id` meta
* Region toggle and toast switcher now link to the corresponding post on the other site instead of the homepage
* Manual region switch (`?set_region`) now redirects to the corresponding post instead of the homepage

### 1.4.1: 2026-02-12

* Skip GeoIP redirects for search engine crawlers and known bots to preserve SEO indexing and hreflang signals

### 1.4.0: 2026-02-04

* Remove Cloudflare header detection, use Nginx GeoIP module exclusively
* Remove `get_eu_countries()` function (EU mapping now handled by Nginx)
* Remove `dude_geoip_eu_countries` filter (no longer applicable)

### 1.3.0: 2026-02-02

* Add multisite requirement check with admin notice for single-site installs
* Add filter `dude_geoip_mainsite_id` to customize EU site ID
* Add filter `dude_geoip_multisite_id` to customize US site ID
* Add filter `dude_geoip_eu_countries` to customize EU country list
* Add filter `dude_geoip_dev_region` to customize development mode region
* Add filter `dude_geoip_cookie_expiry` to customize cookie lifetime
* Add proper error handling for unknown regions (no redirect when detection fails)
* Rename cookie from generic 'redirected' to 'geoip_redirected'
* Add input sanitization with sanitize_text_field() and wp_unslash()
* Change wp_redirect() to wp_safe_redirect() for security
* Add strict comparison to in_array() calls
* Add helper functions set_redirect_cookie() and has_redirect_cookie()
* Add plugin header requirements (WordPress 6.8.0+, PHP 8.3, Network: true)

### 1.2.0: 2025-10-06
* Simplify sessionStorage key from 'geoip-toast-dismissed' to 'toast-dismissed'
* Add return statement comment in helpers.php for production setup clarity
* Add automatic environment-based region detection (development uses mock, staging/production use real detection)
* Implement dual GeoIP detection: Cloudflare headers (primary) with server GeoIP module fallback
* Add complete 27-country EU list for accurate region classification

### 1.1.0: 2025-10-02

* Add toast notification system to inform users when they're on the wrong regional site
* Implement sessionStorage-based dismissal tracking for toast notifications
* Add separate toast messages for US users on EU site and EU users on US site
* Create plugin architecture with separate files for redirects, toast, and helpers
* Add CSS styling with for toast
* Add helper functions for site IDs and region detection
* Add asset enqueuing for CSS and JavaScript files
* Add manual region switching functionality via toast links


### 1.0.0: 2025-10-01

* Implement geographic IP-based redirect functionality
* Add manual region selection via URL parameter (`?set_region=eu` or `?set_region=us`)
* Add persistent user preference storage using cookies (30-day expiration)
* Add admin area protection to prevent redirects in WordPress admin
* Support for WordPress multisite with EU (site ID 1) and US (site ID 2) configurations
* Add automatic redirect logic based on user's geographic region
* Implement fallback redirect for non-EU users to US site
* Add development mode with mock country/region detection

### 0.1.0: 2025-09-26

* Release plugin
* Set the plugin base files