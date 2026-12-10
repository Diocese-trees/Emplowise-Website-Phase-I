# Emplowise Website (2026)

**Remote HR services website, grounded AI assistant, and launcher for EmploStart — built with the 2026 Brand Kit.**

[![Live demo](https://img.shields.io/badge/live%20demo-open-065f46?style=flat-square)](https://diocese-trees.github.io/Emplowise-Website-Phase-I/)
[![CI](https://github.com/Diocese-trees/Emplowise-Website-Phase-I/actions/workflows/ci.yml/badge.svg)](https://github.com/Diocese-trees/Emplowise-Website-Phase-I/actions/workflows/ci.yml)
[![PHP](https://img.shields.io/badge/PHP-8.3-777bb4?style=flat-square)](composer.json)

**Live GitHub Pages:** https://diocese-trees.github.io/Emplowise-Website-Phase-I/  
**Vercel Target:** Configured via [`vercel.json`](vercel.json) and [`.github/workflows/deploy-vercel.yml`](.github/workflows/deploy-vercel.yml).

---

## Plain-English Guide to the Languages Used

| Language | Folder(s) | What It Does |
| :--- | :--- | :--- |
| **PHP** | `app/`, `routes/`, `config/`, `database/` | Runs the server logic: maps URLs to pages, validates the HR audit form, runs the AI assistant fallback, and exports the site to static HTML for GitHub Pages / Vercel. |
| **Blade** | `resources/views/` | HTML templates with placeholders so the header, collapsible sidebar, and footer are written once and shared across all 15 pages. |
| **CSS** | `public/css/` | Controls colors, `Outfit` + `Plus Jakarta Sans` typography, dark mode, and the collapsible sidebar. Source files are combined into `public/css/site.css`. |
| **JavaScript** | `public/js/`, `resources/js/` | Powers browser interactions: collapsible sidebar, theme toggle, 4-step HR audit wizard, chat assistant, splash screen, page loader, and GSAP animations (`public/build/motion.js`). |
| **Shell / YAML** | `deploy/`, `.github/workflows/` | Server startup scripts and GitHub Actions automation that test and publish the site on every push to `main`. |
| **Python** | `tools/` | Optional helper scripts for generating Brand Kit `.docx`/`.pptx` files and running headless UX checks. |
| **JSON** | `composer.json`, `package.json`, `vercel.json` | Dependency lists and Vercel routing/caching/security header rules. |

---

## Key Features

- **15 Public Routes**: Home, Our Story (+ Team), What We Do, Where's AI, Why Us (Pricing), EmploStart, FAQ, Contact, Free HR Audit, Terms, Privacy, Company Profile, Portfolio, Pitch Deck, and Docs Hub.
- **2026 Brand Kit & Design System (`DESIGN.md`)**: Outlined `.svg` vector masters + WebP fallbacks, 12 editorial swatches (`#081B3E` Authority Navy, `#065F46` Forest Emerald AAA CTAs, `#047857` Signal Emerald, `#FAF9F6` Warm Alabaster), and self-hosted `Outfit` + `Plus Jakarta Sans`.
- **Collapsible Desktop Sidebar (`1200px+`)**: Expands (`236px`) or collapses (`72px` icon rail) with state saved in `localStorage`.
- **Fast Loading & Motion**: Vite-bundled self-hosted GSAP 3 (`public/build/motion.js`), session-gated splash screen, top navigation progress bar, and hover/focus route prefetching (`prefers-reduced-motion` safe).
- **Security Hardening**: Enforced CSP (`SECURITY_CSP_MODE=enforce`), HSTS preload, `X-Frame-Options: DENY`, UUID-validated chat sessions, and sanitized CSP violation reporting.

---

## Repository Structure

```text
app/                Laravel controllers, middleware, AI assistant, static exporter
config/             Site configuration, SEO copy (emplowise.php), security policy
database/           SQLite migrations (audit_requests, chat_messages)
deploy/             Docker / Nginx / Apache server configs
docs/               Brand Kit docs, Audit & Strategic Plan, SonarQube/Vercel Plan
public/build/       Compiled GSAP motion bundle (motion.js)
public/css/         Source stylesheets + minified site.css bundle
public/downloads/   Editable Brand Kit DOCX/PPTX files
public/fonts/       Self-hosted Outfit & Plus Jakarta Sans .woff2 fonts
public/img/         2026 Brand Kit outlined .svg masters & .webp fallbacks
public/js/          Vanilla JS modules (app, audit, chat, consent, deck, faq, home, theme)
resources/js/       Vite source entry (motion.js)
resources/views/    Blade layouts, partials (header/sidebar, footer, chat), and 15 pages
routes/             Web and API route definitions
tests/              PHPUnit Feature test suite
```

---

## Quick Start & Deployment

### Local Development
```bash
composer install
npm install && npm run build
cp .env.example .env && php artisan key:generate
php artisan migrate
php artisan serve
```

### Tests & Static Export
```bash
php artisan test
php artisan emplowise:seo-audit
php artisan emplowise:export-static build/static --base=https://your-domain.com --audit-key=YOUR_KEY
```

### Deploying to Vercel
See [`docs/SONARQUBE_VERCEL_STRATEGIC_PLAN.md`](docs/SONARQUBE_VERCEL_STRATEGIC_PLAN.md) (or the PDF edition [`docs/SONARQUBE_VERCEL_STRATEGIC_PLAN.pdf`](docs/SONARQUBE_VERCEL_STRATEGIC_PLAN.pdf)) for the complete Vercel + custom domain setup and SonarQube quality gate plan.

---

## Documentation Index

| Document | Purpose |
| :--- | :--- |
| [`DESIGN.md`](DESIGN.md) | 2026 visual tokens, typography, layout, and accessibility floor |
| [`docs/SONARQUBE_VERCEL_STRATEGIC_PLAN.md`](docs/SONARQUBE_VERCEL_STRATEGIC_PLAN.md) | Plain-English language guide, SonarQube plan, debloat log, Vercel rollout ([PDF](docs/SONARQUBE_VERCEL_STRATEGIC_PLAN.pdf)) |
| [`docs/AUDIT_AND_STRATEGIC_PLAN.md`](docs/AUDIT_AND_STRATEGIC_PLAN.md) | UX, UI, Cybersecurity, and Code/File Structure audits |
| [`docs/brand-kit/BRAND_KIT.md`](docs/brand-kit/BRAND_KIT.md) | 2026 logo, color, type, and surface rules |
| [`docs/brand-kit/TOOL_STACK.md`](docs/brand-kit/TOOL_STACK.md) | Backend, frontend, Vite/GSAP, and delivery stack |
| [`docs/STATIC_HOSTING.md`](docs/STATIC_HOSTING.md) | Static export & Web3Forms setup |
| [`CONTENT_EDITING_GUIDE.md`](CONTENT_EDITING_GUIDE.md) | Safely editing `config/emplowise.php` without breaking SEO |
