<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/settings-repository.php';

sessionStart();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('pages/settings/index.php'));
    exit;
}

if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['settings_message'] = [
        'type' => 'error',
    ];
    header('Location: ' . app_url('pages/settings/index.php'));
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
    $_SESSION['settings_message'] = [
        'type' => 'error',
    ];
} else {
    $_SESSION['settings_message'] = [
        'type' => 'success',
    ];
}

header('Location: ' . app_url('pages/settings/index.php'));
exit;
