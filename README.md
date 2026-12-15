# Dude GeoIP Redirect

A WordPress multisite plugin that automatically redirects users to the appropriate regional site based on their geographic location using IP address detection. Features a toast notification system for manual region switching.

## Features

- **Automatic geographic redirect** - Redirects users to the appropriate regional site based on their IP address location (EU / outside EU)
- **Persistent user preferences** - Remembers user's site choice for 30 days using secure cookies
- **Toast notification** - Shows non-intrusive notification when users are on the "wrong" regional site
- **Cross-site post linking** - Region toggle and toast link to the corresponding post on the other site using content sync meta
- **Manual region switching** - Allows users to manually override automatic detection via URL parameters
- **Admin protection** - Prevents redirects in WordPress admin area
- **Crawler exclusion** - Skips redirects for search engine crawlers, SEO tools and AI fetchers, so every regional site can be indexed
- **Machine-readable files** - Never redirects `.md` and `.txt` requests (robots.txt, llms.txt, Markdown page versions)

## Requirements

- Developed and tested on WordPress 6.8.0
- WordPress Multisite enabled
- Developed on PHP 8.3
- Server-side GeoIP detection (tested with MaxMind)

## Installation

1. Download or clone the plugin into your WordPress plugins directory:
   ```bash
   cd /path/to/wordpress/content/plugins/
   git clone https://github.com/digitoimistodude/dude-geoip-redirect.git
   ```

2. Network activate the plugin from the WordPress Network Admin:
   - Go to **Network Admin** → **Plugins**
   - Find "Dude GeoIP Redirect"
   - Click **Network Activate**

3. Configure your GeoIP detection (see Configuration section below)

## Updates

WordPress shows new versions on the Plugins page and installs them like any other plugin update. The updates come from this repository's releases, through Dude's update server.

If you maintain your own fork, remove the `PucFactory::buildUpdateChecker()` call from `dude-geoip-redirect.php` or point it to your own update server. Otherwise an update replaces your changes with this version.

## Configuration

### Site IDs

By default, the plugin is configured for a two-site multisite installation:

- **Site ID 1**: EU/Main site
- **Site ID 2**: US/Global site

Change the IDs with filters:

```php
add_filter( 'dude_geoip_mainsite_id', function() {
  return 1; // Your EU site ID
} );

add_filter( 'dude_geoip_multisite_id', function() {
  return 3; // Your US site ID
} );
```

### GeoIP Detection

The plugin reads the visitor's region from `$_SERVER['REGION_SITE']`. Your web server has to set it to `eu` or `us`, for example with Nginx and a MaxMind database:

```nginx
# $region_site is a variable from your own GeoIP setup
fastcgi_param REGION_SITE $region_site;
```

If the value is missing or anything else, the region is `unknown` and the visitor isn't redirected.

### Local development

When the `WP_ENV` environment variable is `development`, the server value is ignored and the region is always `eu`. Use a filter to test the other region:

```php
add_filter( 'dude_geoip_dev_region', function() {
  return 'us';
} );
```

### Filters

| Filter | Default | Purpose |
|--------|---------|---------|
| `dude_geoip_mainsite_id` | `1` | EU site ID |
| `dude_geoip_multisite_id` | `2` | US site ID |
| `dude_geoip_dev_region` | `eu` | Region used when `WP_ENV` is `development` |
| `dude_geoip_cookie_expiry` | `30` | Cookie lifetime in days |

## How it works

### Redirect logic

0. **Skipped requests** (no redirect, no cookie):
   - Admin area
   - Paths ending in `.md` or `.txt`
   - User agents on the bot list in `inc/redirects.php` (e.g. Googlebot, GPTBot, ClaudeBot, PerplexityBot)

1. **First visit (no cookie)**:
   - Plugin detects user's geographic region via IP
   - Redirects EU users to Site ID 1 (EU site)
   - Redirects non-EU users to Site ID 2 (US site)
   - Sets a 30-day cookie when the user is redirected
   - Does nothing if the region is unknown

2. **Subsequent visits (cookie exists)**:
   - No automatic redirect occurs
   - If user is on the "wrong" site, shows toast notification
   - User can switch sites via toast link

