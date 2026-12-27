> **Superseded** by the [DIR3 team contract](TEAM_CONTRACT.md). Archived scope only.

# هل أتعرض للاستغلال؟ — planned decision engine
Use the six category labels in [07](SCREENS.md), keyed aid_fraud, blackmail, image_abuse, impersonation, data_theft and aid_exploitation. Import UTF-8 JSON via Vite. Each version contains trees with a start ID, questions, answer edges and terminal recommendations. No executable expressions or network dependency.

## Demo fixture only
```json
{
  "version": 1,
  "review": "demo",
  "label": "محتوى تجريبي بانتظار المراجعة القانونية",
  "trees": [{
    "id": "aid_fraud",
    "title": "الاحتيال باسم المساعدات",
    "start": "fee",
    "questions": {
      "fee": {"text": "هل طُلب منك دفع مبلغ مقابل المساعدة؟", "answers": {"نعم":"paid","لا":"verify","لست متأكدًا":"verify"}},
      "paid": {"text":"هل دفعت بالفعل؟","answers":{"نعم":"support","لا":"verify","لست متأكدًا":"support"}}
    },
    "outcomes": {
      "verify": {"urgency":"normal","actions":["تحقّق من الجهة عبر قناة تعرفها"],"legalInfo":"يمكنك الاطلاع على معلومات عن الاحتيال المالي","articleId":"fraud","providerType":"legal","offerHumanHelp":true},
      "support": {"urgency":"high","actions":["توقّف عن إرسال المزيد من المال"],"legalInfo":"اطّلع على خيارات طلب المساعدة القانونية","articleId":"fraud","providerType":"legal","offerHumanHelp":true}
    }
  }]
}
```

`next(tree, answerPath)` returns a question or outcome. Validate schema, unique IDs, reachable nodes, terminating paths, no cycles, complete answers and valid content references at build time. Reject invalid versions with تعذّر تحميل الأسئلة. Recompute from start on edits. Keep answers in memory only. Resolve provider types against verified entries and show the empty state when missing. Never auto-refer.

Example journeys: نعم → نعم → أولوية عالية and a human assistance option. لا → تحقّق من الجهة with optional article. لست متأكدًا never forces a claim of wrongdoing.

## Review and publication
Developers supply synthetic fixtures and a readable branch list. Team lawyers review each question, urgency, action, article, jurisdiction, source and referral wording. Record reviewer, revision, review date and next review in release metadata. Release approved revisions together with rules and articles. Block missing approvals in public releases, label demos throughout, withdraw stale material and retain the last reviewed bundle for rollback. No automated legal judgment.
