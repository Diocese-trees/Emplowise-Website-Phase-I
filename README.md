# Emplowise - Live demo - abdul hadi - kodar - cega buildathon

**Remote HR services website, grounded AI assistant and a launcher for EmploStart, a free career app for early career candidates.**
Laravel 13 · PHP 8.3 · Blade · vanilla JS · SQLite · zero external front-end dependencies.

**Demo:** https://diocese-trees.github.io/Emplowise-Website-Phase-I/ — every page is static HTML on GitHub Pages. EmploStart lives in its own static app repo, linked from `/emplostart`, and the booking form posts to Web3Forms. `main` is published by `.github/workflows/publish-static.yml`; see [`docs/STATIC_HOSTING.md`](docs/STATIC_HOSTING.md). The private 1:1 mirror of this repo — every branch, tag and `gh-pages`, never authored in — is described in [`docs/REPO_TOPOLOGY.md`](docs/REPO_TOPOLOGY.md).

[![Live demo](https://img.shields.io/badge/live%20demo-open-0d9488?style=flat-square)](https://diocese-trees.github.io/Emplowise-Website-Phase-I/)
[![CI](https://github.com/Diocese-trees/Emplowise-Website-Phase-I/actions/workflows/ci.yml/badge.svg)](https://github.com/Diocese-trees/Emplowise-Website-Phase-I/actions/workflows/ci.yml)
[![PHP](https://img.shields.io/badge/PHP-8.3-777bb4?style=flat-square)](composer.json)

## Screenshots

Captured from the static export at 1440px wide, light theme, current `main`.

| Meet Emplowise | Contact |
| --- | --- |
| ![Home page: navy hero with the operating stack panel and a teal primary call to action](docs/media/home.jpg) | ![Contact page: navy panel beside email, resources and AI assistant cards](docs/media/contact.jpg) |

| What We Do | Why Emplowise |
| --- | --- |
| ![What We Do page: three pillars, each with its confirmed services](docs/media/what-we-do.jpg) | ![Why Emplowise page: three published retainer tiers priced by headcount](docs/media/why-emplowise.jpg) |

| Free HR Audit | EmploStart |
| --- | --- |
| ![Free HR Audit page: four-step intake with the audit form](docs/media/free-hr-audit.jpg) | ![EmploStart page: the free method and its four routes out](docs/media/emplostart.jpg) |

| FAQ | Dark theme |
| --- | --- |
| ![FAQ page: flat accordion of questions](docs/media/faq.jpg) | ![Contact page in the dark theme](docs/media/contact-dark.jpg) |

<p align="center">
  <img src="docs/media/home-mobile.jpg" width="300" alt="Home page at phone width">
</p>

## Contents

| Area | What ships |
| --- | --- |
| Public site | 15 pages: Meet Emplowise (home), Our Story, What We Do, Where's AI, Why Us, EmploStart, FAQ, Contact Us, Free HR Audit, Terms, Privacy, plus Company Profile, Portfolio, an eight-slide Pitch Deck and a Documentation hub |
| Content model | 14 services, 3 pillars, 4 method stages, 3 packages, 22 FAQs, all copy driven from `config/emplowise.php` |
| AI assistant | 18-intent grounded reply engine, 4–5 line hard cap, optional Qwen model, browser-side knowledge base so it works with no backend |
| EmploStart | A free method against structural unemployment, linked from `/emplostart`: an ATS resume checker, six modules and 14 letters aimed at a job, a client, a new skill or your own venture. Local by default, AI opt-in |
| Free HR Audit | 4-step validated wizard, honeypot, reference numbers, SQLite persistence |
| Brand kit | Canonical sources and generators live in `Emplowise-Docs`; this repo ships the synced 6 DOCX and 1 PPTX in `public/downloads/` and a mirror of `docs/brand-kit/`, see [`docs/README.md`](docs/README.md) |
| Security | Enforced CSP, HSTS with preload on HTTPS, COOP/CORP, nosniff, frame denial, violation reporting |
| Delivery | static export command, GitHub Pages publish workflow, Docker + Nginx + Apache configs, single-file offline demo |

## Documentation index

The public site serves a live [`/docs`](https://diocese-trees.github.io/Emplowise-Website-Phase-I/docs/) hub that indexes every document with live editions and editable downloads; the table below points at the Markdown sources.

| Document | Answers |
| --- | --- |
| [`docs/README.md`](docs/README.md) | How documentation, brand tokens and Office exports are authored in `Emplowise-Docs` and synced here |
| [`docs/brand-kit/README.md`](docs/brand-kit/README.md) | Deliverable table, Office rebuild steps, Open Evidence Ledger |
| [`docs/brand-kit/BRAND_KIT.md`](docs/brand-kit/BRAND_KIT.md) | Logo, colour, type and surface rules for 2026 |
| [`docs/brand-kit/BRANDING_GUIDELINES.md`](docs/brand-kit/BRANDING_GUIDELINES.md) | Voice, evidence tiers, UI rules, channel matrix, evaluation rubric |
| [`docs/brand-kit/COMPANY_PROFILE.md`](docs/brand-kit/COMPANY_PROFILE.md) | Commercial profile sourced from `config/emplowise.php` |
| [`docs/brand-kit/PORTFOLIO.md`](docs/brand-kit/PORTFOLIO.md) | Repo-evidenced work, with no invented clients |
| [`docs/brand-kit/PITCH_DECK.md`](docs/brand-kit/PITCH_DECK.md) | Eight-slide WH deck with speaker notes |
| [`docs/brand-kit/WEBSITE_BREAKDOWN.md`](docs/brand-kit/WEBSITE_BREAKDOWN.md) | Route matrix, partial inventory, module specs, CSP posture |
| [`docs/brand-kit/TOOL_STACK.md`](docs/brand-kit/TOOL_STACK.md) | Verified versions and the Phase II upgrade ledger |
| [`docs/STATIC_HOSTING.md`](docs/STATIC_HOSTING.md) | GitHub Pages build, Web3Forms key, keyless fallback |
| [`docs/REPO_TOPOLOGY.md`](docs/REPO_TOPOLOGY.md) | The original repository and the private mirror |
| [`docs/THEME_AND_MOTION.md`](docs/THEME_AND_MOTION.md) | Dark mode, tokens, motion timings, reduced motion |
| [`CONTENT_EDITING_GUIDE.md`](CONTENT_EDITING_GUIDE.md) | Editing `config/emplowise.php` without breaking SEO |

## Repository layout

```
app/Http/Controllers     SiteController + API (chat, audit, csp report)
app/Services             EmplowiseAssistant, AlibabaCloudClient
app/Http/Middleware      SecurityHeaders, ForcePublicUrl
config/emplowise.php     The single source of truth for every public word
resources/views          Layout, 15 pages, chat partial, team hierarchy
public/css               11 source stylesheets + 1 generated bundle (site.css)
public/js                8 progressive-enhancement scripts (no build step)
public/downloads         Editable DOCX/PPTX deliverables (brand-kit release)
database/migrations      audit_requests, chat_messages
tests/Feature            Tests covering pages, APIs, exports and headers
docs/brand-kit           Brand, commercial and technical Markdown sources
tools/parity             Chat routing parity harness
deploy/                  Dockerfile, nginx, apache, entrypoint
CHANGELOG.md             dated record of behaviour changes, backfilled from the history
```

---

## About the project

Production-ready Laravel 13 application built for Emplowise HR Services. Nine public pages, a Gen Z–voiced HR assistant, a six-module free career utility, and a multi-step Free HR Audit intake that persists to the database.

All business content lives in `config/emplowise.php`. Nothing commercial is hard-coded in Blade or JavaScript, and claims that lack supplied evidence are left out rather than invented.

---
## Stack

| Layer | Choice |
| --- | --- |
| Framework | Laravel 13.43 |
| PHP | 8.3+ (tested on 8.3.33) |
| Templating | Blade |
| Styling | Modular plain CSS in `public/css` (design tokens, no framework) |
| Client JS | Vanilla ES2017+ in `public/js` (no build step required) |
| Database | SQLite by default (any Laravel-supported driver works) |
| AI | Alibaba Cloud Model Studio via its OpenAI-compatible endpoint |

No Python, Django, Flask, or FastAPI anywhere in the project.

---

## Requirements

- PHP 8.3+ with `pdo_sqlite`, `mbstring`, `openssl`, `curl`, `json`
- Composer 2.x
- Node is **not** required to run the site (assets are served directly from `public/`)

---

## Quick start

```bash
composer install
cp .env.example .env
php artisan key:generate

# Runtime folders (present in the release archive, recreated here for git clones)
mkdir -p storage/framework/{cache/data,sessions,views} storage/logs bootstrap/cache

# SQLite (default). Create the file if it does not exist.
touch database/database.sqlite
php artisan migrate

php artisan serve --host=0.0.0.0 --port=8000
```

Or run the whole sequence with `composer run setup`.

Open `http://localhost:8000`.

If `storage/framework/views` is missing, Laravel answers every page with
`Please provide a valid cache path` — a 500 with no styling. That folder is
required; the steps above and the archive both provide it.

The database is also needed for sessions and cache, because the shipped `.env.example` sets `SESSION_DRIVER=database` and `CACHE_STORE=database`.

---

## Environment variables

```dotenv
APP_NAME="Emplowise"
APP_URL=http://localhost:8000

DB_CONNECTION=sqlite

# Alibaba Cloud Model Studio — OpenAI compatible chat completions
ALIBABA_CLOUD_API_KEY=
ALIBABA_CLOUD_BASE_URL=https://dashscope-intl.aliyuncs.com/compatible-mode/v1
ALIBABA_CLOUD_PRIMARY_MODEL=qwen-max
ALIBABA_CLOUD_FALLBACK_MODEL=kimi

# Optional tuning
ALIBABA_CLOUD_TIMEOUT=45
ALIBABA_CLOUD_CONNECT_TIMEOUT=10
```

If `ALIBABA_CLOUD_API_KEY` is empty the application stays fully functional: every AI endpoint switches to a deterministic local engine (see below). This is intentional so the site can be demoed and tested without credentials or outbound network access.

### AI behaviour and fallback chain

`app/Services/AlibabaCloudClient.php` posts to `{BASE_URL}/chat/completions` using the OpenAI schema.

1. Primary model (`ALIBABA_CLOUD_PRIMARY_MODEL`, default `qwen-max`).
2. On failure (network error, non-2xx, malformed body) the **fallback model** is retried once (`ALIBABA_CLOUD_FALLBACK_MODEL`, default `kimi`).
3. If both fail, or no key is configured, the service returns a deterministic local result. Responses carry `source: "fallback"` and `model: "local-rules"` so the UI and logs can tell the difference.

Local fallbacks are real implementations, not canned strings:

- **Chat** — 18 intents scored by phrase weight with a follow-up prior, near-tie clarification, suggestion chips, and safe links to internal pages; answers built from `config('emplowise.*')`.
- **Interview** — question bank per role family and seniority, STAR-structure scoring, per-dimension score breakdown, a next-practice probe, filler/word-count analysis, model answer.
- **ATS** — keyword extraction with stop-word filtering, synonym and stem matching, weighted score, target-title check, structure and formatting checks, prioritised fixes.
- **Profile optimizer** — optional target role, role derivation, headline variants, summary cleanup, bullet rewriting with action verbs and metric prompts.

---

## Security headers and CSP

All headers are emitted by `app/Http/Middleware/SecurityHeaders.php` and configured in `config/security.php` (no `next.config.js` here; this is Laravel).

```dotenv
SECURITY_CSP_MODE=report_only        # report_only | enforce | off
SECURITY_CSP_REPORT_URI=/api/csp-report
SECURITY_HSTS=true
SECURITY_HSTS_MAX_AGE=63072000
SECURITY_HSTS_INCLUDE_SUBDOMAINS=true
SECURITY_HSTS_PRELOAD=true
```

Enforced policy:

```
default-src 'self'; script-src 'self'; style-src 'self'; img-src 'self' data:;
font-src 'self'; connect-src 'self'; form-action 'self'; frame-ancestors 'none';
base-uri 'self'; object-src 'none'; manifest-src 'self'; report-uri /api/csp-report
```

Supporting changes that made `style-src 'self'` and `font-src 'self'` possible:

- Google Fonts were removed and self-hosted under `public/fonts` (`public/css/fonts.css`), so no third-party origin is needed. Only the latin subset ships; the copy is English only, so the latin-ext faces and their `.woff2` files were dropped.
- The pre-paint theme bootstrap is the single inline script, allowed by a SHA-256 hash in `script-src` (see `App\Support\ThemeBootstrap`); `theme.js` is deferred and only handles toggles and storage.
- The 69 inline `style="..."` attributes in the Blade views were extracted to generated utility classes in `public/css/inline.css`.

### Rollout order

1. `SECURITY_CSP_MODE=report_only`, deploy, browse every page.
2. Watch `storage/logs/laravel.log` for `csp.violation` entries (posted by the browser to `POST /api/csp-report`) and the browser console.
3. When both are silent, set `SECURITY_CSP_MODE=enforce` and reload.
4. `php artisan test --filter=SecurityHeadersTest` guards the behaviour.

### HSTS

`Strict-Transport-Security` is only sent when the request actually arrived over HTTPS, so a plain-HTTP preview cannot pin a browser to HTTPS.

- `max-age=63072000; includeSubDomains; preload` ships by default.
- `preload` never appears without `includeSubDomains`, because browsers ignore the token otherwise.
- Set `SECURITY_HSTS_PRELOAD=false` to drop the token during a staged rollout. Submitting the domain to hstspreload.org is a separate, one-way step: do it only after every subdomain answers over HTTPS, including mail, staging, and old marketing domains.

### Static copies

The Netlify bundle ships a `_headers` file with the same CSP and HSTS values, because static hosting cannot run PHP middleware. Inline styles were removed from the export for the same reason; the preview banner CSS lives in `/css/static-banner.css`.

---

## Styles and assets

There is no Node build step. The layout loads one stylesheet, generated by
concatenating and minifying the sources in `public/css`:

```bash
php artisan emplowise:bundle-css
```

| Bundle | Loaded by | Sources, in cascade order |
| --- | --- | --- |
| `public/css/site.css` | every page | fonts, tokens, base, layout, components, pages, consent, theme, chat, inline |

The manifest is `App\Support\CssBundles::MANIFESTS`. Rules that matter:

- **Edit the sources, never the bundle.** The bundle is checked in because
  the static export ships `public/` as-is; it starts with a banner naming
  its sources.
- **Regenerate before committing.** Editing `pages.css` alone changes nothing:
  the request still loads the old `site.css`. Run the command and commit both
  the source and regenerated bundle in the same change set.
- **Order is the cascade.** `theme.css` must stay after `components.css` and
  `pages.css` and before `chat.css` and `inline.css`; moving it silently changes
  which dark-mode rule wins.
- Adding a source file means adding it to the manifest, otherwise it is never
  served. `tests/Feature/ExportStaticTest.php` and the SEO audit catch missing
  pages, not missing manifest entries.

Assets are version-stamped by `asset_v()` in `app/Support/helpers.php`, which
appends `?v=<filemtime>` to every `css/`, `js/` and image URL. A regenerated
bundle therefore busts the browser cache without a deploy step. Because the
version is the bundle's own mtime, a bundle that was regenerated *before* the
last source edit is still stale — the cache key only tells the browser the file
changed, not that it matches the sources.

The header logo ships as two `<picture>` elements (navy mark for light, reverse
mark for dark) with 125/250/375px WebP candidates and a PNG fallback; the CSS in
`theme.css` shows one at a time. Images have no build pipeline — derivative sizes
are committed, and the static exporter only rewrites their `srcset` prefixes to
the project base path.

### Desktop rail

From 1200px up the header becomes a fixed left column: 240px expanded, or a
64px icon taskbar collapsed with labels as hover/focus tooltips. The toggle
stores the choice under `emplowise:rail`; `ThemeBootstrap::SCRIPT` reads it
before first paint, so the rail never flashes wide on load. The collapsed state
is pure CSS (`html[data-rail="collapsed"]`), transitions run at 200ms ease-out,
and the phone drawer below 1200px is unchanged.

### Screenshot capture

`npm run shots` runs `scripts/capture-pages.mjs` with Playwright chromium at
1440x900, full page, animations disabled, scrolling first for lazy assets. The
config covers the Emplowise and EmploStart landing pages and writes
`screenshots/{repo}/{slug}.png`; the folder is git-ignored. Playwright is a
dev-only dependency and is not needed to build or serve the site.

---

## Pages

| Route | Name | View |
| --- | --- | --- |
| `/` | `home` | `pages/home.blade.php` |
| `/what-we-are` | `what-we-are` | `pages/what-we-are.blade.php` |
| `/what-we-do` | `what-we-do` | `pages/what-we-do.blade.php` |
| `/what-we-are-building` | `what-we-are-building` | `pages/what-we-are-building.blade.php` |
| `/why-emplowise` | `why-emplowise` | `pages/why-emplowise.blade.php` |
| `/emplostart` | `emplostart` | `pages/emplostart.blade.php` |
| `/faq` | `faq` | `pages/faq.blade.php` |
| `/contact` | `contact` | `pages/contact.blade.php` |
| `/free-hr-audit` | `free-hr-audit` | `pages/audit.blade.php` |

### EmploStart launcher

`/emplostart` is a launcher, not the app. It renders a hero, a six-module map,
a "what runs where" disclosure, and a prominent link to the standalone
EmploStart app configured by `emplowise.emplostart_url` (override with
`EMPLOSTART_URL`). The six modules are:

1. **Career Pivot Planner** — transferable skills, gap priorities, bridge roles, and a 30-60-90 day plan.
2. **Career Reimagination Lab** — three direction archetypes, each with a validation experiment.
3. **Market Assessment** — role readiness, evidence gaps, and fair-wage negotiation readiness.
4. **ATS Resume Analyzer** — deterministic resume-to-posting score with a fix list.
5. **Interview Prep** — role and level questions with structured feedback.
6. **Profile Builder** — headline, summary, bullets, ATS resume, and 14 prompts.

All six engines run locally in the browser by default. AI is opt-in and only
activates after explicit consent, and every result has a local fallback. The
main site carries no tool runtime, no `/api/student/*` routes, and no engine
scripts; the launcher only links out.

### Team section

`/what-we-are#team` renders the accountability bento grid from
`emplowise.copy.team.profiles`: one full-width lead card, a three-card grid, and
a "How we operate" strip. Each card shows a role pill, a one-line ownership
statement, a monogram fallback while portraits are placeholders, and a native
`<details>` scope disclosure with three bullets and a client touchpoint. No tab
state or JavaScript is involved.

---

## API

All endpoints sit under the `web` middleware group, so they require the CSRF token exposed in the page `<meta name="csrf-token">` header (the bundled JS sends it as `X-CSRF-TOKEN`).

| Method | Endpoint | Throttle | Purpose |
| --- | --- | --- | --- |
| POST | `/api/chat` | 30/min | HR assistant reply |
| POST | `/api/audit` | 15/min | Store a Free HR Audit request |

`POST /api/audit` returns `201` with `message`, `reference` (format `EMP-YYMMDD-XXXX`), `preferred_date`, `preferred_slot`, and `next_step`. Validation failures return `422` with field-level messages the wizard maps back to the offending step. Submissions go to `audit_requests`; a hidden `website` honeypot silently accepts and discards bots with `202`.

Chat transcripts are stored in `chat_messages` (one user row, one assistant row per turn) for follow-up quality review.

---

## Source of truth and zero-hallucination policy

`config/emplowise.php` is the single content source:

| Section | Used by |
| --- | --- |
| `brand`, `mission`, `values`, `positioning` | Home, What We Are |
| `pillars`, `services`, `method`, `outcomes` | Home, What We Do, Pricing |
| `packages`, `pricing_notes`, `legacy_tiers` | Home, Pricing, Audit |
| `faqs` (categories + Q&A) | FAQ page, chat fallback |
| `student.prompts` | EmploStart prompt count and the chat fact check |
| `pending_inputs` | What We Are, Pricing, README |

Rules applied throughout:

- Every confirmed claim traces to the supplied business material.
- No invented prices, clients, testimonials, percentages, or savings.
- Unresolved commercial details stay in `pending_inputs` and shape the assistant's guardrails, so they are never invented.
- The assistant's system prompt includes the same constraint list, so model output is grounded in the same config.

### Open scope register

These items are intentionally unresolved and surfaced in the UI:

1. Package-by-package service inclusions and limits
2. Recruitment fee inclusion vs. separate billing
3. Payroll tax, statutory contribution, and disbursement scope
4. Legal advice qualifications and jurisdiction coverage
5. Dedicated representative allocation (full-time vs. shared)
6. Assessment cadence and industry focus
7. Contract length and notice terms
8. Verified client results, testimonials, and baseline metrics
9. Direct contact phone number and inbox

The Free HR Audit form is the only verified contact channel in this build.

---

## Architecture

```
app/
  Http/Controllers/
    SiteController.php          # renders all fifteen pages with config data
    AuditRequestController.php  # validates + persists audit intake
    Api/ChatController.php      # chat endpoint + transcript logging
  Models/
    AuditRequest.php
    ChatMessage.php
  Services/
    AlibabaCloudClient.php      # primary → fallback → error
    EmplowiseAssistant.php      # system prompt, intent, local replies
  Console/Commands/
    ExportStatic.php            # renders the public pages to static HTML
    EmplowiseSeoAudit.php       # checks titles, descriptions, keywords, facts
    BundleCss.php               # rebuilds public/css/site.css
config/
  ai.php                        # Alibaba Cloud connection settings
  emplowise.php                 # all business content
  static.php                    # static base URL + Web3Forms key
public/
  css/  11 sources: tokens, base, layout, components, pages, theme,
        consent, chat, fonts, inline, showcase
        plus the generated site.css loaded by every page
  js/   app.js (site + audit wizard), chat.js, theme.js, consent.js,
        faq.js, home.js, audit.js, deck.js
resources/views/
  layouts/app.blade.php
  partials/header.blade.php     # site shell: brand, Company dropdown, audit CTA
  partials/footer.blade.php     # site footer, cut verbatim from the layout
  partials/chat.blade.php
  pages/*.blade.php
  errors/404.blade.php          # dynamic 404; the static build mirrors it as 404.html
routes/web.php
tools/parity/                   # chat routing parity harness
tests/Feature/                  # page, API, header and static-export tests
.github/workflows/              # ci.yml (tests + export), publish-static.yml (gh-pages)
```

Front-end conventions: design tokens in `tokens.css`; teal `#0D9488`, teal-deep `#0F766E`, navy `#081B3E`, aqua `#5EEAD4`, ice `#F0F9F9`, off-white `#F7F7F7`; Montserrat 700/800 for headings, Plus Jakarta Sans 400/500/600 for body. The look is flat with soft navy shadows and teal→aqua gradients reserved for emphasis (hero glow, primary buttons, kickers); every interactive component degrades gracefully without JavaScript. Dark mode, the token contract and the motion timings are documented in [`docs/THEME_AND_MOTION.md`](docs/THEME_AND_MOTION.md).

---

## Testing

```bash
php artisan test
```

Coverage in `tests/Feature/`:

- every public page returns `200`
- pricing renders the confirmed tiers and comparison guardrails
- FAQ renders all four categories
- audit: validation errors, successful persistence, email normalisation,
  honeypot rejection, and the inline-error wizard contract (`aria-live`
  progress, `novalidate`, autofill hints)
- chat: local fallback reply plus two `chat_messages` rows; the widget binds
  lazily on first interaction or idle, while `window.EmplowiseChat` stays
  available immediately for the routing parity harness
- EmploStart launcher: external app link, one stylesheet, no embedded tool
  runtime, no `/api/student/*` routes
- static export: fifteen pages plus legacy redirects, sub-path assets and canonicals, no API config, Web3Forms form swap, no inline styles/scripts

Chat routing parity is checked separately, outside PHPUnit, against a served
static export:

```bash
php tools/parity/generate-chat.php
php artisan emplowise:export-static /tmp/chat-parity --base=http://127.0.0.1:8116
php -S 127.0.0.1:8116 -t /tmp/chat-parity &
node tools/parity/check-chat-routing.mjs
```

`.github/workflows/ci.yml` runs the same gate on every push and pull request:
it rebuilds the CSS bundle and fails on a diff, checks JS syntax, runs the SEO
audit and the test suite, and smoke-tests a keyless static export (`index.html`,
`404.html`, the audit form and the CSP meta). The screenshots above are the
only screenshot binaries in the tree, in `docs/media/` (ten JPEGs: 1440px
desktop captures plus one phone capture taken from the static export). Ad-hoc
captures for review stay local: `docs/screenshots/` is git-ignored.

---

## Deployment notes

Full instructions for Docker, cPanel shared hosting, and a VPS are in
[`HOSTING.md`](HOSTING.md). Short version:

- Set `APP_ENV=production`, `APP_DEBUG=false`, and a real `APP_KEY`.
- Point `DB_CONNECTION` at MySQL/Postgres if preferred, then run `php artisan migrate --force`.
- Run `php artisan config:cache route:cache view:cache` **after** the environment file is final. Do not cache config while iterating on `.env`.
- The user-facing AI features require outbound HTTPS to the Model Studio endpoint. If egress is blocked, the application still works through local fallbacks.
- Serve `public/` as the document root. Do not expose `.env`, `storage/`, or `vendor/`.
- Assets are emitted root-relative and version-stamped (`/css/base.css?v=<mtime>`), so the site renders correctly behind any proxy, tunnel, or port mapping.

`docker compose up -d --build` builds the production image and serves it on
port 8080 with migrations, config caches, and permissions handled at start-up.

---

## Known limitations

- No authentication or admin UI. Audit submissions and chat transcripts are read directly from the database.
- On the static build the booking form sends through Web3Forms (free tier: 250 submissions a month) instead of the database, so nothing is stored and the reference number is generated in the browser. Set `WEB3FORMS_ACCESS_KEY` before publishing, or the workflow refuses to deploy.
- The AI path was exercised against the local fallback in this environment; supply a key and confirm the primary/fallback chain in staging before launch.
- Client results and package inclusions remain out of scope until the business supplies verified data.
- **Accepted: GitHub Pages cannot send custom HTTP headers.** `X-Frame-Options`, the CSP response header, and the configured HSTS value are emitted by `SecurityHeaders.php` only when PHP serves the page (Docker, Nginx, Apache, Netlify). GitHub Pages serves fixed headers, so the live demo carries GitHub's own `Strict-Transport-Security: max-age=31556952` and no `X-Frame-Options`. A `<meta>` CSP cannot deliver `frame-ancestors`, and `includeSubDomains`/`preload` cannot be asserted for `github.io`. Accepted because the published site has no login, session, or payment flow to clickjack and already runs under one-year HSTS. Closing it for real needs a custom domain behind Cloudflare with a response-header transform rule, or a host that reads a `_headers` file; the Netlify bundle already ships one. Tracked for the production domain.
