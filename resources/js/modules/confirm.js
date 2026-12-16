/**
 * Модальне вікно підтвердження для форм з атрибутом data-confirm.
 *   <form data-confirm="Текст питання" data-confirm-title="..." data-confirm-button="Видалити">
 * Діалог (#confirm-dialog) лежить у макеті сторінки. Без JS форма просто відправиться.
 */
export function initConfirm() {
    const dialog = document.getElementById('confirm-dialog');
    if (!dialog || typeof dialog.showModal !== 'function') return;

    const title = dialog.querySelector('[data-confirm-title]');
    const message = dialog.querySelector('[data-confirm-message]');
    const accept = dialog.querySelector('[data-confirm-accept]');
    let pendingForm = null;

    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!(form instanceof HTMLFormElement) || !form.dataset.confirm) return;
        if (form.dataset.confirmed === '1') return;

        event.preventDefault();
        pendingForm = form;
        title.textContent = form.dataset.confirmTitle || 'Підтвердіть дію';
        message.textContent = form.dataset.confirm;
        accept.textContent = form.dataset.confirmButton || 'Підтвердити';
        accept.className = form.dataset.confirmTone === 'warning' ? 'btn btn-warn' : 'btn btn-danger';
        dialog.showModal();
    });

    dialog.addEventListener('close', () => {
        if (dialog.returnValue === 'confirm' && pendingForm) {
            pendingForm.dataset.confirmed = '1';
            pendingForm.requestSubmit ? pendingForm.requestSubmit() : pendingForm.submit();
        }
        pendingForm = null;
        dialog.returnValue = '';
    });

    // Клік по затемненому фону закриває діалог
    dialog.addEventListener('click', (event) => event.target === dialog && dialog.close('cancel'));
}
