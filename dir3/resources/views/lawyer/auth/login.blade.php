@extends('lawyer.layout')

@section('title', 'تسجيل دخول المحامي')

@section('content')
    <section class="mx-auto max-w-md rounded-lg border border-border bg-surface p-5 shadow-soft">
        <h1 class="text-h1 font-extrabold leading-heading text-brand">دخول المحامين</h1>
        <p class="mt-2 text-small leading-reading text-support">هذه اللوحة مخصصة للمحامين المخوّلين فقط. لا يوجد تسجيل حساب جديد من هنا.</p>

        @if ($errors->any())
            <div class="mt-4 rounded-md border border-danger/30 bg-background p-3" role="alert">
                <ul class="list-disc ps-5 text-small text-danger">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('lawyer.login.store') }}" class="mt-5 space-y-4">
            @csrf
            <div>
                <label for="email" class="mb-1 block text-small font-bold">البريد الإلكتروني</label>
                <input id="email" name="email" type="email" dir="ltr" autocomplete="username" required
                       value="{{ old('email') }}"
                       class="min-h-touch w-full rounded-md border border-border bg-background px-3 text-left">
            </div>
            <div>
                <label for="password" class="mb-1 block text-small font-bold">كلمة المرور</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required
                       class="min-h-touch w-full rounded-md border border-border bg-background px-3">
            </div>
            <label class="flex min-h-touch items-center gap-2 text-small">
                <input type="checkbox" name="remember" value="1" class="size-5 accent-primary-800">
                تذكّرني على هذا الجهاز
            </label>
            <button type="submit" class="flex min-h-touch w-full items-center justify-center rounded-md bg-brand px-4 text-body font-bold text-surface hover:bg-primary-900">
                تسجيل الدخول
            </button>
        </form>
    </section>
@endsection
