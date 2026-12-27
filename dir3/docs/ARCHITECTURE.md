> **Superseded** by the [DIR3 team contract](TEAM_CONTRACT.md). Archived scope only.

# Application boundaries
[Installed stack](../AGENTS.md) · [Schema](DATABASE.md) · [Offline](OFFLINE_STRATEGY.md)

## Present
Laravel serves named route `home` via Blade welcome and `resources/views/layouts/app.blade.php`. Vite builds `resources/css/app.css` with Tailwind v4 theme in `tokens.css` and local Tajawal, plus `resources/js/app.js` with Alpine and explicitly imported Lucide icons. `public/manifest.webmanifest` defines Arabic standalone metadata. SQLite has only framework migrations.

## Planned
- Place reusable controls in `resources/views/components` and route views in `pages` after design approval. Blade renders the public shell, Alpine manages ephemeral UI state. Keep P0 journeys reachable from the cached root using local state and public fragment identifiers. Never put answers or text in URLs.
- Under `resources/js`, `analyzer/engine.js` consumes `normalization.js` and `rules.js` with imported `data/detection-rules.json`. `legal/decision-engine.js` reads `data/decision-trees.json` and article IDs from `data/legal-content.json`. Return structured objects to escaped views. [Analysis](ANALYSIS_ENGINE.md) · [Trees](LEGAL_ENGINE.md)
- `offline/connectivity.js` handles hints and worker readiness. Add `offline/storage.js` only if public metadata needs storage beyond Cache Storage. Generate `public/sw.js` from build assets later.
- P1 Laravel web routes `reports.store` (POST /reports) and `reports.track` (POST /reports/track) use CSRF, throttling, Form Requests, thin controllers, Eloquent and transactions. Return 201 with one-time credentials, 200 status only, 422 field errors, 429 retry delay or generic failure. Never pass analyzer input automatically. No admin routes yet.
