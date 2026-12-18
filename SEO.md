# SEO keyword map & ops

**Agents:** invariants in [docs/agent/CORE.md](docs/agent/CORE.md); router in [docs/AGENT-INDEX.md](docs/AGENT-INDEX.md).

One winning URL per head term. Do not retarget losers to compete for the same primary phrase.

Content rewrites: editorial rules in [docs/CONTENT-SEO.md](docs/CONTENT-SEO.md); Phase 0 inventory in [docs/content-revamp/](docs/content-revamp/).

## Keyword map

| Intent | Winning URL | Notes / losers |
|--------|-------------|----------------|
| Brand / general Metro Detroit home | `/` | Title/H1 emphasize Metro Detroit web design & marketing. Keep “affordable” light; do not lead with statewide “affordable website design.” |
| Affordable website design **Michigan** | `/affordable-website-design-michigan/` | Owns the statewide affordability intent. |
| Web design **Metro Detroit** (services) | `/web-design-services-metro-detroit/` | Services-focused landing; distinct from Home. |
| Web design **Detroit** (city) | `/web-design-services-detroit/` | City-specific only. |
| Oakland County | `/web-design-services-oakland-county/` | Unchanged. |
| Macomb County | `/web-design-services-macomb-county/` | Unchanged. |
| Nail salons | `/web-design-services-nail-salons/` | Industry niche. |
| Hair salons | `/web-design-services-hair-salons/` | Industry niche. |
| Contractors | `/web-design-services-contractors/` | Industry niche. |
| Landscaping | `/web-design-services-landscaping/` | Industry niche. |
| Fishing guides | `/web-design-services-fishing-guides/` | Nationwide guide services; booking + trip showcase intent. |
| Service area hub | `/service-areas/` | Index of city + regional landings. |
| City web design (Troy, Royal Oak, Sterling Heights, Warren, Livonia, Dearborn, Novi, Farmington Hills, Southfield, Ann Arbor) | `/web-design-services-{city}/` | One URL per city; no duplicate blog posts for same phrase. |
| Industry hub | `/industries/` | Index of trade-specific landings. |
| Restaurants, dentists, plumbers/HVAC, auto repair, cleaning, gyms, real estate, law firms | `/web-design-services-{trade}/` | Industry pages. |
| Website cost Michigan | `/website-cost-michigan/` | Commercial intent landing (Base Website $500+, Integrations, Local SEO, Content, Hosting). |
| Website redesign | `/website-redesign-services/` | Intent landing. |
| Wix / Squarespace alternative | `/wix-squarespace-alternative/` | Intent landing. |
| Google Business Profile setup service | `/google-business-profile-setup/` | Intent landing. |
| Resources / guides hub | `/resources/` | Blog index; informational queries only here. |
| Guide articles | `/resources/{slug}/` | One primary keyword per article (see `library/articles-data.php` — 4 live guides). |
| Services hub | `/services/` | Overview of all public service lines; no city keyword fight. |
| Per-service detail | `/services/{slug}/` | `base-website`, `integrations`, `local-seo`, `content` (`webstar-hosting` canonicalizes to `/plans/`). |
| Webstar Hosting plans | `/plans/` | Base Hosting ($50/mo) and Extended Hosting ($100/mo). Owns "website hosting & maintenance plan Michigan" intent. |
| How we work | `/process/` | HowTo schema; supports trust, not a keyword target. |
| Reviews hub | `/reviews/` | Links to Google, Yelp, Facebook, LinkedIn, and Instagram profiles/reviews. |
| Legal / trust | `/privacy/`, `/terms/`, `/accessibility/` | Indexable, low priority in sitemap. |

### Retired URLs (1-hop 301 in `.htaccess`)

| Old | New |
|-----|-----|
| `/packages/` & `/packages.php` | `/services/` |
| `/packages/simple-website/` | `/services/base-website/` |
| `/packages/business-website/` | `/services/base-website/` |
| `/packages/business-growth-website/` | `/services/base-website/` |
| `/packages/business-website-marketing/` | `/services/base-website/` |
| `/packages/custom-growth/` | `/services/base-website/` |
| `/packages/marketing/` | `/services/` |
| `/packages/get-me-on-google/` | `/services/local-seo/` |
| `/small-business-marketing-package-michigan/` | `/services/base-website/` |
| `/how-to-build-a-web-presence/` | `/services/` |
| `/resources/first-10-google-reviews-small-business/` | `/resources/case-study-metro-detroit-holiday-lighting/` |
| `/resources/website-cost-small-business-michigan-2026/` | `/website-cost-michigan/` |
| `/resources/website-as-a-service-vs-buy-outright/` | `/services/base-website/` |
| `/resources/google-business-profile-checklist-metro-detroit/` | `/google-business-profile-setup/` |
| `/resources/what-to-put-on-3-page-website/` | `/services/base-website/` |
| `/resources/wix-squarespace-vs-custom-website/` | `/wix-squarespace-alternative/` |
| `/resources/website-launch-checklist-domain-hosting/` | `/plans/` |

