@extends('layouts.app')

@section('title', 'تم استلام البلاغ')

@section('content')
    <main class="mx-auto w-full max-w-3xl px-4 py-10">
        <section class="rounded-lg border border-border bg-surface p-6 text-center shadow-soft" aria-labelledby="receipt-title">
            <x-mark />
            <h1 id="receipt-title" class="mt-3 text-h1 font-extrabold leading-heading text-brand">تم استلام بلاغك بأمان</h1>
            <p class="mx-auto mt-2 max-w-prose text-body leading-reading text-support">
                وصل بلاغك وأدلّته إلى المحامين المخوّلين، وسيُراجَع قبل اتخاذ أي قرار.
                لا يعني الاستلام أن التحذير قد فُعِّل عن الرقم المُبلَّغ عنه.
            </p>
            <div class="mx-auto mt-5 max-w-md rounded-md bg-background p-4">
                <p class="text-caption font-bold text-support">احتفظ برمز المرجع هذا — يظهر مرة واحدة فقط هنا</p>
                <p dir="ltr" class="mt-1 break-all font-mono text-small font-bold text-ink">{{ $reference }}</p>
            </div>
            <a href="{{ route('home') }}" class="mx-auto mt-6 flex min-h-touch w-full max-w-xs items-center justify-center rounded-md bg-brand px-4 text-body font-bold text-white hover:bg-primary-900">
                العودة إلى الصفحة الرئيسية
            </a>
        </section>
    </main>
@endsection
