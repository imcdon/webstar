# Client staging sites

**Before every GitHub push:** run [SECURITY-CHECKLIST.md](SECURITY-CHECKLIST.md). Security is the priority.

Staging previews live under `clients/{slug}/` and are deployed with the Webstar site. New clients: copy [`.gitignore.template`](.gitignore.template) to `clients/{slug}/.gitignore`.

**Preview header:** all Path A sites use the shared bar in [`shared/webstar-staging-banner.php`](shared/webstar-staging-banner.php) (Notes dropdown). Each client’s `includes/partials/webstar-staging-banner.php` sets `$webstar_staging_notes` then requires that shared file.

## Independent client repos

Some launched clients live in their own GitHub repo and cPanel deploy (not Path A staging in this monorepo). Portfolio link only: [Examples](../examples.php).

| Client | Live | Repo |
|--------|------|------|
| Metro Detroit Holiday Lighting | https://metrodetroitholidaylighting.com | https://github.com/imcdon/metro-detroit-holiday-lighting |
| DJ's Tackle | https://djstackle.com | https://github.com/imcdon/djstackle |

A local copy under `clients/metro-detroit-holiday-lighting/` may exist for reference; it is gitignored. Do not deploy it from the Webstar monorepo. DJ's Tackle: agents start at [`djstackle/AGENTS.md`](djstackle/AGENTS.md); `clients/djstackle/` is a **dev mirror**, `shared/shop/` is the **upstream** Square module — live deploy is https://github.com/imcdon/djstackle only. Not in Client Portal; add to Examples when ready.

## Superior Ice Adventures — Path A

**Follow [PATH-A.md](PATH-A.md)** for the full checklist.

- **Local:** `http://localhost/webstar-business-solutions/clients/superior-ice-adventures/`
- **Staging:** `https://superior-ice-adventures.webstarbusinessservices.com`
- **Auth:** Browser username/password prompt (HTTP Basic). Use **Client Portal** credentials (server-only / password manager)—do **not** commit live passwords to the repo. Gate is **off** on the future live domain `superioriceadventures.com`.

cPanel (summary):

1. Subdomain `superior-ice-adventures` → document root **`$HOME/superior-ice-adventures.webstarbusinessservices.com`** (not `public_html`).
2. SSL for the subdomain.
3. Deploy the Webstar repo (Update + Deploy). `.cpanel.yml` copies `clients/superior-ice-adventures/` into that document root.

Live client domain `superioriceadventures.com` should use **`$HOME/superioriceadventures.com`**, never a shared `public_html` used by Webstar.

See [DEPLOY.md](../DEPLOY.md) and [portal/README.md](../portal/README.md).

## Gypsie Locs Hair Studio — Path A

- **Local:** `http://localhost/webstar-business-solutions/clients/gypsie-locs-hair-studio/`
- **Staging:** `https://webstarbusinessservices.com/clients/gypsie-locs-hair-studio/`
- **Live:** TBD (owned domain; booking remains GlossGenius until migrated)
- **Auth:** Staging HTTP Basic via Client Portal username `gypsie` (password in password manager — hash only in `library/portal-clients.php`). See [`gypsie-locs-hair-studio/DEPLOY.md`](gypsie-locs-hair-studio/DEPLOY.md).

## DJ's Tackle — independent (Square shop)

Agent entry: [`djstackle/AGENTS.md`](djstackle/AGENTS.md). Live site + deploy: https://github.com/imcdon/djstackle (not Client Portal / not Path A portal workflow). Shared module **upstream** remains [`shared/shop/`](shared/shop/); monorepo [`djstackle/`](djstackle/) is a syncable dev mirror.

## Rip Dip Fishing — Path A + Square shop

- **Local:** `http://localhost/webstar-business-solutions/clients/rip-dip-fishing/`
- **Staging:** `https://webstarbusinessservices.com/clients/rip-dip-fishing/`
- **Live:** `https://ripdipfishing.com` (Webstar cPanel docroot)
- **Auth:** Staging HTTP Basic via Client Portal username `ripdip` (password in password manager — hash only in `library/portal-clients.php`). See [`rip-dip-fishing/DEPLOY.md`](rip-dip-fishing/DEPLOY.md).
- Shared shop upstream: [`shared/shop/`](shared/shop/). Jake intake: [`rip-dip-fishing/docs/JAKE-INTAKE.md`](rip-dip-fishing/docs/JAKE-INTAKE.md).
