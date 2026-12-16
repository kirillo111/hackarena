@php
    $links = [
        ['route' => 'home', 'label' => 'Головна', 'active' => request()->routeIs('home')],
        ['route' => 'items.index', 'label' => 'Каталог', 'active' => request()->routeIs('items.*')],
    ];

    if (auth()->check()) {
        $links[] = ['route' => 'dashboard', 'label' => 'Мій кабінет', 'active' => request()->routeIs('dashboard', 'applications.*')];
    }

    if (auth()->user()?->isAdmin()) {
        $links[] = ['route' => 'admin.dashboard', 'label' => 'Адмін-панель', 'active' => request()->routeIs('admin.*')];
    }
@endphp

<header class="sticky top-0 z-40 border-b border-line bg-void/85 backdrop-blur-md">
    <div class="shell flex h-16 items-center gap-8">
        <a href="{{ route('home') }}" class="text-fg" aria-label="HackArena — на головну"><x-logo /></a>

        <nav class="hidden h-full items-center gap-1 lg:flex" aria-label="Основне меню">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}" @if ($link['active']) aria-current="page" @endif
                   @class([
                       'relative flex h-full items-center gap-2 px-3 font-mono text-[11px] tracking-[0.12em] uppercase transition-colors',
                       'text-fg after:absolute after:inset-x-3 after:bottom-0 after:h-px after:bg-acid' => $link['active'],
                       'text-muted hover:text-fg' => ! $link['active'],
                   ])>{{ $link['label'] }}</a>
            @endforeach
        </nav>

        <div class="ml-auto hidden items-center gap-2 lg:flex">
            @auth
                <a href="{{ route('dashboard') }}" class="group flex items-center gap-3 border border-line py-1 pr-3 pl-1 transition-colors hover:border-line-3">
                    <span class="grid size-8 place-items-center bg-panel-3 font-mono text-[11px] font-bold text-acid">{{ auth()->user()->initials() }}</span>
                    <span class="leading-tight">
                        <span class="block max-w-44 truncate text-[13px] text-fg">{{ auth()->user()->name }}</span>
                        <span class="block font-mono text-[9.5px] tracking-[0.14em] text-muted uppercase">{{ auth()->user()->roleLabel() }}</span>
                    </span>
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-icon h-10 w-10" title="Вийти" aria-label="Вийти">
                        <x-icon name="logout" />
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost">Увійти</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Реєстрація</a>
            @endauth
        </div>

        <button type="button" class="btn btn-outline btn-icon ml-auto h-10 w-10 lg:hidden" data-menu-button aria-expanded="false" aria-controls="mobile-menu" aria-label="Меню">
            <x-icon name="menu" data-icon-open />
            <x-icon name="x" data-icon-close hidden />
        </button>
    </div>

    <div id="mobile-menu" class="border-t border-line bg-void lg:hidden" data-menu-panel hidden>
        <nav class="shell flex flex-col py-3" aria-label="Мобільне меню">
            @foreach ($links as $link)
                <a href="{{ route($link['route']) }}" @class([
                    'flex items-center justify-between border-b border-line/60 py-3.5 font-mono text-xs tracking-[0.12em] uppercase',
                    'text-acid' => $link['active'],
                    'text-fg-2' => ! $link['active'],
                ])>{{ $link['label'] }} <x-icon name="arrow-right" class="size-3.5" /></a>
            @endforeach

            <div class="flex gap-2 pt-4 pb-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="flex min-w-0 flex-1 items-center gap-3">
                        <span class="grid size-9 place-items-center bg-panel-3 font-mono text-xs font-bold text-acid">{{ auth()->user()->initials() }}</span>
                        <span class="min-w-0 leading-tight">
                            <span class="block truncate text-sm text-fg">{{ auth()->user()->name }}</span>
                            <span class="font-mono text-[10px] tracking-wider text-muted uppercase">{{ auth()->user()->roleLabel() }}</span>
                        </span>
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline"><x-icon name="logout" /> Вийти</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline flex-1">Увійти</a>
                    <a href="{{ route('register') }}" class="btn btn-primary flex-1">Реєстрація</a>
                @endauth
            </div>
        </nav>
    </div>
</header>
