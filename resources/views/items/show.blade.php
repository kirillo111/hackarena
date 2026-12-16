@extends('layouts.app')

@section('title', $item->title)
@section('description', Str::limit(preg_replace('/\s+/u', ' ', $item->description), 155))

@php
    $color = $item->category->color;
    $free = $item->freeSeats();
    $backPath = '/'.request()->path();
    $spec = [
        ['Напрям', $item->category->name],
        ['Тип', $item->typeLabel()],
        ['Рівень', $item->levelLabel()],
        ['Формат', $item->formatLabel()],
        ['Місце', $item->location ?: '—'],
        ['Початок', $item->starts_at->translatedFormat('j F Y, H:i')],
        ['Завершення', $item->ends_at?->translatedFormat('j F Y, H:i') ?? '—'],
        ['Місткість', $item->capacity.' '.trans_choice('plurals.seats', $item->capacity)],
    ];
@endphp

@section('content')
    <div class="shell pt-8">
        <nav class="flex items-center justify-between gap-4" aria-label="Навігація">
            <a href="{{ route('items.index') }}" class="mono-label flex items-center gap-2 transition-colors hover:text-fg">
                <x-icon name="arrow-left" class="size-3.5" /> Каталог
            </a>
            @if (auth()->user()?->isAdmin())
                <a href="{{ route('admin.items.edit', $item) }}" class="btn btn-outline btn-sm"><x-icon name="pencil" class="size-3.5" /> Редагувати</a>
            @endif
        </nav>

        @unless ($item->isPublished())
            <div class="mt-6 flex items-center gap-3 border border-warn/35 bg-warn/5 px-4 py-3 text-sm text-fg">
                <span class="font-mono text-[10.5px] font-bold tracking-[0.16em] text-warn">[{{ Str::upper($item->statusLabel()) }}]</span>
                Подія не відображається в каталозі.
            </div>
        @endunless

        <x-cover :item="$item" size="hero" class="mt-6 border border-line" />
    </div>

    <div class="shell mt-10 grid gap-10 lg:grid-cols-12 lg:gap-12">
        <article class="lg:col-span-8">
            <div class="flex flex-wrap gap-1.5">
                <span class="tag" style="color: {{ $color }}; border-color: color-mix(in srgb, {{ $color }} 40%, transparent)">{{ $item->category->name }}</span>
                <span class="tag">{{ $item->typeLabel() }}</span>
                <span class="tag">{{ $item->levelLabel() }}</span>
                <span class="tag">{{ $item->formatLabel() }}</span>
            </div>

            <h1 class="mt-6 font-display text-3xl leading-[1.1] font-bold tracking-tight text-fg sm:text-[44px]">{{ $item->title }}</h1>

            <dl class="mt-10 grid border-t border-l border-line sm:grid-cols-2">
                @foreach ($spec as [$label, $value])
                    <div class="flex items-baseline justify-between gap-6 border-r border-b border-line px-4 py-3">
                        <dt class="mono-label shrink-0">{{ $label }}</dt>
                        <dd class="text-right text-sm text-fg">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>

            <div class="mt-10">
                <p class="mono-label text-acid">// Про подію</p>
                <div class="mt-5 space-y-4 text-[16px] leading-relaxed text-fg-2">
                    @foreach (preg_split('/\R{2,}/u', trim($item->description)) as $paragraph)
                        <p>{!! nl2br(e($paragraph)) !!}</p>
                    @endforeach
                </div>
            </div>
        </article>

        {{-- Панель реєстрації --}}
        <aside class="lg:col-span-4">
            <div class="corners sticky top-24 border border-line bg-panel" style="--corner-color: {{ $state === 'full' ? 'var(--color-flare)' : 'var(--color-acid)' }}">
                <div class="border-b border-line px-6 py-5">
                    <p class="mono-label">До старту</p>
                    @if ($item->hasStarted())
                        <p class="mt-2 font-mono text-2xl text-fg-2">{{ $item->hasEnded() ? 'Подія завершилась' : 'Подія триває' }}</p>
                    @else
                        <p class="mt-2 font-mono text-[28px] leading-none font-medium text-acid tabular" data-countdown="{{ $item->starts_at->toIso8601String() }}">
                            {{ (int) now()->diffInDays($item->starts_at) }} д
                        </p>
                    @endif
                    <p class="mt-3 flex items-center gap-2 text-sm text-muted">
                        <x-icon name="calendar" class="size-3.5" /> {{ $item->starts_at->translatedFormat('l, j F · H:i') }}
                    </p>
                </div>

                <div class="border-b border-line px-6 py-5">
                    <div class="mb-3 flex items-baseline justify-between">
                        <span class="mono-label">Вільно</span>
                        <span class="font-mono text-sm text-fg tabular"><span @class(['text-flare' => $free === 0])>{{ $free }}</span> з {{ $item->capacity }}</span>
                    </div>
                    <x-seats :item="$item" />
                    <p class="mt-3 text-xs text-muted">Зареєстровано: {{ $item->activeCount() }} {{ trans_choice('plurals.participants', $item->activeCount()) }}</p>
                </div>

                <div class="px-6 py-6">
                    @switch($state)
                        @case('registered')
                            <div class="border border-acid/40 bg-acid/5 p-4">
                                <p class="flex items-center gap-2 text-sm font-medium text-acid"><x-icon name="check" /> Ви зареєстровані</p>
                                <p class="mono-label mt-3">Код квитка</p>
                                <p class="mt-1 font-mono text-lg font-medium tracking-wider text-fg">{{ $application->ticket_code }}</p>
                            </div>
                            <a href="{{ route('applications.ticket', $application) }}" class="btn btn-primary mt-4 w-full"><x-icon name="qr" /> Відкрити квиток з QR-кодом</a>
                            @unless ($item->hasStarted())
                                <form method="POST" action="{{ route('applications.destroy', $item) }}" class="mt-2"
                                      data-confirm="Місце звільниться, і його зможе зайняти інший учасник. Повторно зареєструватися можна, поки є вільні місця."
                                      data-confirm-title="Скасувати заявку на «{{ $item->title }}»?" data-confirm-button="Скасувати заявку">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-ghost w-full text-muted">Скасувати заявку</button>
                                </form>
                            @endunless
                            @break

                        @case('open')
                        @case('reapply')
                            @if ($state === 'reapply')
                                <p class="mb-4 text-sm text-muted">Ви скасовували заявку на цю подію. Можна зареєструватися знову — квиток залишиться тим самим.</p>
                            @endif
                            <form method="POST" action="{{ route('applications.store', $item) }}">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-lg w-full">
                                    {{ $state === 'reapply' ? 'Зареєструватися знову' : 'Зареєструватися' }} <x-icon name="arrow-right" />
                                </button>
                            </form>
                            <p class="mt-3 text-center text-xs text-muted">Скасувати реєстрацію можна до початку події.</p>
                            @break

                        @case('guest')
                            <a href="{{ route('login', ['back' => $backPath]) }}" class="btn btn-primary btn-lg w-full">Зареєструватися <x-icon name="arrow-right" /></a>
                            <p class="mt-3 text-center text-xs text-muted">
                                Потрібен вхід. Немає акаунта?
                                <a href="{{ route('register', ['back' => $backPath]) }}" class="link">Створити</a>
                            </p>
                            @break

                        @case('full')
                            <div class="border border-flare/40 bg-flare/5 p-4">
                                <p class="flex items-center gap-2 text-sm font-medium text-flare"><x-icon name="alert" /> Місць немає</p>
                                <p class="mt-2 text-sm text-muted">Усі {{ $item->capacity }} {{ trans_choice('plurals.seats', $item->capacity) }} зайнято. Якщо хтось скасує заявку, місце звільниться.</p>
                            </div>
                            @break

                        @default
                            <div class="border border-line-2 p-4">
                                <p class="flex items-center gap-2 text-sm font-medium text-fg"><x-icon name="info" /> Реєстрацію завершено</p>
                                <p class="mt-2 text-sm text-muted">
                                    {{ $item->hasStarted() ? 'Подія вже розпочалася.' : 'Реєстрація на цю подію недоступна.' }}
                                </p>
                            </div>
                    @endswitch
                </div>
            </div>
        </aside>
    </div>

    @if ($related->isNotEmpty())
        <section class="shell pt-24">
            <x-section-head kicker="Ще в напрямі «{{ $item->category->name }}»" />
            <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($related as $relatedItem)
                    <x-item-card :item="$relatedItem" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
