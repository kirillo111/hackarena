{{--
    Статус заявки з урахуванням часу події:
    Активна / Триває зараз / Подія завершилась / Скасована
--}}
@props(['application'])

@php
    $item = $application->item;

    if ($application->isCancelled()) {
        [$label, $class] = ['Скасована', 'text-muted border-line-2'];
    } elseif ($item->hasEnded()) {
        [$label, $class] = ['Подія завершилась', 'text-fg-2 border-line-3'];
    } elseif ($item->hasStarted()) {
        [$label, $class] = ['Триває зараз', 'text-warn border-warn/40'];
    } else {
        [$label, $class] = ['Активна', 'text-acid border-acid/40'];
    }
@endphp

<span {{ $attributes->merge(['class' => 'tag '.$class]) }}><i class="size-1.5 bg-current"></i>{{ $label }}</span>
