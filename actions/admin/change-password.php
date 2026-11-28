<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/admin-repository.php';
require_once __DIR__ . '/../../repositories/user-repository.php';

sessionStart();
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('pages/admin/settings.php'));
    exit;
}

if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['admin_message'] = ['type' => 'error', 'text' => 'Sesi formulir kedaluwarsa. Silakan coba lagi.'];
    header('Location: ' . app_url('pages/admin/settings.php'));
    exit;
}

$currentPassword = is_string($_POST['current_password'] ?? null) ? $_POST['current_password'] : '';
$newPassword = is_string($_POST['new_password'] ?? null) ? $_POST['new_password'] : '';
$confirmPassword = is_string($_POST['confirm_password'] ?? null) ? $_POST['confirm_password'] : '';
$admin = getAuthUser();
$errors = [];

try {
    $adminRecord = findUserById((int) $admin['id']);
    if ($adminRecord === null || (int) $adminRecord['is_admin'] !== 1) {
        $errors[] = 'Akun admin tidak ditemukan.';
    } elseif (!password_verify($currentPassword, $adminRecord['password'])) {
        $errors[] = 'Password saat ini salah.';
    }

    if (strlen($newPassword) < 8 || strlen($newPassword) > 72) {
        $errors[] = 'Password baru harus terdiri dari 8 sampai 72 karakter.';
    }
    if ($newPassword !== $confirmPassword) {
        $errors[] = 'Konfirmasi password baru tidak cocok.';
    }

    if ($errors === []) {
        updateAdminPassword((int) $admin['id'], password_hash($newPassword, PASSWORD_DEFAULT));
        session_regenerate_id(true);
        $_SESSION['admin_message'] = ['type' => 'success', 'text' => 'Password admin berhasil diperbarui.'];
    } else {
        $_SESSION['admin_message'] = ['type' => 'error', 'text' => implode(' ', $errors)];
    }
} catch (PDOException $exception) {
    error_log($exception->__toString());
    $_SESSION['admin_message'] = ['type' => 'error', 'text' => 'Password belum dapat diperbarui. Silakan coba lagi.'];
} catch (RuntimeException $exception) {
    error_log($exception->__toString());
    $_SESSION['admin_message'] = ['type' => 'error', 'text' => 'Password belum dapat diperbarui. Pastikan database sudah dikonfigurasi.'];
}

header('Location: ' . app_url('pages/admin/settings.php'));
exit;
