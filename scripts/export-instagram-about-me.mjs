#!/usr/bin/env node
/**
 * Export About Me Instagram artboard (1080×1350) to PNG.
 * Requires local XAMPP: http://localhost/webstar-business-solutions/
 *
 *   npm run export:instagram-about-me
 */

import puppeteer from "puppeteer";
import path from "node:path";

const ROOT = process.cwd();
const PAGE_URL =
  "http://localhost/webstar-business-solutions/docs/client-ops/assets/instagram-meet-your-web-pro.html";
const OUT_PATH = path.join(
  ROOT,
  "docs",
  "client-ops",
  "assets",
  "instagram-meet-your-web-pro.png"
);

const browser = await puppeteer.launch({
  headless: true,
  channel: "chrome",
  args: ["--font-render-hinting=medium"],
});

try {
  const page = await browser.newPage();
  await page.setViewport({ width: 1400, height: 1800, deviceScaleFactor: 2 });
  const response = await page.goto(PAGE_URL, {
    waitUntil: "networkidle0",
    timeout: 60_000,
  });
  if (!response?.ok()) {
    throw new Error(
      `Could not load ${PAGE_URL} — start Apache in XAMPP first (HTTP ${response?.status()})`
    );
  }
  await page.evaluateHandle(() => document.fonts.ready);
  await page.evaluate(() => {
    const hint = document.querySelector(".no-export");
    if (hint) {
      hint.remove();
    }
    document.body.style.padding = "0";
    document.body.style.margin = "0";
    document.body.style.background = "#000";
  });

  const slide = await page.waitForSelector(".slide", { timeout: 10_000 });
  await slide.screenshot({ path: OUT_PATH, type: "png" });
  console.log(`Wrote ${path.relative(ROOT, OUT_PATH)} (2× device pixel ratio)`);
} finally {
  await browser.close();
}