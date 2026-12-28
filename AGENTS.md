# AGENTS.md — Shadcn WP Blocks (`shadcn-blocks` v0.17.0)

Authoritative guide for AI coding agents working inside `wp-content/plugins/shadcn-blocks`.

## 1. Architecture & Core Principles

- **Zero Frontend React & Zero Lit Runtime (`shadcn-web` Powered)**: Public pages never load React, `@wordpress/element`, Lit, or jQuery. Blocks use `block.json` (`apiVersion: 3`) with server-rendered `render.php`. 34 interactive blocks + 2 global extensions (`scroll-animations`, `tilt-3d`) progressively enhance via self-hosted `shadcn-web` Light DOM ES modules (`assets/vendor/shadcn-web/`, synced via `bun run sync:wc` and loaded on demand with `shadcn_blocks_enqueue_web_component()`), while `accordion` runs on 0 KB JS native HTML `<details>`. Specialized WordPress/WooCommerce/Chart/Map/Form blocks use deferred vanilla ES2022+ scripts (`assets/js/*.js` → `build/js/*.js`).
- **Zero-Payload Modularity (PHP, CSS & JS)**:
  - **PHP**: Disabled blocks are skipped in `inc/editor/blocks.php` without disk stats; optional PHP files are conditionally loaded in `shadcn-blocks.php` (`/inc/editor/dynamic-data.php`, `/inc/forms/forms.php`, `/inc/editor/patterns.php`, `/inc/features/maintenance.php`, `/inc/api/abilities-mcp.php`, `/inc/admin/admin.php`, `/inc/api/cli.php`, and `/inc/commerce/woocommerce.php`). Heading anchor injection (`the_content`) only hooks when `table-of-contents` is enabled. Public REST routes in `inc/api/rest-api.php` and patterns in `inc/editor/patterns.php` are gated per enabled block.
  - **CSS**: Shared primitives live in `build/css/base.css` (11.6 KB minified). Block-specific styles live in per-block `blocks/<slug>/style.css` + `build/blocks/<slug>/style.css` declared via `"style": "file:./style.css"` in `block.json` and `blocks-manifest.php`, paired with `should_load_separate_core_block_assets` (`__return_true`). Disabled or unused blocks ship **0 B** of CSS.
  - **JS**: `inc/core/assets.php` maps all **30** deferred vanilla JS handles in `shadcn_blocks_get_scripts_registry()` and checks `shadcn_blocks_is_script_needed()`. When all owning blocks/modules are disabled (or WooCommerce is inactive for `requires_wc` scripts), the script handle is never registered.
- **Companion + Standalone Dual Mode**:
  - When `shadcn-wp-theme` is active (`defined( 'SHADCN_VERSION' )`), the plugin inherits the theme's `:root` / `.dark` tokens and skips `tokens.css`.
  - On any other theme, `build/css/tokens.css` and inline token overrides enqueue lazily only when a plugin block renders.
- **8 Shadcn Structural Styles**: `vega`, `nova`, `maia`, `lyra`, `mira`, `luma`, `sera`, `rhea` — keyed by `[data-shadcn-style="<slug>"]`, synced into the editor iframe, and overridable per block via `bcxStylePreset`.
- **Native LTR & RTL**: Strictly CSS Logical Properties (`margin-inline-*`, `padding-inline-*`, `inset-inline-*`, `border-inline-*`, `inline-size`, `block-size`, `text-align: start/end`). Never introduce physical `margin-left`, `margin-right`, `padding-left`, `padding-right`, `border-left`, `border-right`, or `text-align: left|right`.

## 2. Directory & Module Map

- `shadcn-blocks.php` — Plugin bootstrap, activation/deactivation, HPOS/Blocks compatibility declaration, and conditional module loader.
- `inc/core/modules.php` — Canonical registry of all **88 blocks** and **15 extension modules** (memoized per request with automatic option-update invalidation).
- `inc/editor/blocks.php` — Block category, `wp_register_block_metadata_collection()` manifest registration, `should_load_separate_core_block_assets`, and `table-of-contents` heading anchor filter.
- `inc/core/assets.php` — Lazy style/script registration, `shadcn_blocks_get_scripts_registry()`, editor iframe assets, and gated UCSS safelists.
- `inc/editor/block-extensions.php` — Global `render_block` extensions (`bcxStylePreset`, `bcxSurface`, responsive visibility, conditional display, scroll animations, 3D tilt, positioning, scoped JIT CSS).
- `inc/core/jit-css.php` — Scoped JIT CSS collector flushed in `wp_head` (priority 95) with `wp_footer` fallback (zero CLS on FSE themes).
- `inc/core/tokens.php` — Style presets, color palettes, CSS variable importer, and inline token generator.
- `inc/editor/dynamic-data.php` — Dynamic field resolver (WP core, post meta, ACF, Meta Box, Pods, Taxonomy, WooCommerce).
- `inc/forms/forms.php` — Form submission processor, Turnstile/hCaptcha/reCAPTCHA verification, CPT entry storage, webhook dispatch, and CWE-1236-safe CSV export.
- `inc/api/rest-api.php` — `shadcn-blocks/v1` REST endpoints (admin settings/blocks/cache + gated public `/query`, `/form/submit`, `/form/entries`, `/auth/register`).
- `inc/editor/patterns.php` — 14 Shadcn WP patterns (admin/REST/CLI only; skips any pattern referencing a disabled block).
- `inc/commerce/woocommerce.php` — Loaded on `plugins_loaded` (priority 20) only when WooCommerce is active and the `woocommerce` module is enabled. Dequeues unused WC styles/cart-fragments on non-shop pages, registers Shadcn Block Style Variations on 7 built-in `woocommerce/*` blocks, lazy-enqueues `build/css/woocommerce-blocks.css`, and upgrades `woocommerce/product-sale-badge` to `-XX%`.
- `inc/admin/admin.php` — Admin Dashboard with category-filterable 86-block manager (showing per-block CSS & JS budgets), live style preview, governance, forms, performance audit, MCP/WP-CLI reference, and JSON import/export.
- `blocks/<slug>/` & `build/blocks/<slug>/` — Source and built block directories (`block.json`, `index.js`, `render.php`, optional `style.css`, and `build/blocks/<slug>/index.asset.php`), indexed by `blocks-manifest.php`.

