<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/user-repository.php';

sessionStart();
requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('pages/users/profile.php'));
    exit;
}

if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['profile_errors'] = ['avatar' => 'Sesi formulir kedaluwarsa. Silakan coba lagi.'];
    header('Location: ' . app_url('pages/users/profile.php'));
    exit;
}

$file = $_FILES['avatar'] ?? null;
if (
    !is_array($file)
    || !isset($file['error'], $file['tmp_name'], $file['size'])
    || !is_numeric($file['error'])
    || !is_string($file['tmp_name'])
    || !is_numeric($file['size'])
) {
    $_SESSION['profile_errors'] = ['avatar' => 'Pilih foto profil terlebih dahulu.'];
    header('Location: ' . app_url('pages/users/profile.php'));
    exit;
}

if ((int) $file['error'] !== UPLOAD_ERR_OK) {
    $_SESSION['profile_errors'] = [
        'avatar' => (int) $file['error'] === UPLOAD_ERR_INI_SIZE || (int) $file['error'] === UPLOAD_ERR_FORM_SIZE
            ? 'Ukuran foto maksimal 5 MB.'
            : 'Foto gagal diunggah. Silakan pilih file lain.',
    ];
    header('Location: ' . app_url('pages/users/profile.php'));
    exit;
}

if ((int) $file['size'] < 1 || (int) $file['size'] > 5 * 1024 * 1024 || !is_uploaded_file($file['tmp_name'])) {
    $_SESSION['profile_errors'] = ['avatar' => 'Foto harus berukuran maksimal 5 MB.'];
    header('Location: ' . app_url('pages/users/profile.php'));
    exit;
}

$mimeExtensions = [
    'image/jpeg' => '.jpg',
    'image/png' => '.png',
    'image/webp' => '.webp',
];
$fileInfo = new finfo(FILEINFO_MIME_TYPE);
$mimeType = $fileInfo->file($file['tmp_name']);
$imageInfo = @getimagesize($file['tmp_name']);

if (
    !is_string($mimeType)
    || !isset($mimeExtensions[$mimeType])
    || $imageInfo === false
    || ($imageInfo['mime'] ?? '') !== $mimeType
) {
    $_SESSION['profile_errors'] = ['avatar' => 'Format foto harus JPG, PNG, atau WEBP.'];
    header('Location: ' . app_url('pages/users/profile.php'));
    exit;
}

$width = (int) ($imageInfo[0] ?? 0);
$height = (int) ($imageInfo[1] ?? 0);
if ($width < 1 || $height < 1 || $width > 6000 || $height > 6000 || $width * $height > 20000000) {
    $_SESSION['profile_errors'] = ['avatar' => 'Dimensi foto terlalu besar. Gunakan foto maksimal 6000 × 6000 piksel.'];
    header('Location: ' . app_url('pages/users/profile.php'));
    exit;
}

$user = getAuthUser();
$userRecord = findUserById((int) $user['id']);
if ($userRecord === null) {
    $_SESSION['profile_errors'] = ['avatar' => 'Akun tidak ditemukan. Silakan login kembali.'];
    header('Location: ' . app_url('pages/users/profile.php'));
    exit;
}

$uploadDirectory = __DIR__ . '/../../assets/image/profile/uploads';
$newFilePath = null;

try {
    if (!is_dir($uploadDirectory) && !mkdir($uploadDirectory, 0755, true) && !is_dir($uploadDirectory)) {
        throw new RuntimeException('Folder foto profil tidak dapat dibuat.');
    }

    $fileName = bin2hex(random_bytes(16)) . $mimeExtensions[$mimeType];
    $newFilePath = $uploadDirectory . DIRECTORY_SEPARATOR . $fileName;
    if (!move_uploaded_file($file['tmp_name'], $newFilePath)) {
        throw new RuntimeException('Foto profil tidak dapat disimpan.');
    }

    $photoPath = 'profile/uploads/' . $fileName;
    updateUserProfilePhoto((int) $user['id'], $photoPath);
    $_SESSION['user']['profile_photo'] = $photoPath;

    $oldPhotoPath = (string) $userRecord['profile_photo'];
    $oldPhotoPrefix = 'profile/uploads/';
    if (strpos($oldPhotoPath, $oldPhotoPrefix) === 0) {
        $oldFileName = substr($oldPhotoPath, strlen($oldPhotoPrefix));
        if ($oldFileName !== '' && basename($oldFileName) === $oldFileName) {
            $oldFilePath = $uploadDirectory . DIRECTORY_SEPARATOR . $oldFileName;
            if (is_file($oldFilePath) && !unlink($oldFilePath)) {
                error_log('Unable to remove previous profile image: ' . $oldFilePath);
            }
        }
    }

    $_SESSION['profile_success'] = 'Foto profil berhasil diperbarui.';
} catch (PDOException $exception) {
    if ($newFilePath !== null && is_file($newFilePath)) {
        unlink($newFilePath);
    }
    error_log($exception->__toString());
    $_SESSION['profile_errors'] = ['avatar' => 'Foto profil belum dapat disimpan. Silakan coba lagi.'];
} catch (RuntimeException $exception) {
    if ($newFilePath !== null && is_file($newFilePath)) {
        unlink($newFilePath);
    }
    error_log($exception->__toString());
    $_SESSION['profile_errors'] = ['avatar' => 'Foto profil belum dapat disimpan. Silakan coba lagi.'];
}

header('Location: ' . app_url('pages/users/profile.php'));
exit;
