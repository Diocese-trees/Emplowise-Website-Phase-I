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
  <a href="https://diocese-trees.github.io/Emplowise-Website-Phase-I/">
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

- **2026 Brand Identity & Dual Theme**: Warm Alabaster (`#FAF9F6`) light mode and Midnight Ink (`#050F26`) dark mode with instant toggle persistence, Authority Navy (`#081B3E`) headings, and high-contrast Forest Emerald (`#065F46`) calls to action.
- **Collapsible Sidebar & Responsive Drawer**: Streamlined desktop left-rail navigation (`Home`, `Services`, `Pricing`, `Where's AI?`, `Our Story`, `Team`, `EmploStart`, `Resources`, `FAQ`, `Contact`) with `236px` expanded / `72px` collapsed modes and generous whitespace.
- **Three Core HR Pillars**: Clear service structure covering **Payroll & HR Operations**, **Performance & People Insight**, and **Policy, Compliance & Documentation**, backed by published PKR monthly retainers.
- **Free HR Audit Wizard (`/free-hr-audit`)**: Guided multi-step intake with inline validation, draft saving, and instant booking confirmation or reference tracking.
- **Grounded AI Assistant (`Emplobot`)**: Built-in chat widget answering service, pricing, and EmploStart questions using verified business facts.
- **EmploStart Career Launcher (`/emplostart`)**: Entry hub connecting early-career candidates and career pivoters to EmploStart's career-readiness platform.
- **Dedicated Our Story (`/what-we-are`) & Animated Team (`/team`) Pages**: Focused Story beat (`Why Emplowise`, `How We Started`, `What We Do Different`) separated from interactive live animated football player cards (`#10` Abdul Hadi, `#07` Muhammad Farooq, `#08` Umama Jamal, `#01` Muhammad Ali).
- **Interactive Pitch Deck & Brand Downloads (`/pitch-deck`, `/docs`)**: Browser-based 7-slide deck alongside downloadable Word (`.docx`) and PowerPoint (`.pptx`) brand documents.
- **Fast Navigation & Motion**: Always-on Home splash reveal before entering the landing page, top navigation progress bar, hover/focus page prefetching, and reduced-motion accessibility support.

---

## Emplowise Website Site Map

```mermaid
flowchart TD
    Home["/ (Home)"] --> Core["Core Buyer Journey"]
    Home --> Company["Company & Trust"]
    Home --> Resources["Tools, Docs & Legal"]

    Core --> WhatWeDo["/what-we-do — Services & 3 Pillars"]
    Core --> WhyUs["/why-emplowise — Pricing & Comparison"]
    Core --> Audit["/free-hr-audit — Free HR Audit Wizard"]

    Company --> Story["/what-we-are — Our Story"]
    Company --> Team["/team — Team Player Cards"]
    Company --> Profile["/company-profile — Company Profile"]
    Company --> Portfolio["/portfolio — Portfolio"]
    Company --> AI["/what-we-are-building — Where's AI"]
    Company --> Pitch["/pitch-deck — 7-Slide Pitch Deck"]

    Resources --> EmploStart["/emplostart — EmploStart Launcher"]
    Resources --> Docs["/docs — Documentation & Downloads"]
    Resources --> FAQ["/faq — Frequently Asked Questions"]
    Resources --> Contact["/contact — Contact Us"]
    Resources --> Legal["/terms & /privacy"]
```

| Section | Live Routes | Legacy Redirects (`301`) |
| :--- | :--- | :--- |
| **Core Buyer Pages** | `/`, `/what-we-do`, `/why-emplowise`, `/free-hr-audit` | `/pricing` → `/why-emplowise` |
| **Company & Proof** | `/what-we-are`, `/team`, `/what-we-are-building`, `/pitch-deck` | `/company-profile` → `/what-we-are`, `/portfolio` → `/what-we-do`, `/ai-automation` → `/what-we-are-building` |
| **Toolkit & Support** | `/emplostart`, `/docs`, `/faq`, `/contact`, `/terms`, `/privacy` | `/career-hub` → `/emplostart`, `/student-hub` → `/emplostart` |

