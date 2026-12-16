{{-- Заголовок секції: «01 // НАПРЯМИ ───────» + великий заголовок --}}
@props(['index' => null, 'kicker', 'title' => null])

<div {{ $attributes->merge(['class' => '']) }}>
    <div class="flex items-center gap-4">
        <span class="mono-label text-acid">@if ($index){{ $index }} // @endif{{ $kicker }}</span>
        <span class="h-px flex-1 bg-line"></span>
    </div>
    @if ($title)
        <h2 class="display mt-5 text-2xl leading-tight sm:text-[34px]">{!! $title !!}</h2>
    @endif
</div>
