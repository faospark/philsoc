analyze-css --file F:\server\htdocs\projects\philsocmicro\x-container\themes\philsoc\css\tar-ps-prime.css -p

# PhilSoc Utility CSS Map & Stackable Component Recipes

Full reference for composing pages and cards from existing Tailwind-like utilities in:
- `css/sassy/variables/_resets.scss` (`:root` variables & base typography)
- `css/sassy/variables/_colors.scss` (backgrounds, text, tinted callouts, inset accent shadows)
- `css/sassy/components/_modifiers.scss` (layout, spacing, radius, typography, elevation, pills)
- `css/sassy/content/_common-blocks.scss` (`.psm-stepper`, `.psm-step-num`, `.psm-badge-dot`, `.psm-notice-list`, `.psm-faq`)
- `css/sassy/content/_content-home-archive.scss` (`.fbox`, `.square`, `.b-icon`)
- `css/sassy/components/_darkmod.scss` (`body.darkmode` overrides)

> **Rule:** Avoid CSS `border` properties (`AGENTS.md`). Use `.accent-l-*` / `.accent-t-*` (inset `box-shadow`), `.card-shads`, and background contrast (`.fbox`, `.balice`, `.bg-tint-*`) instead.

---

## 1. Utility Inventory

### Surfaces & Elevation
| Class | Purpose |
| :--- | :--- |
| `.fbox` | Primary themed card surface (flips to `--card-bg` in dark mode) |
| `.balice` | Soft blue secondary surface (flips to `#0c2239` in dark mode) |
| `.bg-tint-yellow` / `.bg-tint-cyan` / `.bg-tint-green` | Subtle callout strip tints (auto-adjusted in dark mode) |
| `.accent-l-blue` / `.accent-l-cyan` / `.accent-l-yellow` / `.accent-l-green` | Borderless left accent bar via inset `box-shadow` |
| `.accent-t-blue` / `.accent-t-cyan` / `.accent-t-green` | Borderless top accent bar via inset `box-shadow` |
| `.card-shads` | Soft card elevation (auto-deepens in dark mode) |

### Layout & Flex
| Class | Purpose |
| :--- | :--- |
| `.dflex` / `.flex-me` | `display: flex; flex-wrap: wrap` |
| `.center-f` | `display: flex; justify-content: center; align-items: center` |
| `.ai-c` / `.ai-s` | `align-items: center` / `align-items: flex-start` |
| `.jc-sb` | `justify-content: space-between` |
| `.f-1` | `flex: 1 1 200px` (responsive equal-width card grid item) |
| `.f-noshrink` | `flex-shrink: 0` |
| `.gap-1` / `.gap-2` / `.gap-3` | `0.5rem` / `0.75rem` / `1rem` |
| `.p-rel` / `.p-abs` | `position: relative` / `position: absolute` |
| `.inline-block-me` | `display: inline-block !important` |

### Radius & Shape
| Class | Value |
| :--- | :--- |
| `.bords` | `8px` |
| `.bords-5` / `.corners` | `16px` |
| `.inline-radius` | `20px` |
| `.inline-radius-more` | `24px` |
| `.bords-pill` | `32px` |
| `.o` / `.circle` / `.circle-me` | `border-radius: 50%; aspect-ratio: 1 / 1; align-content: center` |

### Spacing
| Class | Value |
| :--- | :--- |
| `.mars-o` | `margin: 0 !important` |
| `.mb-0..5`, `.mr-0..5`, `.ml-0..5` | `0`, `0.5rem`, `1rem`, `1.5rem`, `2rem`, `2.5rem` |
| `.pads-r` / `.pads-1r` / `.pads-2r` | `0.5rem` / `1rem` / `2rem` |
| `.pads-b` | `0.5rem 1rem` |
| `.pads-c` | `1.5rem 1.8rem` |
| `.pill-sm` / `.pill-md` | `3px 10px` / `4px 10px` |

### Typography & Color
| Class | Purpose |
| :--- | :--- |
| `.font-alt` / `.font-body` | `var(--site-font-alt)` / `var(--site-font)` |
| `.font-1`, `.font-1_2`, `.font-1_5`, `.font-1_75`, `.font-2` | Font size scale in `rem` |
| `.fs-sm` / `.fs-xs` | `0.85rem` / `0.7rem` |
| `.fw-600` / `.fw-700` / `.fw-800` / `.black-me` | Font weights `600` / `700` / `800` / `900` *(note: `.bold-me` is `400 !important`)* |
| `.lh-relaxed` / `.lh-tight` | `line-height: 1.65` / `1.3` |
| `.upper` / `.track-wide` | `text-transform: uppercase` / `letter-spacing: 0.05em` |
| `.op-60` / `.op-90` | `opacity: 0.6` / `0.9` |
| `.fs-i` / `.u-link` | Italic / Forced underline |
| `.chd` | `var(--text-white, var(--psm51blue))` (auto-white in dark mode) |
| `.cdanger` / `.bdanger` | `#be123c` text (auto `#fda4af` in dark mode) / bg |
| `.cwhite` / `.cblue` / `.ccyan` / `.cgreen` / `.cyellow` | Text colors |
| `.c51blue` / `.c51cyan` / `.c51green` / `.c51yellow` | Brand variable text colors |
| `.psm51blue` / `.psm51cyan` / `.psm51loblue` / `.psm51yellow` / `.psm51green` | Brand variable background colors |

