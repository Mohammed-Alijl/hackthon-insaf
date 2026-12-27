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
<body class="citizen">
    <header class="mx-auto flex min-h-19 max-w-3xl items-center justify-between px-5">
        <a href="{{ route('home') }}" class="flex items-center gap-1 text-display font-extrabold text-brand"><x-mark />دِرع</a>
        <a href="{{ route('lawyer.login') }}" class="flex min-h-touch items-center gap-2 text-small font-bold text-brand">
            <i data-lucide="scale" class="size-5"></i> دخول المحامين
        </a>
    </header>
    @yield('content')
    <nav class="dock" aria-label="التنقل الرئيسي">
        <div class="mx-auto flex max-w-3xl">
            @foreach (['lookup'=>['search','التحقق'], 'report'=>['file-plus-2','تقديم بلاغ'], 'awareness'=>['book-open','نصائح الحماية']] as $id=>[$icon,$label])
                <a href="{{ request()->routeIs('home','lookup') ? '#'.$id : route('home').'#'.$id }}" data-tab="{{ $id }}">
                    <span><i data-lucide="{{ $icon }}"></i></span>{{ $label }}
                </a>
            @endforeach
        </div>
    </nav>
</body>
</html>
