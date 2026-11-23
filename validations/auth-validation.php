<?php

function getRegisterRequest(array $request): array
{
    $countryCode = is_string($request['country_code'] ?? null)
        ? trim($request['country_code'])
        : '+62';
    $phone = is_string($request['phone'] ?? null) ? trim($request['phone']) : '';
    $normalizedPhone = in_array($countryCode, ['+62', '+60'], true) && substr($phone, 0, 1) === '0'
        ? substr($phone, 1)
        : $phone;

    return [
        'name' => is_string($request['name'] ?? null) ? trim($request['name']) : '',
        'country_code' => $countryCode,
        'phone' => $countryCode . $normalizedPhone,
        'phone_local' => $phone,
        'email' => is_string($request['email'] ?? null) ? strtolower(trim($request['email'])) : '',
        'password' => is_string($request['password'] ?? null) ? $request['password'] : '',
    ];
}

function validateRegister(array $request): array
{
    $errors = [];
    $nameLength = preg_match_all('/./us', $request['name'], $matches);

    if ($request['name'] === '') {
        $errors['name'] = 'Nama wajib diisi.';
    } elseif ($nameLength === false || $nameLength > 100) {
        $errors['name'] = 'Nama maksimal 100 karakter.';
    }

    if (!in_array($request['country_code'] ?? '', ['+62', '+60', '+65'], true)) {
        $errors['phone'] = 'Kode negara tidak valid.';
    } elseif (!preg_match('/^\d{8,13}$/', $request['phone_local'])) {
        $errors['phone'] = 'Nomor telepon harus terdiri dari 8 sampai 13 angka.';
    }

    if ($request['phone_local'] === '') {
        $errors['phone'] = 'Nomor telepon wajib diisi.';
    }

    if ($request['email'] === '') {
        $errors['email'] = 'Email wajib diisi.';
    } elseif (strlen($request['email']) > 254 || !filter_var($request['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Format email tidak valid.';
    }

    if ($request['password'] === '') {
        $errors['password'] = 'Password wajib diisi.';
    } elseif (strlen($request['password']) < 8) {
        $errors['password'] = 'Password minimal 8 karakter.';
    } elseif (strlen($request['password']) > 72) {
        $errors['password'] = 'Password maksimal 72 byte.';
    }

    return $errors;
}

function getLoginRequest(array $request): array
{
    return [
        'email' => is_string($request['email'] ?? null) ? strtolower(trim($request['email'])) : '',
        'password' => is_string($request['password'] ?? null) ? $request['password'] : '',
    ];
}

function validateLogin(array $request): array
{
    $errors = [];

    if ($request['email'] === '' || !filter_var($request['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Masukkan alamat email yang valid.';
    }

    if ($request['password'] === '') {
        $errors['password'] = 'Password wajib diisi.';
    }

    return $errors;
}
