# Master Proposal: Emplowise UI/UX Overhaul, FIFA Team Cards, Widescreen Partner Carousels, Custom Software Renders, Pricing, FAQ, Contact & Speed Upgrade

**Date:** 2026-12-14  
**Track:** `BLUEPRINT GATE` (Hard stop before modifying application source code)  
**Tags:** `[UX/UI]`, `[ANIMATION]`, `[PERFORMANCE]`, `[BACKEND/WIRING]`, `[COPY/DOCS]`, `[BUGFIX]`

---

## 1. Executive Scope (Updated With Partner Roster, Widescreen Carousel & Speed Audit)

This plan keeps the Brand Kit 2026 visual identity (`Paper Light #FAFAF8`, `Obsidian #090E0C`, `True AMOLED #000000`, `Forest Emerald #065F46`, `Outfit` + `Plus Jakarta Sans`) while upgrading **7 existing pages**, launching **2 widescreen partner carousel pages**, and cutting JavaScript and perceived load latency across the entire site.

---

## 2. Workstream Breakdown

### WS-1: Global Polish & Instant Theme Switching (`[UX/UI]`, `[PERFORMANCE]`)
- **Zero-Lag Theme Toggle (`public/js/theme.js`, `public/css/theme.css`):** Apply `html.is-theme-switching *, html.is-theme-switching *::before, html.is-theme-switching *::after { transition: none !important; }` during theme application and remove it on the next `requestAnimationFrame` so switching between Light, AMOLED, and Obsidian happens in under `16ms`.
- **Header Kicker Cleanup (`public/css/layout.css`, `public/css/pages.css`):** Remove `.kicker::before` horizontal dash lines and boxed `.kicker` wrappers (such as `_ 4-pillar corporate HR stack` and `_ USP`) across page headers.

### WS-2: Home Landing Page Redesign (`/`) (`[UX/UI]`, `[ANIMATION]`)
- **Compact Above-the-Fold Hub:** Eliminate the oversized `100svh` empty stage, remove the `_ USP` line from the Emplowise logo, and remove the duplicate secondary question.
- **Dynamic Pain-Point Highlight:** Animate the active pain-point highlight and cursor smoothly using GPU-only `transform` and `opacity` (respecting `prefers-reduced-motion`).
- **Exact Vertical Flow:**
  1. **Emplowise Logo Connected to All 4 HR Pillars:** Visual hub linking the Emplowise mark directly to `Payroll`, `Performance Management`, `Policy & Documentation`, and `Recruitment`.
  2. **Case Study + Oversized `?` (`Why Emplowise?`):** High-contrast `?` typographic anchor paired with the verified operational case finding (`+25%` output lift consolidating `7+` disconnected tools).
  3. **Explore Our Services:** Direct interactive gateway into `/what-we-do`.
  4. **3-Way Action Strip:** `Book a Call` (`/free-hr-audit`), `Cost Calculator` (`/what-we-do#cost-calculation`), and `Ask Emplobot` (`[data-open-chat]`).
  5. **What Are We Building?:** Clean curiosity prompt linking to `Check out EmploStart` (`/emplostart`).

### WS-3: Team Page Corporate Football Hierarchy & FIFA Cards (`/team`) (`[UX/UI]`, `[ANIMATION]`)
- **Hierarchy Pitch Map:** Visual reporting tree with `#10` Abdul Hadi (Founder) at the apex, branching cleanly into `#07` Muhammad Farooq (Co-Founder), `#08` Umama Jamal (Co-Founder), and `#01` Muhammad Ali (Coach & Advisor).
- **Corporate FIFA Card Panels:** Each member receives a dedicated corporate FIFA-style player card panel featuring an angled crest header, squad number (`#10`, `#07`, `#08`, `#01`), jersey badge, position code, verified domain pillar tags, and concise role brief. Clicking any node in the hierarchy highlights and focuses their card smoothly.

### WS-4: Pricing Page Extension & Decluttering (`/why-emplowise`) (`[UX/UI]`)
- **Shorter, Wider Pricing Cards:** Increase grid width and switch `Starter (PKR 40,000)`, `Business (PKR 75,000)`, and `Custom (PKR 40,000 - 120,000 slider)` into compact, wider cards with reduced vertical height.
- **Full 4-Pillar Service Breakdown in Every Tier:** Map concrete features from all 4 pillars (`Payroll`, `Performance Management`, `Policy & Documentation`, `Recruitment` quotas) clearly inside each tier card.
- **Clutter Removal & `"Everything Is in Writing"` Footer Block:** Remove the 4-card rationale grid, contract notes list, and guardrail box. Replace them with one clean statement:
  - *"Everything is in writing. To check our writing, visit Documentation (`/docs`) or FAQ (`/faq`). For queries, get in touch on our Contact page (`/contact`) or check out the Cost Calculator (`/what-we-do#cost-calculation`)."*

