# Blueprint Proposal: Landscape Service Stack Cards, Single-Line Services, and Custom Negotiate Slider Pricing

Date: 2026-12-14
Repository: Emplowise-Website-Phase-I (`main` @ `8c613ee`)
Gate: Turn-1 Blueprint Gate (read-only until `APPROVE`)

## 1. Landscape Service Stack Cards (`/what-we-do`)

### Current State
`.service-stack-grid` on `resources/views/pages/what-we-do.blade.php` renders the four HR pillars (`Payroll`, `Performance Management`, `Policy & Documentation`, `Recruitment`) inside a 4-column narrow vertical card row. Service descriptions wrap across multiple lines and separate cards from the service list inside each pillar.

### Planned Structure
- Convert `.service-stack-grid` in `public/css/pages.css` into a single-column vertical stack of full-width **landscape cards** (`display: grid; grid-template-columns: 1fr; gap: 1rem;`), keeping alternating light/dark tonal backgrounds (`:nth-child(even)`).
- Inside each landscape card (`.service-stack-card--landscape`):
  - **Left Column (`240px`):** Pillar number (`01`–`04`), Pillar title (`Payroll`, `Performance Management`, `Policy & Documentation`, `Recruitment`), and a short pillar summary.
  - **Center Column (`1fr`):** Concise list of the **main services** inside that pillar, styled with single-line constraint (`white-space: nowrap; overflow: hidden; text-overflow: ellipsis;` on desktop wide screens or tight single-line corporate copy so every main service stays on **one clean line**).
  - **Right Column (`auto`):** Direct action trigger (`Inspect pillar ->`) jumping cleanly to that pillar tab in `#services-tabs`.

## 2. Landscape Pricing Cards & Clear Pricing with Services (`/why-emplowise`)

### Current State
`.price-grid--wide` displays `Starter`, `Business`, and `Custom Retainer` in a 3-column vertical grid, squeezing the 2x2 `.price-pillar-matrix` and custom slider into narrow columns where service text wraps over 3–4 lines per cell.

### Planned Structure
- Convert `.price-grid--wide` into **landscape pricing stack cards** stacked cleanly across the full container width (`grid-template-columns: 1fr`), preserving `Starter` (`PKR 40,000 / mo`, `Non-negotiable`), `Business` (`PKR 75,000 / mo`, `Non-negotiable · Popular`, featured Emerald ground), and `Custom Retainer` (`PKR 40,000 – 120,000 / mo`).
- Inside each landscape pricing card (`.price-card--landscape`):
  - **Left Anchor Panel:** Tier badge, Package Name, Team Capacity (`Up to 20`, `Up to 50`, or dynamic slider capacity), Monthly PKR figure, and fixed/custom period label.
  - **Center Services Breakdown (`Pricing with Services Clear`):** Four clean single-line horizontal rows (`Payroll`, `Performance Management`, `Policy & Documentation`, `Recruitment`), each displaying the pillar label on the left and exact covered main services + monthly hire quota (`3 hires`, `5–7 hires`, or `3–10+ hires`) on **one clean line** without cramped box wrapping.
  - **Right Action Panel:** Direct `Book a call` / `Book custom call` CTA plus a crisp `Full service scope ->` link to `/what-we-do`.

## 3. Custom Package Prompt: `"Do you want to negotiate?"` + Interactive Slider

- Place a prominent, plain-language prompt header **`Do you want to negotiate?`** directly above the custom slider block inside the Custom Retainer landscape card (or as the dedicated custom-tier lead-in).
- Pair `"Do you want to negotiate?"` with the live `PKR 40,000` to `PKR 120,000` range slider (`step="5000"`, `public/js/pricing.js`), updating:
  - Live monthly retainer rate (`PKR 40,000` – `PKR 120,000`)
  - Included recruitment volume (`3`, `5–7`, `8–10`, or `10+` monthly hires)
  - Scope capacity note (`Up to 20` -> `80–100+ employees + Custom AI ERP`)
  - Pre-filled `?budget=<value>` query link to `/contact`
- Keep `price-card--custom`, `#custom-retainer-slider`, `#custom-price-display`, `#custom-recruitments-display`, `#custom-capacity-display`, and `#custom-audit-link` IDs intact so existing JS/test hooks stay 100% intact.

## 4. Verification Plan (Post-Approval)
- Run `bundle_css.py`, `verify_seo_and_templates.py` (17 SEO routes + zero inline `style=`), and `node --check` on `public/js/*.js`.
- Push to GitHub (`CI`, `Publish static site`, `Publish the Vercel build branch`) and update `https://emplowise.vercel.app` via Vercel deployment.
- Verify `/what-we-do/` and `/why-emplowise/` in headless Chromium at desktop (`1440x900`) and mobile (`390x844`), confirming single-line service alignment, landscape cards, custom slider updates, and zero console/overflow errors.

## 5. Clarifying Decisions
1. **Desktop Single-Line Enforcement:** Keep each service line crisp in wording AND enforce single-line display on desktop (`text-overflow: ellipsis` safety fallback) while letting narrow mobile screens (`< 640px`) wrap cleanly so text is never clipped on phones?
2. **`"Do you want to negotiate?"` Placement:** Display `"Do you want to negotiate?"` as the direct prompt inside the Custom Retainer landscape card above the `40k–120k` slider (recommended), or as an expandable toggle that reveals the slider when clicked?
3. **`#services-tabs` vs `#service-stack` Sync on `/what-we-do`:** Apply the landscape card + single-line service layout to the top `#service-stack` cards on `/what-we-do` while keeping our just-shipped `#services-tabs` concise bullet cards + `Full details` breakdown right below?
