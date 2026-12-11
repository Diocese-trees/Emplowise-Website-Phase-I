# Strategic Upgrade Plan — Home, Splash, Sidebar, Story/Team Split & Emplobot

**Date:** 2026-12-12  
**Backup Reference:** Git bundle `backups/emplowise-2026-12-12-home-team-split/emplowise-website.bundle` (verified complete history) + tag `backup-pre-home-team-split` at pre-change `HEAD` `06337e3`.

## 1. Current State Analysis (Pre-Change Findings)

1. **Landing Hero (`resources/views/pages/home.blade.php` & `config/emplowise.php`)**:
   - Currently opens directly with a descriptive H1 (`Remote HR services in Pakistan, run by one accountable team.`), small sub-tagline, and no explicit logo mark in the hero lockup.
   - `hero-mvp` and sections (`home-build-strip`, `home-finding-callout`, `home-cases-ledger`, `home-scope-list`) render multiple dark `2px` and `1px` horizontal lines that feel visually heavy in both Light and Dark/AMOLED themes.
2. **Splash Screen (`resources/js/motion.js` -> `public/build/motion.js`)**:
   - Currently gated via `window.sessionStorage.getItem('emplowise:splashed') === '1'`, skipping the splash on return visits within the same tab.
3. **EmploStart Spotlight (`home.blade.php` #emplostart-spotlight)**:
   - Currently prints a full explanatory paragraph summarizing six modules and target users, spoiling curiosity instead of drawing visitors in with a punchy line and unique CTA.
4. **Sidebar (`resources/views/partials/header.blade.php` & `public/css/layout.css`)**:
   - Includes redundant `Book a Call` CTA chrome inside the sidebar rail (`.nav-link--cta` and `.header-actions .btn--teal`), squeezing sidebar whitespace and pushing links close together.
   - Links only to `Our Story` (`/what-we-are`), while `/team` `301`-redirects to `/what-we-are#team`.
5. **Story vs. Team Coupling (`/what-we-are` & `partials/team-showcase.blade.php`)**:
   - `/what-we-are` mixes brand story, philosophy, values, team lineup, and delivery copy on a single heavy page.
   - Team jerseys (`#10` Abdul Hadi, `#07` Muhammad Farooq, `#08` Umama Jamal, `#01` Muhammad Ali) render statically without per-member football player card entrance & interactive open/inspect animation.
6. **Chat Launcher Naming (`config/emplowise.php`)**:
   - Launcher button still reads `Ask Emplowise` while the chat engine inside is already `EmploBot` / `Emplobot`.

## 2. Target Implementation Plan

1. **Home Hero & Brand Lockup (`home.blade.php`, `config/emplowise.php`, `public/css/pages.css`)**:
   - Place the theme-aware **Emplowise Logo** (`emplowise-horiz.svg` on light, `emplowise-reverse.svg` on dark/AMOLED) cleanly at the top of the hero copy column.
   - Lead with a sharp **burning HR question** headline that keeps `remote HR services in Pakistan` present for SEO audit compliance, followed immediately by the finalized tagline: *"Helping SMEs & Startups manage their resources, talent, and prospects strategically."*
   - Keep **one subtle front accent border** at the top edge of `.hero-mvp` (`1px` muted emerald tint) and strip heavy dark/bolded rules across `.hero-mvp-row`, `.home-finding-callout`, `.home-cases-ledger`, `.home-case-row`, `.home-scope-list`, `.home-scope-row`, and `.home-build-strip` in favor of clean tonal surfaces and spacing.
2. **Always-On Home Splash (`resources/js/motion.js` rebuilt via Vite)**:
   - When `document.body.classList.contains('page-home')`, always play the crisp splash reveal before settling into the landing view (respecting `prefers-reduced-motion`). Inner pages continue bypassing repeat splash transitions within the session.
3. **Curiosity-Driven EmploStart Block (`home.blade.php`, `config/emplowise.php`, `public/css/pages.css`)**:
   - Remove the multi-line descriptive paragraph from `#emplostart-spotlight`.
   - Display a punchy heading + single strategic bridge statement: *"Same strategy into career readiness serving as an enabler of fair wages or jobs."*
   - Provide a distinct curiosity CTA button (`Discover EmploStart` -> `/emplostart`) with proper **EmploStart** capitalization everywhere.
4. **Sidebar Cleanup & Spacing (`partials/header.blade.php`, `public/css/layout.css`, `config/emplowise.php`)**:
   - Remove the `Book a Call` button from both `.sidebar-nav` and `.header-actions` so the desktop rail stays uncluttered and airy, keeping the theme toggle anchored cleanly at the bottom.
   - Separate **Our Story** (`/what-we-are`) and **Team** (`/team`) cleanly inside sidebar navigation alongside **EmploStart**, **Resources**, **FAQ**, and **Contact**.
5. **Separated Story & Live Animated Football Card Team Pages**:
   - **Our Story (`/what-we-are`)**: Trim content heaviness and remove `@include('partials.team-showcase')`. Organize strictly around **Why Emplowise**, **How We Started**, **What We Do Different**, concise Philosophy/Values, and Delivery model, plus a clean link card to `/team`.
   - **Team (`/team`)**: Replace the `301` redirect in `routes/web.php` and `ExportStatic.php` with `SiteController@team` serving `pages/team.blade.php`, add `team` to `sitemap.xml` and `EmplowiseSeoAudit::ROUTES`. Upgrade `partials/team-showcase.blade.php` + `public/js/team.js` + `public/css/pages.css` so each teammate (`#10` Abdul Hadi, `#07` Muhammad Farooq, `#08` Umama Jamal, `#01` Muhammad Ali) animates onto the pitch in sequence and opens an interactive live **Football Player Card** view on click/Enter with jersey details, role, position focus, tactical role strengths, and bio.
6. **Rename Chat Launcher to `Emplobot`**:
   - Update `config/emplowise.php['copy']['chat']['launcher']` and `title` cleanly to `Emplobot`, keeping `public/js/chat.js` and tests aligned.
7. **Bundle, Documentation, Test & Live Verification**:
   - Update `tests/Feature/SiteAndApiTest.php` and `tests/Feature/ExportStaticTest.php` for `/team` `200 OK` and `13`-route sitemap.
   - Update `docs/BACKUP_AND_RESTORE.md` and `README.md`.
   - Rebuild `public/css/site.css` (exact bundler parity) and `public/build/motion.js` (`npm run build`), run local JS/syntax/SEO checks, push to `main`, verify GitHub Actions CI + Pages deploy green, and inspect live desktop/mobile screenshots in Chrome.
