# Harsh Audit & Recovery Blueprint: Emplowise & EmploStart UI/UX, CSP, Navigation, FIFA Cards, Documentation & Roadmap

**Date:** 2026-12-14  
**Track:** `BLUEPRINT GATE` (Hard stop before modifying application source code)  
**Tags:** `[BUGFIX]`, `[UX/UI]`, `[ANIMATION]`, `[PERFORMANCE]`, `[BACKEND/WIRING]`

---

## 1. Harsh Live Website Audit (Verified Across Screenshots & DOM Inspection)

Auditing all 10 live URLs on `https://emplowise.vercel.app/` and `https://emplostart.vercel.app/` at `1440x900` Desktop Light and `390x844` Mobile AMOLED surfaced **10 concrete defects**:

1. **CSP Blocks Inline Theme Script on Every Page (`vercel.json`):** `vercel.json` emits `script-src 'self'` without the SHA-256 hash (`'sha256-8ico5A9bUdpj7LYdaAWYsKXFiultDG2H20RvV/2WsNg='`) of `ThemeBootstrap::SCRIPT`, causing a console error on every page load on Vercel.
2. **Broken SVG Renders on `/what-we-are-building/`:** `render-01-attendance-bot.svg` and `render-03-sales-performance.svg` fail SVG XML parsing (`naturalWidth === 0`), displaying a large black broken-image container in the center slide.
3. **Home Page Boxes & Missing Hook Opening (`home.blade.php`):** Replacing the clean full-stage typed hook question and logo opening with a small banner above a double-bordered outer box makes the landing view feel cramped and boxed in. The 3-card grid lacks a sequential client journey.
4. **Heavy Hierarchy Above Cluttered Team Cards (`team-showcase.blade.php`):** The dark hierarchy banner sits above the cards with thick lines, wrong squad numbers, non-rotating cards, and extra stat clutter instead of clean image-front / jersey-back cards.
5. **`content-visibility: auto` Blank Below-the-Fold Band (`base.css`):** Applying `content-visibility: auto` to `main > .section ~ .section` left lower sections such as `#notes` on `/docs/` unpainted until scrolled.
6. **Cramped `/docs/` Column Layout (`docs.blade.php`):** `.shell--narrow` squeezes 3-column `.docs-grid` cards into narrow tiles while leaving ~40% unused space on the right on desktop.
7. **New Pages Hidden From Main Sidebar (`header.blade.php`):** `/our-partners` and `/partners-wanted` sit only in the footer, making them hard to discover.
8. **Pricing Badges Wrapping (`why-emplowise.blade.php`):** Long badge text wraps across two stacked green pills inside Starter/Business/Custom headers on `1440px`.
9. **FAQ Search Usability (`faq.blade.php`):** Scrolling down leaves the search bar behind or pushes filter buttons awkwardly across mobile viewports.
10. **`EmploStart` Corrupted CSS & Floating Bottom Bar (`EmploStart/css/app.css`):** Lines 234-237 contain an orphaned CSS block fragment (`background: var(--ice)...}`), and `.bottom-nav` floats off the bottom viewport edge on desktop (`margin: 0 auto .65rem`) rather than staying flush-locked.

---

## 2. Planned Fixes & Upgrades (Ready Upon `APPROVE`)

### A. Home Landing Page (`/`)
- **Restore Strong Hook + Logo Opening:** Full clean viewport stage featuring the rotating typed pain-point question, Emplowise logo, `Meet Emplowise`, and core tagline with subtle dynamic highlight and zero boxed-in borders.
- **Unboxed 4 Connected HR Pillars:** Clean visual connector from the Emplowise mark to `Payroll`, `Performance Management`, `Policy & Documentation`, and `Recruitment` without outer wrapper clutter.
- **Stronger "Why Emplowise?" Section:** Sharp thesis statement, concise visual contrast cards (`Informal HR vs. Emplowise`), and verified operational benchmarks.
- **3-Step Roadmap (`Book a Call` -> `Let Us Assess` -> `Ask Team`):** Replace the 3 static cards with an interactive 3-step horizontal progression roadmap connecting `/free-hr-audit`, `/what-we-do#cost-calculation`, and `/contact` + Emplobot.
- **Student-Only "What Are We Building?" Spotlight:** Focus the EmploStart strip clearly on students and early-career graduates entering the market.

### B. Rotating Corporate FIFA Team Cards (`/team`)
- **Exact Squad Numbers & Names:**
  - **`10`** **Abdul Hadi** (Founder · Strategic Marketer & Project Lead)
  - **`11`** **Muhammad Farooq** (Co-Founder · Managing Director & Drafting)
  - **`03`** **Umama Jamal** (Co-Founder · Managing Director & Research)
  - **`09`** **Muhammad Ali** (Coach & Advisor · Brand Manager & Product Designer)
- **3D Rotating Cards (`rotateY(180deg)`):**
  - **Front:** Member portrait showcase area (with existing placeholder WebP/PNG assets ready for photos), **Full Name**, **Number**, **Role**, and a `View Jersey` flip control.
  - **Back:** Clean Football Jersey SVG (`#10`, `#11`, `#03`, `#09`) plus concise focus line, removing `EMPLOWISE FC` badges, position codes, and 4-stat filler tags.