### WS-5: Custom Software Dashboard & 5 Brand-Locked UI Renders (`/what-we-are-building`) (`[UX/UI]`, `[ANIMATION]`)
- **Core Positioning Banner & Copy:** Explicitly state: **"These are all local softwares with AI-based support."**
- **5 Ideated UI/UX Renders (Brand Kit 2026 + Emplowise Logo):** Build 5 high-resolution, brand-locked software UI renders (`public/img/software/render-01..05.svg` / `.webp`) featuring the official Emplowise logo, Forest Emerald accents, and clean data tables:
  1. **Attendance Bot** (automated shift check-ins, late flags, leave sync)
  2. **Check-In with Image Verification Bot** (photo check-in verification card, timestamp, shift match)
  3. **Sales Performance Dashboard** (team target bars, conversion KPIs, monthly rankings)
  4. **Sales Tracker** (deal stages, follow-up queue, revenue ledger)
  5. **Interview Tracker Bot** (candidate shortlist stages, rubric scores, hiring quota tracker)
- **Interactive Dashboard Slideshow:** Replace the static CSS mock window with an interactive slideshow carousel showcasing a 3-slide visual stage / 5-render switcher with Next/Prev controls, slide tabs, and keyboard navigation.

### WS-6: Two New Widescreen Video-Game Card Carousel Partner Pages (`[UX/UI]`, `[ANIMATION]`, `[BACKEND/WIRING]`)
- **Widescreen Console-Style Card Carousel Architecture:** Both partner pages feature oversized horizontal showcase cards (`16:9` widescreen stage with flanking peek cards, smooth GPU `translate3d` sliding, Next/Prev controls, keyboard arrows, and clickable partner selector pills) inspired by modern console/video-game title cards while staying 100% locked to Emplowise Brand Kit 2026 tokens (`#FAFAF8` / `#090E0C` / `#000000` + `#065F46`).
- **Card Anatomy:** Large partner crest/monogram plate (ready for official SVG/WebP logo drop-in), partnership tier tag, bold display company title, verified partnership role with Emplowise, structured **Company Details Panel** (`Specialty`, `Collaboration Scope`, `Profile Summary [Details slot ready for your update]`, and `Website / Contact` slot), plus an inquiry CTA.
1. **`/our-partners` ("What Made Emplowise Possible?"):**
   - **Card 01: Advegen** | Role: **Branding Partner** (Brand architecture and identity collaboration; structured company details slot ready for your brief).
   - **Card 02: Arch** | Role: **Graphics Partner** (Visual design assets and graphic systems support; structured company details slot ready for your brief).
   - **Card 03: Ark Media** | Role: **Content Marketing Partner** (Content marketing strategy and distribution support; structured company details slot ready for your brief).
2. **`/partners-wanted` ("Emplowise Wants to Partner With?"):**
   - **Card 01 (Featured Target): Softiqo** | Target Role: **Software Partner** (Local HR and business software engineering collaboration; structured company details slot ready for your brief + direct `Partner With Emplowise` CTA to `/contact?topic=Partnership`).
   - **Open Partner Slots:** Clean expandable widescreen slot cards for future target partners so new names drop into `config/emplowise.php` in seconds.
3. **Navigation & Pipeline Sync:** Cross-link both pages in the global footer (`Company` column), `Our Story` (`/what-we-are`), and `Contact` (`/contact`), and sync `routes/web.php`, `SiteController.php`, `EmplowiseSeoAudit.php`, `ExportStatic.php`, `vercel.json`, `SiteAndApiTest.php`, and `ExportStaticTest.php`.

### WS-7: FAQ Cleanup & Navigation Upgrade (`/faq`) (`[UX/UI]`, `[BUGFIX]`)
- **Zero EmploStart Mentions on FAQ:** Remove the `EmploStart` FAQ group from `config/emplowise.php['faqs']`, update `seo.faq.description` (keeping 135-155 chars), and replace the bottom `/emplostart` button with **`Ask Emplobot`** (`[data-open-chat]`) and **`Get in Touch`** (`/contact`).
- **Improved FAQ Navigation:** Clean category pill bar with live answer counts, instant search filtering, clear reset button, and smooth section jumping.

### WS-8: Contact Page Simplification & Visiting Card (`/contact`) (`[UX/UI]`, `[BACKEND/WIRING]`)
- **Header & Subheadline:** Clean `<h1>` (`Contact Emplowise`) with subheadline: *"We actually reply instead of your email being ignored."* Remove all mentions of `abdulhadi.45879@gmail.com` from the header, form fallback, and cards (routing strictly through `hello@emplowise.com` and Web3Forms).
- **Simplified Flat Form:** Remove outer card box clutter and topic chip row; use a clean dropdown (`<select>`) featuring **`Custom Message / Query`** alongside `Cost Calculation / Retainer`, `Free HR Audit`, and `Partnership Inquiry`, paired with Name, Work Email, and Message.
- **Compact Visiting-Card `"In a Rush?"` Panel:** Condense the right-hand card into a sleek executive **Emplowise Visiting Card** (compact height, Emplowise logo mark, `hello@emplowise.com` + copy button, `Karachi, Pakistan · Remote`, `Mon-Fri, 9:00-18:00 PKT`).

