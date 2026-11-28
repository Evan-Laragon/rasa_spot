<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../middleware/security-headers.php';
require_once __DIR__ . '/../repositories/favorite-repository.php';
require_once __DIR__ . '/../repositories/settings-repository.php';

$settings = getSettings();
$user = getAuthUser();
$favoriteIds = getFavoriteIds($user === null ? null : (int) $user['id']);
$menus = array_values(array_filter(array_map('findMenuById', $favoriteIds)));
$favoriteRestaurantIds = getFavoriteRestaurantIds($user === null ? null : (int) $user['id']);
$restaurants = array_values(array_filter(array_map('findRestaurantDetailById', $favoriteRestaurantIds)));
$activeTab = is_string($_GET['tab'] ?? null) && $_GET['tab'] === 'menu' ? 'menu' : 'foodspot';
$currentPage = 'favorites';
$returnTo = 'favorites';
$message = $_SESSION['favorite_message'] ?? null;
unset($_SESSION['favorite_message']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Favorit - RasaSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= e(app_url('styles/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/components/sidebar.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/pages/search-menu.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/themes.css')) ?>">
</head>
<body data-theme="<?= e($settings['theme']) ?>">
    <div class="app-container">
        <main class="main-layout">
            <?php require __DIR__ . '/../components/sidebar.php'; ?>

            <section class="content-area favorites-content">
                <header class="favorites-tabs" role="tablist" aria-label="Jenis favorit">
                    <a
                        class="favorites-tab<?= $activeTab === 'foodspot' ? ' active' : '' ?>"
                        href="<?= e(app_url('pages/favorites.php?tab=foodspot')) ?>"
                        role="tab"
                        aria-selected="<?= $activeTab === 'foodspot' ? 'true' : 'false' ?>"
                    >FoodSpot</a>
                    <a
                        class="favorites-tab<?= $activeTab === 'menu' ? ' active' : '' ?>"
                        href="<?= e(app_url('pages/favorites.php?tab=menu')) ?>"
                        role="tab"
                        aria-selected="<?= $activeTab === 'menu' ? 'true' : 'false' ?>"
                    >Menu</a>
                </header>

                <?php if (is_array($message)): ?>
                    <p class="favorite-message <?= e($message['type']) ?>" role="<?= $message['type'] === 'error' ? 'alert' : 'status' ?>">
                        <?= e($message['text'] ?? '') ?>
                    </p>
                <?php endif; ?>

                <?php if ($activeTab === 'foodspot'): ?>
                    <?php if ($restaurants === []): ?>
                        <section class="favorites-empty">
                            <i class="fa-regular fa-heart" aria-hidden="true"></i>
                            <h2>Belum ada FoodSpot favorit</h2>
                            <p>Tekan ikon love pada halaman FoodSpot untuk menyimpannya di sini.</p>
                            <a class="favorites-browse-link" href="<?= e(app_url('index.php')) ?>">Jelajahi FoodSpot</a>
                        </section>
                    <?php else: ?>
                        <p class="favorites-count"><?= count($restaurants) ?> FoodSpot favorit</p>
                        <div class="favorite-restaurant-grid">
                            <?php foreach ($restaurants as $restaurant): ?>
                                <article class="favorite-foodspot-card">
                                    <a class="favorite-foodspot-image" href="<?= e(app_url('pages/foodspot-detail.php?id=' . (int) $restaurant['id'])) ?>">
                                        <img src="<?= e(app_url('assets/image/' . $restaurant['image'])) ?>" alt="<?= e($restaurant['name']) ?>">
                                    </a>
                                    <form class="favorite-foodspot-heart" action="<?= e(app_url('actions/favorites/toggle.php')) ?>" method="post">
                                        <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                                        <input type="hidden" name="favorite_type" value="restaurant">
                                        <input type="hidden" name="product_id" value="<?= (int) $restaurant['id'] ?>">
                                        <input type="hidden" name="operation" value="remove">
                                        <input type="hidden" name="return_to" value="favorites">
                                        <input type="hidden" name="return_tab" value="foodspot">
                                        <button class="favorite-remove-button" type="submit" aria-label="Hapus <?= e($restaurant['name']) ?> dari favorit">
                                            <i class="fa-solid fa-heart" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                    <div class="favorite-foodspot-info">
                                        <a href="<?= e(app_url('pages/foodspot-detail.php?id=' . (int) $restaurant['id'])) ?>"><?= e($restaurant['name']) ?></a>
                                        <p><i class="fa-solid fa-star" aria-hidden="true"></i> <?= e($restaurant['rating']) ?> (<?= e($restaurant['reviews']) ?>)</p>
                                        <div class="favorite-foodspot-bottom">
                                            <span><?= e($restaurant['category']) ?></span>
                                            <a href="<?= e(app_url('pages/foodspot-detail.php?id=' . (int) $restaurant['id'])) ?>" aria-label="Buka <?= e($restaurant['name']) ?>">
                                                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <?php if ($menus === []): ?>
                        <section class="favorites-empty">
                            <i class="fa-regular fa-heart" aria-hidden="true"></i>
                            <h2>Belum ada menu favorit</h2>
                            <p>Tekan ikon love pada menu untuk menyimpannya di sini.</p>
                            <a class="favorites-browse-link" href="<?= e(app_url('pages/search/search-menu.php')) ?>">Jelajahi Menu</a>
                        </section>
                    <?php else: ?>
                        <p class="favorites-count"><?= count($menus) ?> menu favorit</p>
                        <div class="menu-grid favorites-menu-grid">
                            <?php foreach ($menus as $menu): ?>
                                <?php require __DIR__ . '/../components/menu-card.php'; ?>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>
</html>
