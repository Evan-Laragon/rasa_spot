<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';

sessionStart();

if (isAdmin()) {
    header('Location: ' . app_url('pages/admin/index.php'));
    exit;
}

$errors = $_SESSION['admin_login_errors'] ?? [];
$oldEmail = $_SESSION['admin_login_email'] ?? '';
unset($_SESSION['admin_login_errors'], $_SESSION['admin_login_email']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - RasaSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= e(app_url('styles/pages/auth.css')) ?>">
</head>
<body>
    <main class="auth-card">
        <?php require __DIR__ . '/../../components/auth-brand.php'; ?>

        <section class="auth-content" aria-labelledby="admin-login-title">
            <div class="auth-form-wrap">
                <h1 class="auth-title" id="admin-login-title">Login Admin</h1>
                <?php if (isset($errors['login'])): ?>
                    <p class="form-message error-message" role="alert"><?= e($errors['login']) ?></p>
                <?php endif; ?>
                <?php if (isset($errors['form'])): ?>
                    <p class="form-message error-message" role="alert"><?= e($errors['form']) ?></p>
                <?php endif; ?>

                <form action="<?= e(app_url('actions/admin/login.php')) ?>" method="post" class="auth-form">
                    <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                    <div class="form-field">
                        <label for="email"><i class="fa-regular fa-envelope" aria-hidden="true"></i> Email Admin</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="<?= e($oldEmail) ?>"
                            autocomplete="username"
                            maxlength="254"
                            placeholder="Email admin"
                            required
                        >
                    </div>
                    <div class="form-field">
                        <label for="password"><i class="fa-solid fa-lock" aria-hidden="true"></i> Password</label>
                        <div class="password-input">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="current-password"
                                placeholder="Password admin"
                                required
                            >
                            <button class="password-toggle" type="button" aria-label="Tampilkan password" data-password-toggle="password">
                                <i class="fa-regular fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                    </div>
                    <button class="submit-button" type="submit">Masuk ke Admin Panel</button>
                </form>

                <p class="auth-switch"><a href="<?= e(app_url('index.php')) ?>">Kembali ke beranda</a></p>
            </div>
        </section>
    </main>
    <script src="<?= e(app_url('assets/js/auth.js')) ?>" defer></script>
</body>
</html>