## 3. Rules for Adding or Modifying a Block

1. Create/update both `blocks/<slug>/` and `build/blocks/<slug>/` (`block.json` with `"apiVersion": 3`, `supports.anchor: true`, `render.php`, `index.js`, and `build/blocks/<slug>/index.asset.php`).
2. Put block-specific CSS in `blocks/<slug>/style.css` (minified to `build/blocks/<slug>/style.css`) and declare `"style": "file:./style.css"` in both `block.json` files. Do **not** bloat `base.css` with single-block styles.
3. Call `shadcn_blocks_enqueue_block_assets( ...$script_handles )` inside `render.php` and output root attributes via `get_block_wrapper_attributes()`.
4. If the block needs frontend JS, add a deferred vanilla script to `assets/js/<name>.js` + minified `build/js/<name>.js`, register the handle in `shadcn_blocks_get_script_handles()`, and add its owning block/module (plus `'requires_wc' => true` for WooCommerce scripts) in `shadcn_blocks_get_scripts_registry()` inside `inc/core/assets.php`.
5. Register the block in `shadcn_blocks_get_block_catalog()` inside `inc/core/modules.php`.
6. Regenerate `build/blocks/blocks-manifest.php` (and `blocks/blocks-manifest.php`) whenever any `block.json` changes.

## 4. Coding Conventions & Security Checklist

- **PHP 8.1+ Strict**: Every PHP file starts with `defined( 'ABSPATH' ) || exit;`, uses explicit nullable types (`?int $post_id = null`), and prefixes all globals with `shadcn_blocks_` / `SHADCN_BLOCKS_` / `Shadcn_Blocks_`.
- **Sanitize Early, Escape Late**: Use `sanitize_key`, `sanitize_text_field`, `esc_url_raw`, `absint` on input and `esc_html`, `esc_attr`, `esc_url`, `wp_kses_post` on output.
- **CSP-Safe Frontend**: Never emit inline `onclick`/`oninput` handlers in `render.php`; use delegated event listeners in deferred `assets/js/*.js`.
- **Forms & Auth**: Never write transients on frontend `render.php` (use change-checked non-autoloaded options); neutralize CSV formula prefixes (`=`, `+`, `-`, `@`, `\t`, `\r`); verify nonces, rate limits, and `manage_options` capability on mutating endpoints.
- **WooCommerce**: Always guard WC calls with `class_exists( 'WooCommerce' )` and `function_exists(...)`; use WooCommerce Store API (`/wc/store/v1`) with `wc_store_api` nonce instead of legacy `wc-ajax` cart fragments.

## 5. Build, Lint & Verification Commands

```bash
# Install dependencies & build blocks, global extensions, and minified CSS
npm install
npm run build

# PHP syntax lint across all plugin PHP files (macOS/Linux)
find . -name '*.php' -not -path './node_modules/*' -exec php -l {} +

# WP-CLI checks (from site root)
wp plugin activate shadcn-blocks
wp shadcn-blocks list
wp shadcn-blocks style luma
wp shadcn-blocks cache flush
```

## 6. Local WordPress Agent Skills

This repository includes official WordPress agent skills under `.agents/skills/`:
- `wordpress-router`, `wp-project-triage`, `wp-block-development`, `wp-block-themes`, `wp-patterns`, `wp-interactivity-api`, `wp-performance`, `wp-rest-api`, `wp-wpcli-and-ops`

- Shared load-once module `inc/core/social-badges.php` (guarded by `SHADCN_SHARED_SOCIAL_BADGES_LOADED`) powers 30 Global + Persian SVG social networks, 11 lazy-loaded Persian/commerce trust badges, Google Preferred Sources, Customizer panel `shadcn_social_badges_panel`, and blocks `social-links`, `social-share`, and `trust-badges` (#87).
