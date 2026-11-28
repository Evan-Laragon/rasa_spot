<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/address-repository.php';

sessionStart();
requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('pages/users/address.php'));
    exit;
}

if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['address_message'] = ['type' => 'error', 'text' => 'Sesi formulir kedaluwarsa. Silakan coba lagi.'];
    header('Location: ' . app_url('pages/users/address.php'));
    exit;
}

$authUser = getAuthUser();
$userId = (int) $authUser['id'];
$operation = $_POST['operation'] ?? '';
$addressId = filter_var($_POST['address_id'] ?? 0, FILTER_VALIDATE_INT);
$addressId = $addressId === false ? 0 : (int) $addressId;

try {
    if ($operation === 'delete') {
        deleteUserAddress($addressId, $userId);
        $_SESSION['address_message'] = ['type' => 'success', 'text' => 'Alamat berhasil dihapus.'];
    } else {
        $name = trim((string) ($_POST['name'] ?? ''));
        $location = trim((string) ($_POST['location'] ?? ''));
        $errors = [];

        if ($name === '') {
            $errors['name'] = 'Nama alamat wajib diisi.';
        } elseif (mb_strlen($name) > 100) {
            $errors['name'] = 'Nama alamat maksimal 100 karakter.';
        }

        if ($location === '') {
            $errors['location'] = 'Lokasi alamat wajib diisi.';
        } elseif (mb_strlen($location) > 255) {
            $errors['location'] = 'Lokasi alamat maksimal 255 karakter.';
        }

        if ($errors !== []) {
            $_SESSION['address_errors'] = $errors;
            $_SESSION['address_old'] = ['name' => $name, 'location' => $location];
            $mode = $operation === 'update' ? 'edit' : 'add';
            header('Location: ' . app_url('pages/users/address.php?mode=' . $mode . ($mode === 'edit' ? '&id=' . $addressId : '')));
            exit;
        }

        $address = ['name' => $name, 'location' => $location];
        if ($operation === 'update') {
            if (!updateUserAddress($addressId, $userId, $address)) {
                throw new RuntimeException('Alamat tidak ditemukan.');
            }
            $_SESSION['address_message'] = ['type' => 'success', 'text' => 'Alamat berhasil diperbarui.'];
        } elseif ($operation === 'create') {
            createUserAddress($userId, $address);
            $_SESSION['address_message'] = ['type' => 'success', 'text' => 'Alamat berhasil ditambahkan.'];
        }
    }
} catch (PDOException $exception) {
    error_log($exception->__toString());
    $_SESSION['address_message'] = ['type' => 'error', 'text' => 'Alamat belum dapat disimpan. Pastikan database sudah dikonfigurasi.'];
} catch (RuntimeException $exception) {
    error_log($exception->__toString());
    $_SESSION['address_message'] = ['type' => 'error', 'text' => 'Alamat tidak ditemukan atau belum dapat disimpan.'];
}

header('Location: ' . app_url('pages/users/address.php'));
exit;
