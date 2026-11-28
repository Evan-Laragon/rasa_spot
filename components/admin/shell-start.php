<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($adminPageTitle) ?> - Admin RasaSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php if ($adminCurrentPage === 'settings'): ?>
        <link rel="stylesheet" href="<?= e(app_url('styles/pages/settings.css')) ?>">
    <?php endif; ?>
    <link rel="stylesheet" href="<?= e(app_url('styles/pages/admin.css')) ?>">
</head>
<body class="admin-body"<?= isset($settings['theme']) ? ' data-theme="' . e($settings['theme']) . '"' : '' ?>>
    <div class="admin-app">
        <?php require __DIR__ . '/sidebar.php'; ?>
        <main class="admin-main admin-main-<?= e($adminCurrentPage) ?>">
            <header class="admin-page-header">
                <div>
                    <?php if ($adminCurrentPage !== 'settings'): ?>
                        <p class="admin-eyebrow">Admin RasaSpot</p>
                    <?php endif; ?>
                    <h1><?= e($adminPageTitle) ?></h1>
                </div>
                <span class="admin-header-user"><?= e($adminUser['email'] ?? '') ?></span>
            </header>
