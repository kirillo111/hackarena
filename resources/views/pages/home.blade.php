@extends('layouts.app')

@section('title', 'CTF, воркшопи й тренінги з кібербезпеки')

@php
    // Рядки для «термінала» в hero — з реальних даних бази
    $full = $ticker->first(fn ($item) => $item->isFull()) ?? $next;
    $lines = [['type' => 'cmd', 'text' => 'ha events --upcoming --limit 3']];

    foreach ($ticker->take(3) as $event) {
        $lines[] = ['type' => 'out', 'text' => $event->starts_at->format('d.m H:i').'  '.str_pad($event->category->code, 4).Str::limit($event->title, 30)];
    }

    if ($full) {
        $taken = $full->activeCount();
        $bar = str_repeat('■', (int) round($full->fillPercent() / 10)).str_repeat('·', 10 - (int) round($full->fillPercent() / 10));
        $lines[] = ['type' => 'cmd', 'text' => 'ha seats --event '.$full->id];
        $lines[] = ['type' => 'out', 'text' => '['.$bar.'] '.$taken.'/'.$full->capacity.($full->isFull() ? '  SOLD OUT' : '')];
    }

    if ($next) {
        $lines[] = ['type' => 'cmd', 'text' => 'ha register --event '.$next->id];
        $lines[] = ['type' => 'ok', 'text' => '✓ seat reserved · ticket HA-••••-•••• issued'];
    }
@endphp

