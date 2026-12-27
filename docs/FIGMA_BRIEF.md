> **Superseded** by the [DIR3 team contract](TEAM_CONTRACT.md). Archived scope only.

# DIR3 | دِرع — standalone design prompt for the next phase

When design work is authorized, create an editable native Figma Design file for a mobile-first Arabic RTL protection PWA for displaced people in Gaza shelters. UCAS hackathon “هاكثون الرقمنة من أجل العدالة والحماية والوصول في مراكز الإيواء”. Residents include older adults, women, girls and people with disabilities or low literacy using shared phones on unreliable networks. Help them identify exploitation, understand rights and find support without accounts. Primary promise حمايتك الرقمية تبدأ من هنا. Alternative اكتشف الخطر، اعرف حقك، واحمِ نفسك.

## File organization
1. `00 Cover` — دِرع, DIR3, tagline, version, prototype entry and review status.
2. `01 Brand` — explore a geometric shield with a subtle human protection symbol. Give the Arabic name prominence. Prepare native vector options and wait for selection before final exports.
3. `02 System` — publish variables, text/effect styles, accessible pairings, RTL rules and icons.
4. `03 Components` — reusable Auto Layout component sets with defaults and states.
5. `04 Mobile` — all 18 primary frames at 390 × 844 plus alternate states. Name frames `04 / Result / High / 390`. Keep numeric IDs stable.
6. `05 Responsive` — 360 × 800 and 1440 × 1024 adaptations. Verify long copy, keyboards, text resizing and zoom.
7. `06 Prototype` — connected flows with named starting points and reset controls.
8. `07 Handoff` — link source components, state transitions, design decisions, CSS mapping, accessibility notes, exports and pending legal reviews.

No flattened screenshots, raster UI, outlined body text or detached copies. All screens use editable text, native vectors, nested instances and variable bindings. Use semantic layers `Header/Title`, `Field/Hint`, `Actions/Primary`, component paths `Action/Button`, `Feedback/Risk` and icons `Icon/Lucide/CircleAlert`. English internal names, Arabic interface and demo content throughout.

## Visual intent and variables
Protective, trustworthy, reassuring, calm, readable, modern and polished. Explore hierarchy before committing to layout. Avoid dashboard metrics, banking or government styling, Bootstrap templates, cybersecurity imagery, hacker clichés, photos of vulnerable people, glass, heavy gradients, nested cards and decorative animation. Use one clear action and generous whitespace.

- `Palette/Primary/{50,100,200,300,400,500,600,700,800,900,950}` in order #F0FDFA #CCFBF1 #99F6E4 #5EEAD4 #2DD4BF #14B8A6 #0D9488 #0F766E #115E59 #134E4A #042F2E.
- `Color/Brand` aliases 800, Secondary 500. Background #F5FAF9, Surface #FFFFFF, Ink #102A2A, Support #475569, Muted #64748B, Border #DCE7E5, Sand #F4E8D5, Success #15803D, Warning #B45309, Danger #DC2626, Info #2563EB. Map `Color/Brand` to `--color-brand` and corresponding lowercase CSS names.
- Use white on brand, ink on secondary and sand, muted only on white, status colors on white. Check 4.5:1 normal text and 3:1 essential boundaries. Use Support for input edges. Risk always has text and Lucide SVG. No emoji or safe verdict.
- Number variables `Space/4` through 4,8,12,16,20,24,32,40,48,64px. `Radius/Sm,Md,Lg,Xl,Pill` 8,12,16,24,9999. `Size/Touch` 48 minimum both axes. `Shadow/Soft` 0 2 8 ink 8%.
- `Type/Display` 32/800, H1 28/800, H2 24/700, H3 20/700, Large 18/400, Body 16/400, Small 14/500, Caption 12/500. Tajawal with Arial fallback. Labels 500, no synthetic weight. Line height 160% headings, 180–190% reading. Preserve diacritics.
- Use RTL Auto Layout, hug content vertically, fill available width, wrap rather than clip, logical leading/trailing padding and right-aligned Arabic. Isolate codes LTR. Mirror arrows only. Test safe areas and keyboard obstruction. Desktop preserves task order and comfortable reading width. No extra dashboard. Include visible focus, reading order and reduced-motion transitions.

## Components
Create sets with variant keys `Kind`, `State`, `Size` as appropriate. Expose text, optional helper and icon swap properties.
- Button primary/secondary/text/destructive with idle, pressed, focus, disabled, loading. Icon button requires accessible name. Lucide 20/24, stroke 2.
- Header/back, service link, bottom tab active/inactive, connectivity online/offline/preparing, public update notice.
- Textarea, field, secure field, radio choice, consent checkbox, filter, question progress. Empty/filled/focused/error/disabled, selected/unselected. Persistent labels.
- Risk summary high/medium/limited/insufficient, expandable reason, action list, article preview, provider entry, status timeline, retry notice, confirmation dialog and empty/loading/error/success states.

## Screen inventory and prototype links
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

## Prototype acceptance
- Bottom tabs الرئيسية → 02, الفحص → 03, حقوقك → 13, المساعدة → 15 with links to 10 and 12. P0 variant routes help to 07. Avoid mandatory onboarding. Back returns to origin. Confirm discarding unsent data.
- Connect 02 → 03 with synthetic examples أرسل رمز التحقق الآن → 04, آخر فرصة اليوم، رد فورًا → 05, لا ترسل رمز التحقق لأي شخص → 06. Add insufficient input CircleHelp variant with أضف تفاصيل دون بيانات شخصية. Each result supports multiple reasons, immediate action, follow-up, article 14, help 10 and clear → 03. Include هذا تقدير أولي وليس حكمًا قانونيًا.
- Prototype 07 → 08 with at least two branches and editable answers → 09 → 14 or 15. Connect 13 → 14, 15 → 16 and 18 → clear. Mark sample guidance محتوى تجريبي بانتظار المراجعة القانونية. No invented laws or contact details.
- Demonstrate offline 17 → 03/07/13 plus failed 10 → 17 → explicit retry → 11 only after simulated confirmation → 12. Label simulated reporting محاكاة فقط، لا يُرسل طلب حقيقي. No automatic submission. No real personal information.
- Prioritize 02–09, 13–14 and 17 for implementation. Annotate reporting, tracking, directory and installation as optional. Deliver frame links, token-to-CSS and component-to-Blade mapping, focus and live region notes, branch conditions and asset export sizes (approved SVG mark, 192/512 PNG and maskable). Keep open decisions visible for review.
