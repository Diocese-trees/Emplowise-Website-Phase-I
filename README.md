<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="docs/media/logo-readme-dark.png">
    <img src="docs/media/logo-readme-light.png" alt="Emplowise" width="320" height="86">
  </picture>
</p>

<h3 align="center">Helping SMEs &amp; Startups manage their resources, talent, and prospects strategically.</h3>

<p align="center">
  Emplowise helps you save your time, manages your talent, and allows you to strategically grow your business from expert-level advice on managing human capital.
</p>

<p align="center">
  <a href="https://emplowise.vercel.app/">
    <img src="https://img.shields.io/badge/Emplowise%20Vercel-Live-065f46?style=flat-square" alt="Emplowise Vercel Live">
  </a>
  <a href="https://emplostart.vercel.app/">
    <img src="https://img.shields.io/badge/EmploStart%20Vercel-Live-065f46?style=flat-square" alt="EmploStart Vercel Live">
  </a>
  <a href="https://github.com/Diocese-trees/Emplowise-Website-Phase-I/actions/workflows/ci.yml">
    <img src="https://github.com/Diocese-trees/Emplowise-Website-Phase-I/actions/workflows/ci.yml/badge.svg" alt="CI Status">
  </a>
  <a href="https://github.com/Diocese-trees/Emplowise-Website-Phase-I/releases/tag/v2026.12.14-locked">
    <img src="https://img.shields.io/badge/Locked%20Release-v2026.12.14-059669?style=flat-square" alt="Locked Release v2026.12.14">
  </a>
</p>

---

## Live Deployments & Ecosystem Repositories