3. **Manual override**:
   - User can force site selection via URL: `?set_region=eu` or `?set_region=us`
   - This sets a persistent cookie and redirects immediately
   - Prevents redirect loop when user first enters the correct site and uses the "EU/US" toggle to navigate to the other site. Without setting the cookie here, user would get redirected back to their original site once to set the cookie

### Toast notification system

The plugin shows a dismissible toast notification at the bottom of the page when:

- A non-EU user is viewing the EU site
- An EU user is viewing the US site

**Toast features:**
- Stays hidden for the rest of the session once dismissed or clicked (uses sessionStorage)
- Can be dismissed with the × button
- Provides a direct link to switch to the appropriate site

## Usage examples

### Manual region switching

Add these links to your site navigation or footer:

```php
<?php if ( defined( 'DUDE_GEOIP_REDIRECT_VERSION' ) ) : ?>
  <div class="region-toggle">
    <a href="?set_region=eu">EU</a>
    <a href="?set_region=us">US</a>
  </div>
<?php endif; ?>
```

### Check current region in templates

```php
<?php
use function Dude_GeoIP_Redirect\get_detected_region;

$region = get_detected_region();

if ( 'eu' === $region ) {
  echo 'You are viewing from Europe';
} elseif ( 'us' === $region ) {
  echo 'You are viewing from outside Europe';
}
?>
```

### Get site URLs

```php
<?php
use function Dude_GeoIP_Redirect\{get_mainsite_id, get_multisite_id};

$eu_url = get_home_url( get_mainsite_id() );
$us_url = get_home_url( get_multisite_id() );
?>
```

## File structure

```
dude-geoip-redirect/
├── css/
│   └── style.css              # Toast notification styles
├── inc/
│   ├── helpers.php            # Helper functions (site IDs, region detection)
│   ├── redirects.php          # Core redirect logic
│   └── toast.php              # Toast notification rendering
├── js/
│   └── toast.js               # Toast interaction handling
├── plugin-update-checker/     # Update checker library (MIT license)
├── CHANGELOG.md               # Version history
├── composer.json              # Dependency management
├── dude-geoip-redirect.php    # Main plugin file
├── LICENSE                    # GPL-3.0 license
├── phpcs.xml                  # Code standards configuration
└── README.md                  # This file
```

## Cookies & privacy

The plugin sets the following cookies:

| Cookie Name | Purpose | Duration | Attributes |
|-------------|---------|----------|------------|
| `geoip_redirected` | Stores user's site preference | 30 days | HttpOnly, Secure (on HTTPS) |

**GDPR compliance note**: These cookies are functional cookies necessary for site operation. You may need to document this in your privacy policy.

## Development

### Testing

**Test automatic redirects:**
1. Clear cookies and browser cache
2. Use a VPN to change your apparent location, or the `dude_geoip_dev_region` filter in local development
3. Visit the opposite regional site

**Test manual override:**
1. Add `?set_region=eu` or `?set_region=us` to any URL
2. Verify redirect and cookie creation

**Test toast notifications:**
1. Set cookie manually: `document.cookie="geoip_redirected=1; max-age=2592000; path=/"`
2. Visit the opposite regional site
3. Verify toast appears and can be dismissed

## Troubleshooting

### Redirects not working

1. **Check if plugin is network activated**
2. **Clear cookies**: Delete the `geoip_redirected` cookie
3. **Check the server variable**: Ensure `$_SERVER['REGION_SITE']` is `eu` or `us`
4. **Check `WP_ENV`**: In `development` the region is always `eu` unless filtered

### Toast not appearing

1. **Clear sessionStorage**: `sessionStorage.removeItem('toast-dismissed')`
2. **Check console for JS errors**
3. **Verify cookie exists**: Check browser DevTools → Application → Cookies
4. **Ensure assets are loading**: Check Network tab for `style.css` and `toast.js`

### Redirect loops

1. **Check site IDs**: Ensure the `dude_geoip_mainsite_id` and `dude_geoip_multisite_id` filters return the correct IDs
2. **Verify region detection**: Make sure `get_detected_region()` returns the region you expect
3. **Check for conflicting plugins**: Disable other redirect plugins temporarily

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for version history.

---

**Note**: This plugin is specifically designed for multisite installations with regional site variants. For single-site installations or different use cases, modifications may be required.