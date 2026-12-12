#!/usr/bin/env node
// Bulk-convert photos for Rip Dip Fishing.
// Drop originals in _raw/images/<folder>/ (jpg/png/tiff/heic/heif) and run `npm run media:images`.
// Outputs go to assets/img/... as lowercase .webp at full resolution, lossless WebP.
// _raw/images/archive/ is ignored.

import { mkdir, readFile, readdir, stat } from "node:fs/promises";
import path from "node:path";
import { createRequire } from "node:module";
import sharp from "sharp";

const require = createRequire(import.meta.url);
/** Lazy — only loads when Sharp cannot decode HEIC (common on Windows). */
let _heicConvert;
function loadHeicConvert() {
  if (!_heicConvert) {
    _heicConvert = require("heic-convert");
  }
  return _heicConvert;
}

const IN_ROOT = path.resolve(process.cwd(), "_raw/images");
const OUT_ROOT = path.resolve(process.cwd(), "assets/img");

/** Match walk filter (case-insensitive). */
const INPUT_EXT_REGEX = /\.(jpe?g|png|tiff?|hei[cf])$/i;

function toPosix(filePath) {
  return filePath.split(path.sep).join("/");
}

function extPriority(filePath) {
  const ext = path.extname(filePath).toLowerCase();
  if (ext === ".jpg" || ext === ".jpeg") return 100;
  if (ext === ".png") return 90;
  if (ext === ".heic" || ext === ".heif") return 70;
  if (ext === ".tif" || ext === ".tiff") return 65;
  return 50;
}

/** Stable key so slide-1.JPG and slide-1.jpg dedupe against the same output. */
function dedupeKey(relPath) {
  const norm = toPosix(relPath);
  const dir = path.posix.dirname(norm);
  const stem = path.posix.basename(norm, path.extname(norm)).toLowerCase();
  return dir === "." ? stem : `${dir}/${stem}`;
}

function isArchive(relPath) {
  const norm = toPosix(relPath);
  return norm === "archive" || norm.startsWith("archive/");
}

/** Output path for a normalized relative dirname (preserve case) + lowercased basename stem. */
function outputPath(relPath) {
  const dirRel = path.dirname(relPath);
  const stem = path.basename(relPath, path.extname(relPath)).toLowerCase();
  const name = `${stem}.webp`;
  return dirRel === "." ? path.join(OUT_ROOT, name) : path.join(OUT_ROOT, dirRel, name);
}

function compareCandidates(a, b) {
  const dp = extPriority(b.path) - extPriority(a.path);
  if (dp !== 0) return dp;
  if (b.mtimeMs !== a.mtimeMs) return b.mtimeMs - a.mtimeMs;
  return a.path.localeCompare(b.path);
}

async function walk(dir) {
  const out = [];
  let entries;
  try {
    entries = await readdir(dir, { withFileTypes: true });
  } catch (e) {
    if (e.code === "ENOENT") return out;
    throw e;
  }
  for (const entry of entries) {
    const full = path.join(dir, entry.name);
    if (entry.isDirectory()) {
      out.push(...(await walk(full)));
    } else if (INPUT_EXT_REGEX.test(entry.name)) {
      const rel = path.relative(IN_ROOT, full);
      if (!isArchive(rel)) out.push(full);
    }
  }
  return out;
}

/**
 * Full-resolution lossless WebP. EXIF rotate only — no resize.
 * @returns {{ width: number, height: number }}
 */
async function encodeLosslessWebp(source, outPath) {
  await mkdir(path.dirname(outPath), { recursive: true });
  const pipeline = sharp(source).rotate();
  const meta = await pipeline.clone().metadata();
  await pipeline.webp({ lossless: true }).toFile(outPath);
  return { width: meta.width ?? 0, height: meta.height ?? 0 };
}

async function encodeHeicViaPng(inputPath, rel, outPath) {
  const buf = await readFile(inputPath);
  const convert = loadHeicConvert();
  let pngBuf;
  try {
    pngBuf = await convert({ buffer: buf, format: "PNG", quality: 1 });
  } catch (e) {
    console.error(`heic-convert failed for ${toPosix(rel)}:`, e.message || e);
    throw e;
  }
  return encodeLosslessWebp(pngBuf, outPath);
}

async function processFile(inputPath) {
  const rel = path.relative(IN_ROOT, inputPath);
  const outPath = outputPath(rel);
  const extLow = path.extname(inputPath).toLowerCase();
  let dims;

  try {
    dims = await encodeLosslessWebp(inputPath, outPath);
  } catch (e) {
    const sharpHeic = extLow === ".heic" || extLow === ".heif";
    if (!sharpHeic) throw e;
    console.warn(`Sharp HEIC decode failed (${toPosix(rel)}); using heic-convert PNG fallback`);
    dims = await encodeHeicViaPng(inputPath, rel, outPath);
  }

  const inSize = (await stat(inputPath)).size;
  const outSize = (await stat(outPath)).size;
  const outRel = toPosix(path.relative(OUT_ROOT, outPath));
  console.log(
    `${toPosix(rel)}  ${(inSize / 1024 / 1024).toFixed(2)}MB  ${dims.width}×${dims.height}`,
  );
  console.log(`  → ${outRel}  ${(outSize / 1024 / 1024).toFixed(2)}MB  lossless`);
}

const discovered = await walk(IN_ROOT);
if (discovered.length === 0) {
  console.log(`No images found in ${IN_ROOT}. Drop raw photos there and re-run.`);
  process.exit(0);
}

/** Dedupe paths that normalize to the same output. */
const byKey = new Map();
for (const full of discovered) {
  const rel = path.relative(IN_ROOT, full);
  const key = dedupeKey(rel);
  let list = byKey.get(key);
  if (!list) {
    list = [];
    byKey.set(key, list);
  }
  const s = await stat(full);
  list.push({ path: full, mtimeMs: s.mtimeMs });
}

/** @type {string[]} */
const toProcess = [];
for (const [key, candidates] of byKey) {
  candidates.sort(compareCandidates);
  const winner = candidates[0];
  toProcess.push(winner.path);
  if (candidates.length > 1) {
    const skipped = candidates.slice(1).map((c) => toPosix(path.relative(IN_ROOT, c.path)));
    console.warn(
      `Deduped (${key}): using ${toPosix(path.relative(IN_ROOT, winner.path))}; skipped: ${skipped.join(", ")}`,
    );
  }
}

console.log(`Processing ${toProcess.length} image(s) (from ${discovered.length} raw file(s)) …`);
for (const f of toProcess) {
  try {
    await processFile(f);
  } catch (e) {
    console.error(`Failed: ${f}`, e);
    process.exitCode = 1;
  }
}
console.log("Done.");
