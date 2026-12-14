# Blueprint Proposal: FAQ Lock, Services Concise Tab Flow, Team Slider Card, GitHub README Sync, and Sequential Documentation Plan

Date: 2026-12-14
Repositories: Emplowise-Website-Phase-I (`main` @ `afb1270`), EmploStart (`main` @ `6019e19`)
Gate: Turn-1 Blueprint Gate (read-only against site code and READMEs until `APPROVE`)

## 1. High-Priority Fix 1: Lock the FAQ Search Bar to the Viewport (`/faq`)

### Root Cause
`#faq-search-pinned` currently uses `position: sticky` inside `.shell--narrow`. Because `base.css` and section containers impose `overflow-x` clipping and section bounds end as the user scrolls, the sticky container releases or moves out of view when scrolling with the mouse wheel.

### Implementation Plan
- Update CSS in `public/css/sections/` (and regenerate `public/css/site.css` via `bundle_css.py`) so `#faq-search-pinned` uses `position: fixed` rather than `position: sticky`.
- Respect the desktop collapsible left rail by positioning `#faq-search-pinned` at `left: var(--rail-w)` (updating automatically when `.is-rail-collapsed` is toggled), `right: 0`, `top: 0.75rem`, with high `z-index` so it stays readable over page content.
- On tablet/mobile viewports (below `1200px`), dock `#faq-search-pinned` at `left: 0; right: 0; top: var(--header-h)` beneath the compact mobile top header bar.
- Add reserved top padding / spacer inside `/faq` content so the first FAQ items and sort filter row are never covered at `scrollY = 0`.
- Keep the sort buttons (`All`, `Pricing`, `Services`, `Process`, `Privacy`) and input focus ring synced so wheel scrolling never nudges or detaches the bar.

## 2. High-Priority Fix 2: Concise Pillar Services + Full Detail Button (`/what-we-do`)

Note: This task explicitly updates `/what-we-do` per the latest user direction.

### Implementation Plan
- Inside `#services-tabs` (`resources/views/pages/what-we-do.blade.php` and controller/config service data as needed), simplify each tab (`Payroll`, `Performance Management`, `Policy & Documentation`, `Recruitment`, and `All 14 Services`) so every service displays:
  1. Clear HR pillar badge/heading (`Payroll`, `Performance Management`, `Policy & Documentation`, or `Recruitment`).
  2. Service title.
  3. One concise, plain-language bullet point stating what it covers.
  4. A compact `Full Details` action button paired to that service.
- Keep full technical deliverables, service cadence, and cost structure accessible when the user clicks `Full Details` (either expanding the structured service breakdown inline or opening a crisp focused detail view / scrolling cleanly to its corresponding row in the detailed breakdown table below `#services-tabs`).
- Preserve the `#cost-calculation` link, `Book a Call` link, and the `14` total services / `4` pillars counts required by `EmplowiseSeoAudit.php` and `verify_seo_and_templates.py`.

## 3. High-Priority Fix 3: Team Slider on Top of Rotating FIFA Card + Bottom Bio & Links Space (`/team`)

### Implementation Plan
- Rework `resources/views/partials/team-showcase.blade.php` and its supporting JS/CSS without breaking `SiteAndApiTest.php` invariants (preserve `class="team-lead "`, `class="team-chart"`, `aria-label="{{ $team['chart_aria'] }}"`, all `4` `class="team-avatar "` jersey SVG elements in DOM, all `$profile['bio']` text in DOM, zero `role="tablist"`, zero `data-team-tab=`).
- Replace the 4-column tight grid with a staged active spotlight layout:
  1. **Top Slider Control Bar:** Previous (`<`), direct squad number pills (`#10 Abdul Hadi`, `#11 Muhammad Farooq`, `#03 Umama Jamal`, `#09 Muhammad Ali`), and Next (`>`), allowing one-click or keyboard switching.
  2. **Spacious Center Stage:** A wider, taller `4:5` rotating FIFA card giving each portrait clear breathing room on the front and the jersey (`#10`, `#11`, `#03`, `#09`) on the back (click or flip toggle).
  3. **Bottom Detail Panel:** Dedicated full-width flat tonal panel directly beneath the card displaying the active member's role title, mandate/bio, and official profile links (`Email` via official desk or `mailto:` and clean `[LINK SLOT]` controls ready for LinkedIn/portfolio URLs without inventing external handles).
  4. **Hierarchy Map:** Positioned cleanly below the active card and detail panel.

## 4. High-Priority Fix 4: Update GitHub `README.md` Files Without Changing Current Layout

