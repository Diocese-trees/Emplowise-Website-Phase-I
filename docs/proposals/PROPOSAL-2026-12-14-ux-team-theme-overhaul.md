# Proposal: Landing Architecture, FIFA Team Hierarchy, Instant Theme Switch, FAQ Nav & EmploStart Hook

**Date:** 2026-12-14  
**Track:** `BLUEPRINT GATE` (Waiting for `APPROVE` before modifying source code)  
**Tags:** `[UX/UI]`, `[ANIMATION]`, `[PERFORMANCE]`, `[BUGFIX]`, `[COPY/DOCS]`

---

## 1. Cleaned Objective & Root-Cause Findings

1. **Landing Page White Space, Static Blinker & Flow (`/`):**
   - **Finding:** `.hero--typed-stage` currently occupies `100svh` with only one question and two lines, leaving excessive empty white space, while the `_ USP` kicker sits above the Emplowise logo in `#overview`.
   - **Fix:** Replace the empty `100svh` stage with a compact, interactive above-the-fold hub: **Emplowise Logo** (no `_ USP` line) visually connected to the **4 HR Pillars** (`Payroll`, `Performance Management`, `Policy & Documentation`, `Recruitment`), followed cleanly by:
     1. **Case Study + Big `?` (`Why Emplowise?`)**
     2. **Explore Our Services** (`4-Pillar` breakdown CTA)
     3. **Action Strip:** `Book a Call` (`/free-hr-audit`) | `Cost Calculator` (`/what-we-do#cost-calculation`) | `Ask Emplobot` (`[data-open-chat]`)
     4. **What Are We Building?** -> `Check out EmploStart` (`/emplostart`)
   - **Dynamic Blinker:** Ensure the landing pain-point highlight/cursor animates smoothly across the rotating pain points on GPU (`opacity` + `transform`) rather than sitting static.

2. **Team Page (`/team`) — Corporate Football Hierarchy Map & FIFA Cards:**
   - **Finding:** Current `#team-live-stage` + `.team-chart` reads like a plain list rather than a cohesive corporate-football squad.
   - **Fix:** Build a connected **Hierarchy Pitch Map** (`#10` Abdul Hadi at top -> branching lines to `#07` Muhammad Farooq, `#08` Umama Jamal, `#01` Muhammad Ali) where each member has a **dedicated panel** styled as a clean **Corporate FIFA Card** (shield/crest frame, squad number, surname, role badge, verified focus attributes, and bio — zero neon/gaming clutter, 100% locked Brand Kit 2026 light/dark/AMOLED tokens).

3. **Instant Theme Switching (`public/js/theme.js` + `public/css/theme.css`):**
   - **Finding:** `layout.css`, `components.css`, and `pages.css` apply `transition: background-color 0.28s, color 0.28s` to dozens of elements, causing visible lag when toggling `Light -> AMOLED -> Dark`.
   - **Fix:** Add `html.is-theme-switching *, html.is-theme-switching *::before, html.is-theme-switching *::after { transition: none !important; }` during `apply()` and clear it on the next animation frame for instant, zero-lag theme switching.

4. **FAQ Navigation Issue (`/faq`):**
   - **Finding:** `.faq-toolbar` currently scrolls off-screen, and category/search navigation lacks smooth anchor jump/reset behavior.
   - **Fix:** Restore clean top-cleared navigation (`scroll-margin-top`, active category sync, and smooth jump-to-top on filter change) without occluding expanded answers.

5. **EmploStart Hook (`/emplostart` & `EmploStart`):**
   - **Finding:** Current copy opens with `"Rejected in twelve seconds by a filter..."` / ATS mindset framing.
   - **Fix:** Replace with the requested interest-based hook: **"The job market is the problem, you are not."** paired with **"Take care of your LinkedIn profile without a hassle."**

6. **Remove Header Dash/Box Kickers (`— 4-pillar corporate HR stack` and similar `.kicker` marks):**
   - **Fix:** Remove `.kicker::before` horizontal dash marks and any boxed `.kicker` header wrappers across `public/css/layout.css` and page headers so headers open cleanly with the `<h1>` and intro copy alone.

---

## 2. Files to Modify Upon `APPROVE`
- `resources/views/pages/home.blade.php` & `public/css/pages.css` (connected Logo + 4 Pillars hub, `Why Emplowise?` big `?` + Case Study, Explore Services, Action Strip, `Check out EmploStart`)
- `resources/views/pages/team.blade.php`, `resources/views/partials/team-showcase.blade.php`, `public/js/team.js`, `public/css/pages.css`, `public/css/theme.css` (Corporate FIFA Card + Hierarchy Map)
- `public/js/theme.js` & `public/css/theme.css` (instant zero-lag theme switch)
- `public/js/faq.js` & `public/css/pages.css` (FAQ navigation fix)
- `config/emplowise.php` & `EmploStart/index.html` (`"The job market is the problem, you are not."` + LinkedIn profile sub-line)
- Rebuild `public/css/site.css`, run `npm test` / `emplobot_qa.mjs`, and verify in headless Chrome (`1440x900` + `390x844`).
