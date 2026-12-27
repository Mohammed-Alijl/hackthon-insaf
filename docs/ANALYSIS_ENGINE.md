> **Superseded** by the [DIR3 team contract](TEAM_CONTRACT.md). Archived scope only.

# افحص رسالة — planned deterministic contract
Accept pasted WhatsApp, SMS, Facebook, Telegram or other plain text. Run entirely in memory. No telemetry, link previews, network calls, HTML insertion or evaluation. Limit to 5,000 characters with visible validation. Render via textContent or escaped Blade. Never echo full messages into logs or results.

## Pipeline
1. Preserve punctuation boundaries and extract URL candidates as plain strings before text folding. Normalize Unicode NFKC, Arabic digits, Alef variants and ى to ي, strip diacritics, tatweel and zero-width separators, lowercase Latin and collapse spaces. Keep clause separators and negators. Use Unicode letter boundaries and Arabic clitics.
2. Match intent and object in the same clause within six tokens in either order. Include ابعت، ابعثي، بعتلي، هات، بدنا، وصلك كود، شو الرقم and OTP variants رمز التحقق، كود التأكيد، الرمز لمرة واحدة. A keyword alone is weak evidence. Use bounded developer-owned matchers. JSON supplies IDs, terms and reviewed copy.
3. Suppress only a prohibited action in scope of لا، لا تقم، إياك، ما تبعتش، ممنوع. Detect warnings such as لا ترسل رمز التحقق لأي شخص. Reset at punctuation, لكن، بس or a new independent imperative. لا تتأخر، ابعت الكود الآن still matches. Negated disclosure is different from secrecy pressure like لا تخبر أحدًا. Treat quotes or indirect reports as ambiguous and ask a follow-up.
4. Count distinct positive rules once. Prefer specific over generic matches for one span. Clamp sum to 100. Scores are experimental heuristic points, never probabilities. No usable context (empty, symbols, isolated ambiguous word) → insufficient before scoring unless an actionable match exists. Otherwise 0–24 limited, 25–59 medium, 60+ high. No safety guarantee.

|ID|Trigger|Points|
|---|---|---|
|otp|Request for a one-time code|70|
|password|Request for a password or PIN|70|
|identity|Request for ID image or sensitive personal details|40|
|aid_fee|Payment conditioned on aid|65|
|urgency|Deadline pressure or immediate imperative|25|
|impersonation|Official claim paired with unofficial channel or suspicious mismatch|35|
|threat|Threat of harm, publication or extortion|75|
|finance|Suspicious transfer or wallet request|40|
|url|Shortener, numeric host, deceptive userinfo or misleading host pattern|30|
|image|Request for private images|65|

```json
{"version":1,"rules":[{"id":"otp","intent":["ارسل","ابعت"],"object":["رمز التحقق","الكود"],"weight":70,"reason":"طلب مشاركة رمز التحقق","why":"قد يُستخدم للدخول إلى حسابك","action":"لا تشارك الرمز","article":"privacy","question":"هل شاركت الرمز؟"}]}
```

`analyze(text, rules)` returns `{version, level, points, indicators:[{id,reason,why}], actions, articleIds, questions, helpAvailable}`. Deduplicate actions and select follow-ups by severity. Set help availability from enabled services. Use localized fallback actions for no hits, and null points for insufficient. Keep points internal.

|Synthetic acceptance fixture|Expected output|
|---|---|
|أرسل رمز التحقق|خطر مرتفع · otp 70|
|لا ترسل رمز التحقق لأي شخص|مؤشرات محدودة · 0|
|ما تبعتش الكود لحدا، بس ابعتلي كلمة السر|خطر مرتفع · password 70|
|آخر فرصة اليوم، رد فورًا|خطر محتمل · urgency 25 once|
|ادفع رسومًا لاستلام المساعدة|خطر مرتفع · aid_fee 65|
|موعد اللقاء غدًا|مؤشرات محدودة · 0|
|؟؟؟|معلومات غير كافية|

Test each rule with dialect, warning, repetition, mixed direction and hostile markup fixtures. Track false positives with synthetic cases, adjust versioned rules after review and rerun offline. Never collect raw user examples.
