(() => {
    const body = document.body;
    const reminder = document.getElementById('idle-picker-reminder');
    const closeButton = reminder && reminder.querySelector('.idle-picker-reminder-close');
    const storageKey = 'rasaspot.orderReminder.lastOrderAt';
    const shownKey = 'rasaspot.orderReminder.shown';
    const delay = 5 * 60 * 1000;

    if (!(body instanceof HTMLBodyElement)) {
        return;
    }

    const now = Date.now();
    if (body.dataset.orderSuccess === 'true') {
        sessionStorage.setItem(storageKey, String(now));
        sessionStorage.removeItem(shownKey);
        return;
    }

    if (
        body.dataset.disableIdleReminder === 'true'
        || !(reminder instanceof HTMLElement)
        || reminder.dataset.notificationsEnabled !== 'true'
        || !(closeButton instanceof HTMLButtonElement)
    ) {
        return;
    }

    let lastOrderAt = Number(sessionStorage.getItem(storageKey));
    if (!Number.isFinite(lastOrderAt) || lastOrderAt < 1) {
        lastOrderAt = now;
        sessionStorage.setItem(storageKey, String(lastOrderAt));
    }

    if (sessionStorage.getItem(shownKey) === 'true') {
        return;
    }

    const showReminder = () => {
        sessionStorage.setItem(shownKey, 'true');
        reminder.hidden = false;
    };

    const remaining = Math.max(0, delay - (now - lastOrderAt));
    const timerId = window.setTimeout(showReminder, remaining);

    closeButton.addEventListener('click', () => {
        window.clearTimeout(timerId);
        reminder.hidden = true;
        sessionStorage.setItem(shownKey, 'true');
    });
})();
