{{-- Банер публічної демо-версії: локально не показується --}}
@if (config('hackarena.demo') && ! app()->isLocal())
    <div class="border-b border-acid/30 bg-acid/10 px-4 py-2 text-center font-mono text-[11px] tracking-wider text-acid uppercase">
        Демо-версія курсової роботи · увійдіть як адміністратор або учасник на сторінці
        <a href="{{ route('login') }}" class="underline underline-offset-4 hover:text-fg">входу</a>
        · дані автоматично скидаються до початкових
    </div>
@endif
