# Strategic Deployment Plan — Emplowise & EmploStart on Vercel

**Date:** 2026-12-13  
**Objective:** Deploy **Emplowise** (`emplowise`) and **EmploStart** (`emplostart`) as two separate Vercel production projects and wire clean two-way navigation links so both platforms are directly accessible from each other.

---

## 1. Architecture Overview

| Project | Vercel Project Name | Target Production URL | Repository | Runtime / Output |
| :--- | :--- | :--- | :--- | :--- |
| **Emplowise Main Site** | `emplowise` | `https://emplowise.vercel.app` *(or assigned project alias)* | `Diocese-trees/Emplowise-Website-Phase-I` | Pre-rendered static HTML export (`php artisan emplowise:export-static`) + `vercel.json` |
| **EmploStart App** | `emplostart` | `https://emplostart.vercel.app` *(or assigned project alias)* | `Diocese-trees/EmploStart` | Pure static HTML/CSS/JS web app (`index.html`, `css/`, `js/`, `assets/`) + `vercel.json` |

### Why Static Export for Emplowise on Vercel
- Vercel's build environment does not bundle PHP 8.3 / Laravel.
- `Emplowise-Website-Phase-I` already ships `php artisan emplowise:export-static` (via `.github/workflows/publish-vercel-branch.yml` and `.github/workflows/deploy-vercel.yml`) and a hardened `vercel.json` (`cleanUrls: true`, `trailingSlash: true`, strict CSP/HSTS headers, and 6 legacy `301` redirects).
- We will render the static export with `--base=<EMPLOWISE_VERCEL_URL>` (via GitHub Actions `vercel-static` branch or direct export) and deploy cleanly to the `emplowise` Vercel project.

---

## 2. Two-Way Cross-Linking Plan

Once both Vercel production URLs are live:
1. **Emplowise -> EmploStart**:
   - Update `config/emplowise.php` (`emplostart_url`) in `Emplowise-Website-Phase-I` to point directly to the live **EmploStart Vercel URL** (`https://emplostart.vercel.app` or exact assigned Vercel domain).
   - Every EmploStart launcher CTA (`/emplostart/` `Open EmploStart`, 4-way matrix `Open in App`, `Open Questionnaire`, `Open 14 letters in App`, and footer/spotlight links) automatically resolves to the live Vercel EmploStart app.
2. **EmploStart -> Emplowise**:
   - Update `index.html` and `js/guided-app.js` / footer links in `Diocese-trees/EmploStart` so the Emplowise back-links (`Visit Emplowise`, `Back to Emplowise`, contact/employer links) point directly to the live **Emplowise Vercel URL** (`https://emplowise.vercel.app` or exact assigned Vercel domain).
3. **Continuous Auto-Deploy**:
   - Keep `vercel.json` in both repositories with security headers and clean URLs.
   - Enable `VERCEL_BRANCH_ENABLED=true` (or `VERCEL_ENABLED=true`) and `STATIC_BASE_URL` on `Emplowise-Website-Phase-I` so every future push to `main` automatically rebuilds and updates Vercel cleanly alongside GitHub Pages.

---

## 3. Step-by-Step Execution Sequence

1. **Authenticate Vercel (`vercel-plugin`)**: Sign in to Vercel inside this chat window.
2. **Deploy EmploStart (`emplostart`)**:
   - Add a clean `vercel.json` to `EmploStart` (security headers, static caching).
   - Create/link Vercel project named `emplostart` and deploy production build.
   - Record exact live production URL (`<EMPLOSTART_URL>`).
3. **Wire `<EMPLOSTART_URL>` into Emplowise & Deploy (`emplowise`)**:
   - Update `emplostart_url` in `config/emplowise.php` to `<EMPLOSTART_URL>`.
   - Commit & push to `main`, trigger static build with `--base=<EMPLOWISE_URL>`, and deploy to Vercel project named `emplowise`.
   - Record exact live production URL (`<EMPLOWISE_URL>`).
4. **Wire `<EMPLOWISE_URL>` back into EmploStart & Redeploy**:
   - Update EmploStart's Emplowise links to `<EMPLOWISE_URL>`, run `npm test` (`56/56`), push to `main`, and redeploy `emplostart` on Vercel.
5. **End-to-End Live Verification**:
   - Verify HTTP `200`, SSL, zero console/CSP errors, and live click-through navigation from `Emplowise -> EmploStart` and `EmploStart -> Emplowise`.
