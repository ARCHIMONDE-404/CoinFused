const themeStorageKey = 'coinfused-theme';
const themeRoot = document.documentElement;

function currentTheme() {
    return themeRoot.dataset.theme === 'dark' ? 'dark' : 'light';
}

function renderTheme(theme) {
    const isDark = theme === 'dark';
    themeRoot.dataset.theme = isDark ? 'dark' : 'light';

    document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
        toggle.setAttribute('aria-label', `Switch to ${isDark ? 'light' : 'dark'} mode`);
        toggle.setAttribute('title', `Switch to ${isDark ? 'light' : 'dark'} mode`);
        toggle.setAttribute('aria-pressed', String(isDark));
        toggle.querySelector('[data-theme-icon="light"]')?.classList.toggle('hidden', isDark);
        toggle.querySelector('[data-theme-icon="dark"]')?.classList.toggle('hidden', !isDark);
    });

    document.querySelectorAll('[data-theme-label]').forEach((label) => {
        label.textContent = isDark ? 'Dark mode is on' : 'Light mode is on';
    });
}

function setTheme(theme, persist = true) {
    const nextTheme = theme === 'dark' ? 'dark' : 'light';
    themeRoot.classList.add('theme-transition');
    renderTheme(nextTheme);

    if (persist) {
        try {
            localStorage.setItem(themeStorageKey, nextTheme);
        } catch (_) {
            // The selected theme remains active for this page even if storage is unavailable.
        }
    }

    window.setTimeout(() => themeRoot.classList.remove('theme-transition'), 240);
}

renderTheme(currentTheme());

document.addEventListener('click', (event) => {
    const toggle = event.target instanceof Element ? event.target.closest('[data-theme-toggle]') : null;
    if (toggle) {
        setTheme(currentTheme() === 'dark' ? 'light' : 'dark');
    }
});

window.addEventListener('storage', (event) => {
    if (event.key === themeStorageKey) {
        renderTheme(event.newValue === 'dark' ? 'dark' : 'light');
    }
});
