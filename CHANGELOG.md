# Changelog

All notable changes to **Shadcn Basecoat Blocks** will be documented in this file.
The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/).

## [0.4.1] - 2026-12-17

### Fixed
- Removed unused `sprintf` guard in `blocks/query-grid/edit.js`.

### Added
- Compiled production `build/` assets for all 30 blocks, global editor extensions, and minified Tailwind/Basecoat stylesheets.
- `uninstall.php`, `wpml-config.xml`, `README.md`, and `CHANGELOG.md`.

## [0.4.0] - 2026-12-17

### Added
- 5 dynamic, form, and utility blocks: `query-grid`, `timeline`, `form`, `login-form`, and `map`.
- Global block extensions (`inc/block-extensions.php`, `src/extensions/index.js`): per-block Shadcn style override, responsive device visibility, conditional display rules, entrance animations, cross-page Copy/Paste Styles, and role-based design locks.
- Dynamic content binding (`inc/dynamic-data.php`) for WP Core, Post Meta, ACF, Meta Box, Pods, Taxonomy, and WooCommerce.
- `shadcn_form_entry` CPT, rate-limited AJAX submission handler, webhooks, and CSV export (`inc/forms.php`).
- Public & admin REST API endpoints under `shadcn-blocks/v1` (`inc/rest-api.php`).
- WordPress Abilities API (`wp_abilities_api_init`) & JSON-RPC 2.0 MCP Server (`inc/abilities-mcp.php`).
- WP-CLI command suite `wp shadcn-blocks` (`inc/cli.php`).

## [0.3.0] - 2026-12-17

### Added
- 13 interactive, navigation, and marketing blocks: `slider`, `show-more`, `toast`, `table-of-contents`, `search`, `cta`, `testimonial`, `avatar-group`, `team-member`, `logo-cloud`, `countdown`, `counter`, and `social-share`.
- 8 deferred modular vanilla JS files (`< 2 KB` each) and automatic `the_content` heading anchor injection for Table of Contents.

## [0.2.0] - 2026-12-17

### Added
- 12 layout, typography, and media blocks: `section`, `row`, `split-content`, `spacer`, `shape-divider`, `horizontal-scroller`, `heading`, `blockquote`, `icon-list`, `icon`, `gallery`, and `video-popup`.
- 4 deferred modular vanilla JS files (`scroller.js`, `typed.js`, `lightbox.js`, `video-popup.js`).

## [0.1.0] - 2026-12-17

### Added
- Initial plugin scaffold, Git repository, and copied WordPress Agent Skills (`.agents/skills/`).
- 6 official Shadcn structural styles (`Vega`, `Nova`, `Maia`, `Lyra`, `Mira`, `Luma`) with live switcher and Basecoat tokens.
- JIT Scoped CSS cache engine (`Shadcn_Blocks_JIT_CSS`), inline Lucide SVG icon registry, conditional asset loader, and shadcn/ui styled admin dashboard.
