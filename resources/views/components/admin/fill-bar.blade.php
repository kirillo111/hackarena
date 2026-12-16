{{-- Тонка шкала «зайнято N з M» для таблиць адмінки --}}
@props(['item'])

@php
    $percent = $item->fillPercent();
    $tone = $item->isFull() ? 'bg-flare' : ($percent >= 80 ? 'bg-warn' : 'bg-acid');
@endphp

<div {{ $attributes->merge(['class' => 'min-w-28']) }}>
    <div class="flex items-baseline justify-between gap-2 font-mono text-[11px] tabular">
        <span class="text-fg">{{ $item->activeCount() }}<span class="text-muted">/{{ $item->capacity }}</span></span>
        <span class="text-muted">{{ $percent }}%</span>
    </div>
    <div class="mt-1.5 h-1 bg-line"><div class="h-full {{ $tone }}" style="width: {{ $percent }}%"></div></div>
</div>
