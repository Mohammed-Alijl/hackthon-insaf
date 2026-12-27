# دِرع | DIR3

تحقّق قبل أن تثق

Arabic RTL hackathon MVP. Citizens look up a number or submit a private report. Lawyers review evidence, approve warnings and revoke them. [Team contract](docs/TEAM_CONTRACT.md).

## Run locally from the repository root
PHP 8.4, Composer, SQLite with pdo_sqlite, Node 22 and npm.

```bash
cd dir3
composer install
if [ ! -f .env ]; then cp .env.example .env && php artisan key:generate; fi
touch database/database.sqlite
php artisan migrate
php artisan db:seed --class=DemoLawyerSeeder
npm ci
npm run build
php artisan serve
```

The local seeder prompts for a password of at least 12 characters for a new lawyer. Alternatively set DEMO_LAWYER_PASSWORD privately in .env. Existing passwords and decisions remain unchanged. Never share .env, APP_KEY, database files or evidence.

## Live demo
Use synthetic data only. Keep the demo on localhost. Use separate browser profiles for the citizen and lawyer.

1. Open http://127.0.0.1:8000 and check the seeded example 0591234567 under +970. A pending report gives no warning.
2. Open http://127.0.0.1:8000/lawyer/login with lawyer@dir3.test and your local password. Review the evidence and approve with a reason of at least 10 characters.
3. Repeat the lookup, then compare the same digits under +972. Revoke the approval and check again.
4. To demonstrate submission, use a synthetic screenshot (JPEG/PNG, up to three files of 2 MiB each). Never use real personal information in the demo.
