# Emplowise Multi-Host Deployment Plan

**Primary Production:** https://emplowise.vercel.app/ (Vercel)  
**Static Fallback:** https://diocese-trees.github.io/Emplowise-Website-Phase-I/ (GitHub Pages via `.github/workflows/publish-static.yml`)  
**Future Targets:** Cloudflare Workers, Render, Railway

> **Note:** GitHub Pages is static-only and serves as a read/browse fallback while **Vercel** remains the primary production deployment.

---

## 1. Cloudflare Workers (Recommended Next Edge Host)

**Cost:** `$0` free tier (100k requests/day).

### Steps for Smooth Rollout
1. Add `wrangler.jsonc` configured with `assets: { directory: "." }` (or the built static output directory).
2. Add any future API proxy endpoints in a Worker entry file and store API keys via `wrangler secret put`.
3. Preview on `*.workers.dev` first (`wrangler deploy --dry-run` → `wrangler deploy`).
4. Confirm security headers (`CSP`, `X-Content-Type-Options`, `Referrer-Policy`) and dual-links to `https://emplostart.vercel.app/` before DNS cutover.

---

## 2. Render (Static Backup Hosting)

**Cost:** `$0` for Static Sites.

### Steps for Smooth Rollout
1. Add `render.yaml` Blueprint pointing `staticPublishPath` at the built static output directory.
2. Mirror headers and redirects from `vercel.json`.
3. Connect `Diocese-trees/Emplowise-Website-Phase-I` (`main`) with PR preview deploys enabled.

---

## 3. Railway (Optional Future Node Backend)

**Cost:** Trial / usage-based credit.

### Steps for Smooth Rollout
1. Adopt only if Emplowise adds persistent server-side APIs or background jobs.
2. Add a lightweight Node server wrapper and `railway.json` with a `/health` check.
3. Mirror environment variables via Railway Variables (never commit secrets).

---

## 4. Cutover & Rollback Checklist

- Keep Vercel (`emplowise.vercel.app`) as primary until all smoke checks pass on the new host.
- Keep GitHub Pages updated as the static fallback.
