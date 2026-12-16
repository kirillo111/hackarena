{{-- Пагінація в стилі сайту. Параметри пошуку зберігаються через withQueryString() у контролері --}}
@if ($paginator->hasPages())
    <nav class="flex flex-col items-center gap-4 sm:flex-row sm:justify-between" aria-label="Сторінки">
        <p class="mono-label order-2 sm:order-1">
            Показано <span class="text-fg">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</span> з <span class="text-fg">{{ $paginator->total() }}</span>
        </p>

        <div class="order-1 flex items-center gap-1 sm:order-2">
            @if ($paginator->onFirstPage())
                <span class="btn btn-outline btn-sm btn-icon opacity-40" aria-disabled="true"><x-icon name="arrow-left" class="size-3.5" /></span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn btn-outline btn-sm btn-icon" aria-label="Попередня сторінка"><x-icon name="arrow-left" class="size-3.5" /></a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 font-mono text-xs text-dim">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="btn btn-primary btn-sm btn-icon tabular" aria-current="page">{{ str_pad((string) $page, 2, '0', STR_PAD_LEFT) }}</span>
                        @else
                            <a href="{{ $url }}" class="btn btn-ghost btn-sm btn-icon tabular" aria-label="Сторінка {{ $page }}">{{ str_pad((string) $page, 2, '0', STR_PAD_LEFT) }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn btn-outline btn-sm btn-icon" aria-label="Наступна сторінка"><x-icon name="arrow-right" class="size-3.5" /></a>
            @else
                <span class="btn btn-outline btn-sm btn-icon opacity-40" aria-disabled="true"><x-icon name="arrow-right" class="size-3.5" /></span>
            @endif
        </div>
    </nav>
@endif
