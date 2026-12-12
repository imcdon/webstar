# Raw photos — Rip Dip Fishing

Drop originals here, then from this client folder run:

```bash
cd clients/rip-dip-fishing
npm install
npm run media:images
```

`_raw/` contents (except this README) are gitignored. The site serves only the WebP files under `assets/img/`.

| Folder | Output |
|--------|--------|
| `_raw/images/` (any subfolder) | Full-resolution **lossless** WebP at the same relative path under `assets/img/`, lowercase stem. |
| `_raw/images/archive/` | Kept on disk and not processed. |

Supported inputs: JPEG, PNG, TIFF, HEIC, HEIF.

Example:

- `_raw/images/products/jigging-minnow/featured.heic` → `assets/img/products/jigging-minnow/featured.webp`

Lossless WebPs preserve quality and can be large. Deploy only processed `assets/img/` — never upload `_raw/` or `node_modules/` to cPanel.
