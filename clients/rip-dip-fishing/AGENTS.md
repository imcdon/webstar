# Agents — Rip Dip Fishing

PHP storefront for **Rip Dip Fishing** (Commerce Township, MI). Square cart/checkout via Webstar `clients/shared/shop/`. Staging under Path A + Client Portal; live domain `ripdipfishing.com` on Webstar cPanel.

## Startup

1. [docs/JAKE-INTAKE.md](docs/JAKE-INTAKE.md) — credentials from Jake
2. [DEPLOY.md](DEPLOY.md) — local / staging / live
3. Webstar [clients/SECURITY-CHECKLIST.md](../SECURITY-CHECKLIST.md) before any commit/push

## Never commit

`includes/shop-config.php`, `data/`, SMTP passwords, Square tokens.

## Shared shop

Upstream: `clients/shared/shop/`. Bootstrap from this client: `dirname(__DIR__, 2) . '/shared/shop/bootstrap.php'`.
