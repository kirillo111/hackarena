@extends('layouts.admin')

@section('title', 'Перевірка квитків')

@section('content')
    <x-admin.page-head kicker="Перевірка квитків" title="Контроль на вході">
        <x-slot:meta>Відскануйте QR-код квитка камерою телефона або введіть код вручну.</x-slot:meta>
    </x-admin.page-head>

    <div class="mt-8 grid gap-6 xl:grid-cols-5">
        <form method="GET" action="{{ route('admin.tickets.index') }}" class="h-fit border border-line bg-panel p-5 sm:p-6 xl:col-span-2" data-no-lock>
            <label for="code" class="label">Код квитка</label>
            <div class="flex gap-2">
                <input id="code" name="code" type="text" value="{{ $code }}" placeholder="HA-XXXX-XXXX" autocomplete="off" autofocus
                       class="input font-mono tracking-[0.12em] uppercase">
                <button type="submit" class="btn btn-primary h-11"><x-icon name="search" /> Перевірити</button>
            </div>
            <p class="hint">Можна малими літерами й без дефісів: «hanb6sg85b».</p>
        </form>

        <div class="xl:col-span-3">
            @if ($result === null)
                <x-empty title="Очікую код квитка" icon="scan" />
            @elseif ($result === 'not_found')
                <div class="corners border border-danger/40 bg-danger/5 p-6" style="--corner-color: var(--color-danger)">
                    <p class="font-mono text-[11px] font-bold tracking-[0.16em] text-danger">[ERR] TICKET_NOT_FOUND</p>
                    <p class="mt-3 font-display text-2xl font-bold text-fg">Квиток не знайдено</p>
                    <p class="mt-2 text-sm text-muted">Коду <span class="font-mono text-fg">{{ $code }}</span> немає в базі. Перевірте правильність введення.</p>
                </div>
            @else
                @php($valid = $result === 'valid')
                <div class="corners border {{ $valid ? 'border-acid/50 bg-acid/5' : 'border-danger/40 bg-danger/5' }} p-6"
                     style="--corner-color: {{ $valid ? 'var(--color-acid)' : 'var(--color-danger)' }}">
                    <p class="font-mono text-[11px] font-bold tracking-[0.16em] {{ $valid ? 'text-acid' : 'text-danger' }}">
                        {{ $valid ? '[OK] ACCESS_GRANTED' : '[ERR] ACCESS_DENIED' }}
                    </p>
                    <p class="mt-3 font-display text-3xl font-bold text-fg">{{ $valid ? 'Квиток дійсний' : 'Квиток недійсний' }}</p>
                    @unless ($valid)
                        <p class="mt-2 text-sm text-muted">
                            {{ $application->isCancelled() ? 'Заявку скасовано'.($application->cancelled_at ? ' '.$application->cancelled_at->format('d.m.Y H:i') : '').'.' : 'Подія вже завершилась.' }}
                        </p>
                    @endunless

                    <dl class="mt-6 grid gap-px border border-line bg-line sm:grid-cols-2">
                        @foreach ([
                            ['Код', $application->ticket_code],
                            ['Учасник', $application->user->name],
                            ['E-mail', $application->user->email],
                            ['Статус заявки', $application->statusLabel()],
                            ['Подія', $application->item->title],
                            ['Початок', $application->item->starts_at->format('d.m.Y H:i')],
                        ] as [$label, $value])
                            <div class="bg-panel px-4 py-3">
                                <dt class="mono-label">{{ $label }}</dt>
                                <dd class="mt-1 text-sm break-words text-fg">{{ $value }}</dd>
                            </div>
                        @endforeach
                    </dl>
                    <a href="{{ route('admin.items.show', $application->item) }}" class="btn btn-outline btn-sm mt-5">Відкрити подію <x-icon name="arrow-right" class="size-3.5" /></a>
                </div>
            @endif
        </div>
    </div>
@endsection
