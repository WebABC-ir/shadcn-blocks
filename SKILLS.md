---
name: shadcn-wp-blocks
description: Manage Shadcn WP Blocks via MCP — inspect and toggle 88 zero-React Gutenberg blocks, 15 extension modules, 8 shadcn structural styles, JIT CSS cache, block patterns, Conversion Engine popups/banners, Forms & Entries, WooCommerce WooKit, and full plugin config export/import.
version: 0.9.2
mcp_server: shadcn-blocks
mcp_endpoint: /wp-json/shadcn-blocks/v1/mcp
---

# Shadcn WP Blocks — AI Agent Skill

Use this skill whenever configuring, auditing, building layouts with, or automating a WordPress site running **Shadcn WP Blocks** via its native MCP JSON-RPC 2.0 server (`POST /wp-json/shadcn-blocks/v1/mcp`) or WordPress Abilities API (`shadcn-blocks/*`).

## Connection & Authentication

- **Endpoint**: `POST <SITE_URL>/wp-json/shadcn-blocks/v1/mcp`
- **Auth**: HTTP Basic Authentication using a WordPress Application Password for a user with `manage_options` capability (`Authorization: Basic <BASE64(username:app_password)>`).
- **Discovery**: Call `initialize` (supports protocol versions `2025-06-18`, `2025-03-26`, and `2024-11-05`), `tools/list`, `resources/list`, and `prompts/list` first to confirm live capabilities. JSON-RPC 2.0 batching (up to 25 calls per POST) and pure notifications (`204 No Content`) are supported.
- **Note on Merged Mode**: If **Shadcn WP Theme** is also active with its MCP server enabled, both endpoints automatically merge into `shadcn-wp-mcp` (50 tools total, canonical endpoint `/wp-json/shadcn/v1/mcp`) and serve the consolidated `SKILLS.md` at `GET /wp-json/shadcn-blocks/v1/skills.md` (and MCP resource `shadcn://skills.md`).

## MCP Tools Reference (25 Plugin Tools)

### 1. Status & Diagnostics
- `shadcn_blocks_get_status` *(read-only)* — Returns plugin version, operating mode (Companion vs. Standalone), active structural style & palette, enabled/total block counts, enabled/total module counts, JIT cache stats, WooCommerce status, and merged MCP state.

### 2. Modular Block Catalog (88 Zero-React Blocks)
- `shadcn_blocks_list_blocks` *(read-only)* — Lists all 88 blocks with title, category (`layout|typography|media|interactive|navigation|marketing|dynamic|forms|utility|woocommerce`), JS budget, description, and enabled state. Supports optional `category` and `search` filters.
- `shadcn_blocks_toggle_block` *(write)* — Enables/disables a single block (`slug` + `enabled`), a bulk map (`blocks: { slug: bool }`), or all blocks (`action: "enable_all" | "disable_all"`).

### 3. Extension Modules (15 Modules)
- `shadcn_blocks_list_modules` *(read-only)* — Lists all 15 extension modules (`shadcn-styles`, `responsive-visibility`, `conditional-display`, `scroll-animations`, `dynamic-data`, `copy-paste-styles`, `role-controls`, `jit-css`, `form-entries`, `mcp-abilities`, `woocommerce`, `conversions`, `infinite-scroll`, `shop-kit`, `content-schema`) with descriptions and states.
- `shadcn_blocks_toggle_module` *(write)* — Enables/disables one module (`module` + `enabled`) or multiple modules in bulk (`modules` object).

### 4. Structural Styles & Design Tokens
- `shadcn_blocks_get_tokens` *(read-only)* — Reads active structural style, all 8 style preset definitions, plugin settings, inline token CSS, and whether Shadcn WP Theme is active.
- `shadcn_blocks_update_tokens` *(write)* — Updates `style_preset` (`vega|nova|maia|lyra|mira|luma|sera|rhea`), `palette`, `color_mode` (`system|light|dark`), `radius`, `editor_canvas_width`, `global_custom_css`, or imports raw `:root`/`.dark` shadcn/ui variables via `css`.

### 5. Section Patterns
- `shadcn_blocks_list_patterns` *(read-only)* — Lists built-in Shadcn WP section patterns. Pass `include_content: true` (and optional `slug`) to retrieve ready-to-insert Gutenberg block markup.

### 6. Conversion Engine (Popups, Slide-ins, Banners & In-Content)
- `shadcn_blocks_list_conversions` *(read-only)* — Lists all `shadcn_conversion` campaigns with type, trigger, target, post status, impressions, conversions, and conversion rate (CVR).
- `shadcn_blocks_manage_conversion` *(write)* — Creates a new conversion campaign or updates an existing one by `post_id` (title, status, Gutenberg `content`, `type`, `trigger`, `delay`, `scroll`, `target`, `device`, `auth`, `cooldown`).
- `shadcn_blocks_get_conversion_analytics` *(read-only)* — Aggregates total impressions, total conversions, overall CVR, breakdown by campaign type, and top-performing campaigns.

