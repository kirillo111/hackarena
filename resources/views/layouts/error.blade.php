{{-- Окремий легкий макет для сторінок помилок: без запитів до БД, тож працює навіть при 500/503 --}}
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('code') · @yield('title') — HackArena</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @fonts
    @vite(['resources/css/app.css'])
</head>
<body class="flex min-h-dvh flex-col">
    <header class="border-b border-line">
        <div class="shell flex h-16 items-center"><a href="/" class="text-fg"><x-logo /></a></div>
    </header>

    <main class="bg-dots flex flex-1 items-center">
        <div class="shell py-16">
            <p class="mono-label text-acid">// ERR::@yield('slug')</p>
            <p class="glitch mt-6 font-display text-[120px] leading-none font-extrabold tracking-tighter text-fg sm:text-[200px]" data-text="@yield('code')">@yield('code')</p>
            <h1 class="mt-6 font-display text-2xl font-bold text-fg sm:text-4xl">@yield('title')</h1>
            <p class="mt-4 max-w-xl text-fg-2">@yield('message')</p>
            <p class="mt-6 font-mono text-xs text-muted">$ curl -I {{ request()->getRequestUri() }} <span class="text-danger">→ HTTP @yield('code')</span></p>
            <div class="mt-10 flex flex-wrap gap-3">
                @hasSection('actions')
                    @yield('actions')
                @else
                    <a href="/items" class="btn btn-primary">До каталогу</a>
                    <a href="/" class="btn btn-outline">На головну</a>
                @endif
            </div>
        </div>
    </main>
</body>
</html>
