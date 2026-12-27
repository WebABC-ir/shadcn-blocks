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

const cssSrc = path.join(shadcnWebRoot, "node_modules/@ui-sdk/core/dist/web.css");
if (fs.existsSync(cssSrc)) {
  const raw = fs.readFileSync(cssSrc, "utf8");
  const min =
    raw
      .replace(/\/\*[\s\S]*?\*\//g, "")
      .replace(/\s+/g, " ")
      .replace(/\s*([{}:;,>~])\s*/g, "$1")
      .replace(/;}/g, "}")
      .trim() + "\n";
  fs.writeFileSync(path.join(outDir, "ui-sdk-web.min.css"), min, "utf8");
}

const manifest = {
  source: "https://github.com/WebABC-ir/shadcn-web",
  version: JSON.parse(
    fs.readFileSync(path.join(shadcnWebRoot, "package.json"), "utf8"),
  ).version,
  entries: [...ENTRY_SLUGS, "agent"],
};
fs.writeFileSync(
  path.join(outDir, "manifest.json"),
  JSON.stringify(manifest, null, 2) + "\n",
  "utf8",
);

console.log(
  `Synced ${result.outputs.length} ESM bundles + ui-sdk-web.min.css from shadcn-web v${manifest.version} -> assets/vendor/shadcn-web/`,
);
