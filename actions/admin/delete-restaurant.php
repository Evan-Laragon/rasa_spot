<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/restaurant-repository.php';

sessionStart();
requireAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    http_response_code(400);
    exit('Permintaan hapus restoran tidak valid.');
}

$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
if ($id === false || $id === null || $id < 1) {
    http_response_code(400);
    exit('ID restoran tidak valid.');
}

try {
    deleteRestaurant($id);
    $_SESSION['admin_message'] = ['type' => 'success', 'text' => 'Restoran berhasil dihapus.'];
} catch (PDOException $exception) {
    error_log($exception->__toString());
    $_SESSION['admin_message'] = ['type' => 'error', 'text' => 'Restoran belum dapat dihapus. Silakan coba lagi.'];
}

header('Location: ' . app_url('pages/admin/restaurants.php'));
exit;