- **Minimal Hierarchy Below Cards:** Move a compact reporting tree below the 4 rotating cards with thin hairline branches and zero heavy dark background block.

### C. Sidebar Access, New `/testimonials` Page & Locked `/what-we-do`
- **Services Page Locked:** Zero edits to `resources/views/pages/what-we-do.blade.php` or its copy.
- **Sidebar & Footer Visibility (`header.blade.php`):** Add `Our Partners` (`/our-partners`), `Partners Wanted` (`/partners-wanted`), and `Testimonials` (`/testimonials`) cleanly to the navigation menu so every page is one click away.
- **New `/testimonials` Page:** Present verified operational benchmarks alongside structured `[CLIENT TESTIMONIAL SLOT]` frames (Zero Fabrication) and a direct CTA to book a Free HR Audit.

### D. Custom Software Image Reserve Areas (`/what-we-are-building`)
- Remove the broken/generated SVG renders (`public/img/software/*.svg`) and display clean `16:10` branded **Image Reserve Zones** inside the 3-panel carousel for all 5 tools (`Attendance Bot`, `Check-In with Image Verification Bot`, `Sales Performance Dashboard`, `Sales Tracker`, `Interview Tracker Bot`) until you share the high-resolution renders.

### E. Flippable Visiting Card (`/contact`), Pinned FAQ Search (`/faq`), Full-Width `/docs`, Pricing Badge Cleanup & `EmploStart` Bottom Lock
- **Contact Visiting Card (`contact.blade.php` + `contact.js`):** Add a 3D flip toggle on the Emplowise Visiting Card so **Front** shows `hello@emplowise.com` + copy/email + hours, and **Back** flips to **Abdul Hadi (`abdulhadi.45879@gmail.com`)** + copy/email buttons.
- **FAQ Pinned Search & Floating Jump Pill (`faq.blade.php` + `faq.js`):** Separate the pinned top search bar from category sort/filter buttons cleanly, and show a compact floating `Search FAQ` button when scrolled down so search is always one tap away.
- **Docs Width & Paint Fix (`docs.blade.php`, `base.css`, `showcase.css`):** Remove `content-visibility: auto`, widen `/docs` content containers from `.shell--narrow` to `.shell`, and balance card grids cleanly across `1440px`.
- **Pricing Polish (`why-emplowise.blade.php` + `pages.css`):** Keep card badges on single lines and tighten vertical balance.
- **CSP & `EmploStart` Fixes:** Add `ThemeBootstrap::hash()` to `vercel.json` `script-src`, remove lines 234-237 orphan CSS in `EmploStart/css/app.css`, and lock `.bottom-nav` flush (`bottom: 0; left: 0; right: 0; width: 100%; border-radius: 0; z-index: 60`) on all viewports.

---

## 3. Clarifying Options Before Execution

1. **Sidebar Organization for 13 Routes:**
   - **Option 1A (Recommended):** Show all primary links (`Home`, `Services`, `Pricing`, `Where's AI?`, `Our Story`, `Team`, `Testimonials`, `Our Partners`, `Partners Wanted`, `EmploStart`, `Resources`, `FAQ`, `Contact`) with tighter `0.32rem` vertical item padding so everything fits cleanly in a `900px` desktop rail without clutter.
   - **Option 1B:** Keep the top-level rail at 10 items and place `Our Partners`, `Partners Wanted`, and `Testimonials` inside one expandable `Company` group in the sidebar.
2. **Team Card Front Images:**
   - **Option 2A (Recommended):** Render a clean photo container on the FIFA card front (`aspect-ratio: 4/5`, using subtle initials + camera upload frame until real headshots are supplied, with zero broken `<img>` tags).
   - **Option 2B:** Display the existing abstract placeholder PNGs on the card front right now until you provide photos.
3. **Rotating Card Behavior (`/team` & `/contact`):**
   - **Option 3A (Recommended):** Click anywhere on the card OR its dedicated flip button (`View Jersey` / `Founder Contact`) to rotate `180deg` smoothly, keyboard accessible with `Enter`/`Space`.
   - **Option 3B:** Flip only via the dedicated flip button so selecting text inside the card stays effortless.

---

## 4. Verification Gate Checklist
- `[ ]` Zero CSP console errors on `emplowise.vercel.app` (`ThemeBootstrap::hash()` added to `vercel.json`)
- `[ ]` Zero broken images (`0` failed SVG/PNG loads) and `Services` (`/what-we-do`) completely untouched
- `[ ]` `EmploStart` `css/app.css` syntax repaired, `.bottom-nav` verified fixed at `bottom: 0` on `1440x900` and `390x844`, and `npm test` (`56/56`) green
- `[ ]` `EmploBot` `20/20` QA, `17` SEO routes validated, CI + static export green, both Vercel sites live & inspected with fresh Playwright screenshots
