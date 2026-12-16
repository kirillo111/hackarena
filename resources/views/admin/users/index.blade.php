@extends('layouts.admin')

@section('title', 'Користувачі')

@section('content')
    <x-admin.page-head kicker="Користувачі" title="Користувачі платформи" />

    <div class="mt-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <nav class="flex flex-wrap gap-1" aria-label="Роль">
            @foreach (['' => ['Усі', $counts->sum()], 'user' => ['Учасники', $counts['user'] ?? 0], 'admin' => ['Адміністратори', $counts['admin'] ?? 0]] as $value => [$label, $count])
                @php($isActive = ($role ?? '') === $value)
                <a href="{{ route('admin.users.index', array_filter(['role' => $value, 'q' => $search])) }}" @class(['btn btn-sm', 'btn-outline border-fg' => $isActive, 'btn-ghost' => ! $isActive])>
                    {{ $label }} <span class="text-muted tabular">{{ $count }}</span>
                </a>
            @endforeach
        </nav>

        <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2" role="search" data-no-lock>
            @if ($role)
                <input type="hidden" name="role" value="{{ $role }}">
            @endif
            <label class="relative">
                <span class="sr-only">Пошук за ім'ям або e-mail</span>
                <x-icon name="search" class="pointer-events-none absolute top-1/2 left-3 -translate-y-1/2 text-muted" />
                <input type="search" name="q" value="{{ $search }}" placeholder="Ім'я або e-mail…" class="input h-9 w-64 pl-9">
            </label>
            <button type="submit" class="btn btn-outline btn-sm h-9">Знайти</button>
        </form>
    </div>

    @if ($users->isEmpty())
        <x-empty title="Користувачів не знайдено" icon="users" class="mt-6" />
    @else
        <div class="mt-6 overflow-x-auto md:border md:border-line md:bg-panel">
            <table class="table-base table-stack">
                <thead><tr><th>Користувач</th><th>Роль</th><th>Активні заявки</th><th>Усього заявок</th><th>Зареєстрований</th></tr></thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td data-label="Користувач">
                                <div class="flex items-center gap-3 text-left">
                                    <span class="grid size-9 shrink-0 place-items-center bg-panel-3 font-mono text-[11px] font-bold {{ $user->isAdmin() ? 'text-acid' : 'text-fg-2' }}">{{ $user->initials() }}</span>
                                    <div class="min-w-0">
                                        <p class="truncate text-fg">{{ $user->name }}</p>
                                        <p class="truncate text-xs text-muted">{{ $user->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td data-label="Роль"><span @class(['tag', 'border-acid/40 text-acid' => $user->isAdmin()])>{{ $user->roleLabel() }}</span></td>
                            <td data-label="Активні заявки" class="font-mono text-fg tabular">{{ $user->active_applications_count }}</td>
                            <td data-label="Усього заявок" class="font-mono text-muted tabular">{{ $user->applications_count }}</td>
                            <td data-label="Зареєстрований" class="whitespace-nowrap text-muted tabular">{{ $user->created_at->format('d.m.Y') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $users->links() }}</div>
    @endif
@endsection
