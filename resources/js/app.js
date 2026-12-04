

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) {
        return;
    }

    const button = event.target.closest('[data-password-toggle]');
    if (!(button instanceof HTMLButtonElement)) {
        return;
    }

    const input = document.getElementById(button.dataset.passwordToggle);
    if (!(input instanceof HTMLInputElement)) {
        return;
    }

    const showPassword = input.type === 'password';
    input.type = showPassword ? 'text' : 'password';
    button.setAttribute('aria-pressed', String(showPassword));
    button.setAttribute('aria-label', showPassword ? 'Sembunyikan password' : 'Tampilkan password');
    button.querySelector('[data-eye-open]').hidden = showPassword;
    button.querySelector('[data-eye-closed]').hidden = !showPassword;
});

document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!(form instanceof HTMLFormElement) || !form.matches('[data-login-form]')) {
        return;
    }

    const button = form.querySelector('[data-login-submit]');
    if (!(button instanceof HTMLButtonElement)) {
        return;
    }

    button.disabled = true;
    button.setAttribute('aria-busy', 'true');
    const spinner = button.querySelector('[data-login-spinner]');
    const label = button.querySelector('[data-login-label]');
    if (spinner instanceof SVGElement) {
        spinner.hidden = false;
    }

    if (label instanceof HTMLElement) {
        label.textContent = 'Memeriksa...';
    }
});
