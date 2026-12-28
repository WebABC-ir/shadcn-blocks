# Shadcn WP Blocks (`shadcn-blocks`)

A modern WordPress Gutenberg Block Suite plugin delivering the **shadcn/ui** design language, its **8 official structural styles** (`Vega`, `Nova`, `Maia`, `Lyra`, `Mira`, `Luma`, `Sera`, `Rhea`), and [**`shadcn-web`**](https://github.com/WebABC-ir/shadcn-web) (**`@ui-sdk/web`** Light DOM Web Components + pure CSS logical properties) with **zero React runtime on the public frontend**, **zero Lit**, and **zero jQuery dependencies**.

Part of the **WebABC Shadcn Suite**: [`shadcn-web`](https://github.com/WebABC-ir/shadcn-web) (111 Web Components) · [`shadcn-wp-theme`](https://github.com/WebABC-ir/shadcn-wp-theme) (Block Theme) · [`shadcn-blocks`](https://github.com/WebABC-ir/shadcn-blocks) (Companion & Standalone Block Suite).

---

## Key Capabilities

- **8 Official Shadcn Structural Styles (`[data-shadcn-style]`):** Switch globally or override **per block** between:
  - **Vega** — Classic balanced shadcn/ui geometry (`0.5rem` radius, `2.5rem` controls)
  - **Nova** — Compact SaaS & workflow density (`0.425rem` radius, `2.125rem` controls)
  - **Maia** — Soft, spacious, pill-friendly consumer UI (`0.875rem` cards, `9999px` buttons, `2.75rem` controls)
  - **Lyra** — Sharp, boxy developer/technical UI (`0px` corners, crisp borders, monospace labels/badges)
  - **Mira** — Ultra-dense dashboard & data-heavy tool layout (`0.35rem` radius, `1.875rem` controls)
  - **Luma** — Breathable, rounded, softly elevated modern OS surfaces (`0.75rem` radius, layered elevation)
  - **Sera** — Editorial serif-forward aesthetic with refined proportions
  - **Rhea** — Warm, tactile surface styling with elevated contrast
- **Zero React & Zero Lit Frontend Architecture (`shadcn-web` Powered):**
  - Pages without `shadcn-blocks/*` blocks ship **0 B** of plugin CSS and **0 B** of plugin JS.
  - Static blocks render server-side (`render.php`) with **0 B** of frontend JS.
  - 17 core interactive blocks (`tabs`, `popover`, `drawer`, `alert-dialog`, `combobox`, `toggle-group`, `navigation-menu`, `before-after`, `announcement-bar`, `show-more`, `back-to-top`, `code-block`, `countdown`, `counter`, `pricing-table`, `table-of-contents`, `gallery` lightbox) progressively enhance in place via self-hosted `shadcn-web` Light DOM ES modules (`assets/vendor/shadcn-web/`, loaded on demand with `wp_enqueue_script_module()` and deduplicated automatically with `shadcn-wp-theme` in Companion Mode).
  - Remaining specialized blocks load tiny deferred vanilla ES2022+ modules only when rendered.
- **Native LTR & RTL Support:** Pure CSS Logical Properties (`margin-inline-*`, `padding-inline-*`, `inset-inline-*`, `border-inline-*`, `text-align: start/end`) — zero separate `rtl.css` needed.
- **Global Extensions Across All Blocks:**
  - Per-block **Shadcn Style Override** (`inherit|vega|nova|maia|lyra|mira|luma|sera|rhea`)
  - **Responsive Visibility** (`Hide on Desktop / Tablet / Mobile`)
  - **Server-Side Conditional Display** (`logged_in`, `logged_out`, `user_role`, `date_range`, `query_param`, `post_type`, `cookie_exists`, `dynamic_field`)
  - **Custom Positioning & Overflow** (`relative`, `sticky`, `absolute`, top/inline-start offsets, `z-index`, `max-width`)
  - **Per-Block Scoped Custom CSS** (`selector { ... }` queued into 1-day TTL `Shadcn_Blocks_JIT_CSS`)
  - **Hover Micro-Interactions & Entrance Animations** (`lift`, `scale`, `glow`, `tilt-3d`, `fade*`, `zoom-in`, `prefers-reduced-motion` compliant)
  - **Cross-Page Copy/Paste Styles** & **Role-Based Design Lock**
- **Platform Suite:** 6 ready-to-use **Block Patterns**, **Per-Page Custom CSS** meta box, **Standalone Coming Soon / Maintenance Mode** (`503` / `200`), **WordPress Abilities API** (7 abilities), **MCP JSON-RPC 2.0 Server**, **REST API** (`shadcn-blocks/v1`), and **WP-CLI** (`wp shadcn-blocks`).

---

## Block Suite Catalog (97 Blocks)

The registered catalog contains 97 WordPress-native blocks (including `item`, `scroll-area`, `sidebar`, `navigation-menu`, `questionnaire`, `calendar`, `chart`, `combobox`, and `date-picker`).

| Block Slug | Title | Category | Frontend JS | Purpose |
| :--- | :--- | :--- | :--- | :--- |
| `shadcn-blocks/section` | Section / Container | Layout | `0 KB` | Universal container, surfaces, sticky mode, overlay, clickable card |
| `shadcn-blocks/row` | Multi-Column Row | Layout | `0 KB` | Responsive 1–6 col / asymmetric CSS Grid with mobile reversal |
| `shadcn-blocks/split-content` | Split Content | Layout | `0 KB` | Logical start/end media + InnerBlocks panel |
| `shadcn-blocks/spacer` | Responsive Spacer | Layout | `0 KB` | Per-device height tokens + optional hairline divider |
| `shadcn-blocks/shape-divider` | SVG Shape Divider | Layout | `0 KB` | Multi-layer SVG transitions (wave, curve, tilt, triangle, mountains, zigzag) |
| `shadcn-blocks/horizontal-scroller` | Horizontal Scroller | Layout | `0 KB` / `0.35 KB` gz | CSS scroll-snap track with optional prev/next controls |
| `shadcn-blocks/heading` | Advanced Heading | Typography | `0 KB` / `0.50 KB` gz | Eyebrow, gradient text, dynamic field binding, optional typed strings |
| `shadcn-blocks/enhanced-text` | Enhanced Editorial Text | Typography | `0 KB` | Multi-column body text with column rules, drop caps, highlight box |
| `shadcn-blocks/blockquote` | Editorial Blockquote | Typography | `0 KB` | Border-start/card/centered quotes + optional Click-to-Post on X |
| `shadcn-blocks/icon-list` | Icon List | Typography | `0 KB` | Multi-column Lucide icon list with semantic colors |
| `shadcn-blocks/advanced-image` | Advanced Image & Mask | Media | `0 KB` / `1.11 KB` gz | 10 CSS/SVG masks & blobs, overlays, hover filters, optional lightbox |
| `shadcn-blocks/image-overlay` | Image Overlay Card | Media | `0 KB` | Linked editorial media card with hover-reactive gradient scrim |
| `shadcn-blocks/icon` | Icon & Info Box | Media | `0 KB` | 50+ inline Lucide SVGs, 6 SVG animations (`draw`/`pulse`/etc.), Info Box |
| `shadcn-blocks/gallery` | Advanced Gallery | Media | `0 KB` / `1.11 KB` gz | Grid, Masonry, Collage, Offset, Stacked, Carousel + native Lightbox |
| `shadcn-blocks/video-popup` | Video Popup | Media | `0.77 KB` gz | Lazy-iframe YouTube/Vimeo/MP4 modal triggered on click |
| `shadcn-blocks/slider` | Content Slider | Interactive | `0.95 KB` gz | InnerBlocks carousel with responsive slides-per-view, swipe, RTL arrows |
| `shadcn-blocks/show-more` | Show More / Expand | Interactive | `0.39 KB` gz | Collapsible content area with fade gradient mask |
| `shadcn-blocks/toast` | Toast / Notification | Interactive | `0.56 KB` gz | Dismissible semantic toast in logical viewport corners |
| `shadcn-blocks/alert-dialog` | Alert Dialog | Interactive | `0.30 KB` gz | Confirmation/destructive native modal requiring explicit Cancel/Continue |
| `shadcn-blocks/tooltip` | Tooltip | Interactive | `0 KB` | Pure-CSS accessible hover/focus tooltip with logical placements |
| `shadcn-blocks/hover-card` | Hover Card | Interactive | `0 KB` | Pure-CSS floating profile or link preview card on hover/focus |
| `shadcn-blocks/toggle-group` | Toggle Group | Interactive | `0.46 KB` gz | Single or multi-select segmented toggle buttons with panel reveal |
| `shadcn-blocks/popup` | Popup / Trigger Modal | Interactive | `0.79 KB` gz | InnerBlocks modal with Click, Delay, Scroll %, or Exit-Intent triggers |
| `shadcn-blocks/table-of-contents` | Table of Contents | Navigation | `0 KB` / `0.44 KB` gz | Auto H2–H4 outline with anchor injection and optional scrollspy |
| `shadcn-blocks/search` | Command Search | Navigation | `0.94 KB` gz | Inline search or `Cmd/Ctrl+K` REST search command palette |
| `shadcn-blocks/pagination` | Shadcn Pagination | Navigation | `0 KB` | Semantic archive pagination styled with Shadcn buttons & RTL icons |
| `shadcn-blocks/cta` | Call to Action | Marketing | `0 KB` | Centered/split conversion banner with eyebrow and dual CTAs |
| `shadcn-blocks/features` | Features Showcase | Marketing | `0 KB` | Multi-column features & services showcase grid with icons & badges |
| `shadcn-blocks/steps` | Numbered Steps | Marketing | `0 KB` | Horizontal or vertical numbered process steps & onboarding stepper |
| `shadcn-blocks/empty-state` | Empty State | Marketing | `0 KB` | Dashed/solid empty-state card with icon, copy, and CTA actions |
| `shadcn-blocks/testimonial` | Testimonials | Marketing | `0 KB` | Grid or horizontal scroller of customer reviews with avatars & stars |
| `shadcn-blocks/avatar-group` | Avatar Group | Marketing | `0 KB` | Overlapping avatar stack with initials fallback & overflow badge |
| `shadcn-blocks/team-member` | Team / Author Profile | Marketing | `0 KB` | Manual profile or auto-bound post author card with social links |
| `shadcn-blocks/logo-cloud` | Logo Cloud & Marquee | Marketing | `0 KB` | Responsive logo grid or pure-CSS infinite marquee |
| `shadcn-blocks/countdown` | Countdown Timer | Marketing | `0.80 KB` gz | Fixed ISO date or Evergreen `localStorage` timer with expiry actions |
| `shadcn-blocks/counter` | Stat Counter & Ring | Marketing | `0.63 KB` gz | Scroll-triggered count-up with linear bar or SVG circle ring |
| `shadcn-blocks/social-share` | Social Share | Marketing | `0 KB` / `0.33 KB` gz | Zero-tracking share URLs + optional Copy Link button |
| `shadcn-blocks/query-grid` | Advanced Query Grid | Dynamic | `0 KB` / `1.34 KB` gz | Post/CPT loop (Grid/List/Masonry) with live search, sort, filters & Load More |
| `shadcn-blocks/data-table` | Data Table | Dynamic | `0 KB` / `0.59 KB` gz | Structured table with optional live search filter, sorting & sticky header |
| `shadcn-blocks/dynamic-list` | Dynamic List & Repeater | Dynamic | `0 KB` | Repeating list from taxonomies, post meta, ACF repeaters, or Meta Box |
| `shadcn-blocks/timeline` | Vertical Timeline | Dynamic | `0 KB` | Chronological milestone timeline |
| `shadcn-blocks/form` | Form Builder | Forms | `1.05 KB` gz | Conditional fields, radio/date/time, honeypot, CPT entries, auto-responder & webhooks |
| `shadcn-blocks/login-form` | Login / Account Card | Forms | `0 KB` | Shadcn styled WordPress login card & logged-in user summary |
| `shadcn-blocks/register-form` | Registration Form | Forms | `0.73 KB` gz | Front-end WordPress registration card with honeypot & auto-login |
| `shadcn-blocks/code-block` | Code Block & Gist | Utility | `0 KB` / `0.35 KB` gz | Syntax-framed code block with copy button or GitHub Gist embed |
| `shadcn-blocks/menu-list` | Food / Service Menu List | Utility | `0 KB` | Pricing/restaurant menu with badges & dotted price leaders |
| `shadcn-blocks/events` | Events & iCal Schedule | Utility | `0 KB` | Events schedule supporting manual entries or cached `.ics` iCal feeds |
| `shadcn-blocks/map` | Privacy-First Map | Utility | `0 KB` / `0.35 KB` gz | OpenStreetMap/Google Maps with click-to-load 0 KB facade |

---

## Requirements & Installation

- **WordPress:** `6.6+` (verified on WordPress `7.2`)
- **PHP:** `8.1+` (verified on PHP `8.5.13`)
- **Node.js:** `20+` (only needed to recompile editor scripts or CSS locally)

```bash
wp plugin activate shadcn-blocks
```

Configure blocks, switch between **Vega / Nova / Maia / Lyra / Mira / Luma / Sera / Rhea**, edit Global Custom CSS or Editor Canvas Width, toggle Maintenance Mode, import `ui.shadcn.com` CSS variables, and view form entries under **WP Admin → Shadcn Blocks**.

---

## REST API, Abilities API, MCP & WP-CLI

### WordPress Abilities API & MCP (`POST /wp-json/shadcn-blocks/v1/mcp`)
- `shadcn-blocks/list-blocks`
- `shadcn-blocks/toggle-block`
- `shadcn-blocks/get-tokens`
- `shadcn-blocks/update-tokens`
- `shadcn-blocks/purge-jit-cache`
- `shadcn-blocks/list-patterns`
- `shadcn-blocks/list-entries`

### WP-CLI Commands
```bash
wp shadcn-blocks list
wp shadcn-blocks enable <slug>
wp shadcn-blocks disable <slug>
wp shadcn-blocks style <vega|nova|maia|lyra|mira|luma|sera|rhea>
wp shadcn-blocks cache flush
wp shadcn-blocks export --file=shadcn-blocks.json
wp shadcn-blocks import shadcn-blocks.json
```

---

## Development & Syncing `shadcn-web`

```bash
# Sync self-hosted shadcn-web Light DOM Web Component ES modules
bun run sync:wc

# Build editor bundles, global extensions, and minified CSS
npm run build
```

## Modular Architecture (v0.17.0)

- **6 Gutenberg block categories** (`shadcn-layout`, `shadcn-interactive`, `shadcn-forms`, `shadcn-marketing`, `shadcn-data`, `shadcn-ecommerce`) with independent `forms` and `ecommerce` extension toggles.
- **Single-source `shadcn-web` v0.8.0 sync:** `bun run sync:wc` (`scripts/sync-shadcn-web.mjs`) syncs 56 entries across 7 canonical categories into `assets/vendor/shadcn-web/manifest.json`, consumed directly by `inc/core/assets.php`.
- **Domain-grouped `inc/`:** `inc/{core,editor,forms,commerce,features,api,admin}/` plus `.distignore` and root `index.php`.
