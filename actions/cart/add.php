<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/menu-repository.php';

sessionStart();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('pages/search/search-menu.php'));
    exit;
}

if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['cart_message'] = ['type' => 'error', 'text' => 'Sesi formulir kedaluwarsa. Silakan coba lagi.'];
    header('Location: ' . app_url('pages/search/search-menu.php'));
    exit;
}

$productId = is_string($_POST['product_id'] ?? null) ? $_POST['product_id'] : '';
$menu = findMenuById($productId);

if ($menu === null) {
    http_response_code(400);
    exit('Produk tidak valid.');
}

$_SESSION['cart'] = is_array($_SESSION['cart'] ?? null) ? $_SESSION['cart'] : [];
$quantity = (int) ($_SESSION['cart'][$productId] ?? 0);

if ($quantity >= 99) {
    $_SESSION['cart_message'] = ['type' => 'error', 'text' => 'Maksimal 99 item untuk setiap menu.'];
} else {
    $_SESSION['cart'][$productId] = $quantity + 1;
    unset($_SESSION['checkout_token']);
    $_SESSION['cart_message'] = ['type' => 'success', 'text' => $menu['name'] . ' ditambahkan ke keranjang.'];
}

header('Location: ' . app_url('pages/cart/index.php'));
exit;
