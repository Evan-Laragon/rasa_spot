<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/order-repository.php';
require_once __DIR__ . '/../../repositories/settings-repository.php';

requireAuth();

$user = getAuthUser();
$settings = getSettings();
$currentPage = 'cart';
$orders = getUserOrders((int) $user['id']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Saya - RasaSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= e(app_url('styles/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/components/sidebar.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/pages/orders.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/themes.css')) ?>">
</head>
<body data-theme="<?= e($settings['theme']) ?>">
    <div class="app-container">
        <div class="main-layout">
            <?php require __DIR__ . '/../../components/sidebar.php'; ?>

            <main class="orders-content">
                <h1>Pesanan Saya</h1>
                <?php if ($orders === []): ?>
                    <p class="orders-empty">Belum ada pesanan.</p>
                    <a class="orders-button" href="<?= e(app_url('pages/search/search-menu.php')) ?>">Cari Makanan</a>
                <?php else: ?>
                    <div class="orders-list">
                        <?php foreach ($orders as $order): ?>
                            <?php $details = findUserOrderByCode($order['order_code'], (int) $user['id']); ?>
                            <?php if ($details !== null): ?>
                                <article class="order-card">
                                    <header>
                                        <div>
                                            <h2><?= e($details['order_code']) ?></h2>
                                            <p><?= e(date('d/m/Y H:i', strtotime($details['created_at']))) ?></p>
                                        </div>
                                        <span class="order-status"><?= e(ucfirst($details['status'])) ?></span>
                                    </header>
                                    <ul>
                                        <?php foreach ($details['items'] as $item): ?>
                                            <li>
                                                <img src="<?= e(app_url('assets/image/' . $item['product_image'])) ?>" alt="">
                                                <span><?= e($item['product_name']) ?> × <?= e((string) $item['quantity']) ?></span>
                                                <strong>Rp <?= e(number_format($item['unit_price'] * $item['quantity'], 0, ',', '.')) ?></strong>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <footer>
                                        <span>Total</span>
                                        <strong>Rp <?= e(number_format($details['total_amount'], 0, ',', '.')) ?></strong>
                                        <span class="order-xp">+<?= e((string) $details['experience_points']) ?> XP</span>
                                    </footer>
                                </article>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>
</body>
</html>