| Project | Role | Live URL (Vercel / Pages) | GitHub Repository |
| :--- | :--- | :--- | :--- |
| **Emplowise Main Website** | Corporate HR outsourcing platform, Services, Pricing, Emplobot, Team & Docs | [emplowise.vercel.app](https://emplowise.vercel.app/) *(Primary)* · [Cloudflare Workers](https://emplowise.emplowise.workers.dev/) · [Railway](https://emplowise-production.up.railway.app/) · [GitHub Pages](https://diocese-trees.github.io/Emplowise-Website-Phase-I/) | [`Diocese-trees/Emplowise-Website-Phase-I`](https://github.com/Diocese-trees/Emplowise-Website-Phase-I) |
| **EmploStart Platform** | Standalone browser-local career & CV readiness app (Non-AI default, AI opt-in) | [emplostart.vercel.app](https://emplostart.vercel.app/) *(Primary)* · [Cloudflare Workers](https://emplostart.emplowise.workers.dev/) · [Railway](https://emplostart-production.up.railway.app/) · [GitHub Pages](https://diocese-trees.github.io/EmploStart/) | [`Diocese-trees/EmploStart`](https://github.com/Diocese-trees/EmploStart) |
| **Emplowise Docs** | Brand kit source of truth, design tokens, DOCX/PPTX & PDF generators | N/A | [`Diocese-trees/Emplowise-Docs`](https://github.com/Diocese-trees/Emplowise-Docs) |
| **Private 1:1 Shadow Mirror** | Exact read-only 1:1 mirror of `Emplowise-Website-Phase-I` (branches, tags, `gh-pages`) | N/A | [`Diocese-trees/Emplowise-repo-qodar-ai-work-in-progress`](https://github.com/Diocese-trees/Emplowise-repo-qodar-ai-work-in-progress) *(private)* |

---

## Website Preview (Desktop & Mobile · Light & Dark Mode)

### Desktop (`1440 × 900`)

| Light Mode | Dark Mode |
| :---: | :---: |
| ![Emplowise Desktop Light Mode](docs/media/desktop-light.jpg) | ![Emplowise Desktop Dark Mode](docs/media/desktop-dark.jpg) |

### Mobile (`375 × 812`)

| Light Mode | Dark Mode |
| :---: | :---: |
| <img src="docs/media/mobile-light.jpg" width="280" alt="Emplowise Mobile Light Mode"> | <img src="docs/media/mobile-dark.jpg" width="280" alt="Emplowise Mobile Dark Mode"> |

---

## Website Features

- **2026 Brand Identity & Tri-Theme Polarity**: Paper White (`#FAFAF8`) light mode, Obsidian Dark (`#090E0C`), and 100% pure `#000000` AMOLED black mode with zero-delay theme switching and Forest Emerald (`#065F46`) / Emerald (`#34D399`) accents.
- **Spacious Collapsible Sidebar & Desktop Web Animations**: Desktop left-rail navigation (`252px` expanded / `72px` collapsed) with `21px` icons and native Web Animations API + IntersectionObserver entrance transitions across desktop browsers.
- **Landscape HR Pillars & Concise Tabs (`/what-we-do`)**: Four core HR pillars (**Payroll**, **Performance Management**, **Policy & Documentation**, **Recruitment**) displayed in landscape stack cards with single-line main services, concise bullet tabs, a `Full details` breakdown drawer, and the HR Cost Calculator.
- **Landscape Pricing & `"Do you want to negotiate?"` Custom Slider (`/why-emplowise`)**: Full-width landscape pricing cards pairing each tier with its 4 single-line HR pillar rows, an HR Manager cost-analysis quote, and the interactive `PKR 40k - 120k` custom negotiate slider.
- **Upgraded Assistant (`Emplobot`)**: Compact drawer delivering `1-2` line replies with inline links, an **AI On / Off toggle**, and optional browser-only Free Groq API key support (`localStorage`) alongside local deterministic SLM fallback (`bot-dataset.js`).
- **EmploStart Career Launcher (`/emplostart`)**: Dedicated bridge to the live standalone `EmploStart` platform (`https://emplostart.vercel.app`) for early-career candidates and pivoters.
- **Editorial Our Story (`/what-we-are`) & Cinematic Team (`/team`)**: Reduced-box Story layout with an interactive 3-part Leadership Video Stage (`Founder's`, `Co-Founders'`, `Advisor's Message`) and a top squad slider above cinematic `16:10` portrait/jersey FIFA cards (`#10` Hadi, `#11` Farooq, `#03` Jamal, `#09` Ali) with bottom bio and links.
- **Corporate Partner Scroll (`/our-partners`, `/partners-wanted`) & Testimonials (`/testimonials`)**: Horizontal scroll showcase displaying each partner's crest, 4-pillar breakdown, and website/social link slots (`Advegen`, `Arch`, `Ark Media`, `Softiqo`).
- **The Why of Emplowise Docs Hub (`/docs`) & Hidden Join-the-Team (`/join-the-team`)**: In-browser document reader modal, `Download` buttons, and `TL;DR` executive summaries on `/docs`, plus a footer-linked `/join-the-team` page with a local browser Resume & Profile Role Matcher.
- **Compact Icon Footer & Locked FAQ Search (`/faq`)**: Compact footer with Email, Dial, and Social icons, exact legal/AI Policy links, and a viewport-locked FAQ search bar (`0px` drift on scroll).

---

## Emplowise Website Site Map

```mermaid
flowchart TD
    Home["/ (Home)"] --> Core["Core Buyer Journey"]
    Home --> Company["Company, Team & Partners"]
    Home --> Resources["Tools, Docs & Legal"]

    Core --> WhatWeDo["/what-we-do : 4 Pillars & 14 Services"]
    Core --> WhyUs["/why-emplowise : Pricing & Comparison"]
    Core --> Audit["/free-hr-audit : Free HR Audit"]

    Company --> Story["/what-we-are : Our Story"]
    Company --> Team["/team : Squad Slider & Bio Cards"]
    Company --> Testimonials["/testimonials : Client Outcomes"]
    Company --> Partners["/our-partners & /partners-wanted"]
    Company --> AI["/what-we-are-building : Custom AI ERPs"]
    Company --> Pitch["/pitch-deck : Pitch Deck"]

    Resources --> EmploStart["/emplostart : EmploStart Bridge"]
    Resources --> Docs["/docs : The Why of Emplowise"]
    Resources --> FAQ["/faq : Locked-Search FAQ"]
    Resources --> Contact["/contact : Dial the Team & Contact"]
    Resources --> Join["/join-the-team : Join & Role Matcher"]
    Resources --> Legal["/terms & /privacy#ai-policy"]
```

| Section | Live Routes | Legacy Redirects (`301`) |
| :--- | :--- | :--- |
| **Core Buyer Pages** | `/`, `/what-we-do`, `/why-emplowise`, `/free-hr-audit` | `/pricing` -> `/why-emplowise` |
| **Company & Proof** | `/what-we-are`, `/team`, `/testimonials`, `/our-partners`, `/partners-wanted`, `/what-we-are-building`, `/pitch-deck` | `/company-profile` -> `/what-we-are`, `/portfolio` -> `/what-we-do`, `/ai-automation` -> `/what-we-are-building` |
| **Toolkit & Support** | `/emplostart`, `/docs`, `/faq`, `/contact`, `/join-the-team`, `/terms`, `/privacy` | `/career-hub` -> `/emplostart`, `/student-hub` -> `/emplostart` |

---

## Tool Stack

- **Backend & Rendering**: PHP 8.3, Laravel 13, Blade Templates, SQLite
- **Frontend & Motion**: Custom CSS Design Tokens (`Outfit` + `Plus Jakarta Sans`), Vanilla JavaScript, Native Web Animations API & IntersectionObserver
- **AI & Forms**: Groq API translation/query layer with deterministic local SLM-style fallback (`Emplobot`), plus Web3Forms for static audit & contact delivery
- **Brand & Quality Tooling**: Python (`python-docx`, `python-pptx`, `Pillow`) + Chromium headless PDF compilation, PHPUnit, Playwright checks, GitHub Actions, and SonarQube configuration
- **Hosting Targets**: Vercel Production (`https://emplowise.vercel.app`, primary, dual-linked to `https://emplostart.vercel.app`) alongside GitHub Pages static fallback; future Cloudflare Workers, Render, and Railway plan in [`docs/MULTI_HOST_DEPLOYMENT_PLAN.md`](docs/MULTI_HOST_DEPLOYMENT_PLAN.md)

---

## What Is Planned Ahead (Strategic Plan)

- **Emplobot Deep Research Expansion**: Research and verify 2026 FBR salary tax slabs, provincial SESSI/PESSI/EOBI rates, Karachi role-wise SME salary bands, Pakistan labour law checklists, and signed client rollout timelines to enrich the local SLM dataset.
- **Custom Domain Cutover on Vercel**: Connect the production custom domain on Vercel with edge caching and live `WEB3FORMS_ACCESS_KEY` / `GROQ_API_KEY` secrets.
- **Documentation Maintenance**: Synchronize future revisions via `Diocese-trees/Emplowise-Docs` (`19` DOCX, `19` PDF, and `7`-slide PPTX already compiled in `documents/`).
- **Official Portraits, Video Briefings & Partner Assets**: Replace placeholder slots with cinematic team portraits, Founder/Co-Founders/Advisor video recordings, custom software renders, and verified partner websites (`Advegen`, `Arch`, `Ark Media`, `Softiqo`).
- **Client Portal, QoL & SonarQube Quality Gate (Phase II)**: Authenticated client portals for monthly HR packs, full WCAG 2.2 AA touch-target standardization, and automated SonarQube Cloud scanning.

---

## Documentation

| Document | Description |
| :--- | :--- |
| [`DESIGN.md`](DESIGN.md) | 2026 visual tokens, typography scale, layout rules, and accessibility floor |
| [`docs/brand-kit/BRAND_KIT.md`](docs/brand-kit/BRAND_KIT.md) | 2026 logo construction, colour swatches, spacing, and surface guidelines |
| [`docs/brand-kit/BRANDING_GUIDELINES.md`](docs/brand-kit/BRANDING_GUIDELINES.md) | Brand voice, positioning, evidence tiers, and evaluation rubric |
| [`docs/brand-kit/COMPANY_PROFILE.md`](docs/brand-kit/COMPANY_PROFILE.md) | Company overview, retainers, and service model |
| [`docs/brand-kit/PORTFOLIO.md`](docs/brand-kit/PORTFOLIO.md) | Evidenced deliverables and shipped work |
| [`docs/brand-kit/PITCH_DECK.md`](docs/brand-kit/PITCH_DECK.md) | Seven-slide pitch deck narrative and speaker notes |
| [`docs/brand-kit/WEBSITE_BREAKDOWN.md`](docs/brand-kit/WEBSITE_BREAKDOWN.md) | Route inventory, interactive modules, and URL structure |
| [`docs/brand-kit/TOOL_STACK.md`](docs/brand-kit/TOOL_STACK.md) | Platform versions, quality gates, and Phase II upgrade ledger |
| [`docs/SONARQUBE_VERCEL_STRATEGIC_PLAN.md`](docs/SONARQUBE_VERCEL_STRATEGIC_PLAN.md) | Code quality, repo cleanup, and Vercel custom-domain rollout ([PDF](docs/SONARQUBE_VERCEL_STRATEGIC_PLAN.pdf)) |
| [`docs/HOME_TEAM_STORY_STRATEGIC_PLAN.md`](docs/HOME_TEAM_STORY_STRATEGIC_PLAN.md) | Home hero/splash/curiosity CTA, Emplobot, sidebar cleanup & Story/Team split plan |
| [`docs/AUDIT_AND_STRATEGIC_PLAN.md`](docs/AUDIT_AND_STRATEGIC_PLAN.md) | UX, UI, cybersecurity, and structural audit report |
| [`docs/proposals/PROPOSAL-2026-12-14-emplobot-groq-amoled-footer-story-join.md`](docs/proposals/PROPOSAL-2026-12-14-emplobot-groq-amoled-footer-story-join.md) | Strategic upgrade plan for Emplobot Groq, pure AMOLED, Story video stage, Join-the-Team & QA/QC |
| [`CHANGELOG.md`](CHANGELOG.md) | Chronological record of shipped website releases |

---

## Technical Breakdown

| Layer | Technology / Mechanism | Role on the Site |
| :--- | :--- | :--- |
| **Application Core** | Laravel 13 (PHP 8.3) | Routes all active pages, validates inputs, manages security headers, and builds static exports |
| **Templates & Copy** | Blade + `config/emplowise.php` | Single source of truth for SEO metadata, pricing, services, team, partners, and layouts |
| **Styling System** | Custom CSS Tokens (`public/css/site.css`) | Enforces the 12 Brand Kit 2026 tokens across Light, Obsidian Dark, and AMOLED themes |
| **Interactivity & Motion** | Vanilla JS + Native Web Animations | Drives collapsible sidebar, instant theme switch, FAQ viewport lock, team slider, and Emplobot |
| **Static Delivery** | `emplowise:export-static` + `vercel.json` | Compiles static HTML pages with caching rules, clean URLs, and CSP security headers |
| **Security Posture** | Enforced CSP, HSTS, UUID validation | Blocks unauthorized scripts/frames, sanitizes violation reports, and protects form endpoints |
| **Database (Server Mode)** | SQLite (`audit_requests`, `chat_messages`) | Stores audit submissions and chat transcripts when hosted on a live PHP server |

---

## Known Limitations

- **Static Host Constraints (Vercel Static / GitHub Pages)**: Static builds serve compiled HTML, so server-side SQLite persistence relies on browser storage, static fallback rules, and Web3Forms (or `mailto:` when unconfigured).
- **API Keys Required for Live Cloud Features**: Static form delivery requires `WEB3FORMS_ACCESS_KEY`, and live LLM responses on Emplobot require `GROQ_API_KEY`; without keys, local deterministic fallback runs cleanly.
- **Unresolved Visual & Partner Assets**: Official leadership portrait photography, custom software UI renders, partner writeups, and signed client testimonials sit in labeled slot containers awaiting final supply.
- **Standalone EmploStart Runtime**: The full browser-local career app lives in the separate `EmploStart` repository (`https://emplostart.vercel.app`), linked from `/emplostart`.
- **Monolithic Content Config**: Site copy currently resides in `config/emplowise.php`, planned for modular splitting in Phase II.

---

## A Note from the Board of Directors

> *(Left empty for now.)*
