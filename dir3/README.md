# دِرع | DIR3
تحقّق قبل أن تثق

**Foundation ready. Features pending.** Work from this folder. Read [TEAM_CONTRACT.md](docs/TEAM_CONTRACT.md) and [AGENTS.md](AGENTS.md). All previous planning documents are archived.

## Start from the repository root
Use a clean checkout. Keep existing changes on their own branch. Pick only your own branch command.

```bash
git fetch origin
git switch -c feature/public origin/main    # A · Mohammed
# OR
git switch -c feature/lawyer origin/main    # B · colleague
```

PHP 8.4, Composer, SQLite with pdo_sqlite, Node 22 and npm. Run on each computer.

```bash
cd dir3
composer install
if [ ! -f .env ]; then cp .env.example .env && php artisan key:generate; fi
touch database/database.sqlite
php artisan migrate
npm ci
npm run build
php artisan serve
```

Open http://127.0.0.1:8000. Never regenerate a working APP_KEY. Use synthetic data only. No existing staff login until B implements it.

## Paste your prompt into Codex
**A** — Implement Developer A's citizen MVP now in dir3. Follow AGENTS.md and docs/TEAM_CONTRACT.md. Start with exact phone lookup, then pending reports with private evidence, then awareness. Stay in A's paths. No Figma or automated tests. Build and manually smoke check.

**B** — Implement Developer B's lawyer MVP now in dir3. Follow AGENTS.md and docs/TEAM_CONTRACT.md. Start with demo staff seeding and authentication, then protected evidence review, decision logging and revocation. Stay in B's paths. No Figma or automated tests. Build and manually smoke check.

## Integrate
Commit only your files. Push your own branch with `git push -u origin HEAD` and open a PR to main. Merge both PRs, pull main with `git pull --ff-only`, run migrations and rebuild. Run the joint smoke in the contract on one machine.
