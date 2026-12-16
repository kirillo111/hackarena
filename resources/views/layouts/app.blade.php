<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('description', 'HackArena — реєстрація на CTF-змагання, воркшопи й тренінги з кібербезпеки.')">
    <meta name="theme-color" content="#0a0b0d">
    <title>@hasSection('title')@yield('title') — @endif{{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-dvh flex-col">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:bg-acid focus:px-4 focus:py-2 focus:text-void">Перейти до змісту</a>

    @include('partials.nav')

    <main id="main" class="flex-1">
        @include('partials.flash')
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.confirm-dialog')
</body>
</html>
