# Rip Dip Fishing — production cutover checklist

Complete after Jake intake ([JAKE-INTAKE.md](JAKE-INTAKE.md)) and staging sign-off.

## Blockers (server-only — not in git)

1. [ ] Live `includes/shop-config.php` with **production** Square Application ID, access token, location ID, `square_environment=production`
2. [ ] Webhooks on production app → `https://ripdipfishing.com/square-webhook.php` + signature key in config
3. [ ] Gmail SMTP app password in `smtp` block
4. [ ] `site_url` = `https://ripdipfishing.com`
5. [ ] `order_print_hmac_secret` set; admin password rotated from default
6. [ ] Apple Pay association file under `.well-known/` (optional day-one)

## Hosting / DNS (Webstar cPanel)

1. [ ] Addon domain / docroot for `ripdipfishing.com` pointing at this PHP tree (or sync from monorepo deploy)
2. [ ] SSL active for apex + www
3. [ ] DNS A/CNAME at registrar pointed to Webstar
4. [ ] Cron: hourly `abandoned-carts.php`

## Smoke

1. [ ] `php bin/production-ready-check.php` on server
2. [ ] `php bin/sync-catalog.php` (three SKUs)
3. [ ] Sandbox/demo order path verified earlier; then **one live micro-order + refund**
4. [ ] Contact form email arrives
5. [ ] Admin `/admin/` → orders list works
6. [ ] Disable Ecwid Instant Site / redirect old URLs if needed

Until the checklist above is done, staging remains the working preview under Client Portal user `ripdip`.
