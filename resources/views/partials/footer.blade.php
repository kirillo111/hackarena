@php($dev = config('hackarena.developer'))

<footer class="mt-24 border-t border-line">
    <div class="shell grid gap-12 py-14 md:grid-cols-12">
        <div class="md:col-span-5">
            <x-logo class="text-fg" />
            <p class="mt-5 max-w-sm text-sm text-muted">
                Каталог CTF-змагань, воркшопів і тренінгів з кібербезпеки. Реєстрація з контролем місць
                та електронний квиток з QR-кодом.
            </p>
        </div>

        <div class="md:col-span-2">
            <p class="mono-label">Навігація</p>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li><a href="{{ route('home') }}" class="text-fg-2 transition-colors hover:text-acid">Головна</a></li>
                <li><a href="{{ route('items.index') }}" class="text-fg-2 transition-colors hover:text-acid">Каталог подій</a></li>
                @auth
                    <li><a href="{{ route('dashboard') }}" class="text-fg-2 transition-colors hover:text-acid">Мій кабінет</a></li>
                @else
                    <li><a href="{{ route('login') }}" class="text-fg-2 transition-colors hover:text-acid">Вхід</a></li>
                    <li><a href="{{ route('register') }}" class="text-fg-2 transition-colors hover:text-acid">Реєстрація</a></li>
                @endauth
            </ul>
        </div>

        <div class="md:col-span-2">
            <p class="mono-label">Напрями</p>
            <ul class="mt-4 space-y-2.5 text-sm">
                @foreach ($footerCategories as $category)
                    <li>
                        <a href="{{ route('items.index', ['category' => $category->slug]) }}" class="group flex items-center gap-2 text-fg-2 transition-colors hover:text-fg">
                            <i class="size-1.5" style="background: {{ $category->color }}"></i>{{ $category->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="md:col-span-3">
            <p class="mono-label">Розробник</p>
            <p class="mt-4 text-sm text-fg">{{ $dev['name'] }}</p>
            <p class="text-sm text-muted">Курсова робота · група {{ $dev['group'] }}</p>
            <div class="mt-5 flex flex-wrap gap-2">
                @if ($dev['linkedin'])
                    <a href="{{ $dev['linkedin'] }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm"><x-icon name="linkedin" class="size-3.5" /> LinkedIn</a>
                @endif
                @if ($dev['github'])
                    <a href="{{ $dev['github'] }}" target="_blank" rel="noopener" class="btn btn-outline btn-sm"><x-icon name="github" class="size-3.5" /> GitHub</a>
                @endif
            </div>
        </div>
    </div>

    {{-- Велика назва внизу: SVG з textLength завжди точно вписується в ширину --}}
    <div class="shell" aria-hidden="true">
        <svg viewBox="0 0 1000 118" class="-mb-px block w-full select-none" preserveAspectRatio="xMidYMax meet">
            <text x="0" y="112" textLength="1000" lengthAdjust="spacingAndGlyphs" fill="none" stroke="var(--color-line-3)" stroke-width="1"
                  font-family="Unbounded, sans-serif" font-weight="800" font-size="140">HACKARENA</text>
        </svg>
    </div>

    <div class="border-t border-line">
        <div class="shell flex flex-col gap-2 py-5 font-mono text-[10px] tracking-[0.14em] text-dim uppercase sm:flex-row sm:items-center sm:justify-between">
            <span>© {{ now()->year }} HackArena · {{ $dev['name'] }}</span>
            <span>Laravel {{ app()->version() }} · PHP {{ PHP_MAJOR_VERSION }}.{{ PHP_MINOR_VERSION }}</span>
        </div>
    </div>
</footer>
