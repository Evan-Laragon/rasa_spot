<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/restaurant-repository.php';

sessionStart();
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('pages/admin/restaurants.php'));
    exit;
}

if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['admin_message'] = ['type' => 'error', 'text' => 'Sesi formulir kedaluwarsa. Silakan coba lagi.'];
    header('Location: ' . app_url('pages/admin/restaurants.php'));
    exit;
}

$id = filter_var($_POST['id'] ?? 0, FILTER_VALIDATE_INT);
$name = is_string($_POST['name'] ?? null) ? trim($_POST['name']) : '';
$category = is_string($_POST['category'] ?? null) ? trim($_POST['category']) : '';
$rating = is_string($_POST['rating'] ?? null) || is_numeric($_POST['rating'] ?? null)
    ? (float) $_POST['rating']
    : -1;
$activeValue = is_string($_POST['is_active'] ?? null) ? $_POST['is_active'] : '';
$nameLength = preg_match_all('/./us', $name, $matches);
$categoryLength = preg_match_all('/./us', $category, $matches);
$errors = [];

if ($id === false || $id < 0) {
    $errors[] = 'ID restoran tidak valid.';
}
if ($name === '' || $nameLength === false || $nameLength > 100) {
    $errors[] = 'Nama restoran wajib diisi dan maksimal 100 karakter.';
}
if ($category === '' || $categoryLength === false || $categoryLength > 60) {
    $errors[] = 'Kategori wajib diisi dan maksimal 60 karakter.';
}
if (!is_finite($rating) || $rating < 0 || $rating > 5) {
    $errors[] = 'Rating harus berada di antara 0 sampai 5.';
}
if (!in_array($activeValue, ['0', '1'], true)) {
    $errors[] = 'Status restoran tidak valid.';
}

if ($errors !== []) {
    $_SESSION['admin_message'] = ['type' => 'error', 'text' => implode(' ', $errors)];
    header('Location: ' . app_url('pages/admin/restaurants.php' . ($id > 0 ? '?edit=' . $id : '')));
    exit;
}

try {
    if ($id > 0 && findRestaurantById($id) === null) {
        http_response_code(404);
        exit('Restoran tidak ditemukan.');
    }

    saveRestaurant([
        'id' => $id,
        'name' => $name,
        'category' => $category,
        'rating' => $rating,
        'is_active' => (int) $activeValue,
    ]);
    $_SESSION['admin_message'] = ['type' => 'success', 'text' => 'Data restoran berhasil disimpan.'];
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000') {
        $_SESSION['admin_message'] = ['type' => 'error', 'text' => 'Nama restoran sudah terdaftar.'];
    } else {
        error_log($exception->__toString());
        $_SESSION['admin_message'] = ['type' => 'error', 'text' => 'Restoran belum dapat disimpan. Silakan coba lagi.'];
    }
} catch (RuntimeException $exception) {
    error_log($exception->__toString());
    $_SESSION['admin_message'] = ['type' => 'error', 'text' => 'Restoran belum dapat disimpan. Pastikan database sudah dikonfigurasi.'];
}

header('Location: ' . app_url('pages/admin/restaurants.php'));
exit;
