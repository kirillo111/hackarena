@extends('layouts.admin')

@section('title', 'Огляд')

@section('content')
    <x-admin.page-head kicker="Огляд" title="Пульт організатора">
        <x-slot:meta>{{ now()->translatedFormat('l, j F Y') }}</x-slot:meta>
        <x-slot:actions>
            <a href="{{ route('admin.tickets.index') }}" class="btn btn-outline"><x-icon name="scan" /> Перевірити квиток</a>
            <a href="{{ route('admin.items.create') }}" class="btn btn-primary"><x-icon name="plus" /> Нова подія</a>
        </x-slot:actions>
    </x-admin.page-head>

    <div class="mt-8 grid grid-cols-2 gap-4 xl:grid-cols-4">
        <x-admin.stat label="Подій усього" :value="$totals['items']" :hint="$totals['actual'].' актуальних у каталозі'" icon="layers" />
        <x-admin.stat label="Опубліковано" :value="$totals['published']" tone="text-acid" icon="flag" />
        <x-admin.stat label="Користувачів" :value="$totals['users']" :hint="$totals['participants'].' учасників'" icon="users" />
        <x-admin.stat label="Активних заявок" :value="$totals['active']" :hint="$totals['cancelled'].' скасованих'" icon="ticket" />
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-5">
        <section class="border border-line bg-panel xl:col-span-3">
            <div class="flex items-center justify-between border-b border-line px-5 py-4">
                <h2 class="mono-label text-fg">Найближчі події</h2>
                <a href="{{ route('admin.items.index', ['status' => 'published']) }}" class="mono-label hover:text-acid">Усі →</a>
            </div>
            @forelse ($upcoming as $item)
                <a href="{{ route('admin.items.show', $item) }}" class="grid grid-cols-[auto_1fr] items-center gap-4 border-b border-line/70 px-5 py-4 transition-colors last:border-b-0 hover:bg-panel-2 sm:grid-cols-[auto_1fr_9rem]">
                    <div class="w-12 text-center">
                        <p class="font-display text-xl leading-none font-bold text-fg tabular">{{ $item->starts_at->format('d') }}</p>
                        <p class="mono-label mt-1">{{ $item->starts_at->translatedFormat('M') }}</p>
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-sm text-fg">{{ $item->title }}</p>
                        <p class="mono-label mt-1" style="color: {{ $item->category->color }}">{{ $item->category->code }} · {{ $item->starts_at->format('H:i') }}</p>
                    </div>
                    <x-admin.fill-bar :item="$item" class="col-span-2 sm:col-span-1" />
                </a>
            @empty
                <p class="px-5 py-10 text-center text-sm text-muted">Майбутніх опублікованих подій немає.</p>
            @endforelse
        </section>

        <section class="border border-line bg-panel xl:col-span-2">
            <div class="flex items-center justify-between border-b border-line px-5 py-4">
                <h2 class="mono-label text-fg">Останні заявки</h2>
                <span class="flex items-center gap-2 font-mono text-[10px] tracking-[0.14em] text-acid uppercase"><i class="size-1.5 animate-pulse bg-acid"></i> live</span>
            </div>
            <ol>
                @forelse ($latest as $application)
                    <li class="flex gap-3 border-b border-line/70 px-5 py-3.5 last:border-b-0">
                        <span @class(['mt-1.5 size-1.5 shrink-0', 'bg-acid' => $application->isActive(), 'bg-dim' => $application->isCancelled()])></span>
                        <div class="min-w-0 text-sm">
                            <p class="text-fg-2">
                                <span class="text-fg">{{ $application->user->name }}</span>
                                <span class="text-muted">→ {{ $application->isActive() ? 'реєстрація на' : 'скасування заявки на' }}</span>
                                <a href="{{ route('admin.items.show', $application->item) }}" class="text-fg hover:text-acid">{{ $application->item->title }}</a>
                            </p>
                            <p class="mt-0.5 font-mono text-[10.5px] text-muted">{{ $application->updated_at->diffForHumans() }} · {{ $application->ticket_code }}</p>
                        </div>
                    </li>
                @empty
                    <li class="px-5 py-10 text-center text-sm text-muted">Заявок ще немає.</li>
                @endforelse
            </ol>
        </section>
    </div>
@endsection
