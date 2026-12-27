@extends('layouts.app')

@section('title', 'دِرع — تحقّق قبل أن تثق')

@section('content')
    @php
        $categories = config('dir3.categories', []);
        $platforms = config('dir3.platforms', []);
    @endphp

    <header class="border-b border-border bg-surface">
        <div class="mx-auto flex min-h-touch w-full max-w-3xl flex-wrap items-center gap-2 px-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2 py-2 text-brand" aria-label="دِرع — الصفحة الرئيسية">
                <x-mark />
                <span class="text-h2 font-extrabold leading-heading">دِرع</span>
            </a>
            <span class="text-small text-support">تحقّق قبل أن تثق</span>
            <nav class="ms-auto flex gap-1 text-small font-bold" aria-label="أقسام الصفحة">
                <a href="#lookup" class="flex min-h-touch items-center px-2 text-brand">التحقق من رقم</a>
                <a href="#report" class="flex min-h-touch items-center px-2 text-brand">الإبلاغ</a>
                <a href="#awareness" class="flex min-h-touch items-center px-2 text-brand">نصائح</a>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-3xl px-4 py-6">
        @if ($errors->any())
            <div class="mb-5 rounded-md border border-danger/30 bg-surface p-4" role="alert">
                <h2 class="text-h3 font-bold text-danger">راجع ما يلي قبل المتابعة:</h2>
                <ul class="mt-2 list-disc ps-5 text-small text-danger">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <section aria-labelledby="hero-title">
            <h1 id="hero-title" class="text-display font-extrabold leading-heading text-brand">تحقّق قبل أن تثق</h1>
            <p class="mt-2 max-w-prose text-body leading-reading text-support">
                افحص رقم هاتف قبل تحويل المال أو مشاركة بياناتك، أو أرسل بلاغًا خاصًا عن واقعة احتيال أو ابتزاز مع لقطات شاشة داعمة.
                لا ننشر الأرقام المُبلَّغ عنها ولا البلاغات ولا الأدلة علنًا.
            </p>
        </section>

        <section id="lookup" class="mt-6 scroll-mt-4 rounded-lg border border-border bg-surface p-5 shadow-soft" aria-labelledby="lookup-title">
            <h2 id="lookup-title" class="text-h1 font-extrabold leading-heading text-brand">التحقق من رقم هاتف</h2>
            <p class="mt-1 text-small leading-reading text-support">ندقّق في الرقم كما أدخلته تمامًا بمقدمته الدولية. اختلاف المقدمة يعني رقمًا مختلفًا.</p>

            @if (! empty($lookedUp))
                @if (! empty($hasWarning))
                    <p class="mt-4 rounded-md border border-danger/40 bg-red-50 p-4 text-body font-bold leading-reading text-danger" role="status">
                        يوجد تحذير وقائي نشط مرتبط بهذا الرقم. توقّف، تحقّق من هوية المتصل عبر قناة مستقلة، ولا تحوّل مالًا ولا تشارك رموز التحقق.
                    </p>
                @else
                    <p class="mt-4 rounded-md border border-success/30 bg-surface p-4 text-body font-bold leading-reading text-ink" role="status">
                        لا يوجد تحذير نشط حاليًا، وهذا لا يضمن الأمان.
                    </p>
                @endif
            @endif

            <form method="POST" action="{{ route('lookup') }}" class="mt-4 space-y-4">
                @csrf
                <fieldset>
                    <legend class="mb-1 text-small font-bold">الرقم المراد التحقق منه</legend>
                    <div class="flex flex-wrap gap-2">
                        <div class="grow">
                            <label for="lookup-country" class="sr-only">مقدمة الدولة للرقم المحلي</label>
                            <select id="lookup-country" name="country" class="min-h-touch w-full rounded-md border border-border bg-background px-3">
                                <option value="970" @selected(old('country', '970') === '970')>+970 فلسطين</option>
                                <option value="972" @selected(old('country') === '972')>+972</option>
                            </select>
                        </div>
                        <div class="w-full grow-[2] sm:w-auto">
                            <label for="lookup-phone" class="sr-only">رقم الهاتف</label>
                            <input id="lookup-phone" name="phone" type="tel" inputmode="tel" dir="ltr" autocomplete="off" required
                                   placeholder="05xxxxxxxx أو ‎+970…"
                                   class="min-h-touch w-full rounded-md border border-border bg-background px-3 text-left">
                        </div>
                    </div>
                    <p class="mt-1 text-caption text-support">الأرقام المحلية التي تبدأ بـ 05 تحتاج اختيار المقدمة ‎+970 أو ‎+972. الرقم الدولي الذي يبدأ بـ ‎+ أو 00 يُستخدم كما هو.</p>
                </fieldset>
                <button type="submit" class="flex min-h-touch w-full items-center justify-center rounded-md bg-brand px-4 text-body font-bold text-white hover:bg-primary-900 sm:w-auto">
                    تحقق من الرقم
                </button>
            </form>
        </section>

        <section id="report" class="mt-6 scroll-mt-4 rounded-lg border border-border bg-surface p-5 shadow-soft" aria-labelledby="report-title">
            <h2 id="report-title" class="text-h1 font-extrabold leading-heading text-brand">الإبلاغ عن واقعة</h2>
            <p class="mt-1 text-small leading-reading text-support">
                يصل بلاغك إلى محامين مخوّلين فقط، ولا يُفعَّل أي تحذير إلا بعد مراجعة واعتماد. لا ترفع صورًا شخصية حساسة لا علاقة لها بالواقعة.
            </p>

            <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data" class="mt-4 space-y-4">
                @csrf
                <fieldset>
                    <legend class="mb-1 text-small font-bold">رقم الفاعل المُبلَّغ عنه *</legend>
                    <div class="flex flex-wrap gap-2">
                        <div class="grow">
                            <label for="report-country" class="sr-only">مقدمة الدولة للرقم المحلي</label>
                            <select id="report-country" name="country" class="min-h-touch w-full rounded-md border border-border bg-background px-3">
                                <option value="970" @selected(old('country', '970') === '970')>+970 فلسطين</option>
                                <option value="972" @selected(old('country') === '972')>+972</option>
                            </select>
                        </div>
                        <div class="w-full grow-[2] sm:w-auto">
                            <label for="report-phone" class="sr-only">رقم هاتف الفاعل</label>
                            <input id="report-phone" name="phone" type="tel" inputmode="tel" dir="ltr" autocomplete="off" required
                                   placeholder="05xxxxxxxx أو ‎+970…"
                                   class="min-h-touch w-full rounded-md border border-border bg-background px-3 text-left">
                        </div>
                    </div>
                </fieldset>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="category" class="mb-1 block text-small font-bold">نوع الواقعة *</label>
                        <select id="category" name="category" required class="min-h-touch w-full rounded-md border border-border bg-background px-3">
                            <option value="" disabled @selected(! old('category'))>اختر النوع</option>
                            @foreach ($categories as $value => $label)
                                <option value="{{ $value }}" @selected(old('category') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="platform" class="mb-1 block text-small font-bold">المنصة أو الوسيلة *</label>
                        <select id="platform" name="platform" required class="min-h-touch w-full rounded-md border border-border bg-background px-3">
                            <option value="" disabled @selected(! old('platform'))>اختر الوسيلة</option>
                            @foreach ($platforms as $value => $label)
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
                    <input id="incident_date" name="incident_date" type="date" value="{{ old('incident_date') }}"
                           class="min-h-touch w-full rounded-md border border-border bg-background px-3 sm:w-auto">
                </div>

                <div>
                    <label for="evidences" class="mb-1 block text-small font-bold">لقطات الدعم (على الأقل واحدة) *</label>
                    <input id="evidences" name="evidences[]" type="file" accept="image/jpeg,image/png" multiple required
                           class="min-h-touch w-full rounded-md border border-border bg-background px-3 py-2 text-small">
                    <p class="mt-1 text-caption text-support">صور JPEG أو PNG فقط، حتى 5 ميغابايت للصورة. تُحفظ بصورة خاصة ولا تُنشر.</p>
                </div>

                <fieldset class="rounded-md border border-border bg-background p-4">
                    <legend class="px-1 text-small font-bold">التواصل معك (اختياري)</legend>
                    <p class="text-caption leading-reading text-support">لا تُحفظ بيانات التواصل إلا إذا وافقتَ صراحة أدناه.</p>
                    <div class="mt-3 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="reporter_name" class="mb-1 block text-small font-bold">اسمك</label>
                            <input id="reporter_name" name="reporter_name" type="text" autocomplete="name"
                                   class="min-h-touch w-full rounded-md border border-border bg-surface px-3">
                        </div>
                        <div>
                            <label for="reporter_phone" class="mb-1 block text-small font-bold">رقم التواصل معك</label>
                            <input id="reporter_phone" name="reporter_phone" type="tel" inputmode="tel" dir="ltr" autocomplete="tel"
                                   class="min-h-touch w-full rounded-md border border-border bg-surface px-3 text-left">
                        </div>
                    </div>
                    <label class="mt-3 flex min-h-touch items-start gap-2 text-small leading-reading">
                        <input type="checkbox" name="contact_consent" value="1" @checked(old('contact_consent')) class="mt-1 size-5 shrink-0 accent-primary-800">
                        أوافق على حفظ بيانات التواصل أعلاه واستخدامها للتواصل معي بشأن هذا البلاغ فقط.
                    </label>
                </fieldset>

                <button type="submit" class="flex min-h-touch w-full items-center justify-center rounded-md bg-brand px-4 text-body font-bold text-white hover:bg-primary-900 sm:w-auto">
                    إرسال البلاغ بأمان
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
