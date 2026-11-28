<?php
$authUser = getAuthUser();
$navigation = [
    'id' => [
        'home' => 'Home',
        'profile' => 'Profile',
        'badge' => 'Badge & Level',
        'cart' => 'Keranjang',
        'address' => 'Alamat',
        'settings' => 'Setting',
        'login' => 'Login / Daftar',
        'logout' => 'Logout',
    ],
    'en' => [
        'home' => 'Home',
        'profile' => 'Profile',
        'badge' => 'Badge & Level',
        'cart' => 'Cart',
        'address' => 'Address',
        'settings' => 'Settings',
        'login' => 'Login / Register',
        'logout' => 'Logout',
    ],
    'zh' => [
        'home' => '首页',
        'profile' => '个人资料',
        'badge' => '徽章与等级',
        'cart' => '购物车',
        'address' => '地址',
        'settings' => '设置',
        'login' => '登录 / 注册',
        'logout' => '退出登录',
    ],
];
$navText = $navigation[$settings['language'] ?? 'id'] ?? $navigation['id'];
?>
<aside class="sidebar">
    <div class="user-profile">
        <img src="<?= e(app_url('assets/image/' . ($authUser['profile_photo'] ?? 'profile/users-profile.png'))) ?>" alt="Foto profil">
        <span><?= e($authUser['name'] ?? 'Tamu') ?></span>
    </div>

    <a href="<?= e(app_url('index.php')) ?>" class="sidebar-menu<?= $currentPage === 'home' ? ' active' : '' ?>">
        <i class="fa-solid fa-house" aria-hidden="true"></i> <?= e($navText['home']) ?>
    </a>
    <?php if ($authUser !== null): ?>
        <a href="<?= e(app_url('pages/users/profile.php')) ?>" class="sidebar-menu<?= $currentPage === 'profile' ? ' active' : '' ?>">
            <img src="<?= e(app_url('assets/image/shared/user-profile-circle.png')) ?>" alt=""> <?= e($navText['profile']) ?>
        </a>
    <?php else: ?>
        <a href="<?= e(app_url('pages/auth/login.php')) ?>" class="sidebar-menu">
            <img src="<?= e(app_url('assets/image/shared/user-profile-circle.png')) ?>" alt=""> <?= e($navText['login']) ?>
        </a>
    <?php endif; ?>
    <a href="<?= e(app_url('pages/users/badge.php')) ?>" class="sidebar-menu<?= $currentPage === 'badge' ? ' active' : '' ?>">
        <img src="<?= e(app_url('assets/image/shared/diamond.png')) ?>" alt=""> <?= e($navText['badge']) ?>
    </a>
    <a href="<?= e(app_url('pages/cart/index.php')) ?>" class="sidebar-menu<?= $currentPage === 'cart' ? ' active' : '' ?>">
        <img src="<?= e(app_url('assets/image/shared/file-edit-02.png')) ?>" alt=""> <?= e($navText['cart']) ?>
    </a>
    <a href="<?= e(app_url('pages/users/address.php')) ?>" class="sidebar-menu<?= $currentPage === 'address' ? ' active' : '' ?>">
        <img src="<?= e(app_url('assets/image/shared/discount-star-02-1.png')) ?>" alt=""> <?= e($navText['address']) ?>
    </a>
    <a href="<?= e(app_url('pages/settings/index.php')) ?>" class="sidebar-menu setting<?= $currentPage === 'settings' ? ' active' : '' ?>">
        <img src="<?= e(app_url('assets/image/shared/settings.png')) ?>" alt=""> <?= e($navText['settings']) ?>
    </a>
    <?php if ($authUser !== null): ?>
        <form action="<?= e(app_url('actions/auth/logout.php')) ?>" method="post" class="sidebar-logout-form">
            <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
            <button type="submit" class="sidebar-menu logout">
                <i class="fa-solid fa-arrow-right-from-bracket" aria-hidden="true"></i> <?= e($navText['logout']) ?>
            </button>
        </form>
    <?php endif; ?>
</aside>
<?php require __DIR__ . '/idle-picker-reminder.php'; ?>
