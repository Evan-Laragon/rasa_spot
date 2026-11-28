<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/settings-repository.php';

sessionStart();
$isAdminRequest = isAdmin();
$settingsPage = $isAdminRequest ? 'pages/admin/settings.php' : 'pages/settings/index.php';
$messageKey = $isAdminRequest ? 'admin_message' : 'settings_message';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url($settingsPage));
    exit;
}

if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION[$messageKey] = [
        'type' => 'error',
        'text' => 'Sesi formulir kedaluwarsa. Silakan coba lagi.',
    ];
    header('Location: ' . app_url($settingsPage));
    exit;
}

$name = is_string($_POST['setting'] ?? null) ? $_POST['setting'] : '';
$value = is_string($_POST['value'] ?? null) ? $_POST['value'] : '';

if (!in_array($name, ['notifications', 'theme', 'language'], true)) {
    http_response_code(400);
    exit('Pengaturan tidak valid.');
}

if ($name === 'notifications' && !isset($_POST['value'])) {
    $value = 'off';
}

if (!updateSetting($name, $value)) {
    $_SESSION[$messageKey] = [
        'type' => 'error',
        'text' => 'Pengaturan tidak valid. Silakan coba lagi.',
    ];
} else {
    $_SESSION[$messageKey] = [
        'type' => 'success',
        'text' => 'Pengaturan berhasil disimpan.',
    ];
}

header('Location: ' . app_url($settingsPage));
exit;
