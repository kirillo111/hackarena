/**
 * Ефект термінала на головній: рядки з data-lines (JSON) «друкуються» по черзі.
 */
const sleep = (ms) => new Promise((resolve) => setTimeout(resolve, ms));

export function initTypewriter() {
    const host = document.querySelector('[data-typewriter]');
    if (!host) return;

    let lines;
    try {
        lines = JSON.parse(host.dataset.lines || '[]');
    } catch {
        return;
    }

    const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    host.textContent = '';

    const render = async () => {
        for (const line of lines) {
            const row = document.createElement('div');
            row.className = line.type === 'cmd' ? 'text-fg' : line.type === 'ok' ? 'text-acid' : 'text-muted';
            host.appendChild(row);

            const prefix = line.type === 'cmd' ? '$ ' : '';
            if (reduced || line.type !== 'cmd') {
                row.textContent = prefix + line.text;
                await sleep(reduced ? 0 : 220);
                continue;
            }

            row.textContent = prefix;
            for (const char of line.text) {
                row.textContent += char;
                await sleep(28 + Math.random() * 40);
            }
            await sleep(350);
        }

        const cursor = document.createElement('span');
        cursor.className = 'inline-block h-4 w-2 translate-y-0.5 animate-blink bg-acid';
        const last = document.createElement('div');
        last.className = 'text-fg';
        last.append('$ ', cursor);
        host.appendChild(last);
    };

    render();
}
