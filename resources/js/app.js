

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
