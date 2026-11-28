<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/user-repository.php';
require_once __DIR__ . '/../../validations/profile-validation.php';

sessionStart();
requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('pages/users/profile.php'));
    exit;
}

if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['profile_errors'] = ['form' => 'Sesi formulir kedaluwarsa. Silakan coba lagi.'];
    header('Location: ' . app_url('pages/users/profile.php'));
    exit;
}

$authUser = getAuthUser();
$request = getProfileUpdateRequest($_POST);
$errors = validateProfileUpdate($request);

if ($errors === []) {
    try {
        $user = findUserById((int) $authUser['id']);

        if ($user === null) {
            $errors['form'] = 'Akun tidak ditemukan. Silakan login kembali.';
        } elseif (
            $request['new_password'] !== ''
            && !password_verify($request['current_password'], $user['password'])
        ) {
            $errors['current_password'] = 'Password saat ini salah.';
        } elseif (isEmailTakenByAnotherUser($request['email'], (int) $authUser['id'])) {
            $errors['email'] = 'Email sudah digunakan akun lain.';
        } else {
            updateUser((int) $authUser['id'], [
                'name' => $request['name'],
                'email' => $request['email'],
                'phone' => $request['phone'],
                'password' => $request['new_password'] === ''
                    ? $user['password']
                    : password_hash($request['new_password'], PASSWORD_DEFAULT),
            ]);

            $_SESSION['user'] = [
                'id' => (int) $authUser['id'],
                'name' => $request['name'],
                'email' => $request['email'],
                'phone' => $request['phone'],
                'profile_photo' => $user['profile_photo'],
                'is_admin' => (int) ($authUser['is_admin'] ?? 0),
            ];
        }
    } catch (PDOException $exception) {
        if ($exception->getCode() === '23000') {
            $errors['email'] = 'Email sudah digunakan akun lain.';
        } else {
            error_log($exception->__toString());
            $errors['form'] = 'Profil belum dapat disimpan. Silakan coba lagi.';
        }
    } catch (RuntimeException $exception) {
        error_log($exception->__toString());
        $errors['form'] = 'Profil belum dapat disimpan. Pastikan database sudah dikonfigurasi.';
    }
}

if ($errors !== []) {
    $_SESSION['profile_errors'] = $errors;
    $_SESSION['profile_old'] = [
        'name' => $request['name'],
        'email' => $request['email'],
        'phone' => $request['phone'],
    ];
} else {
    $_SESSION['profile_success'] = 'Profil berhasil diperbarui.';
}

header('Location: ' . app_url('pages/users/profile.php'));
exit;
