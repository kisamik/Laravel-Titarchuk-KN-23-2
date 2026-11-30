// Перемикач тем daisyUI; вибір зберігається в localStorage
const saved = localStorage.getItem('theme');
if (saved) document.documentElement.dataset.theme = saved;

document.addEventListener('DOMContentLoaded', () => {
    const select = document.querySelector('[data-theme-switcher]');
    if (!select) return;
    select.value = document.documentElement.dataset.theme;
    select.addEventListener('change', () => {
        document.documentElement.dataset.theme = select.value;
        localStorage.setItem('theme', select.value);
    });
});
