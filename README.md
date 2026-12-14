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
    <img src="https://img.shields.io/badge/Live%20Website-Open-065f46?style=flat-square" alt="Live Website">
  </a>
  <a href="https://github.com/Diocese-trees/Emplowise-Website-Phase-I/actions/workflows/ci.yml">
    <img src="https://github.com/Diocese-trees/Emplowise-Website-Phase-I/actions/workflows/ci.yml/badge.svg" alt="CI Status">
  </a>
</p>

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

- **2026 Brand Identity & Tri-Theme Polarity**: Paper White (`#FAFAF8`) light mode, Obsidian Dark (`#090E0C`), and True AMOLED (`#000000`) display modes with zero-delay theme switching and high-contrast Forest Emerald (`#065F46`) / Emerald (`#34D399`) accents.
- **Collapsible Sidebar & Responsive Drawer**: Desktop left-rail navigation (`236px` expanded / `72px` collapsed) and mobile slide drawer covering `Home`, `Services`, `Pricing`, `Custom AI ERPs`, `Our Story`, `Team`, `Partners`, `Testimonials`, `EmploStart`, `Resources`, `FAQ`, and `Contact`.
- **Four Core HR Pillars & 14 Services (`/what-we-do`)**: Dedicated tabs across **Payroll**, **Performance Management**, **Policy & Documentation**, and **Recruitment** displaying concise service bullet cards, a `Full details` breakdown trigger, cost calculator, and published PKR retainers.
- **Free HR Audit & Interactive Contact (`/free-hr-audit`, `/contact`)**: Guided diagnostic intake plus a simplified contact form paired with a flippable Emplowise visiting card.
- **Grounded Assistant (`Emplobot`)**: Compact chat toggle with optional Groq API key layer and deterministic local SLM-style fallback (`bot-dataset.js`) delivering concise answers with inline links.
- **EmploStart Career Launcher (`/emplostart`)**: Dedicated bridge to the live standalone `EmploStart` platform (`https://emplostart.vercel.app`) for early-career candidates and pivoters.
- **Dedicated Our Story (`/what-we-are`) & Squad Slider Team (`/team`) Pages**: Separated Story beat (`Why Emplowise`, `How We Started`, `What We Do Different`) and a top squad slider above a spacious rotating portrait/jersey FIFA card (`#10` Abdul Hadi, `#11` Muhammad Farooq, `#03` Umama Jamal, `#09` Muhammad Ali) with bottom bio and links panel.
- **Partner Walls & Testimonials (`/our-partners`, `/partners-wanted`, `/testimonials`)**: Horizontal-scroll partner cards showing a 4-pillar breakdown, crest, and company links (`Advegen`, `Arch`, `Ark Media`, `Softiqo`), alongside client testimonial slots.
- **Interactive Pitch Deck & Brand Downloads (`/pitch-deck`, `/docs`)**: Browser-based presentation deck alongside downloadable Word (`.docx`), PowerPoint (`.pptx`), and PDF deliverables.
- **Fast Navigation & Viewport-Locked FAQ (`/faq`)**: Home splash reveal, top route loader, hover prefetching, reduced-motion support, and a viewport-locked FAQ search bar.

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
    Resources --> Docs["/docs : Documentation & Downloads"]
    Resources --> FAQ["/faq : Locked-Search FAQ"]
    Resources --> Contact["/contact : Contact & Visiting Card"]
    Resources --> Legal["/terms & /privacy"]
