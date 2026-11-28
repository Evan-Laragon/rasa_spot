<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/order-repository.php';

requireAuth();

$user = getAuthUser();
$orderCode = is_string($_GET['code'] ?? null) ? trim($_GET['code']) : '';
$order = $orderCode === '' ? null : findUserOrderByCode($orderCode, (int) $user['id']);

if ($order === null) {
    header('Location: ' . app_url('pages/orders/index.php'));
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesanan Berhasil - RasaSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(app_url('styles/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/pages/order-success.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/themes.css')) ?>">
</head>
<body data-theme="light" data-order-success="true">
    <div class="app-container">
        <main class="order-success">
            <div class="success-check" aria-hidden="true"><span>✓</span></div>
            <h1>Pesanan Berhasil</h1>
            <p>Terima kasih, pesanan kamu berhasil diproses.</p>
            <p class="success-xp">Kamu mendapatkan <?= e((string) $order['experience_points']) ?> XP.</p>
            <p class="success-order-code"><?= e($order['order_code']) ?></p>
            <div class="success-actions">
                <a class="success-button" href="<?= e(app_url('pages/orders/index.php')) ?>">Lihat Pesanan</a>
                <a class="success-button secondary" href="<?= e(app_url('index.php')) ?>">Beranda</a>
            </div>
            <p class="success-payment-note">Status pembayaran dicatat sebagai simulasi.</p>
        </main>
    </div>
    <?php require __DIR__ . '/../../components/idle-picker-reminder.php'; ?>
</body>
</html>
