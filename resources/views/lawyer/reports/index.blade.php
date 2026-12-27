@extends('lawyer.layout')

@section('title', 'البلاغات')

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
        $categories = config('dir3.categories', []);
        $platforms = config('dir3.platforms', []);
    @endphp

    <div class="flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-h1 font-extrabold leading-heading text-brand">البلاغات الواردة</h1>
            <p class="mt-1 text-small text-support">بيانات خاصة بالمحامين المخوّلين. لا تُنشر هذه البلاغات ولا أدلّتها علنًا.</p>
        </div>
        <dl class="flex gap-2 text-center">
            <div class="rounded-md border border-border bg-surface px-3 py-2">
                <dt class="text-caption text-support">بانتظار المراجعة</dt>
                <dd class="text-h3 font-extrabold">{{ $counts['pending'] }}</dd>
            </div>
            <div class="rounded-md border border-border bg-surface px-3 py-2">
                <dt class="text-caption text-support">بلاغات نشطة</dt>
                <dd class="text-h3 font-extrabold text-brand">{{ $counts['approved'] }}</dd>
            </div>
            <div class="rounded-md border border-border bg-surface px-3 py-2">
                <dt class="text-caption text-support">المجموع</dt>
                <dd class="text-h3 font-extrabold">{{ $counts['total'] }}</dd>
            </div>
        </dl>
    </div>

    <form method="GET" action="{{ route('lawyer.reports.index') }}" class="mt-5 flex flex-wrap items-end gap-3">
        <div>
            <label for="status" class="mb-1 block text-small font-bold">تصفية حسب الحالة</label>
            <select id="status" name="status" class="min-h-touch rounded-md border border-border bg-surface px-3">
                <option value="">كل الحالات</option>
                @foreach ($statusLabels as $value => $label)
                    <option value="{{ $value }}" @selected($activeStatus === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="flex min-h-touch items-center rounded-md bg-brand px-4 text-small font-bold text-surface hover:bg-primary-900">عرض</button>
        @if ($activeStatus)
            <a href="{{ route('lawyer.reports.index') }}" class="flex min-h-touch items-center px-2 text-small font-bold text-brand underline">إلغاء التصفية</a>
        @endif
    </form>

    @if ($reports->isEmpty())
        <p class="mt-6 rounded-md border border-border bg-surface p-4 text-body text-support">لا توجد بلاغات مطابقة حاليًا.</p>
    @else
        <ul class="mt-5 space-y-3">
            @foreach ($reports as $report)
                <li class="rounded-lg border border-border bg-surface p-4 shadow-soft">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-pill bg-background px-3 py-1 text-caption font-bold text-brand">{{ $statusLabels[$report->status->value] ?? $report->status->value }}
                            @if ($report->status === \App\Enums\ReportStatus::Approved)
                                · {{ $report->warning_expires_at?->isPast() ? 'انتهى التحذير' : 'تحذير نشط' }}
                            @endif</span>
                        <span class="text-caption text-support">وصل في {{ $report->created_at->format('Y/m/d H:i') }}</span>
                        @if ($report->incident_date)
                            <span class="text-caption text-support">· تاريخ الحادثة {{ $report->incident_date->format('Y/m/d') }}</span>
                        @endif
                    </div>
                    <h2 class="mt-2 text-h3 font-bold leading-heading">
                        <a href="{{ route('lawyer.reports.show', $report) }}" class="text-brand underline decoration-2 underline-offset-4">
                            {{ $categories[$report->category] ?? $report->category }} عبر {{ $platforms[$report->platform] ?? $report->platform }}
                        </a>
                    </h2>
                    <p class="mt-1 text-small leading-reading text-support">
                        الرقم المُبلَّغ عنه: <span dir="ltr" class="font-bold text-ink">{{ $report->phoneNumber?->phone_encrypted }}</span>
                        · الأدلة: {{ $report->evidences_count }}
                        @if ($report->reviewer) · آخر مراجع: {{ $report->reviewer->name }} @endif
                    </p>
                </li>
            @endforeach
        </ul>

        <nav class="mt-6" aria-label="ترقيم الصفحات">{{ $reports->links() }}</nav>
    @endif
@endsection
