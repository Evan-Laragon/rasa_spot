<?php

function getProfileUpdateRequest(array $request): array
{
    $phone = is_string($request['phone'] ?? null) ? trim($request['phone']) : '';
    $normalizedPhone = preg_replace('/[\s().-]/', '', $phone);

    return [
        'name' => is_string($request['name'] ?? null) ? trim($request['name']) : '',
        'email' => is_string($request['email'] ?? null) ? strtolower(trim($request['email'])) : '',
        'phone' => $normalizedPhone === null ? '' : $normalizedPhone,
        'current_password' => is_string($request['current_password'] ?? null)
            ? $request['current_password']
            : '',
        'new_password' => is_string($request['new_password'] ?? null)
            ? $request['new_password']
            : '',
        'confirm_password' => is_string($request['confirm_password'] ?? null)
            ? $request['confirm_password']
            : '',
    ];
}

function validateProfileUpdate(array $request): array
{
    $errors = [];
    $nameLength = preg_match_all('/./us', $request['name'], $matches);

    if ($request['name'] === '') {
        $errors['name'] = 'Nama wajib diisi.';
    } elseif ($nameLength === false || $nameLength > 100) {
        $errors['name'] = 'Nama maksimal 100 karakter.';
    }

    if ($request['email'] === '') {
        $errors['email'] = 'Email wajib diisi.';
    } elseif (strlen($request['email']) > 254 || !filter_var($request['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email tidak valid.';
    }

    if (!preg_match('/^\+?\d{8,15}$/', $request['phone'])) {
        $errors['phone'] = 'Nomor telepon harus terdiri dari 8 sampai 15 angka dan boleh diawali +.';
    }

    if ($request['new_password'] !== '') {
        if ($request['current_password'] === '') {
            $errors['current_password'] = 'Masukkan password saat ini untuk menggantinya.';
        }

        if (strlen($request['new_password']) < 8) {
            $errors['new_password'] = 'Password baru minimal 8 karakter.';
        } elseif (strlen($request['new_password']) > 72) {
            $errors['new_password'] = 'Password baru maksimal 72 byte.';
        }

        if ($request['confirm_password'] === '') {
            $errors['confirm_password'] = 'Konfirmasi password baru wajib diisi.';
        } elseif ($request['confirm_password'] !== $request['new_password']) {
            $errors['confirm_password'] = 'Konfirmasi password tidak sama.';
        }
    } elseif ($request['confirm_password'] !== '') {
        $errors['new_password'] = 'Masukkan password baru terlebih dahulu.';
    } elseif ($request['current_password'] !== '') {
        $errors['new_password'] = 'Masukkan password baru yang ingin digunakan.';
    }

    return $errors;
}
