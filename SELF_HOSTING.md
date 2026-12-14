# Self-Hosting Emplowise on Localhost ($0 Setup)

Run the full Emplowise Laravel 13 + SQLite application locally on Windows, macOS, or Linux with zero paid hosting.

## 1. Fork & Clone

1. Fork `https://github.com/Diocese-trees/Emplowise-Website-Phase-I` on GitHub (or clone directly):
   ```bash
   git clone https://github.com/<YOUR-USERNAME>/Emplowise-Website-Phase-I.git
   cd Emplowise-Website-Phase-I
   ```

## 2. Prerequisites

- **PHP 8.3+** & **Composer 2**
- **SQLite 3** (included with PHP on most systems)
- **Git**

## 3. Configure Environment Safely (Never Commit Secrets)

1. Copy `.env.example` to `.env` (already in `.gitignore`):
   ```bash
   cp .env.example .env
   ```
2. Run the Composer setup script to generate `APP_KEY`, create `database/database.sqlite`, and run migrations:
   ```bash
   composer run setup
   ```
3. Optional `$0` keys in `.env` (leave blank for deterministic local fallback):
   - `WEB3FORMS_ACCESS_KEY=`
   - `GROQ_API_KEY=`

## 4. Start Local Server

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

Open `http://127.0.0.1:8000` in your browser.

## 5. Verify Before Committing

```bash
php artisan test
php artisan emplowise:seo-audit
```

## Security & Open-Source Boundary

- **Never commit `.env`, `.env.local`, `*.sqlite`, `*.pem`, or API keys.**
- Every push to `main` runs `.github/workflows/secret-scan.yml` (`gitleaks`) automatically.
- Proprietary bite-size videos, internal datasets, and private Emplowise research live in the separate private repository (`Emplowise-Private-IP`) and Google Drive (`Emplowise - Managing People Strategically`), never in this public repository.
