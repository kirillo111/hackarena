@extends('layouts.admin')

@section('title', 'Статистика')

@php
    $maxTop = max(1, (int) $top->max('active_applications_count'));
    $maxCategory = max(1, (int) $byCategory->max('total'));
    $maxWeek = max(1, (int) $weekly->max('total'));
    $weeklyTotal = $weekly->sum('total');
    // «Красиві» поділки шкали (1, 2, 5, 10, 20, 50…) — приблизно 4 лінії сітки
    $raw = $maxWeek / 4;
    $magnitude = 10 ** floor(log10(max(1, $raw)));
    $residual = $raw / $magnitude;
    $step = (int) max(1, $magnitude * ($residual > 5 ? 10 : ($residual > 2 ? 5 : ($residual > 1 ? 2 : 1))));
    $axisMax = (int) (ceil($maxWeek / $step) * $step);
    $ticks = range(0, $axisMax, $step);
@endphp

@section('content')
    <x-admin.page-head kicker="Статистика" title="Цифри платформи">
        <x-slot:meta>Дані рахуються наживо з бази даних.</x-slot:meta>
    </x-admin.page-head>

    <div class="mt-8 grid grid-cols-2 gap-4 xl:grid-cols-4">
        <x-admin.stat label="Усього подій" :value="$totals['items']" icon="layers" />
        <x-admin.stat label="Опубліковано" :value="$totals['published']" tone="text-acid" icon="flag" />
        <x-admin.stat label="Користувачів" :value="$totals['users']" icon="users" />
        <x-admin.stat label="Активних заявок" :value="$totals['active']" :hint="'Скасовано: '.$totals['cancelled']" icon="ticket" />
    </div>

    {{-- Топ-5 подій --}}
    <section class="mt-6 border border-line bg-panel">
        <div class="border-b border-line px-5 py-4">
            <h2 class="mono-label text-fg">Топ-5 подій за кількістю активних заявок</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="table-base table-stack">
                <thead><tr><th class="w-12">#</th><th>Подія</th><th>Дата</th><th class="w-[40%]">Активні заявки</th></tr></thead>
                <tbody>
                    @foreach ($top as $item)
                        <tr>
                            <td data-label="#" class="font-display text-lg font-bold text-dim tabular">{{ $loop->iteration }}</td>
                            <td data-label="Подія">
                                <div class="text-left">
                                    <a href="{{ route('admin.items.show', $item) }}" class="text-fg hover:text-acid">{{ $item->title }}</a>
                                    <p class="mono-label mt-0.5" style="color: {{ $item->category->color }}">{{ $item->category->code }} · {{ $item->statusLabel() }}</p>
                                </div>
                            </td>
                            <td data-label="Дата" class="whitespace-nowrap text-muted tabular">{{ $item->starts_at->format('d.m.Y') }}</td>
                            <td data-label="Активні заявки">
                                <div class="flex min-w-40 items-center gap-3">
                                    <div class="h-2 flex-1 bg-line"><div class="h-full bg-acid" style="width: {{ round($item->active_applications_count / $maxTop * 100, 1) }}%"></div></div>
                                    <span class="w-20 text-right font-mono text-xs text-fg tabular">{{ $item->active_applications_count }}<span class="text-muted">/{{ $item->capacity }}</span></span>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        {{-- Активні заявки за напрямами: горизонтальні смуги в кольорах напрямів --}}
        <section class="border border-line bg-panel">
            <div class="flex items-center justify-between gap-3 border-b border-line px-5 py-4">
                <h2 class="mono-label text-fg">Активні заявки за напрямами</h2>
                <button type="button" class="mono-label hover:text-acid" data-toggle="#table-categories" aria-expanded="false">Показати таблицею</button>
            </div>
            <div class="space-y-4 p-5" role="img" aria-label="Діаграма активних заявок за напрямами">
                @foreach ($byCategory as $row)
                    <div>
                        <div class="mb-1.5 flex items-baseline justify-between gap-3 text-sm">
                            <span class="flex items-center gap-2 text-fg-2"><i class="size-2" style="background: {{ $row['category']->color }}"></i>{{ $row['category']->name }}</span>
                            <span class="font-mono text-xs text-fg tabular">{{ $row['total'] }}</span>
                        </div>
                        <div class="h-2.5 bg-line">
                            <div class="h-full transition-all" style="width: {{ round($row['total'] / $maxCategory * 100, 1) }}%; background: {{ $row['category']->color }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
            <table id="table-categories" class="table-base border-t border-line" hidden>
                <thead><tr><th>Напрям</th><th class="text-right">Активні заявки</th></tr></thead>
                <tbody>
                    @foreach ($byCategory as $row)
                        <tr><td>{{ $row['category']->name }}</td><td class="text-right font-mono tabular">{{ $row['total'] }}</td></tr>
                    @endforeach
                    <tr><td class="text-fg">Разом</td><td class="text-right font-mono text-fg tabular">{{ $byCategory->sum('total') }}</td></tr>
                </tbody>
            </table>
        </section>

        {{-- Подано заявок за тижнями: стовпчики, підказка при наведенні --}}
        <section class="border border-line bg-panel">
            <div class="flex items-center justify-between gap-3 border-b border-line px-5 py-4">
                <h2 class="mono-label text-fg">Подано заявок за тижнями</h2>
                <button type="button" class="mono-label hover:text-acid" data-toggle="#table-weekly" aria-expanded="false">Показати таблицею</button>
            </div>
            <div class="p-5">
                <div class="flex gap-3">
                    <div class="flex h-52 flex-col-reverse justify-between pb-0 font-mono text-[10px] text-dim tabular" aria-hidden="true">
                        @foreach ($ticks as $tick)
                            <span class="-mb-1.5 leading-none">{{ $tick }}</span>
                        @endforeach
                    </div>
                    <div class="relative h-52 flex-1">
                        @foreach ($ticks as $tick)
                            <div class="absolute inset-x-0 border-t border-line/70" style="bottom: {{ $tick / $axisMax * 100 }}%"></div>
                        @endforeach
                        <div class="relative flex h-full items-end gap-1.5 sm:gap-2" role="img" aria-label="Подано заявок за тижнями">
                            @foreach ($weekly as $week)
                                @php
                                    // Підказки біля країв вирівнюємо всередину, щоб вони не виходили за межі екрана
                                    $tipPosition = $loop->index < $loop->count / 3 ? 'chart-tip-start' : ($loop->index >= $loop->count * 2 / 3 ? 'chart-tip-end' : '');
                                    $isCurrent = $loop->last;
                                @endphp
                                <div class="group relative flex h-full flex-1 items-end" tabindex="0">
                                    <div @class(['w-full transition-colors', 'bg-acid' => $isCurrent, 'bg-acid/45 group-hover:bg-acid/80' => ! $isCurrent])
                                         style="height: {{ max(0.5, $week['total'] / $axisMax * 100) }}%"></div>
                                    <span class="chart-tip {{ $tipPosition }}">{{ $week['total'] }} {{ trans_choice('plurals.applications', $week['total']) }} · {{ $week['start']->format('d.m') }}–{{ $week['end']->format('d.m') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="mt-2 ml-8 flex gap-1.5 font-mono text-[9.5px] text-dim sm:gap-2" aria-hidden="true">
                    @foreach ($weekly as $week)
                        <span class="flex-1 text-center">{{ $loop->index % 2 === ($weekly->count() - 1) % 2 ? $week['start']->format('d.m') : '' }}</span>
                    @endforeach
                </div>
                <p class="mt-4 text-xs text-muted">Усього за період: <span class="text-fg tabular">{{ $weeklyTotal }}</span> {{ trans_choice('plurals.applications', $weeklyTotal) }} (активні й скасовані). Яскравий стовпчик — поточний тиждень.</p>
            </div>
            <table id="table-weekly" class="table-base border-t border-line" hidden>
                <thead><tr><th>Тиждень</th><th class="text-right">Заявок</th></tr></thead>
                <tbody>
                    @foreach ($weekly as $week)
                        <tr><td class="tabular">{{ $week['start']->format('d.m.Y') }} – {{ $week['end']->format('d.m.Y') }}</td><td class="text-right font-mono tabular">{{ $week['total'] }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </section>
    </div>
@endsection
