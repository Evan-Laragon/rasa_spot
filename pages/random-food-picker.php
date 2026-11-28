<?php

require_once __DIR__ . '/../config/app.php';
require_once __DIR__ . '/../middleware/auth.php';
require_once __DIR__ . '/../middleware/security-headers.php';
require_once __DIR__ . '/../repositories/menu-repository.php';
require_once __DIR__ . '/../repositories/settings-repository.php';

$settings = getSettings();
$menus = getMenus();
$categories = array_values(array_unique(array_column($menus, 'category')));
$initialMenu = $menus[random_int(0, count($menus) - 1)];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Random Food Picker - RasaSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= e(app_url('styles/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/pages/random-food-picker.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/themes.css')) ?>">
</head>
<body class="picker-body" data-theme="<?= e($settings['theme']) ?>" data-disable-idle-reminder="true">
    <main class="picker-app">
        <section class="picker-options" aria-labelledby="picker-page-title">
            <a class="picker-back-link" href="<?= e(app_url('index.php')) ?>">
                <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
                <span>Random Food Picker</span>
            </a>

            <div class="picker-filter-list">
                <h1 class="visually-hidden" id="picker-page-title">Random Food Picker</h1>
                <label class="picker-field" for="picker-category">
                    <span>Pilih Kategori</span>
                    <span class="picker-select-wrap">
                        <select id="picker-category">
                            <option value="">Semua Kategori</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= e($category) ?>"><?= e($category) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </span>
                </label>

                <label class="picker-field" for="picker-budget">
                    <span>Budget</span>
                    <span class="picker-select-wrap">
                        <select id="picker-budget">
                            <option value="">Semua Budget</option>
                            <option value="under-20">&lt; Rp 20.000</option>
                            <option value="20-to-30">Rp 20.000 - Rp 30.000</option>
                            <option value="over-30">&gt; Rp 30.000</option>
                        </select>
                        <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
                    </span>
                </label>

                <label class="picker-field" for="picker-allergy">
                    <span>Filter Alergi</span>
                    <span class="picker-select-wrap">
                        <select id="picker-allergy" disabled>
                            <option>Data alergen belum tersedia</option>
                        </select>
                    </span>
                </label>
                <p class="picker-allergy-note">
                    Informasi alergen belum tersedia. Pastikan kembali bahan makanan ke restoran sebelum memesan.
                </p>
            </div>
        </section>

        <section class="picker-game" aria-labelledby="picker-game-title">
            <header class="picker-game-header">
                <h2 id="picker-game-title"><i class="fa-solid fa-dice" aria-hidden="true"></i> FOOD PICKER <i class="fa-solid fa-dice" aria-hidden="true"></i></h2>
                <p>Bingung mau makan apa? Yuk spin gacha makananmu!</p>
            </header>

            <div class="picker-machine">
                <span class="picker-pointer left" aria-hidden="true"></span>
                <article class="picker-food-card" id="picker-food-card" aria-live="polite">
                    <img
                        id="picker-food-image"
                        src="<?= e(app_url('assets/image/' . $initialMenu['image'])) ?>"
                        alt="<?= e($initialMenu['name']) ?>"
                    >
                    <h3 id="picker-food-name"><?= e($initialMenu['name']) ?></h3>
                    <p id="picker-food-price"><?= e($initialMenu['price']) ?></p>
                </article>
                <span class="picker-pointer right" aria-hidden="true"></span>
            </div>

            <p class="picker-result-message" id="picker-result-message" role="status"></p>
            <button class="picker-spin-button" id="picker-spin" type="button">
                <i class="fa-solid fa-dice" aria-hidden="true"></i>
                SPIN!
            </button>
            <a class="picker-order-link" id="picker-order-link" href="<?= e(app_url('pages/search/search-menu.php')) ?>">
                Lihat menu &amp; pesan
            </a>
        </section>
    </main>

    <?php require __DIR__ . '/../components/idle-picker-reminder.php'; ?>
    <script id="picker-menu-data" type="application/json"><?= json_encode($menus, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?></script>
    <script src="<?= e(app_url('assets/js/random-food-picker.js')) ?>" defer></script>
</body>
</html>
