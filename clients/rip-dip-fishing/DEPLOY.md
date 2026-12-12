# Rip Dip Fishing — deploy

**Local:** http://localhost/webstar-business-solutions/clients/rip-dip-fishing/  
**Staging (Path A):** https://webstarbusinessservices.com/clients/rip-dip-fishing/  
**Live:** https://ripdipfishing.com (Webstar cPanel document root)

Jake intake checklist: [docs/JAKE-INTAKE.md](docs/JAKE-INTAKE.md)

## One-time setup

1. Copy `includes/shop-config.example.php` → `includes/shop-config.php` (gitignored).
2. Create a [Square Developer](https://developer.squareup.com/) app on Jake’s seller account:
   - Application ID → `square_application_id`
   - Access token → `square_token`
   - Location ID → `square_location_id`
   - Set `square_environment` to `sandbox` while testing
3. Seed catalog (three products only):
   - **Without Square yet:** `php bin/seed-local.php`
   - **With Square:** `php ../shared/shop/bin/seed-sandbox.php --replace` then `php bin/sync-catalog.php`
4. Webhooks: `payment.updated`, `inventory.count.updated`, `catalog.version.updated` → notification URL matching `square_webhook_notification_url`. Paste signature key.
5. SMTP in `shop-config.php` (Gmail app password) for order + contact emails. Set `order_print_hmac_secret` via `php bin/generate-order-print-secret.php`.
6. Optional admin 2FA: `php bin/setup-admin-2fa.php`
7. cPanel cron (hourly): `php $HOME/.../clients/rip-dip-fishing/bin/abandoned-carts.php`
8. Apple Pay (production HTTPS): Developer Console → add `ripdipfishing.com` → save association under `.well-known/`

## Site map (v1)

Home · Jigging Minnow · Diamond Tail Worm · FFS bait · About · Dealerships · Pro staff · FAQ · Contact · Admin orders  
**No `/shop/` index** (301 to home). Cart + checkout remain.

Product media: six slots (featured, cutout, angle, video, rigging, catch) with black placeholders until assets are in `assets/img/products/{slug}/`. Convert camera originals (JPEG/PNG/TIFF/HEIC) with the local pipeline in [`_raw/README.md`](_raw/README.md) (`npm run media:images`).

## Deploy via Webstar monorepo

1. Push to `main` on the Webstar repo.
2. cPanel → Git → Update + Deploy (`.cpanel.yml` creates `clients/rip-dip-fishing`).
3. On the server, ensure `includes/shop-config.php` exists (never deploy secrets from git).
4. Staging is HTTP Basic gated via Client Portal user `ripdip` (password in password manager).

## Production cutover (ripdipfishing.com on Webstar cPanel)

Run `php bin/production-ready-check.php` anytime.

1. Create cPanel addon / document root for `ripdipfishing.com` pointing at this site tree (or synced copy).
2. Live `includes/shop-config.php`:
   - `square_environment` = `production`
   - Production Application ID, access token, location ID
   - `site_url` = `https://ripdipfishing.com`
   - Production webhook signature key
   - Gmail SMTP
3. Webhooks → `https://ripdipfishing.com/square-webhook.php`
4. DNS: point apex + www to Webstar hosting.
5. `php bin/sync-catalog.php` against production catalog (seed only if empty).
6. Change `admin_password_hash`; rotate staging password after handoff.
7. Place one small real card order, confirm Dashboard + email + stock, then refund.
8. Portal: client user `ripdip` in `library/portal-clients.php`.

## Demo mode

If `square_token` is `REPLACE_ME`, checkout creates a local demo payment (no Square charge).
