@extends('layouts.app')

@section('title', 'Каталог подій')

@php
    $hasFilters = count($activeFilters) > 0 || $filters['sort'] !== 'soon';
    $invalid = fn (string $field) => $filterErrors->has($field);
@endphp

@section('content')
    <section class="border-b border-line">
        <div class="shell pt-12 pb-10">
            <p class="mono-label text-acid">// Каталог</p>
            <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <h1 class="display text-4xl sm:text-6xl">Події</h1>
                <p class="font-mono text-xs text-muted tabular">
                    <span class="text-fg">{{ $items->total() }}</span> {{ trans_choice('plurals.events', $items->total()) }} у видачі
                </p>
            </div>

            {{-- Форма пошуку та фільтрів. Без JS працює як звичайна GET-форма --}}
            <form method="GET" action="{{ route('items.index') }}" class="mt-10" data-filters data-no-lock role="search">
                <div class="grid gap-px border border-line bg-line lg:grid-cols-12">
                    <label class="relative bg-panel lg:col-span-4">
                        <span class="sr-only">Пошук за назвою</span>
                        <x-icon name="search" class="pointer-events-none absolute top-1/2 left-4 -translate-y-1/2 text-muted" />
                        <input type="search" name="q" value="{{ request('q') }}" maxlength="100" placeholder="Пошук за назвою…"
                               @class(['input h-14 border-0 bg-transparent pl-11', 'input-error' => $invalid('q')])>
                    </label>

                    <label class="bg-panel lg:col-span-2">
                        <span class="sr-only">Напрям</span>
                        <select name="category" @class(['input h-14 border-0 bg-transparent', 'input-error border' => $invalid('category')])>
                            <option value="">Усі напрями</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}" @selected(($filters['category'] ?? null) === $category->slug)>{{ $category->name }} ({{ $category->actual_items_count }})</option>
                            @endforeach
                        </select>
                    </label>

                    <label class="bg-panel lg:col-span-2">
                        <span class="sr-only">Тип події</span>
                        <select name="type" @class(['input h-14 border-0 bg-transparent', 'input-error border' => $invalid('type')])>
                            <option value="">Усі типи</option>
                            @foreach (config('hackarena.types') as $value => $label)
                                <option value="{{ $value }}" @selected(($filters['type'] ?? null) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>

                    <div class="grid grid-cols-2 gap-px bg-line lg:col-span-4">
                        <label class="relative bg-panel">
                            <span class="mono-label pointer-events-none absolute top-2 left-3.5 text-[9px]">Дата від</span>
                            <input type="date" name="date_from" value="{{ request('date_from') }}"
                                   @class(['input h-14 border-0 bg-transparent pt-4', 'input-error border' => $invalid('date_from')])>
                        </label>
                        <label class="relative bg-panel">
                            <span class="mono-label pointer-events-none absolute top-2 left-3.5 text-[9px]">Дата до</span>
                            <input type="date" name="date_to" value="{{ request('date_to') }}"
                                   @class(['input h-14 border-0 bg-transparent pt-4', 'input-error border' => $invalid('date_to')])>
                        </label>
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap items-center gap-x-6 gap-y-3">
                    <label class="flex cursor-pointer items-center gap-2.5 text-sm text-fg-2">
                        <input type="checkbox" name="free" value="1" class="checkbox" @checked($filters['free'] ?? false)>
                        Є вільні місця
                    </label>

                    <label class="flex items-center gap-2.5">
                        <x-icon name="sort" class="text-muted" />
                        <span class="sr-only">Сортування</span>
                        <select name="sort" class="input h-9 w-auto border-line bg-transparent py-0 font-mono text-[11px] tracking-wider uppercase">
                            @foreach (config('hackarena.sorts') as $value => $label)
                                <option value="{{ $value }}" @selected($filters['sort'] === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>

                    <div class="ml-auto flex gap-2">
                        @if ($hasFilters)
                            <a href="{{ route('items.index') }}" class="btn btn-ghost"><x-icon name="x" class="size-3.5" /> Скинути</a>
                        @endif
                        <button type="submit" class="btn btn-primary">Знайти</button>
                    </div>
                </div>

                @if ($filterErrors->isNotEmpty())
                    <div class="mt-4 flex items-start gap-3 border border-warn/35 bg-warn/5 px-4 py-3 text-sm" role="alert">
                        <span class="font-mono text-[10.5px] font-bold tracking-[0.16em] text-warn">[WARN]</span>
                        <div>
                            <p class="text-fg">Деякі умови не застосовано:</p>
                            <ul class="mt-1 list-inside list-disc text-muted">
                                @foreach ($filterErrors->all() as $message)
                                    <li>{{ $message }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @if ($activeFilters)
                    <div class="mt-5 flex flex-wrap items-center gap-2">
                        <span class="mono-label mr-1">Фільтри:</span>
                        @foreach ($activeFilters as $chip)
                            <a href="{{ $chip['url'] }}#results" class="tag group h-7 border-acid/40 text-acid hover:bg-acid hover:text-void" title="Прибрати фільтр">
                                {{ $chip['label'] }} <x-icon name="x" class="size-3" />
                            </a>
                        @endforeach
                    </div>
                @endif
            </form>
        </div>
    </section>

    <section id="results" class="shell scroll-mt-20 pt-10">
        <p class="mono-label mb-6">Знайдено: <span class="text-fg">{{ $items->total() }}</span> {{ trans_choice('plurals.events', $items->total()) }}</p>

        @if ($items->isEmpty())
            <x-empty title="Нічого не знайдено" icon="search">
                Спробуйте змінити умови пошуку або скинути фільтри.
                <x-slot:actions>
                    <a href="{{ route('items.index') }}" class="btn btn-outline">Скинути фільтри</a>
                </x-slot:actions>
            </x-empty>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($items as $item)
                    <x-item-card :item="$item" />
                @endforeach
            </div>

            <div class="mt-12 border-t border-line pt-6">
                {{ $items->fragment('results')->links() }}
            </div>
        @endif
    </section>
@endsection
