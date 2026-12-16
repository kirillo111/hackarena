@props(['kicker', 'title'])

<div {{ $attributes->merge(['class' => 'flex flex-col gap-5 border-b border-line pb-6 sm:flex-row sm:items-end sm:justify-between']) }}>
    <div class="min-w-0">
        <p class="mono-label text-acid">// {{ $kicker }}</p>
        <h1 class="mt-2 font-display text-2xl leading-tight font-bold tracking-tight text-fg sm:text-3xl">{{ $title }}</h1>
        @isset($meta)
            <div class="mt-2 text-sm text-muted">{{ $meta }}</div>
        @endisset
    </div>
    @isset($actions)
        <div class="flex shrink-0 flex-wrap gap-2">{{ $actions }}</div>
    @endisset
</div>
