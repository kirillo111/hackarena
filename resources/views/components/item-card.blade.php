{{-- Картка події у вигляді квитка: обкладинка → опис → лінія відриву → корінець з датою і місцями --}}
@props(['item'])

@php
    $free = $item->freeSeats();
    $color = $item->category->color;
@endphp

<article class="group relative flex h-full flex-col border border-line bg-panel transition-colors hover:border-line-3">
    <div class="corners corners-hover pointer-events-none absolute inset-0" style="--corner-color: {{ $color }}"></div>

    <x-cover :item="$item" />

    <div class="flex flex-1 flex-col p-5">
        <div class="flex flex-wrap gap-1.5">
            <span class="tag" style="color: {{ $color }}; border-color: color-mix(in srgb, {{ $color }} 40%, transparent)">{{ $item->category->name }}</span>
            <span class="tag">{{ $item->levelLabel() }}</span>
            <span class="tag">{{ $item->formatLabel() }}</span>
        </div>

        <h3 class="mt-4 text-[17px] leading-snug font-medium text-fg transition-colors group-hover:text-acid">
            <a href="{{ route('items.show', $item) }}" class="after:absolute after:inset-0 after:z-10">{{ $item->title }}</a>
        </h3>

        <p class="mt-2 flex items-center gap-1.5 text-sm text-muted">
            <x-icon :name="$item->format === 'online' ? 'globe' : 'pin'" class="size-3.5" />
            <span class="truncate">{{ $item->location ?: $item->formatLabel() }}</span>
        </p>
    </div>

    <div class="perf"></div>

    <div class="grid grid-cols-[auto_1fr] items-end gap-6 p-5">
        <div>
            <div class="font-display text-[34px] leading-none font-bold text-fg tabular">{{ $item->starts_at->format('d') }}</div>
            <div class="mono-label mt-2">{{ $item->starts_at->translatedFormat('M') }} · {{ $item->starts_at->translatedFormat('D') }} · {{ $item->starts_at->format('H:i') }}</div>
        </div>
        <div class="min-w-0">
            <div class="mb-2 flex items-baseline justify-between gap-2 font-mono text-[10.5px] tracking-wider uppercase">
                @if ($free === 0)
                    <span class="text-flare">Місць немає</span>
                @else
                    <span class="text-muted">Вільно</span>
                @endif
                <span class="text-fg tabular">{{ $free }}/{{ $item->capacity }}</span>
            </div>
            <x-seats :item="$item" />
        </div>
    </div>
</article>
