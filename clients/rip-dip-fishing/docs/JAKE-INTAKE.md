# Rip Dip Fishing — intake checklist (Jake)

Send secrets via a **password manager share** or one-time link. Do not email API tokens or app passwords in plain text.

## Secure sends

### Square (your seller account)

- [ ] Team invite for Ian (Admin or Items + Orders + Payments + Settings), **or** paste credentials once
- [ ] Developer app at [developer.squareup.com](https://developer.squareup.com)
- [ ] **Sandbox:** Application ID, access token, location ID
- [ ] **Production:** Application ID (`sq0idp-…`), access token, location ID
- [ ] Webhooks (after live HTTPS): `payment.updated`, `inventory.count.updated`, `catalog.version.updated` → `https://ripdipfishing.com/square-webhook.php` — paste **signature key**
- [ ] Michigan sales tax in Catalog (name must match site config, e.g. “Michigan Sales Tax”)
- [ ] Bank / payouts verified on Square (Jake confirms; no credentials needed)
- [ ] Optional: Gift Cards enabled + eGift purchase URL; launch coupon/discount names

### Email (Gmail)

- [ ] Primary Gmail for site + order alerts
- [ ] 2-Step Verification on
- [ ] **App password** named “Rip Dip website SMTP” (16 characters)
- [ ] Extra emails to CC on new orders / contact
- [ ] From-address preference: Gmail only vs `noreply@ripdipfishing.com` later

### Domain

- [ ] Registrar access (or confirm DNS already on Webstar) to point `ripdipfishing.com` / `www` to Webstar cPanel

## Store content (v1 — three products only)

- [ ] Legal business name (as on Square)
- [ ] Public address / pickup wording (Commerce Twp)
- [ ] Confirm phone: 248-904-9289
- [ ] Logo (transparent or black background), favicon
- [ ] For each SKU — **Jigging Minnow**, **Diamond Tail Worm**, **FFS bait**:
  - prices, color variants, stock
  - media when ready: featured, cutout (no BG), angle, video, rigging, catch
- [ ] Flat shipping rate + free-shipping threshold (or none)
- [ ] Pickup yes/no and label text

## Can wait until after staging

- Pro staff names/photos, dealership list, real FAQ/about copy
- Full Ecwid catalog export (store 84739518) — not required for v1 three-SKU launch

## What Webstar sets up for you

- Staging: `https://webstarbusinessservices.com/clients/rip-dip-fishing/` (Client Portal login)
- Live: `ripdipfishing.com` on Webstar cPanel
- Shop admin password (and optional 2FA) for `/admin/` orders
