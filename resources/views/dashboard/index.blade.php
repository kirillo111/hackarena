@extends('layouts.app')

@section('title', 'Мій кабінет')

@section('content')
    <section class="border-b border-line">
        <div class="shell grid gap-8 pt-12 pb-10 lg:grid-cols-12 lg:items-end">
            <div class="flex min-w-0 items-center gap-4 sm:gap-5 lg:col-span-7">
                <div class="grid size-16 shrink-0 sm:size-20 place-items-center border border-acid/50 bg-acid/5 font-display text-2xl font-bold text-acid">{{ $user->initials() }}</div>
                <div class="min-w-0">
                    <p class="mono-label text-acid">// Мій кабінет</p>
                    <h1 class="mt-2 truncate font-display text-2xl font-bold tracking-tight text-fg sm:text-4xl">{{ $user->name }}</h1>
                    <p class="mt-1 text-sm text-muted">{{ $user->email }} · з нами з {{ $user->created_at->translatedFormat('j F Y') }}</p>
                </div>
            </div>

            <dl class="grid min-w-0 grid-cols-3 border border-line lg:col-span-5">
                @foreach ([['Майбутні', $counters['upcoming'], 'text-acid'], ['Відвідані', $counters['attended'], 'text-fg'], ['Скасовані', $counters['cancelled'], 'text-muted']] as $i => [$label, $value, $tone])
                    <div @class(['px-4 py-4', 'border-l border-line' => $i > 0])>
                        <dt class="mono-label">{{ $label }}</dt>
                        <dd class="mt-1 font-display text-3xl font-bold tabular {{ $tone }}">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <div class="shell pt-10">
        @if ($next)
            <a href="{{ route('items.show', $next->item) }}" class="corners group grid border border-line bg-panel transition-colors hover:border-line-3 md:grid-cols-[1fr_auto]">
                <div class="p-6">
                    <p class="mono-label text-acid">Найближча подія</p>
                    <p class="mt-3 font-display text-xl font-bold text-fg transition-colors group-hover:text-acid sm:text-2xl">{{ $next->item->title }}</p>
                    <p class="mt-2 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-muted">
                        <span class="flex items-center gap-1.5"><x-icon name="calendar" class="size-3.5" />{{ $next->item->starts_at->translatedFormat('j F, H:i') }}</span>
                        <span class="flex items-center gap-1.5"><x-icon :name="$next->item->format === 'online' ? 'globe' : 'pin'" class="size-3.5" />{{ $next->item->location }}</span>
                    </p>
                </div>
                <div class="flex flex-col justify-center border-t border-line px-6 py-5 md:border-t-0 md:border-l">
                    <p class="mono-label">Старт через</p>
                    <p class="mt-1 font-mono text-2xl font-medium text-acid tabular" data-countdown="{{ $next->item->starts_at->toIso8601String() }}">{{ (int) now()->diffInDays($next->item->starts_at) }} д</p>
                </div>
            </a>
        @endif

        <div class="mt-12 flex items-end justify-between gap-4">
            <x-section-head kicker="Мої реєстрації" class="flex-1" />
        </div>

        @if ($applications->isEmpty())
            <x-empty title="У вас ще немає заявок" icon="ticket" class="mt-8">
                Оберіть подію в каталозі й зареєструйтеся — квиток з'явиться тут.
                <x-slot:actions>
                    <a href="{{ route('items.index') }}" class="btn btn-primary">Перейти до каталогу <x-icon name="arrow-right" /></a>
                </x-slot:actions>
            </x-empty>
        @else
            <div class="mt-8 md:border md:border-line">
                <table class="table-base table-stack">
                    <thead>
                        <tr>
                            <th>Подія</th>
                            <th>Дата події</th>
                            <th>Подано</th>
                            <th>Статус</th>
                            <th class="text-right">Дії</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($applications as $application)
                            @php($item = $application->item)
                            <tr>
                                <td data-label="Подія">
                                    <div class="flex items-center gap-3 text-left">
                                        <x-cover :item="$item" size="thumb" class="hidden size-10 shrink-0 border border-line sm:block" />
                                        <div class="min-w-0">
                                            @if ($item->isPublished() || $item->isArchived())
                                                <a href="{{ route('items.show', $item) }}" class="font-medium text-fg hover:text-acid">{{ $item->title }}</a>
                                            @else
                                                <span class="font-medium text-fg">{{ $item->title }}</span>
                                            @endif
                                            <p class="mono-label mt-0.5" style="color: {{ $item->category->color }}">{{ $item->category->code }} · {{ $item->typeLabel() }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td data-label="Дата події" class="whitespace-nowrap text-fg-2 tabular">{{ $item->starts_at->format('d.m.Y H:i') }}</td>
                                <td data-label="Подано" class="whitespace-nowrap text-muted tabular">{{ $application->created_at->format('d.m.Y') }}</td>
                                <td data-label="Статус"><x-application-status :application="$application" /></td>
                                <td data-label="">
                                    <div class="flex flex-wrap justify-end gap-2">
                                        @if ($application->isActive())
                                            <a href="{{ route('applications.ticket', $application) }}" class="btn btn-outline btn-sm"><x-icon name="qr" class="size-3.5" /> Квиток</a>
                                            @unless ($item->hasStarted())
                                                <form method="POST" action="{{ route('applications.destroy', $item) }}"
                                                      data-confirm="Місце звільниться, і його зможе зайняти інший учасник."
                                                      data-confirm-title="Скасувати заявку на «{{ $item->title }}»?" data-confirm-button="Скасувати заявку">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-ghost btn-sm">Скасувати</button>
                                                </form>
                                            @endunless
                                        @elseif ($item->acceptsApplications())
                                            <form method="POST" action="{{ route('applications.store', $item) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-outline btn-sm"><x-icon name="restore" class="size-3.5" /> Відновити</button>
                                            </form>
                                        @else
                                            <span class="font-mono text-[10px] text-dim uppercase">—</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
