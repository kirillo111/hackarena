@extends('layouts.admin')

@section('title', $item->title)

@section('content')
    <x-admin.page-head kicker="Події / #{{ $item->id }}" :title="$item->title">
        <x-slot:meta>
            <span class="flex flex-wrap items-center gap-2">
                <x-status-badge :status="$item->status" />
                <span class="tag" style="color: {{ $item->category->color }}">{{ $item->category->name }}</span>
                <span class="tag">{{ $item->typeLabel() }}</span>
            </span>
        </x-slot:meta>
        <x-slot:actions>
            @if ($item->isPublished())
                <a href="{{ route('items.show', $item) }}" class="btn btn-ghost"><x-icon name="external" /> На сайті</a>
            @endif
            <a href="{{ route('admin.items.edit', $item) }}" class="btn btn-outline"><x-icon name="pencil" /> Редагувати</a>
            @include('admin.items._delete', ['item' => $item->loadCount('applications')])
        </x-slot:actions>
    </x-admin.page-head>

    <div class="mt-8 grid grid-cols-2 gap-4 xl:grid-cols-4">
        <x-admin.stat label="Місткість" :value="$item->capacity" icon="users" />
        <x-admin.stat label="Активні заявки" :value="$item->active_applications_count" tone="text-acid" icon="ticket" />
        <x-admin.stat label="Скасовані" :value="$item->cancelled_applications_count" tone="text-muted" icon="x" />
        <x-admin.stat label="Вільно" :value="$item->freeSeats()" :tone="$item->isFull() ? 'text-flare' : 'text-fg'" :hint="$item->fillPercent().'% заповнено'" icon="layers" />
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <section class="border border-line bg-panel xl:col-span-2">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-line px-5 py-4">
                <h2 class="mono-label text-fg">Учасники · {{ $applications->count() }}</h2>
                @if ($applications->isNotEmpty())
                    <a href="{{ route('admin.items.applications.export', $item) }}" class="btn btn-outline btn-sm"><x-icon name="download" class="size-3.5" /> Завантажити CSV</a>
                @endif
            </div>

            @if ($applications->isEmpty())
                <p class="px-5 py-12 text-center text-sm text-muted">На цю подію ще ніхто не зареєструвався.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="table-base table-stack">
                        <thead>
                            <tr><th>#</th><th>Учасник</th><th>Код квитка</th><th>Подано</th><th>Статус</th></tr>
                        </thead>
                        <tbody>
                            @foreach ($applications as $application)
                                <tr>
                                    <td data-label="#" class="font-mono text-xs text-muted tabular">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td data-label="Учасник">
                                        <div class="text-left">
                                            <p class="text-fg">{{ $application->user->name }}</p>
                                            <p class="text-xs text-muted">{{ $application->user->email }}</p>
                                        </div>
                                    </td>
                                    <td data-label="Код квитка">
                                        <a href="{{ route('admin.tickets.show', $application->ticket_code) }}" class="font-mono text-xs tracking-wider text-fg-2 hover:text-acid">{{ $application->ticket_code }}</a>
                                    </td>
                                    <td data-label="Подано" class="whitespace-nowrap text-muted tabular">{{ $application->created_at->format('d.m.Y H:i') }}</td>
                                    <td data-label="Статус">
                                        <span @class(['tag', 'border-acid/40 text-acid' => $application->isActive(), 'text-muted' => $application->isCancelled()])>
                                            <i class="size-1.5 bg-current"></i>{{ $application->statusLabel() }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <aside class="space-y-6">
            <x-cover :item="$item" class="border border-line" />

            <dl class="border border-line bg-panel">
                @foreach ([
                    ['Початок', $item->starts_at->format('d.m.Y H:i')],
                    ['Завершення', $item->ends_at?->format('d.m.Y H:i') ?? '—'],
                    ['Рівень', $item->levelLabel()],
                    ['Формат', $item->formatLabel()],
                    ['Місце', $item->location ?: '—'],
                    ['Автор', $item->author->name],
                    ['Створено', $item->created_at->format('d.m.Y H:i')],
                    ['Оновлено', $item->updated_at->format('d.m.Y H:i')],
                ] as [$label, $value])
                    <div class="flex items-baseline justify-between gap-4 border-b border-line/70 px-5 py-3 last:border-b-0">
                        <dt class="mono-label shrink-0">{{ $label }}</dt>
                        <dd class="text-right text-sm text-fg">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>

            <div class="border border-line bg-panel p-5">
                <p class="mono-label">Опис</p>
                <p class="mt-3 text-sm leading-relaxed whitespace-pre-line text-fg-2">{{ Str::limit($item->description, 600) }}</p>
            </div>
        </aside>
    </div>
@endsection
