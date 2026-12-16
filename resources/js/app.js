/**
 * Точка входу JavaScript. Кожен модуль сам перевіряє, чи є на сторінці
 * потрібні елементи, тому безпечно підключати всі модулі на всіх сторінках.
 */
import { initMenu } from './modules/menu';
import { initCountdowns } from './modules/countdown';
import { initTypewriter } from './modules/typewriter';
import { initReveal } from './modules/reveal';
import { initConfirm } from './modules/confirm';
import { initSubmitOnce } from './modules/submit-once';
import { initFilters } from './modules/filters';
import { initImagePreview } from './modules/image-preview';
import { initToggles } from './modules/toggle';

document.addEventListener('DOMContentLoaded', () => {
    initMenu();
    initCountdowns();
    initTypewriter();
    initReveal();
    initConfirm();
    initSubmitOnce();
    initFilters();
    initImagePreview();
    initToggles();
});
