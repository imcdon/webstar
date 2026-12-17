# Instagram posts — Webstar

## Meet your web pro (single post)

| Path | Role |
|------|------|
| [assets/instagram-meet-your-web-pro.html](assets/instagram-meet-your-web-pro.html) | 4:5 (1080×1350) — autumn BG, one panel with Ian photo + bio + CTA |

Open: `http://localhost/webstar-business-solutions/docs/client-ops/assets/instagram-meet-your-web-pro.html`

**Export PNG** (XAMPP/Apache running): from repo root, `npm run export:instagram-about-me` → [assets/instagram-meet-your-web-pro.png](assets/instagram-meet-your-web-pro.png) at 2× resolution (2160×2700; Instagram will downscale).

---

# Carousel — Etsy & AI

Five **1080×1080** slides for a feed carousel. Real photo backgrounds (Ian’s photography) with cream text panels and light Webstar branding.

## Files

| Path | Role |
|------|------|
| [assets/instagram-etsy-ai-carousel.html](assets/instagram-etsy-ai-carousel.html) | Artboards + editable text |
| `_raw/images/instagram-etsy-ai/*.jpg` | Source photos (gitignored raw pipeline) |
| `assets/images/instagram-etsy-ai/*.webp` | Optimized backgrounds for the HTML |

Brand: [BRAND.md](BRAND.md). Stars: `assets/images/star-icon-teal.png`, `star-icon-gold.png`.

## Slide → photo map

| Slide | Role | WebP |
|-------|------|------|
| 1 | Hook | `autumn-treeline.webp` |
| 2 | What changed | `campfire.webp` |
| 3 | Exodus | `leaf-on-water.webp` |
| 4 | Why it matters | `apples.webp` |
| 5 | Takeaway | `dragonfly.webp` |

## Regenerate photos

1. Drop JPGs in `_raw/images/instagram-etsy-ai/` using the stems above (`autumn-treeline.jpg`, etc.).
2. From repo root: `npm run media:images`
3. Reload the HTML. To swap a slide, change that slide’s `background-image` in the HTML (or replace the matching WebP).

Prefer full-resolution camera originals in `_raw` if chat-compressed attachments look soft on Instagram.

## Open locally

```text
http://localhost/webstar-business-solutions/docs/client-ops/assets/instagram-etsy-ai-carousel.html
```

Or serve the repo (`python -m http.server`) and open `/docs/client-ops/assets/instagram-etsy-ai-carousel.html`. Google Fonts (Caveat / Patrick Hand) need network.

## Edit copy

Click any headline, tag, label, or body (`contenteditable`). Session-only unless you save the HTML.

## Export for Instagram

1. Zoom so one `.slide` (1080×1080) fills the view without overlapping chrome.
2. Capture exactly that square (Snipping Tool / Win+Shift+S).
3. Save JPG or PNG at 1080×1080.
4. Upload carousel order **1 → 5**. Long story stays in the Instagram **caption**.

Print: Chrome Print hides `.no-export`; background graphics **On** if printing to PDF. Screenshot is usually easier.

## Trademark

No Etsy® logo in the graphics. Naming Etsy in text/caption is fine.
