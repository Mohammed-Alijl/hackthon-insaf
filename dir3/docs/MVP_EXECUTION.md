> **Superseded** by the [DIR3 team contract](TEAM_CONTRACT.md). Archived scope only.

# DIR3 • 90-minute integration contract

Work inside dir3 under the parent Git repository. Laravel 13, Blade RTL shell, named home route, Tajawal, CSS tokens, Vite, Alpine, Lucide, SQLite defaults and manifest exist. Only a brand placeholder renders. No engines, product components, reports or worker yet. Phase 03 priority overrides older docs. No packages, automated tests or extra documentation.

|Minutes|A · feature/frontend|B · feature/logic|
|---|---|---|
|0–40|P0 shell, tabs, home, paste, results|P0 Arabic analyzer, stable exports|
|40–65|P0 questions, advice, request entry. P1 form|P0 trees, P1 report endpoint|
|65–80|P0 offline states. P1 library, article, directory|P0 worker before unfinished P1. P1 public content|
|80–90|Merge and smoke on A's machine|Transfer branch, help diagnose blockers|

Skip tracking, sync, admin, auth, OCR, voice, analytics, external AI, uploads, complex DB and install prompts. Never simulate successful delivery.

## Exclusive ownership
|Owner|Paths|
|---|---|
|A|routes/web.php (retain reports include), resources/views/** including layouts, resources/css/**, resources/js/app.js, resources/js/ui/**, public/images/**|
|B|routes/reports.php, app/Http/Controllers/ReportController.php, app/Models/Report.php, database/migrations/ (new report migration only), resources/js/{index.js,analyzer/,legal/,data/,offline/}, public/sw.js, public/manifest.webmanifest|
|A only if blocked|vite.config.js, package.json, package-lock.json, composer.json, composer.lock. Freeze by default. No routes/api.php.|

## Browser boundary
GET / = home → welcome.blade.php extends layouts.app. Include pages.{home,scan,result,categories,question,advice,request,offline,rights,article,directory,receipt} in one shell. Hashes match filenames (#home default). No hash parameters. Use x-app-header, x-bottom-nav, x-button, x-service, x-risk, x-notice. A owns #dir3 with Alpine dir3, [data-screen], #message, #analyze, #result, #answers, #request-form and #connectivity. B never queries DOM.

A imports ./ui/mock.js initially, then changes that one import to ./index.js after merging B. Both expose identical named exports below. No mock in final bundle. B index.js re-exports ES modules and imports JSON eagerly. All strings displayed as text. Memory only, no messages in requests, URLs, logs or storage.

- analyzer/engine.js → analyzeMessage(text) synchronous. Reject blank or >5000 in UI. Result example
```json
{"level":"high","score":70,"indicators":[{"id":"otp","title":"طلب رمز تحقق شخصي","description":"قد يتيح الوصول إلى حسابك."}],"recommendations":["لا تشارك رمز التحقق."],"category":"aid_fraud"}
```
- level high ≥60, medium 25–59, limited 0–24, insufficient null score. Internal only. category is a tree ID or null. data/detection-rules.json = {version:1,rules:[{id,weight,intent:string[],object:string[],title,description,action,category}]}.
- legal/decision-engine.js → getCategories() returns [{id,title}]. getStep(categoryId,answerIds=[]) returns one of the following. A appends answer IDs, pops on back. Reset on category change.
```json
{"type":"question","id":"code","text":"هل طلب منك شخص إرسال رمز التحقق مقابل الحصول على مساعدة؟","answers":[{"id":"yes","label":"نعم"},{"id":"no","label":"لا"},{"id":"unsure","label":"لست متأكداً"}]}
{"type":"recommendation","id":"fraud","title":"اشتباه بمحاولة احتيال رقمي","urgency":"high","what":"طُلب منك رمز خاص.","actions":["أوقف التواصل."],"protect":"راجع جلسات الدخول.","when":"اطلب الدعم عند فقدان الوصول.","articleId":"privacy"}
```
- data/decision-trees.json = {version:1,review:"demo",trees:[{id,title,start,questions:{code:{text,answers:{yes:"fraud",no:"verify",unsure:"verify"}}},outcomes:{fraud:recommendation,verify:recommendation}}]}. urgency high|normal. data/legal-content.json exports content = {articles:[{id,category,title,body,steps:string[]}],providers:[{id,name,type,contact}]}. Empty arrays allowed. Demo labels required.
- offline/register.js → registerOffline() returns Promise<boolean> true once public shell/assets ready. A calls after boot, handles online/offline and disables submission offline. B caches only anonymous token-free GET / HTML and same-origin build files, local fonts, icons, manifest. No private or POST caching. Production build on localhost/HTTPS. Manual retry only.

## P1 submission
A sends same-origin POST /reports (reports.store) JSON with Accept application/json and X-XSRF-TOKEN from decoded XSRF-TOKEN cookie. No CSRF token embedded in cached HTML. Reload online if expired.
```json
{"category":"aid_fraud","description":"طُلب مني رمز التحقق.","incident_date":null,"urgent":false,"safe_channel":"none","contact":null,"referral_consent":false}
```
Category allowlist from trees, description 1–1500 trimmed, nullable YYYY-MM-DD through today, strict booleans, none|sms|phone, optional contact ≤100 discarded for none. Consent for referral only. 201 {"submitted":true} alone opens receipt. 422 {message,errors:{field:string[]}}, 419/429/5xx generic failure. Offline before send = لم يُرسل طلبك. Timeout = تعذّر تأكيد الإرسال. No queued retries or identifiers.

## Git and demonstration
From parent main, A shares /tmp/dir3-base.bundle privately. B needs the parent repo with dcfd6fb. Exchange named bundles without pushing. Commands in each developer prompt. Demo #home → #scan → sample → #result → #categories → aid_fraud → yes twice → #advice → #request. Then airplane reload and repeat local analysis. Drop unfinished P1 first.
