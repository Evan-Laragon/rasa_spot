<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../middleware/security-headers.php';
require_once __DIR__ . '/../repositories/home-repository.php';
require_once __DIR__ . '/../repositories/restaurant-review-repository.php';
require_once __DIR__ . '/../repositories/settings-repository.php';

$restaurantId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$restaurant = $restaurantId !== false && $restaurantId !== null
    ? findRestaurantDetailById((int) $restaurantId)
    : null;

if ($restaurant === null) {
    http_response_code(404);
}

$reviews = $restaurant === null ? [] : getRestaurantReviews((int) $restaurant['id']);
$settings = getSettings();
$user = getAuthUser();
$reviewMessage = $_SESSION['review_message'] ?? null;
unset($_SESSION['review_message']);
$currentPage = 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $restaurant === null ? 'Ulasan tidak ditemukan' : 'Ulasan ' . e($restaurant['name']) ?> - RasaSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= e(app_url('styles/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/components/sidebar.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/pages/foodspot-reviews.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/themes.css')) ?>">
</head>
<body data-theme="<?= e($settings['theme']) ?>">
    <div class="app-container">
        <main class="main-layout">
            <?php require __DIR__ . '/../components/sidebar.php'; ?>

            <section class="reviews-area">
                <?php if ($restaurant === null): ?>
                    <div class="reviews-empty">
                        <h1>FoodSpot tidak ditemukan</h1>
                        <a href="<?= e(app_url('index.php')) ?>">Kembali ke beranda</a>
                    </div>
                <?php else: ?>
                    <header class="reviews-header">
                        <a class="reviews-back" href="<?= e(app_url('pages/foodspot-detail.php?id=' . (int) $restaurant['id'])) ?>" aria-label="Kembali ke detail FoodSpot">
                            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                        </a>
                        <div>
                            <p>Ulasan FoodSpot</p>
                            <h1><?= e($restaurant['name']) ?></h1>
                        </div>
                    </header>

                    <?php if (is_array($reviewMessage)): ?>
                        <p class="review-message <?= e($reviewMessage['type']) ?>" role="<?= $reviewMessage['type'] === 'error' ? 'alert' : 'status' ?>">
                            <?= e($reviewMessage['text'] ?? '') ?>
                        </p>
                    <?php endif; ?>

                    <div class="review-list">
                        <?php if ($reviews === []): ?>
                            <div class="reviews-empty">
                                <i class="fa-regular fa-comment-dots" aria-hidden="true"></i>
                                <h2>Belum ada ulasan</h2>
                                <p>Jadilah yang pertama membagikan pengalamanmu di sini.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($reviews as $review): ?>
                                <article class="review-card">
                                    <header class="review-author">
                                        <img src="<?= e(app_url('assets/image/' . $review['profile_photo'])) ?>" alt="">
                                        <span><?= e($review['reviewer_name']) ?></span>
                                    </header>
                                    <div class="review-meta">
                                        <span class="review-rating" aria-label="Rating <?= (int) $review['rating'] ?> dari 5">
                                            <?php for ($star = 1; $star <= 5; $star++): ?>
                                                <i class="<?= $star <= (int) $review['rating'] ? 'fa-solid' : 'fa-regular' ?> fa-star" aria-hidden="true"></i>
                                            <?php endfor; ?>
                                        </span>
                                        <span><?= (int) $review['rating'] ?>.0</span>
                                        <time datetime="<?= e(date('c', strtotime($review['created_at']))) ?>"><?= e(date('d M Y', strtotime($review['created_at']))) ?></time>
                                    </div>
                                    <p class="review-text"><?= nl2br(e($review['review_text'])) ?></p>
                                </article>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <section class="write-review" id="write-review">
                        <?php if ($user !== null): ?>
                            <h2>Tulis Review</h2>
                            <form action="<?= e(app_url('actions/reviews/save.php')) ?>" method="post">
                                <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                                <input type="hidden" name="restaurant_id" value="<?= (int) $restaurant['id'] ?>">
                                <label for="review-rating">Rating</label>
                                <select id="review-rating" name="rating" required>
                                    <option value="">Pilih rating</option>
                                    <option value="5">5 - Sangat puas</option>
                                    <option value="4">4 - Puas</option>
                                    <option value="3">3 - Cukup</option>
                                    <option value="2">2 - Kurang puas</option>
                                    <option value="1">1 - Tidak puas</option>
                                </select>
                                <label for="review-text">Ceritakan pengalamanmu</label>
                                <textarea id="review-text" name="review_text" maxlength="1000" rows="4" required></textarea>
                                <button type="submit">Kirim Review</button>
                            </form>
                        <?php else: ?>
                            <a class="write-review-button" href="<?= e(app_url('pages/auth/login.php')) ?>">Login untuk Tulis Review</a>
                        <?php endif; ?>
                    </section>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>
</html>
