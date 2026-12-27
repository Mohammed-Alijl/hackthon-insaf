# دِرع | DIR3 — تحقّق قبل أن تثق

## Current product
Gaza hackathon MVP. Citizens check an exact phone number or privately submit an incident with supporting evidence. Authorized lawyers review evidence and record decisions. Only an approved, active report permits a preventive warning. A missing warning gives no guarantee of safety. Never expose allegations, identities, individual reports or evidence publicly.

Read [TEAM_CONTRACT.md](docs/TEAM_CONTRACT.md) before editing. It supersedes all previous execution plans, Figma flows, message analysis and legal assistant specifications. No Figma MCP. Design directly in code. No previous message scanner, decision trees, AI, offline sensitive data or automated tests in this sprint.

## Stack and identity
Laravel 13, PHP 8.4, SQLite, Blade, Alpine, ES modules, Tailwind 4, Vite, local Tajawal and Lucide. Arabic RTL, mobile first, accessible labels, visible focus and 48px controls. Retain resources/css/tokens.css. Brand #115E59, secondary #14B8A6, background #F5FAF9, surface #FFFFFF, ink #102A2A, danger #DC2626. Preserve reusable components and logo assets. Adapt old navigation to the new product only.

## Ownership
A owns citizen routes, lookup, reports, uploads, awareness and public UI. B owns lawyer routes, authentication, dashboard, private evidence access, review workflow, audit trail and demo seeders. Coordinate shared schema, models, service, enums and config before edits. Keep changes focused. Never discard unrelated work or run destructive database commands. No commit or push without authorization. Use cf CLI for Cloudflare unless Wrangler configuration exists.

## Security and workflow
- Use PhoneNumberService for every subject number. Never search ciphertext or equate +970 and +972. Use only the boolean warning result publicly.
- Keep CSRF, validate inputs, rate-limit searches, uploads and login. Never log or flash sensitive fields. No phone numbers in URLs, browser storage or shared caches. Use private no-store responses. Escape all user content.
- Never accept status, reviewer, role, hash or storage path from public input. Authorize each staff action. Record review and status change atomically. No public staff registration.
- Store uploads only on the evidence disk with generated filenames. Require type and size checks. Do not expose raw storage URLs. Keep APP_KEY secure and stable. Use synthetic demo data. Disable debug before handling real cases.
- Use Laravel conventions and typed methods. No unnecessary packages or documentation. Only essential build and quick manual smoke checks.
