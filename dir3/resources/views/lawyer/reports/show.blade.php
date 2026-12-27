@extends('lawyer.layout')

@section('title', 'مراجعة بلاغ')

@section('content')
    @php
        $statusLabels = [
            'pending' => 'بانتظار المراجعة',
            'under_review' => 'قيد المراجعة',
            'approved' => 'معتمد',
            'rejected' => 'مرفوض',
            'needs_info' => 'يلزم معلومات إضافية',
            'revoked' => 'أُلغي الاعتماد',
        ];
        $reviewOptions = [
            'under_review' => 'قيد المراجعة',
            'approved' => 'اعتماد البلاغ وتفعيل التحذير',
            'rejected' => 'رفض البلاغ',
            'needs_info' => 'طلب معلومات إضافية',
            'revoked' => 'إلغاء اعتماد سابق',
        ];
        $categories = config('dir3.categories', []);
        $platforms = config('dir3.platforms', []);
        $currentStatus = $report->status->value;
    @endphp

    <p class="text-small font-bold"><a href="{{ route('lawyer.reports.index') }}" class="text-brand underline">← كل البلاغات</a></p>

    <h1 class="mt-3 text-h1 font-extrabold leading-heading text-brand">{{ $categories[$report->category] ?? $report->category }}</h1>
    <p class="mt-1 flex flex-wrap items-center gap-2 text-small text-support">
        <span class="rounded-pill bg-surface px-3 py-1 font-bold text-brand ring-1 ring-border">{{ $statusLabels[$currentStatus] ?? $currentStatus }}
            @if ($currentStatus === 'approved')
                · {{ $report->warning_expires_at?->isPast() ? 'انتهى التحذير' : 'تحذير نشط' }}
            @endif</span>
        <span>عبر {{ $platforms[$report->platform] ?? $report->platform }}</span>
        <span>· وصل في {{ $report->created_at->format('Y/m/d H:i') }}</span>
        @if ($report->incident_date)<span>· الحادثة {{ $report->incident_date->format('Y/m/d') }}</span>@endif
    </p>

    <section class="mt-5 rounded-lg border border-border bg-surface p-4 shadow-soft" aria-labelledby="report-details">
        <h2 id="report-details" class="text-h2 font-bold leading-heading">تفاصيل البلاغ</h2>
        <dl class="mt-3 space-y-3 text-body leading-reading">
            <div>
                <dt class="text-small font-bold text-support">الرقم المُبلَّغ عنه</dt>
                <dd dir="ltr" class="text-left font-bold">{{ $report->phoneNumber?->phone_encrypted }}</dd>
            </div>
            <div>
                <dt class="text-small font-bold text-support">وصف الواقعة</dt>
                <dd class="whitespace-pre-line">{{ $report->description }}</dd>
            </div>
            @if ($report->contact_consent)
                <div>
                    <dt class="text-small font-bold text-support">بيانات التواصل (بموافقة المُبلِّغ)</dt>
                    <dd>
                        @if ($report->reporter_name)<span>{{ $report->reporter_name }}</span>@endif
                        @if ($report->reporter_phone)<span dir="ltr"> · {{ $report->reporter_phone }}</span>@endif
                    </dd>
                </div>
            @endif
            @if ($report->reviewer)
                <div>
                    <dt class="text-small font-bold text-support">آخر قرار</dt>
                    <dd>{{ $report->reviewer->name }} · {{ $report->reviewed_at?->format('Y/m/d H:i') }}
                        @if ($report->warning_expires_at)<span>· ينتهي التحذير في {{ $report->warning_expires_at->format('Y/m/d H:i') }}</span>@endif
                    </dd>
                </div>
            @endif
        </dl>
    </section>

    <section class="mt-5" aria-labelledby="report-evidence">
        <h2 id="report-evidence" class="text-h2 font-bold leading-heading">الأدلة الخاصة ({{ $report->evidences->count() }})</h2>
        <p class="mt-1 text-small text-support">تُعرض الأدلة داخل هذه اللوحة فقط ولا تُشارك روابطها علنًا.</p>

        @if ($report->evidences->isEmpty())
            <p class="mt-3 rounded-md border border-border bg-surface p-4 text-support">لا توجد أدلة مرفقة بهذا البلاغ.</p>
        @else
            <ul class="mt-3 grid gap-3 sm:grid-cols-2">
                @foreach ($report->evidences as $evidence)
                    <li class="overflow-hidden rounded-lg border border-border bg-surface shadow-soft">
                        @if (str_starts_with($evidence->file_type, 'image/'))
                            <img src="{{ route('lawyer.evidences.show', $evidence) }}" alt="دليل مرفق بالبلاغ رقم {{ $report->id }}" class="max-h-80 w-full bg-background object-contain" loading="lazy">
                        @endif
                        <div class="flex flex-wrap items-center gap-2 p-3 text-caption text-support">
                            <span>{{ $evidence->file_type }}</span>
                            <span>· {{ number_format($evidence->file_size) }} بايت</span>
                            <span>· رُفع في {{ $evidence->created_at->format('Y/m/d H:i') }}</span>
                            <a href="{{ route('lawyer.evidences.show', $evidence) }}" target="_blank" rel="noopener" class="ms-auto flex min-h-touch items-center text-small font-bold text-brand underline">فتح الدليل</a>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    <section class="mt-6 rounded-lg border border-border bg-surface p-4 shadow-soft" aria-labelledby="review-title">
        <h2 id="review-title" class="text-h2 font-bold leading-heading">تسجيل قرار المراجعة</h2>
        <p class="mt-1 text-small leading-reading text-support">يُحفظ القرار مع سببك ووقته باسمك في سجل المراجعة. لا يُعتمد بلاغ دون دليل واحد على الأقل، ولا يظهر تحذير إلا للبلاغ المعتمد النشط.</p>

        @if ($errors->any())
            <div class="mt-3 rounded-md border border-danger/30 bg-background p-3" role="alert">
                <ul class="list-disc ps-5 text-small text-danger">
                    @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('lawyer.reports.review', $report) }}" class="mt-4 space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label for="status" class="mb-1 block text-small font-bold">القرار</label>
                <select id="status" name="status" required class="min-h-touch w-full rounded-md border border-border bg-background px-3">
                    <option value="" disabled selected>اختر القرار بعد مراجعة الأدلة</option>
                    @foreach ($reviewOptions as $value => $label)
                        @continue($value === 'revoked' && $currentStatus !== 'approved')
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="decision_reason" class="mb-1 block text-small font-bold">سبب القرار</label>
                <textarea id="decision_reason" name="decision_reason" rows="4" required minlength="10" maxlength="2000"
                          class="w-full rounded-md border border-border bg-background px-3 py-2 leading-reading">{{ old('decision_reason') }}</textarea>
            </div>
            <div>
                <label for="warning_expires_at" class="mb-1 block text-small font-bold">انتهاء التحذير (اختياري، عند الاعتماد فقط)</label>
                <input id="warning_expires_at" name="warning_expires_at" type="datetime-local" value="{{ old('warning_expires_at') }}"
                       class="min-h-touch w-full rounded-md border border-border bg-background px-3">
            </div>
            <button type="submit" class="flex min-h-touch w-full items-center justify-center rounded-md bg-brand px-4 text-body font-bold text-surface hover:bg-primary-900 sm:w-auto">
                حفظ القرار
            </button>
        </form>
    </section>

    <section class="mt-6" aria-labelledby="review-log-title">
        <h2 id="review-log-title" class="text-h2 font-bold leading-heading">سجل القرارات</h2>
        @if ($report->reviewLogs->isEmpty())
            <p class="mt-3 rounded-md border border-border bg-surface p-4 text-support">لا قرارات مسجلة بعد.</p>
        @else
            <ol class="mt-3 space-y-3">
                @foreach ($report->reviewLogs as $log)
                    <li class="rounded-lg border border-border bg-surface p-4">
                        <p class="text-small font-bold">
                            {{ $statusLabels[$log->previous_status->value] ?? $log->previous_status->value }}
                            ← {{ $statusLabels[$log->new_status->value] ?? $log->new_status->value }}
                        </p>
                        <p class="mt-1 whitespace-pre-line text-body leading-reading">{{ $log->decision_reason }}</p>
                        <p class="mt-1 text-caption text-support">{{ $log->lawyer?->name }} · {{ $log->created_at->format('Y/m/d H:i') }}</p>
                    </li>
                @endforeach
            </ol>
        @endif
    </section>
@endsection
