# Blueprint Proposal: EmploBot Groq + Dataset Upgrade, Sidebar/Footer Overhaul, Pure AMOLED, Desktop Motion, Pricing Copy, Docs Viewer, Story Video Stage, Join-the-Team Role Matcher & Expert QA/QC Audit

Date: 2026-12-14
Repositories: Emplowise-Website-Phase-I (`main` @ `388d820`)
Gate: Turn-1 Blueprint Gate (read-only until `APPROVE`)

## 1. EmploBot Upgrade: Concise 1-2 Line Replies, Modern UI, Groq Free API Toggle & Dataset Analysis

### Current State
- `public/js/chat.js` and `public/js/bot-dataset.js` (66 nodes) emit 4-line multi-sentence blocks (`prefix + answer + hook`) that read overly dense inside a plain dialog box (`partials/chat.blade.php`).
- No client-side Groq Free API key input or explicit **AI On / Off** switch exists in the chat UI.

### Planned Upgrades
1. **Modern Sleek UI (`chat.blade.php`, `chat.css`):**
   - Compact floating launcher + modern drawer header showing live mode pill (`Dataset SLM` vs `Groq AI`), an **AI On / Off toggle switch**, and a collapsible gear drawer to paste a free Groq API key (`localStorage` only, never sent to our servers; zero data collection).
   - Clean 1-2 line response cards with crisp inline links (never multi-button walls) and 3 compact quick prompts.
2. **Groq Free API Integration (`chat.js`):**
   - When **AI is Off** (default) or no Groq key is stored: uses upgraded local deterministic SLM matching (`bot-dataset.js`) returning 1-2 tight lines + inline route link.
   - When **AI is On** and user provides a free Groq API key (`llama-3.1-8b-instant` or `llama-3.3-70b-versatile` via `https://api.groq.com/openai/v1/chat/completions`, CSP `connect-src` updated cleanly): injects the top matched `bot-dataset.js` nodes as strict grounded context, enforcing a hard 1-2 sentence reply cap and zero hallucinated pricing/claims, with instant fallback to local SLM if offline or rate-limited.
3. **Dataset Upgrade + Deep Research Needed Next:**
   - Trim verbose 4-line answers in `bot-dataset.js` (`KB` + 66 nodes) to 1-2 sharp sentences (`<= 28` words per answer) while syncing `EmplowiseAssistant.php` parity.
   - **Deep Research Gaps Identified to Expand Emplobot Further:**
     1. **2026 FBR Salary Tax Slabs & Provincial Statutory Rates:** Exact monthly PKR exemption/slab percentages plus Sindh (SESSI) vs Punjab (PESSI) vs Federal EOBI contribution caps.
     2. **Karachi Role-Wise SME Salary Benchmarks:** Verified local salary bands (Dev, Sales, Ops, Support, Design) for hiring-budget answers.
     3. **Pakistani Labour Law Checklists:** Probation, notice periods, gratuity vs provident fund thresholds, and Sindh Shops & Commercial Establishments leave minimums.
     4. **Anonymized Client Case Studies & Vertical Packs:** Real before/after rollout timelines for software houses, agencies, e-commerce, and logistics firms once signed.
     5. **Verified Partner Links:** Official websites and portfolios for `Advegen`, `Arch`, `Ark Media`, and `Softiqo`.

## 2. Sidebar Icons & Spacing + Compact Corporate Footer

### Sidebar (`partials/header.blade.php`, `public/css/layout.css`)
- Increase navigation icon size (`17px` -> `20px`), raise vertical link padding (`0.68rem 0.9rem`), and widen gap spacing so the left rail breathes cleanly without cramped crowding.

### Compact Footer (`partials/footer.blade.php`, `config/emplowise.php`, `public/css/layout.css`)
- Reduce footer padding/height by ~40% into a tight, balanced horizontal layout.
- Replace heavy stacked link columns and unneeded buttons with icon-led contact triggers (**Email icon** + **Call/Dial icon**) and clean **Social Media icons** (`LinkedIn`, `Instagram`, `X` / `[LINK SLOT]` toast until live handles are added).
- Apply the **exact requested footer link set**:
  - Keep/Update: `Dial the team` (`/contact`), `FAQ` (`/faq`), `What is EmploStart?` (`/emplostart`), `Support us` (`/partners-wanted`), `Our collaborators` (`/our-partners`), `Privacy Policy` (`/privacy`), `Terms and Conditions` (`/terms`), `AI Policy` (`/privacy#ai-policy`), `Join the team at Emplowise` (`/join-the-team`).
  - Remove from footer: `Pitch Deck`, `Testimonials`, `Team`, `Our Story`.

## 3. Brand Kit Color Audit, True Pure `#000000` AMOLED & Desktop Animations

