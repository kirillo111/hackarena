/**
 * Мобільне меню-бургер.
 * Панель ховається атрибутом hidden або, якщо задано data-menu-toggle-class,
 * цим класом (потрібно, коли на десктопі панель має бути видимою завжди).
 */
export function initMenu() {
    const button = document.querySelector('[data-menu-button]');
    const panel = document.querySelector('[data-menu-panel]');
    if (!button || !panel) return;

    const toggleClass = panel.dataset.menuToggleClass;
    const isOpen = () => (toggleClass ? !panel.classList.contains(toggleClass) : !panel.hidden);

    const setOpen = (open) => {
        if (toggleClass) panel.classList.toggle(toggleClass, !open);
        else panel.hidden = !open;

        button.setAttribute('aria-expanded', String(open));
        button.querySelector('[data-icon-open]')?.toggleAttribute('hidden', open);
        button.querySelector('[data-icon-close]')?.toggleAttribute('hidden', !open);
    };

    button.addEventListener('click', () => setOpen(!isOpen()));
    document.addEventListener('keydown', (event) => event.key === 'Escape' && isOpen() && setOpen(false));
    window.matchMedia('(min-width: 1024px)').addEventListener('change', (event) => event.matches && setOpen(false));
}
