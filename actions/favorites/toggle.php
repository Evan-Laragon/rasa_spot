<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/favorite-repository.php';

sessionStart();

$returnTo = is_string($_POST['return_to'] ?? null) ? $_POST['return_to'] : 'search';
$returnQuery = is_string($_POST['return_query'] ?? null) ? trim($_POST['return_query']) : '';
$redirectPath = $returnTo === 'favorites'
    ? 'pages/favorites.php'
    : 'pages/search/search-menu.php' . ($returnQuery !== '' ? '?q=' . rawurlencode(substr($returnQuery, 0, 100)) : '');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('pages/search/search-menu.php'));
    exit;
}

if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['favorite_message'] = ['type' => 'error', 'text' => 'Sesi formulir kedaluwarsa. Silakan coba lagi.'];
    header('Location: ' . app_url($redirectPath));
    exit;
}

$productId = is_string($_POST['product_id'] ?? null) ? $_POST['product_id'] : '';
$operation = is_string($_POST['operation'] ?? null) ? $_POST['operation'] : '';
$menu = findMenuById($productId);

if ($menu === null || !in_array($operation, ['add', 'remove'], true)) {
    http_response_code(400);
    exit('Permintaan favorit tidak valid.');
}

$user = getAuthUser();
$userId = $user === null ? null : (int) $user['id'];

try {
    setFavoriteStatus($userId, $productId, $operation === 'add');
    $_SESSION['favorite_message'] = [
        'type' => 'success',
        'text' => $operation === 'add'
            ? $menu['name'] . ' ditambahkan ke favorit.'
            : $menu['name'] . ' dihapus dari favorit.',
    ];
} catch (PDOException $exception) {
    error_log($exception->__toString());
    $_SESSION['favorite_message'] = ['type' => 'error', 'text' => 'Favorit belum dapat diperbarui. Silakan coba lagi.'];
} catch (RuntimeException $exception) {
    error_log($exception->__toString());
    $_SESSION['favorite_message'] = ['type' => 'error', 'text' => 'Favorit belum dapat diperbarui. Pastikan database sudah dikonfigurasi.'];
} catch (InvalidArgumentException $exception) {
    http_response_code(400);
    exit('Menu favorit tidak valid.');
}

header('Location: ' . app_url($redirectPath));
exit;
