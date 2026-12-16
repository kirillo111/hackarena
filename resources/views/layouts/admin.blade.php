<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <meta name="theme-color" content="#0a0b0d">
    <title>@yield('title', 'Адмін-панель') — {{ config('app.name') }} Admin</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('partials.demo-banner')
@php
    $nav = [
        ['admin.dashboard', 'admin.dashboard', 'Огляд', 'grid'],
        ['admin.items.index', 'admin.items.*', 'Події', 'layers'],
        ['admin.statistics', 'admin.statistics', 'Статистика', 'chart'],
        ['admin.users.index', 'admin.users.*', 'Користувачі', 'users'],
        ['admin.tickets.index', 'admin.tickets.*', 'Перевірка квитків', 'scan'],
    ];
@endphp

<div class="lg:grid lg:min-h-dvh lg:grid-cols-[248px_1fr]">
    {{-- Бічне меню --}}
    <aside class="sticky top-0 z-40 border-b border-line bg-panel lg:h-dvh lg:border-r lg:border-b-0">
        <div class="flex h-16 items-center justify-between gap-4 px-5 lg:border-b lg:border-line">
            <a href="{{ route('admin.dashboard') }}" class="text-fg"><x-logo /></a>
            <span class="tag hidden border-acid/40 text-acid lg:inline-flex">admin</span>
            <button type="button" class="btn btn-outline btn-icon h-10 w-10 lg:hidden" data-menu-button aria-expanded="false" aria-controls="admin-menu" aria-label="Меню">
                <x-icon name="menu" data-icon-open />
                <x-icon name="x" data-icon-close hidden />
            </button>
        </div>

        <div id="admin-menu" class="max-lg:hidden lg:flex lg:h-[calc(100dvh-4rem)] lg:flex-col" data-menu-panel data-menu-toggle-class="max-lg:hidden">
            <nav class="flex flex-col gap-0.5 p-3" aria-label="Адмін-меню">
                @foreach ($nav as $index => [$route, $pattern, $label, $icon])
                    @php($active = request()->routeIs($pattern))
                    <a href="{{ route($route) }}" @if ($active) aria-current="page" @endif @class([
                        'group flex items-center gap-3 px-3 py-2.5 text-sm transition-colors',
                        'bg-panel-3 text-fg' => $active,
                        'text-fg-2 hover:bg-panel-2 hover:text-fg' => ! $active,
                    ])>
                        <span @class(['font-mono text-[10px]', 'text-acid' => $active, 'text-dim' => ! $active])>0{{ $index + 1 }}</span>
                        <x-icon :name="$icon" @class(['text-acid' => $active, 'text-muted group-hover:text-fg' => ! $active]) />
                        {{ $label }}
                    </a>
                @endforeach
            </nav>

            <div class="mt-auto border-t border-line p-3">
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 text-sm text-fg-2 transition-colors hover:bg-panel-2 hover:text-fg">
                    <x-icon name="external" class="text-muted" /> Відкрити сайт
                </a>
                <div class="mt-2 flex items-center gap-3 border-t border-line px-3 pt-4">
                    <span class="grid size-9 shrink-0 place-items-center bg-panel-3 font-mono text-xs font-bold text-acid">{{ auth()->user()->initials() }}</span>
                    <div class="min-w-0 flex-1 leading-tight">
                        <p class="truncate text-sm text-fg">{{ auth()->user()->name }}</p>
                        <p class="font-mono text-[9.5px] tracking-[0.14em] text-muted uppercase">{{ auth()->user()->roleLabel() }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-ghost btn-icon btn-sm" title="Вийти" aria-label="Вийти"><x-icon name="logout" /></button>
                    </form>
                </div>
            </div>
        </div>
    </aside>

    <main id="main" class="min-w-0 pb-20">
        @include('partials.flash')
        <div class="px-5 pt-8 sm:px-8 lg:px-10">
            @yield('content')
        </div>
    </main>
</div>

@include('partials.confirm-dialog')
</body>
</html>
