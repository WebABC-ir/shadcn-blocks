#!/usr/bin/env bun
/**
 * Builds self-hosted, zero-React, zero-Lit ES module bundles from the sibling
 * `shadcn-web` registry into `assets/vendor/shadcn-web/` for WordPress
 * `wp_register_script_module()` conditional loading.
 */
import fs from "node:fs";
import path from "node:path";

const pluginRoot = process.cwd();
const shadcnWebRoot = path.resolve(pluginRoot, "../../../shadcn-web");
const outDir = path.join(pluginRoot, "assets/vendor/shadcn-web");

if (!fs.existsSync(path.join(shadcnWebRoot, "registry/ui"))) {
  console.error(`shadcn-web not found at ${shadcnWebRoot}`);
  process.exit(1);
}

const ENTRY_SLUGS = [
  "tabs",
  "popover",
  "drawer",
  "alert-dialog",
  "combobox",
  "toggle-group",
  "navigation-menu",
  "before-after",
  "announcement-bar",
  "show-more",
  "back-to-top",
  "copy-button",
  "countdown",
  "counter",
  "pricing-toggle",
  "toc",
  "lightbox",
  "data-table",
  "sidebar",
  "snap-carousel",
  "embed-lite",
  "content-toggle",
  "hotspot",
  "typed",
  "tilt",
  "reveal",
  "popup",
  "range-slider",
  "toast-trigger",
  "content-slider",
  "event-calendar",
  "date-popover",
  "hold-to-confirm",
  "loading-button",
  "password-strength",
  "task-steps",
  "streaming-text",
  "quota-ring",
  "inline-validation",
  "sortable-table",
  "status-tag",
  "skeleton-swap",
  "wizard-steps",
  "tooltip-group",
  "collapsible-banner",
  "heat-cells",
  "reaction-bar",
  "spring-switch",
  "segmented-control",
  "filter-grid",
  "live-activity",
  "tag-input",
  "number-stepper",
  "spark-bars",
  "bottom-nav",
  "code-diff",
  "cookie-consent",
  "json-viewer",
  "phone-input",
  "prompt-input",
];

const entrypoints = [
  ...ENTRY_SLUGS.map((slug) =>
    path.join(shadcnWebRoot, "registry/ui", `${slug}.ts`),
  ),
  path.join(shadcnWebRoot, "registry/lib/agent.ts"),
];

fs.rmSync(outDir, { recursive: true, force: true });
fs.mkdirSync(outDir, { recursive: true });

const result = await Bun.build({
  entrypoints,
  outdir: outDir,
  target: "browser",
  format: "esm",
  splitting: true,
  minify: true,
  naming: {
    entry: "[name].js",
    chunk: "chunks/[name]-[hash].js",
  },
});

if (!result.success) {
  for (const log of result.logs) {
    console.error(log);
  }
  process.exit(1);
}

const minifyCss = (raw) =>
  raw
    .replace(/\/\*[\s\S]*?\*\//g, "")
    .replace(/\s+/g, " ")
    .replace(/\s*([{}:;,>~])\s*/g, "$1")
    .replace(/;}/g, "}")
    .trim() + "\n";

const cssSrc = path.join(shadcnWebRoot, "node_modules/@ui-sdk/core/dist/web.css");
if (fs.existsSync(cssSrc)) {
  fs.writeFileSync(
    path.join(outDir, "ui-sdk-web.min.css"),
    minifyCss(fs.readFileSync(cssSrc, "utf8")),
    "utf8",
  );
}

const motionTs = path.join(shadcnWebRoot, "registry/motion/shadcn-motion.ts");
const motionCss = path.join(shadcnWebRoot, "registry/motion/shadcn-motion.css");
if (fs.existsSync(motionTs)) {
  const mRes = await Bun.build({
    entrypoints: [motionTs],
    outdir: outDir,
    target: "browser",
    format: "esm",
    minify: true,
    naming: "motion.js",
  });
  if (!mRes.success) {
    for (const log of mRes.logs) console.error(log);
    process.exit(1);
  }
}
if (fs.existsSync(motionCss)) {
  fs.writeFileSync(
    path.join(outDir, "shadcn-motion.min.css"),
    minifyCss(fs.readFileSync(motionCss, "utf8")),
    "utf8",
  );
}

const catalogPath = path.join(shadcnWebRoot, "registry/categories/catalog.json");
const categories = {};
if (fs.existsSync(catalogPath)) {
  const catalog = JSON.parse(fs.readFileSync(catalogPath, "utf8"));
  const syncedSet = new Set(ENTRY_SLUGS);
  for (const [cat, meta] of Object.entries(catalog.categories || {})) {
    const items = (meta.components || []).filter((slug) => syncedSet.has(slug));
    if (cat === "core") {
      items.unshift("agent", "motion");
    }
    if (items.length > 0) {
      categories[cat] = items;
    }
  }
}

const manifest = {
  source: "https://github.com/WebABC-ir/shadcn-web",
  version: JSON.parse(
    fs.readFileSync(path.join(shadcnWebRoot, "package.json"), "utf8"),
  ).version,
  entries: [...ENTRY_SLUGS, "agent", "motion"],
  categories,
};
fs.writeFileSync(
  path.join(outDir, "manifest.json"),
  JSON.stringify(manifest, null, 2) + "\n",
  "utf8",
);

console.log(
  `Synced ${result.outputs.length} ESM bundles + motion.js + CSS from shadcn-web v${manifest.version} -> assets/vendor/shadcn-web/`,
);
