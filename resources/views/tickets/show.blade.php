@extends('layouts.app')

@section('title', 'Квиток '.$application->ticket_code)

@php
    $item = $application->item;
    $color = $item->category->color;
@endphp

@section('content')
    <div class="shell max-w-3xl pt-10">
        <div class="no-print flex items-center justify-between gap-4">
            <a href="{{ route('dashboard') }}" class="mono-label flex items-center gap-2 transition-colors hover:text-fg"><x-icon name="arrow-left" class="size-3.5" /> Мій кабінет</a>
            @if ($qr)
                <button type="button" onclick="window.print()" class="btn btn-primary"><x-icon name="print" /> Зберегти / надрукувати</button>
            @endif
        </div>

        {{-- Квиток: основна частина + корінець з QR --}}
        <article class="print-ticket relative mt-6 border border-line bg-panel">
            <div class="h-1.5" style="background: {{ $color }}"></div>

            <div class="grid md:grid-cols-[1fr_auto]">
                <div class="p-6 sm:p-8">
                    <div class="flex items-center justify-between gap-4">
                        <x-logo class="text-fg" />
                        <span class="mono-label">Електронний квиток</span>
                    </div>

                    <p class="mono-label mt-10" style="color: {{ $color }}">{{ $item->category->name }} · {{ $item->typeLabel() }}</p>
                    <h1 class="mt-2 font-display text-2xl leading-tight font-bold text-fg sm:text-3xl">{{ $item->title }}</h1>

                    <dl class="mt-8 grid grid-cols-2 gap-x-6 gap-y-5">
                        <div><dt class="mono-label">Учасник</dt><dd class="mt-1 text-fg">{{ $application->user->name }}</dd></div>
                        <div><dt class="mono-label">Формат</dt><dd class="mt-1 text-fg">{{ $item->formatLabel() }}</dd></div>
                        <div><dt class="mono-label">Дата</dt><dd class="mt-1 text-fg tabular">{{ $item->starts_at->translatedFormat('j F Y') }}</dd></div>
                        <div><dt class="mono-label">Час</dt><dd class="mt-1 text-fg tabular">{{ $item->starts_at->format('H:i') }}@if ($item->ends_at)–{{ $item->ends_at->format('H:i') }}@endif</dd></div>
                        <div class="col-span-2"><dt class="mono-label">Місце</dt><dd class="mt-1 text-fg">{{ $item->location ?: '—' }}</dd></div>
                    </dl>
                </div>

                {{-- Лінія відриву: горизонтальна на телефоні, вертикальна на ширших екранах --}}
                <div class="perf md:hidden"></div>

                <div class="flex flex-col items-center justify-center gap-4 p-6 sm:p-8 md:w-72 md:border-l md:border-dashed md:border-line-3">
                    @if ($qr)
                        <div class="w-full max-w-[220px] border border-line bg-white p-2.5 [&_svg]:h-auto [&_svg]:w-full">{!! $qr !!}</div>
                    @else
                        <div class="grid aspect-square w-full max-w-[220px] place-items-center border border-dashed border-line-3 p-6 text-center">
                            <div>
                                <p class="font-display text-lg font-bold text-danger">НЕДІЙСНИЙ</p>
                                <p class="mt-2 text-xs text-muted">Заявку скасовано{{ $application->cancelled_at ? ' '.$application->cancelled_at->format('d.m.Y') : '' }}</p>
                            </div>
                        </div>
                    @endif
                    <div class="text-center">
                        <p class="mono-label">Код квитка</p>
                        <p class="mt-1 font-mono text-lg font-medium tracking-[0.12em] text-fg">{{ $application->ticket_code }}</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-line px-6 py-3 font-mono text-[10px] tracking-[0.12em] text-muted uppercase sm:px-8">
                <span>Статус: <span @class(['text-acid' => $application->isActive(), 'text-danger' => $application->isCancelled()])>{{ $application->statusLabel() }}</span></span>
                <span>Видано {{ $application->created_at->format('d.m.Y H:i') }}</span>
            </div>
        </article>

        <p class="no-print mt-5 text-center text-sm text-muted">Покажіть QR-код організатору на вході. Квиток дійсний лише разом з документом, що посвідчує особу.</p>
    </div>
@endsection
