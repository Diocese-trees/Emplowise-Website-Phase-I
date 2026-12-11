# Changelog

Notable changes, newest first. Short hashes refer to commits in
[the original repository](https://github.com/Diocese-trees/Emplowise-Website-Phase-I);
each commit body carries the detail. Dates are the commit dates.

## Complete living document suite in DOCX, PDF, PPTX & ZIP across Website and Emplowise-Docs repos (2026-12-11)

- **Automated document & PDF pipeline (`tools/brand-kit/build-all-docs.py`)**: Added PyMuPDF vector HTML-to-PDF and 16:9 slide PDF rendering alongside DOCX/PPTX generation so all living deliverables regenerate from Markdown in one command.
- **Structured `documents/` folder (`documents/docx/`, `documents/pdf/`, `documents/pptx/`, `documents/Emplowise-All-Documents-2026.zip`, `documents/README.md`)**: Published all 18 Emplowise Brand, Corporate, Deck, Architecture, and Hosting documents in both DOCX and PDF formats (plus the 7-slide PPTX), synchronized to `Diocese-trees/Emplowise-Docs` as well.

## EmploBot v2: Query-first processor, tiny buttons, inline prose links & QA suite (2026-12-11)

- **Query-first UI & tiny controls (`resources/views/partials/chat.blade.php`, `public/css/chat.css`, `public/css/theme.css`, `config/emplowise.php`)**: Removed dual `.chat-quick` chip bars, condensed opening copy, shrank controls and prompt chips to `21–22px` height, eliminated `.msg-site-link` bordered pills, and styled plain underlined inline links (`.chat-inline-link`) + live `"Processing query…"` state.
- **Query processor & 72-node dataset (`public/js/chat.js`, `public/js/bot-dataset.js`, `docs/BOT_ANALYSIS_AND_SLM_PLAN.md`)**: Added dynamic headcount/hires pricing calculation, 4-pillar summary routing (`Payroll`, `Performance Management`, `Policy & Documentation`, `Recruitment`), new nodes (`PILLAR_04_RECRUITMENT`, `COST_CALCULATOR`, `CASE_STUDIES_BENCHMARK`, `PITCH_DECK`, `PRIVACY_NO_DATA`, `EMPLOSTART_OVERVIEW`), concise `<= 2`-sentence compression, and embedded `[Label](/route)` inline hyperlinks while keeping PHP fallback KB parity intact.
- **Automated JS QA (`tests/js/emplobot_qa.mjs`)**: Added and verified 20-scenario Node QA suite (`20/20 passed`) testing dynamic pricing math, typo/Dice queries, 4 pillars, privacy, Roman Urdu, inline links, concise lengths, and guardrails.

## Upgraded 7-slide Pitch Deck & regenerated PPTX download (2026-12-11)

- **Upgraded interactive deck (`resources/views/pages/pitch-deck.blade.php`, `public/css/showcase.css`, `config/emplowise.php`)**: Rebuilt `/pitch-deck` into 7 focused corporate slides (**What is Emplowise?**, **One-Line Solution + 3 Examples**, **Case Study**, **What's EmploStart?**, **GTM**, **What Emplowise Does Different**, **Contact**) with Obsidian Charcoal, White, Sage Mist, and Forest Emerald alternating slides (zero cobalt navy).
- **Synchronized Office deck (`docs/brand-kit/PITCH_DECK.md`, `tools/brand-kit/build-pptx.py`, `tools/brand-kit/verify-office.py`, `public/downloads/Emplowise-Pitch-Deck-2026.pptx`)**: Updated Markdown single-source-of-truth, rebuilt the downloadable 7-slide PowerPoint deck, and verified 7/7 DOCX + 7/7 PPTX slides pass `verify-office.py`.

## Four clear HR pillars, corporate copy, alternating box contrast, anchored Contact & clean scrolling (2026-12-11)

- **Four clearly named HR pillars (`config/emplowise.php`)**: Organized all 14 confirmed services cleanly under **Payroll** (`#payroll`), **Performance Management** (`#performance`), **Policy & Documentation** (`#policy`), and **Recruitment** (`#recruitment`) in concise corporate English across Home, Services, and Pricing.
- **Reduced taper (`footer_company`, `footer_resources`, `layout.css`, `pages.css`)**: Streamlined footer column links and vertical spacing (`.site-footer`, `.cta-band`) while keeping required resource, audit, pitch deck, and legal links.
- **Alternating content box colors (`pages.css`, `theme.css`, `what-we-do.blade.php`)**: Applied alternating `:nth-child(even)` card surfaces (White/Sage Mist in Light mode; Obsidian Charcoal variants in Dark mode; `#040806`/`#09120e` in AMOLED) and strictly alternating `section` / `section--alt` bands.
- **Anchored Contact page & clean scrolling (`contact.blade.php`, `base.css`, `components.css`, `resources/js/motion.js`)**: Added explicit section anchors (`#book-call`, `#terms-summary`, `#direct-email`, `#resources`, `#ask-ai`) with top anchor pills, uniform `[id]` `scroll-margin-top` clearance, `scroll-behavior: auto`, and removed scroll-triggered `translateY` / `opacity: 0` screen-shifting animations.

## Simplified box-free Home landing page with USP, MVP, Research Finding & EmploStart build strip (2026-12-11)

- **Simplified Home (`resources/views/pages/home.blade.php`, `config/emplowise.php`, `pages.css`, `theme.css`)**: Replaced nested hero proof boxes, panel sub-tiles, pillar grid cards, and 3-card entry boxes with a tight 3-band hairline editorial page showing strictly **USP**, **MVP** (`#hero-panel` open ledger), **Research Finding & Case Studies** (`+25%` output benchmark from 7+ tool consolidation & `50–70%` labor cost spread), **What Emplowise Does** (`#payroll`, `#performance`, `#policy` ruled rows), and **Emplowise is building EmploStart**.

## Compact Ask Emplowise button, navy-free Emerald design language, AMOLED theme & zero-data-collection line (2026-12-11)

- **Compact `Ask Emplowise` launcher (`public/css/chat.css`, `resources/views/partials/chat.blade.php`)**: Reduced desktop launcher height from `38px` to a compact `30px` emerald pill (`34px` on mobile) with tighter corner spacing and forest-obsidian chat header contrast.
- **Design language cleanup & navy removal (`public/css/tokens.css`, `layout.css`, `pages.css`, `theme.css`)**: Replaced cobalt/navy blue (`#081b3e`, `#050f26`, `#0a1a33`) and cyan/purple washes across cards, hero panels, dark bands, footer, and featured pricing tiers with Forest Charcoal / Obsidian (`#0f1916` / `#090e0c`) so Green + White harmonize without blue clashes, and fixed dark-mode pricing `.price-capacity` contrast.
- **True `#000000` AMOLED theme (`theme.css`, `theme.js`, `ThemeBootstrap.php`, `header.blade.php`)**: Added pitch-black AMOLED mode (`#000000` background, `#040806` hairline cards, `#34d399` emerald accents) on 1-click cycle (`Light -> AMOLED -> Obsidian Dark -> Light`) with zero FOUC and updated CSP hash.
- **Zero-data-collection notice (`config/emplowise.php`, `footer.blade.php`)**: Added `"Emplowise does not collect data."` prominently in the site-wide footer, consent dialog, and chat footer note.

## Service stack clarity, interactive cost calculator, case studies & pricing feature lists (2026-12-11)

- **Clear 4-layer Service Stack + Cost Calculation -> Case Studies -> Book a Call flow (`what-we-do.blade.php`, `public/js/services.js`, `config/emplowise.php`)**: Added a 4-layer Service Stack overview at the top of `/what-we-do` leading into an interactive `#cost-calculation` PKR estimator, verified `#case-studies` benchmarks, and a prominent `Book a call` CTA (`route('contact')`).
- **De-duplicated Free HR Audit CTAs (`header.blade.php`, `footer.blade.php`, `layouts/app.blade.php`, `home.blade.php`, `what-we-are.blade.php`, `why-emplowise.blade.php`)**: Updated primary navigation/dock/hero/band CTAs to `Start with a cost calculation` and `Book a call` while keeping `Free HR Audit` cleanly accessible once as a general feature in Footer Resources and its dedicated `/free-hr-audit` route.
- **4–6 included features per pricing tier (`why-emplowise.blade.php`, `config/emplowise.php`, `public/js/pricing.js`)**: Expanded Starter (`5` features), Business (`6` features), and Custom Retainer (`5` features + live slider quota) to itemize exactly what each retainer covers upfront.

## Replace Brand Kit 2026 and Branding Guidelines 2026 with updated editions (2026-12-11)

- **Brand Kit 2026 (`public/downloads/Emplowise-Brand-Kit-2026.docx`, `docs/brand-kit/BRAND_KIT.md`)**: Installed the updated 9-page Brand Kit featuring all 11 visual Emplowise/EmploStart lockup swatches (with and without icon), 12 editorial swatches with exact CMYK/RGB/WCAG 2.1 values, `--bg-surface`/`--emerald-forest` CSS token reconciliation, `Outfit` + `Plus Jakarta Sans` type hierarchy, and Heading 1 OOXML structure verified by `verify-office.py`.
- **Branding Guidelines 2026 (`public/downloads/Emplowise-Branding-Guidelines-2026.docx`, `docs/brand-kit/BRANDING_GUIDELINES.md`)**: Installed the updated 7-page Branding Guidelines covering Positioning, Verbal Identity, 6-Tier Evidence Discipline, Scope Boundaries, Interface Rules, Channel Matrix, Decision Owners, and the 7-Point Creative Evaluation Rubric.

## Deterministic SLM Dice bot engine & 66-node playbook dataset (2026-12-11)

- **Deep audit & strategic SLM architecture (`docs/BOT_ANALYSIS_AND_SLM_PLAN.md`, `docs/bot/emplowise-bot-master-dataset.csv`)**: Audited all 62 uploaded CSV nodes, resolved conflicting USD prices/unfilled `[AGENT_FILL]` placeholders to live PKR tiers (`40k`/`75k`/`40k–120k`), 5-day trial charter, squad `#10/#07/#08/#01`, `Karachi, Pakistan` contacts, and added 4 core pillar & Custom AI ERP nodes (`66` verified nodes total).
- **Sørensen-Dice hybrid engine (`public/js/bot-dataset.js`, `public/js/chat.js`, `public/css/chat.css`)**: Added fuzzy bigram Dice similarity, persona & continuity memory, Roman Urdu/Urdu expansion, symbol/spam/slot-capture fail-safes, proportional typing delay, conversational prefixes, engagement hooks, clickable `next_record_ids` chips, and deep-link site pills while preserving `48/48` routing parity and server fallback parity.

## Editorial home redesign, tabbed services, pricing logic, team philosophy & expanded sidebar (2026-12-11)

- **Main sidebar & bottom taper**: Added `Where's AI?`, `Our Story` (Story, Philosophy & Team), `Resources` (`/docs`), and `FAQ` alongside `Home`, `Services`, `Pricing`, and `Free HR Audit` in `header.blade.php`; kept `EmploStart` (untouched), `Contact`, `Pitch Deck`, `Terms`, and `Privacy` cleanly in the footer taper and contextual links.
- **New Home look (`home.blade.php`)**: Warm Alabaster editorial split hero featuring the playbook tagline, 9-to-5 HR hire contrast scorecard, 3 upgraded Content Pillars, and the 3-step `1 Meeting + Free Audit → 5-Day Written Trial` entry strip.
- **Clickable pillar tabs & breakdown tables (`what-we-do.blade.php`, `public/js/services.js`)**: Added keyboard-accessible ARIA pillar tabs (`01`, `02`, `03`, `All 14`) pairing plain-English outcomes with a responsive breakdown table (`Service | What happens in practice | Written deliverable`).
- **Basic 3-tier pricing + logic band (`why-emplowise.blade.php`)**: Kept Starter (`PKR 40k`, 3 hires), Business (`PKR 75k`, 5–7 hires), and Custom (`PKR 40k–120k` slider) crisp and added the 4-point pricing & 5-day trial logic explanation directly underneath.
- **Philosophy + Team & Contact TL;DR (`what-we-are.blade.php`, `contact.blade.php`)**: Added `Emplow + Wise` word architecture, 4 Philosophy cards (`Ordo`, `Disciplina`, `Gravitas`, `Aequitas`) above the jersey squad, and default-open TL;DR Terms + Karachi HQ anchor on `/contact` (keeping `/free-hr-audit` and `/contact` separate).

## Playbook audit, copy scripts & Brand Kit 2026 documentation upgrade (2026-12-11)

- **Playbook analysis & upgraded scripts (`docs/PLAYBOOK_ANALYSIS_AND_UPGRADE.md`)**: Audited the *Master Playbook*, *14-Page Website Plan*, and *Copywriting Playbook* PDFs, resolved conflicts against Brand Kit 2026 and current packages (`40k`/`75k`/`40k–120k` slider + Custom AI ERPs), produced ready-to-deploy layman-first copy scripts (Blocks A–J), and mapped all sections onto the uncluttered 4-link sidebar without expanding navigation bloat.
- **Full documentation & Office suite synchronization**: Updated `docs/brand-kit/{BRAND_KIT,BRANDING_GUIDELINES,COMPANY_PROFILE,PORTFOLIO,PITCH_DECK,WEBSITE_BREAKDOWN,TOOL_STACK,README}.md`, `docs/GROQ_ASSISTANT_PLAN.md`, and `docs/STATIC_HOSTING.md`; fixed missing logo paths and migrated `tools/brand-kit/{build-docx,build-pptx}.py` to the 2026 palette and `Outfit` typography; rebuilt and verified all 7 DOCX + 1 PPTX deliverables in `public/downloads/` (`verify-office.py`).

## 4-link sidebar, slim landing page, 40k–120k slider & Custom AI ERPs (2026-12-11)

- **Ultra-slim sidebar & trimmed landing page**: Reduced sidebar to 4 primary links (`Home`, `Services`, `Pricing`, `Team`) + `Free HR Audit` CTA; trimmed `home.blade.php` to Hero + 3 Pillars; removed `company-profile` and `portfolio` pages (preserved via `301` redirects).
- **Non-negotiable retainers + Custom 40k–120k slider**: Updated Starter (`PKR 40,000/mo`, non-negotiable, **3 recruitments**), Business (`PKR 75,000/mo`, non-negotiable, **5–7 recruitments**), and added an interactive **PKR 40,000 – 120,000** Custom Retainer slider (`public/js/pricing.js`) on `/why-emplowise`.
- **Plain-English services & Custom AI ERPs**: Rewrote all 3 pillars and 14 services in plain layman's language and converted `/what-we-are-building` into affordable **Custom AI ERPs** for SMEs.

## Simplified navigation, football-jersey squad & Groq free-tier translation assistant (2026-12-11)

- **Streamlined UX & fewer buttons**: Reduced primary sidebar/header navigation to 5 core destinations (`Home`, `Services`, `Pricing`, `Team & Story`, `EmploStart`) plus 1 primary CTA (`Free HR Audit`), trimmed redundant sections on `what-we-are` and `why-emplowise`, and simplified the mobile dock to 1 primary button.
- **Football jersey team layout**: Redesigned `/what-we-are#team` with numbered football jerseys (`#10` Abdul Hadi — Founder, Strategic Marketer & Project Lead; `#07` Muhammad Farooq — Co-Founder; `#08` Umama Jamal — Psychologist).
- **Compact `Ask Emplowise` + Free Groq API & translation layer**: Shrunk `.chat-launcher` to a compact `38px` pill, added `GroqClient` (`GROQ_API_KEY` free tier, `llama-3.3-70b-versatile` / `llama-3.1-8b-instant`) with grounded FAQ, documentation, and staff expertise, plus an English/Roman Urdu/Urdu translation layer in `EmplowiseAssistant` and `public/js/chat.js`. Added `docs/GROQ_ASSISTANT_PLAN.md` and `public/llms.txt`.

## Brand Kit 2026 refresh, collapsible sidebar, Vite/GSAP motion & security hardening (2026-12-11)

- **Brand Kit 2026 alignment**: Replaced legacy raster logos with 11 outlined `.svg` vector masters (`emplowise-*`, `emplostart-*`, `logo-mark*`) plus WebP fallbacks and updated favicons; reconciled `public/css/tokens.css` and `public/css/components.css` to the 12 editorial swatches (Authority Navy `#081B3E`, Forest Emerald `#065F46` AAA CTAs, Signal Emerald `#047857`, Warm Alabaster `#FAF9F6`, Warm Stone `#F2EFE9`, Hairline Sand `#E2DFD7`) and self-hosted `Outfit` 600/700 display typography; added `DESIGN.md`.
- **Collapsible desktop sidebar (`1200px+`)**: Upgraded `header.blade.php`, `layout.css`, `theme.css`, `icon.blade.php`, and `app.js` with a persistent collapsible sidebar (`236px` expanded ↔ `72px` icon rail) and single-click access to all core, company, and resource routes.
- **Toolstack upgrade for Vercel**: Added `package.json`, `vite.config.js`, and `resources/js/motion.js` (`gsap` + `ScrollTrigger`) compiled to self-hosted `public/build/motion.js` for GPU-composited reveals, a session-gated splash screen, top navigation loader, and speculative route prefetching (`prefers-reduced-motion` safe). Hardened `vercel.json` with `cleanUrls`, immutable `/build/` caching, and full CSP directives.
- **Content & security hardening**: Trimmed redundant copy across `home`, `what-we-do`, `what-we-are`, and `why-emplowise`, removed the em-dash in `config/emplowise.php`, defaulted `SECURITY_CSP_MODE` to `enforce`, enforced `uuid` validation in `ChatController`, and sanitized `CspReportController` logging. Added `docs/AUDIT_AND_STRATEGIC_PLAN.md` and updated `docs/brand-kit/TOOL_STACK.md`.

## Team page rebuilt as a reporting line (2026-12-05)

- Meet the team is no longer a three-tab window. Muhammad Ali sits in his own
  bar across the top, labelled Advisor & Founder, and the three specialists
  branch beneath him on one hairline rail: Abdul Hadi, Umama Jamal and Farooq.
- Roster change: Samarah Nabil comes off the page. Umama Jamal (Psychologist)
  and Farooq (Legal) join with short, role-based bios rather than invented
  credentials. The advisor bio now says he founded the practice; the co-founder
  bio is cut to two sentences so the cards sit level.
- Kept the design language and dropped the props: same cream page, navy card,
  teal hairline, mono micro-labels, numbered indexes and initials blocks until
  the official shoot. The tab markup and its 60-line script are gone, so the
  page now renders as one card with a real hierarchy instead of tab panels.
  JSON-LD still emits one Person per profile, now four.
- Verified: 57 tests (906 assertions), SEO 15/15 with a 143-character
  description, ux-gate 275/275 light and dark, export plus static render.

## EmploStart repositioned as a method, not a tool (2026-12-01)

- Rewrote the EmploStart page around what the product actually is: a mindset and
  method for avoiding structural unemployment, not an app of tools, a PDF or a
  prompt pack. The hero now names structural unemployment, the ATS checker
  becomes step one, and a single hairline row sets out the four routes out: get
  hired, win a client, upskill, build your own.
- The 14 letters are framed as evidence requests with a written next step, not
  prompts to paste; the six modules read as the carrying structure. Intake,
  privacy and pledge copy follow the same language.
- Same positioning propagates to the home launcher, the FAQ entries, the
  company profile, the portfolio line, the docs library card (now "Letters
  Library 2026") and the assistant's EmploStart answer in both the PHP service
  and the browser knowledge base.
- SEO locks hold: primary keyword still appears in title, h1, intro and h2;
  description 142 characters. Verified: 57 tests (902 assertions), SEO 15/15,
  ux-gate 275/275 light and dark, deterministic CSS bundle.

## Copy diet, warm-paper palette and a flatter home and contact (2026-11-30)

- Cut the copy across the whole site to the same rhythm: intros are one to two
  sentences, body blocks two to three lines and never more than four. All 15
  SEO intros are shorter but keep their primary keyword; descriptions stay in
  the 135–155 character window, so the SEO gate is untouched. Repeated
  "confirmed in writing after your Free HR Audit" clauses were collapsed to one
  price-foot sentence on the pricing page and one note under the catalogue.
- Removed structural clutter rather than restyling it: the contact page drops
  the market-fact line, the "what happens next" card and the social card; What
  We Do drops the chip row, the per-pillar services table and the trailing CTA
  band; Why Emplowise drops the per-card bullet lists, the compare table and
  the twelve-row catalogue table in favour of a three-column catalogue of names.
  Values, audiences, method steps, auto lists, accordions, the audit aside,
  launcher stats and pledge points are now flat hairline rows or columns
  instead of nested cards.
- Repainted to a warm-paper canvas with teal-only accents. The cool ice/gray
  surfaces become `--offwhite`, `--line`, `--surface-2/3` warm neutrals, and
  decorative multi-hue gradients, aurora layers, grain and the purple CTA glow
  are removed (the home hero keeps its navy/teal/aqua wash). Fonts, icons and
  typography are unchanged; brand navy and teal stay the accent colours, with a
  new `--teal-ink` for small text on tinted pills so AA holds in light and dark.
- UX gate: the hero CTA height comparison now rounds the fractional
  `bounding_box` value before checking 44px, so mobile emulation can no longer
  report a 44px target as 43.9999px. The requirement is unchanged.
- README now opens with a Screenshots section: ten captures from the static
  export in `docs/media/` (seven light desktop pages, two dark, one phone home),
  replacing the note that the repository carries no images.
- Verified: 57 tests (902 assertions), SEO 15/15, ux-gate 275/275 light and
  dark, deterministic CSS bundle.

## Calmer home hero: brand-first and cheaper to paint (2026-11-29)

- Removed the third (indigo) glow, the faint grid overlay and the noise layer
  from the home hero, and dropped the slow orb drift animations. The hero is a
  still two-orb navy / teal / aqua wash now — inside the brand palette, with no
  off-palette purple — which also stops the first screen from reading as a
  generic "glow" template.
- Confined to the home hero (`.hero` / `.hero-mesh` are used only on `/`). Hero
  copy, the primary call to action, typography, layout, routes, metadata,
  pricing, analytics and the team facts are untouched.
- Lighter paint: the full-page hero capture fell from 1.8 MB to 0.67 MB, which
  tracks the removed layers and animation; the dead `.mesh-grid` / `.mesh-noise`
  rules and their data-URI noise were deleted with them.
- Verified: 57 tests (902 assertions), SEO 15/15, ux-gate 275/275 (light and
  dark), deterministic CSS bundle.

## Dark-mode AA repair, token pass and a two-theme gate (2026-11-29)

- Fixed pre-existing dark-mode WCAG AA contrast gaps that a light-only gate
  could never catch: deep-teal accent labels (kickers, method numbers, badges,
  launcher counters, the services `h3.s39`) now use the brand aqua on the
  midnight-navy ground; the first column of data tables and pending badges
  leave the light-surface navy/amber-deep for the dark ink/amber; the value
  cards sit on the dark surface instead of light-on-dark. All fixes stay inside
  the existing brand hues.
- Pinned the pitch-deck: each slide's fixed-artboard `--slide-*` palette now
  also governs its headings, so the dark theme no longer paints light ink on
  the white/mist slides. Light rendering is byte-for-byte unchanged.
- Modernised literals to the design tokens with zero visual drift: invariant
  brand hexes (`--navy`, `--teal-deep`, `--white`, `--aqua`, `--cyan`,
  `--cyan-deep`, `--indigo`, `--magenta`, `--text-on-dark`) replace the raw
  values in the showcase, pages, layout and chat styles. Theme-flipping tokens
  were deliberately not substituted, so pinned deck grounds and the light
  surface stay pinned.
- Motion respects `prefers-reduced-motion` for chat messages, the typing dots,
  the wizard step and the marquee, not just the reveal and hero.
- Footer navigation links now expose `aria-current="page"`.
- UX gate widened to 8 viewports (adds 1024 and 1920) and a dark-theme axe pass
  at the phone and desktop breakpoints: 275/275 checks. This closes the gap
  that let the dark contrast bugs ship; the gate is now the regression net for
  both themes.
- Verified: 57 tests (902 assertions), SEO 15/15, static export renders,
  ux-gate 275/275 (light + dark), deterministic CSS bundle. Copy, routes,
  metadata, analytics, pricing and team facts are untouched.

## UX score-lift: navigation, conversion, mobile, trust (2026-11-27)

- Flattened the mobile drawer (1040px and below) so every page is one tap away
  instead of nested under a group, and added a focus-on-open plus a Tab focus
  trap so the drawer works without a pointer. Desktop navigation is unchanged.
- Added a thumb-reach dock on phones (640px and below): the two primary actions
  (Free HR Audit, EmploStart) stay one thumb away once the hero scrolls off,
  hidden while the consent bar or chat is open, suppressed over the footer, and
  `inert`/`aria-hidden` when it is not shown. Ships only with JS; the header
  keeps the actions without it.
- Trimmed the mobile hero so the primary call to action lands in the first
  screen, with a "Why teams switch" disclosure carrying the longer support copy.
- Deferred the consent banner: it now waits for the first scroll or interaction
  (or a 60% viewport scroll) instead of covering the hero on load.
- Tucked the chat launcher on downward scroll so it stops crossing content.
- Raised coarse-pointer tap targets to 44px (brand, theme toggle, nav toggle,
  header buttons, footer links and the footer call to action); 24px+ elsewhere.
- Accessibility: removed the reveal opacity so axe no longer reads hidden text
  as low contrast (motion preserved via transform); underlined in-text links on
  the legal and showcase pages; darkened the team-focus label, the EmploStart
  launchers and the pitch-deck body text within the existing brand hues; fixed
  the audit-aside landmark and the duplicate "Resources" landmark on contact.
- Added a sticky first column to wide data tables below 900px and a scrollable
  jump bar with a fade/chevron affordance to the docs/company-profile/
  portfolio/pitch-deck pages.
- New gate: `php artisan emplowise:ux-gate` runs a headless Playwright/axe pass
  over 15 routes at 6 viewports (overflow, axe, tap targets, deferred consent,
  first-screen CTA, drawer trap, dock appearance). Wired as a non-blocking
  weekly GitHub Actions job; `tools/ux-gate/check.py` holds the checks.
- New docs: `docs/UX-METRICS.md` (event taxonomy, metric definitions, baseline,
  gate description) and `docs/UX-HYPOTHESES.md` (ICE-ranked shipped and blocked
  hypotheses).
- Verified: 57 tests (902 assertions), SEO 15/15, static export renders, ux-gate
  185/185 across 15 routes x 6 viewports, deterministic CSS bundle. Brand kit,
  colours, fonts and logos are unchanged.

## Phase 8 SEO rewrite applied (2026-11-26)

- Applied the Phase 8 rewrite to every public page. Titles, descriptions,
  primary and secondary keywords, H1s and the intro/answer blocks now carry the
  audited wording, and each intro doubles as the extractable AEO answer.
- The home hero gained a `.hero-lead` answer block under the H1, the four doors
  now point at Our Story, What We Do, Pricing and the Free HR Audit, and the
  hero support and closing band carry the rewritten copy.
- Added `/terms/` and `/privacy/` to `EmplowiseSeoAudit` (issue I-33). Both
  legal pages keep every clause in substance; the H1, H2 and intro now carry the
  page's primary keyword so the gate covers them.
- Structured data upgraded to the master graph: `Organization` with `@id`,
  `legalName`, `contactPoint` and offer catalogue, a `WebSite` node, a
  `WebPage` per page, and a `BreadcrumbList` on every indexable page except the
  home root and the noindex pitch deck. Per-page `Person` x3, `Service` (audit),
  `WebApplication` (EmploStart) and legal `datePublished`/`dateModified` added.
  Nothing invented: no `sameAs`, no ratings, no phone number.
- Placeholder social links removed from the footer and contact page (I-04,
  I-25); the contact card now says a LinkedIn page is in progress. Nav label
  `Meet Emplowise` became `Home`.
- Verified: `php artisan emplowise:seo-audit` passes all 15 routes, the full
  suite passes (57 tests), and the static export renders 15 pages with valid
  JSON-LD and in-range titles and descriptions.

## Vercel Git integration, branch publisher (2026-11-24)

- Added `.github/workflows/publish-vercel-branch.yml`, which renders the site and
  force-pushes it to a single-commit `vercel-static` branch, so Vercel's own Git
  integration can serve it without running PHP. Dormant until the repository
  variable `VERCEL_BRANCH_ENABLED` is `true`, and independent of the CLI
  workflow: run one or the other.
- `docs/VERCEL.md` now opens with the choice between the two routes, gives the
  seven setup steps for the Git integration (variables, render, project
  settings, first-deploy checks, domain, retiring the old host, day to day),
  and keeps the CLI path as the alternative. The ignored-build-step command that
  stops Vercel compiling PHP on every push is documented with its exit codes.
- Verified locally: the publish step produces an 82-file branch, one commit, and
  the rendered base URL intact.

## Vercel fixes and documentation (2026-11-24)

- Correction: redirects now use `permanent: true` instead of the `statusCode`
  override. `statusCode` is marked private in Vercel's published JSON schema;
  `permanent` is the documented switch and answers 308. The smoke test already
  accepted either code.
- Correction: the catch-all header rule no longer sets `Cache-Control`. Two
  rules matched every asset, which left the merge order to decide whether the
  one-day asset cache applied at all. Vercel answers static HTML with
  `max-age=0, must-revalidate` already, so only the asset rules opt in.
- Deploy step links the folder to the project through a written
  `.vercel/project.json` instead of relying on environment variables alone, so
  a non-interactive run cannot create a second project or prompt for a scope.
  The deployment URL is written to the job summary.
- Smoke test extended: an unknown path must answer 404 with the custom page,
  following `/pricing` must land on 200, and `/css/site.css` must carry the
  asset cache header, which proves the rule reached the CDN rather than only
  the repository.
- Added `docs/VERCEL.md`: setup, the configuration table with the reasoning
  behind each choice, off-platform checks, a troubleshooting table, limits and
  rollback. `docs/STATIC_HOSTING.md` now links to it instead of carrying a
  second copy, and the `/docs` hub lists it as the fifth operational note.
- Verified: `vercel.json` validates against the published schema with zero
  errors, 57 tests pass, the SEO audit passes all 13 routes, and a local export
  serves the expected folder layout.

## Vercel deployment target, static (2026-11-23)

- Added `vercel.json`, which makes the existing static export deployable on
  Vercel without running Laravel there: trailing slashes for the
  `/page/index.html` layout, five permanent redirects for the legacy routes,
  and the response headers a `<meta>` tag cannot send, notably
  `frame-ancestors 'none'`, `nosniff`, `X-Frame-Options`, HSTS and a referrer
  and permissions policy matching `SecurityHeaders`. HTML revalidates; assets
  cache for a day because their names are not content-hashed.
- Added `.github/workflows/deploy-vercel.yml`. It renders `build/static` with
  the production base URL, fails on a missing page, a `localhost` leak or an
  inert audit form, deploys with the Vercel CLI, then checks status codes and
  headers on the published site. It is dormant until the repository variable
  `VERCEL_ENABLED` is set, so it cannot publish by itself.
- Added `VercelConfigTest`, which compares the redirect map and header values
  with the exporter and `config/security.php` so the second copy of those rules
  cannot drift silently.
- Documentation. `docs/STATIC_HOSTING.md` now covers the one-time setup, the
  safety checks, the preview limitation (the export bakes one absolute base
  URL) and the rollback. GitHub Pages remains the canonical host until someone
  decides otherwise, and no domain or DNS record was changed.

## Internal executive report, documentation only (2026-11-23)

- Added an internal executive report to the Docs repo: business context, dated
  Pakistan evidence with five `[CANNOT VERIFY]` items and the audit field that
  would settle each, twelve verbatim copy blocks, one labelled fictional case
  study, the four dashboard cards with their formulas, the twelve-field employee
  data format, and a ten-item implementation priority list. It ships as a
  self-contained interactive HTML file plus an A4 print companion of 23 pages,
  rebuilt from inside the Docs repo with `make report` and checked with
  `make report-check`.
- Cross-referenced it from both repos: `docs/reports/` in the Docs repo holds the
  Markdown source of truth, Open Evidence Ledger items 21 to 25 name the five
  missing measurements, and `docs/README.md` plus `docs/REPO_TOPOLOGY.md` here
  record that the report never crosses the sync boundary. `sync.py` copies only
  `.docx` and `.pptx` from `exports/`, so an internal report cannot reach
  `public/downloads/` by accident.
- No public change. No route, view, config copy, price, stylesheet or asset was
  touched, and neither proposed page addition is implemented. The two supplied
  headlines are assigned to the proposed sections in the report only; the frozen
  homepage `h1` and the site appearance are unchanged.
- Documentation repair. Added `scripts/check_links.py` and `make links` to the
  Docs repo, fixed two dead relative links, and extended the theme contract so
  the same tokens, durations and reduced-motion rules apply outside the site.

## v2.1 — Brand kit and showcase pages (2026-11-23)

Tag: `v2.1-brand-kit-and-showcase`. The CI repair below shipped earlier in the
same release line.

- Added three long-form pages on one shared stylesheet: `/company-profile`
  (company facts, buying situations, scope, method, services, pricing,
  leadership), `/portfolio` (evidence policy, four shipped artifacts, systems
  table, case-study standard) and `/pitch-deck` (eight grounded slides). Each
  page carries its own download, a sticky jump navigation that clears the
  desktop rail and the mobile header, and no `[To Verify]` marker.
- Made the deck interactive in 3.0 KB of deferred JavaScript: a live `01 / 08`
  counter with `aria-live`, 44px prev/next buttons, an `aria-pressed`
  presentation mode, arrow and Escape keys, an IntersectionObserver scroll sync
  and reduced-motion awareness. Every slide pins its own ground colours, so
  dark mode cannot invert navy or white slides. Print is A4 landscape with one
  slide per page; the page head and ambient background are dropped.
- Extended the static export to fourteen pages, added `css/showcase.css` and
  `js/deck.js` to the copied assets, kept `/pitch-deck` on `noindex,follow` and
  out of the sitemap, and left the five legacy redirects in place.
- Linked Company Profile, Portfolio and Pitch Deck from the shared footer
  groups. The header Company dropdown keeps its four marketing routes.
- Added Feature coverage for the three routes (unique titles, one `h1` each,
  no internal markers, readable DOCX/PPTX packages) and for the export (showcase
  assets, seven downloads, base-prefixed links, sitemap exclusion). The CI smoke
  test now asserts the three pages, the showcase assets and the deck `noindex`.
- Reconciled the documents with the built site: PORTFOLIO, PITCH_DECK,
  TOOL_STACK, THEME_AND_MOTION, README, STATIC_HOSTING and REPO_TOPOLOGY now
  state fourteen pages, 62 tests and 922 assertions, twelve bundle sources and
  three CI parity harnesses. Rebuilt the six DOCX files and the eight-slide PPTX
  through the verified pipeline.
- Release hygiene. Tagged the pre-merge `main` `backup/pre-showcase-push-20261123-004151`,
  wrote a verified git bundle and a worktree archive outside the repository,
  then fast-forwarded `main` to the release commit and pushed `main`, the
  release tag and the backup tag to `origin`.

Release scorecard (local export, 2026-11-23):

| Check | Result |
| --- | --- |
| Pages | 14 rendered, 5 redirects, 404, robots, sitemap (13 entries) |
| SEO audit | 12 configured routes, all titles and descriptions in range |
| Feature suite | 62 tests, 922 assertions |
| Parity | interview 11/11, ATS 6/6, profile 5/5, chat routing 48/48 |
| CSS bundles | `site.css` 133.5 KB, `hub.css` 19.4 KB, both fresh |
| Showcase assets | `showcase.css` 25.3 KB, `deck.js` 3.0 KB deferred |
| Office files | 6 DOCX + 1 PPTX, `verify-office` pass, 55.8–80.1 KB |
| Downloads | 7 files copied with base-prefixed links |
| Accessibility | One `h1` per page, visible focus, 44px controls, AA contrast on every slide ground |

## v2.1 — CI repair (2026-11-22)

- Tracked the database tree. `database/.gitignore` ignored everything, so the
  migrations, `UserFactory` and `DatabaseSeeder` had never been committed: local
  runs passed because the files sat on disk, while the first CI run cloned
  without them and `RefreshDatabase` could not create `audit_requests` or
  `chat_messages` (4 failures, 500 instead of 201/200). The ignore file now
  covers only `*.sqlite`/`*.sqlite-journal`, and the five migrations, the
  factory and the seeder are in the repository. Verified in a detached worktree
  containing tracked files only: 60 tests pass, bundles are fresh, parity and
  the keyless export smoke test pass.

## v2.0 — Executive redesign (2026-11-22)

- Final verification pass. Lighthouse (mobile and desktop) on `/`,
  `/emplostart/` and `/free-hr-audit/` now scores 100 for accessibility, best
  practices and SEO, with performance 95–100. Two fixes came out of it: links
  inside `.form-status` are underlined (the keyless mailto link sat on the error
  red with a 1.16:1 colour difference), and footer navigation links are
  `min-height`/`min-width: 28px` so they clear the WCAG 2.2 target-size rule.
  No horizontal overflow at 375px, and the footer capture shows the five-link
  columns unchanged apart from the extra row height.
- Release hygiene. Deleted the two placeholder tests
  (`tests/Feature/ExampleTest.php`, `tests/Unit/ExampleTest.php`) and the now
  empty `Unit` suite from `phpunit.xml`; the Feature suite is the contract (60
  tests, 827 assertions). `docs/screenshots/` is git-ignored and untracked
  (`git rm -r --cached`), and the README no longer embeds the 22 image binaries.
  Added `.github/workflows/ci.yml` (push to `main`, PRs, manual): bundle
  freshness (`git diff --exit-code` after `emplowise:bundle-css`), `node
  --check` on every script, SEO audit, tests, interview/ATS/profile parity, and
  a keyless static-export smoke test asserting `index.html`, `404.html`, the
  audit form and the CSP meta. README, `REPO_TOPOLOGY`, `THEME_AND_MOTION` and
  `AGENTS.md` were reconciled (Laravel 13, 60 tests, CI entry, local-only
  captures).
- Turned the EmploStart tool rail into a sticky segmented bar on small screens.
  Below 1000px it pins under the header (`position: sticky`, `--z-sticky`) in a
  five-column grid; below 760px it becomes one horizontal scroll row with
  scroll snap, a hidden scrollbar and a bottom active underline, so the active
  panel stays near the fold instead of sitting below a three-row tab grid.
  `.hub-panel` gained scroll margins that clear the pinned rail, and dark mode
  now paints inactive tab numbers with `--d-accent` (measured
  `rgb(94,234,212)` on `rgba(10,10,11,0.9)`). Resume experience/education rows
  and their empty states are now built with `createElement`/`textContent`
  rather than templated `innerHTML`, and every remaining `innerHTML` write is
  an empty-string clear. Verified at 360x640, 375x667, 1366x900 and 1440x900:
  15/15 headless checks (no page overflow, pinned rail clears the header,
  panel scroll margins, tab/hash switching, example load, hostile text rendered
  as text, reset clearing storage, blocked-storage fallback, prompt filter) with
  zero console errors; interview/ATS/profile parity 22/22 fixtures. 62 tests,
  829 assertions.
- Hardened the audit wizard and deferred the chat widget. The step label is
  now `aria-live="polite" aria-atomic="true"`, so moving between steps is
  announced; while a submission is in flight the form carries
  `aria-busy="true"` and the button is disabled and relabelled, and both clear
  in `finally`. The wizard now refers to its own `form` node throughout rather
  than the module-level lookup (seven call sites), and the new
  `test_audit_wizard_exposes_progress_and_autocomplete_hooks` locks the
  `novalidate`, `aria-live`, four-step and autofill contract. Chat wiring
  moved inside `bind()`: nothing touches the panel on first paint, and binding
  happens on the first launcher click, `pointerenter`, focus, a
  `[data-open-chat]` click, or an idle slot (`requestIdleCallback` with a
  1200 ms `setTimeout` fallback). `window.EmplowiseChat.intent/reply` is still
  assigned immediately, so the parity harness is unaffected. Verified on a
  keyless export and a send-mode copy: 21/21 headless Chromium checks
  (inline-error focus, draft restore, keyless preview never posts, busy state
  during a 700 ms delayed send, success panel, lazy chat open and local reply,
  zero console errors on `/`, `/emplostart/`, `/student-hub/` and the audit),
  plus 48/48 chat routing cases. 62 tests, 826 assertions.
- Rebuilt the team showcase as an honest card. The simulated macOS window bar
  (traffic-light dots, fake `team.emplowise` URL, meta label) and the two
  rotated stacked-card layers behind it are gone, along with their CSS and the
  three now-unused `copy.team.window_*` keys and the duplicate `kicker` key.
  Tabs, window and photo frame now use `--surface*`, `--border-subtle` and
  `--ink-*`, so tab names are readable in dark mode (measured
  `rgb(233,239,248)` on `rgb(8,24,47)`); the number and role accents switch to
  `--d-accent`/`--d-ink-dim`. The FAQ accordion gained `id`-linked triggers,
  `role="region"` panels with `aria-labelledby`, a real `hidden` state that the
  filter keeps in sync, and Escape-to-collapse. Contact keeps email as the only
  verified channel (no invented `tel:`), and `.btn--sm`, contact chips, the
  email link, `.filter-btn` and the search clear button are now 44px targets.
  Above-the-fold check on a local export: the home h1 and hero CTA sit inside
  the fold at 1366x768 (CTA bottom 545), 1440x900 (546) and 375x667 (591); the
  page-head on `/what-we-are` ends at 466/589 for those viewports. 61 tests,
  814 assertions; headless Chromium shows zero console errors at all six
  light/dark viewport runs.
- Made the theme pre-paint safe without loosening the CSP. The palette is now
  applied by a single inline script emitted from
  `App\Support\ThemeBootstrap::SCRIPT`; the CSP (`script-src 'self'`) carries
  its exact SHA-256 hash, appended by `SecurityHeaders::policy()` for Laravel
  responses and by `ExportStatic::cspMeta()` for the static `<meta>`. `theme.js`
  is `defer` and handles only toggles, labels and `localStorage`; the 404 page
  gets the same bootstrap. The latin-ext `@font-face` blocks and their two
  `.woff2` files were removed (English-only copy), so each weight is one font
  request. `SecurityHeadersTest` recomputes the hash from the rendered `<head>`;
  `ExportStaticTest` asserts the bootstrap and its hash on every page.
  Measured on a local export: `/` 178.6 KB CSS+JS (site.css 134.5 KB), `/emplostart`
  320.2 KB including `hub.css` and the toolkit; no `hub.css` or toolkit JS on any
  other page. Headless Chromium under the static CSP: zero console errors on
  `404.html`, `/`, `/emplostart/`, `/free-hr-audit/`; dark preference applies
  before the stylesheet; toggle persists across reload. 60 tests, 760 assertions.
- Locked the redesign workflow and recorded the baseline. `CLAUDE.md` was a
  byte-identical duplicate of the Laravel Boost placeholder `AGENTS.md` (both
  1,446 B) and is deleted; `AGENTS.md` is now the rulebook with the three exact
  Artisan commands, the test and parity commands, the SEO copy freeze, the
  navy/teal + Montserrat/Plus Jakarta Sans brand lock, the read denylist, and the
  edit -> bundle -> test -> docs -> commit loop. Baseline on tag
  `pre-redesign-backup` (`b08d31b`): 58 tests / 742 assertions, SEO audit 9/9,
  parity 6 ATS + 11 interview + 5 profile + 48 chat. Grep inventory for the
  planned redesign: 270 hardcoded colour declarations outside
  `tokens.css`/`theme.css`/generated bundles, 31 `z-index` rules (`300, 220,
  140, 120 x2, 100, 95, 40, 1, -1, -2`), 20 `innerHTML`, 7 `localStorage`, and 3
  `fetch(` sites, one root-relative `/api/audit` fallback in `audit.js`, and zero
  `Student Hub` strings. Work branch: `feat/emplowise-redesign`.
- Closed the static API boundary and made the keyless audit state actionable.
  Every `/api/*` route now has a client-side fallback that runs before any
  request: `chat.js` checks for `data-endpoint`, `student.js` checks each
  endpoint before `postJson()`, and `audit.js` checks
  `data-audit-mode="web3forms"`. The audit form now carries
  `data-fallback-email` (from `config/emplowise.php`); a keyless export shows
  "Online booking is not connected in this preview build" with a `mailto:` link
  on arrival and on submit instead of failing silently. New assertions in
  `ExportStaticTest` scan every exported HTML file for `/api/chat`,
  `/api/audit`, `/api/student/`, and `/api/csp-report`, and check the email
  fallback. Headless Chromium against a local export confirmed zero `fetch()`
  calls, zero `/api/` requests, and zero console errors on `/free-hr-audit/`,
  `/`, and `/emplostart/` (ATS run included). 58 tests, 742 assertions.
  `docs/STATIC_HOSTING.md` documents the endpoint matrix.
- Split the layout and the EmploStart page into partials, with no rendered change.
  `layouts/app.blade.php` now includes `partials/header.blade.php` and
  `partials/footer.blade.php`, both cut verbatim from the layout (3,429 and 2,834
  bytes). The three tool tabs on `/emplostart` moved to
  `partials/emplostart/{interview,ats,profile}.blade.php` (110/88/59 lines) and
  the page fell from 491 to 237 lines (3 insertions, 257 deletions). Resume and
  Prompts panels stay inline, since they are not among the three named tabs.
  Panel comments stay in the parent: Laravel 8's view engine `ltrim`s included
  output, so an indented comment inside a partial would shift whitespace. Both
  refactors were proven by rendering before and after and diffing with the
  per-session CSRF token and dev port normalised — identical for `/`,
  `/contact`, `/what-we-are` and `/emplostart`. 56 tests pass. README views tree
  updated. Backup branch: `backup/main-pre-partials-2026-11-22` (at `776dc65`).
- Replaced the team placeholder portraits with a CSS initials avatar. The
  showcase checks `portrait` for `placeholder-`; while it matches, each panel
  shows initials derived from the profile name (`MA`, `AH`, `SN`) in a 4:5 block
  instead of the stand-in image, and flips back to the real `<picture>` as soon
  as a confirmed headshot path is set. Styling lives in `pages.css` (new
  `.team-avatar` rules; inline CSS is blocked by the export CSP) and removes
  about 44 KB of portrait WebP from the team page along with three image
  requests. `team.js` was left alone: it is a full ARIA tab widget with roving
  `tabindex` and arrow/Home/End keys, not a minor toggle, and it loads from
  `pages/what-we-are.blade.php`, not the layout. Two assertions that encoded the
  placeholder markup were updated. 56 tests pass. `CONTENT_EDITING_GUIDE.md`
  documents the swap. Backup branch: `backup/main-pre-team-avatars-2026-11-22`
  (at `ca5636e`).
- Cleaned up favicons and social cards. The head now declares exactly two icons,
  both at the site root (`favicon.ico` any size, `favicon.png` 32×32), and the
  duplicate `public/img/favicon.png` is deleted. Open Graph gained
  `og:image` + `og:image:alt`, the Twitter card moved to
  `summary_large_image`, and `twitter:image` + `twitter:image:alt` were added,
  defaulting to `img/logo-primary.png` and overridable per page with
  `@section('og_image')`. `ForcePublicUrl` was collapsing same-origin absolute
  URLs, so `og:image` and `twitter:image` were added to its keep list next to
  `canonical` and `og:url`; image URLs stay absolute in both the app and the
  static export, including subdirectory bases. `public/robots.txt` now points at
  an absolute `Sitemap:` URL (the exported robots.txt already built one from
  `--base`). Verified over real HTTP and a static export: absolute
  `og:image`/`twitter:image`, two icon links, 56 tests pass, SEO audit 9/9.
  Backup branch: `backup/main-pre-seo-meta-2026-11-22` (at `fc8b475`).
- Added a real 404 page. `resources/views/errors/404.blade.php` extends
  `layouts.app` and shows a 404 kicker, one `<h1>`, and links to Home, the Free
  HR Audit and Contact. A missing route now returns 404 with the full site
  chrome instead of a bare error. `ExportStatic::notFound()` was aligned to the
  same three links; the command already wrote `404.html` at the build root, so
  GitHub Pages serves it for unknown paths. Verified: dynamic 404 is 404 with one
  h1 and all three links; exported `404.html` carries base-prefixed links; 56
  tests pass. Backup branch: `backup/main-pre-404-page-2026-11-22` (at
  `2401958`). README views tree updated.
- Inlined the SEO `<h1>`. `resources/views/partials/seo-h1.blade.php` is deleted;
  every template in `resources/views/pages/` now renders its own `<h1>` from
  `$seo['h1']` and `$seo['h1_accent']` with the same markup, so each page has
  exactly one visible semantic heading and the existing `.hero h1` /
  `.page-head h1` styles still apply. The rendered `<h1>` is byte-identical to
  the previous build on all 11 exported pages (1 h1 and 1 accent each, no page
  with zero or multiple). Backup branch: `backup/main-pre-h1-inline-2026-11-22`
  (at `636e8db`). `CONTENT_EDITING_GUIDE.md` notes that the copy keys drive the
  markup now; 56 tests pass and the SEO audit is 9/9.
- Removed the intro splash. `resources/views/partials/intro.blade.php`,
  `public/css/intro.css` and `public/js/intro.js` are deleted; the layout no
  longer includes the partial or loads the script, and `intro.css` is out of
  the `site.css` manifest (bundle 139.7 KB → 132.8 KB). Dead references went
  with it: the `intro-pending` / `emplowise:intro-done` branch in `consent.js`,
  the dark `.intro` rule in `theme.css`, and the stale comment in
  `consent.css`. The consent card now opens ~700ms after load on a first visit
  instead of waiting for an intro event. Backup branch:
  `backup/main-pre-intro-removal-2026-11-22` (at `bf37387`). README source
  counts and `docs/THEME_AND_MOTION.md` updated; all 56 tests pass.
- UX refresh: the landing page is now a map, the chrome is slimmer, and dark
  mode is true black.
  - **Cookie choice on arrival.** With no stored `emplowise:consent` value, the
    preferences card opens by itself shortly after load (~700ms), so every first
    visit gets a choice. The floating `.consent-fab` pill, its CSS
    and its JS timers were removed. Reopening lives in the footer's
    "Cookie settings" button.
  - **Legal pages.** `/terms` and `/privacy` are real pages driven by
    `config('emplowise.seo.terms/privacy')` and
    `config('emplowise.copy.legal.terms/privacy')`, rendered through the shared
    `pages/legal.blade.php` (numbered sections, sticky "On this page", cross
    links, updated date). They are in the sitemap and the static export, which
    now emits 11 pages. Footer links: Terms, Privacy, Cookie settings.
  - **Compact footer.** Reduced top and bottom padding, a two-sentence bio,
    smaller type and social icons, a single legal row, and no bottom space
    reserved for the removed floating pill.
  - **AMOLED dark mode.** `--d-page` is `#000`, surfaces are neutral graphite
    (`#0a0a0b` / `#101012` / `#17171a`), lines are white-alpha, and the hero,
    navy bands and footer use near-black gradients with the teal/indigo glows
    retained. Brand accents, the reverse logo and contrast ratios (17.0:1 body,
    9.01:1 secondary) are preserved. `theme-color` is `#000000` in dark.
  - **Visible motion.** A CSS-only `hero-in` entrance staggers the hero copy and
    panel on load; shortcut and pillar cards lift and slide their arrows on
    hover. All of it is inside `prefers-reduced-motion: no-preference`.
  - **Desktop left rail.** From 1200px the header becomes a fixed 184px column:
    brand at the top, vertical nav, theme toggle and audit CTA pinned to the
    bottom, and `body { padding-left: 184px }`. The consent card sits beside the
    rail. The top bar and mobile drawer are untouched at 1199px and below, which
    keeps the change CSS-only and easy to roll back.
  - **Less white space, clearer paths.** Section padding fell from
    `clamp(4rem, 8vw, 7.5rem)` to `clamp(3rem, 5.5vw, 5rem)`, the hero and page
    heads are tighter, and the four-card `copy.home.shortcuts` grid (What we do,
    Pricing, EmploStart, Contact) fills the gap where the long scroll used to
    be. The home page no longer repeats the method, pricing or EmploStart
    sections; they remain on `/why-emplowise` and `/emplostart`.
  - Tests updated for 11 pages (page render, SEO snippets, diagnostics, sitemap
    count) and the static-export file list. Docs updated in
    `docs/THEME_AND_MOTION.md` and `CONTENT_EDITING_GUIDE.md`.
- Reworked the contact page's closing area and the shared footer:
  - `footer_note` is now SEO-facing brand copy — human resource partner,
    remote HR for teams of 5 to 100, free HR audit, HR Business Manager, and
    retainers from PKR 40,000 — with the grammar of the draft fixed. It is the
    same bio on every page, so `/contact` and the site footer read alike.
  - The contact meta description was rewritten to 143 characters (within the
    SEO audit's 135–155 range) and now matches the AI card's wording.
  - Removed "Market: Pakistan" and the long-term expansion line from the
    footer's Start here column, leaving the email as the single entry.
  - The footer bottom is now copyright plus `footer_tagline`
    ("People analytics without bias, so CEOs can set new standards."). The
    previous scope disclaimer is gone.
  - Removed the footer dark-mode and cookie buttons. Dark mode remains in the
    header and the mobile drawer. (The floating consent pill described in this
    pass was superseded by the UX refresh above: the card now opens on the first
    visit and "Cookie settings" lives in the footer legal row.)
  - The duplicate contact micro line ("Website is actively being built…") was
    removed; `micro_copyright` and `micro_status` no longer exist.
  - The closing AI card is compact at every breakpoint (max 56rem, 1.02–1.18rem
    heading, 0.82rem body, 0.72rem chips) and reads "Ask your favourite GPT
    about Emplowise". It remains the last block before the footer.
  - Docs updated in `docs/THEME_AND_MOTION.md` and
    `CONTENT_EDITING_GUIDE.md`; the contact test now checks the footer tagline
    instead of the removed micro keys.
- Reduced motion no longer flattens the whole interface: movement, loops and
  the intro's travel are removed, but 0.18s colour, opacity and shadow fades
  remain, so hover and focus still register. Reveals, the rotator and the hero
  parallax stay disabled in that mode by design.
- `?intro=1` replayed the intro regardless of the once-per-session flag, for
  demos and for checking the timing. (Superseded: the intro has since been
  removed, so the flag no longer does anything.)

## 2026-11-22 — documentation pass

- Added `docs/THEME_AND_MOTION.md`: theme selection and persistence, the toggle
  contract, the token strategy, a dark-mode checklist, branding derivatives, and
  the motion timeline.
- Added `docs/REPO_TOPOLOGY.md`: the original/copy relationship, the sync
  workflow, backup tags, and why `main` is bot-owned.
- Added this changelog, backfilled from the full history.
- Corrected the README asset inventory and added the styles pipeline section.
- Refreshed every screenshot and added light/dark pairs for all nine pages.
- Disabled the publisher in the copy so failed builds stop appearing on sync.

## 2026-11-22

**Added**

- Dark mode: pre-paint theme bootstrap, OS default, stored choice, toggles in the
  header, nav drawer and footer, a dark palette across every page and the audit
  tool, and reverse-logo derivatives with the alpha haze removed (`18ad800`).
- Team page and AI automation page on the static build (`88d57ec`).

**Changed**

- Slower motion: intro holds 1.65s and exits over 0.7s, scroll reveals 0.95s,
  tokens 0.22/0.42/0.95s, hero rotator 3.8s (`18ad800`).
- Contact page rebuilt: direct-line panel with hours, reply window and base, a
  three-step "what happens next", email compose/copy, social and resource cards,
  and a full-width AI shortcut strip (`18ad800`).
- Intro sequence, consent banner and social links; first-load weight cut
  (`c53a53d`).
- Pages renamed and the tagline system rebuilt (`ba03993`).
- EmploStart page and site copy rewritten (`f5bf9fa`), tools restored (`daeb87b`).

**Fixed**

- Static export rewrites `srcset` candidates under the project base, so the
  header logo resolves on GitHub Pages (`51e6210`).
- Accessibility across hub, chat, audit form and 404 (`e27ad1f`), audit wizard
  focus management and field errors (`2be44d7`).
- Chat suggestion chips mirror the server router offline (`288535c`).
- Toolkit line splitting counts characters, not bytes; ATS keyword score uses
  PHP rounding semantics (`fa92a79`, `d505b68`, `b7474fe`).

## 2026-11-21

**Added**

- SEO foundation: canonical URLs, social cards, JSON-LD, sitemap, robots, and an
  `emplowise:seo-audit` command (`78aa556`, `f2f3273`).
- HSTS with `preload` on HTTPS (`0845185`) and consistent frame denial in the app
  and at the edge (`4b231ff`).
- Student Hub planning set: research, strategy and upgrade plan (`39221cb`).
- EmploStart upgrades: interview score dimensions and next probe (`8729e2c`),
  ATS synonyms and title checks (`db8576d`), local resume autosave (`67c6b82`),
  profile target role (`7b36546`), chat intent scoring (`2af7c3a`), prompt
  category counts (`f0ab597`).
- Browser ports of the interview, ATS and profile engines (`cd1ed39`), static
  publishing with a real form (`10e6ca1`).

**Changed**

- Strict heading order, touch targets and anchor offsets (`656a8dc`).
- Internal jargon replaced with plain scoping wording (`b853471`).
- Editing guide updated for the new controls (`972d079`).

**Fixed**

- Client scripts, scroll locking and mobile form ergonomics (`a2d724f`).
- Toolkit parity: offline chat (`22b8cee`), rendering without sessions or a
  database (`73d6d4f`), hyphen and mixed-script parity tests (`7acae6b`).

**Tests**

- SEO tags, sitemap, asset scoping and heading order (`da1886d`).

## 2026-11-20

- Initial import of the Laravel site, README/licence merge and the demo badge
  (`4a1d711`, `96f3d12`, `9d5660e`, `cbc447d`, `e4b5679`).
- Student tools surface the API message instead of a bare error (`b4bf66b`).

## Conventions

- `feat`, `fix`, `chore`, `docs`, `test`, `ci` prefixes; one concern per commit.
- Backups before a risky change: a git tag, a `git bundle` and a worktree archive
  stored outside the repository.
- Update this file in the same change set as the behaviour it describes.
