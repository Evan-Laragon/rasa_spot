<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/user-repository.php';
require_once __DIR__ . '/../../validations/auth-validation.php';

sessionStart();
requireGuest();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('pages/auth/register.php'));
    exit;
}

if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['errors'] = ['form' => 'Sesi formulir kedaluwarsa. Silakan coba lagi.'];
    header('Location: ' . app_url('pages/auth/register.php'));
    exit;
}

$request = getRegisterRequest($_POST);
$errors = validateRegister($request);

if ($errors === []) {
    try {
        if (isEmailTaken($request['email'])) {
            $errors['email'] = 'Email sudah terdaftar.';
        } else {
            createUser([
                'name' => $request['name'],
                'phone' => $request['phone'],
                'email' => $request['email'],
                'password' => password_hash($request['password'], PASSWORD_DEFAULT),
            ]);
        }
    } catch (PDOException $exception) {
        if ($exception->getCode() !== '23000') {
            error_log($exception->__toString());
            $_SESSION['errors'] = ['form' => 'Pendaftaran belum dapat diproses. Pastikan database sudah dikonfigurasi.'];
            header('Location: ' . app_url('pages/auth/register.php'));
            exit;
        }

        $errors['email'] = 'Email sudah terdaftar.';
    } catch (RuntimeException $exception) {
        error_log($exception->__toString());
        $_SESSION['errors'] = ['form' => 'Pendaftaran belum dapat diproses. Pastikan database sudah dikonfigurasi.'];
        header('Location: ' . app_url('pages/auth/register.php'));
        exit;
    }
}

if ($errors !== []) {
    $_SESSION['errors'] = $errors;
    $_SESSION['old'] = [
        'name' => $request['name'],
        'phone' => $request['phone_local'],
        'country_code' => $request['country_code'],
        'email' => $request['email'],
    ];
    header('Location: ' . app_url('pages/auth/register.php'));
    exit;
}

$_SESSION['success'] = 'Akun berhasil dibuat. Silakan login.';
header('Location: ' . app_url('pages/auth/login.php'));
exit;
