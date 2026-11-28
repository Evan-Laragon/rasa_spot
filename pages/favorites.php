<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../middleware/security-headers.php';
require_once __DIR__ . '/../repositories/favorite-repository.php';
require_once __DIR__ . '/../repositories/settings-repository.php';

$settings = getSettings();
$user = getAuthUser();
$favoriteIds = getFavoriteIds($user === null ? null : (int) $user['id']);
$menus = array_values(array_filter(array_map('findMenuById', $favoriteIds)));
$currentPage = 'favorites';
$returnTo = 'favorites';
$message = $_SESSION['favorite_message'] ?? null;
unset($_SESSION['favorite_message']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorit - RasaSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= e(app_url('styles/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/components/sidebar.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/pages/search-menu.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/themes.css')) ?>">
</head>
<body data-theme="<?= e($settings['theme']) ?>">
    <div class="app-container">
        <main class="main-layout">
            <?php require __DIR__ . '/../components/sidebar.php'; ?>

            <section class="content-area favorites-content">
                <header class="favorites-header">
                    <div>
                        <p class="favorites-eyebrow">Menu yang kamu suka</p>
                        <h1 class="page-title">Favorit</h1>
                    </div>
                    <a class="favorites-browse-link" href="<?= e(app_url('pages/search/search-menu.php')) ?>">
                        <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                        Cari Menu
                    </a>
                </header>

                <?php if (is_array($message)): ?>
                    <p class="favorite-message <?= e($message['type']) ?>" role="<?= $message['type'] === 'error' ? 'alert' : 'status' ?>">
                        <?= e($message['text'] ?? '') ?>
                    </p>
                <?php endif; ?>

                <?php if ($menus === []): ?>
                    <section class="favorites-empty">
                        <i class="fa-regular fa-heart" aria-hidden="true"></i>
                        <h2>Belum ada menu favorit</h2>
                        <p>Tekan ikon love pada menu untuk menyimpannya di sini.</p>
                        <a class="favorites-browse-link" href="<?= e(app_url('pages/search/search-menu.php')) ?>">Jelajahi Menu</a>
                    </section>
                <?php else: ?>
                    <p class="favorites-count"><?= count($menus) ?> menu favorit</p>
                    <div class="menu-grid">
                        <?php foreach ($menus as $menu): ?>
                            <?php require __DIR__ . '/../components/menu-card.php'; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>
</html>
