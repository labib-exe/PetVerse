# PetVerse Deployment Checklist

## Pre-Deployment

- [ ] All CI checks pass (PHPCS, PHPStan, PHPUnit, asset build)
- [ ] `WP_DEBUG` is set to `false` in `wp-config.php`
- [ ] `WP_DEBUG_DISPLAY` is set to `false`
- [ ] `WP_DEBUG_LOG` is set to `false` (or redirected to a secure log path)
- [ ] `wp-config.php` has unique, randomly generated salts (use https://api.wordpress.org/secret-key/1.1/salt/)
- [ ] `wp-config.php` defines `DISALLOW_FILE_EDIT true`
- [ ] SSL certificate is installed and HTTPS is enforced
- [ ] Database credentials use a dedicated, least-privilege MySQL user
- [ ] `.htaccess` or Nginx rules deny direct access to `wp-config.php`, `xmlrpc.php`, `/wp-content/uploads/*.php`

## Environment

- [ ] PHP version is 8.3.x on the server
- [ ] MySQL version is 8.0+ with `utf8mb4` charset
- [ ] OPcache is enabled with recommended settings
- [ ] Redis (or Memcached) object cache is configured
- [ ] Cron is set to a system cron, not WordPress WP-Cron
- [ ] `upload_max_filesize` and `post_max_size` are set to at least 64 MB

## WordPress Core

- [ ] WordPress is on the latest stable release
- [ ] WooCommerce is on the latest stable release
- [ ] All plugins are updated
- [ ] No inactive plugins remain installed
- [ ] HPOS (High-Performance Order Storage) is enabled in WooCommerce settings
- [ ] WooCommerce shipping zones and rates are configured
- [ ] WooCommerce tax settings are configured for Bangladesh
- [ ] Payment gateways (bKash, Nagad, SSL Commerz, Stripe) are configured with live API keys

## Theme

- [ ] PetVerse theme is the active theme
- [ ] `style.css` header has the correct Version field matching `PETVERSE_VERSION`
- [ ] Primary navigation menu is assigned in Appearance → Menus
- [ ] Footer navigation menu is assigned
- [ ] All WooCommerce pages (Cart, Checkout, My Account, Shop) are assigned in WooCommerce → Settings → Advanced

## Performance

- [ ] WP Rocket (or LiteSpeed Cache / W3 Total Cache) is installed and configured
- [ ] Redis object cache `object-cache.php` drop-in is in `/wp-content/`
- [ ] CDN is configured (Cloudflare or BunnyCDN) for static assets
- [ ] Image optimisation plugin is active (Imagify / ShortPixel / Smush)
- [ ] All product images are served as WebP
- [ ] `loading="lazy"` is confirmed on below-the-fold images
- [ ] Critical CSS is inlined for the home page
- [ ] Google Fonts are self-hosted or use `display=swap`
- [ ] Lighthouse score ≥ 90 on Performance, Accessibility, Best Practices, SEO

## Security

- [ ] Wordfence or Solid Security (iThemes) plugin is installed and hardened
- [ ] XML-RPC is disabled (`/wp-json/` REST API is whitelisted for WooCommerce)
- [ ] Login URL is changed or protected with 2FA
- [ ] File permissions: directories 755, files 644, `wp-config.php` 400
- [ ] `PETVERSE_VERSION` constant is not exposed in public HTML
- [ ] HTTP security headers are set: `Content-Security-Policy`, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`
- [ ] HSTS is enabled at the server level

## SEO

- [ ] Rank Math SEO or Yoast SEO is configured
- [ ] XML sitemap is submitted to Google Search Console
- [ ] `robots.txt` is configured (allow shop, disallow `/wp-admin/`, `/wp-includes/`, `/xmlrpc.php`)
- [ ] Each key page has a unique `<title>` and `<meta name="description">`
- [ ] Open Graph and Twitter Card meta tags are present
- [ ] Schema.org JSON-LD is present on the home page (Organization) and product pages (Product)
- [ ] Breadcrumbs are enabled on WooCommerce pages

## Accessibility

- [ ] Skip-to-content link is visible on keyboard focus
- [ ] All interactive elements have accessible labels
- [ ] Colour contrast ratio meets WCAG 2.2 AA (≥ 4.5:1 for body text, ≥ 3:1 for large text)
- [ ] All images have meaningful `alt` attributes
- [ ] Forms have associated `<label>` elements
- [ ] Tab order is logical across all pages
- [ ] No keyboard traps exist

## Backups

- [ ] Automated daily database backup is configured (UpdraftPlus / ManageWP)
- [ ] Weekly full-site backup (files + DB) is stored off-site (S3 / Google Drive)
- [ ] Backup restore procedure has been tested

## Post-Deployment

- [ ] Flush WordPress and server cache after deployment
- [ ] Run `wp cache flush` via WP-CLI
- [ ] Verify all WooCommerce email notifications are sending correctly (use WP Mail SMTP)
- [ ] Place a test order end-to-end through the live checkout
- [ ] Confirm analytics (Google Analytics 4 / Facebook Pixel) are firing
- [ ] Monitor error logs for 24 hours after go-live