- **Brand Kit Audit (`tokens.css`, `theme.css`):** Verify all surfaces strictly follow Brand Kit 2026 (`#FAFAF8` Paper Light, `#090E0C` Obsidian Dark, `#000000` AMOLED, `#065F46` Forest Emerald, `#34D399` Emerald Accent) with zero legacy navy (`#081B3E`).
- **True AMOLED (`theme.css`):** Override `body`, `.site-header`, `.site-footer`, `.page-head`, `.section`, `.card`, `.chat-panel`, and modals under `html[data-theme="dark"][data-amoled="1"]` to pure `#000000` backgrounds with crisp `1px solid rgba(52, 211, 153, 0.16)` hairlines.
- **Desktop / PC Animations (`app.js`, `base.css`, `pages.css`):** Wire Web Animations API + IntersectionObserver section/card entrance reveals across desktop viewports (`>= 768px`, respecting `prefers-reduced-motion: reduce`) and eliminate stuck pre-reveal opacity states.

## 4. Pricing Copy Fix (`/why-emplowise`) & Documentation Browser Viewer (`/docs`)

- **Pricing Page (`config/emplowise.php`, `why-emplowise.blade.php`):**
  - Remove all PKR price figures from the explanatory heading/intro/subcopy answering why Emplowise prices by headcount (`seo.why-emplowise.intro`, `copy.why-emplowise.pricing.lede`), keeping "Why" asked once cleanly.
  - Add a prominent **HR Manager Cost Analysis Quote** block highlighting why flat headcount-tiered retainers eliminate hidden PEPM and agency overhead.
- **Documentation (`docs.blade.php`, `public/js/docs.js`, `showcase.css`):**
  - Rename/anchor the `The Why of Emplowise` documentation showcase cleanly.
  - Give every document **two clear buttons**: `View in browser` (opens an interactive in-page document reader/modal displaying the document's live Markdown/structured content) and `Download` (local `.docx` / `.pptx` / `.pdf`).
  - Add a dedicated **TL;DR Executive Summary** toggle/drawer on long documents so visitors read key takeaways in seconds.

## 5. Our Story Overhaul + Video Stage (`/what-we-are`), Team Cinematic Portraits (`/team`) & Join the Team (`/join-the-team`)

- **Our Story (`/what-we-are`):** Replace repetitive card boxes with varied website components (clean typographic split, horizontal sequence band, subtle tonal index list) and add an interactive **Leadership Video Message Frame** with `Next ->` button cycling `Founder's Message` -> `Co-Founders' Message` -> `Advisor's Message` (`[VIDEO SLOT]` ready for clips).
- **Team Page (`/team`):** Refine portrait frames inside the active FIFA card into wider **cinematic portrait framing** (`aspect-ratio: 16 / 10` / full-bleed `object-cover` stage) while preserving slider controls and bottom bio/links panel.
- **New Hidden Page: Join the Team (`/join-the-team`):**
  - Not listed in the sidebar or main nav; linked **only** from the footer (`Join the team at Emplowise`).
  - Mirrors the Contact form layout + includes a client-side **Resume & Profile Analyzer** (upload `.txt`/`.md`/`.docx` or paste profile text) that scores skills/experience locally and recommends the best-fit Emplowise role (`HR Operations Lead`, `Recruitment Coordinator`, `Policy & Compliance Writer`, `Growth & Content Strategist`, `Local AI & Automation Builder`) before sending.

## 6. Extra Task: Expert QoL, Accessibility, Standardization & QA/QC Audit

1. **Accessibility (`WCAG 2.2 AA`):** Enforce `:focus-visible` `2px` emerald outlines on all custom sliders/toggles, `aria-live="polite"` announcements on Emplobot, Video switcher, and Join-the-Team role matcher, and `44x44px` minimum touch targets on compact footer/sidebar icons.
2. **Quality of Life & Standardization:** Persist Groq key & AI On/Off state cleanly in `localStorage` with a 1-click "Clear API Key" button (`Emplowise does not collect data`), standardize all Blade pages to zero inline `style=` or `on*=` attributes (`CSP` zero-error parity), and unify `docs` / `modals` `Escape` + focus-trap behavior.
3. **Automated QA/QC Gates:** Add checks in `verify_seo_and_templates.py` + Playwright verifying pure `#000000` computed AMOLED background, `/join-the-team` resume role matcher, `/docs` browser reader & TL;DR toggle, `/what-we-are` video frame switcher, and `1-2` line Emplobot replies.

## 7. Clarifying Decisions
1. **Groq Free API Key Storage & CSP:** Store the user's Groq API key strictly in browser `localStorage` (client-side direct call to `api.groq.com`, matching `"Emplowise does not collect data"`) and add `https://api.groq.com` to `connect-src` CSP (recommended), or route via Laravel backend `/api/chat` only?
2. **HR Manager Quote on Pricing:** Use a clean unattributed `"HR Operations Manager, 45-person SME"` cost-analysis insight quote to avoid inventing a fictional person's name (recommended), or supply a specific real name to display?
3. **Document Browser Viewer (`/docs`):** Render clean HTML/Markdown executive previews + full structured text inside an in-page reader modal for every `.docx`/`.pptx`/`.pdf` without external Google/Microsoft viewers so zero third-party tracking occurs (recommended)?
