<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#F5FAF9">
    <title>@yield('title', config('app.name'))</title>
    <link rel="manifest" href="/manifest.webmanifest">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="pb-20">
    @yield('content')

    <nav class="fixed inset-x-0 bottom-0 z-10 border-t border-border bg-surface pb-[env(safe-area-inset-bottom)] shadow-soft" aria-label="التنقل الرئيسي">
        <div class="mx-auto flex w-full max-w-3xl px-2">
            <a href="{{ route('home') }}" aria-current="page" class="flex min-h-touch flex-1 items-center justify-center text-small font-bold text-brand">الرئيسية</a>
            <a href="{{ url('/#lookup') }}" class="flex min-h-touch flex-1 items-center justify-center text-small font-bold text-support">التحقق</a>
            <a href="{{ url('/#report') }}" class="flex min-h-touch flex-1 items-center justify-center text-small font-bold text-support">الإبلاغ</a>
            <a href="{{ url('/#awareness') }}" class="flex min-h-touch flex-1 items-center justify-center text-small font-bold text-support">نصائح</a>
        </div>
    </nav>
</body>
</html>
