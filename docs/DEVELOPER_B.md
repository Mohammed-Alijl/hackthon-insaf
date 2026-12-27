> **Superseded** by the [DIR3 team contract](TEAM_CONTRACT.md). Archived scope only.

# Developer B • execute now on feature/logic

Start immediately in dir3. Read docs/MVP_EXECUTION.md and implement its exact named exports, data shapes, status codes and paths. Continue until functional. No packages, automated tests, extra docs, plans or refactors. Only essential builds and manual smoke. Never edit A's routes/web.php, app.js, views, CSS, configuration or dependencies.

- [ ] 0–40 min. Own resources/js/index.js as the named export barrel. Create resources/js/analyzer/{normalization,rules,engine}.js and resources/js/data/detection-rules.json. Implement analyzeMessage per docs/ANALYSIS_ENGINE.md using contract names. Handle Palestinian expressions, imperative + object, scoped negation, distinct weighted matches, urgency, aid fees, identity, passwords, threats, money, private images, impersonation and URL patterns. Never fetch, execute, log, store or transmit input. أرسل رمز التحقق → high. لا ترسل رمز التحقق لأي شخص → limited. Figma aid sample must explain OTP, identity and aid lure without double-counting.
- [ ] 40–65. resources/js/legal/decision-engine.js and data/decision-trees.json. Implement getCategories and getStep for aid_fraud, blackmail, image_abuse, impersonation, data_theft, aid_exploitation. Use docs/LEGAL_ENGINE.md for intent, contract for structure. First aid question asks about OTP, yes asks هل شاركت رمز التحقق مع هذا الشخص؟ then guidance. No/unsure lead to verification. Keep demo label.
- [ ] P1 within same block. routes/reports.php already loaded by web.php. Add POST /reports, throttle:5,1, web CSRF. Own app/Http/Controllers/ReportController.php, app/Models/Report.php and one new database/migrations/*_create_reports_table.php. Validate JSON, whitelist fields, encrypt description/contact in text columns, record explicit consent, never log content or return IDs. No uploads or tracking. Use local synthetic data only. Run php artisan migrate.
- [ ] 65–80. Protect P0 time. Own resources/js/offline/register.js, public/sw.js and existing public/manifest.webmanifest. Export registerOffline. Version public cache. Precache anonymous / and discover production asset URLs from HTML and built CSS including font URLs. Use same-origin allowlist, cache only successful public GETs, offline navigation fallback to /, never cache reports or POSTs. Bundle JSON eagerly. Export content from resources/js/data/legal-content.json, initially empty arrays. Add P1 short demo articles if time, only verified providers.
- [ ] Before handoff run npm run build. A's entrypoint still excludes your modules. Manually import /resources/js/index.js on the Vite dev origin in browser DevTools to exercise sample and decision path. Full offline smoke happens on merge. Commit only your owned files.

From parent repo with dcfd6fb and the received bundle at /tmp/dir3-base.bundle
```sh
git fetch /tmp/dir3-base.bundle main:refs/heads/dir3-base
git switch -c feature/logic dir3-base
cd dir3
composer install
cp -n .env.example .env
# Fresh installation only, never rotate an existing key
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm ci
```
After your scoped commit, from parent root run git bundle create /tmp/dir3-logic.bundle feature/logic ^dir3-base and send that file privately to Mohammed. No push, force or reset.
