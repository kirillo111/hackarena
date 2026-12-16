{{-- Порожній стан: «нічого не знайдено» тощо --}}
@props(['title', 'icon' => 'search'])

<div {{ $attributes->merge(['class' => 'border border-dashed border-line-2 bg-panel/40 px-6 py-14 text-center']) }}>
    <div class="mx-auto grid size-12 place-items-center border border-line-2 text-muted">
        <x-icon :name="$icon" class="size-5" />
    </div>
    <p class="mt-5 font-display text-lg font-semibold text-fg">{{ $title }}</p>
    @if ($slot->isNotEmpty())
        <div class="mx-auto mt-2 max-w-md text-sm text-muted">{{ $slot }}</div>
    @endif
    @isset($actions)
        <div class="mt-6 flex flex-wrap justify-center gap-3">{{ $actions }}</div>
    @endisset
</div>
