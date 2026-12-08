const STORAGE_KEY = 'subsidii-theme';

function applyTheme(mode) {
    const root = document.documentElement;
    const isDark = mode === 'dark';
    root.classList.toggle('dark', isDark);
    root.classList.toggle('light', !isDark);

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.setAttribute('aria-pressed', String(isDark));
        const label = isDark ? 'Включить светлую тему' : 'Включить тёмную тему';
        button.setAttribute('aria-label', label);
        button.setAttribute('title', label);
    });

    const meta = document.querySelector('meta[name="theme-color"]');
    if (meta) {
        meta.setAttribute('content', isDark ? '#0e1619' : '#f3f4ee');
    }
}

let stored = null;
try {
    stored = localStorage.getItem(STORAGE_KEY);
} catch (error) {
    stored = null;
}

const systemDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
applyTheme(stored ?? (systemDark ? 'dark' : 'light'));

document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-theme-toggle]');
    if (!button) {
        return;
    }

    const next = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
    applyTheme(next);

    try {
        localStorage.setItem(STORAGE_KEY, next);
    } catch (error) {
        // localStorage может быть недоступен в приватном режиме.
    }
});
