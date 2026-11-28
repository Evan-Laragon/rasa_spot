<?php
require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';

requireAuth();
require_once __DIR__ . '/../../repositories/user-repository.php';
require_once __DIR__ . '/../../repositories/settings-repository.php';

$userProfile = getProfile();
$settings = getSettings();
$errors = $_SESSION['profile_errors'] ?? [];
$old = $_SESSION['profile_old'] ?? [];
$success = $_SESSION['profile_success'] ?? '';
unset($_SESSION['profile_errors'], $_SESSION['profile_old'], $_SESSION['profile_success']);
$currentPage = 'profile';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - RasaSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= e(app_url('styles/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/components/sidebar.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/pages/profile.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/themes.css')) ?>">
</head>
<body data-theme="<?= e($settings['theme']) ?>">
    <div class="app-container">
        <div class="main-layout">
            <?php require __DIR__ . '/../../components/sidebar.php'; ?>

            <main class="profile-content">
                <h1 class="profile-title">Profil</h1>
                <?php if ($success !== ''): ?>
                    <p class="profile-message success-message" role="status"><?= e($success) ?></p>
                <?php endif; ?>
                <?php if (isset($errors['form'])): ?>
                    <p class="profile-message error-message" role="alert"><?= e($errors['form']) ?></p>
                <?php endif; ?>

                <div class="profile-header-info">
                    <img src="<?= e(app_url('assets/image/' . $userProfile['foto'])) ?>" alt="Foto profil">
                    <form class="avatar-upload-form" action="<?= e(app_url('actions/profile/avatar.php')) ?>" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                        <input class="avatar-file-input" id="profile-photo-input" type="file" name="avatar" accept="image/jpeg,image/png,image/webp" required>
                        <label class="btn-ganti-foto" for="profile-photo-input">
                            <i class="fa-solid fa-camera" aria-hidden="true"></i> Ganti Foto
                        </label>
                        <?php if (isset($errors['avatar'])): ?>
                            <span class="field-error" role="alert"><?= e($errors['avatar']) ?></span>
                        <?php endif; ?>
                    </form>
                </div>

                <form action="<?= e(app_url('actions/profile/update.php')) ?>" method="post" class="profile-form">
                    <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                    <div class="form-group">
                        <label for="nama">Nama</label>
                        <input id="nama" type="text" name="name" value="<?= e($old['name'] ?? $userProfile['nama']) ?>" autocomplete="name" maxlength="100" required>
                        <?php if (isset($errors['name'])): ?>
                            <span class="field-error"><?= e($errors['name']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input id="email" type="email" name="email" value="<?= e($old['email'] ?? $userProfile['email']) ?>" autocomplete="email" maxlength="254" required>
                        <?php if (isset($errors['email'])): ?>
                            <span class="field-error"><?= e($errors['email']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="telepon">No Telepon</label>
                        <input id="telepon" type="tel" name="phone" value="<?= e($old['phone'] ?? $userProfile['telepon']) ?>" autocomplete="tel" inputmode="tel" required>
                        <?php if (isset($errors['phone'])): ?>
                            <span class="field-error"><?= e($errors['phone']) ?></span>
                        <?php endif; ?>
                    </div>
                    <h2 class="password-section-title">Ubah Password</h2>
                    <p class="password-help">Kosongkan jika tidak ingin mengganti password.</p>
                    <div class="form-group">
                        <label for="current-password">Password Saat Ini</label>
                        <input id="current-password" type="password" name="current_password" autocomplete="current-password">
                        <?php if (isset($errors['current_password'])): ?>
                            <span class="field-error"><?= e($errors['current_password']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="new-password">Password Baru</label>
                        <input id="new-password" type="password" name="new_password" autocomplete="new-password" minlength="8" maxlength="72">
                        <?php if (isset($errors['new_password'])): ?>
                            <span class="field-error"><?= e($errors['new_password']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="form-group">
                        <label for="confirm-password">Konfirmasi Password Baru</label>
                        <input id="confirm-password" type="password" name="confirm_password" autocomplete="new-password" maxlength="72">
                        <?php if (isset($errors['confirm_password'])): ?>
                            <span class="field-error"><?= e($errors['confirm_password']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div class="form-action">
                        <button type="submit" class="btn-simpan">Simpan</button>
                    </div>
                </form>
            </main>
        </div>
    </div>
    <script src="<?= e(app_url('assets/js/profile.js')) ?>" defer></script>
</body>
</html>
