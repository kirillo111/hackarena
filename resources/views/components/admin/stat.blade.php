{{-- Картка показника --}}
@props(['label', 'value', 'hint' => null, 'tone' => 'text-fg', 'icon' => null])

<div {{ $attributes->merge(['class' => 'border border-line bg-panel p-5']) }}>
    <div class="flex items-start justify-between gap-3">
        <p class="mono-label">{{ $label }}</p>
        @if ($icon)
            <x-icon :name="$icon" class="size-4 text-dim" />
        @endif
    </div>
    <p class="mt-3 font-display text-[32px] leading-none font-bold tabular {{ $tone }}">{{ $value }}</p>
    @if ($hint)
        <p class="mt-2 text-xs text-muted">{{ $hint }}</p>
    @endif
</div>
