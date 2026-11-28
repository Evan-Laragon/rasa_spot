<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/menu-repository.php';

sessionStart();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('pages/cart/index.php'));
    exit;
}

if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['cart_message'] = ['type' => 'error', 'text' => 'Sesi formulir kedaluwarsa. Silakan coba lagi.'];
    header('Location: ' . app_url('pages/cart/index.php'));
    exit;
}

$productId = is_string($_POST['product_id'] ?? null) ? $_POST['product_id'] : '';
$operation = is_string($_POST['operation'] ?? null) ? $_POST['operation'] : '';
$menu = findMenuById($productId);
$cart = is_array($_SESSION['cart'] ?? null) ? $_SESSION['cart'] : [];

if ($menu === null || !isset($cart[$productId])) {
    http_response_code(400);
    exit('Item keranjang tidak valid.');
}

$quantity = (int) $cart[$productId];
if ($operation === 'increase') {
    $cart[$productId] = min(99, $quantity + 1);
} elseif ($operation === 'decrease') {
    if ($quantity <= 1) {
        unset($cart[$productId]);
    } else {
        $cart[$productId] = $quantity - 1;
    }
} elseif ($operation === 'remove') {
    unset($cart[$productId]);
} else {
    http_response_code(400);
    exit('Operasi keranjang tidak valid.');
}

$_SESSION['cart'] = $cart;
unset($_SESSION['checkout_token']);
header('Location: ' . app_url('pages/cart/index.php'));
exit;
