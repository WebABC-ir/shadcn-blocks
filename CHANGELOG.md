# Changelog

All notable changes to **Shadcn WP Blocks** will be documented in this file.
The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/).

## [0.17.4] - 2027-01-01

### Fixed
- Eliminate N+1 comment-meta queries in `shadcn_blocks_render_review_histogram()` (`inc/commerce/shop-kit.php`) by reading cached `$product->get_rating_counts()` first (with `update_comment_meta_cache => true` fallback).
- Enforce `http:` / `https:` URL protocol validation and add `referrerpolicy="strict-origin-when-cross-origin"` + `loading="lazy"` on variation video embeds in `assets/js/shop-kit.js`.
- Surface error snackbar notifications on failed Frequently Bought Together requests in `assets/js/shop-kit.js` instead of swallowing failures silently.
- Remove settled `AbortController` instances from `_convCtrls` in `assets/js/conversions.js` `.finally()` and rebuild minified `build/js/` bundles.
- Add PHP 8.1 trait-constant compatibility guardrail to `tests/smoke.php` (9 checks).

## [0.17.3] - 2027-01-01

### Changed
- Optimize 6 bounded `get_posts()` queries across `inc/forms/forms.php`, `inc/admin/admin.php`, and `inc/api/abilities-mcp.php` with `no_found_rows => true` and unnecessary cache disabling (`update_post_term_cache` / `update_post_meta_cache`) to eliminate `SQL_CALC_FOUND_ROWS` overhead.
- Modernize `package.json` `build:css` and `build` scripts from `node`/`npm run` to `bun`/`bun run`.

## [0.17.2] - 2027-01-01

### Added
- Add static smoke test suite (`tests/smoke.php`) verifying version parity, `.distignore` rules, security/secret/debug guardrails, and PHP 8.2+ compatibility.
- Add least-privilege GitHub Actions CI workflow (`.github/workflows/ci.yml`) running `php -l` and `php tests/smoke.php` on PHP 8.1, 8.2, and 8.4.
- Exclude `.github/` in `.distignore` for clean release packaging.

## [0.17.1] - 2027-01-01

### Fixed
- Clean up all 9 `shadcn_shop_kit_*` options, `shadcn_blocks_external_links_enabled`, and `_transient_bcx_qcard_*` query-card template transients in `uninstall.php`.
- Add `no_found_rows => true` and `update_post_term_cache => false` to the bounded `/form/entries` query in `inc/api/rest-api.php`.
- Document the inline `localStorage` fallback catch guard in `inc/core/tokens.php`.

## [0.17.0] - 2026-12-28

- Separated Gutenberg inserter into 6 domain categories and split `forms` and `ecommerce` extension modules.
- Consumed canonical `shadcn-web` v0.8.0 category catalog in `manifest.json` with full category-gated script-module registration.
- Organized `inc/` into 7 domain subdirectories (`core`, `editor`, `forms`, `commerce`, `features`, `api`, `admin`) and added `.distignore` + root `index.php` guard.

## [0.9.2] - 2026-12-25

### Fixed
- Catalog is 88 blocks. Query REST is rate-limited. Form configs are stored per post and form ID.
- Conversion metabox now saves schedule, UTM, referrer, cart minimum, cooldown, and click selector.
- Guest wishlist shortcode hydrates from localStorage. TOC render uses unique heading IDs.
- Query Grid exposes the price-range toggle, and conditional display includes dynamic fields.

## [0.7.1] - 2026-12-17

### Added
- Compiled production `build/` assets for all 48 blocks, expanded editor extensions, and minified Tailwind/Shadcn stylesheets.
- Updated `README.md`, `CHANGELOG.md`, `AGENTS.md`, and `wpml-config.xml` for full 48-block coverage.

## [0.7.0] - 2026-12-17

### Added
- Global Extensions upgrades: Per-Block Scoped Custom CSS (`bcxCustomCss`), Custom Positioning & Overflow (`bcxPosition`, `bcxTop`, `bcxInlineStart`, `bcxOverflow`), Hover Micro-Interactions (`lift`, `scale`, `glow`, `tilt-3d` via `tilt.js`), and expanded Conditional Display rules (`post_type`, `cookie_exists`).
- 6 pre-built Block Patterns (`inc/patterns.php`) under category `Shadcn WP`.
- Per-Page Custom CSS meta box (`inc/page-assets.php`).
- Standalone Coming Soon & Maintenance Mode (`inc/maintenance.php`) with `503`/`200` modes and admin bypass.
- Global Custom CSS & Editor Canvas Width settings (`inc/tokens.php`, `inc/assets.php`, `inc/admin.php`).
- Expanded WordPress Abilities API & MCP tools to 7 (`list-patterns`, `list-entries`).

## [0.6.0] - 2026-12-17

### Added
- 9 interactive, dynamic, and utility blocks: `data-table`, `toggle-group`, `code-block`, `popup`, `register-form`, `dynamic-list`, `pagination`, `menu-list`, and `events` (manual + cached `.ics` iCal feeds).
- Upgraded `query-grid` with live search, sort, result count, Grid/List/Masonry layouts, and Reset button.
- Upgraded `form` with `radio`, `date`, `time` fields, live conditional field visibility (`showIfField`/`showIfValue`), and optional `autoRespond` email.
- Added `POST /wp-json/shadcn-blocks/v1/auth/register` endpoint.

## [0.5.0] - 2026-12-17

### Added
- 9 UI, media, and typography blocks: `advanced-image` (10 CSS/SVG blob masks), `image-overlay`, `enhanced-text`, `features`, `steps`, `alert-dialog`, `tooltip`, `hover-card`, and `empty-state`.
- Upgraded `gallery` (`collage`, `offset`, `stacked`, `carousel` + per-image URLs), `icon` (6 SVG animations), `blockquote` (Click-to-Post on X), and `testimonial` (`scroller` layout + avatar images).

## [0.4.1] - 2026-12-17

### Fixed
- Removed unused `sprintf` guard in `blocks/query-grid/edit.js`.

### Added
- Compiled production `build/` assets for initial 30 blocks, global editor extensions, and minified Tailwind/Shadcn stylesheets.

## [0.4.0] - 2026-12-17

### Added
- Initial dynamic, form, and utility blocks (`query-grid`, `timeline`, `form`, `login-form`, `map`), global block extensions, REST API, Abilities/MCP server, and WP-CLI commands.

## [0.3.0] - 2026-12-17

### Added
- 13 interactive, navigation, and marketing blocks (`slider`, `show-more`, `toast`, `table-of-contents`, `search`, `cta`, `testimonial`, `avatar-group`, `team-member`, `logo-cloud`, `countdown`, `counter`, `social-share`).

## [0.2.0] - 2026-12-17

### Added
- 12 layout, typography, and media blocks (`section`, `row`, `split-content`, `spacer`, `shape-divider`, `horizontal-scroller`, `heading`, `blockquote`, `icon-list`, `icon`, `gallery`, `video-popup`).

## [0.1.0] - 2026-12-17

### Added
- Initial plugin scaffold, Git repository, 6 official Shadcn structural styles (`Vega`, `Nova`, `Maia`, `Lyra`, `Mira`, `Luma`), JIT Scoped CSS cache, inline Lucide SVGs, conditional asset loader, and admin UI.