```

| Section | Live Routes | Legacy Redirects (`301`) |
| :--- | :--- | :--- |
| **Core Buyer Pages** | `/`, `/what-we-do`, `/why-emplowise`, `/free-hr-audit` | `/pricing` -> `/why-emplowise` |
| **Company & Proof** | `/what-we-are`, `/team`, `/testimonials`, `/our-partners`, `/partners-wanted`, `/what-we-are-building`, `/pitch-deck` | `/company-profile` -> `/what-we-are`, `/portfolio` -> `/what-we-do`, `/ai-automation` -> `/what-we-are-building` |
| **Toolkit & Support** | `/emplostart`, `/docs`, `/faq`, `/contact`, `/terms`, `/privacy` | `/career-hub` -> `/emplostart`, `/student-hub` -> `/emplostart` |

---

## Tool Stack

- **Backend & Rendering**: PHP 8.3, Laravel 13, Blade Templates, SQLite
- **Frontend & Motion**: Custom CSS Design Tokens (`Outfit` + `Plus Jakarta Sans`), Vanilla JavaScript, Native Web Animations API & IntersectionObserver
- **AI & Forms**: Groq API translation/query layer with deterministic local SLM-style fallback (`Emplobot`), plus Web3Forms for static audit & contact delivery
- **Brand & Quality Tooling**: Python (`python-docx`, `python-pptx`, `Pillow`) + Chromium headless PDF compilation, PHPUnit, Playwright checks, GitHub Actions, and SonarQube configuration
- **Hosting Targets**: Vercel Production (`https://emplowise.vercel.app`, dual-linked to `https://emplostart.vercel.app`) alongside GitHub Pages static fallback

---

## What Is Planned Ahead (Future Roadmap)

- **Custom Domain Cutover on Vercel**: Point the custom domain to Vercel production with edge caching and live `WEB3FORMS_ACCESS_KEY` / `GROQ_API_KEY` secrets.
- **Sequential Final Documentation Sync**: Execute a 4-batch sequential update across all `docs/*.md`, `public/downloads/*.docx/.pptx`, and `deliverables/emplowise-manual/` PDFs so every artifact matches production UI.
- **Official Portraits, Renders & Partner Details**: Swap portrait placeholders, custom software reserve frames (`Attendance Bot`, `Check-in Bot`, `Performance Dashboard`, `Sales Tracker`, `Interview Tracker`), and partner details as high-resolution assets arrive.
- **Client Portal & Reporting (Phase II)**: Authenticated client workspaces for monthly HR reporting packs, payroll calendars, and audit tracking.
- **SonarQube Cloud Quality Gate**: Connect automated PR scanning via `sonar-project.properties` for continuous code, duplication, and security monitoring.

---

## Documentation

| Document | Description |
| :--- | :--- |
| [`DESIGN.md`](DESIGN.md) | 2026 visual tokens, typography scale, layout rules, and accessibility floor |
| [`docs/brand-kit/BRAND_KIT.md`](docs/brand-kit/BRAND_KIT.md) | 2026 logo construction, colour swatches, spacing, and surface guidelines |
| [`docs/brand-kit/BRANDING_GUIDELINES.md`](docs/brand-kit/BRANDING_GUIDELINES.md) | Brand voice, positioning, evidence tiers, and evaluation rubric |
| [`docs/brand-kit/COMPANY_PROFILE.md`](docs/brand-kit/COMPANY_PROFILE.md) | Company overview, retainers, and service model |
| [`docs/brand-kit/PORTFOLIO.md`](docs/brand-kit/PORTFOLIO.md) | Evidenced deliverables and shipped work |
| [`docs/brand-kit/PITCH_DECK.md`](docs/brand-kit/PITCH_DECK.md) | Eight-slide pitch deck narrative and speaker notes |
| [`docs/brand-kit/WEBSITE_BREAKDOWN.md`](docs/brand-kit/WEBSITE_BREAKDOWN.md) | Route inventory, interactive modules, and URL structure |
| [`docs/brand-kit/TOOL_STACK.md`](docs/brand-kit/TOOL_STACK.md) | Platform versions, quality gates, and Phase II upgrade ledger |
| [`docs/SONARQUBE_VERCEL_STRATEGIC_PLAN.md`](docs/SONARQUBE_VERCEL_STRATEGIC_PLAN.md) | Code quality, repo cleanup, and Vercel custom-domain rollout ([PDF](docs/SONARQUBE_VERCEL_STRATEGIC_PLAN.pdf)) |
| [`docs/HOME_TEAM_STORY_STRATEGIC_PLAN.md`](docs/HOME_TEAM_STORY_STRATEGIC_PLAN.md) | Home hero/splash/curiosity CTA, Emplobot, sidebar cleanup & Story/Team split plan |
| [`docs/AUDIT_AND_STRATEGIC_PLAN.md`](docs/AUDIT_AND_STRATEGIC_PLAN.md) | UX, UI, cybersecurity, and structural audit report |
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