### Structural Helpers (`_common-blocks.scss`)
- `.psm-stepper` — vertical stepper container with dashed gradient rail (`::before`, no CSS `border`)
- `.psm-step-num` — `38px` step circle positioned on the rail (combine with `.circle.center-f.cwhite.font-alt.fw-700.font-1` + `.psm51*`)
- `.psm-badge-dot` (`.sm`) — `42px` (or `24px`) circular `!` alert dot (combine with `.circle.center-f.cwhite.f-noshrink.fw-800` + `.bdanger` / `.psm51cyan`)
- `.psm-notice-list` — padded `<ul>` with disc bullets for notice callouts

---

## 2. Stackable Component Recipes

### A. Important Notice Callout
```html
<blockquote class="fbox inline-radius pads-c mb-4 font-body lh-relaxed">
  <div class="dflex ai-c jc-sb gap-3 mb-2">
    <p class="mars-o font-alt font-1_2 fw-700 chd lh-tight">Notice Title</p>
    <span aria-hidden="true" class="psm-badge-dot circle center-f f-noshrink bdanger cwhite font-alt font-1_2 fw-800">!</span>
  </div>
  <p class="mb-2">Lead paragraph with <strong class="cdanger">warning highlight</strong>.</p>
  <ul class="balice bords-5 mars-o psm-notice-list">
    <li class="mb-1"><strong class="cdanger">Item 1:</strong> Details...</li>
    <li class="mb-0"><strong class="chd">Item 2:</strong> Details...</li>
  </ul>
</blockquote>
```

### B. 3-Phase Roadmap Card Row
```html
<div class="dflex gap-2 mb-4">
  <div class="balice f-1 bords-5 pads-b accent-t-blue">
    <span class="inline-block-me fs-xs fw-700 upper track-wide c51cyan">Phase 1 &bull; Steps 1–2</span>
    <p class="mars-o font-alt fw-700 font-1 chd">Card Title</p>
    <span class="fs-sm op-90">Short subtitle</span>
  </div>
</div>
```
*(Swap `accent-t-blue` for `accent-t-cyan` or `accent-t-green`.)*

### C. Connected Vertical Stepper Card
```html
<div class="psm-stepper">
  <div class="balice p-rel bords-5 pads-c card-shads mb-3">
    <span class="psm-step-num circle center-f psm51blue cwhite font-alt fw-700 font-1">1</span>
    <div class="dflex ai-c jc-sb gap-1 mb-1">
      <p class="mars-o font-alt font-1_2 fw-700 chd">Step Title</p>
      <span class="inline-block-me bords-pill pill-sm bdanger cwhite fs-xs fw-700 upper track-wide">Badge</span>
    </div>
    <p class="mb-2">Step instructions...</p>
  </div>
</div>
```
*(Use `.fbox` on the final card and `.psm51green` on its number circle to visually mark completion.)*

### D. Action Flow Chip Row
```html
<div class="dflex ai-c gap-1 fs-sm">
  <span class="bords-pill pill-md psm51blue cwhite fw-600">Login</span>
  <span class="font-1_2 fw-800 c51cyan lh-tight" aria-hidden="true">&rarr;</span>
  <span class="bords-pill pill-md psm51cyan cwhite fw-600">Payments</span>
</div>
```

### E. Tinted Tip / Info / Success Strip
```html
<!-- Tip (yellow) -->
<div class="bords pads-b bg-tint-yellow accent-l-yellow fs-sm">
  <strong>Tip:</strong> Details...
</div>

<!-- Info with dot (cyan) -->
<div class="dflex ai-s gap-2 bords pads-b bg-tint-cyan accent-l-cyan fs-sm lh-relaxed">
  <span aria-hidden="true" class="psm-badge-dot sm circle center-f f-noshrink psm51cyan cwhite fw-800 fs-sm">!</span>
  <div>Info text...</div>
</div>

<!-- Success (green) -->
<div class="bords pads-b bg-tint-green accent-l-green fs-sm">
  <strong>Digital Certificate:</strong> Details...
</div>
```
