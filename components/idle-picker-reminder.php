<?php

require_once __DIR__ . '/../repositories/settings-repository.php';
$reminderSettings = getSettings();
?>
<aside
    class="idle-picker-reminder"
    id="idle-picker-reminder"
    data-notifications-enabled="<?= $reminderSettings['notifications'] ? 'true' : 'false' ?>"
    role="status"
    aria-live="polite"
    hidden
>
    <a class="idle-picker-reminder-link" href="<?= e(app_url('pages/random-food-picker.php')) ?>">
        <span class="idle-picker-reminder-icon" aria-hidden="true"><i class="fa-solid fa-dice"></i></span>
        <span>
            <strong>Masih bingung mau makan apa?</strong>
            <span>Sudah 5 menit belum memesan. Coba Random Food Picker!</span>
        </span>
    </a>
    <button class="idle-picker-reminder-close" type="button" aria-label="Tutup notifikasi">&times;</button>
</aside>
<script src="<?= e(app_url('assets/js/order-reminder.js')) ?>" defer></script>
