<?php
require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../middleware/security-headers.php';
require_once __DIR__ . '/../repositories/favorite-repository.php';
require_once __DIR__ . '/../repositories/home-repository.php';
require_once __DIR__ . '/../repositories/menu-repository.php';
require_once __DIR__ . '/../repositories/settings-repository.php';

$restaurantId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$restaurant = $restaurantId !== false && $restaurantId !== null
    ? findRestaurantDetailById((int) $restaurantId)
    : null;

if ($restaurant === null) {
    http_response_code(404);
}

$menus = getMenus();
$settings = getSettings();
$user = getAuthUser();
$favoriteRestaurantIds = getFavoriteRestaurantIds($user === null ? null : (int) $user['id']);
$isFavorite = $restaurant !== null && in_array((int) $restaurant['id'], $favoriteRestaurantIds, true);
$favoriteMessage = $_SESSION['favorite_message'] ?? null;
unset($_SESSION['favorite_message']);
$currentPage = 'home';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $restaurant === null ? 'FoodSpot tidak ditemukan' : e($restaurant['name']) ?> - RasaSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= e(app_url('styles/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/components/sidebar.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/pages/foodspot-detail.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/themes.css')) ?>">
</head>
<body data-theme="<?= e($settings['theme']) ?>">
    <div class="app-container">
        <main class="main-layout">
            <?php require __DIR__ . '/../components/sidebar.php'; ?>

            <section class="detail-area">
                <?php if ($restaurant === null): ?>
                    <div class="not-found">
                        <a class="back-button" href="<?= e(app_url('index.php')) ?>" aria-label="Kembali ke beranda">
                            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                        </a>
                        <h1>FoodSpot tidak ditemukan</h1>
                        <a href="<?= e(app_url('index.php')) ?>">Kembali ke beranda</a>
                    </div>
                <?php else: ?>
                    <header class="detail-topbar">
                        <a class="back-button" href="<?= e(app_url('index.php')) ?>" aria-label="Kembali ke beranda">
                            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                        </a>
                        <form action="<?= e(app_url('actions/favorites/toggle.php')) ?>" method="post">
                            <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                            <input type="hidden" name="favorite_type" value="restaurant">
                            <input type="hidden" name="product_id" value="<?= (int) $restaurant['id'] ?>">
                            <input type="hidden" name="operation" value="<?= $isFavorite ? 'remove' : 'add' ?>">
                            <input type="hidden" name="return_to" value="foodspot-detail">
                            <input type="hidden" name="return_id" value="<?= (int) $restaurant['id'] ?>">
                            <button class="favorite-detail<?= $isFavorite ? ' is-favorite' : '' ?>" type="submit" aria-label="<?= $isFavorite ? 'Hapus dari favorit' : 'Tambahkan ke favorit' ?>" aria-pressed="<?= $isFavorite ? 'true' : 'false' ?>">
                                <i class="<?= $isFavorite ? 'fa-solid' : 'fa-regular' ?> fa-heart" aria-hidden="true"></i>
                            </button>
                        </form>
                    </header>

                    <?php if (is_array($favoriteMessage)): ?>
                        <p class="favorite-message <?= e($favoriteMessage['type']) ?>" role="<?= $favoriteMessage['type'] === 'error' ? 'alert' : 'status' ?>">
                            <?= e($favoriteMessage['text'] ?? '') ?>
                        </p>
                    <?php endif; ?>

                    <div class="restaurant-hero">
                        <img src="<?= e(app_url('assets/image/' . $restaurant['image'])) ?>" alt="<?= e($restaurant['name']) ?>">
                    </div>

                    <div class="restaurant-summary">
                        <div class="restaurant-main">
                            <h1><?= e($restaurant['name']) ?></h1>
                            <p><?= e($restaurant['name']) ?> menyajikan pilihan <?= e(strtolower($restaurant['category'])) ?> yang lezat dan fresh. Nikmati suasana makan yang nyaman, harga bersahabat, serta berbagai menu favorit untuk dinikmati bersama keluarga atau teman.</p>
                        </div>
                        <div class="restaurant-info">
                            <h2>Info</h2>
                            <p><strong>Lokasi & Area:</strong> Cibubur, Jakarta Timur</p>
                            <p><strong>Jam Operasional:</strong> Setiap hari | 09.00-21.00 WIB</p>
                            <p><strong>Rating:</strong> <?= e($restaurant['rating']) ?> (<?= e($restaurant['reviews']) ?> ulasan)</p>
                        </div>
                    </div>

                    <div class="detail-tabs" aria-label="Detail restoran">
                        <a class="detail-tab active" href="#menu-list" aria-current="page">Menu</a>
                        <a class="detail-tab" href="<?= e(app_url('pages/foodspot-reviews.php?id=' . (int) $restaurant['id'])) ?>">Ulasan</a>
                    </div>

                    <h2 class="menu-heading" id="menu-list">Menu Rekomendasi</h2>
                    <div class="detail-menu-grid">
                        <?php foreach (array_slice($menus, 2, 3) as $menu): ?>
                            <article class="detail-menu-card">
                                <img src="<?= e(app_url('assets/image/' . $menu['image'])) ?>" alt="<?= e($menu['name']) ?>">
                                <div class="detail-menu-info">
                                    <h3><?= e($menu['name']) ?></h3>
                                    <p class="detail-menu-rating"><i class="fa-solid fa-star" aria-hidden="true"></i> <?= e($menu['rating']) ?> (<?= e($menu['reviews']) ?>)</p>
                                    <div class="detail-menu-bottom">
                                        <strong><?= e($menu['price']) ?></strong>
                                        <button type="button" class="add-menu" aria-label="Tambah <?= e($menu['name']) ?> ke keranjang">
                                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>
</html>
