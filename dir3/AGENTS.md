# DIR3 | دِرع

## Project Overview
UCAS Gaza hackathon “هاكثون الرقمنة من أجل العدالة والحماية والوصول في مراكز الإيواء”. Help displaced shelter residents, especially women, girls, older people, people with disabilities and people with limited literacy, connectivity or private device access, recognize aid fraud, coercion, identity theft, image abuse and digital blackmail. Prioritize local Arabic message analysis, guided assessment, reviewed rights content and offline access. See [scope](docs/MVP.md) and [progress](docs/PROGRESS.md). Foundation only until design approval. No final UI, logo or Figma work during initialization.

## Technology Stack
Installed baseline from both lockfiles. PHP 8.4.28, Composer 2.7.1, SQLite 3.45.1 via PDO, Laravel and Blade 13.49.0, Tinker 3.2.0, PHPUnit 12.5.51, Pint 1.33.0, Pail 1.3.0, Pao 1.1.7, Collision 8.10.0, Faker 1.24.1 and Mockery 1.6.15.
Node 22.23.3, npm 10.9.9, Vite 8.4.6, laravel-vite-plugin 3.2.2, Tailwind CSS and @tailwindcss/vite 4.3.5, Alpine.js 3.17.6, Lucide 1.96.0 and @fontsource/tajawal 6.0.0. Use ES modules, sync queues and file sessions/cache. Keep future migrations MySQL portable. Avoid SPA frameworks, auth kits, Filament, Docker, Sail, Redis, external AI and extra infrastructure.

## Laravel Coding Standards
- Follow Laravel conventions, PSR-12 and Pint. Prefer meaningful class and method names, typed parameters, properties and returns, named routes and thin controllers.
- Use Form Requests for non-trivial validation, policies and authorization on restricted actions, Eloquent relationships and eager loading to avoid N+1. Use transactions for dependent writes and enums for meaningful fixed states.
- Keep logic out of Blade. Extract services for reusable business rules. Avoid speculative repositories, abstractions and premature optimization.
- Never hardcode secrets, disable CSRF to resolve errors or perform destructive database operations without authorization. Never run `migrate:fresh` or delete existing user data.

## Frontend Standards
- Arabic RTL and mobile first. Use semantic HTML, reusable Blade components, Tailwind tokens, Alpine for light interaction and vanilla modules for offline logic. Keep templates free of inline business rules.
- Bundle assets locally. No runtime CDNs or unnecessary dependencies. Use accessible labels, keyboard access, visible focus, reduced motion support and consistent type and spacing.

## Design Rules
Follow [design tokens](docs/DESIGN_SYSTEM.md) and approved Figma as visual authority. Resolve conflicts before changing identity. No arbitrary colors or unapproved brand changes. Use logical CSS, Lucide SVGs and readable Arabic for low literacy. Avoid emoji icons, decorative clutter and generic AI dashboard styling.

## Security and Privacy Rules
- Keep public services account-free. Minimize personal information and identifiers. No precise location, ad trackers or analytics. Never persist analyzed messages by default or transmit them to external APIs. Keep processing on device.
- Never log sensitive report contents or put sensitive data in localStorage. No offline reports without an approved encryption and key management design. Exclude private reports, admin pages and sensitive APIs from service worker caches.
- Escape user content, validate server inputs, rate-limit public submissions and lookups, use secure random tracking credentials and never expose sequential report IDs. See [privacy](docs/SECURITY_AND_PRIVACY.md).

## Offline-First Rules
Run analysis locally in JS. Bundle legal trees and educational content offline. Version public caches. Handle failures gracefully with explicit unsent, unconfirmed and confirmed states. Offer manual retry. Only show success after server confirmation.

## Legal Content Rules
Team lawyers must review all legal content. Never invent laws, articles, penalties, procedures, official organizations or emergency contacts. Label demo material clearly. No definitive legal judgments, guaranteed confidentiality or guarantees that links or messages are safe.

## Testing and Verification
Run relevant tests with `php artisan test`, Pint on changed PHP and `npm run build` after frontend edits. Test mobile, RTL, keyboard, loading, empty, error and success states. Once implemented, disconnect internet and test offline cold reload after initial load, including failed submissions. Only report observed passes.

## Development Workflow
Read linked specs and inspect existing code first. Preserve user modifications and keep changes focused within dir3. Update docs with architecture changes and maintain [progress](docs/PROGRESS.md). Deliver working MVP features before complexity. Execute requested implementation beyond planning. Keep secrets and local databases untracked. No external pushes without authorization. For Cloudflare use the cf CLI unless the project has a Wrangler config.