After deploy, resubmit `sitemap.xml` in Google Search Console and let retired `/packages/*` and removed article URLs consolidate cleanly via the 1-hop 301 redirects.

### Home vs Michigan affordable (locked)

- **Home** primary: Metro Detroit websites & marketing (brand + local hub).
- **Affordable Michigan** primary: statewide one-time / affordable website design.
- Do not restore Home title/H1 to lead with “Affordable Website Design Michigan.”

## Locked NAP (use identically everywhere)

```text
Webstar Business Services · Metro Detroit & surrounding Michigan communities · 248-564-3663 · https://www.webstarbusinessservices.com · ian@webstarbusinessservices.com
```

- **Never** list a personal cell on public listings.
- GBP Maps: https://maps.app.goo.gl/ZUKh1nB9Q5wcub5F6
- Match this name, phone, website, and email on Bing, Apple, Facebook, LinkedIn, Yelp, and the site footer/contact.

## Ops checklist

1. **Google Search Console** — www property verified; submit **`https://www.webstarbusinessservices.com/sitemap.xml`** (rewrites to `sitemap.php` with `lastmod` + `priority`). Request indexing for `/service-areas/`, `/industries/`, `/resources/`, new city/industry/intent landings after deploy.
2. **Google Business Profile** — service-area listing created; phone + website set. Confirm photos; add Workspace email when ready.
3. **After each deploy** — Spot-check clean URLs (`/services/`, `/plans/`, one SEO landing, one service detail, one 301 redirect) and verify Cloudflare (if proxying production) is not overriding `robots.txt` via Managed Robots / Bot Fight Mode.
4. **Optional** — Retry sitemap submit; Domain property when DNS is available at the registrar.

### Crawl notes

- `404`, `intake/`, and portal pages use `noindex` (portal also `nofollow`). Keep them out of the sitemap.
- `robots.txt` uses a split AI-crawler policy: allows search + AI retrieval bots (`Googlebot`, `Bingbot`, `OAI-SearchBot`, `ChatGPT-User`, `Claude-SearchBot`, `Claude-User`, `PerplexityBot`, `Perplexity-User`) on public pages while disallowing `/clients/`, `/portal/`, and `/weddings/` on every allowed group, and blocks AI training crawlers (`GPTBot`, `ClaudeBot`, `anthropic-ai`, `CCBot`, `Google-Extended`, `Bytespider`, `Applebot-Extended`).
- Default social/OG image is `assets/images/og-default.webp` (1200×630).
- `sameAs` in `library/site-config.php` includes Google Maps (`https://share.google/JLjysuA7IzHGc8Kdk`), LinkedIn, Facebook, Instagram, and Yelp; `google_review_url` is set to `https://g.page/r/CcdmG1grB_ETEBM/review`.
- Home `priceRange` is `$500+`; service detail pages and SEO landings emit `Service.offers` pointing to `/services/{slug}/` (or `/plans/` for hosting) with pricing from `library/services-data.php`. Keep prices in one place.
- Business phone lives in `library/site-config.php` (`phone_display` / `phone_tel`) and surfaces in header, footer, contact, and home schema.
- Home, `/services/`, `/plans/`, `/resources/`, `/services/{slug}/`, SEO landings, and live articles emit `FAQPage` JSON-LD matching visible `<details>` items 1:1; portal pages skip canonical while remaining `noindex`.
- Site-wide `Organization` + `WebSite` JSON-LD on every page via `library/seo-global.php`.
- GA4 events (configure in GTM if duplicate): `phone_click`, `intake_submit`, `contact_submit`, `intake_cta_click` via `dataLayer` in `scripts/scripts.js`.

## Off-site growth (owner)

- Keep GBP services list aligned with current services (Base Website, Integrations, Local SEO, Content, Webstar Hosting); weekly posts; seeded Q&A; real project photos.
- Keep LinkedIn, Facebook, Instagram, Yelp, Bing Places, and Apple Business Connect aligned with the locked NAP block above.
- Ask each client for a Google review at project close using `google_review_url` (`https://g.page/r/CcdmG1grB_ETEBM/review`).
- See `docs/client-ops/LEGITIMACY-CHECKLIST.md` for insurance, Stripe products, and directories.

## Monthly SEO log (fill in)

| Month | Impressions (GSC) | Clicks | Top 3 queries | Actions taken |
|-------|-------------------|--------|---------------|---------------|
| YYYY-MM | | | | |
