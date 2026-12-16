# AGENTS.md — Shadcn Basecoat Blocks

Guide for AI coding agents working inside `wp-content/plugins/shadcn-blocks`.

## 1. Architecture & Core Principles

- **Zero Frontend React Runtime:** Public pages NEVER load React, `@wordpress/element`, or jQuery. Every one of the 48 blocks uses `block.json` (`apiVersion: 3`) with `render.php` (SSR) and optional deferred vanilla ES2022+ `assets/js/*.js` loaded conditionally ONLY when a block requires interactivity.
- **100/100 Lighthouse Budget:**
  - `assets.php` registers styles/scripts without unconditionally enqueuing them on the frontend.
  - Each block's `render.php` calls `shadcn_blocks_enqueue_block_assets( ...$script_handles )`.
  - Pages with zero `shadcn-blocks/*` blocks ship **0 KB** of plugin CSS and **0 KB** of plugin JS.
  - Static blocks ship **0 KB** of frontend JS.
- **Companion + Standalone Dual Mode:**
  - When `defined( 'SHADCN_VERSION' )` is true (the `wp-content/themes/shadcn` theme is active), the plugin inherits the theme's `:root` / `.dark` color tokens and avoids duplicating `tokens.css`.
  - When any other WordPress theme is active, the plugin enqueues `build/css/tokens.css` and inline token overrides automatically.
- **Official Shadcn Structural Styles (`vega`, `nova`, `maia`, `lyra`, `mira`, `luma`):**
  - Structural styles live in `assets/css/styles.css` keyed by `[data-shadcn-style="<slug>"]`.
  - Applied globally on `<html>` (`language_attributes`) and `body_class` (`shadcn-style-<slug>`), synced into the Block Editor iframe, and overridable per block via `bcxStylePreset`.
  - Styles use CSS custom properties (`--bcx-radius`, `--bcx-btn-radius`, `--bcx-control-h`, `--bcx-control-fs`, `--bcx-card-p`, `--bcx-gap`, `--bcx-shadow-sm`, `--bcx-shadow-md`) so both `.bcx-*` plugin blocks and `.bc-*` theme blocks adapt uniformly.
- **Native LTR & RTL via CSS Logical Properties:**
  - Never use physical `left`, `right`, `margin-left`, `padding-right`, or `border-left`.
  - Always use `margin-inline-*`, `padding-inline-*`, `inset-inline-*`, `border-inline-*`, `text-align: start/end`, and `.bc-rtl-flip` for directional icons.

## 2. Coding Conventions

- **PHP 8.1+ / PHP 8.5 Strict Compatibility:**
  - Guard every PHP file with `defined( 'ABSPATH' ) || exit;`.
  - Always declare explicit nullable parameter types (`?int $post_id = null`, `?string $file = null`).
  - Prefix all globals with `shadcn_blocks_` / `SHADCN_BLOCKS_` / `Shadcn_Blocks_` — never collide with `shadcn_*` from the theme.
  - Sanitize inputs early (`sanitize_key`, `sanitize_text_field`, `esc_url_raw`, `absint`) and escape outputs late (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`).
  - All mutating REST / admin-post / MCP / Abilities handlers must verify nonces and capabilities (`manage_options`).
- **Gutenberg Blocks (`blocks/<slug>/`):**
  - Must use `"apiVersion": 3` in `block.json`.
  - Category: `"shadcn-blocks"`, namespace: `"shadcn-blocks/<slug>"`.
  - Editor JS uses `@wordpress/block-editor`, `@wordpress/components`, `@wordpress/i18n` with `useBlockProps()`.
  - Container blocks using `InnerBlocks` save `() => <InnerBlocks.Content />`; leaf/dynamic blocks save `() => null`.
  - Server-side `render.php` must use `get_block_wrapper_attributes()` and call `shadcn_blocks_enqueue_block_assets(...)`.

## 3. Local WordPress Agent Skills

This repository includes official WordPress agent skills under `.agents/skills/`:
- `wordpress-router` — repo triage & routing
- `wp-project-triage` — `node .agents/skills/wp-project-triage/scripts/detect_wp_project.mjs .`
- `wp-block-development` — `node .agents/skills/wp-block-development/scripts/list_blocks.mjs .`
- `wp-block-themes`, `wp-patterns`, `wp-interactivity-api`, `wp-performance`, `wp-rest-api`, `wp-wpcli-and-ops`

## 4. Build & Verification Commands

```bash
# Install dependencies & build blocks, global extensions, and minified CSS
npm install
npm run build

# PHP syntax lint across all plugin PHP files (PowerShell)
Get-ChildItem -Recurse -Filter *.php -Exclude node_modules | ForEach-Object { php -l $_.FullName }

# WP-CLI checks (from site root)
wp plugin activate shadcn-blocks
wp shadcn-blocks list
wp shadcn-blocks style luma
wp shadcn-blocks cache flush
```
