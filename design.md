# MedShop — Design System & UI/UX Guide

> **Toko Alat Kesehatan** · design direction: *"Apothecary modern"*
> Warm paper surfaces, deep pine green, terracotta accents, serif display type.
> Document version 1.0 — applies to the entire application (storefront + admin panel).

---

## 1. Design Direction

MedShop is a health-equipment store. Medical products demand **trust, calm, and clarity** — not loud e-commerce noise. The design language borrows from the visual world of an apothecary: warm, material, hand-crafted surfaces paired with a quiet, confident green — the color of pharmacy signage, clinic scrubs, and healing.

| Attribute | Choice |
|---|---|
| Mood | Calm, trustworthy, warm, precise |
| Color story | Paper + pine green + terracotta |
| Type story | Fraunces (editorial serif) + Plus Jakarta Sans (Indonesian-designed UI sans) |
| Icon system | Material Symbols Rounded, one consistent stroke |
| Shape language | Softly rounded (8–28px), mixed radii for depth |
| Texture | Subtle grain, ambient radial glows, tinted shadows |

### Principles

1. **Trust first.** Prices in tabular figures, stock truthfully shown ("Stok habis" is a designed state, not an error), no fake urgency, no exclamation marks.
2. **One accent.** Pine green is *the* brand color. Terracotta appears only for prices and the cart badge — never as a competing theme.
3. **Surfaces over borders.** Cards earn elevation through tinted shadows and background color, not heavy outlines.
4. **Indonesian by default.** Copy is Indonesian, `lang="id"`, `Rp` formatting with `id-ID` grouping.
5. **Every state is designed.** Empty carts, empty search, out-of-stock, form errors, and post-action confirmations all have a composed UI — nothing falls back to a browser default or `alert()`.

---

## 2. Color Palette

All tokens live in `css/design-system.css` under `:root`.

### Neutrals — warm paper family

| Token | Value | Usage |
|---|---|---|
| `--bg` | `#f6f4ee` | Page background (warm paper, never pure gray) |
| `--bg-deep` | `#efece3` | Deeper sections, file-input fills |
| `--surface` | `#ffffff` | Cards, drawers, tables |
| `--surface-2` | `#f1eee6` | Table headers, subtle fills |
| `--ink` | `#1c2a23` | Primary text (pine-tinted charcoal) |
| `--ink-soft` | `#41504a` | Secondary text |
| `--muted` | `#6b7871` | Captions, hints, placeholders |
| `--line` | `#e5e0d4` | Hairline borders |
| `--line-strong` | `#d6cfc0` | Input borders |

### Brand

| Token | Value | Usage |
|---|---|---|
| `--primary` | `#1f6b4c` | Primary buttons, links, active nav |
| `--primary-hover` | `#19593f` | Hover state |
| `--primary-deep` | `#12402c` | Logo gradient, auth brand panel |
| `--primary-soft` | `#e3efe7` | Soft buttons, chips, icon hover |
| `--accent` | `#b25d30` | **Prices only**, cart badge, receipt total |
| `--accent-soft` | `#f6e8dd` | Price-adjacent fills |

### Status

| Token | Value | Usage |
|---|---|---|
| `--success` / `--success-soft` | `#2e7d5b` / `#e2efe8` | "Stok tersedia", success alerts |
| `--danger` / `--danger-soft` | `#b3402f` / `#f8e5e1` | Errors, delete, out-of-stock |
| `--warning` / `--warning-soft` | `#a9781f` / `#f7eeda` | Reserved for low-stock states |

### Rules
- Never mix warm and cool grays — every neutral is tinted warm.
- Pure black `#000` is banned; shadows are `rgba(28, 42, 35, …)` (pine-tinted).
- Never use two accent colors in one view. Terracotta is for prices; that's it.

---

## 3. Typography

Google Fonts, loaded once per page head:

