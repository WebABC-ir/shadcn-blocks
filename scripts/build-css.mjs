#!/usr/bin/env node
/**
 * Zero-dependency CSS bundler & minifier for Shadcn WP Blocks.
 * Minifies plugin CSS assets and per-block stylesheets with zero npm dependencies.
 */
import fs from 'node:fs';
import path from 'node:path';

const root = process.cwd();

function resolveImports(filePath, seen = new Set()) {
  const abs = path.resolve(filePath);
  if (seen.has(abs)) return '';
  seen.add(abs);
  const dir = path.dirname(abs);
  const raw = fs.readFileSync(abs, 'utf8');
  return raw.replace(/@import\s+["']([^"']+)["']\s*;/g, (_, rel) => {
    const target = path.resolve(dir, rel);
    return fs.existsSync(target) ? resolveImports(target, seen) : '';
  });
}

function minifyCss(css) {
  return css
    .replace(/\/\*[\s\S]*?\*\//g, '')
    .replace(/\s+/g, ' ')
    .replace(/\s*([{};,>~])\s*/g, '$1')
    .replace(/:\s+/g, ':')
    .replace(/;}/g, '}')
    .trim() + '\n';
}

function buildFile(srcRel, dstRel) {
  const src = path.join(root, srcRel);
  const dst = path.join(root, dstRel);
  if (!fs.existsSync(src)) return;
  fs.mkdirSync(path.dirname(dst), { recursive: true });
  const out = minifyCss(resolveImports(src));
  fs.writeFileSync(dst, out, 'utf8');
  console.log(`Built ${dstRel} (${out.length} B)`);
}

for (const fn of ['base.css', 'tokens.css', 'admin.css', 'editor.css', 'woocommerce-blocks.css', 'shop-kit.css', 'conversions.css']) {
  buildFile(`assets/css/${fn}`, `build/css/${fn}`);
}
