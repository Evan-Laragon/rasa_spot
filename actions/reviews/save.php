<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/home-repository.php';
require_once __DIR__ . '/../../repositories/restaurant-review-repository.php';

sessionStart();

$restaurantId = filter_var($_POST['restaurant_id'] ?? null, FILTER_VALIDATE_INT);
$reviewUrl = $restaurantId !== false && $restaurantId > 0
    ? 'pages/foodspot-reviews.php?id=' . (int) $restaurantId
    : 'index.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . app_url('index.php'));
    exit;
}

if (!isValidCsrfToken($_POST['csrf_token'] ?? null)) {
    $_SESSION['review_message'] = ['type' => 'error', 'text' => 'Sesi formulir kedaluwarsa. Silakan coba lagi.'];
    header('Location: ' . app_url($reviewUrl));
    exit;
}

$user = getAuthUser();
if ($user === null) {
    $_SESSION['errors'] = ['login' => 'Silakan login untuk menulis ulasan.'];
    header('Location: ' . app_url('pages/auth/login.php'));
    exit;
}

$restaurant = $restaurantId !== false && $restaurantId > 0
    ? findRestaurantDetailById((int) $restaurantId)
    : null;
$rating = filter_var($_POST['rating'] ?? null, FILTER_VALIDATE_INT);
$reviewText = is_string($_POST['review_text'] ?? null) ? trim($_POST['review_text']) : '';

if ($restaurant === null || $rating === false || $rating < 1 || $rating > 5 || $reviewText === '' || strlen($reviewText) > 1000) {
    $_SESSION['review_message'] = ['type' => 'error', 'text' => 'Isi ulasan dan rating 1 sampai 5 dengan benar.'];
    header('Location: ' . app_url($reviewUrl . '#write-review'));
    exit;
}

try {
    addRestaurantReview((int) $restaurant['id'], (int) $user['id'], (int) $rating, $reviewText);
    $_SESSION['review_message'] = ['type' => 'success', 'text' => 'Ulasan kamu berhasil dikirim.'];
} catch (PDOException $exception) {
    error_log($exception->__toString());
    $_SESSION['review_message'] = ['type' => 'error', 'text' => 'Ulasan belum dapat disimpan. Silakan coba lagi.'];
} catch (RuntimeException $exception) {
    error_log($exception->__toString());
    $_SESSION['review_message'] = ['type' => 'error', 'text' => 'Ulasan belum dapat disimpan. Pastikan database sudah dikonfigurasi.'];
}

header('Location: ' . app_url($reviewUrl));
exit;
