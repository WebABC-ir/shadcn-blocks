# Shadcn Basecoat Blocks (`shadcn-blocks`)

A modern WordPress Gutenberg Block Suite plugin delivering the **shadcn/ui** design language and its **6 official structural styles** (`Vega`, `Nova`, `Maia`, `Lyra`, `Mira`, `Luma`) via **Basecoat** (Tailwind CSS + CSS Logical Properties + modular vanilla ES2022+ JavaScript) with **zero React runtime on the public frontend** and **zero jQuery dependencies**.

Designed both as a **companion suite** extending the [Shadcn Basecoat Theme](https://github.com/WebABC-ir/shadcn-wp-theme) (25 theme blocks + 30 plugin blocks = **55 total Basecoat blocks**) and as a **standalone plugin** that works out of the box on any WordPress block or classic theme.

---

## Key Capabilities

- **6 Official Shadcn Structural Styles (`[data-shadcn-style]`):** Switch globally or override **per block** between:
  - **Vega** — Classic balanced shadcn/ui geometry (`0.5rem` radius, `2.5rem` controls)
  - **Nova** — Compact SaaS & workflow density (`0.425rem` radius, `2.125rem` controls)
  - **Maia** — Soft, spacious, pill-friendly consumer UI (`0.875rem` cards, `9999px` buttons, `2.75rem` controls)
  - **Lyra** — Sharp, boxy developer/technical UI (`0px` corners, crisp borders, monospace labels/badges)
  - **Mira** — Ultra-dense dashboard & data-heavy tool layout (`0.35rem` radius, `1.875rem` controls)
  - **Luma** — Breathable, rounded, softly elevated modern OS surfaces (`0.75rem` radius, layered elevation)
- **Zero React Frontend & 100/100 Lighthouse Architecture:**
  - Pages without `shadcn-blocks/*` blocks ship **0 B** of plugin CSS and **0 B** of plugin JS.
  - Static blocks render server-side (`render.php`) with **0 B** of frontend JS.
  - Interactive blocks conditionally enqueue only their deferred (`strategy: defer`, `in_footer: true`) vanilla JS module.
- **Measured Production Asset Sizes:**
  - `build/css/blocks.css`: **`4.44 KB` gzipped** (`22,182 B` raw)
  - `build/css/tokens.css` (standalone mode only): **`1.00 KB` gzipped** (`3,522 B` raw)
  - Every modular JS file (`assets/js/*.js`): **`0.33 KB` – `1.11 KB` gzipped**
- **Native LTR & RTL Support:** Pure CSS Logical Properties (`margin-inline-*`, `padding-inline-*`, `inset-inline-*`, `border-inline-*`, `text-align: start/end`) — zero separate `rtl.css` needed.
- **JIT Scoped CSS Cache:** Minified per-block scoped CSS cached in WP transients/object cache with 1-day TTL and automatic invalidation on `save_post` and settings updates.
- **Global Extensions Across All Blocks:** Responsive visibility (`Hide on Desktop/Tablet/Mobile`), Server-Side Conditional Display (`logged_in`, `logged_out`, `user_role`, `date_range`, `query_param`), Entrance Animations (`prefers-reduced-motion` compliant), Cross-Page Copy/Paste Styles, and Role-Based Design Locks.
- **WordPress 6.9+ / 7.2 Ready:** `block.json` (`apiVersion: 3`), WordPress Abilities API (`wp_abilities_api_init`), JSON-RPC 2.0 MCP Server, REST API (`shadcn-blocks/v1`), and WP-CLI (`wp shadcn-blocks`).

---

## Block Suite Catalog (30 Blocks)

| Block Slug | Title | Category | Frontend JS | Purpose |
| :--- | :--- | :--- | :--- | :--- |
| `shadcn-blocks/section` | Section / Container | Layout | `0 KB` | Universal container, surface tokens, sticky mode, overlay, clickable card |
| `shadcn-blocks/row` | Multi-Column Row | Layout | `0 KB` | Responsive 1–6 col / asymmetric CSS Grid with mobile reversal |
| `shadcn-blocks/split-content` | Split Content | Layout | `0 KB` | Logical start/end media + InnerBlocks panel |
| `shadcn-blocks/spacer` | Responsive Spacer | Layout | `0 KB` | Per-device height tokens + optional hairline divider |
| `shadcn-blocks/shape-divider` | SVG Shape Divider | Layout | `0 KB` | Multi-layer SVG transitions (wave, curve, tilt, triangle, mountains, zigzag) |
| `shadcn-blocks/horizontal-scroller` | Horizontal Scroller | Layout | `0 KB` / `0.35 KB` gz | CSS scroll-snap track with optional prev/next controls |
| `shadcn-blocks/heading` | Advanced Heading | Typography | `0 KB` / `0.50 KB` gz | Eyebrow, gradient text, dynamic field binding, optional typed strings |
| `shadcn-blocks/blockquote` | Editorial Blockquote | Typography | `0 KB` | Border-start, card, and centered pull-quotes |
| `shadcn-blocks/icon-list` | Icon List | Typography | `0 KB` | Multi-column Lucide icon list with semantic colors |
| `shadcn-blocks/icon` | Icon & Info Box | Media | `0 KB` | 50+ inline Lucide SVGs or sanitized custom SVG + Info Box card |
| `shadcn-blocks/gallery` | Advanced Gallery | Media | `0 KB` / `1.11 KB` gz | Grid/Masonry gallery with optional native `<dialog>` Lightbox |
| `shadcn-blocks/video-popup` | Video Popup | Media | `0.77 KB` gz | Lazy-iframe YouTube/Vimeo/MP4 modal triggered on click |
| `shadcn-blocks/slider` | Content Slider | Interactive | `0.95 KB` gz | InnerBlocks carousel with responsive slides-per-view, swipe, RTL arrows |
| `shadcn-blocks/show-more` | Show More / Expand | Interactive | `0.39 KB` gz | Collapsible content area with fade gradient mask |
| `shadcn-blocks/toast` | Toast / Notification | Interactive | `0.56 KB` gz | Dismissible semantic toast in logical viewport corners |
| `shadcn-blocks/table-of-contents` | Table of Contents | Navigation | `0 KB` / `0.44 KB` gz | Auto H2–H4 outline with anchor injection and optional scrollspy |
| `shadcn-blocks/search` | Command Search | Navigation | `0.94 KB` gz | Inline search or `Cmd/Ctrl+K` REST search command palette |
| `shadcn-blocks/cta` | Call to Action | Marketing | `0 KB` | Centered/split conversion banner with eyebrow and dual CTAs |
| `shadcn-blocks/testimonial` | Testimonials | Marketing | `0 KB` | Grid of customer reviews with inline SVG star ratings & avatars |
| `shadcn-blocks/avatar-group` | Avatar Group | Marketing | `0 KB` | Overlapping avatar stack with initials fallback & overflow badge |
| `shadcn-blocks/team-member` | Team / Author Profile | Marketing | `0 KB` | Manual profile or auto-bound post author card with social links |
| `shadcn-blocks/logo-cloud` | Logo Cloud & Marquee | Marketing | `0 KB` | Responsive logo grid or pure-CSS infinite marquee |
| `shadcn-blocks/countdown` | Countdown Timer | Marketing | `0.80 KB` gz | Fixed ISO date or Evergreen `localStorage` timer with expiry actions |
| `shadcn-blocks/counter` | Stat Counter & Ring | Marketing | `0.63 KB` gz | Scroll-triggered count-up with linear bar or SVG circle ring |
| `shadcn-blocks/social-share` | Social Share | Marketing | `0 KB` / `0.33 KB` gz | Zero-tracking share URLs + optional Copy Link button |
| `shadcn-blocks/query-grid` | Advanced Query Grid | Dynamic | `0 KB` / `0.83 KB` gz | Post/CPT loop with live REST taxonomy filters & Load More |
| `shadcn-blocks/timeline` | Vertical Timeline | Dynamic | `0 KB` | Chronological milestone timeline |
| `shadcn-blocks/form` | Form Builder | Forms | `0.82 KB` gz | AJAX form with honeypot, rate limit, DB entries, email & webhooks |
| `shadcn-blocks/login-form` | Login / Account Card | Forms | `0 KB` | Shadcn styled WordPress login card & logged-in user summary |
| `shadcn-blocks/map` | Privacy-First Map | Utility | `0 KB` / `0.35 KB` gz | OpenStreetMap/Google Maps with click-to-load 0 KB facade |

---

## Requirements & Installation

- **WordPress:** `6.6+` (verified on WordPress `7.2`)
- **PHP:** `8.1+` (verified on PHP `8.5.13`)
- **Node.js:** `20+` (only needed to recompile editor scripts or CSS locally)

1. Place this folder in `wp-content/plugins/shadcn-blocks`.
2. Activate via **WP Admin → Plugins** or WP-CLI:
   ```bash
   wp plugin activate shadcn-blocks
   ```
3. Configure blocks, switch between **Vega / Nova / Maia / Lyra / Mira / Luma**, import `ui.shadcn.com` CSS variables, and view form entries under **WP Admin → Shadcn Blocks**.

---

## REST API, Abilities API, MCP & WP-CLI

### WordPress Abilities API & MCP (`POST /wp-json/shadcn-blocks/v1/mcp`)
- `shadcn-blocks/list-blocks`
- `shadcn-blocks/toggle-block`
- `shadcn-blocks/get-tokens`
- `shadcn-blocks/update-tokens`
- `shadcn-blocks/purge-jit-cache`

### WP-CLI Commands
```bash
wp shadcn-blocks list
wp shadcn-blocks enable <slug>
wp shadcn-blocks disable <slug>
wp shadcn-blocks style <vega|nova|maia|lyra|mira|luma>
wp shadcn-blocks cache flush
wp shadcn-blocks export --file=shadcn-blocks.json
wp shadcn-blocks import shadcn-blocks.json
```

---

## Development & Publishing to GitHub

```bash
# Install dev dependencies & build production assets
npm install
npm run build

# Watch blocks during development
npm run start
```

To publish this local Git repository (with tags `v0.1.0`–`v0.4.1`) to GitHub:
```bash
gh auth login
gh repo create shadcn-blocks --public --source=. --remote=origin --push
git push origin --tags
```

Or using a manual remote URL:
```bash
git remote add origin https://github.com/<your-org>/shadcn-blocks.git
git push -u origin main --tags
```
