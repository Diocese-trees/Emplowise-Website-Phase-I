# Local-First Policy

Effective Date: 2026-12-29 | Contact: hello@emplowise.com

## TL;DR
- Your browser is the primary computer and storage vault for EmploStart.
- DOCX, PDF, CSV, and LinkedIn PDF files are parsed locally by default with zero automatic uploads.
- You can self-host EmploStart on localhost at zero cost with no account or database.
- Shared PC mode clears persistent storage when you exit.

## 1. Zero-Upload Default
Default file ingestion in js/profile-ingestor.js never calls /api/parse. Server parsing occurs only when explicitly opted in by the user or deployment.

## 2. Offline PWA Parity
EmploStart's Service Worker precaches all core scripts, styles, engines, and JSON datasets so the workspace loads offline after first visit.

## 3. Zero LinkedIn Scraping
EmploStart never scrapes LinkedIn URLs or requests LinkedIn passwords.
