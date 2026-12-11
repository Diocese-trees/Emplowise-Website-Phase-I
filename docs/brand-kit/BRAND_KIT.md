# Emplowise Brand Kit 2026

The brand system as it should be built, held up against the system as it is
built today. Where the live stylesheets drift from the specification, the
difference is named in section 04 rather than smoothed over. Hex values are
lowercase in CSS and uppercase in print specifications; they are the same
colours.

## 01 Brand Essence

**Tagline (editorial only).** Helping SMEs & Startups manage their resources, talent, and prospects strategically. *(Brand Kit 2026 lock: use in editorial copy and headlines; never attach any tagline to logo lockups.)*

**Philosophy.** Empower people. Simplify work. Build momentum.

**Essence.** Senior HR structure without the single 9-to-5 HR hire. Emplowise is a coordinated remote HR and custom AI ERP partner for startups and SMEs in Pakistan (operating out of Karachi, Pakistan with remote nationwide delivery), sold on published monthly retainers and clear written scope.

**Personality.** Calm, exact, accountable. It explains rather than impresses. It
would rather say "confirmed in writing after your Free HR Audit" than invent a
number. It never sounds like a consultancy pitching transformation, and it never
sounds like a job board chasing clicks.

**Two audiences, one system.** B2B buyers (founders and SME owners) are primary.
Career pivoters and early career candidates using EmploStart are secondary. The visual system is
identical for both; the density and the call to action are not. A buyer page
ends in an audit booking. A tool page ends in using a tool.

**What the brand refuses.** Neck-breaking hero animation, neon glows, gradient
washes used as decoration, blurred drop shadows, invented client logos, fake
dashboards, stock photography of handshakes, and any claim with no evidence
behind it.

## 02 The Logo

Vector SVG masters and raster fallbacks ship in `public/img/` across light and reverse grounds. Every lockup excludes taglines so the geometric interlocking "E" and wordmark stay crisp from favicon scale to desktop navigation.

| Lockup | Use | Files in `public/img/` |
| --- | --- | --- |
| Primary lockup, horizontal | Light grounds (`#FAF9F6`, `#FFFFFF`, `#F2EFE9`) | `emplowise-horiz.svg`, `emplowise-horiz-375.webp`, `emplowise-horiz-250.webp`, `logo-primary.png` |
| Reverse lockup, horizontal | Navy `#081B3E` or midnight `#050F26` grounds, dark mode | `emplowise-reverse.svg`, `logo-reverse-375.webp`, `logo-reverse.png` |
| Stacked & wordmark lockups | Centered plates, covers, EmploStart lockups | `emplowise-stacked.svg`, `emplowise-stacked-400.webp`, `emplowise-wordmark.svg`, `emplowise-wordmark-reverse.svg`, `emplostart-horiz.svg`, `emplostart-stacked.svg` |
| Standalone icon | Collapsed sidebar rail, favicon, small square placements | `logo-mark.svg`, `logo-mark-reverse.svg`, `logo-mark.png`, `public/favicon.png`, `public/favicon.ico` |

Construction: an isometric, interlocking "E" made from Navy `#081B3E` plates whose split is picked out by an emerald wedge, paired with an uppercase EMPLOWISE wordmark. Never separate the wordmark from the mark inside horizontal lockups, never re-letter it in another typeface, and never attach taglines to any logo asset.

**Do not.** Recolour the mark, add a gradient to it, outline it, place it on a
busy photo, crop it, rotate it, add a shadow, rebuild it from type, or use the
reverse lockup on a light ground.

## 03 Space and Use

**Clear space.** X equals the cap height of the wordmark EMPLOWISE. Keep X of
empty space on all four sides of any lockup. Nothing enters that zone: no type,
no rules, no image edge, no button border.

**Minimum size.** 24 mm wide in print. 96 px wide on screen for the horizontal
lockup. Below 96 px, use the standalone icon instead of shrinking the wordmark
into illegibility.

**Placement.** Top left in the site header and in documents, centred on cover
pages where the cover is otherwise empty. Never bottom right, never over a
gradient, never inside a rounded card that crops the mark.

**Contrast.** Primary lockup on white, mist or ice. Reverse lockup on navy or
deep teal. On photography, use a solid navy plate behind the reverse lockup
rather than a scrim.

**Co-branding.** A partner mark sits at the same optical height, separated by
2X, with Emplowise first unless a signed agreement says otherwise. No lockup is
created by merging the two marks.

## 04 Colour System

Brand Kit 2026 uses twelve approved editorial swatches (`DESIGN.md` and `public/css/tokens.css`). Neon cyan, violet, magenta gradients and glow shadows are retired.

