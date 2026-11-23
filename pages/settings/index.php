<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/settings-repository.php';

$settings = getSettings();
$currentPage = 'settings';
$message = $_SESSION['settings_message'] ?? null;
unset($_SESSION['settings_message']);

$translations = [
    'id' => [
        'title' => 'Pengaturan',
        'notifications' => 'Notifikasi',
        'theme' => 'Tema',
        'language' => 'Bahasa',
        'faq' => 'Bantuan & FAQ',
        'about' => 'Tentang Aplikasi',
        'light' => 'Terang',
        'dark' => 'Gelap',
        'faq_answer' => 'Untuk bantuan, silakan hubungi customer service RasaSpot.',
        'about_answer' => 'RasaSpot membantu Anda mencari, menemukan, dan menikmati makanan favorit.',
        'notification_label' => 'Aktifkan notifikasi',
        'saved' => 'Pengaturan berhasil disimpan.',
        'save_error' => 'Pengaturan tidak valid atau sesi formulir kedaluwarsa. Silakan coba lagi.',
    ],
    'en' => [
        'title' => 'Settings',
        'notifications' => 'Notifications',
        'theme' => 'Theme',
        'language' => 'Language',
        'faq' => 'Help & FAQ',
        'about' => 'About the App',
        'light' => 'Light',
        'dark' => 'Dark',
        'faq_answer' => 'For help, please contact RasaSpot customer service.',
        'about_answer' => 'RasaSpot helps you search, discover, and enjoy your favorite food.',
        'notification_label' => 'Enable notifications',
        'saved' => 'Settings saved successfully.',
        'save_error' => 'Invalid setting or expired form session. Please try again.',
    ],
    'zh' => [
        'title' => '设置',
        'notifications' => '通知',
        'theme' => '主题',
        'language' => '语言',
        'faq' => '帮助与常见问题',
        'about' => '关于应用',
        'light' => '浅色',
        'dark' => '深色',
        'faq_answer' => '如需帮助，请联系 RasaSpot 客户服务。',
        'about_answer' => 'RasaSpot 帮助您搜索、发现并享受喜爱的美食。',
        'notification_label' => '启用通知',
        'saved' => '设置已成功保存。',
        'save_error' => '设置无效或表单会话已过期，请重试。',
    ],
];
$text = $translations[$settings['language']];
$languageNames = [
    'id' => 'Indonesia',
    'en' => 'English',
    'zh' => '中文',
];
?>
<!DOCTYPE html>
<html lang="<?= e($settings['language'] === 'zh' ? 'zh' : $settings['language']) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($text['title']) ?> - RasaSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= e(app_url('styles/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/components/sidebar.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/pages/settings.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/themes.css')) ?>">
</head>
<body data-theme="<?= e($settings['theme']) ?>">
    <div class="app-container">
        <div class="main-layout">
            <?php require __DIR__ . '/../../components/sidebar.php'; ?>

            <main class="settings-content">
                <h1 class="settings-title"><?= e($text['title']) ?></h1>

                <?php if (is_array($message)): ?>
                    <p class="settings-message <?= e($message['type']) ?>" role="<?= $message['type'] === 'error' ? 'alert' : 'status' ?>">
                        <?= e($message['type'] === 'error' ? $text['save_error'] : $text['saved']) ?>
                    </p>
                <?php endif; ?>

                <section class="settings-list" aria-label="<?= e($text['title']) ?>">
                    <form class="setting-row" action="<?= e(app_url('actions/settings/update.php')) ?>" method="post">
                        <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                        <input type="hidden" name="setting" value="notifications">
                        <label class="setting-label" for="notifications">
                            <i class="fa-regular fa-bell" aria-hidden="true"></i>
                            <span><?= e($text['notifications']) ?></span>
                        </label>
                        <label class="switch" aria-label="<?= e($text['notification_label']) ?>">
                            <input id="notifications" name="value" type="checkbox" value="on" <?= $settings['notifications'] ? 'checked' : '' ?> onchange="this.form.submit()">
                            <span class="switch-slider"></span>
                        </label>
                    </form>

                    <form class="setting-row" action="<?= e(app_url('actions/settings/update.php')) ?>" method="post">
                        <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                        <input type="hidden" name="setting" value="theme">
                        <label class="setting-label" for="theme">
                            <i class="fa-regular fa-lightbulb" aria-hidden="true"></i>
                            <span><?= e($text['theme']) ?></span>
                        </label>
                        <select id="theme" name="value" class="setting-select" onchange="this.form.submit()">
                            <option value="light" <?= $settings['theme'] === 'light' ? 'selected' : '' ?>><?= e($text['light']) ?></option>
                            <option value="dark" <?= $settings['theme'] === 'dark' ? 'selected' : '' ?>><?= e($text['dark']) ?></option>
                        </select>
                    </form>

                    <form class="setting-row" action="<?= e(app_url('actions/settings/update.php')) ?>" method="post">
                        <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                        <input type="hidden" name="setting" value="language">
                        <label class="setting-label" for="language">
                            <i class="fa-solid fa-globe" aria-hidden="true"></i>
                            <span><?= e($text['language']) ?></span>
                        </label>
                        <select id="language" name="value" class="setting-select" onchange="this.form.submit()">
                            <?php foreach ($languageNames as $code => $name): ?>
                                <option value="<?= e($code) ?>" <?= $settings['language'] === $code ? 'selected' : '' ?>><?= e($name) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </form>

                    <details class="setting-disclosure">
                        <summary class="setting-row">
                            <span class="setting-label">
                                <i class="fa-regular fa-circle-question" aria-hidden="true"></i>
                                <span><?= e($text['faq']) ?></span>
                            </span>
                            <i class="fa-solid fa-chevron-right disclosure-chevron" aria-hidden="true"></i>
                        </summary>
                        <p class="disclosure-content"><?= e($text['faq_answer']) ?></p>
                    </details>

                    <details class="setting-disclosure">
                        <summary class="setting-row">
                            <span class="setting-label">
                                <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
                                <span><?= e($text['about']) ?></span>
                            </span>
                            <i class="fa-solid fa-chevron-right disclosure-chevron" aria-hidden="true"></i>
                        </summary>
                        <p class="disclosure-content"><?= e($text['about_answer']) ?></p>
                    </details>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
