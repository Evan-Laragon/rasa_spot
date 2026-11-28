<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/admin-repository.php';

sessionStart();
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('pages/admin/users.php'));
    exit;
}

if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['admin_message'] = ['type' => 'error', 'text' => 'Sesi formulir kedaluwarsa. Silakan coba lagi.'];
    header('Location: ' . app_url('pages/admin/users.php'));
    exit;
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
$name = is_string($_POST['name'] ?? null) ? trim($_POST['name']) : '';
$phone = is_string($_POST['phone'] ?? null) ? trim($_POST['phone']) : '';
$email = is_string($_POST['email'] ?? null) ? strtolower(trim($_POST['email'])) : '';
$nameLength = preg_match_all('/./us', $name, $matches);
$errors = [];

if ($id === false || $id === null || $id < 1) {
    $errors[] = 'ID pengguna tidak valid.';
}
if ($name === '' || $nameLength === false || $nameLength > 100) {
    $errors[] = 'Nama wajib diisi dan maksimal 100 karakter.';
}
if (
    $phone === ''
    || strlen($phone) > 20
    || !preg_match('/^[+0-9 ()-]+$/', $phone)
    || strlen(preg_replace('/\D/', '', $phone)) < 8
    || strlen(preg_replace('/\D/', '', $phone)) > 15
) {
    $errors[] = 'Nomor telepon tidak valid.';
}
if ($email === '' || strlen($email) > 254 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Alamat email tidak valid.';
}

if ($errors !== []) {
    $_SESSION['admin_message'] = ['type' => 'error', 'text' => implode(' ', $errors)];
    header('Location: ' . app_url('pages/admin/users.php' . ($id > 0 ? '?edit=' . $id : '')));
    exit;
}

try {
    if (findAdminCustomer($id) === null) {
        http_response_code(404);
        exit('Pengguna tidak ditemukan.');
    }

    updateAdminCustomer($id, $name, $phone, $email);
    $_SESSION['admin_message'] = ['type' => 'success', 'text' => 'Data pengguna berhasil diperbarui.'];
} catch (PDOException $exception) {
    if ($exception->getCode() === '23000') {
        $_SESSION['admin_message'] = ['type' => 'error', 'text' => 'Email sudah digunakan akun lain.'];
    } else {
        error_log($exception->__toString());
        $_SESSION['admin_message'] = ['type' => 'error', 'text' => 'Data pengguna belum dapat diperbarui. Silakan coba lagi.'];
    }
} catch (RuntimeException $exception) {
    error_log($exception->__toString());
    $_SESSION['admin_message'] = ['type' => 'error', 'text' => 'Data pengguna belum dapat diperbarui.'];
}

header('Location: ' . app_url('pages/admin/users.php'));
exit;