- **Fraunces** (`opsz, wght 600–700`) — display serif for headlines. Gives the store an editorial, apothecary character. Set with `-0.02em` tracking and tight line-height (`1.06–1.15`), `text-wrap: balance` to prevent orphans.
- **Plus Jakarta Sans** (`400–800`) — UI sans, designed by Tokotype for Jakarta. It is *Indonesian* — the right voice for an Indonesian store. Used for body, buttons, forms, tables.

### Type scale

| Level | Font | Size | Weight | Tracking |
|---|---|---|---|---|
| Hero display | Fraunces | `clamp(2.1rem, 5.2vw, 3.5rem)` | 600 | `-0.025em` |
| Page h1 | Fraunces | `clamp(1.9rem, 3.4vw, 2.7rem)` | 600 | `-0.015em` |
| h2 | Fraunces | `clamp(1.45rem, 2.4vw, 1.9rem)` | 600 | `-0.015em` |
| h3 | Fraunces | `1.25rem` | 600 | `-0.015em` |
| Card title | Fraunces | `1.05–1.2rem` | 600 | `0` |
| Body | Plus Jakarta Sans | `0.95–1.06rem` | 400 | — |
| Label / small caps | Plus Jakarta Sans | `0.72–0.875rem` | 600–700 | `+0.04–0.05em` uppercase (badges, table heads) |
| Price | Plus Jakarta Sans | `1.05rem` | 800 | `-0.01em`, `tabular-nums` |

### Rules
- Sentence case everywhere. No ALL-CAPS headers; uppercase is reserved for badges and table headers.
- All prices use `font-variant-numeric: tabular-nums` — columns of prices align like a ledger (trust!).
- Body copy max-width ≈ 48–60ch (`max-width: 60ch` on `.page-sub`, `48ch` on `.hero-sub`).
- Weights used: 400/500/600/700/800 — never only 400 and 700.

---

## 4. Space, Radius, Shadow

### Spacing
- Base rhythm: 4px grid. Section padding: `clamp(32px, 5vw, 52px)+` — generous, asymmetric (bottom padding optically larger than top).
- Container: `--container: 1240px` + 24px inline padding; content never stretches edge-to-edge.

### Radius (mixed, never uniform)
| Token | Value | Used for |
|---|---|---|
| `--r-sm` | 8px | Badges, thumbnails, small controls |
| `--r-md` | 14px | Buttons, inputs, mini rows |
| `--r-lg` | 20px | Cards, panels |
| `--r-xl` | 28px | Hero card, register form, auth card |

Pills (999px) exist only for: search input, chips, qty counters. **Badges are square, not pills.**

### Shadows (tinted, never pure black)
```
--shadow-sm: 0 1px 2px rgba(28,42,35,.05), 0 3px 10px rgba(28,42,35,.05);
--shadow-md: 0 2px 6px rgba(28,42,35,.06), 0 14px 32px rgba(28,42,35,.10);
--shadow-lg: 0 4px 10px rgba(28,42,35,.08), 0 28px 56px rgba(28,42,35,.14);
```

---

## 5. Components

### Buttons — `css/design-system.css`
| Variant | Style | Used for |
|---|---|---|
| `.btn-primary` | Pine fill + tinted shadow | Primary action (Beli, Masuk, Tambah Produk) |
| `.btn-soft` | Pine-tinted translucent fill | Secondary action (Detail, Edit, Unduh Struk) |
| `.btn-ghost` | Border only | Tertiary action (Batal) |
| `.btn-danger` | Soft red fill | Destructive action (Hapus) |
| `.btn-link` | Text link | Inline actions |

Interaction contract: hover `translateY(-1px)` + deeper shadow, `:active` → `scale(0.97)` press, `:focus-visible` → 3px green ring, 180ms ease transitions. Never a bare `<button>` without a variant class.

### Forms
- `.field` = label + control stack, 6px gap, labels are 600-weight small caps-ish (`.875rem`).
- Inputs: 1.5px `--line-strong` border, 10px radius, focus = green border + 3px green halo.
- `.grid-2` for two-column form layouts (collapses to 1 column under 640px).
- `.radio-group` uses `accent-color: var(--primary)`.
- `.file-field` gets a dashed drop zone with a styled file-selector button.
- Errors render inline via `.alert.alert-error` — `window.alert()` is banned.

