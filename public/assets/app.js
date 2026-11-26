(() => {
    const toggle = document.querySelector('.nav-toggle');
    const nav = document.querySelector('#main-nav');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const expanded = toggle.getAttribute('aria-expanded') === 'true';
            toggle.setAttribute('aria-expanded', String(!expanded));
            nav.classList.toggle('is-open', !expanded);
        });
    }

    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.getAttribute('data-confirm') || '¿Continuar con esta acción?')) {
                event.preventDefault();
            }
        });
    });

    document.querySelectorAll('textarea[data-counter]').forEach((field) => {
        const count = field.parentElement.querySelector('[data-count]');
        if (!count) return;
        const update = () => { count.textContent = String(field.value.length); };
        field.addEventListener('input', update);
        update();
    });
})();
