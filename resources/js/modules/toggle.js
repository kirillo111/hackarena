/**
 * Перемикачі видимості: <button data-toggle="#id"> показує/ховає елемент
 * (використовується для «Показати таблицею» під діаграмами).
 */
export function initToggles() {
    document.querySelectorAll('[data-toggle]').forEach((button) => {
        const target = document.querySelector(button.dataset.toggle);
        if (!target) return;

        const labels = { show: button.textContent.trim(), hide: button.dataset.toggleHide || 'Сховати таблицю' };

        button.addEventListener('click', () => {
            target.hidden = !target.hidden;
            button.setAttribute('aria-expanded', String(!target.hidden));
            button.textContent = target.hidden ? labels.show : labels.hide;
        });
    });
}
