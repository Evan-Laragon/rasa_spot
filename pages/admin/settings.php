<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/settings-repository.php';

requireAdmin();
$settings = getSettings();
$adminCurrentPage = 'settings';
$adminPageTitle = 'Pengaturan';
$adminUser = getAuthUser();
$message = $_SESSION['admin_message'] ?? null;
unset($_SESSION['admin_message']);
require __DIR__ . '/../../components/admin/shell-start.php';
?>
            <?php if (is_array($message)): ?>
                <p class="admin-message <?= e($message['type']) ?>" role="<?= $message['type'] === 'error' ? 'alert' : 'status' ?>">
                    <?= e($message['text']) ?>
                </p>
            <?php endif; ?>

            <section class="settings-list admin-settings-list" aria-label="Pengaturan Admin">
                <form class="setting-row" action="<?= e(app_url('actions/settings/update.php')) ?>" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                    <input type="hidden" name="setting" value="notifications">
                    <label class="setting-label" for="admin-notifications">
                        <i class="fa-regular fa-bell" aria-hidden="true"></i>
                        <span>Notifikasi</span>
                    </label>
                    <label class="switch" aria-label="Aktifkan notifikasi admin">
                        <input
                            id="admin-notifications"
                            name="value"
                            type="checkbox"
                            value="on"
                            <?= $settings['notifications'] ? 'checked' : '' ?>
                            onchange="this.form.submit()"
                        >
                        <span class="switch-slider"></span>
                    </label>
                </form>

                <form class="setting-row" action="<?= e(app_url('actions/settings/update.php')) ?>" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                    <input type="hidden" name="setting" value="theme">
                    <label class="setting-label" for="admin-theme">
                        <i class="fa-regular fa-lightbulb" aria-hidden="true"></i>
                        <span>Tema</span>
                    </label>
                    <select id="admin-theme" name="value" class="setting-select" onchange="this.form.submit()">
                        <option value="light" <?= $settings['theme'] === 'light' ? 'selected' : '' ?>>Light</option>
                        <option value="dark" <?= $settings['theme'] === 'dark' ? 'selected' : '' ?>>Dark</option>
                    </select>
                </form>

                <form class="setting-row" action="<?= e(app_url('actions/settings/update.php')) ?>" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                    <input type="hidden" name="setting" value="language">
                    <label class="setting-label" for="admin-language">
                        <i class="fa-solid fa-globe" aria-hidden="true"></i>
                        <span>Bahasa</span>
                    </label>
                    <select id="admin-language" name="value" class="setting-select" onchange="this.form.submit()">
                        <option value="id" <?= $settings['language'] === 'id' ? 'selected' : '' ?>>Indonesia</option>
                        <option value="en" <?= $settings['language'] === 'en' ? 'selected' : '' ?>>English</option>
                        <option value="zh" <?= $settings['language'] === 'zh' ? 'selected' : '' ?>>中文</option>
                    </select>
                </form>

                <details class="setting-disclosure">
                    <summary class="setting-row">
                        <span class="setting-label">
                            <i class="fa-regular fa-circle-question" aria-hidden="true"></i>
                            <span>Bantuan &amp; FAQ</span>
                        </span>
                        <i class="fa-solid fa-chevron-right disclosure-chevron" aria-hidden="true"></i>
                    </summary>
                    <p class="disclosure-content">Untuk bantuan, silakan hubungi customer service RasaSpot.</p>
                </details>

                <details class="setting-disclosure">
                    <summary class="setting-row">
                        <span class="setting-label">
                            <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                            <span>Tentang Aplikasi</span>
                        </span>
                        <i class="fa-solid fa-chevron-right disclosure-chevron" aria-hidden="true"></i>
                    </summary>
                    <div class="disclosure-content">
                        <p>RasaSpot membantu Anda mencari, menemukan, dan menikmati makanan favorit.</p>
                        <details class="admin-password-details" id="admin-password">
                            <summary>Ganti password admin (<?= e($adminUser['email'] ?? '') ?>)</summary>
                            <form action="<?= e(app_url('actions/admin/change-password.php')) ?>" method="post">
                                <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                                <label class="admin-field">
                                    <span>Password Saat Ini</span>
                                    <input name="current_password" type="password" autocomplete="current-password" maxlength="72" required>
                                </label>
                                <label class="admin-field">
                                    <span>Password Baru (minimal 8 karakter)</span>
                                    <input name="new_password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
                                </label>
                                <label class="admin-field">
                                    <span>Konfirmasi Password Baru</span>
                                    <input name="confirm_password" type="password" autocomplete="new-password" minlength="8" maxlength="72" required>
                                </label>
                                <button class="admin-button" type="submit">Perbarui Password</button>
                            </form>
                        </details>
                    </div>
                </details>
            </section>
<?php require __DIR__ . '/../../components/admin/shell-end.php'; ?>
