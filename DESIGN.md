# Emplowise Design System (`DESIGN.md`)

> Single source of truth for visual tokens, typography, layout structure, and accessibility floor (aligned with **Brand Kit 2026** and `ui-ux-web-craft`).

## 1. Color Tokens (`public/css/tokens.css`)

| Role | Token | Light Hex | Dark Hex (`data-theme="dark"`) |
| :--- | :--- | :--- | :--- |
| Page Ground | `--offwhite` / `--surface-canvas` | `#FAF9F6` (Warm Alabaster) | `#050F26` (Midnight Ink) |
| Card Surface | `--surface-card` | `#FFFFFF` (Gallery White) | `#08182F` |
| Subtle Surface | `--ice` / `--surface-2` | `#F2EFE9` (Warm Stone) | `#0A1D38` |
| Hairline Border | `--border-subtle` / `--line` | `#E2DFD7` (Hairline Sand) | `rgba(148, 163, 184, 0.16)` |
| Primary Brand Ink | `--navy` | `#081B3E` (Authority Navy) | `#E9EFF8` |
| Body Text | `--slate` | `#1C2434` (Charcoal Ink) | `#E9EFF8` |
| Muted Text | `--ink-muted` | `#525B6C` (Muted Graphite) | `#A9B8CC` |
| Primary CTA Fill | `--emerald-forest` | `#065F46` (Forest Emerald, 7.48:1 AAA) | `#065F46` |
| Accent / Focus | `--emerald-signal` | `#047857` (Signal Emerald) | `#5EEAD4` (Aqua/Sage highlight) |
| Highlight Surface | `--sage-mist` | `#EDF5F1` (Sage Mist) | `#0E2444` |
| Warning / Gate | `--warning` | `#92400E` (Warm Ochre) | `#F59E0B` |
| Error | `--danger` | `#991B1B` | `#F87171` |

## 2. Typography

- **Display & Headings**: `Outfit` (600, 700), self-hosted at `/fonts/outfit-latin.woff2` (`--font-display`).
- **Body & UI**: `Plus Jakarta Sans` (400, 500, 600), self-hosted at `/fonts/jakarta-fdb05bf0-latin.woff2` (`--font-body`).
- **Line Measure**: `--prose: 65ch` (strictly under 80 characters).

## 3. Layout Concept

- **Desktop (`1200px+`)**: Collapsible left sidebar (`--rail-w: 236px` expanded ↔ `72px` collapsed icon rail, persisted in `localStorage`) + editorial single-column/grid bands (`--shell: 1140px`).
- **Tablet & Mobile (`< 1200px`)**: Sticky top header (`--header-h: 64px`) with accessible focus-trapped drawer below `1041px`.

## 4. Accessibility & Motion Floor

- **Contrast**: `>= 4.5:1` for body copy, `7.48:1` AAA on Forest Emerald primary CTAs.
- **Tap Targets**: `>= 44×44px` on interactive mobile controls.
- **Focus**: Visible `:focus-visible` ring (`2px solid var(--emerald-signal)`).
- **Motion**: GPU-composited `opacity` and `transform` only (GSAP 3 + CSS transitions), completely disabled or simplified under `@media (prefers-reduced-motion: reduce)`.
