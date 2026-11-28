<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/address-repository.php';
require_once __DIR__ . '/../../repositories/cart-repository.php';
require_once __DIR__ . '/../../repositories/settings-repository.php';

requireAuth();

$user = getAuthUser();
$settings = getSettings();
$currentPage = 'cart';
$items = getCartItems();
$total = getCartTotal($items);
$addresses = getUserAddresses((int) $user['id']);
$message = $_SESSION['checkout_message'] ?? '';
unset($_SESSION['checkout_message']);

if ($items === []) {
    header('Location: ' . app_url('pages/cart/index.php'));
    exit;
}

if (!isset($_SESSION['checkout_token'])) {
    $_SESSION['checkout_token'] = bin2hex(random_bytes(32));
}
$checkoutToken = $_SESSION['checkout_token'];
$selectedAddressId = (int) ($_SESSION['checkout_address_id'] ?? ($addresses[0]['id'] ?? 0));
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - RasaSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= e(app_url('styles/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/components/sidebar.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/pages/checkout.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/themes.css')) ?>">
</head>
<body data-theme="<?= e($settings['theme']) ?>">
    <div class="app-container">
        <div class="main-layout">
            <?php require __DIR__ . '/../../components/sidebar.php'; ?>

            <main class="checkout-content">
                <h1 class="checkout-title">Checkout</h1>
                <ol class="checkout-steps" aria-label="Tahapan pemesanan">
                    <li class="complete"><i class="fa-regular fa-circle-dot" aria-hidden="true"></i><span>Alamat</span></li>
                    <li class="complete"><i class="fa-regular fa-clipboard" aria-hidden="true"></i><span>Pesanan</span></li>
                    <li class="active"><i class="fa-regular fa-credit-card" aria-hidden="true"></i><span>Pembayaran</span></li>
                </ol>

                <?php if ($message !== ''): ?>
                    <p class="checkout-message" role="alert"><?= e($message) ?></p>
                <?php endif; ?>

                <?php if ($addresses === []): ?>
                    <section class="checkout-no-address">
                        <h2>Tambahkan alamat pengiriman</h2>
                        <p>Simpan alamat terlebih dahulu sebelum membuat pesanan.</p>
                        <a class="checkout-button" href="<?= e(app_url('pages/users/address.php?mode=add')) ?>">Tambah Alamat</a>
                    </section>
                <?php else: ?>
                    <div class="checkout-layout">
                    <form id="checkout-form" class="checkout-form" action="<?= e(app_url('actions/orders/checkout.php')) ?>" method="post">
                        <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                        <input type="hidden" name="checkout_token" value="<?= e($checkoutToken) ?>">

                        <section class="checkout-address">
                            <h2>Alamat Pesanan</h2>
                            <label for="address-id">Pilih alamat pengiriman</label>
                            <select id="address-id" name="address_id" required>
                                <?php foreach ($addresses as $address): ?>
                                    <option value="<?= e((string) $address['id']) ?>" <?= $selectedAddressId === (int) $address['id'] ? 'selected' : '' ?>>
                                        <?= e($address['name'] . ' - ' . $address['location']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <p><?= e($user['name']) ?> · <?= e($user['phone']) ?></p>
                            <a href="<?= e(app_url('pages/users/address.php?mode=add')) ?>">Tambah alamat baru</a>
                        </section>

                        <section class="checkout-payment">
                            <h2>Metode Pembayaran</h2>
                            <?php
                            $paymentMethods = [
                                'ewallet' => 'E-Wallet (OVO, GoPay, DANA)',
                                'card' => 'Kartu Kredit / Debit',
                                'bank_transfer' => 'Transfer Bank',
                                'cash' => 'Cash',
                            ];
                            ?>
                            <?php foreach ($paymentMethods as $value => $label): ?>
                                <label class="payment-option">
                                    <input type="radio" name="payment_method" value="<?= e($value) ?>" required <?= $value === 'ewallet' ? 'checked' : '' ?>>
                                    <span><?= e($label) ?></span>
                                </label>
                            <?php endforeach; ?>
                            <p class="payment-note">Pembayaran diproses sebagai simulasi untuk pemesanan.</p>
                        </section>
                    </form>

                    <aside class="checkout-summary">
                        <h2>Ringkasan Pesanan</h2>
                        <ul>
                            <?php foreach ($items as $item): ?>
                                <li>
                                    <span><?= e($item['name']) ?> × <?= e((string) $item['quantity']) ?></span>
                                    <span>Rp <?= e(number_format($item['line_total'], 0, ',', '.')) ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                        <div class="checkout-total">
                            <span>Total</span>
                            <strong>Rp <?= e(number_format($total, 0, ',', '.')) ?></strong>
                        </div>
                        <button class="checkout-button" type="submit" form="checkout-form">Bayar &amp; Buat Pesanan</button>
                        <p class="checkout-xp-note">Pesanan berhasil akan mendapatkan 100 XP.</p>
                    </aside>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>
</body>
</html>
