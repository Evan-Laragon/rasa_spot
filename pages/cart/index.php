<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/settings-repository.php';
require_once __DIR__ . '/../../repositories/cart-repository.php';

$settings = getSettings();
$currentPage = 'cart';
$items = getCartItems();
$total = getCartTotal($items);
$message = $_SESSION['cart_message'] ?? null;
unset($_SESSION['cart_message']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang - RasaSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= e(app_url('styles/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/components/sidebar.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/pages/cart.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/themes.css')) ?>">
</head>
<body data-theme="<?= e($settings['theme']) ?>">
    <div class="app-container">
        <div class="main-layout">
            <?php require __DIR__ . '/../../components/sidebar.php'; ?>

            <main class="cart-content">
                <h1 class="cart-title">Keranjang</h1>
                <?php if (is_array($message)): ?>
                    <p class="cart-message <?= e($message['type']) ?>" role="<?= $message['type'] === 'error' ? 'alert' : 'status' ?>">
                        <?= e($message['text'] ?? '') ?>
                    </p>
                <?php endif; ?>

                <?php if ($items === []): ?>
                    <section class="cart-empty">
                        <i class="fa-solid fa-basket-shopping" aria-hidden="true"></i>
                        <h2>Keranjang masih kosong</h2>
                        <p>Pilih makanan favoritmu untuk mulai memesan.</p>
                        <a class="cart-primary-link" href="<?= e(app_url('pages/search/search-menu.php')) ?>">Cari Makanan</a>
                    </section>
                <?php else: ?>
                    <section class="cart-items" aria-label="Item keranjang">
                        <?php foreach ($items as $item): ?>
                            <article class="cart-item">
                                <img class="cart-item-image" src="<?= e(app_url('assets/image/' . $item['image'])) ?>" alt="<?= e($item['name']) ?>">
                                <div class="cart-item-info">
                                    <h2><?= e($item['name']) ?></h2>
                                    <p>Makanan</p>
                                    <strong><?= e($item['price']) ?></strong>
                                </div>
                                <div class="cart-item-quantity">
                                    <form action="<?= e(app_url('actions/cart/update.php')) ?>" method="post">
                                        <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                                        <input type="hidden" name="product_id" value="<?= e($item['id']) ?>">
                                        <input type="hidden" name="operation" value="decrease">
                                        <button type="submit" aria-label="Kurangi <?= e($item['name']) ?>">−</button>
                                    </form>
                                    <span><?= e((string) $item['quantity']) ?></span>
                                    <form action="<?= e(app_url('actions/cart/update.php')) ?>" method="post">
                                        <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                                        <input type="hidden" name="product_id" value="<?= e($item['id']) ?>">
                                        <input type="hidden" name="operation" value="increase">
                                        <button type="submit" aria-label="Tambah <?= e($item['name']) ?>">+</button>
                                    </form>
                                </div>
                                <strong class="cart-line-total">Rp <?= e(number_format($item['line_total'], 0, ',', '.')) ?></strong>
                                <form class="cart-remove-form" action="<?= e(app_url('actions/cart/update.php')) ?>" method="post">
                                    <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                                    <input type="hidden" name="product_id" value="<?= e($item['id']) ?>">
                                    <input type="hidden" name="operation" value="remove">
                                    <button type="submit" aria-label="Hapus <?= e($item['name']) ?>"><i class="fa-regular fa-trash-can" aria-hidden="true"></i></button>
                                </form>
                            </article>
                        <?php endforeach; ?>
                    </section>

                    <section class="cart-summary">
                        <div>
                            <h2>Ringkasan Pesanan</h2>
                            <p><?= count($items) ?> jenis makanan</p>
                        </div>
                        <strong>Total: Rp <?= e(number_format($total, 0, ',', '.')) ?></strong>
                        <a class="cart-primary-link" href="<?= e(app_url('pages/orders/checkout.php')) ?>">Lanjutkan Pemesanan</a>
                    </section>
                <?php endif; ?>
            </main>
        </div>
    </div>
</body>
</html>
