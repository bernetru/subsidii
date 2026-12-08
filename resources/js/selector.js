const root = document.querySelector('[data-situations]');

if (root) {
    const buttons = Array.from(root.querySelectorAll('[data-situation-btn]'));
    const panels = Array.from(root.querySelectorAll('[data-situation-panel]'));

    const activate = (key, scroll = false) => {
        buttons.forEach((button) => {
            const active = button.dataset.situationBtn === key;
            button.classList.toggle('border-accent', active);
            button.classList.toggle('bg-accent-soft', active);
            button.classList.toggle('text-accent', active);
            button.classList.toggle('font-semibold', active);
        });

        panels.forEach((panel) => {
            panel.classList.toggle('hidden', panel.dataset.situationPanel !== key);
        });

        if (scroll) {
            const panel = panels.find((item) => item.dataset.situationPanel === key);
            panel?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    };

    buttons.forEach((button) => {
        button.addEventListener('click', () => activate(button.dataset.situationBtn, true));
    });

    if (window.location.hash.startsWith('#situation-')) {
        const key = window.location.hash.replace('#situation-', '');
        if (panels.some((panel) => panel.dataset.situationPanel === key)) {
            activate(key);
        }
    }
}
