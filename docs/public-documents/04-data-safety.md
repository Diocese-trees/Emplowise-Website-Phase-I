# Data Safety Disclosure

Effective Date: 2026-12-29 | Contact: hello@emplowise.com

## TL;DR
- Zero personal career records are sold or shared with advertisers.
- Strict Content Security Policy (CSP) blocks inline scripts and unsafe third-party injection.
- Optional offline backups support WebCrypto AES-GCM-256 with a user passphrase or random browser key.
- File uploads enforce a strict 5 MB safety limit and spreadsheet formula-injection neutralization.

## 1. Browser & Transport Security
Both sites enforce HTTPS, strict CSP (script-src 'self', frame-ancestors 'none'), X-Content-Type-Options: nosniff, and no-store cache headers on API routes.

## 2. Storage Posture
Primary EmploStart workspace state lives in your browser's localStorage and optional IndexedDB envelopes. No public fixed encryption passphrase is used.

## 3. Incident Reporting
Report security concerns directly to hello@emplowise.com. We review reports promptly and aim to triage critical issues within 72 hours.