### Alerts
Icon + message, soft tinted background, tinted border. `alert-error`, `alert-success`, `alert-info`. Success copy is confident and calm — no exclamation marks.

### Cards
`background: surface` + 1px `--line` + `--shadow-sm`. Cards are used only where hierarchy needs elevation; flat sections use just the paper background.

### Badges
Square 6px radius, uppercase 700, `.72rem`:
- `.badge-cat` — category chip on product images
- `.badge-stock` (green dot) — stock available · `.badge-out` — "Habis"
- `.badge-accent` — reserved

### Tables (admin)
- Wrapped in `.table-wrap` (horizontal scroll on mobile — no data-lossy block-conversion).
- Headers: `--surface-2` bg, uppercase letter-spaced; body rows separated by hairlines; row hover warms to `#faf8f2`.
- `.num` cells right-aligned with tabular figures.
- `.thumb` = 56px rounded product image.
- Empty tables get a composed `.table-empty` message, never a bare row.

### Empty states
`.empty-state`: icon in rounded tile + serif heading + explanation + primary CTA. Used on: empty cart, no search results.

### Drawer (product detail) — replaces the old modal
- Slides from the right (`translateX` transform, springy cubic-bezier `0.22, 0.8, 0.28, 1`, 320ms).
- Backdrop: blurred pine-tinted overlay; closes on click or `Esc`; body scroll locked while open.
- Contains: image, category + stock badges, serif name, terracotta price, description, quantity stepper, add-to-cart CTA.

### Topbar (customer)
Sticky glass bar (`84%` white + `blur(14px)` + hairline). Logo mark = pine gradient squircle with a white medical cross, wordmark "Med**Shop**". Search lives only in the index hero (`?q=` pre-filled). Right: cart icon with terracotta count badge, user chip with avatar initial, logout icon / "Masuk" soft button. Logged-out state replaces logout with a labeled login button.

### Admin sidebar
Fixed 264px, deep-pine gradient (`#14382a → #0e2b1f`), logo top, nav links with active state (pine fill), logout pinned at bottom. Below 900px it becomes a horizontal strip. Page content sits in `.admin-main` with `margin-left: var(--sidebar-w)`.

### Auth pages (login, registrasi)
Split-screen: left brand panel (pine gradient + radial glows + grain overlay + serif headline + three trust points), right form panel on paper. Under 880px the brand panel becomes a 250px header. Errors render as inline alerts above the form. Every auth page has a "Kembali ke toko" link (no dead ends).

---

## 6. Layout Patterns

| Page | Layout |
|---|---|
| `index.php` | Hero (serif display, search, category chips, tilted product card visual) → 2-column catalog: product grid + sticky category sidebar with real counts |
| `keranjang.php` | 2-column: cart item cards (image, qty stepper, subtotal) + sticky summary card with payment method + add-more product list + receipt card |
| `dashboard.php` | Welcome header + 3 action tiles (icon tile, serif title, description, arrow link) |
| `admin.php` | Form card (`.grid-2` fields) + product table card |
| `edit_user.php` / `lihat_users.php` | Table card + edit form card |

### Product card anatomy (bottom-aligned CTAs)
```
[ category badge over image 4:3 ]
Nama produk (700, 1rem)
Deskripsi — clamped to 2 lines
Rp 1.250.000   ← terracotta, tabular
[ Detail (ghost) ] [ Beli (primary) ]   ← pinned to bottom
```

---

## 7. Motion & Interaction

- Durations: 150–250ms micro, 320ms drawer; easing `ease` for color, `cubic-bezier(0.22,0.8,0.28,1)` for transforms.
- Hover: cards lift 4px with deeper tinted shadow + image scales 1.05; buttons lift 1px; nav links tint.
- Press: buttons scale 0.97 (physical click feel).
- Focus: 3px `rgba(31,107,76,.45)` ring with 2px offset on everything keyboard-reachable (`.skip-link` included).
- Transitions only use `transform` and `opacity` for layout-moving animations — never `top/left/width/height`.
- `html { scroll-behavior: smooth }` for anchor jumps.

