/**
 * Фільтри каталогу (форма data-filters):
 *  - списки, дати й прапорці застосовуються одразу після зміни;
 *  - у адресу потрапляють лише заповнені поля: /items?type=ctf замість ?q=&category=&type=ctf…
 */
export function initFilters() {
    const form = document.querySelector('form[data-filters]');
    if (!form) return;

    const submitClean = () => {
        const params = new URLSearchParams();
        for (const [key, value] of new FormData(form)) {
            const trimmed = String(value).trim();
            if (trimmed !== '' && !(key === 'sort' && trimmed === 'soon')) params.append(key, trimmed);
        }
        const query = params.toString();
        window.location.assign(form.action + (query ? `?${query}` : '') + '#results');
    };

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        submitClean();
    });

    form.querySelectorAll('select, input[type="date"], input[type="checkbox"]').forEach((field) => {
        field.addEventListener('change', submitClean);
    });
}
