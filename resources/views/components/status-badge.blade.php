{{-- Мітка статусу події (draft / published / archived) --}}
@props(['status'])

@php
    $styles = [
        'draft' => 'text-warn border-warn/40',
        'published' => 'text-acid border-acid/40',
        'archived' => 'text-muted border-line-2',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'tag '.($styles[$status] ?? 'text-fg-2')]) }}>
    <i class="size-1.5 bg-current"></i>{{ config('hackarena.statuses.'.$status, $status) }}
</span>
