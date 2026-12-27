<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#115E59">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'لوحة المحامي') · دِرع</title>
    @vite(['resources/css/app.css'])
</head>
<body class="min-h-screen bg-background text-ink">
    <header class="border-b border-border bg-surface">
        <div class="mx-auto flex min-h-touch w-full max-w-5xl items-center gap-3 px-4">
            <a href="{{ route('lawyer.reports.index') }}" class="flex items-center gap-2 py-2 text-brand" aria-label="دِرع — لوحة المحامي">
                <x-mark />
                <span class="text-h2 font-extrabold leading-heading">دِرع</span>
            </a>
            <span class="text-small text-support">لوحة مراجعة المحامين</span>
            @auth
                <div class="ms-auto flex items-center gap-3">
                    <span class="hidden text-small text-support sm:inline">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('lawyer.logout') }}">
                        @csrf
                        <button type="submit" class="flex min-h-touch items-center rounded-md px-3 text-small font-bold text-brand hover:bg-background">تسجيل الخروج</button>
                    </form>
                </div>
            @endauth
        </div>
    </header>

    <main class="mx-auto w-full max-w-5xl px-4 py-6">
        @if (session('success'))
            <p class="mb-4 rounded-md border border-success/30 bg-surface p-3 text-small font-bold text-success" role="status">{{ session('success') }}</p>
        @endif
        @yield('content')
    </main>
</body>
</html>
