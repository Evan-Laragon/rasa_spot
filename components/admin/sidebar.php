<?php

$adminUser = getAuthUser();
$adminNavigation = [
    'dashboard' => ['label' => 'Dashboard', 'icon' => 'fa-house'],
    'restaurants' => ['label' => 'Restaurant', 'icon' => 'fa-utensils'],
    'promos' => ['label' => 'Promo', 'icon' => 'fa-percent'],
    'users' => ['label' => 'Users', 'icon' => 'fa-users'],
    'settings' => ['label' => 'Setting', 'icon' => 'fa-gear'],
];
?>
<aside class="admin-sidebar">
    <a class="admin-brand" href="<?= e(app_url('pages/admin/index.php')) ?>">
        <img src="<?= e(app_url('assets/image/profile/users-profile.png')) ?>" alt="">
        <span>Admin Panel</span>
    </a>
    <nav class="admin-navigation" aria-label="Navigasi admin">
        <?php foreach ($adminNavigation as $page => $item): ?>
            <a class="admin-nav-link<?= $adminCurrentPage === $page ? ' active' : '' ?>"
               href="<?= e(app_url('pages/admin/' . ($page === 'dashboard' ? 'index' : $page) . '.php')) ?>">
                <i class="fa-solid <?= e($item['icon']) ?>" aria-hidden="true"></i>
                <span><?= e($item['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>
    <div class="admin-sidebar-bottom">
        <div class="admin-account-name"><?= e($adminUser['name'] ?? 'Admin RasaSpot') ?></div>
        <form action="<?= e(app_url('actions/auth/logout.php')) ?>" method="post">
            <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
            <button class="admin-nav-link admin-logout" type="submit">
                <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
