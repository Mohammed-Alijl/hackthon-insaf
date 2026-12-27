> **Superseded** by the [DIR3 team contract](TEAM_CONTRACT.md). Archived scope only.

# Screen contracts
Mobile first at 390 × 844, stress test 360 × 800, adapt at 1440 × 1024. IDs identify destinations, not a forced sequence. Copy is provisional. Use **مثال توضيحي بانتظار المراجعة القانونية** on sample guidance. See [flows](USER_FLOWS.md).

|ID and frame|Content hierarchy and actions|States and destination|
|---|---|---|
|01 Welcome|دِرع → حمايتك الرقمية تبدأ من هنا → ابدأ الآن|First visit → 02. Returning users go directly to 02. No timer or signup.|
|02 Home|أهلاً بك في دِرع → نساعدك على اكتشاف الاستغلال الرقمي وحماية حقوقك. → افحص رسالة مشبوهة → هل أتعرض للاستغلال؟ → طلب مساعدة، متابعة طلبي، جهات الحماية، اعرف حقوقك|Primary → 03, assessment → 07, support → 10/12/15, awareness → 13. متصل / دون إنترنت → 17. الخصوصية وعن دِرع → 18.|
|03 Analyzer|افحص رسالة → الصق نص الرسالة هنا → يجري الفحص على جهازك → افحص الآن / مسح|Empty يرجى إدخال رسالة. Busy جارٍ الفحص… Failure تعذّر الفحص، حاول مجددًا. → 04–06 or معلومات غير كافية with أضف تفاصيل دون بيانات شخصية and edit.|
|04 High|خطر مرتفع → طُلب منك إرسال رمز التحقق → قد يتيح ذلك الوصول إلى حسابك → لا تشارك الرمز → هل أرسلت الرمز؟|CircleAlert. نعم / لا / لست متأكدًا → 08. طلب مساعدة → 10.|
|05 Medium|خطر محتمل → مهلة قصيرة للرد → قد يدفعك الاستعجال إلى التسرّع → تحقّق من الجهة عبر قناة تعرفها → هل تعرف المرسل؟|TriangleAlert. متابعة التقييم → 08. تعديل الرسالة → 03.|
|06 Limited|مؤشرات محدودة → لم نجد إشارات واضحة، وهذا لا يضمن الأمان → تحقّق قبل مشاركة أي بيانات → هل طُلب منك شيء آخر؟|Info. متابعة التقييم → 07. فحص جديد → cleared 03.|
|07 Categories|هل أتعرض للاستغلال؟ → اختر الحالة الأقرب إليك → الاحتيال باسم المساعدات، الابتزاز والتهديد الإلكتروني، استغلال الصور الشخصية، انتحال هوية المؤسسات، سرقة البيانات الشخصية، استغلال الحاجة للمساعدة|Select → 08. Unavailable تعذّر تحميل الأسئلة → إعادة المحاولة.|
|08 Question|السؤال ١ → هل طُلب منك دفع مبلغ مقابل المساعدة؟ → نعم / لا / لست متأكدًا → متابعة / رجوع|Require choice اختر إجابة. Next → 08 or 09. Back edits prior answer and discards later branches. إنهاء clears.|
|09 Advice|ما الذي يمكنك فعله الآن؟ → أولوية المتابعة → لا تدفع قبل التحقّق من الجهة → معلومات عن حقوقك → جهات المساعدة / طلب مساعدة|Urgent أولوية عالية or عادية. → 14/15/10. Missing referral لا توجد جهة موثّقة حاليًا. البدء من جديد → 07.|
|10 Report|طلب مساعدة → بلاغ دون بيانات تواصل / طلب مساعدة قانونية → نوع الواقعة، وصف مختصر، التاريخ التقريبي (اختياري)، درجة الاستعجال، وسيلة التواصل الآمنة، بيانات التواصل (اختياري) → أوافق على إحالة طلبي إلى جهة مختصة → إرسال الطلب|Default لا تتواصلوا معي. Consent unchecked, required for referral only. Inline راجع الحقول المحددة. جارٍ الإرسال… → 11 only after confirmation. لم يُرسل الطلب / تعذّر تأكيد الإرسال → 17.|
|11 Receipt|تم استلام طلبك → رقم المتابعة + رمز سري → احتفظ بهما في مكان خاص، لن يظهر الرمز مرة أخرى → متابعة طلبي / إغلاق|Confirmed only. إظهار الرمز / إخفاء الرمز. Clear on exit → 12 or 02. No automatic copy.|
|12 Tracking|متابعة طلبي → رقم المتابعة، الرمز السري → عرض الحالة → حالة الطلب، آخر تحديث|جارٍ التحقّق… / تعذّر التحقّق من البيانات / حاول لاحقًا / قيد المراجعة. Offline → 17. مسح وخروج → 02.|
|13 Rights|اعرف حقوقك → الخصوصية الرقمية، حماية البيانات الشخصية، الابتزاز الإلكتروني، التصوير دون موافقة، الاحتيال المالي، حماية الأطفال، الاستغلال مقابل المساعدات → article titles|Filter then select → 14. لا توجد مواد في هذا القسم → عرض الكل.|
|14 Article|حماية بياناتك الشخصية → ما الذي يهمّك؟ → خطوات عملية → تاريخ المراجعة → هل تحتاج إلى مساعدة؟|Reviewed or محتوى تجريبي بانتظار المراجعة. Unavailable المادة غير متاحة → 13. Assistance → 07 or 10.|
|15 Directory|جهات المساعدة → مساعدة قانونية، حماية الطفل، حماية النساء، حماية رقمية، دعم نفسي واجتماعي → جهات موثّقة|Filter → 16. لا توجد جهات موثّقة حاليًا. Stale تعذّر تحديث القائمة.|
|16 Provider|تفاصيل الجهة → اسم الجهة، نوع الخدمة، نطاق العمل، آخر تحقّق، طريقة التواصل → تواصل مع الجهة|Confirm هل من الآمن التواصل الآن؟ → متابعة / إلغاء. Unverified بيانات التواصل غير متاحة → 15. No invented numbers.|
|17 Offline|يعمل دون إنترنت → يمكنك فحص الرسائل وقراءة الحقوق والإجابة عن الأسئلة → التحقّق من الاتصال / العودة|Ready المحتوى متاح دون إنترنت. Partial لم يكتمل التنزيل. Report unsent لم يُرسل طلبك. Reconnect عاد الاتصال → manual retry or return to origin.|
|18 Privacy|الخصوصية وعن دِرع → يُفحص النص على جهازك → إرسال الطلب يحتاج إلى الإنترنت → على جهاز مشترك، امسح بياناتك قبل المغادرة → مسح الجلسة|Confirm هل تريد مسح البيانات من هذه الجلسة؟ → مسح والعودة للرئيسية / إلغاء. Explain لا يُحذف طلب سبق إرساله.|

## Shared states
- Bottom navigation الرئيسية → 02, الفحص → 03, حقوقك → 13, المساعدة → 15 with shortcuts to 10 and 12. For P0-only builds, المساعدة → 07. Announce active item. Return focus to trigger after dialogs. Confirm before abandoning unsent text.
- All results include level + icon, each detected reason and its meaning, immediate actions, optional follow-up, اعرف حقوقك → 14, طلب مساعدة → 10 when available and مسح وبدء فحص جديد → 03. Show هذا تقدير أولي وليس حكمًا قانونيًا. Questions and recommendations depend on actual matches. Never render the sample reason for an unrelated rule.
- Public content uses جارٍ التحميل… / تعذّر التحميل / إعادة المحاولة. Preserve navigation on failure. Show only tested offline capabilities. Use visible labels, keyboard order following Arabic reading order, live status announcements and focus first invalid field.
