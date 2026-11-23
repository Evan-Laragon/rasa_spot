<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/user-repository.php';
require_once __DIR__ . '/../../validations/auth-validation.php';

sessionStart();
requireGuest();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('pages/auth/login.php'));
    exit;
}

if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['errors'] = ['form' => 'Sesi formulir kedaluwarsa. Silakan coba lagi.'];
    header('Location: ' . app_url('pages/auth/login.php'));
    exit;
}

$request = getLoginRequest($_POST);
$errors = validateLogin($request);

if ($errors !== []) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = ['email' => $request['email']];
    header('Location: ' . app_url('pages/auth/login.php'));
    exit;
}

try {
    $user = findUserByEmail($request['email']);
} catch (PDOException $exception) {
    error_log($exception->__toString());
    $_SESSION['errors'] = ['form' => 'Login belum dapat diproses. Pastikan database sudah dikonfigurasi.'];
    $_SESSION['old'] = ['email' => $request['email']];
    header('Location: ' . app_url('pages/auth/login.php'));
    exit;
} catch (RuntimeException $exception) {
    error_log($exception->__toString());
    $_SESSION['errors'] = ['form' => 'Login belum dapat diproses. Pastikan database sudah dikonfigurasi.'];
    $_SESSION['old'] = ['email' => $request['email']];
    header('Location: ' . app_url('pages/auth/login.php'));
    exit;
}

if ($user === null || !password_verify($request['password'], $user['password'])) {
    $_SESSION['errors'] = ['login' => 'Email atau password salah.'];
    $_SESSION['old'] = ['email' => $request['email']];
    header('Location: ' . app_url('pages/auth/login.php'));
    exit;
}

session_regenerate_id(true);
$_SESSION['user'] = [
    'id' => (int) $user['id'],
    'name' => $user['name'],
    'phone' => $user['phone'],
    'email' => $user['email'],
];
unset($_SESSION['csrf_token'], $_SESSION['errors'], $_SESSION['old']);

header('Location: ' . app_url('index.php'));
exit;
