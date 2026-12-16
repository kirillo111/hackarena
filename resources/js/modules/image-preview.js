/**
 * Попередній перегляд обкладинки перед завантаженням (input[data-image-preview]).
 * Завеликий файл (більше data-max-kb) не дає відправити форму: на сервері
 * Herd/PHP обриває запит понад upload_max_filesize без зрозумілого повідомлення.
 */
export function initImagePreview() {
    document.querySelectorAll('input[type="file"][data-image-preview]').forEach((input) => {
        const target = document.querySelector(input.dataset.imagePreview);
        const hint = document.querySelector(input.dataset.imageHint);
        const maxKb = Number(input.dataset.maxKb || 0);
        const hardLimitKb = Number(input.dataset.hardLimitKb || 0);

        input.addEventListener('change', () => {
            const file = input.files?.[0];
            if (hint) hint.textContent = '';
            input.setCustomValidity('');
            if (!file) return;

            const sizeKb = Math.ceil(file.size / 1024);

            if (hardLimitKb && sizeKb > hardLimitKb) {
                input.setCustomValidity(`Файл завеликий (${(sizeKb / 1024).toFixed(1)} МБ). Максимум — ${maxKb / 1024} МБ.`);
                input.reportValidity();
                input.value = '';
                return;
            }

            if (hint && maxKb && sizeKb > maxKb) {
                hint.textContent = `Увага: ${(sizeKb / 1024).toFixed(1)} МБ — більше за ${maxKb / 1024} МБ, сервер відхилить файл.`;
            }

            if (target && file.type.startsWith('image/')) {
                const url = URL.createObjectURL(file);
                target.src = url;
                target.hidden = false;
                target.onload = () => URL.revokeObjectURL(url);
            }
        });
    });
}