| Swatch | HEX | RGB | Role |
| --- | --- | --- | --- |
| Authority Navy | `#081B3E` | 8, 27, 62 | Primary brand ink, headings, featured plates, reverse header/slide grounds |
| Midnight Ink | `#050F26` | 5, 15, 38 | Dark mode canvas ground and mobile browser theme chrome |
| Warm Alabaster | `#FAF9F6` | 250, 249, 246 | Primary light canvas ground |
| Gallery White | `#FFFFFF` | 255, 255, 255 | Elevated card surface and crisp editorial tables |
| Warm Stone | `#F2EFE9` | 242, 239, 233 | Subtle alternating surface and table row banding |
| Hairline Sand | `#E2DFD7` | 226, 223, 215 | Crisp 1 px card and section borders |
| Charcoal Ink | `#1C2434` | 28, 36, 52 | Primary body text on light grounds |
| Muted Graphite | `#525B6C` | 82, 91, 108 | Secondary body text and captions |
| Forest Emerald | `#065F46` | 6, 95, 70 | Primary CTA button fill (`7.48:1` AAA contrast with white) |
| Signal Emerald | `#047857` | 4, 120, 87 | Focus rings, accent kickers, inline semantic positive states |
| Sage Mist | `#EDF5F1` | 237, 245, 241 | Highlight surface band and EmploStart surface wash |
| Warm Ochre / Risk Crimson | `#92400E` / `#991B1B` | 146, 64, 14 / 153, 27, 27 | Scope warnings and inline validation error text |

### WCAG pairings & CSS token reconciliation

All twelve swatches match `public/css/tokens.css` 1:1. Legacy `--grad-teal`, `--grad-brand` and `--glow-aqua` cyan wash tokens were replaced with solid Forest Emerald `#065F46` and flat `1px` Hairline Sand borders, eliminating the old `1.8:1` cyan button contrast defect (`White #FFFFFF` on `Forest Emerald #065F46` measures **7.48:1 AAA**; `Authority Navy #081B3E` on `Warm Alabaster #FAF9F6` measures **16.2:1 AAA**; `Charcoal Ink #1C2434` on `Gallery White #FFFFFF` exceeds **14:1 AAA**).

## 05 Typography

Two self-hosted Latin families, bundled locally in `public/fonts/` with zero third-party font CDNs (`font-src 'self'`).

| Role | Family | Weights | Files |
| --- | --- | --- | --- |
| Display and headings | Outfit | 600, 700 | `public/fonts/outfit-latin.woff2` |
| Body and UI | Plus Jakarta Sans | 400, 500, 600 | `public/fonts/jakarta-fdb05bf0-latin.woff2` |

**Fallbacks.** Outfit falls back to Helvetica Neue and Arial; Plus Jakarta Sans falls back to Segoe UI and system-ui (Word/PowerPoint documents fall back to Arial and Calibri). Zero Montserrat CDN calls remain.

## 06 Type Hierarchy

Print and deck sizes in points, web sizes in `rem` at a 16 px root.

| Level | Print and deck | Web | Weight | Colour |
| --- | --- | --- | --- | --- |
| Cover title | 30 pt, line 1.05 | n/a | Montserrat 800 | Navy, or white on navy |
| H1 | 24 to 26 pt | `clamp(2rem, 4.2vw, 2.875rem)` | Montserrat 800, line 1.06 | Navy |
| H2 | 15 to 16 pt | `clamp(1.55rem, 2.8vw, 2rem)` | Montserrat 800 | Navy or deep teal |
| H3 | 12 pt | `clamp(1.1rem, 1.5vw, 1.25rem)` | Montserrat 700 | Navy |
| H4 | 10.5 pt bold | `1.05rem` | Montserrat 700 | Navy |
| Body | 10.5 pt, line 1.35 | `1rem`, line 1.65 | Plus Jakarta Sans 400 | Slate `#1E293B` |
| Small print | 8.5 pt | `0.85rem` | Plus Jakarta Sans 400 | Slate, 70 percent |
| Label and kicker | 8 pt, uppercase, `0.08em` tracking | `0.78rem` | Plus Jakarta Sans 600 | Deep teal or teal |

Alignment: left. No centred paragraphs longer than two lines. No justified text
in web or Office output, because justification opens rivers at narrow widths.
Hyphenation stays off; the copy is short enough to break naturally.

## 07 On Every Surface

**Approved grounds.** Warm Alabaster `#FAF9F6` (light canvas), Gallery White `#FFFFFF` (cards and documents), Warm Stone `#F2EFE9` (table banding), Sage Mist `#EDF5F1` (EmploStart highlights), Authority Navy `#081B3E` (covers and hero/featured plates), and Midnight Ink `#050F26` (web dark mode only).

| Surface | Ground | Type | Notes |
| --- | --- | --- | --- |
| Website, light | Warm Alabaster / Gallery White | Authority Navy and Charcoal Ink | 1 px Hairline Sand `#E2DFD7` borders, zero drop shadows |
| Website, dark | Midnight Ink `#050F26` | `#E9EFF8` and Emerald/Sage accents | Pre-paint hashed bootstrap, never inverted |
| DOCX | White with Warm Stone banding | Authority Navy H1, Forest Emerald H2 | Repeat header rows, never split rows across pages |
| PPTX | Slide-by-slide Navy, White, Warm Stone, Forest Emerald | High-contrast white or navy per ground | Native shapes only, zero internal verification tags on slide faces |
| LinkedIn / Email | White or Authority Navy | Navy or white | Zero taglines on logo lockups; Karachi, Pakistan only |

**Print safety.** Keep a 12 mm margin on A4, never place type inside 8 mm of the
trim, and convert dark grounds to a rich navy rather than a flat 100 K black.
Navy `#081B3E` at 87/56/0/76 is a rich build; ask the printer to confirm total
ink coverage.

**Motion.** Web motion is limited to short opacity and transform transitions
(`--dur-fast: 0.22s`, `--dur: 0.42s`), all disabled under
`prefers-reduced-motion: reduce`. Documents and decks do not animate.