### 7. Forms, Entries, External Links & Governance
- `shadcn_blocks_list_entries` *(read-only)* — Lists stored `shadcn_form_entry` submissions with full submitted `fields`, filterable by `form_id` and `limit` (default 25, max 100).
- `shadcn_blocks_get_form_settings` *(read-only)* — Reads default form recipient email, anti-spam/captcha provider (`none|turnstile|hcaptcha|recaptcha`), role-lock governance, and standalone maintenance mode settings.
- `shadcn_blocks_update_form_settings` *(write)* — Updates form recipient email, captcha provider/site key, `role_lock_non_admins`, and standalone maintenance screen settings.
- `shadcn_blocks_manage_external_links` *(read/write)* — Reads (`action: "get"`) or updates (`action: "set"`) external link rules (`new_tab`, `nofollow`, and domain `allowlist`).

### 8. Content, Page Block Tree, Insertion & Media Library
- `shadcn_blocks_list_content` *(read-only)* — Lists WordPress posts, pages, or public CPTs with status, permalink, modified date, and parsed Gutenberg block summary (`block_count`, `block_names`).
- `shadcn_blocks_get_post_blocks` *(read-only)* — Parses and returns the structured Gutenberg block tree (`name`, `attrs`, `innerBlocks`, and optional `raw_markup`) for a specific `post_id`.
- `shadcn_blocks_upsert_page_blocks` *(write)* — Creates a new post/page (defaults to `draft`) or updates an existing `post_id` by appending, prepending, or replacing Gutenberg `blocks_markup` and/or a registered Shadcn `pattern_slug`, then purges JIT CSS cache.
- `shadcn_blocks_manage_media` *(read/write)* — Lists/searches WordPress Media Library attachments (`action: "list"` with dimensions, MIME type, URL, alt text) or updates `alt_text`, `title`, `caption`, and `description` (`action: "update"`).

### 9. WooCommerce WooKit & Product Catalog
- `shadcn_blocks_get_shop_kit` *(read-only)* — Reads all WooKit settings: dynamic cart notice, 1-click checkout order bump, custom add-to-cart button labels, variable price format (`range|low|high`), swatches, snackbar notices, catalog mode, show variations, and checkout field hiding.
- `shadcn_blocks_update_shop_kit` *(write)* — Updates any subset of WooKit settings cleanly without overwriting unspecified keys.
- `shadcn_blocks_query_products` *(read-only)* — Queries WooCommerce products by `search`, `category`, `stock_status`, `featured`, `min_price`, and `max_price` (returns ID, name, SKU, pricing, stock, categories, and permalink when WooCommerce is active).

### 10. JIT CSS Cache & Config Portability
- `shadcn_blocks_purge_jit_cache` *(write)* — Flushes all cached per-block JIT CSS transients and returns updated cache stats.
- `shadcn_blocks_export_config` *(read-only)* — Exports full plugin JSON bundle (`settings`, `blocks`, `modules`, `shop_kit`).
- `shadcn_blocks_import_config` *(write)* — Imports a plugin JSON bundle safely and purges JIT cache.

## MCP Resources & Prompts

- **Resources**: `shadcn://skills.md`, `shadcn://blocks/skills.md`, `shadcn://status`
- **Prompts**: `shadcn_blocks_audit_stack`, `shadcn_blocks_build_conversion`, `shadcn_blocks_configure_wookit`

## Operating Rules for AI Agents

1. **Check status first**: Call `shadcn_blocks_get_status` to know whether the plugin is in Companion Mode (deferring palette tokens to Shadcn WP Theme) or Standalone Mode, and whether WooCommerce is active.
2. **Disable unused blocks for minimal footprint**: Use `shadcn_blocks_list_blocks` by `category` and disable unused categories (for example, `woocommerce` blocks on non-commerce sites) via bulk `shadcn_blocks_toggle_block`.
3. **Use real pattern markup**: Call `shadcn_blocks_list_patterns` with `include_content: true` when assembling pages so block attributes and class names match the plugin's zero-React SSR templates.
4. **Purge JIT cache after CSS/token changes**: `shadcn_blocks_update_tokens` and `shadcn_blocks_import_config` purge automatically; call `shadcn_blocks_purge_jit_cache` after manual edits or bulk block changes.
5. **Preserve WooKit keys**: `shadcn_blocks_update_shop_kit` supports partial updates — pass only the sections you want to change.

## WP-CLI Equivalents

```bash
wp shadcn-blocks list
wp shadcn-blocks enable <slug>
wp shadcn-blocks disable <slug>
wp shadcn-blocks style <vega|nova|maia|lyra|mira|luma|sera|rhea>
wp shadcn-blocks cache flush
wp shadcn-blocks export --file=shadcn-blocks.json
wp shadcn-blocks import shadcn-blocks.json
```
