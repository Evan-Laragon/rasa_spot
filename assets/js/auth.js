document.addEventListener('click', (event) => {
    const toggle = event.target.closest('[data-password-toggle]');

    if (!toggle) {
        return;
    }

    const input = document.getElementById(toggle.dataset.passwordToggle);

    if (!input) {
        return;
    }

    const isPasswordVisible = input.type === 'password';
    input.type = isPasswordVisible ? 'text' : 'password';
    toggle.setAttribute('aria-label', isPasswordVisible ? 'Sembunyikan password' : 'Tampilkan password');
    toggle.innerHTML = `<i class="fa-regular ${isPasswordVisible ? 'fa-eye-slash' : 'fa-eye'}" aria-hidden="true"></i>`;
});
