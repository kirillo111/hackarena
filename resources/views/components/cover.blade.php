{{--
    Обкладинка події. Якщо адміністратор завантажив зображення — показуємо його
    в «дуотоні» кольору напряму. Якщо ні — генеруємо унікальний візерунок:
    сітка клітинок, детермінована від id і назви (схожа на QR/ідентикон).
--}}
@props(['item', 'size' => 'card'])

@php
    $color = $item->category->color;
    $code = $item->category->code;
    $seed = crc32($item->id.'|'.$item->title);
    $cols = 24;
    $rows = 12;
    $cells = [];
    $state = $seed ?: 7;

    for ($y = 0; $y < $rows; $y++) {
        for ($x = 0; $x < $cols; $x++) {
            // Простий лінійний конгруентний генератор — однаковий результат при кожному рендері
            $state = ($state * 1103515245 + 12345) & 0x7FFFFFFF;
            $roll = $state % 100;
            $density = 10 + ($x / $cols) * 46 + ($y / $rows) * 8;

            if ($roll < $density) {
                $cells[] = [$x, $y, $roll < 5 ? 1 : ($roll < 22 ? 0.5 : 0.18)];
            }
        }
    }

    $heights = ['card' => 'aspect-[16/8]', 'hero' => 'aspect-[16/7] sm:aspect-[16/5]', 'thumb' => 'aspect-square'];
@endphp

<div {{ $attributes->merge(['class' => 'relative isolate overflow-hidden bg-panel-2 '.($heights[$size] ?? $heights['card'])]) }}
     style="--cat: {{ $color }}">
    @if ($item->image_path)
        <img src="{{ $item->imageUrl() }}" alt="Обкладинка події «{{ $item->title }}»" loading="lazy"
             class="absolute inset-0 -z-10 size-full object-cover grayscale contrast-125">
        <div class="absolute inset-0 -z-10 mix-blend-multiply" style="background: {{ $color }}"></div>
        <div class="absolute inset-0 -z-10 bg-void/25"></div>
    @else
        <svg class="absolute inset-0 -z-10 size-full" viewBox="0 0 {{ $cols * 10 }} {{ $rows * 10 }}" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
            @foreach ($cells as [$x, $y, $opacity])
                <rect x="{{ $x * 10 + 1 }}" y="{{ $y * 10 + 1 }}" width="8" height="8" fill="{{ $color }}" fill-opacity="{{ $opacity }}"/>
            @endforeach
        </svg>
        <div class="absolute inset-0 -z-10 bg-linear-to-r from-panel-2 via-panel-2/70 to-transparent"></div>
    @endif

    @if ($size !== 'thumb')
        <div class="flex h-full flex-col justify-between p-4 sm:p-5">
            <div class="flex items-start justify-between gap-3">
                <span class="mono-label text-fg/80">#{{ str_pad((string) $item->id, 4, '0', STR_PAD_LEFT) }}</span>
                <span class="mono-label" style="color: {{ $color }}">{{ $item->typeLabel() }}</span>
            </div>
            <div class="font-display leading-none font-extrabold tracking-tight {{ $size === 'hero' ? 'text-6xl sm:text-8xl' : 'text-4xl' }}"
                 style="color: {{ $color }}">{{ $code }}</div>
        </div>
    @else
        <div class="grid h-full place-items-center font-mono text-[9px] font-bold" style="color: {{ $color }}">{{ $code }}</div>
    @endif
</div>
