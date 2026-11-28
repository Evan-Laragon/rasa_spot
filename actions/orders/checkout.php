<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/address-repository.php';
require_once __DIR__ . '/../../repositories/cart-repository.php';
require_once __DIR__ . '/../../repositories/order-repository.php';

sessionStart();
requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('pages/orders/checkout.php'));
    exit;
}

if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['checkout_message'] = 'Sesi formulir kedaluwarsa. Silakan coba lagi.';
    header('Location: ' . app_url('pages/orders/checkout.php'));
    exit;
}

$user = getAuthUser();
$userId = (int) $user['id'];
$checkoutToken = is_string($_POST['checkout_token'] ?? null) ? $_POST['checkout_token'] : '';
$sessionToken = $_SESSION['checkout_token'] ?? '';

if (
    $checkoutToken === ''
    || !is_string($sessionToken)
    || !hash_equals($sessionToken, $checkoutToken)
) {
    $_SESSION['checkout_message'] = 'Sesi checkout kedaluwarsa. Silakan buka checkout kembali.';
    header('Location: ' . app_url('pages/cart/index.php'));
    exit;
}

$addressId = filter_var($_POST['address_id'] ?? null, FILTER_VALIDATE_INT);
$paymentMethod = is_string($_POST['payment_method'] ?? null) ? $_POST['payment_method'] : '';
$allowedPaymentMethods = ['ewallet', 'card', 'bank_transfer', 'cash'];
$items = getCartItems();

if ($items === []) {
    header('Location: ' . app_url('pages/cart/index.php'));
    exit;
}

$address = $addressId === false || $addressId === null
    ? null
    : findUserAddress((int) $addressId, $userId);

if ($address === null || !in_array($paymentMethod, $allowedPaymentMethods, true)) {
    $_SESSION['checkout_message'] = $address === null
        ? 'Pilih alamat pengiriman yang valid.'
        : 'Pilih metode pembayaran yang valid.';
    header('Location: ' . app_url('pages/orders/checkout.php'));
    exit;
}

try {
    $order = createUserOrder(
        $userId,
        (string) $user['name'],
        (string) $user['phone'],
        $address['location'],
        $paymentMethod,
        $items,
        $checkoutToken
    );
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000') {
        $existingOrder = findOrderByCheckoutToken($checkoutToken, $userId);
        if ($existingOrder !== null) {
            $order = [
                'id' => $existingOrder['id'],
                'code' => $existingOrder['order_code'],
                'experience_points' => $existingOrder['experience_points'],
            ];
        } else {
            error_log($exception->__toString());
            $_SESSION['checkout_message'] = 'Pesanan belum dapat diproses. Silakan coba lagi.';
            header('Location: ' . app_url('pages/orders/checkout.php'));
            exit;
        }
    } else {
        error_log($exception->__toString());
        $_SESSION['checkout_message'] = 'Pesanan belum dapat diproses. Silakan coba lagi.';
        header('Location: ' . app_url('pages/orders/checkout.php'));
        exit;
    }
} catch (RuntimeException $exception) {
    error_log($exception->__toString());
    $_SESSION['checkout_message'] = 'Pesanan belum dapat diproses. Pastikan database sudah diperbarui.';
    header('Location: ' . app_url('pages/orders/checkout.php'));
    exit;
}

unset($_SESSION['cart'], $_SESSION['checkout_token'], $_SESSION['checkout_address_id']);
header('Location: ' . app_url('pages/orders/success.php?code=' . rawurlencode($order['code'])));
exit;
