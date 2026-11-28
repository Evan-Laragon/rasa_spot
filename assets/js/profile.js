document.addEventListener('DOMContentLoaded', () => {
    const avatarInput = document.getElementById('profile-photo-input');

    if (!avatarInput) {
        return;
    }

    avatarInput.addEventListener('change', () => {
        if (avatarInput.files && avatarInput.files.length > 0) {
            avatarInput.form.requestSubmit();
        }
    });
});
