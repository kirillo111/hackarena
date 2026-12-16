/**
 * Живі таймери зворотного відліку: <span data-countdown="2027-01-10T18:00:00+02:00">.
 * Після настання часу показує текст з data-countdown-done.
 */
const pad = (n) => String(n).padStart(2, '0');

export function initCountdowns() {
    const nodes = [...document.querySelectorAll('[data-countdown]')];
    if (!nodes.length) return;

    const tick = () => {
        const now = Date.now();
        for (const node of nodes) {
            const target = Date.parse(node.dataset.countdown);
            if (Number.isNaN(target)) continue;

            let diff = Math.max(0, Math.floor((target - now) / 1000));
            if (diff === 0) {
                node.textContent = node.dataset.countdownDone || 'Подія розпочалась';
                continue;
            }

            const days = Math.floor(diff / 86400);
            diff %= 86400;
            const hours = Math.floor(diff / 3600);
            diff %= 3600;
            const minutes = Math.floor(diff / 60);
            const seconds = diff % 60;

            node.textContent = `${days} д ${pad(hours)}:${pad(minutes)}:${pad(seconds)}`;
        }
    };

    tick();
    setInterval(tick, 1000);
}
