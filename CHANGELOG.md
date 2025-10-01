# Changelog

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