## 8. Accessibility

- `lang="id"` on every page; meaningful `<title>` per page.
- Skip links ("Langsung ke …") on every page, revealed on focus.
- All icons paired with `aria-label`/`aria-hidden` + text or visually-hidden labels.
- Form fields have real `<label for>` pairs; required attributes kept.
- Product images carry descriptive `alt` (product name).
- Drawer is `role="dialog"` `aria-modal="true"`, closes with `Esc`, locks body scroll.
- Alerts use `role="status"` / `role="alert"` appropriately.
- Contrast: `--muted` on `--bg` ≈ 4.6:1; `--primary` on white ≈ 6.4:1; white on `--primary` ≈ 5.8:1 — all AA.
- Touch targets ≥ 44px (icon buttons).

## 9. Responsive Behavior

| Breakpoint | Storefront | Admin |
|---|---|---|
| >1024px | Catalog grid + sticky sidebar | Sidebar 264px + content |
| ≤1024px | Catalog becomes single column, sidebar static | — |
| ≤760px | Hero visual hidden; grid goes 1 column | — |
| ≤900px | — | Sidebar becomes horizontal strip |
| ≤560px | Logo wordmark hides, search shrinks | — |
| ≤640px | `.grid-2` forms collapse | — |

## 10. Page-by-Page Notes

| File | What changed |
|---|---|
| `index.php` | New hero with real search + chips; product cards with badges/price/desc; drawer replaces modal; sidebar with per-category counts; composed empty state |
| `navbar.php` | Glass topbar, logo mark, pill search, cart count badge, user chip, labeled Masuk button |
| `login.php` / `login_admin.php` | Split-screen auth; inline errors replace `alert()`; back-to-store link |
| `registrasi.php` | Wide 2-column form card with radio group; inline errors |
| `registrasi_admin.php` | Admin layout + form card |
| `navbar_admin.php` | Deep-pine sidebar with active states |
| `dashboard.php` | Admin shell + action tiles |
| `admin.php` | Form card + data table; fixed image-upload bug on create |
| `keranjang.php` | Cart item cards + sticky summary + add-more list + receipt card |
| `edit_user.php` / `lihat_users.php` | Admin shell, data tables, form cards; flash message now actually displays |

## 11. Iconography

- **Inline SVG only** — no icon font, no network dependency. Icons render even when Google Fonts is blocked/offline (the old Material Symbols ligature font showed literal text like "search" when it failed to load).
- One helper: `icon('name', size)` in `service/icons.php` (included by every page via `require_once "service/icons.php";`). Emits a 24×24-viewBox stroke SVG (2px, round caps) inheriting `currentColor`.
- Stroke-based set, 16–24px, sized per context (buttons 18px, nav 21–24px, tiles 24px, alerts 20px). Never recolor per-state beyond the component's text color.
- To add an icon: add a path entry to the `$paths` map in `service/icons.php`.
- Images: `product_img_src($file)` in the same helper returns `upload/…` or a baked-in SVG placeholder — never emit a broken `<img>` for a missing product photo.

## 12. How to Extend

1. **Tokens**: edit `:root` in `css/design-system.css` — every page inherits.
2. **New page**: link `design-system.css` + a page stylesheet; reuse `.btn`, `.field`, `.card`, `.alert`, `.data-table` — never write new component CSS.
3. **New color**: prefer a shade of an existing family; if you must add a hue, add it to both light and soft variants.
4. **Copy**: Indonesian, sentence case, no exclamation marks, `Rp` + `number_format(…, 0, ',', '.')`.
5. **Never**: reintroduce `alert()`, inline `<style>` blocks, icon fonts (Font Awesome / Material Symbols), pill badges for categories, or pure-black shadows.

---

*"Kesehatan itu tenang. Tampilannya juga harus tenang."*
