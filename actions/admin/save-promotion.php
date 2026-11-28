<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/promotion-repository.php';

sessionStart();
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('pages/admin/promos.php'));
    exit;
}

if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['admin_message'] = ['type' => 'error', 'text' => 'Sesi formulir kedaluwarsa. Silakan coba lagi.'];
    header('Location: ' . app_url('pages/admin/promos.php'));
    exit;
}

$id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
$title = is_string($_POST['title'] ?? null) ? trim($_POST['title']) : '';
$titleLength = preg_match_all('/./us', $title, $matches);
$discount = filter_var($_POST['discount_percent'] ?? null, FILTER_VALIDATE_INT);
$activeValue = is_string($_POST['is_active'] ?? null) ? $_POST['is_active'] : '';
$errors = [];

if ($id === false || $id < 0) {
    $errors[] = 'ID promo tidak valid.';
}
if ($title === '' || $titleLength === false || $titleLength > 100) {
    $errors[] = 'Nama promo wajib diisi dan maksimal 100 karakter.';
}
if ($discount === false || $discount < 1 || $discount > 100) {
    $errors[] = 'Diskon harus berada di antara 1 sampai 100 persen.';
}
if (!in_array($activeValue, ['0', '1'], true)) {
    $errors[] = 'Status promo tidak valid.';
}

if ($errors !== []) {
    $_SESSION['admin_message'] = ['type' => 'error', 'text' => implode(' ', $errors)];
    header('Location: ' . app_url('pages/admin/promos.php' . ($id > 0 ? '?edit=' . $id : '')));
    exit;
}

try {
    if ($id > 0 && findPromotionById($id) === null) {
        http_response_code(404);
        exit('Promo tidak ditemukan.');
    }

    savePromotion([
        'id' => $id,
        'title' => $title,
        'discount_percent' => $discount,
        'is_active' => (int) $activeValue,
    ]);
    $_SESSION['admin_message'] = ['type' => 'success', 'text' => 'Promo berhasil disimpan.'];
} catch (PDOException $exception) {
    error_log($exception->__toString());
    $_SESSION['admin_message'] = ['type' => 'error', 'text' => 'Promo belum dapat disimpan. Silakan coba lagi.'];
} catch (RuntimeException $exception) {
    error_log($exception->__toString());
    $_SESSION['admin_message'] = ['type' => 'error', 'text' => 'Promo belum dapat disimpan. Pastikan database sudah dikonfigurasi.'];
}

header('Location: ' . app_url('pages/admin/promos.php'));
exit;
