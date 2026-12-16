{{--
    Сегментна шкала заповнення місць (як індикатор батареї).
    Колір: лайм — місць достатньо, бурштиновий — залишилось ≤ 20 %, помаранчевий — місць немає.
--}}
@props(['item', 'segments' => null])

@php
    $capacity = max(1, $item->capacity);
    $taken = $item->activeCount();
    $count = $segments ?? min($capacity, 20);
    $on = (int) round(min($taken, $capacity) / $capacity * $count);
    $free = $item->freeSeats();
    $tone = $free === 0 ? 'text-flare' : ($free / $capacity <= 0.2 ? 'text-warn' : 'text-acid');
@endphp

<div {{ $attributes->merge(['class' => 'seg '.$tone]) }} role="meter" aria-valuemin="0" aria-valuemax="{{ $capacity }}"
     aria-valuenow="{{ $taken }}" aria-label="Зайнято {{ $taken }} з {{ $capacity }} місць">
    @for ($i = 0; $i < $count; $i++)
        <i @class(['on' => $i < $on])></i>
    @endfor
</div>
