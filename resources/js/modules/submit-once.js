/**
 * Захист від подвійного натискання: після першої відправки кнопки форми
 * блокуються, тому друга відправка не відбудеться.
 * Не діє на форми з data-no-lock (наприклад, фільтри каталогу).
 */
export function initSubmitOnce() {
    document.addEventListener(
        'submit',
        (event) => {
            const form = event.target;
            if (!(form instanceof HTMLFormElement) || form.dataset.noLock !== undefined) return;

            // Форма чекає підтвердження в діалозі — ще не блокуємо
            if (event.defaultPrevented) return;

            if (form.dataset.submitting === '1') {
                event.preventDefault();
                return;
            }

            form.dataset.submitting = '1';
            requestAnimationFrame(() => {
                form.querySelectorAll('button[type="submit"], button:not([type])').forEach((button) => {
                    button.disabled = true;
                    button.setAttribute('aria-busy', 'true');
                });
            });
        },
        false,
    );

    // Повернення кнопкою «Назад» з кешу браузера — розблокувати форми
    window.addEventListener('pageshow', (event) => {
        if (!event.persisted) return;
        document.querySelectorAll('form[data-submitting]').forEach((form) => {
            delete form.dataset.submitting;
            delete form.dataset.confirmed;
            form.querySelectorAll('button[aria-busy]').forEach((button) => {
                button.disabled = false;
                button.removeAttribute('aria-busy');
            });
        });
    });
}
