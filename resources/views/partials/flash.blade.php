{{-- Повідомлення про результат дії: success (зелене), warning (жовте), error (червоне) --}}
@php
    $flashes = collect([
        'success' => ['OK', 'text-acid', 'border-acid/35', 'check'],
        'warning' => ['WARN', 'text-warn', 'border-warn/35', 'alert'],
        'error' => ['ERR', 'text-danger', 'border-danger/35', 'alert'],
    ])->filter(fn ($style, $key) => session()->has($key));
@endphp

@if ($flashes->isNotEmpty())
    <div class="shell mt-6 space-y-2" role="status">
        @foreach ($flashes as $key => [$code, $text, $border, $icon])
            <div class="flex items-start gap-4 border {{ $border }} bg-panel px-4 py-3">
                <span class="mt-px font-mono text-[10.5px] font-bold tracking-[0.16em] {{ $text }}">[{{ $code }}]</span>
                <p class="flex-1 text-sm text-fg">{{ session($key) }}</p>
            </div>
        @endforeach
    </div>
@endif