### WS-9: EmploStart Hook Update (`/emplostart` & `EmploStart`) (`[COPY/DOCS]`)
- Replace the ATS-mindset opening line with: **"The job market is the problem, you are not."** and **"Take care of your LinkedIn profile without a hassle."**

### WS-10: End-to-End Site Speed & Load-Time Upgrade (`[PERFORMANCE]`)
Primary asset inspection identified four concrete bottlenecks slowing down initial paint and navigation:
1. **Drop `115.0 KB` GSAP + Unused `ScrollTrigger` Bundle (`resources/js/motion.js` -> `public/build/motion.js`):** `motion.js` currently ships `115 KB` of GSAP + `ScrollTrigger` even though scroll triggers are disabled and only two simple fades run. Replacing GSAP with native GPU Web Animations / CSS transitions cuts `motion.js` from **`115.0 KB` to `~2.5 KB` (`98%` smaller)**.
2. **Defer `63.7 KB` `bot-dataset.js` Off the Critical Path (`app.blade.php`, `public/js/chat.js`):** Stop downloading and parsing the `72`-node SLM dataset on initial page load. Lazy-load `bot-dataset.js` via `requestIdleCallback` (and immediately on `#chat-launcher` / `[data-open-chat]` interaction) so initial main-thread JS drops by **`~176 KB` total**.
3. **Eliminate Splash Screen Blocking Delay (`resources/js/motion.js`):** Currently Home waits for full `window.load` plus a `720ms` hold plus a `400ms` fade (`1.2s-2.0s` blocked screen). Switch to `DOMContentLoaded` with a crisp `240ms` hold and `180ms` GPU fade (`< 0.45s` total) while skipping splash on subsequent inner-page clicks.
4. **Idle Sidebar Prefetching, Paint Containment & Immutable Font Caching (`app.blade.php`, `public/css/base.css`, `vercel.json`):**
   - Pre-warm top sidebar routes during browser idle time (`requestIdleCallback`, respecting `saveData`) so clicking between pages feels near-instant even on mobile touch devices where hover never fires.
   - Fix hardcoded `/fonts/*.woff2` preload paths to `asset_v('fonts/...')` so subpath builds never 404 or double-fetch fonts, mark `/fonts/(.*)` as `max-age=31536000, immutable` in `vercel.json`, and add `content-visibility: auto` containment on heavy below-the-fold sections.

---

## 3. Locked Choices Ready for Execution
- **Custom Software Showcase (`WS-5`):** 3-panel interactive slideshow stage cycling across all **5 Brand Kit 2026 UI renders** (`Attendance Bot`, `Check-In with Image Verification Bot`, `Sales Performance Dashboard`, `Sales Tracker`, `Interview Tracker Bot`) with `"These are all local softwares with AI-based support."`
- **Partner Carousels (`WS-6`):** Widescreen video-game showcase card carousels featuring **Advegen** (`Branding Partner`), **Arch** (`Graphics Partner`), and **Ark Media** (`Content Marketing Partner`) on `/our-partners`, and **Softiqo** (`Software Partner`) + open target slots on `/partners-wanted`, each with structured company-detail panels ready for the details you share next.
- **Speed (`WS-10`):** `~176 KB` critical-path JS reduction (`98%` smaller `motion.js` + lazy `bot-dataset.js`), `< 0.45s` non-blocking splash, `< 16ms` theme switching, and idle route prefetching.

---

## 4. Pre-Push Verification Gate Checklist
- `[ ]` Rebuild `public/css/site.css` and `public/build/motion.js` (`npm run build`)
- `[ ]` `node --check` on all modified/new JS (`theme.js`, `home.js`, `team.js`, `faq.js`, `contact.js`, `software-carousel.js`)
- `[ ]` `node tests/js/emplobot_qa.mjs` (`20/20` pass) & `EmploStart` `npm test` (`56/56` pass)
- `[ ]` Full route/SEO/redirect/test sync (`15` audited routes in `EmplowiseSeoAudit.php`, `ExportStatic.php`, `SiteAndApiTest.php`, `ExportStaticTest.php`, `vercel.json`)
- `[ ]` Headless Chrome visual & console check (`1440x900` Light + `390x844` AMOLED, `0` console/CSP errors, `0` overflow)
- `[ ]` Push atomic commits to GitHub (`main`) and deploy both `emplowise.vercel.app` and `emplostart.vercel.app`
