> **Superseded** by the [DIR3 team contract](TEAM_CONTRACT.md). Archived scope only.

# Journey map
IDs reference [screen contracts](SCREENS.md). No login or compulsory introduction.

```mermaid
flowchart TD
    H["02 الرئيسية"] --> A["03 افحص رسالة"]
    A --> R{"هل تكفي المعلومات؟"}
    R -->|لا| A
    R -->|نعم| D["04–06 النتيجة والخطوات"]
    D -->|مسح| A
    D --> L["07 هل أتعرض للاستغلال؟"]
    H --> L
    L --> Q["08 سؤال قصير"]
    Q -->|سؤال آخر| Q
    Q -->|اكتمل التقييم| G["09 التوصية"]
    G --> B["14 حقوقك"]
    H --> C["13 اعرف حقوقك"] --> B
    G --> P["15 جهات المساعدة"] --> V["16 تفاصيل الجهة"]
    G --> F["10 طلب مساعدة"]
    H --> F
    F --> S{"هل أكّد الخادم الاستلام؟"}
    S -->|نعم| T["11 رقم المتابعة والرمز"] --> U["12 متابعة طلبي"]
    S -->|انقطع الاتصال| O["17 لم يتأكد الإرسال"]
    O -->|إعادة المحاولة يدويًا| F
    O --> A
    O --> L
    O --> C
```

Offline after readiness, start at 02 with local journeys enabled. Before any attempted POST show لم يُرسل الطلب. After uncertain delivery never assume failure or success. Retry with the same request key. Backtracking resets only dependent answers. Clear at 18 removes transient inputs and returns home.
