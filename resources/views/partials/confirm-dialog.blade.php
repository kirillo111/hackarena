{{-- Модальне вікно підтвердження. Керується resources/js/modules/confirm.js --}}
<dialog id="confirm-dialog" class="corners m-auto w-[min(92vw,460px)] border border-line-2 bg-panel p-0 text-fg-2" aria-labelledby="confirm-title">
    <form method="dialog" class="p-6 sm:p-7">
        <p class="mono-label text-acid">// Підтвердження</p>
        <h2 id="confirm-title" class="mt-3 font-display text-lg font-semibold text-fg" data-confirm-title>Підтвердіть дію</h2>
        <p class="mt-3 text-sm leading-relaxed" data-confirm-message></p>
        <div class="mt-7 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <button type="submit" value="cancel" class="btn btn-outline" autofocus>Скасувати</button>
            <button type="submit" value="confirm" class="btn btn-danger" data-confirm-accept>Підтвердити</button>
        </div>
    </form>
</dialog>