---

## Tool Stack

- **Backend & Rendering**: PHP 8.3, Laravel 13, Blade Templates, SQLite
- **Frontend & Motion**: Custom CSS Design Tokens (`Outfit` + `Plus Jakarta Sans`), Vanilla JavaScript, Vite 6, GSAP 3 (`ScrollTrigger`)
- **AI & Forms**: Alibaba Cloud Model Studio (`qwen-max` / `kimi`) with deterministic local fallback; Web3Forms for static audit submissions
- **Brand & Quality Tooling**: Python (`python-docx`, `python-pptx`, `Pillow`) for Office deliverables; PHPUnit, GitHub Actions, and SonarQube-ready configuration
- **Hosting Targets**: GitHub Pages (current demo) and Vercel (configured for production custom domain)

---

## What Is Planned Ahead (Future Roadmap)

- **Vercel Production Launch & Custom Domain**: Cut over from the GitHub Pages preview to Vercel with a custom domain, edge caching, and live Web3Forms audit delivery.
- **UX & Navigation Consolidation**: Streamline the sidebar from 12+ links down to 5 core destinations, reduce audit form friction, and trim overlapping brochure sections.
- **EmploStart Standalone Integration**: Deep-link the 6 live career utility modules from the standalone `EmploStart` product repository.
- **Client Portal & Reporting (Phase II)**: Authenticated client workspaces for monthly HR reporting packs, payroll calendars, and audit tracking.
- **SonarQube Cloud Quality Gate**: Connect automated PR scanning via `sonar-project.properties` for continuous code, duplication, and security monitoring.
- **Official Team Photography & Vector Signage**: Replace placeholder initials with official leadership portraits and roll out the 2026 `.svg` logo masters across print collateral.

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
| **Application Core** | Laravel 13 (PHP 8.3) | Routes all 15 pages, validates inputs, manages security headers, and generates static exports |
| **Templates & Copy** | Blade + `config/emplowise.php` | Single source of truth for SEO metadata, pricing, services, and shared UI layouts |
| **Styling System** | Custom CSS Tokens (`public/css/site.css`) | Enforces the 12 Brand Kit 2026 swatches, dark mode, and collapsible sidebar without frameworks |
| **Interactivity & Motion** | Vanilla JS + Vite / GSAP 3 | Drives the sidebar toggle, theme switch, audit wizard, chat widget, splash screen, and loader |
| **Static Delivery** | `emplowise:export-static` + `vercel.json` | Compiles pages to static HTML with subpath/domain URLs, caching rules, and security headers |
| **Security Posture** | Enforced CSP, HSTS, UUID validation | Blocks unauthorized scripts/frames, sanitizes violation reports, and protects form endpoints |
| **Database (Server Mode)** | SQLite (`audit_requests`, `chat_messages`) | Stores audit submissions and chat transcripts when hosted on a live PHP server |

---

## Known Limitations

- **Static Host Constraints (GitHub Pages)**: GitHub Pages serves static HTML only, so server-side SQLite persistence, live Model Studio AI calls, and HTTP response headers (`HSTS`, server `CSP`) are unavailable there; the static build falls back to a `<meta>` CSP, browser-side chat rules, and Web3Forms (or `mailto:` when unconfigured).
- **Web3Forms Key Required for Live Static Forms**: Online booking on static exports (GitHub Pages / Vercel) requires `WEB3FORMS_ACCESS_KEY` to be configured in repository secrets.
- **Unresolved Commercial & Team Assets**: Official leadership portrait photography, signed client references, and final recruitment/legal fee schedules remain pending confirmation after Free HR Audits.
- **Standalone EmploStart Runtime**: The 6 interactive career modules live in the separate `EmploStart` repository; `/emplostart` on this site functions as the launcher and method overview.
- **Monolithic Content Config**: Site copy currently resides in a single large configuration file (`config/emplowise.php`), planned for modular splitting in Phase II.

---

## A Note from the Board of Directors

> *(Left empty for now.)*
