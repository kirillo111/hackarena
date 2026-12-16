@extends('layouts.admin')

@section('title', 'Події')

@section('content')
    <x-admin.page-head kicker="Події" title="Керування подіями">
        <x-slot:actions>
            <a href="{{ route('admin.items.create') }}" class="btn btn-primary"><x-icon name="plus" /> Нова подія</a>
        </x-slot:actions>
    </x-admin.page-head>

    <div class="mt-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <nav class="flex flex-wrap gap-1" aria-label="Статус">
            @foreach (['' => 'Усі'] + config('hackarena.statuses') as $value => $label)
                @php($isActive = ($status ?? '') === $value)
                <a href="{{ route('admin.items.index', array_filter(['status' => $value, 'q' => $search])) }}" @class([
                    'btn btn-sm',
                    'btn-outline border-fg' => $isActive,
                    'btn-ghost' => ! $isActive,
                ])>
                    {{ $label }} <span class="text-muted tabular">{{ $value === '' ? $total : ($counts[$value] ?? 0) }}</span>
                </a>
            @endforeach
        </nav>

        <form method="GET" action="{{ route('admin.items.index') }}" class="flex gap-2" role="search" data-no-lock>
            @if ($status)
                <input type="hidden" name="status" value="{{ $status }}">
            @endif
            <label class="relative">
                <span class="sr-only">Пошук за назвою</span>
                <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted" />
                <input type="search" name="q" value="{{ $search }}" placeholder="Пошук за назвою…" class="input h-9 w-64 pl-9">
            </label>
            <button type="submit" class="btn btn-outline btn-sm h-9">Знайти</button>
        </form>
    </div>

    @if ($items->isEmpty())
        <x-empty title="Подій не знайдено" icon="layers" class="mt-6">
            <x-slot:actions><a href="{{ route('admin.items.create') }}" class="btn btn-primary"><x-icon name="plus" /> Створити подію</a></x-slot:actions>
        </x-empty>
    @else
        <div class="mt-6 overflow-x-auto md:border md:border-line md:bg-panel">
            <table class="table-base table-stack">
                <thead>
                    <tr>
                        <th>Подія</th>
                        <th>Дата</th>
                        <th>Статус</th>
                        <th>Заявки</th>
                        <th class="text-right">Дії</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($items as $item)
                        <tr>
                            <td data-label="Подія" class="max-w-md">
                                <div class="text-left">
                                    <a href="{{ route('admin.items.show', $item) }}" class="font-medium text-fg hover:text-acid">{{ $item->title }}</a>
                                    <p class="mono-label mt-0.5"><span style="color: {{ $item->category->color }}">{{ $item->category->code }}</span> · {{ $item->typeLabel() }} · #{{ $item->id }}</p>
                                </div>
                            </td>
                            <td data-label="Дата" class="whitespace-nowrap text-fg-2 tabular">{{ $item->starts_at->format('d.m.Y H:i') }}</td>
                            <td data-label="Статус"><x-status-badge :status="$item->status" /></td>
                            <td data-label="Заявки"><x-admin.fill-bar :item="$item" /></td>
                            <td data-label="">
                                <div class="flex justify-end gap-1">
                                    <a href="{{ route('admin.items.show', $item) }}" class="btn btn-ghost btn-sm btn-icon" title="Переглянути" aria-label="Переглянути"><x-icon name="eye" /></a>
                                    <a href="{{ route('admin.items.edit', $item) }}" class="btn btn-ghost btn-sm btn-icon" title="Редагувати" aria-label="Редагувати"><x-icon name="pencil" /></a>
                                    @include('admin.items._delete', ['compact' => true])
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">{{ $items->links() }}</div>
    @endif
@endsection
