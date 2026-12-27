# دِرع | DIR3
حمايتك الرقمية تبدأ من هنا

Arabic-first digital protection for displaced communities in Gaza. [Current status](docs/PROGRESS.md) · [Project instructions](AGENTS.md)

## Local development
From the parent Git repository run `cd dir3`. This workspace is initialized. Run `php artisan serve` and open http://127.0.0.1:8000. The root shows only the project name. For live asset updates run `npm run dev` in a second terminal. For local production assets stop Vite dev and run `npm run build`.

For a **fresh checkout only**, use the versions in AGENTS.md with pdo_sqlite, mbstring, XML and curl enabled.

```sh
composer install
cp -n .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate
npm ci
npm run build
php artisan serve
```

Keep the key stable on existing installations. Never publish .env or SQLite files. Local debug mode is unsuitable for real reports. No queue worker required.

## Verification
`php artisan about` · `php artisan migrate:status` · `php artisan test` · `vendor/bin/pint --test` · `npm run build`

## Reading order
- [Product](docs/PRODUCT.md), [priorities](docs/MVP.md), [roadmap](docs/IMPLEMENTATION_PLAN.md), [demo](docs/HACKATHON_DEMO.md)
- [Figma prompt](docs/FIGMA_BRIEF.md), [tokens](docs/DESIGN_SYSTEM.md), [screens](docs/SCREENS.md), [flows](docs/USER_FLOWS.md)
- [Architecture](docs/ARCHITECTURE.md), [database](docs/DATABASE.md), [privacy](docs/SECURITY_AND_PRIVACY.md), [offline](docs/OFFLINE_STRATEGY.md)
- [Analyzer](docs/ANALYSIS_ENGINE.md), [legal trees](docs/LEGAL_ENGINE.md)
