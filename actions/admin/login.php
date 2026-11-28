<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/user-repository.php';
require_once __DIR__ . '/../../validations/auth-validation.php';

sessionStart();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('pages/admin/login.php'));
    exit;
}

if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['admin_login_errors'] = ['form' => 'Sesi formulir kedaluwarsa. Silakan coba lagi.'];
    header('Location: ' . app_url('pages/admin/login.php'));
    exit;
}

$request = getLoginRequest($_POST);
$errors = validateLogin($request);

if ($errors !== []) {
    $_SESSION['admin_login_errors'] = $errors;
    $_SESSION['admin_login_email'] = $request['email'];
    header('Location: ' . app_url('pages/admin/login.php'));
    exit;
}

try {
    $user = findUserByEmail($request['email']);
} catch (PDOException $exception) {
    error_log($exception->__toString());
    $_SESSION['admin_login_errors'] = ['form' => 'Login admin belum dapat diproses. Pastikan database sudah dikonfigurasi.'];
    $_SESSION['admin_login_email'] = $request['email'];
    header('Location: ' . app_url('pages/admin/login.php'));
    exit;
} catch (RuntimeException $exception) {
    error_log($exception->__toString());
    $_SESSION['admin_login_errors'] = ['form' => 'Login admin belum dapat diproses. Pastikan database sudah dikonfigurasi.'];
    $_SESSION['admin_login_email'] = $request['email'];
    header('Location: ' . app_url('pages/admin/login.php'));
    exit;
}

if (
    $user === null
    || (int) $user['is_admin'] !== 1
    || !password_verify($request['password'], $user['password'])
) {
    $_SESSION['admin_login_errors'] = ['login' => 'Email atau password admin salah.'];
    $_SESSION['admin_login_email'] = $request['email'];
    header('Location: ' . app_url('pages/admin/login.php'));
    exit;
}

session_regenerate_id(true);
$_SESSION['user'] = [
    'id' => (int) $user['id'],
    'name' => $user['name'],
    'phone' => $user['phone'],
    'email' => $user['email'],
    'profile_photo' => $user['profile_photo'],
    'is_admin' => 1,
];
unset(
    $_SESSION['csrf_token'],
    $_SESSION['errors'],
    $_SESSION['old'],
    $_SESSION['admin_login_errors'],
    $_SESSION['admin_login_email']
);

header('Location: ' . app_url('pages/admin/index.php'));
exit;