### A. `Emplowise-Website-Phase-I/README.md`
Preserve the exact existing heading sequence and visual structure (`docs/media/` light/dark logo `<picture>` plates, tagline, shields badges, 2x2 Website Preview tables, Website Features, Site Map Mermaid diagram + routes table, Tool Stack, Future Roadmap, Documentation table, Technical Breakdown table, Known Limitations, and empty `A Note from the Board of Directors`). Update stale facts only:
- Brand color notes: document the 12 updated Brand Kit 2026 tokens (`#FAFAF8` paper, `#090E0C` obsidian, `#000000` AMOLED, `#065F46` emerald primary) and remove stale `#081B3E` Navy and old warm references.
- Pillar & Service counts: update from `Three Core HR Pillars` to `Four Core HR Pillars` (`Payroll`, `Performance Management`, `Policy & Documentation`, `Recruitment`) and `14 Services`.
- Team roster: update jersey numbers to `#10` Abdul Hadi, `#11` Muhammad Farooq, `#03` Umama Jamal, `#09` Muhammad Ali.
- Tool Stack & Technical Breakdown: remove `GSAP 3` (replaced with native Web Animations API + IntersectionObserver), reflect Vercel (`https://emplowise.vercel.app`) alongside GitHub Pages/Actions, and update the route count and `Site Map` to list `/team`, `/testimonials`, `/our-partners`, and `/partners-wanted` in addition to core routes.

### B. `EmploStart/README.md`
Preserve clean structure and update content to reflect live production state (`https://emplostart.vercel.app`, commit `6019e19`):
- Update hook/tagline copy (`"The job market is the problem, you are not."` and LinkedIn care positioning).
- Document fixed viewport `.bottom-nav` bar across desktop, tablet, and mobile viewports.
- Document instant theme switching (`Light`, `Obsidian`, `AMOLED`) and `56/56` automated Node test suite verification.

## 5. Future Task Plan: Sequential One-by-One Final Documentation Update

Once live UI changes settle, execute documentation updates across 4 sequential batches so nothing drifts between code and downloadable deliverables:

1. **Batch 1 (Brand Core):** `docs/brand-kit/*`, `public/downloads/Emplowise-Brand-Kit-2026.docx`, `public/downloads/Emplowise-Branding-Guidelines-2026.docx`, `deliverables/emplowise-manual/01-emplowise-brand-kit.md`, and `02-Emplowise-Brand-Kit.pdf` (lock palette tokens, typography, and zero-line rules).
2. **Batch 2 (Product, Strategy & Content Docs):** `docs/AUDIT_AND_STRATEGIC_PLAN.md`, `docs/CONTENT_PILLARS_AND_STRATEGY_BREAKDOWN.md`, `docs/HOME_TEAM_STORY_STRATEGIC_PLAN.md`, `docs/PLAYBOOK_ANALYSIS_AND_UPGRADE.md`, and `docs/BOT_ANALYSIS_AND_SLM_PLAN.md`.
3. **Batch 3 (Technical & Deployment Reference):** `docs/README.md`, `docs/REPO_TOPOLOGY.md`, `docs/STATIC_HOSTING.md`, `docs/THEME_AND_MOTION.md`, `docs/VERCEL.md`, `docs/VERCEL_DUAL_DEPLOYMENT_PLAN.md`, `docs/SONARQUBE_VERCEL_STRATEGIC_PLAN.md` (+ `.pdf`), and `docs/GROQ_ASSISTANT_PLAN.md`.
4. **Batch 4 (Executive Deliverables & Public Downloads):** Regenerate `public/downloads/Emplowise-Company-Profile-2026.docx`, `Emplowise-Portfolio-2026.docx`, `Emplowise-Pitch-Deck-2026.pptx`, `Emplowise-Start-Prompt-Library-2026.docx`, `Emplowise-Tool-Stack-2026.docx`, `Emplowise-Website-Breakdown-2026.docx`, and recompile `deliverables/emplowise-manual/03-emplowise-executive-manual.md` + `04-Emplowise-Executive-Manual.pdf` with fresh screenshots of every updated route.

## 6. Verification Scope (Post-Approval Execution)
- `python scripts/bundle_css.py` and `python scripts/verify_seo_and_templates.py` (all 17+ SEO routes and template checks).
- Node syntax check on modified JS files + headless Playwright check across desktop (`1440x900`) and mobile (`390x844`) verifying `/faq` fixed search bar scroll delta (`0px` viewport shift on wheel scroll), `/what-we-do` concise bullet + full-detail toggle, and `/team` top slider + portrait FIFA card + bottom panel.
- Note: Do not fabricate PHPUnit pass claims if `php` binary is not installed locally; rely on GitHub Actions CI run after push if pushing, or clearly scope local checks.

## 7. Clarifying Decisions
1. **Services Full-Detail Action:** Open an inline expandable breakdown panel directly under the clicked service row (recommended for speed), or smooth-scroll to the matching row in the full breakdown table below the tabs?
2. **Team Profile Links:** Include interactive `[LINK SLOT]` placeholders plus Abdul Hadi's existing email (`abdulhadi.45879@gmail.com`) in the bottom panel until you supply personal LinkedIn/portfolio URLs, or omit unfilled link pills for now?
3. **README Preview Images:** Keep the existing `docs/media/*.jpg` screenshot files while updating all Markdown text/tables/diagrams, or recapture fresh Light/Dark Desktop & Mobile screenshots from live production (`https://emplowise.vercel.app`) as part of the README update?