@section('content')
    {{-- ============================== HERO ============================== --}}
    <section class="relative overflow-hidden border-b border-line">
        <div class="bg-dots pointer-events-none absolute inset-0 [mask-image:linear-gradient(to_bottom,black,transparent_85%)]"></div>

        <div class="shell relative grid gap-12 pt-14 pb-16 lg:grid-cols-12 lg:gap-10 lg:pt-20 lg:pb-24">
            <div class="lg:col-span-7">
                <p class="mono-label flex flex-wrap items-center gap-x-3 gap-y-1">
                    <span class="text-acid">[/] HackArena</span>
                    <span class="text-dim">—</span>
                    <span>Сезон {{ now()->month >= 9 ? now()->year.'/'.(now()->year + 1) : (now()->year - 1).'/'.now()->year }}</span>
                    <span class="text-dim">—</span>
                    <span>{{ $stats['events'] }} {{ trans_choice('plurals.events', $stats['events']) }} відкрито</span>
                </p>

                <h1 class="display mt-8 text-[44px] leading-[0.95] sm:text-[68px] xl:text-[84px]">
                    Тренуйся<br>
                    на реальних<br>
                    <span class="text-acid">атаках<span class="ml-2 inline-block h-[0.75em] w-[0.42em] translate-y-[0.06em] animate-blink bg-acid align-baseline"></span></span>
                </h1>

                <p class="mt-8 max-w-xl text-[17px] leading-relaxed text-fg-2">
                    CTF-змагання, воркшопи й тренінги з кібербезпеки в одному каталозі.
                    Реєстрація в один клік, чесний ліміт місць і електронний квиток з QR-кодом.
                </p>

                <div class="mt-9 flex flex-wrap gap-3">
                    <a href="{{ route('items.index') }}" class="btn btn-primary btn-lg">Відкрити каталог <x-icon name="arrow-right" /></a>
                    <a href="#how" class="btn btn-outline btn-lg">Як це працює</a>
                </div>

                @if ($next)
                    <a href="{{ route('items.show', $next) }}" class="group mt-12 flex max-w-xl items-stretch border border-line bg-panel/70 transition-colors hover:border-line-3">
                        <div class="flex flex-col justify-center border-r border-line px-5 py-4">
                            <span class="mono-label">Старт через</span>
                            <span class="mt-1.5 font-mono text-lg font-medium text-acid tabular" data-countdown="{{ $next->starts_at->toIso8601String() }}">
                                {{ (int) now()->diffInDays($next->starts_at) }} д {{ $next->starts_at->format('H:i') }}
                            </span>
                        </div>
                        <div class="min-w-0 flex-1 px-5 py-4">
                            <span class="mono-label" style="color: {{ $next->category->color }}">{{ $next->category->code }} · {{ $next->typeLabel() }}</span>
                            <span class="mt-1 block truncate text-fg transition-colors group-hover:text-acid">{{ $next->title }}</span>
                        </div>
                        <div class="hidden items-center px-5 text-muted transition-colors group-hover:text-acid sm:flex">
                            <x-icon name="arrow-up-right" class="size-5" />
                        </div>
                    </a>
                @endif
            </div>

            {{-- Термінал з «живими» даними --}}
            <div class="lg:col-span-5">
                <div class="corners relative overflow-hidden border border-line bg-panel">
                    <div class="flex items-center justify-between border-b border-line px-4 py-2.5">
                        <span class="font-mono text-[11px] text-muted">ha@arena:~</span>
                        <span class="flex items-center gap-2 font-mono text-[10px] tracking-[0.14em] text-acid uppercase">
                            <i class="size-1.5 animate-pulse bg-acid"></i> live
                        </span>
                    </div>

                    <div class="relative h-[300px] overflow-hidden px-4 py-4 font-mono text-[12px] leading-7 sm:text-[12.5px]">
                        <div class="pointer-events-none absolute inset-x-0 top-0 h-16 animate-scan bg-linear-to-b from-transparent via-acid/[0.04] to-transparent"></div>
                        <div data-typewriter data-lines="{{ json_encode($lines, JSON_UNESCAPED_UNICODE) }}">
                            @foreach ($lines as $line)
                                <div @class(['text-fg' => $line['type'] === 'cmd', 'text-acid' => $line['type'] === 'ok', 'text-muted' => $line['type'] === 'out'])>
                                    {{ $line['type'] === 'cmd' ? '$ ' : '' }}{{ $line['text'] }}
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <dl class="grid grid-cols-2 border-t border-line">
                        @foreach ([
                            ['Подій у каталозі', $stats['events']],
                            ['Напрямів', $stats['categories']],
                            ['Учасників', $stats['participants']],
                            ['Активних реєстрацій', $stats['applications']],
                        ] as $i => [$label, $value])
                            <div @class(['px-4 py-4', 'border-r border-line' => $i % 2 === 0, 'border-t border-line' => $i > 1])>
                                <dt class="mono-label">{{ $label }}</dt>
                                <dd class="mt-1 font-display text-2xl font-bold text-fg tabular">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- ============================ БІЖУЧИЙ РЯДОК ============================ --}}
    @if ($ticker->isNotEmpty())
        <div class="marquee overflow-hidden border-b border-line bg-panel/60 py-3" aria-hidden="true">
            <div class="marquee-track flex w-max animate-marquee">
                @foreach ([1, 2] as $copy)
                    @foreach ($ticker as $event)
                        <a href="{{ route('items.show', $event) }}" tabindex="-1" class="flex shrink-0 items-center gap-3 px-6 font-mono text-[11px] tracking-[0.08em] whitespace-nowrap text-muted uppercase transition-colors hover:text-fg">
                            <i class="size-1.5" style="background: {{ $event->category->color }}"></i>
                            <span class="text-fg-2 tabular">{{ $event->starts_at->format('d.m · H:i') }}</span>
                            <span style="color: {{ $event->category->color }}">{{ $event->category->code }}</span>
                            <span class="normal-case tracking-normal">{{ $event->title }}</span>
                            @if ($event->isFull())
                                <span class="text-flare">sold out</span>
                            @endif
                        </a>
                    @endforeach
                @endforeach
            </div>
        </div>
    @endif

    {{-- =============================== НАПРЯМИ =============================== --}}
    <section id="directions" class="shell pt-24">
        <x-section-head index="01" kicker="Напрями" title="Шість напрямів —<br>одна платформа" />

        <div class="mt-12 grid border-t border-l border-line sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($categories as $category)
                <a href="{{ route('items.index', ['category' => $category->slug]) }}"
                   class="reveal group relative flex min-h-64 flex-col justify-between overflow-hidden border-r border-b border-line p-6 transition-colors"
                   style="--cat: {{ $category->color }}">
                    <span class="absolute inset-0 -z-10 opacity-0 transition-opacity duration-300 group-hover:opacity-100" style="background: color-mix(in srgb, {{ $category->color }} 7%, transparent)"></span>
                    <span class="absolute inset-x-0 top-0 h-px origin-left scale-x-0 transition-transform duration-500 group-hover:scale-x-100" style="background: {{ $category->color }}"></span>

                    <div class="flex items-start justify-between">
                        <span class="mono-label">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="mono-label tabular">{{ $category->actual_items_count }} {{ trans_choice('plurals.events', $category->actual_items_count) }}</span>
                    </div>

                    <div class="text-outline font-display text-[64px] leading-none font-extrabold tracking-tight transition-all duration-300 group-hover:[-webkit-text-stroke-color:var(--cat)]">{{ $category->code }}</div>

                    <div>
                        <h3 class="flex items-center justify-between gap-3 text-lg font-medium text-fg">
                            {{ $category->name }}
                            <x-icon name="arrow-up-right" class="size-4 text-muted transition-colors group-hover:text-(--cat)" />
                        </h3>
                        <p class="mt-2 text-sm text-muted">{{ $category->description }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- =========================== НАЙБЛИЖЧІ ПОДІЇ =========================== --}}
    <section class="shell pt-24">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
            <x-section-head index="02" kicker="Найближчі події" title="Встигни зайняти місце" class="flex-1" />
            <a href="{{ route('items.index') }}" class="btn btn-outline shrink-0">Весь каталог <x-icon name="arrow-right" /></a>
        </div>

        @if ($featured->isEmpty())
            <x-empty title="Подій поки не заплановано" icon="calendar" class="mt-12">
                Нові CTF і воркшопи з'являться тут, щойно організатори їх опублікують.
            </x-empty>
        @else
            <div class="mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($featured as $item)
                    <div class="reveal h-full"><x-item-card :item="$item" /></div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- ============================ ЯК ЦЕ ПРАЦЮЄ ============================ --}}
    <section id="how" class="shell pt-24">
        <x-section-head index="03" kicker="Як це працює" title="Три кроки до<br>першого прапора" />

        <ol class="mt-12 grid gap-px border border-line bg-line md:grid-cols-3">
            @foreach ([
                ['search', 'Обери подію', 'Фільтруй за напрямом, типом, датою та наявністю вільних місць. Опис, рівень і формат — на сторінці події.'],
                ['ticket', 'Зареєструйся', 'Один клік — і місце закріплене за тобою. Ліміт перевіряється на сервері в транзакції, тож переповнення неможливе.'],
                ['qr', 'Покажи QR на вході', 'Електронний квиток з QR-кодом чекає в особистому кабінеті. Організатор перевіряє його за секунду.'],
            ] as $i => [$icon, $title, $text])
                <li class="reveal relative bg-void p-7">
                    <div class="flex items-center justify-between">
                        <span class="text-outline font-display text-5xl font-extrabold">0{{ $i + 1 }}</span>
                        <span class="grid size-10 place-items-center border border-line-2 text-acid"><x-icon :name="$icon" class="size-5" /></span>
                    </div>
                    <h3 class="mt-8 text-lg font-medium text-fg">{{ $title }}</h3>
                    <p class="mt-2 text-sm text-muted">{{ $text }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    {{-- ================================= CTA ================================= --}}
    <section class="shell pt-24">
        <div class="relative overflow-hidden bg-acid px-6 py-14 text-void sm:px-12 sm:py-16">
            <div class="bg-lines pointer-events-none absolute inset-0 opacity-60 mix-blend-multiply"></div>
            <div class="relative flex flex-col gap-10 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="font-mono text-[11px] font-medium tracking-[0.16em] uppercase">// ready_player_one?</p>
                    <h2 class="mt-4 font-display text-4xl leading-[0.95] font-extrabold tracking-tight text-void uppercase sm:text-6xl">Перший прапор<br>чекає на тебе</h2>
                </div>
                <div class="flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-lg border-void bg-void text-acid hover:bg-panel-3">Мій кабінет <x-icon name="arrow-right" /></a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-lg border-void bg-void text-acid hover:bg-panel-3">Створити акаунт <x-icon name="arrow-right" /></a>
                        <a href="{{ route('login') }}" class="btn btn-lg border-void/30 text-void hover:border-void">Увійти</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
@endsection
