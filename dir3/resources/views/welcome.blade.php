@extends('layouts.app')

@section('title', 'دِرع — تحقّق قبل أن تثق')

@section('content')
    <main class="mx-auto max-w-3xl px-5">
        <section id="lookup" class="relative isolate overflow-hidden rounded-xl bg-brand p-5 text-surface shadow-soft sm:p-8">
            <div class="hero-trim" aria-hidden="true"></div>
            <div class="flex items-center gap-2 text-small font-bold text-primary-100">
                <i data-lucide="shield-check" class="size-5"></i> الحماية الرقمية المجتمعية
            </div>
            <h1 class="mt-2 text-display leading-heading font-extrabold">تحقّق قبل أن تثق</h1>
            <p class="max-w-md text-primary-50">افحص رقم الهاتف قبل تحويل المال أو مشاركة معلوماتك الشخصية.</p>
            <form method="POST" action="{{ route('lookup') }}" class="mt-5" autocomplete="off">
                @csrf
                <x-phone-field id="lookup" :country="$lookupCountry ?? null" label="رقم الهاتف المراد فحصه" />
                <p class="mt-2 text-small text-primary-100">اختر مقدمة الرقم المحلي أو أدخل الرقم الدولي كاملًا.</p>
                <button type="submit" class="mt-4 flex min-h-13 w-full items-center justify-center gap-2 rounded-md bg-primary-200 text-large font-extrabold text-primary-950 hover:bg-primary-100">
                    <i data-lucide="search" class="size-5"></i> تحقّق من الرقم
                </button>
            </form>
        </section>

        @if ($errors->any())
            <div class="mt-4 rounded-lg border border-danger/40 bg-surface p-4 text-danger" role="alert">
                <h2 class="font-bold">راجع المعلومات قبل المتابعة</h2>
                @foreach ($errors->all() as $error) <p>{{ $error }}</p> @endforeach
            </div>
        @endif

        @if (!empty($lookedUp))
            <section id="lookup-result" role="status" tabindex="-1" class="mt-4 rounded-lg border bg-surface p-4 shadow-soft {{ $hasWarning ? 'border-danger/40' : 'border-border' }}">
                <p class="mb-1 text-small text-support">نتيجة الفحص للمقدّمة <bdi dir="ltr">+{{ $lookupCountry }}</bdi></p>
                <h2 class="flex items-center gap-2 text-h3 font-bold {{ $hasWarning ? 'text-danger' : 'text-brand' }}">
                    <i data-lucide="{{ $hasWarning ? 'triangle-alert' : 'info' }}"></i>
                    {{ $hasWarning ? 'يوجد تحذير وقائي نشط' : 'لا يوجد تحذير نشط حاليًا' }}
                </h2>
                <p class="mt-1">{{ $hasWarning ? 'توقّف قبل تحويل المال أو مشاركة بياناتك. تحقّق من هوية المتصل عبر قناة مستقلة.' : 'غياب التحذير لا يضمن الأمان. تحقّق من هوية المتصل قبل التعامل معه.' }}</p>
                <a class="mt-2 inline-flex min-h-touch items-center gap-2 font-bold text-brand" href="{{ route('home') }}"><i data-lucide="rotate-ccw" class="size-4"></i>مسح النتيجة وفحص رقم آخر</a>
            </section>
        @endif

        <div class="mt-4 flex items-start gap-2 px-1 text-small leading-reading text-support">
            <i data-lucide="lock-keyhole" class="mt-1 size-4 shrink-0 text-brand"></i>
            لا تظهر التحذيرات إلا بعد مراجعة المحامين للأدلة. تظل هوية المبلّغ والأدلة خارج نتائج البحث.
        </div>

        <a href="#report" class="mt-5 flex min-h-22 items-center gap-3 rounded-lg border border-border bg-surface p-4 shadow-soft">
            <span class="grid size-12 shrink-0 place-items-center rounded-md bg-primary-100 text-brand"><i data-lucide="file-plus-2"></i></span>
            <span class="grow"><strong class="block text-large">تعرّضت للاحتيال أو الابتزاز؟</strong><span class="text-small text-support">قدّم بلاغًا خاصًا مع الأدلة</span></span>
            <i data-lucide="chevron-left" class="size-5 shrink-0 text-brand"></i>
        </a>
        <aside class="mt-3 flex items-center gap-3 rounded-lg bg-sand p-4 text-small font-medium">
            <i data-lucide="lightbulb" class="shrink-0 text-brand"></i>لا تشارك رمز التحقق مع أي شخص، حتى لو ادّعى أنه موظف في جهة موثوقة.
        </aside>

        <section id="report" class="mt-6 scroll-mt-4 rounded-lg border border-border bg-surface p-5 shadow-soft" aria-labelledby="report-title">
            <h2 id="report-title" class="text-h1 font-extrabold leading-heading text-brand">الإبلاغ عن واقعة</h2>
            <p class="mt-1 text-small leading-reading text-support">
                يصل بلاغك إلى محامين مخوّلين فقط، ولا يُفعَّل أي تحذير إلا بعد مراجعة واعتماد. لا ترفع صورًا شخصية حساسة لا علاقة لها بالواقعة.
            </p>

            <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data" autocomplete="off" class="mt-4 space-y-4">
                @csrf
                <x-phone-field id="report" :country="$lookupCountry ?? null" label="رقم الهاتف المُبلّغ عنه *" />
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="category" class="mb-1 block text-small font-bold">نوع الواقعة *</label>
                        <select id="category" name="category" required class="min-h-touch w-full rounded-md border border-border bg-background px-3">
                            <option value="" disabled @selected(! old('category'))>اختر النوع</option>
                            @foreach (config('dir3.categories') as $value => $label)
                                <option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="platform" class="mb-1 block text-small font-bold">المنصة أو الوسيلة *</label>
                        <select id="platform" name="platform" required class="min-h-touch w-full rounded-md border border-border bg-background px-3">
                            <option value="" disabled @selected(! old('platform'))>اختر الوسيلة</option>
                            @foreach (config('dir3.platforms') as $value => $label)
                                <option value="{{ $value }}" @selected(old('platform') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div>
                    <label for="description" class="mb-1 block text-small font-bold">وصف الواقعة *</label>
                    <textarea id="description" name="description" rows="5" required minlength="10" maxlength="5000"
                              class="w-full rounded-md border border-border bg-background px-3 py-2 leading-reading"
                              placeholder="ماذا حدث بالترتيب؟ ما الذي طُلب منك؟ عبر أي وسيلة؟ دون إرفاق رموز تحقق أو كلمات مرور حقيقية."></textarea>
                </div>

                <div>
                    <label for="incident_date" class="mb-1 block text-small font-bold">تاريخ الواقعة (اختياري)</label>
                    <input id="incident_date" name="incident_date" type="date" max="{{ today()->toDateString() }}" value="{{ old('incident_date') }}"
                           class="min-h-touch w-full rounded-md border border-border bg-background px-3 sm:w-auto">
                </div>

                <div>
                    <label for="evidences" class="mb-1 block text-small font-bold">لقطات شاشة داعمة (واحدة على الأقل) *</label>
                    <input id="evidences" name="evidences[]" type="file" accept="image/jpeg,image/png" multiple required
                           class="min-h-touch w-full rounded-md border border-border bg-background px-3 py-2 text-small">
                    <p class="mt-1 text-caption text-support">حتى ٣ صور بصيغة JPEG أو PNG، بحد أقصى ٢ ميغابايت للصورة. تُحفظ بصورة خاصة ولا تُنشر.</p>
                </div>

                <fieldset class="rounded-md border border-border bg-background p-4">
                    <legend class="px-1 text-small font-bold">التواصل معك (اختياري)</legend>
                    <p class="text-caption leading-reading text-support">لا تُحفظ بيانات التواصل إلا إذا وافقتَ صراحة أدناه.</p>
                    <div class="mt-3 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="reporter_name" class="mb-1 block text-small font-bold">اسمك</label>
                            <input id="reporter_name" name="reporter_name" type="text" autocomplete="off"
                                   class="min-h-touch w-full rounded-md border border-border bg-surface px-3">
                        </div>
                        <div>
                            <label for="reporter_phone" class="mb-1 block text-small font-bold">رقم التواصل معك</label>
                            <input id="reporter_phone" name="reporter_phone" type="tel" inputmode="tel" dir="ltr" autocomplete="off"
                                   class="min-h-touch w-full rounded-md border border-border bg-surface px-3 text-left">
                        </div>
                    </div>
                    <label class="mt-3 flex min-h-touch items-start gap-2 text-small leading-reading">
                        <input type="checkbox" name="contact_consent" value="1" @checked(old('contact_consent')) class="mt-1 size-5 shrink-0 accent-primary-800">
                        أوافق على حفظ بيانات التواصل أعلاه واستخدامها للتواصل معي بشأن هذا البلاغ فقط.
                    </label>
                </fieldset>

                <button type="submit" class="flex min-h-touch w-full items-center justify-center rounded-md bg-brand px-4 text-body font-bold text-surface hover:bg-primary-900 ">
                    إرسال البلاغ للمراجعة
                </button>
            </form>
        </section>

        <section id="awareness" class="mt-6 scroll-mt-4" aria-labelledby="awareness-title">
            <h2 id="awareness-title" class="text-h1 font-extrabold leading-heading text-brand">نصائح سلامة سريعة</h2>
            <ul class="mt-3 grid gap-3 sm:grid-cols-3">
                <li class="rounded-lg border border-border bg-surface p-4">
                    <h3 class="text-h3 font-bold leading-heading">لا تشارك رمز التحقق</h3>
                    <p class="mt-1 text-small leading-reading text-support">رمز OTP ملكك وحدك. أي شخص يطلبه — مهما ادّعى — يحاول غالبًا الاستيلاء على حسابك.</p>
                </li>
                <li class="rounded-lg border border-border bg-surface p-4">
                    <h3 class="text-h3 font-bold leading-heading">تحقق عبر قناة مستقلة</h3>
                    <p class="mt-1 text-small leading-reading text-support">قبل أي تحويل مال أو إرسال مستندات، اتصل بالجهة على رقمها الرسمي المعروف لديك، لا على الرقم الذي راسلك.</p>
                </li>
                <li class="rounded-lg border border-border bg-surface p-4">
                    <h3 class="text-h3 font-bold leading-heading">احتفظ بالدليل بأمان</h3>
                    <p class="mt-1 text-small leading-reading text-support">صوّر المحادثة كاملة مع الرقم والوقت قبل الحذف، ولا تنشر لقطات تحتوي بيانات شخصية على العلن.</p>
                </li>
            </ul>
            <p class="mt-4 text-small leading-reading text-support">غياب التحذير عن رقمٍ ما يعني فقط أنه لا يوجد بلاغ معتمد نشط عنه — وهذا لا يضمن الأمان أبدًا.</p>
        </section>
    </main>
@endsection
