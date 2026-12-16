{{-- Каркас сторінок входу/реєстрації: форма ліворуч, «термінал доступу» праворуч --}}
@props(['kicker', 'title'])

<div class="shell grid min-h-[calc(100dvh-4rem)] gap-12 py-12 lg:grid-cols-2 lg:items-center lg:gap-20">
    <div class="mx-auto w-full max-w-md lg:mx-0">
        <p class="mono-label text-acid">// {{ $kicker }}</p>
        <h1 class="display mt-4 text-4xl sm:text-5xl">{{ $title }}</h1>
        <div class="mt-10">{{ $slot }}</div>
    </div>

    <div class="corners hidden border border-line bg-panel lg:block">
        <div class="flex items-center justify-between border-b border-line px-5 py-3">
            <span class="font-mono text-[11px] text-muted">ha@arena:~/auth</span>
            <span class="font-mono text-[10px] tracking-[0.14em] text-acid uppercase">secure</span>
        </div>
        <div class="bg-dots relative px-8 py-10">
            <p class="text-outline font-display text-[76px] leading-[0.9] font-extrabold">AUTH<br>REQ</p>
            <ul class="mt-10 space-y-4 font-mono text-[12px] text-fg-2">
                @foreach ([
                    'паролі зберігаються лише як bcrypt-хеш',
                    'захист форм CSRF-токеном',
                    '5 невдалих спроб → пауза 60 с',
                    'роль учасника призначає сервер',
                ] as $line)
                    <li class="flex gap-3"><span class="text-acid">[✓]</span>{{ $line }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</div>
