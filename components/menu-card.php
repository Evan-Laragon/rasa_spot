<?php

$isFavorite = in_array($menu['id'], $favoriteIds, true);
$favoriteOperation = $isFavorite ? 'remove' : 'add';
$favoriteLabel = $isFavorite
    ? 'Hapus ' . $menu['name'] . ' dari favorit'
    : 'Tambahkan ' . $menu['name'] . ' ke favorit';
?>
<article class="menu-card">
    <img src="<?= e(app_url('assets/image/' . $menu['image'])) ?>" alt="<?= e($menu['name']) ?>" class="menu-img">
    <form class="menu-favorite-form" action="<?= e(app_url('actions/favorites/toggle.php')) ?>" method="post">
        <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
        <input type="hidden" name="product_id" value="<?= e($menu['id']) ?>">
        <input type="hidden" name="operation" value="<?= e($favoriteOperation) ?>">
        <input type="hidden" name="return_to" value="<?= e($returnTo) ?>">
        <?php if ($returnTo === 'favorites'): ?>
            <input type="hidden" name="return_tab" value="menu">
        <?php endif; ?>
        <?php if ($returnTo === 'search'): ?>
            <input type="hidden" name="return_query" value="<?= e($query ?? '') ?>">
        <?php endif; ?>
        <button
            class="menu-favorite-button<?= $isFavorite ? ' is-favorite' : '' ?>"
            type="submit"
            aria-label="<?= e($favoriteLabel) ?>"
            aria-pressed="<?= $isFavorite ? 'true' : 'false' ?>"
            title="<?= e($favoriteLabel) ?>"
        >
            <i class="<?= $isFavorite ? 'fa-solid' : 'fa-regular' ?> fa-heart" aria-hidden="true"></i>
        </button>
    </form>

    <div class="menu-info">
        <h2 class="menu-title"><?= e($menu['name']) ?></h2>
        <p class="menu-rating">
            <i class="fa-solid fa-star" aria-hidden="true"></i>
            <?= e($menu['rating']) ?> (<?= e($menu['reviews']) ?>)
        </p>
        <p class="menu-price"><?= e($menu['price']) ?></p>
    </div>
    <form class="btn-add" action="<?= e(app_url('actions/cart/add.php')) ?>" method="post">
        <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
        <input type="hidden" name="product_id" value="<?= e($menu['id']) ?>">
        <button type="submit" aria-label="Tambah <?= e($menu['name']) ?> ke keranjang">
            <img src="<?= e(app_url('assets/image/search/tombol plus orange.png')) ?>" alt="">
        </button>
    </form>
</article>
