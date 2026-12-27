# DIR3 · تحقّق قبل أن تثق

## Start now
Foundation only. The root is a placeholder. Models, migration, labels, lookup service and private disk exist. Both developers branch independently from the same published main. See [setup](../README.md). Only this contract and AGENTS.md govern the MVP.

**A • Mohammed • feature/public** — build in order
1. RTL home and POST /lookup. Use hasActiveWarning only. Show a neutral warning or the no-warning text below. No public accusation or directory of numbers.
2. POST /reports as multipart with phone, country, category, platform, description, incident_date?, reporter_name?, reporter_phone?, contact_consent (boolean) and evidences[] (at least one private upload). Start with JPEG/PNG screenshots, validate content and size. Save MIME in file_type. Create pending report, evidence and phone together. Show receipt only after persistence. Never send staff-only fields.
3. Add short awareness tips. Reuse the local mark and tokens. Existing Blade components are drafts with obsolete screen names and x-icon bindings, adapt before use. Scope public CSS to the citizen layout.

**B • Colleague • feature/lawyer** — build in order
1. Seed a local lawyer and a synthetic pending report with private sample evidence so work can start without A. Keep credentials out of Git. GET + POST /lawyer/login, POST /lawyer/logout, role checks, session rotation and guest redirect. Use Blade forms and the existing Vite CSS entry. No dependency on public JavaScript.
2. GET /lawyer/reports, GET /lawyer/reports/{report}, GET /lawyer/evidences/{evidence}. Authorize each record. Display only permitted data. Read files through the evidence disk.
3. PATCH /lawyer/reports/{report}/review with status, decision_reason and optional warning_expires_at. Require sufficient evidence before approval. Save staff ID from session. Support approval, rejection and revocation first. Never update public flags separately.

**Joint smoke on one machine** — submit synthetic evidence → pending gives no warning → lawyer approves with reason → same exact number warns → other country prefix remains distinct → revoke the only approval → warning disappears. Check the review history and deny guest evidence access. Do not exchange SQLite files, uploads or secrets. No Figma, automated tests, new dependencies or legacy features.

## Exclusive paths
- A — routes/public.php, app/Http/Controllers/Citizen/, resources/views/{welcome.blade.php,pages/,components/,layouts/app.blade.php}, resources/js/app.js, resources/js/public/, resources/css/app.css, public/images/. Own citizen lookup, submission, evidence uploads and awareness.
- B — routes/lawyer.php, app/Http/Controllers/Lawyer/, resources/views/lawyer/ including layout, resources/js/lawyer/, resources/css/lawyer/, database/seeders/, app/Http/Middleware/ and bootstrap/app.php for staff redirects only. Own staff login, authorization, dashboard, review, evidence streaming and demo data.
- Shared, coordinate first — routes/web.php, app/{Models,Services,Enums}, migrations, config, tokens, manifest and build files. Web middleware includes both files. A keeps GET / home, adds POST /lookup lookup and POST /reports reports.store. B inherits /lawyer and lawyer. automatically. Use login, reports.index, reports.show, reports.review and evidences.show inside that group. Protect all except login with authentication and role checks.

## App Models
All tables have id and timestamps. ? means nullable, * Laravel encrypted cast. Assign role and review fields explicitly on trusted models.
- User / users — name, email unique, email_verified_at?, password, remember_token?, role (lawyer|admin, required). Has many reviewedReports and reviewLogs.
- PhoneNumber / phone_numbers — phone_encrypted*, phone_lookup_hash unique. Has many reports.
- Report / reports — reference_token_hash unique, phone_number_id, category, platform, description*, incident_date?, reporter_name*?, reporter_phone*?, contact_consent=false, status=pending, reviewed_by?, reviewed_at?, warning_expires_at?. Belongs to phoneNumber and reviewer (User). Has many evidences and reviewLogs.
- Evidence / evidences — report_id, file_path*, file_type, file_size (bytes), file_hash (SHA-256 hex). Belongs to report.
- ReviewLog / review_logs — report_id, lawyer_id, previous_status, new_status, decision_reason*. Belongs to report and lawyer (User).

## Integration
- App\Services\PhoneNumberService methods all take (string $phone, ?string $country = null). normalize → international string, lookupHash → HMAC-SHA256 hex, findOrCreate → PhoneNumber, hasActiveWarning → bool without inserting. Local 05… requires +970 or +972 selector. Explicit + or 00 prefix wins. Arabic digits accepted. ValidationException keys phone or country. Never rotate APP_KEY without re-encryption and reindexing.
- A validates keys against config('dir3.categories') and config('dir3.platforms') Arabic maps. Generate a random 32-byte token, store only its SHA-256 hex digest. Use $phone->reports()->create(...) and $report->evidences()->create(...). No contact data without consent. Validate file MIME and size, randomize paths on Storage::disk('evidence'), clean up failed uploads. B streams only after authorization, no public links.
- App\Enums\ReportStatus casts report and log statuses. Pending=pending, UnderReview=under_review, Approved=approved, Rejected=rejected, NeedsInfo=needs_info, Revoked=revoked. B locks report, assigns status, reviewer, time and expiry, appends log with reason in one transaction. Only approved with null or future expiry qualifies. Revoking one report leaves any other active approvals effective.
- Public lookup returns only a preventive warning or لا يوجد تحذير نشط حاليًا، وهذا لا يضمن الأمان. No case counts, names, descriptions, evidence, IDs or pending status.
